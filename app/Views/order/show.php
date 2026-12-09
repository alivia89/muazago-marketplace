<?php

$order = $order ?? [];
$items = $items ?? [];
$usd = static fn ($v): string => '$' . number_format((float) $v, 2);
$number = 'MZ-' . str_pad((string) ($order['id'] ?? 0), 6, '0', STR_PAD_LEFT);
$status = (string) ($order['status'] ?? '');
$statusClass = 'is-' . trim((string) preg_replace('/[^a-z]+/', '-', strtolower($status)), '-');

$hasShipping = isset($order['shipping_cost']) && $order['shipping_cost'] !== null;
$grand = (float) ($order['total_amount'] ?? 0) + ($hasShipping ? (float) $order['shipping_cost'] : 0);
$isClosed = in_array($status, ['Rejected', 'Cancelled'], true);

$imageSrc = static function (?string $path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }

    return preg_match('#^https?://#i', $path) ? $path : base_url(ltrim($path, '/'));
};

// Tahapan pesanan: [label, status yang menandai tahap ini sudah selesai]
$afterApproval = ['Awaiting Payment', 'Paid', 'Shipped', 'Completed'];
$steps = [
    ['Order placed', true],
    ['Seller approval', in_array($status, $afterApproval, true)],
    ['Payment', in_array($status, ['Paid', 'Shipped', 'Completed'], true)],
    ['Shipped', in_array($status, ['Shipped', 'Completed'], true)],
    ['Completed', $status === 'Completed'],
];
$activeFound = false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'Order - MuazaGo') ?></title>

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
        'title' => 'Order ' . $number,
        'description' => '',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'My Orders', 'href' => site_url('orders')],
            ['label' => $number],
        ],
    ]) ?>

    <div class="mz-container mz-checkout-container">
        <div class="mz-orders-wrap">

            <?php if (session('success')): ?>
                <div class="mz-info-banner"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mz-warn-box" role="alert" style="margin-bottom:18px"><p><?= esc(session('error')) ?></p></div>
            <?php endif; ?>

            <div class="mz-orders-detail-head">
                <div>
                    <h2><?= esc($number) ?></h2>
                    <p>Placed on <?= esc(date('d M Y, H:i', strtotime((string) ($order['created_at'] ?? 'now')))) ?></p>
                </div>
                <span class="mz-status <?= esc($statusClass) ?>"><?= esc($status) ?></span>
            </div>

            <?php if ($isClosed): ?>

                <div class="mz-warn-box" style="margin-bottom:18px">
                    <p>
                        <?= $status === 'Cancelled'
                            ? 'This order was cancelled.'
                            : 'The seller was not able to accept this order.' ?>
                    </p>
                </div>

            <?php else: ?>

                <ol class="mz-timeline">
                    <?php foreach ($steps as [$label, $done]): ?>
                        <?php
                        $class = $done ? 'is-done' : '';
                        if (! $done && ! $activeFound) {
                            $class = 'is-active';
                            $activeFound = true;
                        }
                        ?>
                        <li class="<?= $class ?>">
                            <span><?= $done ? '<ion-icon name="checkmark-outline"></ion-icon>' : '' ?></span>
                            <?= esc($label) ?>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <?php if ($status === 'Pending Approval'): ?>
                    <div class="mz-info-banner">
                        <ion-icon name="information-circle-outline"></ion-icon>
                        Waiting for the seller to review your order and confirm the shipping cost. You will be able to pay after that.
                    </div>
                <?php endif; ?>

            <?php endif; ?>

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
                            <h4><a href="<?= site_url('product/' . (int) $item['product_id']) ?>"><?= esc($item['name'] ?? 'Product') ?></a></h4>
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
                    <div>
                        <dt>Shipping</dt>
                        <?php if ($hasShipping): ?>
                            <dd><?= $usd($order['shipping_cost']) ?> USD</dd>
                        <?php else: ?>
                            <dd class="mz-warn-text">To be confirmed by the seller</dd>
                        <?php endif; ?>
                    </div>
                    <div class="mz-order-grand">
                        <dt><?= $hasShipping ? 'Total' : 'Total before shipping' ?></dt>
                        <dd><?= $usd($grand) ?> USD</dd>
                    </div>
                </dl>
            </section>

            <div class="mz-card">
                <h3 class="mz-card-title">Delivery address</h3>
                <p class="mz-confirm-address"><?= nl2br(esc($order['shipping_address'] ?? '')) ?></p>
            </div>

            <div class="mz-orders-actions">
                <a href="<?= site_url('orders') ?>" class="mz-btn mz-btn-outline">Back to my orders</a>

                <?php if ($status === 'Pending Approval'): ?>
                    <form method="post" action="<?= site_url('orders/' . (int) $order['id'] . '/cancel') ?>"
                          onsubmit="return confirm('Cancel this order?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="mz-btn mz-btn-danger">Cancel order</button>
                    </form>
                <?php endif; ?>
            </div>

        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>