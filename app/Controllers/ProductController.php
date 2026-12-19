<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\StorefrontModel;
use App\Models\WishlistModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected ProductModel $productModel;
    protected StorefrontModel $storefrontModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->storefrontModel = new StorefrontModel();
    }

    public function show($id)
    {
        $productId = (int) $id;
        $product = $this->productModel->getProductDetail($productId);

        if (!$product) {
            throw PageNotFoundException::forPageNotFound(
                'Produk tidak ditemukan.'
            );
        }

        $images = $this->productModel->getProductImages($productId);
        $variants = $this->productModel->getProductVariants($productId);

        $userId = (int) session()->get('user_id');
        $isWishlisted = false;

        if ($userId > 0) {
            $isWishlisted = (new WishlistModel())
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->countAllResults() > 0;
        }

        $storeId = (int) ($product['store_id'] ?? 0);
        $store = $storeId > 0
            ? $this->storefrontModel->findStoreById($storeId)
            : null;

        $storeName = trim((string) ($store['store_name'] ?? $product['store_name'] ?? 'Independent Seller'));
        $storeUsername = trim((string) ($store['store_username'] ?? $product['store_username'] ?? ''));

        $storeUrl = $storeUsername !== ''
            ? site_url('store/' . rawurlencode($storeUsername))
            : ($storeId > 0 ? site_url('store/' . $storeId) : site_url('catalog'));

        $relatedRows = [];
        $otherRows = [];

        if ($storeId > 0) {
            $categoryId = (int) ($product['category_id'] ?? 0);

            $relatedRows = $this->storefrontModel->getRelatedProducts(
                $storeId,
                $productId,
                $categoryId > 0 ? $categoryId : null,
                4
            );

            $relatedProductIds = array_map(
                static fn ($row) => (int) $row['id'],
                $relatedRows
            );

            $otherRows = $this->storefrontModel->getStoreProducts(
                $storeId,
                ['sort' => 'relevance'],
                6,
                0,
                $productId,
                $relatedProductIds
            );
        }

        $relatedIds = array_map(
            static fn ($row) => (int) $row['id'],
            array_merge($relatedRows, $otherRows)
        );

        $wishlistedIds = [];
        if ($userId > 0 && $relatedIds !== []) {
            $wishRows = db_connect()->table('wishlists')
                ->select('product_id')
                ->where('user_id', $userId)
                ->whereIn('product_id', array_values(array_unique($relatedIds)))
                ->get()
                ->getResultArray();

            $wishlistedIds = array_flip(array_map(
                'intval',
                array_column($wishRows, 'product_id')
            ));
        }

        $relatedProducts = $this->prepareCardProducts($relatedRows, $wishlistedIds);
        $otherStoreProducts = $this->prepareCardProducts($otherRows, $wishlistedIds);

        $verifiedRaw = $this->firstValue($store ?? [], [
            'is_verified', 'verified', 'store_verified', 'verification_status',
        ]);

        $storeVerified = in_array(
            strtolower(trim($verifiedRaw)),
            ['1', 'true', 'yes', 'verified', 'approved'],
            true
        );

        foreach ($relatedProducts as &$relatedProduct) {
            $relatedProduct['storeVerified'] = $storeVerified;
        }
        unset($relatedProduct);

        foreach ($otherStoreProducts as &$otherStoreProduct) {
            $otherStoreProduct['storeVerified'] = $storeVerified;
        }
        unset($otherStoreProduct);

        $storeLogo = $this->firstValue($store ?? [], [
            'store_logo', 'logo', 'logo_url', 'profile_image', 'avatar', 'image_url',
        ]);

        return view('product/detail', [
            'title' => $product['name'] . ' - MuazaGo',
            'product' => $product,
            'productImages' => $images,
            'productVariants' => $variants,
            'isWishlisted' => $isWishlisted,
            'storeProfile' => $store ?? [],
            'storeName' => $storeName,
            'storeUsername' => $storeUsername,
            'storeUrl' => $storeUrl,
            'storeVerified' => $storeVerified,
            'storeLogo' => $storeLogo,
            'storeProductCount' => $storeId > 0
                ? $this->storefrontModel->getStoreProductCount($storeId)
                : 0,
            'relatedProducts' => $relatedProducts,
            'otherStoreProducts' => $otherStoreProducts,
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
}