<?php

$order = $order ?? [];
$items = $items ?? [];
$usd = static fn ($v): string => '$' . number_format((float) $v, 2);
$orderNumber = 'MZ-' . str_pad((string) ($order['id'] ?? 0), 6, '0', STR_PAD_LEFT);

$imageSrc = static function (?string $path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }

    return preg_match('#^https?://#i', $path) ? $path : base_url(ltrim($path, '/'));
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'Order Placed - MuazaGo') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
</head>

<body class="muazago-home mz-checkout-body">

<?= $this->include('components/header') ?>

<main class="mz-checkout-page">

    <?= view('components/page-header', [
        'title' => 'Order Placed',
        'description' => '',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'Order Placed'],
        ],
    ]) ?>

    <div class="mz-container mz-checkout-container">
        <div class="mz-confirm">

            <div class="mz-confirm-head">
                <div class="mz-confirm-check"><ion-icon name="checkmark-outline"></ion-icon></div>
                <h2>Thank you, your order has been placed!</h2>
                <p>Order number <strong><?= esc($orderNumber) ?></strong></p>
                <span class="mz-confirm-status"><?= esc($order['status'] ?? '') ?></span>
            </div>

            <div class="mz-info-banner">
                <ion-icon name="information-circle-outline"></ion-icon>
                The seller will review your order and confirm shipping. Final shipping and payment amounts will be confirmed before anything is charged.
            </div>

            <section class="mz-order">
                <header class="mz-order-head">
                    <span class="mz-store-icon"><ion-icon name="storefront-outline"></ion-icon></span>
                    <div>
                        <strong><?= esc($order['storeName'] ?? 'Independent Seller') ?></strong>
                        <span><?= count($items) ?> <?= count($items) === 1 ? 'item' : 'items' ?></span>
                    </div>
                </header>

                <?php foreach ($items as $item): ?>
                    <article class="mz-order-item">
                        <div class="mz-order-item-image">
                            <img src="<?= esc($imageSrc($item['image'] ?? ''), 'attr') ?>" alt="<?= esc($item['name'] ?? '') ?>">
                        </div>
                        <div class="mz-order-item-info">
                            <h4><?= esc($item['name'] ?? 'Product') ?></h4>
                            <p>
                                <span><?= $usd($item['price']) ?> USD × <?= (int) $item['quantity'] ?></span>
                                <?php if (! empty($item['size'])): ?><span class="mz-chip"><?= esc($item['size']) ?></span><?php endif; ?>
                            </p>
                        </div>
                        <strong class="mz-order-item-price"><?= $usd($item['price'] * $item['quantity']) ?> <small>USD</small></strong>
                    </article>
                <?php endforeach; ?>

                <dl class="mz-order-totals">
                    <div><dt>Items subtotal</dt><dd><?= $usd($order['total_amount'] ?? 0) ?> USD</dd></div>
                    <div><dt>Shipping</dt><dd class="mz-warn-text">To be confirmed by the seller</dd></div>
                </dl>
            </section>

            <div class="mz-card">
                <h3 class="mz-card-title">Delivery address</h3>
                <p class="mz-confirm-address"><?= nl2br(esc($order['shipping_address'] ?? '')) ?></p>
            </div>

            <div class="mz-confirm-actions" style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
                <a href="<?= site_url('orders/' . (int) ($order['id'] ?? 0)) ?>" class="mz-btn">View this order</a>
                <a href="<?= site_url('catalog') ?>" class="mz-btn mz-btn-outline">Continue shopping</a>
            </div>

        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>