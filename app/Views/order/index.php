<?php

$orders = $orders ?? [];
$statuses = $statuses ?? [];
$status = $status ?? '';
$itemsByOrder = $itemsByOrder ?? [];
$usd = static fn ($v): string => '$' . number_format((float) $v, 2);

$imageSrc = static function (?string $path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }

    return preg_match('#^https?://#i', $path) ? $path : base_url(ltrim($path, '/'));
};

$statusClass = static fn (string $status): string => 'is-' . trim((string) preg_replace('/[^a-z]+/', '-', strtolower($status)), '-');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'My Orders - MuazaGo') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
</head>

<body class="muazago-home mz-checkout-body">

<?= $this->include('components/header') ?>

<main class="mz-checkout-page mz-orders-page">

    <?= view('components/page-header', [
        'title' => 'My Orders',
        'description' => 'Track the orders you have placed.',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'My Profile', 'href' => site_url('profile')],
            ['label' => 'My Orders'],
        ],
    ]) ?>

    <div class="mz-container mz-checkout-container">
        <div class="mz-orders-wrap">

            <?php if ($statuses !== []): ?>
                <nav class="mz-orders-filters" aria-label="Filter orders by status">
                    <a href="<?= site_url('orders') ?>" class="<?= $status === '' ? 'is-active' : '' ?>">All</a>
                    <?php foreach ($statuses as $s): ?>
                        <a href="<?= site_url('orders') . '?status=' . rawurlencode($s) ?>"
                           class="<?= $status === $s ? 'is-active' : '' ?>"><?= esc($s) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?php if (empty($orders)): ?>

                <div class="mz-orders-empty">
                    <div class="mz-orders-empty-icon"><ion-icon name="receipt-outline"></ion-icon></div>
                    <h3><?= $status !== '' ? 'No orders with this status' : 'No orders yet' ?></h3>
                    <p><?= $status !== ''
                        ? 'Try another status filter to see your other orders.'
                        : 'When you place an order, it will show up here so you can follow its progress.' ?></p>
                    <a href="<?= site_url('catalog') ?>" class="mz-btn">Browse catalog</a>
                </div>

            <?php else: ?>

                <div class="mz-orders-title">
                    <h2>Your orders</h2>
                    <p><?= count($orders) ?> <?= count($orders) === 1 ? 'order' : 'orders' ?></p>
                </div>

                <div class="mz-orders-list">
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $items = $itemsByOrder[(int) $order['id']] ?? [];
                        $number = 'MZ-' . str_pad((string) $order['id'], 6, '0', STR_PAD_LEFT);
                        $hasShipping = isset($order['shipping_cost']) && $order['shipping_cost'] !== null;
                        $grand = (float) $order['total_amount'] + ($hasShipping ? (float) $order['shipping_cost'] : 0);
                        $quantity = array_sum(array_map(static fn ($i) => (int) $i['quantity'], $items));
                        ?>

                        <a class="mz-order-card" href="<?= site_url('orders/' . (int) $order['id']) ?>">

                            <header>
                                <div>
                                    <strong><?= esc($number) ?></strong>
                                    <span><?= esc(date('d M Y, H:i', strtotime((string) $order['created_at']))) ?></span>
                                </div>
                                <span class="mz-status <?= esc($statusClass((string) $order['status'])) ?>"><?= esc($order['status']) ?></span>
                            </header>

                            <div class="mz-order-card-body">
                                <div class="mz-order-thumbs">
                                    <?php foreach (array_slice($items, 0, 3) as $item): ?>
                                        <img src="<?= esc($imageSrc($item['image'] ?? ''), 'attr') ?>" alt="<?= esc($item['name'] ?? '') ?>">
                                    <?php endforeach; ?>
                                    <?php if (count($items) > 3): ?><span>+<?= count($items) - 3 ?></span><?php endif; ?>
                                </div>

                                <div class="mz-order-card-info">
                                    <span class="mz-order-card-store">
                                        <ion-icon name="storefront-outline"></ion-icon> <?= esc($order['storeName'] ?? 'Independent Seller') ?>
                                    </span>
                                    <p>
                                        <?= esc($items[0]['name'] ?? 'Order items') ?>
                                        <?php if (count($items) > 1): ?> and <?= count($items) - 1 ?> more<?php endif; ?>
                                    </p>
                                    <small><?= $quantity ?> <?= $quantity === 1 ? 'item' : 'items' ?></small>
                                </div>

                                <div class="mz-order-card-total">
                                    <small><?= $hasShipping ? 'Total' : 'Items total' ?></small>
                                    <strong><?= $usd($grand) ?> <em>USD</em></strong>
                                    <?php if (! $hasShipping): ?><small>Shipping pending</small><?php endif; ?>
                                </div>
                            </div>

                        </a>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>