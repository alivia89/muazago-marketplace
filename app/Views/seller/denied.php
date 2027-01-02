<?php
// Ditampilkan SellerFilter untuk halaman seller. $store null kalau user tidak punya toko.
$storeStatus = strtolower((string) ($store['approval_status'] ?? ''));
$reason = trim((string) ($store['rejection_reason'] ?? ''));

if ($storeStatus === 'pending') {
    $title = 'Your shop is under review';
    $message = 'We are still checking your seller application. You can open Shop Manager once it is approved.';
    $icon = 'time-outline';
} elseif ($storeStatus === 'rejected') {
    $title = 'Your seller application was not approved';
    $message = 'Shop Manager is only available for approved shops.';
    $icon = 'close-circle-outline';
} elseif ($storeStatus === 'approved' && (int) $store['is_active'] !== 1) {
    $title = 'Your shop has been deactivated';
    $message = 'An administrator turned off this shop, so buyers cannot see it and Shop Manager is not available. You can still buy on MuazaGo.';
    $icon = 'pause-circle-outline';
} else {
    $title = 'This page is for sellers';
    $message = 'Your account does not have access to Shop Manager.';
    $icon = 'lock-closed-outline';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title) ?> - MuazaGo</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/profile.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/seller.css') ?>">
</head>

<body class="muazago-home">

<?= $this->include('components/header') ?>

<main class="mz-profile-page">

    <div class="mz-container mz-profile-container">
        <div class="mz-orders-empty">
            <div class="mz-orders-empty-icon"><ion-icon name="<?= $icon ?>"></ion-icon></div>
            <h3><?= esc($title) ?></h3>
            <p><?= esc($message) ?></p>
            <?php if ($storeStatus === 'rejected' && $reason !== ''): ?>
                <p><strong>Reason:</strong> <?= esc($reason) ?></p>
            <?php endif; ?>
            <?php if ($storeStatus === 'rejected'): ?>
                <div class="mz-denied-actions">
                    <a href="<?= site_url('seller/apply') ?>" class="mz-btn">Apply again</a>
                    <a href="<?= site_url('/') ?>" class="mz-back-btn">Back to MuazaGo</a>
                </div>
            <?php else: ?>
                <a href="<?= site_url('/') ?>" class="mz-btn">Back to MuazaGo</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
