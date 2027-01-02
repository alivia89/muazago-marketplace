<?php

namespace App\Models;

use CodeIgniter\Model;

class SellerProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public function approvedStoreId(int $userId): int
    {
        if ($userId < 1) {
            return 0;
        }

        $stores = $this->db->table('stores')->select('id')
            ->where('user_id', $userId)->where('approval_status', 'Approved')->where('is_active', 1)
            ->get(2)->getResultArray();

        return count($stores) === 1 ? (int) $stores[0]['id'] : 0;
    }

    private function inventory(int $storeId)
    {
        return $this->db->table('products p')
            ->select("p.id, p.store_id, p.name, p.description, p.category_id,
                p.price, p.product_condition, p.product_type, p.stock, p.is_active,
                CASE
                    WHEN p.product_type = 'single' THEN p.stock
                    WHEN p.product_type = 'variant' THEN
                        (SELECT SUM(v.quantity) FROM product_variants v WHERE v.product_id = p.id)
                    ELSE NULL
                END AS total_stock,
                c.name AS category_name,
                (SELECT pi.image_url FROM product_images pi
                    WHERE pi.product_id = p.id ORDER BY pi.id ASC LIMIT 1) AS main_image", false)
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.store_id', $storeId)
            // Produk nonaktif tetap tampil untuk seller, yang terhapus tidak.
            ->where('p.deleted_at', null);
    }

    private function formatRow(array $row): array
    {
        foreach (['id', 'store_id', 'stock', 'total_stock', 'is_active'] as $field) {
            if ($row[$field] !== null) {
                $row[$field] = (int) $row[$field];
            }
        }
        $row['status'] = $row['is_active'] === 1 ? 'Active' : 'Inactive';
        $total = $row['total_stock'];
        $row['availability'] = $total === null || $total < 0
            ? 'Check inventory'
            : ($total === 0 ? 'Sold Out' : 'Available');

        return $row;
    }

    /** $search mencari di nama produk. */
    public function listForStore(int $storeId, string $search = ''): array
    {
        $builder = $this->inventory($storeId);

        if ($search !== '') {
            // like() menambah ESCAPE '!' tetapi tidak mengubah isinya, jadi %, _ dan ! diamankan di sini
            $builder->like('p.name', strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']));
        }

        $rows = $builder->orderBy('p.id', 'DESC')->get()->getResultArray();

        return array_map([$this, 'formatRow'], $rows);
    }

    public function detailForStore(int $storeId, int $id): ?array
    {
        $row = $this->inventory($storeId)->where('p.id', $id)->get(1)->getRowArray();
        if (! $row) {
            return null;
        }

        $product = $this->formatRow($row);
        $product['variants'] = $product['product_type'] === 'variant'
            ? $this->db->table('product_variants')->select('id, size, quantity')
                ->where('product_id', $id)->orderBy('id', 'ASC')->get()->getResultArray()
            : [];
        $product['images'] = $this->db->table('product_images')->select('id, image_url')
            ->where('product_id', $id)->orderBy('id', 'ASC')->get()->getResultArray();

        return $product;
    }
}
