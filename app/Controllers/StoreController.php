<?php

namespace App\Controllers;

use App\Models\StorefrontModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class StoreController extends BaseController
{
    private StorefrontModel $storefrontModel;

    public function __construct()
    {
        $this->storefrontModel = new StorefrontModel();
    }

    public function show(string $identifier)
    {
        $store = $this->storefrontModel->findStoreByIdentifier($identifier);

        if (!$store) {
            throw PageNotFoundException::forPageNotFound('Toko tidak ditemukan.');
        }

        $storeId = (int) ($store['id'] ?? 0);

        if ($storeId <= 0) {
            throw PageNotFoundException::forPageNotFound('Toko tidak valid.');
        }

        $search = trim((string) ($this->request->getGet('q') ?? ''));
        $selectedCategory = trim((string) ($this->request->getGet('category') ?? ''));
        $sort = (string) ($this->request->getGet('sort') ?? 'relevance');

        if (!in_array($sort, ['relevance', 'newest', 'price-low', 'price-high'], true)) {
            $sort = 'relevance';
        }

        $perPage = 12;
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));

        $categoryRows = $this->storefrontModel->getStoreCategories($storeId);
        $categoryMap = [];

        foreach ($categoryRows as $categoryRow) {
            $categoryName = trim((string) ($categoryRow['category_name'] ?? ''));
            if ($categoryName === '') {
                continue;
            }

            $categoryMap[$this->slug($categoryName)] = [
                'id' => (int) ($categoryRow['category_id'] ?? 0),
                'name' => $categoryName,
                'count' => (int) ($categoryRow['item_count'] ?? 0),
            ];
        }

        $selectedCategoryId = null;
        if ($selectedCategory !== '' && isset($categoryMap[$selectedCategory])) {
            $selectedCategoryId = $categoryMap[$selectedCategory]['id'];
        } else {
            $selectedCategory = '';
        }

        $filters = [
            'search' => $search,
            'category_id' => $selectedCategoryId,
            'sort' => $sort,
        ];

        $totalItems = $this->storefrontModel->countStoreProducts($storeId, $filters);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $products = $this->storefrontModel->getStoreProducts(
            $storeId,
            $filters,
            $perPage,
            $offset
        );

        $userId = (int) session()->get('user_id');
        $wishlistedIds = $this->getWishlistedProductIds(
            $userId,
            array_map(static fn ($product) => (int) $product['id'], $products)
        );

        $products = $this->prepareCardProducts($products, $wishlistedIds);

        $storeName = trim((string) ($store['store_name'] ?? 'Independent Store'));
        $storeUsername = trim((string) ($store['store_username'] ?? ''));

        $storeLogo = $this->firstValue($store, [
            'store_logo', 'logo', 'logo_url', 'profile_image', 'avatar', 'image_url',
        ]);

        $storeBanner = $this->firstValue($store, [
            'store_banner', 'banner_image', 'banner_url', 'cover_image', 'cover_url', 'banner',
        ]);

        $storeLocation = $this->firstValue($store, [
            'country', 'store_location', 'location', 'city', 'address',
        ]);

        $storeDescription = $this->firstValue($store, [
            'store_description', 'description', 'bio',
        ]);

        $verifiedRaw = $this->firstValue($store, [
            'is_verified', 'verified', 'store_verified', 'verification_status',
        ]);

        $verified = in_array(
            strtolower(trim((string) $verifiedRaw)),
            ['1', 'true', 'yes', 'verified', 'approved'],
            true
        );

        foreach ($products as &$storeProduct) {
            $storeProduct['storeVerified'] = $verified;
        }
        unset($storeProduct);

        // stores.is_active sengaja tidak dibaca: itu tombol admin (6.4), bukan label untuk pembeli
        $activeRaw = $this->firstValue($store, [
            'active', 'store_status', 'status',
        ]);

        $activeKnown = $activeRaw !== '';
        $active = in_array(
            strtolower(trim((string) $activeRaw)),
            ['1', 'true', 'yes', 'active', 'approved'],
            true
        );

        $createdAt = $this->firstValue($store, ['created_at', 'joined_at']);
        $createdYear = '';
        if ($createdAt !== '' && strtotime($createdAt) !== false) {
            $createdYear = date('Y', strtotime($createdAt));
        }

        $storeUrl = $storeUsername !== ''
            ? site_url('store/' . rawurlencode($storeUsername))
            : site_url('store/' . $storeId);

        $query = [
            'q' => $search,
            'category' => $selectedCategory,
            'sort' => $sort,
        ];

        return view('store/show', [
            'title' => $storeName . ' Store - MuazaGo',
            'store' => $store,
            'storeId' => $storeId,
            'storeName' => $storeName,
            'storeUsername' => $storeUsername,
            'storeLogo' => $storeLogo,
            'storeBanner' => $storeBanner,
            'storeLocation' => $storeLocation,
            'storeDescription' => $storeDescription,
            'storeVerified' => $verified,
            'storeActiveKnown' => $activeKnown,
            'storeActive' => $active,
            'storeCreatedYear' => $createdYear,
            'storeUrl' => $storeUrl,
            'storeCategories' => $categoryMap,
            'catalogProducts' => $products,
            'totalItems' => $totalItems,
            'searchTerm' => $search,
            'selectedCategory' => $selectedCategory,
            'sort' => $sort,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'queryParams' => $query,
        ]);
    }

    private function firstValue(array $row, array $candidates): string
    {
        foreach ($candidates as $candidate) {
            if (array_key_exists($candidate, $row) && $row[$candidate] !== null) {
                $value = trim((string) $row[$candidate]);
                if ($value !== '') {
                    return $value;
                }
            }
        }

        return '';
    }

    private function getWishlistedProductIds(int $userId, array $productIds): array
    {
        if ($userId <= 0 || $productIds === []) {
            return [];
        }

        $rows = db_connect()->table('wishlists')
            ->select('product_id')
            ->where('user_id', $userId)
            ->whereIn('product_id', $productIds)
            ->get()
            ->getResultArray();

        return array_flip(array_map(
            'intval',
            array_column($rows, 'product_id')
        ));
    }

    private function prepareCardProducts(array $products, array $wishlistedIds): array
    {
        foreach ($products as &$product) {
            $productId = (int) ($product['id'] ?? 0);
            $product['id'] = $productId;
            $product['image'] = trim((string) ($product['image'] ?? ''));

            if ($product['image'] === '') {
                $product['image'] = 'assets/images/products/clothes-1.jpg';
            }

            $product['category'] = trim((string) ($product['category'] ?? 'Apparel'));
            $product['storeName'] = trim((string) ($product['storeName'] ?? ''));
            $product['price'] = '$' . number_format((float) ($product['price'] ?? 0), 2, '.', ',');
            $product['oldPrice'] = '';
            $product['rating'] = 0;
            $product['badge'] = (int) ($product['is_vintage'] ?? 0) === 1
                ? 'Vintage'
                : 'Ready Stock';
            $product['isWishlisted'] = isset($wishlistedIds[$productId]);
        }
        unset($product);

        return $products;
    }

    private function slug(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);

        return trim((string) $value, '-');
    }
}