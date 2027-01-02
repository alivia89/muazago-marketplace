<?php
$isActive = (int) $store['is_active'] === 1;
$date = static fn (?string $v): string => $v ? date('d M Y', strtotime($v)) : '-';
$text = static fn (?string $v): string => trim((string) $v) !== '' ? esc($v) : '-';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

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
            <?php if (session('success')): ?>
                <div class="mz-flash" role="status"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mz-flash is-error" role="alert"><ion-icon name="alert-circle-outline"></ion-icon> <?= esc(session('error')) ?></div>
            <?php endif; ?>

            <div class="mz-listing-form">
                <div>
                    <a href="<?= site_url('admin/shops') ?>" class="mz-back-btn"><ion-icon name="arrow-back-outline"></ion-icon> All sellers</a>
                </div>

                <section class="mz-address-form-card">
                    <div class="mz-form-head mz-review-head">
                        <span><ion-icon name="storefront-outline"></ion-icon></span>
                        <div>
                            <h3><?= esc($store['store_name']) ?></h3>
                            <?php if ($isActive): /* halaman toko nonaktif 404 */ ?><p><a href="<?= site_url('store/' . rawurlencode($store['store_username'])) ?>">View shop</a></p><?php endif; ?>
                        </div>
                        <em class="mz-status is-<?= $isActive ? 'active' : 'inactive' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></em>
                    </div>

                    <dl class="mz-apply-summary mz-review-summary">
                        <div><dt>Shop URL</dt><dd><?= esc($store['store_username']) ?></dd></div>
                        <div><dt>Country</dt><dd><?= $text($store['country']) ?></dd></div>
                        <div><dt>Listings</dt><dd><?= (int) $store['total_listings'] ?></dd></div>
                        <div><dt>Orders</dt><dd><?= $totalOrders ?></dd></div>
                        <div><dt>First applied</dt><dd><?= $date($store['created_at']) ?></dd></div>
                        <div><dt>Approved</dt><dd><?= $date($store['approved_at']) ?></dd></div>
                        <div class="is-wide"><dt>Description</dt><dd><?= $text($store['description']) ?></dd></div>
                    </dl>
                </section>

                <section class="mz-address-form-card">
                    <div class="mz-form-head">
                        <span><ion-icon name="person-outline"></ion-icon></span>
                        <div><h3>Seller account</h3></div>
                    </div>

                    <dl class="mz-apply-summary mz-review-summary">
                        <div><dt>Full name</dt><dd><?= $text($store['full_name']) ?></dd></div>
                        <div><dt>Username</dt><dd><?= esc($store['username']) ?></dd></div>
                        <div><dt>Email</dt><dd><?= esc($store['email']) ?></dd></div>
                        <div><dt>Account status</dt><dd><?= esc(ucfirst($store['account_status'])) ?></dd></div>
                    </dl>
                </section>

                <section class="mz-address-form-card" id="mzDecision">
                    <div class="mz-form-head">
                        <span><ion-icon name="power-outline"></ion-icon></span>
                        <div>
                            <h3><?= $isActive ? 'Deactivate this shop' : 'Activate this shop' ?></h3>
                            <p><?= $isActive ? 'Buyers will no longer see this shop or its products, and the seller will lose access to Shop Manager. Existing orders are kept.' : 'Buyers will see this shop and its products again, and the seller can open Shop Manager.' ?></p>
                        </div>
                    </div>

                    <div class="mz-flash is-error mz-review-message" id="mzFormMessage" role="alert" tabindex="-1" hidden></div>

                    <form method="post" action="<?= site_url('admin/sellers/' . $store['id'] . '/toggle-active') ?>" data-confirm="<?= $isActive ? 'Deactivate this shop? You can activate it again later.' : 'Activate this shop again?' ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="is_active" value="<?= $isActive ? 0 : 1 ?>">
                        <button type="submit" class="mz-btn<?= $isActive ? ' mz-btn-danger' : '' ?>"><?= $isActive ? 'Deactivate shop' : 'Activate shop' ?></button>
                    </form>
                </section>

                <?php if ($history !== []): ?>
                    <section class="mz-address-form-card">
                        <div class="mz-form-head">
                            <span><ion-icon name="time-outline"></ion-icon></span>
                            <div><h3>History</h3></div>
                        </div>

                        <dl class="mz-apply-summary">
                            <?php foreach ($history as $log): ?>
                                <div>
                                    <dt><?= $date($log['created_at']) ?> by <?= esc($log['username'] ?? '-') ?></dt>
                                    <dd><strong><?= esc($log['new_status']) ?></strong><?php if (trim((string) $log['reason']) !== ''): ?>: <?= esc($log['reason']) ?><?php endif; ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </section>
                <?php endif; ?>
            </div>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>
<script src="<?= base_url('assets/js/admin-decisions.js') ?>"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
