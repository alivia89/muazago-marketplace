<?php
$storeName = $storeName ?? 'Independent Store';
$storeUsername = $storeUsername ?? '';
$storeUrl = $storeUrl ?? current_url();
$storeLocation = trim((string) ($storeLocation ?? ''));
$storeDescription = trim((string) ($storeDescription ?? ''));
$storeVerified = (bool) ($storeVerified ?? false);
$storeActiveKnown = (bool) ($storeActiveKnown ?? false);
$storeActive = (bool) ($storeActive ?? false);
$storeCreatedYear = (string) ($storeCreatedYear ?? '');
$storeLogo = trim((string) ($storeLogo ?? ''));
$storeBanner = trim((string) ($storeBanner ?? 'assets/images/banner-1.jpg'));
$storeCategories = $storeCategories ?? [];
$catalogProducts = $catalogProducts ?? [];
$totalItems = (int) ($totalItems ?? 0);
$searchTerm = (string) ($searchTerm ?? '');
$selectedCategory = (string) ($selectedCategory ?? '');
$sort = (string) ($sort ?? 'relevance');
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
$queryParams = $queryParams ?? [];

$storeInitials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        if ($part !== '') {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
    }

    return $initials !== '' ? $initials : 'MZ';
};

$storeAssetUrl = static function (string $path): string {
    $path = trim($path);

    if ($path === '') {
        return '';
    }

    return preg_match('#^https?://#i', $path)
        ? $path
        : base_url(ltrim($path, '/'));
};

$bannerUrl = $storeAssetUrl($storeBanner);
$logoUrl = $storeAssetUrl($storeLogo);

$baseStoreUrl = $storeUrl;
$paginationUrl = static function (int $page) use ($baseStoreUrl, $queryParams): string {
    $params = array_filter(
        $queryParams + ['page' => $page],
        static fn ($value) => $value !== '' && $value !== null
    );
    $params['page'] = $page;

    return $baseStoreUrl . '?' . http_build_query($params);
};

$categoryUrl = static function (string $slug) use ($baseStoreUrl, $searchTerm, $sort): string {
    $params = ['q' => $searchTerm, 'sort' => $sort];

    if ($slug !== '') {
        $params['category'] = $slug;
    }

    return $baseStoreUrl . '?' . http_build_query(array_filter(
        $params,
        static fn ($value) => $value !== ''
    ));
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title ?? ($storeName . ' Store - MuazaGo')) ?></title>
    <meta name="description" content="<?= esc($storeDescription !== '' ? mb_substr($storeDescription, 0, 155) : 'Browse products from ' . $storeName . ' on MuazaGo.') ?>">

    <link rel="shortcut icon" href="<?= base_url('assets/images/logo/favicon.ico') ?>" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/catalog.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/storefront.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart-modals.css') ?>">
</head>
<body class="muazago-home mz-store-body">
<?= $this->include('components/header') ?>

