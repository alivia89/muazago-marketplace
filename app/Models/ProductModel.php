<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'store_id',
        'category_id',
        'name',
        'description',
        'price',
        'is_vintage',
        'is_featured',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    /**
     * Get all products for Homepage and Catalog.
     */
    public function getCatalogProducts(array $filters = []): array
    {
        $builder = db_connect()->table('products p');

        $builder->select("
            p.id,
            p.store_id,
            p.category_id,
            p.name,
            p.description,
            p.price,
            p.is_vintage,
            p.is_featured,
            p.created_at,
            p.updated_at,

            c.name AS category,
            s.store_name AS storeName,

            (
                SELECT pi.image_url
                FROM product_images pi
                WHERE pi.product_id = p.id
                ORDER BY pi.id ASC
                LIMIT 1
            ) AS image,

            (
                SELECT pi.image_url
                FROM product_images pi
                WHERE pi.product_id = p.id
                ORDER BY pi.id ASC
                LIMIT 1 OFFSET 1
            ) AS hoverImage,

            COALESCE(
                (
                    SELECT SUM(pv.quantity)
                    FROM product_variants pv
                    WHERE pv.product_id = p.id
                ), 0
            ) AS total_stock

        ", false);

        $builder->join(
            'categories c',
            'c.id = p.category_id',
            'left'
        );

        $builder->join(
            'stores s',
            's.id = p.store_id',
            'left'
        );

        // Hanya produk aktif, belum dihapus seller, dan tokonya masih buka (lihat isAvailable()).
        $builder->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->where('s.approval_status', 'Approved')
            ->where('s.is_active', 1);

        // Filter vintage / ready stock.
        if (array_key_exists('vintage', $filters)) {
            $builder->where(
                'p.is_vintage',
                (int) $filters['vintage']
            );
        }

        // Filter by category ID.
        if (!empty($filters['category_id'])) {
            $builder->where(
                'p.category_id',
                (int) $filters['category_id']
            );
        }

        // Search product name, description, or category.
        if (!empty($filters['search'])) {
            $keyword = trim((string) $filters['search']);

            $builder->groupStart()
                ->like('p.name', $keyword)
                ->orLike('p.description', $keyword)
                ->orLike('c.name', $keyword)
                ->groupEnd();
        }

        return $builder
            ->orderBy('p.created_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();
    }


    /**
     * Apakah pembeli boleh melihat dan membeli produk ini: produknya aktif dan belum dihapus,
     * dan tokonya Approved serta tidak dinonaktifkan admin. Syarat yang sama dipakai di semua query pembeli.
     */
    public static function isAvailable(int $productId): bool
    {
        return db_connect()->table('products p')
            ->join('stores s', 's.id = p.store_id')
            ->where('p.id', $productId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->where('s.approval_status', 'Approved')
            ->where('s.is_active', 1)
            ->countAllResults() > 0;
    }


    /**
     * Get product detail with category and seller.
     */
    public function getProductDetail(int $productId): ?array
    {
        return $this
            ->select("
                products.*,
                categories.name AS category_name,
                stores.store_name,
                stores.store_username
            ")
            ->join(
                'categories',
                'categories.id = products.category_id',
                'left'
            )
            ->join(
                'stores',
                'stores.id = products.store_id',
                'left'
            )
            ->where('products.id', $productId)
            ->where('products.is_active', 1)
            ->where('products.deleted_at', null)
            ->where('stores.approval_status', 'Approved')
            ->where('stores.is_active', 1)
            ->first();
    }


    /**
     * Get product gallery.
     */
    public function getProductImages(int $productId): array
    {
        return db_connect()
            ->table('product_images')
            ->select('id, image_url')
            ->where('product_id', $productId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }


    /**
     * Get available sizes and stock.
     */
    public function getProductVariants(int $productId): array
    {
        return db_connect()
            ->table('product_variants')
            ->select('id, size, quantity')
            ->where('product_id', $productId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getHomepageProducts(): array
    {
        return $this
            ->select('
                products.id,
                products.name,
                products.description,
                products.price,
                products.is_vintage,
                products.is_featured,
                categories.name AS category,
                stores.store_name,
                (
                    SELECT image_url
                    FROM product_images
                    WHERE product_images.product_id = products.id
                    ORDER BY id ASC
                    LIMIT 1
                ) AS image
            ')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('stores', 'stores.id = products.store_id', 'left')
            ->where('products.is_active', 1)
            ->where('products.deleted_at', null)
            ->where('stores.approval_status', 'Approved')
            ->where('stores.is_active', 1)
            ->orderBy('products.id', 'ASC')
            ->findAll();
    }
}
