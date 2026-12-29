<?php

$cartStores = $cartStores ?? [];
$defaultStoreId = (string) ($defaultStoreId ?? '');

$totalItems = 0;
foreach ($cartStores as $store) {
    foreach ($store['items'] as $item) {
        $totalItems += (int) $item['quantity'];
    }
}
$storeCount = count($cartStores);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'Shopping Cart - MuazaGo') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/catalog.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart.css') ?>">
    <style>
        .mz-cart-alert { margin: 24px 0 0; padding: 14px 18px; border: 1px solid #f0c9c4; border-radius: 8px; background: #fdf3f2; color: #a3372b; font-size: 13px; }
        .mz-chip-unavailable { background: #fdf3f2; color: #a3372b; }
        .mz-cart-item[data-unavailable] :is(.mz-cart-item-image, h3, .mz-each, .mz-quantity-control, .mz-cart-item-price) { opacity: .45; }
        .mz-cart-item[data-unavailable] .mz-quantity-control button { cursor: not-allowed; }
    </style>
</head>

<body class="muazago-home mz-cart-body">

<?= $this->include('components/header') ?>

<main class="mz-cart-page">

    <?= view('components/page-header', [
        'title' => 'Shopping Cart',
        'description' => '',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'Shopping Cart'],
        ],
    ]) ?>

    <div class="mz-container mz-cart-container">

        <?php if (session('error')): ?>
            <p class="mz-cart-alert" role="alert"><?= esc(session('error')) ?></p>
        <?php endif; ?>

        <?php if (empty($cartStores)): ?>

            <div class="mz-cart-empty">
                <div class="mz-cart-empty-icon"><ion-icon name="bag-handle-outline"></ion-icon></div>
                <h2>Your cart is empty</h2>
                <p>Items you add will show up here, grouped by seller.</p>
                <a href="<?= site_url('catalog') ?>">Browse catalog</a>
            </div>

        <?php else: ?>

        <div class="mz-cart-layout" id="mzCartLayout">

            <!-- LEFT: ITEMS -->
            <section class="mz-cart-items">

                <div class="mz-cart-title">
                    <h2>Your cart</h2>
                    <p data-cart-meta><?= $totalItems ?> <?= $totalItems === 1 ? 'item' : 'items' ?> from <?= $storeCount ?> <?= $storeCount === 1 ? 'seller' : 'sellers' ?></p>
                </div>

                <label class="mz-select-all">
                    <input type="checkbox" id="mzSelectAll">
                    <span>Select all available items</span>
                </label>

                <?php foreach ($cartStores as $store): ?>
                    <?php
                    $isActive = (string) $store['store_id'] === $defaultStoreId;
                    $storeQty = 0;
                    $storeSub = 0;
                    foreach ($store['items'] as $it) {
                        $storeQty += (int) $it['quantity'];
                        $storeSub += $it['available'] ? $it['price'] * $it['quantity'] : 0;
                    }
                    ?>

                    <section
                        class="mz-store-card <?= $isActive ? 'is-active' : '' ?>"
                        data-store-group
                        data-store-id="<?= esc($store['store_id']) ?>"
                    >

                        <header class="mz-store-head">
                            <label class="mz-store-pick" title="Check out this seller">
                                <input type="radio" name="checkout_store" value="<?= esc($store['store_id']) ?>" data-store-radio <?= $isActive ? 'checked' : '' ?>>
                                <span class="mz-radio-custom"></span>
                            </label>

                            <span class="mz-store-icon"><ion-icon name="storefront-outline"></ion-icon></span>

                            <div class="mz-store-identity">
                                <strong><?= esc($store['storeName']) ?></strong>
                            </div>

                            <div class="mz-store-totals">
                                <span data-store-meta><?= $storeQty ?> <?= $storeQty === 1 ? 'item' : 'items' ?> · Subtotal: <b><?= '$' . number_format($storeSub, 2) ?></b></span>
                            </div>
                        </header>

                        <?php foreach ($store['items'] as $item): ?>
                            <article class="mz-cart-item" data-cart-item data-item-id="<?= (int) $item['id'] ?>" data-stock="<?= (int) $item['stock'] ?>" data-price="<?= esc((string) $item['price']) ?>" data-name="<?= esc($item['name']) ?>" <?= $item['available'] ? '' : 'data-unavailable' ?>>

                                <label class="mz-check">
                                    <input type="checkbox" data-item-select value="<?= (int) $item['id'] ?>" <?= $isActive && $item['available'] ? 'checked' : 'disabled' ?>>
                                </label>

                                <div class="mz-cart-item-image">
                                    <img src="<?= esc($item['imageSrc'], 'attr') ?>" alt="<?= esc($item['name']) ?>">
                                </div>

                                <div class="mz-cart-item-info">
                                    <h3><?= esc($item['name']) ?></h3>
                                    <p>
                                        <span class="mz-each">$<?= number_format($item['price'], 2) ?> each</span>
                                        <?php if ($item['size'] !== ''): ?><span class="mz-chip"><?= esc($item['size']) ?></span><?php endif; ?>
                                        <span class="mz-chip mz-chip-soft"><?= esc($item['type']) ?></span>
                                        <?php if (! $item['available']): ?><span class="mz-chip mz-chip-unavailable">No longer available</span><?php endif; ?>
                                    </p>
                                </div>

                                <div class="mz-cart-item-side">
                                    <div class="mz-quantity-control">
                                        <button type="button" data-qty-change="-1" aria-label="Decrease quantity" <?= $item['available'] ? '' : 'disabled' ?>>&minus;</button>
                                        <span data-quantity><?= (int) $item['quantity'] ?></span>
                                        <button type="button" data-qty-change="1" aria-label="Increase quantity" <?= $item['available'] ? '' : 'disabled' ?>>+</button>
                                    </div>

                                    <strong class="mz-cart-item-price">$<?= number_format($item['price'] * $item['quantity'], 2) ?></strong>

                                    <button type="button" class="mz-cart-remove" data-remove-item aria-label="Remove <?= esc($item['name']) ?>">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </div>

                            </article>
                        <?php endforeach; ?>

                    </section>
                <?php endforeach; ?>

            </section>

            <!-- RIGHT: SUMMARY -->
            <aside class="mz-cart-summary">

                <h3><ion-icon name="receipt-outline"></ion-icon> Order summary</h3>

                <p class="mz-summary-store"><ion-icon name="storefront-outline"></ion-icon> <span id="summary-store-name"></span></p>

                <dl>
                    <div><dt>Items subtotal</dt><dd id="summary-subtotal">$0.00</dd></div>
                    <div><dt>Estimated Shipping</dt><dd class="mz-later">Calculated at checkout</dd></div>
                    <div><dt>Estimated Tax</dt><dd class="mz-later">Calculated at checkout</dd></div>
                    <div><dt>Estimated Import duty</dt><dd class="mz-later">Calculated at checkout</dd></div>
                </dl>

                <div class="mz-cart-total">
                    <span>Total Estimate</span>
                    <strong id="summary-total">$0.00</strong>
                </div>

                <button type="button" class="mz-cart-checkout-btn" id="mzCheckoutButton">
                    Continue to checkout ( <span id="summary-count">0</span> )
                </button>

                <a class="mz-continue-shopping" href="<?= site_url('catalog') ?>">
                    <ion-icon name="arrow-back-outline"></ion-icon> Continue shopping
                </a>

                <div class="mz-protection">
                    <ion-icon name="shield-checkmark-outline"></ion-icon>
                    <strong>MuazaGo Protection</strong>
                    <p>Full refund if your item doesn't arrive, 100% authentic curated fashion, and encrypted checkout.</p>
                </div>

            </aside>

        </div>

        <?php endif; ?>

    </div>
