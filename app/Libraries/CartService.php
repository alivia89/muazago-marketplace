<?php

namespace App\Libraries;

use App\Models\ProductModel;

/**
 * Logika bersama untuk keranjang & checkout.
 * Tabel: carts (buyer_id), cart_items, products, product_variants, stores, product_images.
 */
class CartService
{
    public const MAX_QTY = 99; // batas untuk produk tanpa varian (tidak ada kolom stok di products)

    private $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function cartId(int $userId, bool $create = false): int
    {
        $row = $this->db->table('carts')->select('id')
            ->where('buyer_id', $userId)->orderBy('id', 'ASC')->get()->getRowArray();

        if ($row) {
            return (int) $row['id'];
        }

        if (! $create) {
            return 0;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('carts')->insert(['buyer_id' => $userId, 'created_at' => $now, 'updated_at' => $now]);

        return (int) $this->db->insertID();
    }

    public function count(int $userId): int
    {
        $cartId = $this->cartId($userId);

        if ($cartId === 0) {
            return 0;
        }

        $row = $this->db->table('cart_items')->selectSum('quantity', 'total')
            ->where('cart_id', $cartId)->get()->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    /**
     * Validasi produk + ukuran.
     * Produk tanpa baris varian => langsung valid (variant_id null).
     * Produk dengan varian => varian wajib dipilih dan harus punya stok.
     *
     * @return array{variant_id:?int,max:?int,error:?string}
     */
    public function resolve(int $productId, ?int $variantId): array
    {
        // Produk nonaktif atau terhapus, dan produk dari toko yang tutup, tidak boleh masuk keranjang maupun Buy Now.
        if (! ProductModel::isAvailable($productId)) {
            return ['variant_id' => null, 'max' => null, 'error' => 'This product is no longer available.'];
        }

        $variants = $this->db->table('product_variants')->where('product_id', $productId)->get()->getResultArray();

        if ($variants === []) {
            return ['variant_id' => null, 'max' => self::MAX_QTY, 'error' => null];
        }

        if (! $variantId) {
            return ['variant_id' => null, 'max' => null, 'error' => 'Please choose a size.'];
        }

        foreach ($variants as $variant) {
            if ((int) $variant['id'] === $variantId) {
                if ((int) $variant['quantity'] < 1) {
                    return ['variant_id' => null, 'max' => null, 'error' => 'This size is out of stock.'];
                }

                return ['variant_id' => $variantId, 'max' => (int) $variant['quantity'], 'error' => null];
            }
        }

        return ['variant_id' => null, 'max' => null, 'error' => 'The selected size is not valid for this product.'];
    }

    /** Item keranjang milik user (opsional dibatasi ke daftar cart_items.id). */
    public function items(int $userId, ?array $ids = null): array
    {
        $cartId = $this->cartId($userId);

        if ($cartId === 0 || $ids === []) {
            return [];
        }

        $builder = $this->baseQuery()
            ->select('ci.id, ci.quantity')
            ->join('cart_items ci', 'ci.product_id = p.id')
            ->join('product_variants v', 'v.id = ci.variant_id', 'left')
            ->where('ci.cart_id', $cartId)
            ->orderBy('ci.id', 'DESC');

        if ($ids !== null) {
            $builder->whereIn('ci.id', array_map('intval', $ids));
        }

        return $this->normalize($builder->get()->getResultArray());
    }

    /** Satu produk untuk Buy Now (tanpa menyentuh keranjang). */
    public function productItem(int $productId, ?int $variantId, int $quantity): array
    {
        $builder = $this->baseQuery()
            ->select('0 AS id, ' . (int) $quantity . ' AS quantity', false)
            ->join('product_variants v', 'v.id = ' . (int) ($variantId ?: 0), 'left', false)
            ->where('p.id', $productId);

        return $this->normalize($builder->get()->getResultArray());
    }

    /** Sengaja tidak difilter: produk nonaktif/terhapus dan produk dari toko yang tutup tetap diambil, lalu ditandai lewat 'available'. */
    private function baseQuery()
    {
        return $this->db->table('products p')
            ->select(
                'p.id AS product_id, p.name, p.price, p.is_vintage, p.store_id, p.is_active, p.deleted_at,
                 s.store_name AS storeName, s.approval_status, s.is_active AS storeActive, v.id AS variant_id, v.size, v.quantity AS stock,
                 (SELECT pi.image_url FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.id ASC LIMIT 1) AS image',
                false
            )
            ->join('stores s', 's.id = p.store_id', 'left');
    }

    private function normalize(array $rows): array
    {
        foreach ($rows as &$row) {
            $image = trim((string) ($row['image'] ?? ''));
            $row['imageSrc'] = $image === ''
                ? base_url('assets/images/products/clothes-1.jpg')
                : (preg_match('#^https?://#i', $image) ? $image : base_url(ltrim($image, '/')));

            $row['available'] = (int) $row['is_active'] === 1 && $row['deleted_at'] === null
                && $row['approval_status'] === 'Approved' && (int) $row['storeActive'] === 1;
            $row['price'] = (float) $row['price'];
            $row['quantity'] = (int) $row['quantity'];
            $row['size'] = (string) ($row['size'] ?? '');
            $row['stock'] = $row['variant_id'] ? (int) $row['stock'] : self::MAX_QTY;
            $row['type'] = ! empty($row['is_vintage']) ? 'Vintage' : 'Ready Stock';
            $row['storeName'] = $row['storeName'] ?: 'Independent Seller';
        }
        unset($row);

        return $rows;
    }
}