<main class="mz-store-page" data-store-page>
    <div class="mz-container mz-store-container">

        <div class="mz-store-banner" role="img" aria-label="<?= esc($storeName) ?> store banner">
            <img src="<?= esc($bannerUrl !== '' ? $bannerUrl : base_url('assets/images/banner-1.jpg')) ?>" alt="" loading="eager">
            <div class="mz-store-banner-overlay"></div>
        </div>

        <section class="mz-store-profile" aria-label="Store profile">
            <div class="mz-store-identity">
                <div class="mz-store-avatar">
                    <?php if ($logoUrl !== ''): ?>
                        <img src="<?= esc($logoUrl) ?>" alt="<?= esc($storeName) ?> logo">
                    <?php else: ?>
                        <span><?= esc($storeInitials($storeName)) ?></span>
                    <?php endif; ?>
                </div>

                <div class="mz-store-profile-copy">
                    <div class="mz-store-name-line">
                        <h1><?= esc($storeName) ?></h1>
                        <?php if ($storeVerified): ?>
                            <span class="mz-store-verified"><ion-icon name="shield-checkmark"></ion-icon> Verified Store</span>
                        <?php endif; ?>
                        <?php if ($storeActiveKnown): ?>
                            <span class="mz-store-status <?= $storeActive ? 'is-active' : 'is-inactive' ?>">
                                <i></i><?= $storeActive ? 'Active' : 'Inactive' ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($storeUsername !== ''): ?>
                        <p class="mz-store-handle">@<?= esc($storeUsername) ?></p>
                    <?php endif; ?>

                    <div class="mz-store-meta">
                        <?php if ($storeLocation !== ''): ?>
                            <span><ion-icon name="location-outline"></ion-icon><?= esc($storeLocation) ?></span>
                        <?php endif; ?>
                        <span><ion-icon name="cube-outline"></ion-icon><?= number_format($totalItems) ?> Items</span>
                        <?php if ($storeCreatedYear !== ''): ?>
                            <span><ion-icon name="calendar-outline"></ion-icon>Selling since <?= esc($storeCreatedYear) ?></span>
                        <?php endif; ?>
                        <span><ion-icon name="star-outline"></ion-icon>No reviews yet</span>
                    </div>

                    <?php if ($storeDescription !== ''): ?>
                        <p class="mz-store-description"><?= esc($storeDescription) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mz-store-actions">
                <span class="mz-store-owner-note">
                    <ion-icon name="storefront-outline"></ion-icon>
                    Independent seller
                </span>
                <div class="mz-store-action-buttons">
                    <button type="button" class="mz-store-outline-button" data-store-action="message">
                        <ion-icon name="chatbubble-outline"></ion-icon> Message
                    </button>
                    <button type="button" class="mz-store-outline-button" data-store-action="follow">
                        <ion-icon name="heart-outline"></ion-icon> Follow
                    </button>
                    <button type="button" class="mz-store-icon-button" data-store-share aria-label="Share store" title="Share store">
                        <ion-icon name="share-social-outline"></ion-icon>
                    </button>
                </div>
            </div>
        </section>

        <nav class="mz-store-tabs" aria-label="Store sections">
            <a class="is-active" href="#store-items" data-store-tab-link="items">
                Items (<?= number_format($totalItems) ?>)
            </a>
            <a href="#store-reviews" data-store-tab-link="reviews">
                Reviews (0)
            </a>
        </nav>

        <section class="mz-store-items-section" id="store-items" data-store-tab-panel="items">
            <div class="mz-store-layout">
                <aside class="mz-store-sidebar">
                    <div class="mz-store-category-panel">
                        <h2>Categories</h2>
                        <a class="mz-store-category-link <?= $selectedCategory === '' ? 'is-active' : '' ?>" href="<?= esc($categoryUrl('')) ?>">
                            <span>All Items</span>
                            <small><?= number_format($totalItems) ?></small>
                        </a>

                        <?php foreach ($storeCategories as $slug => $category): ?>
                            <a class="mz-store-category-link <?= $selectedCategory === $slug ? 'is-active' : '' ?>" href="<?= esc($categoryUrl($slug)) ?>">
                                <span><?= esc($category['name']) ?></span>
                                <small><?= number_format((int) $category['count']) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="mz-store-protection">
                        <ion-icon name="shield-checkmark-outline"></ion-icon>
                        <strong>MuazaGo Protection</strong>
                        <p>Review marketplace terms and order details before completing a purchase.</p>
                    </div>
                </aside>

                <div class="mz-store-products-area">
                    <form class="mz-store-toolbar" method="get" action="<?= esc($storeUrl) ?>">
                        <label class="mz-store-search">
                            <span class="sr-only">Search this store</span>
                            <input type="search" name="q" value="<?= esc($searchTerm) ?>" placeholder="Search this shop...">
                            <?php if ($selectedCategory !== ''): ?>
                                <input type="hidden" name="category" value="<?= esc($selectedCategory) ?>">
                            <?php endif; ?>
                            <input type="hidden" name="sort" value="<?= esc($sort) ?>">
                            <button type="submit" aria-label="Search this store"><ion-icon name="search-outline"></ion-icon></button>
                        </label>

                        <label class="mz-store-sort">
                            <span>Sort by:</span>
                            <select name="sort" data-store-sort>
                                <option value="relevance" <?= $sort === 'relevance' ? 'selected' : '' ?>>Relevance</option>
                                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                                <option value="price-low" <?= $sort === 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price-high" <?= $sort === 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                            </select>
                        </label>
                    </form>

                    <div class="mz-store-results-line">
                        <span>Showing <strong><?= count($catalogProducts) ?></strong> of <strong><?= number_format($totalItems) ?></strong> items</span>
                        <?php if ($searchTerm !== '' || $selectedCategory !== ''): ?>
                            <a href="<?= esc($storeUrl) ?>">Clear filters</a>
                        <?php endif; ?>
                    </div>

                    <?php if ($catalogProducts !== []): ?>
                        <div class="mz-store-product-grid">
                            <?php foreach ($catalogProducts as $product): ?>
                                <?= view('components/store-product-card', $product) ?>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($totalPages > 1): ?>
                            <nav class="mz-store-pagination" aria-label="Store product pages">
                                <?php if ($currentPage > 1): ?>
                                    <a href="<?= esc($paginationUrl($currentPage - 1)) ?>" aria-label="Previous page">
                                        <ion-icon name="chevron-back-outline"></ion-icon>
                                    </a>
                                <?php endif; ?>

                                <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                                    <a class="<?= $pageNumber === $currentPage ? 'is-active' : '' ?>" href="<?= esc($paginationUrl($pageNumber)) ?>">
                                        <?= $pageNumber ?>
                                    </a>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="<?= esc($paginationUrl($currentPage + 1)) ?>" aria-label="Next page">
                                        <ion-icon name="chevron-forward-outline"></ion-icon>
                                    </a>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="mz-store-empty">
                            <ion-icon name="search-outline"></ion-icon>
                            <h2>No products found</h2>
                            <p>Try another keyword or select a different category.</p>
                            <a href="<?= esc($storeUrl) ?>">View all items</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="mz-store-reviews-section" id="store-reviews" data-store-tab-panel="reviews" hidden>
            <div class="mz-store-empty">
                <ion-icon name="chatbox-ellipses-outline"></ion-icon>
                <h2>No store reviews yet</h2>
                <p>Customer reviews will appear here when the review feature is available.</p>
            </div>
        </section>

        <div class="mz-store-toast" data-store-toast role="status" aria-live="polite" hidden></div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="<?= base_url('assets/js/homepage.js') ?>" defer></script>
<script src="<?= base_url('assets/js/wishlist.js') ?>" defer></script>
<script src="<?= base_url('assets/js/cart-actions.js') ?>" defer></script>
<script src="<?= base_url('assets/js/product-share.js') ?>" defer></script>
<script src="<?= base_url('assets/js/storefront.js') ?>" defer></script>
</body>
</html>