</main>

<!-- REMOVE CONFIRMATION -->
<div class="mz-modal" id="mzRemoveModal" hidden>
    <div class="mz-modal-box" role="dialog" aria-modal="true" aria-labelledby="mzRemoveTitle">
        <div class="mz-modal-icon"><ion-icon name="trash-outline"></ion-icon></div>
        <h3 id="mzRemoveTitle">Remove item from cart?</h3>
        <p>Remove "<span id="mzRemoveName"></span>" from your shopping cart?</p>
        <div class="mz-modal-actions">
            <button type="button" id="mzRemoveCancel">Cancel</button>
            <button type="button" id="mzRemoveConfirm" class="is-danger">Remove</button>
        </div>
    </div>
</div>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];
    const money = v => '$' + Number(v).toFixed(2);
    const plural = (n, w) => n + ' ' + w + (n === 1 ? '' : 's');

    const csrf = { name: <?= json_encode(csrf_token()) ?>, hash: <?= json_encode(csrf_hash()) ?> };
    const urls = {
        update: <?= json_encode(site_url('cart/update')) ?>,
        remove: <?= json_encode(site_url('cart/remove')) ?>,
        checkout: <?= json_encode(site_url('cart/checkout')) ?>
    };

    // Token CSRF berganti tiap POST, jadi setiap aksi menunggu aksi sebelumnya selesai.
    let queue = Promise.resolve();
    const inTurn = job => {
        const run = queue.then(job);
        queue = run.catch(() => {});
        return run;
    };

    async function post(url, values) {
        const body = new URLSearchParams(values);
        body.set(csrf.name, csrf.hash);

        const res = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        });
        const data = await res.json().catch(() => ({}));

        if (data.csrfHash) csrf.hash = data.csrfHash;

        if (res.status === 401 && data.loginUrl) {
            window.location.href = data.loginUrl;
            return new Promise(() => {});
        }
        // Ditolak filter CSRF, misalnya token sudah berganti di tab lain
        if (res.status === 403) throw new Error('This page is out of date. Please reload it and try again.');
        if (!res.ok || !data.success) throw new Error(data.message || 'Something went wrong. Please try again.');

        return data;
    }

    function setCartCount(n) {
        document.querySelectorAll('[data-cart-count]').forEach(el => { el.textContent = n; el.hidden = n <= 0; });
    }

    const layout = $('#mzCartLayout');
    if (!layout) return;

    const btn = $('#mzCheckoutButton');
    const allBox = $('#mzSelectAll');
    const modal = $('#mzRemoveModal');
    let pendingItem = null;

    const groups = () => $$('[data-store-group]');
    const activeGroup = () => groups().find(g => g.classList.contains('is-active'));
    const qtyOf = item => Number($('[data-quantity]', item).textContent);
    // Item nonaktif/terhapus tidak bisa dipilih dan tidak ikut subtotal
    const isAvailable = item => !item.hasAttribute('data-unavailable');
    const selectable = g => $$('[data-item-select]', g).filter(c => isAvailable(c.closest('[data-cart-item]')));

    function refresh() {
        let total = 0;

        groups().forEach(g => {
            let n = 0, sub = 0;
            $$('[data-cart-item]', g).forEach(item => {
                const q = qtyOf(item), line = q * Number(item.dataset.price);
                n += q;
                if (isAvailable(item)) sub += line;
                $('.mz-cart-item-price', item).textContent = money(line);
            });
            total += n;
            $('[data-store-meta]', g).innerHTML = plural(n, 'item') + ' · Subtotal: <b>' + money(sub) + '</b>';
        });

        $('[data-cart-meta]').textContent = plural(total, 'item') + ' from ' + plural(groups().length, 'seller');

        const g = activeGroup();
        if (!g) return;

        const boxes = selectable(g);
        const picked = boxes.filter(c => c.checked);
        let qty = 0, sub = 0;

        picked.forEach(c => {
            const item = c.closest('[data-cart-item]');
            qty += qtyOf(item);
            sub += qtyOf(item) * Number(item.dataset.price);
        });

        $('#summary-store-name').textContent = $('.mz-store-identity strong', g).textContent;
        $('#summary-subtotal').textContent = money(sub);
        $('#summary-total').textContent = money(sub);
        $('#summary-count').textContent = qty;
        btn.disabled = picked.length === 0;
        allBox.checked = boxes.length > 0 && picked.length === boxes.length;
        allBox.disabled = boxes.length === 0;
    }

    function activate(group, selectAll) {
        groups().forEach(g => {
            const on = g === group;
            g.classList.toggle('is-active', on);
            $('[data-store-radio]', g).checked = on;
            selectable(g).forEach(c => {
                c.disabled = !on;
                if (!on) c.checked = false;
                else if (selectAll) c.checked = true;
            });
        });
        refresh();
    }

    $$('[data-store-radio]').forEach(r => r.addEventListener('change', () => {
        const g = r.closest('[data-store-group]');
        if (!g.classList.contains('is-active')) activate(g, true);
    }));

    allBox.addEventListener('change', () => {
        const g = activeGroup();
        if (g) selectable(g).forEach(c => c.checked = allBox.checked);
        refresh();
    });

    $$('[data-item-select]').forEach(c => c.addEventListener('change', refresh));

    document.addEventListener('click', async e => {
        const q = e.target.closest('[data-qty-change]');
        if (q) {
            const item = q.closest('[data-cart-item]');
            const el = $('[data-quantity]', item);

            try {
                await inTurn(async () => {
                    // Dihitung saat gilirannya, supaya klik cepat tidak memakai jumlah lama
                    const next = Number(el.textContent) + Number(q.dataset.qtyChange);
                    if (!item.isConnected || next < 1 || next > Number(item.dataset.stock)) return;

                    const res = await post(urls.update, { item_id: item.dataset.itemId, quantity: next });
                    el.textContent = res.quantity;
                    setCartCount(res.count);
                    refresh();
                });
            } catch (err) {
                alert(err.message);
            }
            return;
        }

        const r = e.target.closest('[data-remove-item]');
        if (r) {
            pendingItem = r.closest('[data-cart-item]');
            $('#mzRemoveName').textContent = pendingItem.dataset.name;
            modal.hidden = false;
            $('#mzRemoveCancel').focus();
        }
    });

    const closeModal = () => { modal.hidden = true; pendingItem = null; };

    $('#mzRemoveCancel').addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

    $('#mzRemoveConfirm').addEventListener('click', async () => {
        const item = pendingItem;
        if (!item) return;

        try {
            await inTurn(async () => {
                if (!item.isConnected) return; // klik kedua, item sudah terhapus

                const res = await post(urls.remove, { item_id: item.dataset.itemId });

                setCartCount(res.count);
                const group = item.closest('[data-store-group]');
                item.remove();
                if (!$('[data-cart-item]', group)) group.remove();
                if (pendingItem === item) closeModal();

                if (groups().length === 0) {
                    layout.outerHTML = `<div class="mz-cart-empty">
                        <div class="mz-cart-empty-icon"><ion-icon name="bag-handle-outline"></ion-icon></div>
                        <h2>Your cart is empty</h2>
                        <p>Items you add will show up here, grouped by seller.</p>
                        <a href="<?= site_url('catalog') ?>">Browse catalog</a></div>`;
                    return;
                }
                activeGroup() ? refresh() : activate(groups()[0], true);
            });
        } catch (err) {
            alert(err.message);
        }
    });

    // Kirim item terpilih ke server, lalu lanjut ke checkout
    btn.addEventListener('click', () => inTurn(() => {
        const g = activeGroup();
        if (btn.disabled || !g) return;

        const form = document.createElement('form');
        form.method = 'post';
        form.action = urls.checkout;

        const add = (name, value) => {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = name; input.value = value;
            form.appendChild(input);
        };

        add(csrf.name, csrf.hash);
        $$('[data-item-select]:checked', g).forEach(c => add('items[]', c.value));

        document.body.appendChild(form);
        form.submit();

        return new Promise(() => {}); // halaman berpindah, aksi berikutnya tidak dikirim
    }));

    // Halaman yang dipulihkan lewat tombol Back memakai token lama
    window.addEventListener('pageshow', e => { if (e.persisted) window.location.reload(); });

    activate(activeGroup() || groups()[0], false);
});
</script>

</body>
</html>