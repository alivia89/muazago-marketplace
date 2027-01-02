<?php
$isPending = $application['approval_status'] === 'Pending';
$isApproved = $application['approval_status'] === 'Approved';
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

    <?= view('components/admin-sidebar', ['active' => 'applications']) ?>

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
                    <a href="<?= site_url('admin/applications') ?>" class="mz-back-btn"><ion-icon name="arrow-back-outline"></ion-icon> All applications</a>
                </div>

                <section class="mz-address-form-card">
                    <div class="mz-form-head mz-review-head">
                        <span><ion-icon name="storefront-outline"></ion-icon></span>
                        <div>
                            <h3><?= esc($application['store_name']) ?></h3>
                            <?php if ($isApproved): ?>
                                <p><?php if ((int) $application['is_active'] === 1): /* halaman toko nonaktif 404 */ ?><a href="<?= site_url('store/' . rawurlencode($application['store_username'])) ?>">View shop</a> &middot; <?php endif; ?><a href="<?= site_url('admin/shops/' . $application['id']) ?>">Manage seller</a></p>
                            <?php endif; ?>
                        </div>
                        <em class="mz-status is-<?= esc(strtolower($application['approval_status']), 'attr') ?>"><?= esc($application['approval_status']) ?></em>
                    </div>

                    <dl class="mz-apply-summary mz-review-summary">
                        <div><dt>Shop URL</dt><dd><?= esc($application['store_username']) ?></dd></div>
                        <div><dt>Country</dt><dd><?= $text($application['country']) ?></dd></div>
                        <div><dt>First applied</dt><dd><?= $date($application['created_at']) ?></dd></div>
                        <div><dt>Last updated</dt><dd><?= $date($application['updated_at']) ?></dd></div>
                        <div class="is-wide"><dt>Description</dt><dd><?= $text($application['description']) ?></dd></div>
                    </dl>
                </section>

                <section class="mz-address-form-card">
                    <div class="mz-form-head">
                        <span><ion-icon name="person-outline"></ion-icon></span>
                        <div><h3>Applicant</h3></div>
                    </div>

                    <dl class="mz-apply-summary mz-review-summary">
                        <div><dt>Full name</dt><dd><?= $text($application['full_name']) ?></dd></div>
                        <div><dt>Username</dt><dd><?= esc($application['username']) ?></dd></div>
                        <div><dt>Email</dt><dd><?= esc($application['email']) ?></dd></div>
                        <div><dt>Account status</dt><dd><?= esc(ucfirst($application['account_status'])) ?></dd></div>
                    </dl>
                </section>

                <?php if ($isPending): ?>
                    <section class="mz-address-form-card" id="mzDecision">
                        <div class="mz-form-head">
                            <span><ion-icon name="checkmark-done-outline"></ion-icon></span>
                            <div>
                                <h3>Decision</h3>
                                <p>An approved shop can add listings right away.</p>
                            </div>
                        </div>

                        <div class="mz-flash is-error mz-review-message" id="mzFormMessage" role="alert" tabindex="-1" hidden></div>

                        <form method="post" action="<?= site_url('admin/sellers/' . $application['id'] . '/approve') ?>" data-confirm="Approve this shop? The applicant can start selling right away.">
                            <?= csrf_field() ?>
                            <button type="submit" class="mz-btn">Approve shop</button>
                        </form>

                        <hr>

                        <form method="post" action="<?= site_url('admin/sellers/' . $application['id'] . '/reject') ?>" data-confirm="Reject this application? The applicant can fix it and apply again." novalidate>
                            <?= csrf_field() ?>
                            <div class="mz-field">
                                <label for="reason">Reason for rejection <b>*</b></label>
                                <textarea id="reason" name="reason" rows="3" required aria-describedby="reasonHint reasonError"></textarea>
                                <small id="reasonHint">The applicant will see this reason. Only needed when you reject.</small>
                                <small class="mz-field-error" id="reasonError" hidden></small>
                            </div>
                            <button type="submit" class="mz-btn mz-btn-danger">Reject application</button>
                        </form>
                    </section>
                <?php endif; ?>

                <?php if ($history !== []): ?>
                    <section class="mz-address-form-card">
                        <div class="mz-form-head">
                            <span><ion-icon name="time-outline"></ion-icon></span>
                            <div><h3>Decision history</h3></div>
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
<?php if ($isPending): ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>
<script src="<?= base_url('assets/js/admin-decisions.js') ?>"></script>
<?php endif; ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
