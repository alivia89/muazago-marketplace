<?php
$listUrl = static function (string $status, string $q): string {
    $query = http_build_query(array_filter(['status' => $status, 'q' => $q], static fn (string $v): bool => $v !== ''));

    return site_url('admin/shops') . ($query !== '' ? '?' . $query : '');
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title) ?> - Admin Panel - MuazaGo</title>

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

    <?= view('components/admin-sidebar', ['active' => 'shops']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <div class="mz-listing-tools">
                <nav class="mz-orders-filters" aria-label="Filter shops by status">
                    <?php foreach ($tabs as $key => $label): ?>
                        <a href="<?= esc($listUrl($key, $q), 'attr') ?>"<?= $status === $key ? ' class="is-active" aria-current="page"' : '' ?>><?= $label ?> (<?= $counts[$key] ?>)</a>
                    <?php endforeach; ?>
                </nav>

                <form method="get" action="<?= site_url('admin/shops') ?>" role="search" class="mz-listing-search">
                    <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif; ?>
                    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" maxlength="150" placeholder="Search by shop or seller" aria-label="Search by shop or seller">
                    <button type="submit" aria-label="Search"><ion-icon name="search-outline"></ion-icon></button>
                </form>
            </div>

            <?php if ($stores === []): ?>

                <div class="mz-orders-empty">
                    <div class="mz-orders-empty-icon"><ion-icon name="storefront-outline"></ion-icon></div>
                    <?php if ($q !== '' || $status !== ''): ?>
                        <h3>No matching shops</h3>
                        <p>Try another shop name, username, email address, or status.</p>
                        <a href="<?= site_url('admin/shops') ?>" class="mz-btn">Show all shops</a>
                    <?php else: ?>
                        <h3>No approved shops yet</h3>
                        <p>Shops you approve in Seller Applications will show up here.</p>
                    <?php endif; ?>
                </div>

            <?php else: ?>

                <table class="mz-listing-table">
                    <thead>
                        <tr>
                            <th scope="col">Shop</th>
                            <th scope="col">Seller</th>
                            <th scope="col">Country</th>
                            <th scope="col">Listings</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stores as $store): ?>
                            <?php $isActive = (int) $store['is_active'] === 1; ?>
                            <tr>
                                <td class="mz-listing-product">
                                    <div>
                                        <strong><?= esc($store['store_name']) ?></strong>
                                        <small><?= esc($store['store_username']) ?></small>
                                    </div>
                                </td>
                                <td data-label="Seller">
                                    <div class="mz-review-person">
                                        <?= esc(trim((string) $store['full_name']) ?: $store['username']) ?>
                                        <small><?= esc($store['email']) ?></small>
                                    </div>
                                </td>
                                <td data-label="Country"><?= esc($store['country'] ?? '-') ?></td>
                                <td data-label="Listings"><?= (int) $store['total_listings'] ?></td>
                                <td data-label="Status"><span class="mz-status is-<?= $isActive ? 'active' : 'inactive' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></span></td>
                                <td data-label="Action">
                                    <a class="mz-listing-edit" href="<?= site_url('admin/shops/' . $store['id']) ?>" aria-label="Manage <?= esc($store['store_name'], 'attr') ?>">Manage</a>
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

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
