<?php
/* Form dan status pengajuan seller. $store null = belum pernah mendaftar. Toko Approved dialihkan controller ke Listings. */
$status = strtolower((string) ($store['approval_status'] ?? ''));
$canApply = ! $isAdmin && $status !== 'pending';
$reason = trim((string) ($store['rejection_reason'] ?? ''));

// Toko menyimpan nama negara, sedangkan form mengirim kodenya
$countryCode = (string) array_search($store['country'] ?? null, array_map(static fn (array $c): string => $c[0], $countries), true);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/seller.css') ?>">
</head>

<body class="muazago-home">

<?= $this->include('components/header') ?>

<main class="mz-address-page">

    <?= view('components/page-header', [
        'title' => 'Sell on MuazaGo',
        'description' => 'Open your own shop and reach buyers on MuazaGo.',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'Sell on MuazaGo'],
        ],
    ]) ?>

    <div class="mz-container mz-address-container mz-apply">

        <?php if (session('error')): ?>
            <div class="mz-flash is-error" role="alert"><ion-icon name="alert-circle-outline"></ion-icon> <?= esc(session('error')) ?></div>
        <?php endif; ?>

        <?php if ($isAdmin): ?>

            <div class="mz-orders-empty">
                <div class="mz-orders-empty-icon"><ion-icon name="lock-closed-outline"></ion-icon></div>
                <h3>Administrator accounts cannot open a shop</h3>
                <p>Please use a different account to apply as a seller.</p>
                <a href="<?= site_url('/') ?>" class="mz-btn">Back to MuazaGo</a>
            </div>

        <?php elseif (! $canApply): ?>

            <section class="mz-address-form-card">
                <div class="mz-form-head">
                    <span><ion-icon name="time-outline"></ion-icon></span>
                    <div>
                        <h3>Your shop is under review</h3>
                        <p>We are checking your application. You can add listings once it is approved.</p>
                    </div>
                </div>

                <dl class="mz-apply-summary">
                    <div><dt>Shop name</dt><dd><?= esc($store['store_name']) ?></dd></div>
                    <div><dt>Shop URL</dt><dd><?= esc($store['store_username']) ?></dd></div>
                    <div><dt>Country</dt><dd><?= esc($store['country'] ?? '-') ?></dd></div>
                    <div><dt>Description</dt><dd><?= esc($store['description'] ?? '-') ?></dd></div>
                </dl>
            </section>

        <?php else: ?>

            <?php if ($status === 'rejected'): ?>
                <div class="mz-flash is-error mz-apply-reason">
                    <ion-icon name="close-circle-outline"></ion-icon>
                    <div>
                        <strong>Your last application was not approved.</strong>
                        <?php if ($reason !== ''): ?><p>Reason: <?= esc($reason) ?></p><?php endif; ?>
                        <p>Update your details below and send it again.</p>
                    </div>
                </div>
            <?php endif; ?>

            <form class="mz-listing-form" id="mzApplyForm" method="post" action="<?= site_url('seller/application') ?>" novalidate>
                <?= csrf_field() ?>
                <div class="mz-flash is-error" id="mzFormMessage" role="alert" tabindex="-1" hidden></div>

                <section class="mz-address-form-card">
                    <div class="mz-form-head">
                        <span><ion-icon name="storefront-outline"></ion-icon></span>
                        <div>
                            <h3>Shop details</h3>
                            <p>Our team reviews every application before a shop opens.</p>
                        </div>
                    </div>

                    <div class="mz-field">
                        <label for="store_name">Shop name <b>*</b></label>
                        <input type="text" id="store_name" name="store_name" maxlength="100" autocomplete="off" required
                            value="<?= esc(old('store_name', $store['store_name'] ?? '', false)) ?>" aria-describedby="store_nameError">
                        <small class="mz-field-error" id="store_nameError" hidden></small>
                    </div>

                    <div class="mz-field">
                        <label for="store_username">Shop URL <b>*</b></label>
                        <input type="text" id="store_username" name="store_username" maxlength="100" autocomplete="off" autocapitalize="none" spellcheck="false" required
                            value="<?= esc(old('store_username', $store['store_username'] ?? '', false)) ?>" placeholder="my-vintage-shop" aria-describedby="store_usernameHint store_usernameError">
                        <small id="store_usernameHint">Letters, numbers, and hyphens only. Buyers will find you at <?= esc(site_url('store')) ?>/your-shop-url</small>
                        <small class="mz-field-error" id="store_usernameError" hidden></small>
                    </div>

                    <div class="mz-field">
                        <label for="country">Country <b>*</b></label>
                        <select id="country" name="country" required aria-describedby="countryError">
                            <option value="">Select country</option>
                            <?php foreach ($countries as $code => [$name, , $flag]): ?>
                                <option value="<?= esc($code) ?>" <?= old('country', $countryCode, false) === $code ? 'selected' : '' ?>><?= $flag ?> <?= esc($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="mz-field-error" id="countryError" hidden></small>
                    </div>

                    <div class="mz-field">
                        <label for="description">Shop description <em>(optional)</em></label>
                        <textarea id="description" name="description" rows="5" aria-describedby="descriptionHint descriptionError"><?= "\n" . esc(old('description', $store['description'] ?? '', false)) ?></textarea>
                        <small id="descriptionHint">Tell buyers what you sell. Up to 500 characters.</small>
                        <small class="mz-field-error" id="descriptionError" hidden></small>
                    </div>

                    <button type="submit" class="mz-btn mz-save-btn" id="mzApplySend"><?= $status === 'rejected' ? 'Send again' : 'Send application' ?></button>
                </section>
            </form>

        <?php endif; ?>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<?php if ($canApply): ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>
<script src="<?= base_url('assets/js/seller-apply.js') ?>"></script>
<?php endif; ?>

</body>
</html>
