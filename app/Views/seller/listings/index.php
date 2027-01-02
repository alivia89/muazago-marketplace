<?php
$imageSrc = static function (?string $path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }

    return preg_match('#^https?://#i', $path) ? $path : base_url(ltrim($path, '/'));
};

$listUrl = static function (string $status, string $q): string {
    $query = http_build_query(array_filter(['status' => $status, 'q' => $q], static fn (string $v): bool => $v !== ''));

    return site_url('seller/listings') . ($query !== '' ? '?' . $query : '');
};

$conditions = ['preloved' => 'Preloved', 'ready_stock' => 'Ready stock'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title) ?> - Shop Manager - MuazaGo</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/profile.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/seller.css') ?>">
</head>

<body class="muazago-home">

<div class="mz-seller-app">

    <?= view('components/seller-sidebar', ['store' => $store, 'active' => 'listings']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => 'Listings']) ?>

        <main class="mz-seller-content">
            <?php if (session('success')): ?>
                <div class="mz-flash" role="status"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
            <?php endif; ?>

            <div class="mz-flash is-error" id="mzListMessage" role="alert" tabindex="-1" hidden></div>

            <div class="mz-listing-tools">
                <nav class="mz-orders-filters" aria-label="Filter listings by status">
                    <?php foreach ($tabs as $key => $label): ?>
                        <a href="<?= esc($listUrl($key, $q), 'attr') ?>"<?= $status === $key ? ' class="is-active" aria-current="page"' : '' ?>><?= $label ?> (<?= $counts[$key] ?>)</a>
                    <?php endforeach; ?>
                </nav>

                <form method="get" action="<?= site_url('seller/listings') ?>" role="search" class="mz-listing-search">
                    <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif; ?>
                    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" maxlength="150" placeholder="Search by product name" aria-label="Search by product name">
                    <button type="submit" aria-label="Search"><ion-icon name="search-outline"></ion-icon></button>
                </form>

                <a href="<?= site_url('seller/listings/new') ?>" class="mz-btn"><ion-icon name="add-outline"></ion-icon> Add a listing</a>
            </div>

            <?php if ($products === []): ?>

                <div class="mz-orders-empty">
                    <div class="mz-orders-empty-icon"><ion-icon name="pricetags-outline"></ion-icon></div>
                    <?php if ($q !== '' || $status !== ''): ?>
                        <h3>No matching listings</h3>
                        <p>Try another product name or status.</p>
                        <a href="<?= site_url('seller/listings') ?>" class="mz-btn">Show all listings</a>
                    <?php else: ?>
                        <h3>No listings yet</h3>
                        <p>Products you add to your shop will show up here.</p>
                        <a href="<?= site_url('seller/listings/new') ?>" class="mz-btn">Create your first listing</a>
                    <?php endif; ?>
                </div>

            <?php else: ?>

                <table class="mz-listing-table" id="mzListingTable">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Category</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <?php $active = $product['is_active'] === 1; $name = esc($product['name'], 'attr'); ?>
                            <tr>
                                <td class="mz-listing-product">
                                    <img src="<?= esc($imageSrc($product['main_image']), 'attr') ?>" alt="" width="46" height="54" loading="lazy">
                                    <div>
                                        <?php if ($active): ?>
                                            <a href="<?= site_url('product/' . $product['id']) ?>"><?= esc($product['name']) ?></a>
                                        <?php else: /* halaman produknya 404 */ ?>
                                            <strong><?= esc($product['name']) ?></strong>
                                        <?php endif; ?>
                                        <small><?= esc($conditions[$product['product_condition']] ?? $product['product_condition']) ?> &middot; <?= $product['product_type'] === 'variant' ? 'With sizes' : 'Single' ?></small>
                                    </div>
                                </td>
                                <td data-label="Category"><?= esc($product['category_name'] ?? '-') ?></td>
                                <td data-label="Price">$<?= number_format((float) $product['price'], 2) ?></td>
                                <td data-label="Stock">
                                    <?= $product['total_stock'] ?? '-' ?>
                                    <?php if ($product['availability'] !== 'Available'): ?><small class="mz-listing-warn"><?= esc($product['availability']) ?></small><?php endif; ?>
                                </td>
                                <td data-label="Status"><span class="mz-status is-<?= strtolower($product['status']) ?>"><?= $product['status'] ?></span></td>
                                <td data-label="Action">
                                    <div class="mz-listing-actions">
                                        <a class="mz-listing-edit" href="<?= site_url('seller/listings/' . $product['id'] . '/edit') ?>" aria-label="Edit <?= $name ?>">Edit</a>
                                        <button type="button" class="mz-link-btn" data-url="<?= site_url('seller/products/' . $product['id'] . '/toggle-active') ?>" data-active="<?= $active ? 0 : 1 ?>" data-busy="Saving..." aria-label="<?= $active ? 'Deactivate' : 'Activate' ?> <?= $name ?>"><?= $active ? 'Deactivate' : 'Activate' ?></button>
                                        <button type="button" class="mz-link-btn is-danger" data-url="<?= site_url('seller/products/' . $product['id'] . '/delete') ?>" data-delete="<?= $name ?>" data-busy="Deleting..." aria-label="Delete <?= $name ?>">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
