<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table = 'wishlists';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'product_id',
    ];

    public function countForUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        // Produk nonaktif/terhapus dan produk dari toko yang tutup tidak dihitung, supaya cocok dengan getProductsForUser().
        return $this->db->table('wishlists w')
            ->join('products p', 'p.id = w.product_id')
            ->join('stores s', 's.id = p.store_id')
            ->where('w.user_id', $userId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->where('s.approval_status', 'Approved')
            ->where('s.is_active', 1)
            ->countAllResults();
    }

    /**
     * Returns saved products for a user.
     *
     * The product image is selected from the first product_images row.
     * The schema supplied for MuazaGo does not define old_price or rating
     * columns on products, so this method intentionally does not fabricate them.
     */
    public function getProductsForUser(int $userId, ?int $limit = null): array
    {
        if ($userId <= 0) {
            return [];
        }

        $builder = $this->db->table('wishlists w')
            ->select(
                'w.id AS wishlist_id,
                 p.id,
                 p.name,
                 p.price,
                 p.store_id,
                 p.is_vintage,
                 c.name AS category,
                 s.store_name AS storeName,
                 (
                    SELECT pi.image_url
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.id ASC
                    LIMIT 1
                 ) AS image',
                false
            )
            ->join('products p', 'p.id = w.product_id')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->join('stores s', 's.id = p.store_id', 'left')
            ->where('w.user_id', $userId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->where('s.approval_status', 'Approved')
            ->where('s.is_active', 1)
            ->orderBy('w.id', 'DESC');

        if ($limit !== null) {
            $builder->limit(max(1, $limit));
        }

        return $builder->get()->getResultArray();
    }
}
