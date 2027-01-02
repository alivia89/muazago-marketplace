<?php
// [judul, angka, halaman tujuan]. Belum ada halaman admin untuk produk, jadi tidak diberi link.
$tiles = [
    ['Total applications', $totals['applications'], 'admin/applications'],
    ['Waiting for review', $totals['pending'], 'admin/applications?status=pending'],
    ['Approved sellers', $totals['approved'], 'admin/shops'],
    ['Active sellers', $totals['active'], 'admin/shops?status=active'],
    ['Total products', $totals['products'], null],
];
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

    <?= view('components/admin-sidebar', ['active' => 'dashboard']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <div class="mz-stats">
                <?php foreach ($tiles as [$label, $value, $url]): ?>
                    <?php if ($url !== null): ?>
                        <a class="mz-stat" href="<?= site_url($url) ?>"><span><?= $label ?></span><strong><?= number_format($value) ?></strong></a>
                    <?php else: ?>
                        <div class="mz-stat"><span><?= $label ?></span><strong><?= number_format($value) ?></strong></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="mz-orders-empty">
                <div class="mz-orders-empty-icon"><ion-icon name="document-text-outline"></ion-icon></div>
                <?php if ($totals['pending'] > 0): ?>
                    <h3><?= $totals['pending'] ?> seller application<?= $totals['pending'] === 1 ? '' : 's' ?> waiting for review</h3>
                    <p>These shops cannot sell until they are approved.</p>
                    <a href="<?= site_url('admin/applications?status=pending') ?>" class="mz-btn">Review applications</a>
                <?php else: ?>
                    <h3>No applications waiting for review</h3>
                    <p>New seller applications will appear here.</p>
                <?php endif; ?>
            </div>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
