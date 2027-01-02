<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Data access for public seller storefront pages.
 *
 * The current project schema guarantees:
 * stores.id, stores.store_name, stores.store_username
 * products.id, products.store_id, products.category_id, products.name,
 * products.description, products.price, products.is_vintage,
 * products.is_featured, products.created_at
 * categories.id, categories.name
 * product_images.id, product_images.product_id, product_images.image_url
 *
 * Optional seller profile fields are read only when they exist in the database.
 */
class StorefrontModel extends Model
{
    protected $table = 'stores';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    private array $storeFields = [];

    public function __construct()
    {
        parent::__construct();
        $this->storeFields = $this->db->getFieldNames('stores') ?: [];
    }

    public function getStoreFields(): array
    {
        return $this->storeFields;
    }

    /** Hanya toko yang buka (Approved dan aktif). Query produk di bawah memakai ID dari sini, jadi tidak mengecek toko lagi. */
    public function findStoreById(int $storeId): ?array
    {
        if ($storeId <= 0) {
            return null;
        }

        $row = $this->db->table('stores')
            ->where('id', $storeId)
            ->where('approval_status', 'Approved')
            ->where('is_active', 1)
            ->get(1)
            ->getRowArray();

        return $row ?: null;
    }

    public function findStoreByIdentifier(string $identifier): ?array
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        if (in_array('store_username', $this->storeFields, true)) {
            $row = $this->db->table('stores')
                ->where('store_username', $identifier)
                ->where('approval_status', 'Approved')
                ->where('is_active', 1)
                ->get(1)
                ->getRowArray();

            if ($row) {
                return $row;
            }
        }

        if (ctype_digit($identifier)) {
            return $this->findStoreById((int) $identifier);
        }

        return null;
    }

    public function getStoreProductCount(int $storeId): int
    {
        return (int) $this->db->table('products')
            ->where('store_id', $storeId)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->countAllResults();
    }

    public function getStoreCategories(int $storeId): array
    {
        return $this->db->table('products p')
            ->select('c.id AS category_id, c.name AS category_name, COUNT(p.id) AS item_count')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.store_id', $storeId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->groupBy(['c.id', 'c.name'])
            ->orderBy('c.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getStoreProducts(
        int $storeId,
        array $filters = [],
        ?int $limit = 12,
        int $offset = 0,
        ?int $excludeProductId = null,
        array $excludeProductIds = []
    ): array {
        $builder = $this->productBuilder($storeId, $filters, $excludeProductId, $excludeProductIds);

        $sort = (string) ($filters['sort'] ?? 'relevance');

        if ($sort === 'price-low') {
            $builder->orderBy('p.price', 'ASC');
        } elseif ($sort === 'price-high') {
            $builder->orderBy('p.price', 'DESC');
        } else {
            $builder->orderBy('p.created_at', 'DESC')
                ->orderBy('p.id', 'DESC');
        }

        if ($limit !== null) {
            $builder->limit(max(1, $limit), max(0, $offset));
        }

        return $builder->get()->getResultArray();
    }

    public function countStoreProducts(
        int $storeId,
        array $filters = [],
        ?int $excludeProductId = null,
        array $excludeProductIds = []
    ): int {
        $builder = $this->db->table('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.store_id', $storeId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null);

        if ($excludeProductId !== null) {
            $builder->where('p.id !=', $excludeProductId);
        }

        $excludeProductIds = array_values(array_unique(array_filter(array_map('intval', $excludeProductIds))));
        if ($excludeProductIds !== []) {
            $builder->whereNotIn('p.id', $excludeProductIds);
        }

        $this->applyProductFilters($builder, $filters);

        return (int) $builder->countAllResults();
    }

    public function getRelatedProducts(
        int $storeId,
        int $productId,
        ?int $categoryId = null,
        int $limit = 4
    ): array {
        $filters = [];

        if ($categoryId !== null && $categoryId > 0) {
            $filters['category_id'] = $categoryId;
        }

        return $this->getStoreProducts(
            $storeId,
            $filters,
            max(1, $limit),
            0,
            $productId
        );
    }

    private function productBuilder(
        int $storeId,
        array $filters = [],
        ?int $excludeProductId = null,
        array $excludeProductIds = []
    ) {
        $builder = $this->db->table('products p')
            ->select("
                p.id,
                p.store_id,
                p.category_id,
                p.name,
                p.description,
                p.price,
                p.is_vintage,
                p.is_featured,
                p.created_at,
                c.name AS category,
                s.store_name AS storeName,
                (
                    SELECT pi.image_url
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.id ASC
                    LIMIT 1
                ) AS image,
                COALESCE(
                    (
                        SELECT SUM(pv.quantity)
                        FROM product_variants pv
                        WHERE pv.product_id = p.id
                    ), 0
                ) AS total_stock
            ", false)
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->join('stores s', 's.id = p.store_id', 'left')
            ->where('p.store_id', $storeId)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null);

        if ($excludeProductId !== null) {
            $builder->where('p.id !=', $excludeProductId);
        }

        $excludeProductIds = array_values(array_unique(array_filter(array_map('intval', $excludeProductIds))));
        if ($excludeProductIds !== []) {
            $builder->whereNotIn('p.id', $excludeProductIds);
        }

        $this->applyProductFilters($builder, $filters);

        return $builder;
    }

    private function applyProductFilters($builder, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $builder->groupStart()
                ->like('p.name', $search)
                ->orLike('p.description', $search)
                ->orLike('c.name', $search)
                ->groupEnd();
        }

        if (!empty($filters['category_id'])) {
            $builder->where('p.category_id', (int) $filters['category_id']);
        }
    }
}