<?php
$promotions = $promotions ?? [];
$arrivalProducts = $arrivalProducts ?? [];
$homeCategories = $homeCategories ?? [];
$readyStockProducts = $readyStockProducts ?? [];
$vintageProducts = $vintageProducts ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'MuazaGo - Independent Clothing Marketplace') ?></title>

    <meta name="description" content="Discover independent clothing labels, new arrivals, streetwear, and timeless apparel on MuazaGo.">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <link rel="shortcut icon" href="<?= base_url('assets/images/logo/favicon.ico') ?>" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/pages.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart-modals.css') ?>">

</head>

<body class="muazago-home">

    <?= $this->include('components/header') ?>

    <main>

        <?= $this->include('home/partials/banner') ?>

        <?= $this->include('home/partials/category') ?>


        <!-- =================================
             PRODUCT PROMOTIONS
        ================================== -->

        <?php if (!empty($promotions)): ?>

        <section class="mz-section mz-product-section" id="promotions">

            <div class="mz-container">

                <div class="mz-section-heading">

                    <div>
                        <h2>Product Promotions</h2>
                        <p>Special offers from independent apparel sellers</p>
                    </div>

                    <a href="<?= site_url('promotions') ?>" class="mz-section-link">
                        View all promotions
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </a>

                </div>

                <div class="mz-product-grid">

                    <?php foreach ($promotions as $product): ?>

                        <?= view('components/product-card', $product) ?>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

        <?php endif; ?>


        <!-- =================================
             NEW ARRIVALS
        ================================== -->

        <section class="mz-section mz-product-section mz-arrivals-section" id="new-arrivals">

            <div class="mz-container">

                <div class="mz-section-heading mz-arrivals-heading">

                    <div>
                        <h2>New Arrivals</h2>
                        <p>Latest clothing listings from independent sellers</p>
                    </div>

                    <a href="<?= site_url('catalog') ?>" class="mz-section-link">
                        View all new arrivals
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </a>

                </div>


                <!-- Dynamic Category Filters -->

                <div class="mz-filter-row" role="group" aria-label="Filter new arrivals">

                    <button
                        type="button"
                        class="is-active"
                        data-product-filter="all"
                    >
                        All
                    </button>

                    <?php foreach ($homeCategories as $category): ?>

                        <button
                            type="button"
                            data-product-filter="<?= esc($category['slug']) ?>"
                        >
                            <?= esc($category['name']) ?>
                        </button>

                    <?php endforeach; ?>

                </div>


                <!-- Products From MySQL -->

                <div class="mz-product-grid" data-arrivals-grid>

                    <?php foreach ($arrivalProducts as $product): ?>

                        <?= view('components/product-card', $product) ?>

                    <?php endforeach; ?>

                </div>

                <?php if (empty($arrivalProducts)): ?>

                    <p class="mz-catalog-empty">
                        No products available yet.
                    </p>

                <?php endif; ?>

            </div>

        </section>


        <!-- =================================
             READY STOCK & VINTAGE COLLECTION
        ================================== -->

        <?php if (!empty($readyStockProducts) || !empty($vintageProducts)): ?>

        <section class="mz-section mz-editorial-section">
            <div class="mz-container mz-editorial-grid">
                <div class="mz-editorial-panel">
                    <div class="mz-editorial-heading">
                        <div>
                            <h2>Ready Stock</h2>
                            <p>Available apparel from independent sellers</p>
                        </div>
                        <a href="<?= site_url('ready-stock') ?>" class="mz-section-link">
                            View all <ion-icon name="arrow-forward-outline"></ion-icon>
                        </a>
                    </div>

                    <div class="mz-mini-grid">
                        <?php foreach ($readyStockProducts as $product): ?>
                            <?= view('components/product-minimal-card', $product) ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mz-editorial-panel">
                    <div class="mz-editorial-heading">
                        <div>
                            <h2>Vintage Archive</h2>
                            <p>Rare and one-of-a-kind curated pieces</p>
                        </div>
                        <a href="<?= site_url('vintage-archive') ?>" class="mz-section-link">
                            View all <ion-icon name="arrow-forward-outline"></ion-icon>
                        </a>
                    </div>

                    <div class="mz-mini-grid">
                        <?php foreach ($vintageProducts as $product): ?>
                            <?= view('components/product-minimal-card', $product) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php endif; ?>


        <!-- =================================
             COMMUNITY
        ================================== -->

        <section class="mz-community-strip">

            <div class="mz-container mz-community-inner">

                <div>

                    <span class="mz-community-kicker">
                        MORE THAN A MARKETPLACE
                    </span>

                    <h2>
                        Good style starts with independent voices.
                    </h2>

                    <p>
                        Discover emerging labels and the people behind the pieces.
                    </p>

                </div>

                <a href="#categories" class="mz-primary-button">
                    Explore MuazaGo
                    <ion-icon name="arrow-forward-outline"></ion-icon>
                </a>

            </div>

        </section>

    </main>


    <?= $this->include('components/footer') ?>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="<?= base_url('assets/js/homepage.js') ?>" defer></script>

    <script src="<?= base_url('assets/js/wishlist.js') ?>" defer></script>

    <script src="<?= base_url('assets/js/cart-actions.js') ?>" defer></script>

</body>
</html>
