<?php

$addresses = $addresses ?? [];
$countries = $countries ?? [];
$return = $return ?? '';
$errors = session('errors') ?? [];
$backUrl = $return === 'checkout' ? site_url('checkout') : site_url('/');
$backLabel = $return === 'checkout' ? 'Back to Checkout' : 'Back';

$err = static fn (string $f): string => isset($errors[$f])
    ? '<small class="mz-field-error">' . esc($errors[$f]) . '</small>' : '';
$bad = static fn (string $f): string => isset($errors[$f]) ? 'is-invalid' : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'Delivery Addresses - MuazaGo') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
</head>

<body class="muazago-home mz-address-body">

<?= $this->include('components/header') ?>

<main class="mz-address-page">

    <?= view('components/page-header', [
        'title' => 'Delivery Addresses',
        'description' => 'Manage your shipping destinations for faster checkout.',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'Delivery Addresses'],
        ],
    ]) ?>

    <div class="mz-container mz-address-container">

        <a href="<?= $backUrl ?>" class="mz-back-btn">
            <ion-icon name="arrow-back-outline"></ion-icon> <?= $backLabel ?>
        </a>

        <?php if (session('success')): ?>
            <div class="mz-flash"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
        <?php endif; ?>

        <?php if (session('error')): ?>
            <div class="mz-flash is-error" role="alert"><ion-icon name="alert-circle-outline"></ion-icon> <?= esc(session('error')) ?></div>
        <?php endif; ?>

        <div class="mz-address-layout">

            <!-- SAVED ADDRESSES -->
            <section>
                <h2 class="mz-address-heading">Saved addresses</h2>

                <?php if (empty($addresses)): ?>

                    <div class="mz-address-empty">
                        <div class="mz-address-empty-icon"><ion-icon name="location-outline"></ion-icon></div>
                        <h3>No addresses yet</h3>
                        <p>Add the address where you want your purchases delivered. Your first address will automatically be selected as your primary default.</p>
                        <a href="#mzAddressForm" class="mz-btn" data-focus-form>
                            <ion-icon name="add-circle-outline"></ion-icon> Add your first address
                        </a>
                    </div>

                <?php else: ?>

                    <div class="mz-address-list">
                        <?php foreach ($addresses as $a): ?>
                            <article class="mz-address-card <?= (int) $a['is_default'] === 1 ? 'is-default' : '' ?>">
                                <header>
                                    <strong><?= esc($a['recipient']) ?></strong>
                                    <?php if (!empty($a['label'])): ?><span class="mz-tag"><?= esc($a['label']) ?></span><?php endif; ?>
                                    <?php if ((int) $a['is_default'] === 1): ?><span class="mz-tag mz-tag-green">Default</span><?php endif; ?>
                                </header>
                                <p><?= esc($a['phone']) ?></p>
                                <p>
                                    <?= esc($a['street']) ?><?= !empty($a['unit']) ? ', ' . esc($a['unit']) : '' ?>,
                                    <?= esc($a['city']) ?><?= !empty($a['region']) ? ', ' . esc($a['region']) : '' ?><?= !empty($a['postal']) ? ' ' . esc($a['postal']) : '' ?>,
                                    <?= esc($a['country']) ?>
                                </p>

                                <div class="mz-address-actions">
                                    <?php if ((int) $a['is_default'] !== 1): ?>
                                        <form method="post" action="<?= site_url('addresses/' . (int) $a['id'] . '/default') ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="mz-link-btn">Set as default</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post" action="<?= site_url('addresses/' . (int) $a['id'] . '/delete') ?>"
                                          onsubmit="return confirm('Remove this address?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="mz-link-btn is-danger">Remove</button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            </section>

            <!-- ADD NEW ADDRESS -->
            <section class="mz-address-form-card" id="mzAddressForm">

                <div class="mz-form-head">
                    <span><ion-icon name="add-circle-outline"></ion-icon></span>
                    <div>
                        <h3>Add new address</h3>
                        <p>New addresses can be selected at checkout or set as your default.</p>
                    </div>
                </div>

                <form method="post" action="<?= site_url('addresses') ?>" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="return" value="<?= esc($return) ?>">

                    <div class="mz-field">
                        <label for="label">Address label <em>(optional)</em></label>
                        <input type="text" id="label" name="label" maxlength="50" value="<?= esc(old('label', null, false)) ?>" placeholder="e.g. Home, Office, Apartment">
                        <small>A tag or short name to easily distinguish this address.</small>
                        <?= $err('label') ?>
                    </div>

                    <div class="mz-field">
                        <label for="recipient">Recipient name <b>*</b></label>
                        <input type="text" id="recipient" name="recipient" class="<?= $bad('recipient') ?>" value="<?= esc(old('recipient', null, false)) ?>" placeholder="e.g. John Doe" required>
                        <?= $err('recipient') ?>
                    </div>

                    <div class="mz-field">
                        <label for="phone">Phone <b>*</b></label>
                        <div class="mz-phone">
                            <select name="phone_code" aria-label="Country code">
                                <?php foreach ($countries as $code => [$name, $dial, $flag]): ?>
                                    <option value="<?= esc($dial) ?>" <?= old('phone_code', '+62') === $dial ? 'selected' : '' ?>><?= $flag ?> <?= esc($name) ?> (<?= esc($dial) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <input type="tel" id="phone" name="phone" class="<?= $bad('phone') ?>" value="<?= esc(old('phone', null, false)) ?>" placeholder="8123456789" inputmode="tel" required>
                        </div>
                        <?= $err('phone') ?><?= $err('phone_code') ?>
                    </div>

                    <hr>

                    <div class="mz-field">
                        <label for="country">Country <b>*</b></label>
                        <select id="country" name="country" class="<?= $bad('country') ?>" required>
                            <option value="">Select country</option>
                            <?php foreach ($countries as $code => [$name, $dial, $flag]): ?>
                                <option value="<?= esc($code) ?>" <?= old('country', 'ID') === $code ? 'selected' : '' ?>><?= $flag ?> <?= esc($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $err('country') ?>
                    </div>

                    <div class="mz-field">
                        <label for="street">Street address <b>*</b></label>
                        <input type="text" id="street" name="street" class="<?= $bad('street') ?>" value="<?= esc(old('street', null, false)) ?>" placeholder="House number and street name" required>
                        <?= $err('street') ?>
                    </div>

                    <div class="mz-field">
                        <label for="unit">Apartment, suite, unit <em>(optional)</em></label>
                        <input type="text" id="unit" name="unit" value="<?= esc(old('unit', null, false)) ?>" placeholder="Apt, Suite, Unit, Building, Floor, etc.">
                    </div>

                    <div class="mz-field-row">
                        <div class="mz-field">
                            <label for="city">City <b>*</b></label>
                            <input type="text" id="city" name="city" class="<?= $bad('city') ?>" value="<?= esc(old('city', null, false)) ?>" placeholder="City" required>
                            <?= $err('city') ?>
                        </div>
                        <div class="mz-field">
                            <label for="region">State / Province <em>(optional)</em></label>
                            <input type="text" id="region" name="region" value="<?= esc(old('region', null, false)) ?>" placeholder="State or Province">
                        </div>
                        <div class="mz-field">
                            <label for="postal">Postal code <em>(optional)</em></label>
                            <input type="text" id="postal" name="postal" value="<?= esc(old('postal', null, false)) ?>" placeholder="ZIP / Postal code">
                        </div>
                    </div>

                    <label class="mz-default-box">
                        <input type="checkbox" name="is_default" value="1" <?= old('is_default') ? 'checked' : '' ?>>
                        <span>
                            <strong>Set as default delivery address</strong>
                            <small>Future checkout orders will automatically use this address.</small>
                        </span>
                    </label>

                    <button type="submit" class="mz-btn mz-save-btn">
                        <ion-icon name="checkmark-circle-outline"></ion-icon> Save address
                    </button>
                </form>
            </section>

        </div>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
document.querySelectorAll('[data-focus-form]').forEach(function (a) {
    a.addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('mzAddressForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.getElementById('label').focus({ preventScroll: true });
    });
});
</script>

</body>
</html>