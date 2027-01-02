<?php
// Ditampilkan AdminFilter untuk halaman admin
$title = 'This page is for administrators';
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
            <div class="mz-orders-empty-icon"><ion-icon name="lock-closed-outline"></ion-icon></div>
            <h3><?= esc($title) ?></h3>
            <p>Your account does not have access to the Admin Panel.</p>
            <a href="<?= site_url('/') ?>" class="mz-btn">Back to MuazaGo</a>
        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
