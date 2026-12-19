<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    /**
     * Homepage.
     */
    
    public function index()
    {
        // Gunakan satu sumber data yang sama dengan Catalog.
        $products = $this->getProductsForViews();

        // READY STOCK: is_vintage = 0
        $readyStockProducts = array_values(
            array_filter($products, fn($p) => (int) $p['is_vintage'] === 0)
        );

        // VINTAGE: is_vintage = 1
        $vintageProducts = array_values(
            array_filter($products, fn($p) => (int) $p['is_vintage'] === 1)
        );

        $data = [
            'title' => 'MuazaGo - Marketplace',

            // Semua produk untuk New Arrivals.
            'catalogProducts' => $products,
            'arrivalProducts' => $products,

            // Koleksi produk.
            'readyStockProducts' => $readyStockProducts,
            'vintageProducts' => $vintageProducts,

            // Belum ada sistem harga diskon.
            'promotions' => [],

            // Filter kategori otomatis dari database.
            'homeCategories' => $this->buildCategoryFilters($products),
        ];

        return view('home/index', $data);
    }



    /**
     * Catalog page.
     */
    public function catalog()
    {
        return $this->renderListing('catalog');
    }


    /**
     * Ready Stock collection (is_vintage = 0).
     */
    public function readyStock()
    {
        return $this->renderListing('ready-stock');
    }


    public function promotions()
    {
        return $this->renderListing('promotions');
    }


    public function mensFashion()
    {
        return $this->renderListing('mens-fashion');
    }


    public function womensFashion()
    {
        return $this->renderListing('womens-fashion');
    }


    public function streetwearDrops()
    {
        return $this->renderListing('streetwear-drops');
    }


    public function vintageArchive()
    {
        return $this->renderListing('vintage-archive');
    }


    /**
     * Reusable listing pages.
     */
    private function renderListing(string $page)
    {
        $pages = [

            'catalog' => [
                'title' => 'Shop & Catalog',
                'description' => 'Browse clothing and apparel from independent sellers on MuazaGo.',
                'activeNav' => 'categories',
                'breadcrumbs' => ['Clothing', 'Catalog'],
            ],

            'ready-stock' => [
                'title' => 'Ready Stock',
                'description' => 'Browse available non-vintage apparel from independent sellers.',
                'activeNav' => 'categories',
                'breadcrumbs' => ['Ready Stock'],
            ],

            'promotions' => [
                'title' => 'Promotions',
                'description' => 'Special offers will appear here when sellers publish discounted prices.',
                'activeNav' => 'promotions',
                'breadcrumbs' => ['Promotions'],
            ],

            'mens-fashion' => [
                'title' => "Men's Fashion",
                'description' => 'This collection will be available when sellers provide product gender information.',
                'activeNav' => 'mens-fashion',
                'breadcrumbs' => ["Men's Fashion"],
            ],

            'womens-fashion' => [
                'title' => "Women's Fashion",
                'description' => 'This collection will be available when sellers provide product gender information.',
                'activeNav' => 'womens-fashion',
                'breadcrumbs' => ["Women's Fashion"],
            ],

            'streetwear-drops' => [
                'title' => 'Streetwear Drops',
                'description' => 'Streetwear products will appear here when sellers provide style information.',
                'activeNav' => 'streetwear-drops',
                'breadcrumbs' => ['Streetwear Drops'],
            ],

            'vintage-archive' => [
                'title' => 'Vintage Archive',
                'description' => 'Explore unique vintage and preloved apparel pieces.',
                'activeNav' => 'vintage-archive',
                'breadcrumbs' => ['Vintage Archive'],
            ],
        ];

        if (!isset($pages[$page])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Filter both collections in MySQL, not only in the PHP view.
        // This prevents Ready Stock and Vintage Archive from showing
        // the same unfiltered catalog.
        switch ($page) {

            case 'catalog':
                $products = $this->getProductsForViews();
                break;

            case 'ready-stock':
                $products = $this->getProductsForViews([
                    'vintage' => 0,
                ]);
                break;

            case 'vintage-archive':
                $products = $this->getProductsForViews([
                    'vintage' => 1,
                ]);
                break;

            default:
                // These collections need additional database fields.
                $products = [];
                break;
        }

        $breadcrumbs = [
            [
                'label' => 'Home',
                'href' => base_url('/'),
            ],
        ];

        foreach ($pages[$page]['breadcrumbs'] as $label) {
            $breadcrumbs[] = [
                'label' => $label,
            ];
        }

        $data = [
            'title' => $pages[$page]['title'] . ' - MuazaGo',

            'activeNav' => $pages[$page]['activeNav'],

            'catalogProducts' => $products,

            'selectedCategory' => $this->slug(
                (string) ($this->request->getGet('category') ?? '')
            ),

            'searchTerm' => trim(
                (string) ($this->request->getGet('q') ?? '')
            ),

            'listing' => [
                'title' => $pages[$page]['title'],
                'description' => $pages[$page]['description'],
                'type' => $page,
                'breadcrumbs' => $breadcrumbs,
            ],
        ];

        return view('catalog/index', $data);
    }


    /**
     * Get products directly from MySQL
     * and prepare the data for existing view components.
     */
    private function getProductsForViews(array $filters = []): array
    {
        $productModel = new ProductModel();

        $products = $productModel->getCatalogProducts($filters);

        // Produk yang sudah di-like user (untuk ikon hati yang menyala)
        $wishlistedIds = [];
        $userId = (int) session()->get('user_id');

        if ($userId > 0) {
            $wishRows = db_connect()
                ->table('wishlists')
                ->select('product_id')
                ->where('user_id', $userId)
                ->get()
                ->getResultArray();

            $wishlistedIds = array_flip(
                array_map('intval', array_column($wishRows, 'product_id'))
            );
        }

        foreach ($products as &$product) {

            $product['id'] = (int) $product['id'];

            $product['isWishlisted'] = isset($wishlistedIds[$product['id']]);

            $product['category'] = trim(
                (string) ($product['category'] ?? 'Apparel')
            );

            $product['storeName'] = trim(
                (string) ($product['storeName'] ?? '')
            );

            $product['image'] = trim(
                (string) ($product['image'] ?? '')
            );

            $product['hoverImage'] = trim(
                (string) ($product['hoverImage'] ?? '')
            );

            // Database price is numeric.
            // Existing UI uses USD formatting.
            $product['price'] = '$' . number_format(
                (float) $product['price'],
                2,
                '.',
                ','
            );

            // No discount field in the current database.
            $product['oldPrice'] = '';

            // No review table yet.
            $product['rating'] = 0;

            // Product type badge.
            $product['badge'] =
                (int) $product['is_vintage'] === 1
                    ? 'Vintage'
                    : 'Ready Stock';

            $product['categoryKey'] = $this->slug(
                $product['category']
            );

            $product['isVintage'] =
                (int) $product['is_vintage'];

            $product['total_stock'] =
                (int) ($product['total_stock'] ?? 0);
        }

        unset($product);

        return $products;
    }


    /**
     * Build dynamic homepage category filters.
     */
    private function buildCategoryFilters(array $products): array
    {
        $categories = [];

        foreach ($products as $product) {

            $name = trim(
                (string) ($product['category'] ?? '')
            );

            $slug = $this->slug($name);

            if ($slug !== '') {
                $categories[$slug] = [
                    'slug' => $slug,
                    'name' => $name,
                ];
            }
        }

        ksort($categories);

        return array_values($categories);
    }


    /**
     * Generate URL-friendly category slug.
     */
    private function slug(string $value): string
    {
        $value = strtolower(trim($value));

        $value = preg_replace(
            '/[^a-z0-9]+/',
            '-',
            $value
        );

        return trim((string) $value, '-');
    }
}