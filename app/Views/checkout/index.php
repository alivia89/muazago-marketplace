<?php

$orders = $orders ?? [];
$addresses = $addresses ?? [];
$subtotal = (float) ($subtotal ?? 0);
$totalQuantity = (int) ($totalQuantity ?? 0);
$orderCount = count($orders);
$hasAddress = !empty($addresses);
$usd = fn ($v) => '$' . number_format((float) $v, 2);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'Checkout - MuazaGo') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
</head>

<body class="muazago-home mz-checkout-body">

<?= $this->include('components/header') ?>

<main class="mz-checkout-page">

    <?= view('components/page-header', [
        'title' => 'Checkout',
        'description' => '',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'Shopping Cart', 'href' => site_url('cart')],
            ['label' => 'Checkout'],
        ],
    ]) ?>

    <div class="mz-container mz-checkout-container">
        <div class="mz-checkout-layout">

            <!-- LEFT -->
            <section class="mz-checkout-main">

                <div class="mz-checkout-title">
                    <h2>Order Review &amp; Checkout</h2>
                    <p><?= $totalQuantity ?> <?= $totalQuantity === 1 ? 'item' : 'items' ?> from <?= $orderCount ?> <?= $orderCount === 1 ? 'seller' : 'sellers' ?></p>
                </div>

                <div class="mz-info-banner">
                    <ion-icon name="information-circle-outline"></ion-icon>
                    This will become <?= $orderCount ?> <?= $orderCount === 1 ? 'order, with its own order number' : 'orders, each with its own order number' ?>.
                </div>

                <?php if (session('error')): ?>
                    <div class="mz-warn-box" role="alert" style="margin-bottom:18px"><p><?= esc(session('error')) ?></p></div>
                <?php endif; ?>

                <!-- 1. DELIVERY ADDRESS -->
                <div class="mz-card">
                    <div class="mz-card-head">
                        <h3><span class="mz-step">1</span> Delivery address</h3>
                        <a href="<?= site_url('addresses?return=checkout') ?>"><?= $hasAddress ? 'Manage' : 'Add Address' ?></a>
                    </div>

                    <?php if ($hasAddress): ?>
                        <div class="mz-address-list">
                            <?php foreach ($addresses as $i => $a): ?>
                                <label class="mz-address">
                                    <input type="radio" name="address" form="mzPlaceOrderForm" value="<?= esc((string) $a['id']) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                                    <span class="mz-radio-custom"></span>
                                    <div>
                                        <strong><?= esc($a['recipient']) ?><?php if (!empty($a['label'])): ?> <em><?= esc($a['label']) ?></em><?php endif; ?></strong>
                                        <p><?= esc($a['phone']) ?></p>
                                        <p><?= esc($a['street']) ?>, <?= esc($a['city']) ?><?= !empty($a['region']) ? ', ' . esc($a['region']) : '' ?><?= !empty($a['postal']) ? ' ' . esc($a['postal']) : '' ?>, <?= esc($a['country']) ?></p>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="mz-warn-box">
                            <p>Checkout is blocked until you choose a delivery address. Add one, then return here to place your order — your cart is saved.</p>
                            <a class="mz-btn" href="<?= site_url('addresses?return=checkout') ?>">
                                <ion-icon name="add-circle-outline"></ion-icon> Add a delivery address
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- VOUCHER -->
                <div class="mz-card">
                    <h3 class="mz-card-title">Product voucher</h3>
                    <div class="mz-voucher">
                        <input type="text" id="mzVoucherInput" placeholder="Enter voucher code" autocomplete="off">
                        <button type="button" class="mz-btn" id="mzVoucherApply">Apply</button>
                    </div>
                    <p class="mz-hint" id="mzVoucherHint">The voucher is checked against the listing, active dates, and minimum order value.</p>
                </div>

                <!-- ORDERS (one per seller) -->
                <?php foreach ($orders as $n => $order): ?>
                    <section class="mz-order">

                        <header class="mz-order-head">
                            <span class="mz-store-icon"><ion-icon name="storefront-outline"></ion-icon></span>
                            <div>
                                <strong><?= esc($order['storeName']) ?></strong>
                                <span>Order <?= $n + 1 ?> of <?= $orderCount ?> · <?= count($order['items']) ?> <?= count($order['items']) === 1 ? 'item' : 'items' ?></span>
                            </div>
                            <span class="mz-order-items">Items: <b><?= $usd($order['subtotal']) ?> USD</b></span>
                        </header>

                        <?php foreach ($order['items'] as $item): ?>
                            <article class="mz-order-item">
                                <div class="mz-order-item-image">
                                    <img src="<?= esc($item['imageSrc'], 'attr') ?>" alt="<?= esc($item['name']) ?>">
                                </div>
                                <div class="mz-order-item-info">
                                    <h4><?= esc($item['name']) ?></h4>
                                    <p>
                                        <span><?= $usd($item['price']) ?> USD × <?= (int) $item['quantity'] ?></span>
                                        <?php if ($item['size'] !== ''): ?><span class="mz-chip"><?= esc($item['size']) ?></span><?php endif; ?>
                                    </p>
                                </div>
                                <strong class="mz-order-item-price"><?= $usd($item['price'] * $item['quantity']) ?> <small>USD</small></strong>
                            </article>
                        <?php endforeach; ?>

                        <div class="mz-quote">
                            <h4><ion-icon name="paper-plane-outline"></ion-icon> Ask for a shipping quote</h4>
                            <p>Request a shipping quote from the seller because this delivery destination cannot be calculated automatically.</p>

                            <label for="mzQuoteRegion">Region or area <span class="mz-req">*</span></label>
                            <input type="text" id="mzQuoteRegion" placeholder="e.g. Central District, Downtown">

                            <label for="mzQuoteDetail">Area Details <span class="mz-opt">(optional)</span></label>
                            <input type="text" id="mzQuoteDetail" placeholder="e.g. Apartment, floor, nearest landmark">

                            <button type="button" class="mz-btn" id="mzQuoteButton">
                                <ion-icon name="paper-plane-outline"></ion-icon> Request a shipping quote
                            </button>
                            <p class="mz-hint" id="mzQuoteHint" hidden></p>
                        </div>

                        <dl class="mz-order-totals">
                            <div><dt>Items subtotal</dt><dd><?= $usd($order['subtotal']) ?> USD</dd></div>
                            <div><dt>Shipping</dt><dd class="mz-warn-text">The delivery region is not known yet, so shipping cannot be quoted.</dd></div>
                            <div><dt>Tax</dt><dd>$0.00 USD <small>Not currently charged</small></dd></div>
                            <div><dt>Import duty</dt><dd>$0.00 USD <small>Not currently charged</small></dd></div>
                        </dl>

                    </section>
                <?php endforeach; ?>

            </section>

            <!-- RIGHT: SUMMARY -->
            <aside class="mz-summary">

                <h3><ion-icon name="receipt-outline"></ion-icon> Order summary</h3>

                <dl>
                    <div><dt>Items subtotal</dt><dd><?= $usd($subtotal) ?> USD</dd></div>
                    <div><dt>Shipping</dt><dd class="mz-later">Quoted per seller</dd></div>
                </dl>

                <div class="mz-warn-box mz-warn-small">
                    <p>Shipping for this order is not yet quoted, so the combined total appears once it is.</p>
                </div>

                <div class="mz-total">
                    <span>Due now (items only)</span>
                    <strong><?= $usd($subtotal) ?> <small>USD</small></strong>
                </div>

                <p class="mz-hint">Import duties and customs taxes, where applicable, are borne by the buyer.</p>

                <form method="post" action="<?= site_url('checkout/place') ?>" id="mzPlaceOrderForm">
                    <?= csrf_field() ?>
                    <button type="submit" class="mz-place-order" <?= $hasAddress ? '' : 'disabled' ?>>
                        Place order
                    </button>
                </form>

                <a class="mz-keep-shopping" href="<?= site_url('catalog') ?>">
                    <ion-icon name="arrow-back-outline"></ion-icon> Keep shopping
                </a>

                <div class="mz-protection">
                    <ion-icon name="shield-checkmark-outline"></ion-icon>
                    <strong>MuazaGo Protection</strong>
                    <p>Guaranteed protection with full refund if item not received, 100% authentic curated fashion, and encrypted secure checkout.</p>
                </div>

            </aside>

        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
// Preview only: voucher & shipping-quote belum terhubung ke backend.
document.addEventListener('DOMContentLoaded', function () {
    // Cegah pesanan ganda saat tombol diklik dua kali
    const orderForm = document.getElementById('mzPlaceOrderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function () {
            const submit = orderForm.querySelector('button[type="submit"]');
            submit.disabled = true;
            submit.textContent = 'Placing order…';
        });
    }

    const voucherHint = document.getElementById('mzVoucherHint');
    document.getElementById('mzVoucherApply').addEventListener('click', function () {
        const code = document.getElementById('mzVoucherInput').value.trim();
        voucherHint.textContent = code
            ? 'Voucher check will be connected in the next development stage.'
            : 'Please enter a voucher code first.';
    });

    document.querySelectorAll('#mzQuoteButton').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const box = btn.closest('.mz-quote');
            const region = box.querySelector('#mzQuoteRegion');
            const hint = box.querySelector('#mzQuoteHint');
            hint.hidden = false;
            hint.textContent = region.value.trim()
                ? 'Shipping quote requests will be connected in the next development stage.'
                : 'Please fill in the region or area first.';
            if (!region.value.trim()) region.focus();
        });
    });
});
</script>

</body>
</html>
