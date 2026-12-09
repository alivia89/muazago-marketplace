<?php
$listing = $listing ?? [
    'title' => 'Shop & Catalog',
    'description' => 'Browse clothing and apparel from independent sellers on MuazaGo.',
    'type' => 'catalog',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => base_url('/')],
        ['label' => 'Clothing'],
        ['label' => 'Catalog'],
    ],
];

$catalogProducts = $catalogProducts ?? [];
$selectedCategory = $selectedCategory ?? '';
$searchTerm = $searchTerm ?? '';

$categoryOptions = [];

foreach ($catalogProducts as $product) {
    $label = trim((string) ($product['category'] ?? 'Other'));

    $slug = strtolower(trim(
        (string) preg_replace('/[^a-z0-9]+/i', '-', $label),
        '-'
    ));

    if ($slug !== '') {
        $categoryOptions[$slug] = $label;
    }
}

ksort($categoryOptions);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title><?= esc($title ?? 'Shop & Catalog - MuazaGo') ?></title>
    <meta name="description" content="Browse clothing, apparel, and independent marketplace products on MuazaGo.">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <link rel="shortcut icon" href="<?= base_url('assets/images/logo/favicon.ico') ?>" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/catalog.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart-modals.css') ?>">
</head>
<body class="muazago-home">
    <?= $this->include('components/header') ?>

    <main
        class="mz-catalog-page"
        data-listing-type="<?= esc($listing['type']) ?>"
    >
        <?= view('components/page-header', [
            'title' => $listing['title'],
            'description' => $listing['description'],
            'breadcrumbs' => $listing['breadcrumbs'],
        ]) ?>

        <div class="mz-container mz-catalog-container">
            <div class="mz-catalog-layout">
                <aside class="mz-catalog-sidebar">
                    <form data-catalog-form>
                        <div class="mz-catalog-filter-heading">
                            <h2><ion-icon name="options-outline"></ion-icon> Advanced Search</h2>
                            <button type="reset" class="mz-catalog-reset">Reset</button>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label for="catalog-keywords">Search Keywords</label>
                            <input id="catalog-keywords" type="search" name="q" data-catalog-search placeholder="Search products..." value="<?= esc($searchTerm) ?>">
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label for="catalog-category">Category</label>
                            <select id="catalog-category" name="category" data-catalog-category>
                                <option value="">All Categories</option>
                                <?php foreach ($categoryOptions as $slug => $label): ?>
                                    <option value="<?= esc($slug) ?>" <?= $selectedCategory === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label for="catalog-subcategory">Sub Category</label>
                            <select id="catalog-subcategory" disabled><option>All Sub Categories</option></select>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label for="catalog-brand">Brand</label>
                            <select id="catalog-brand" disabled><option>All Brands</option></select>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label>Price (USD)</label>
                            <div class="mz-catalog-price-range">
                                <input type="number" min="0" step="0.01" data-catalog-min placeholder="Min" aria-label="Minimum price">
                                <span>—</span>
                                <input type="number" min="0" step="0.01" data-catalog-max placeholder="Max" aria-label="Maximum price">
                            </div>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label>Size</label>
                            <div class="mz-catalog-size-options">
                                <?php foreach (['S', 'M', 'L', 'XL', '2XL'] as $size): ?>
                                    <button type="button" disabled><?= esc($size) ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mz-catalog-filter-field">
                            <label>Color</label>
                            <div class="mz-catalog-color-options">
                                <button type="button" class="is-dark" disabled aria-label="Dark color"></button>
                                <button type="button" class="is-gray" disabled aria-label="Gray color"></button>
                            </div>
                        </div>

                        <?php
                        $futureFilters = [
                            'Gender / Department' => 'All Genders (Men, Women, ...)',
                            'Material / Fabric' => 'All Materials',
                            'Pattern / Print' => 'All Patterns',
                            'Price Negotiation / Offers' => 'All Listings',
                            'Era / Vintage' => 'All Items (Vintage & Modern)',
                            'Condition Type' => 'All Condition Types',
                            'Condition Grade' => 'All Condition Grades',
                            'Seller Location' => 'All Locations',
                        ];
                        ?>
                        <?php foreach ($futureFilters as $label => $placeholder): ?>
                            <div class="mz-catalog-filter-field">
                                <label><?= esc($label) ?></label>
                                <select disabled><option><?= esc($placeholder) ?></option></select>
                            </div>
                        <?php endforeach; ?>

                        <button type="submit" class="mz-catalog-submit">
                            <ion-icon name="search-outline"></ion-icon>
                            Search Products
                        </button>
                    </form>
                </aside>

                <section class="mz-catalog-results" aria-label="Catalog products">
                    <div class="mz-catalog-toolbar">
                        <p>Showing <strong data-catalog-count><?= count($catalogProducts) ?></strong> products</p>
                        <label for="catalog-sort">Sort by
                            <select id="catalog-sort" data-catalog-sort>
                                <option value="newest">Newest first</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="rating">Top Rated</option>
                            </select>
                        </label>
                    </div>

                    <div class="mz-catalog-grid" data-catalog-grid>
                        <?php foreach ($catalogProducts as $product): ?>
                            <?= view('components/catalog-product-card', $product) ?>
                        <?php endforeach; ?>
                    </div>

                    <p class="mz-catalog-empty" data-catalog-empty hidden>No products found. Try changing your filters.</p>
                    <button type="button" class="mz-catalog-load-more" data-catalog-load-more>Load More</button>
                </section>
            </div>
        </div>
    </main>

    <?= $this->include('components/footer') ?>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="<?= base_url('assets/js/homepage.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/catalog.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/wishlist.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/cart-actions.js') ?>" defer></script>
</body>
</html>
