<?php

$user      = $user ?? [];
$cards     = $cards ?? [];
$addresses = $addresses ?? [];
$maxCards  = $maxCards ?? 5;

$errors     = session('profile_errors') ?? [];
$cardErrors = session('card_errors') ?? [];
$cardOld    = session('card_old') ?? [];
$openModal  = (bool) session('open_card_modal');

$err = static fn (array $bag, string $f): string => isset($bag[$f])
    ? '<small class="mz-field-error">' . esc($bag[$f]) . '</small>' : '';
$bad = static fn (array $bag, string $f): string => isset($bag[$f]) ? 'is-invalid' : '';

$username = (string) ($user['username'] ?? '');
$fullName = trim((string) ($user['full_name'] ?? '')) ?: $username;

// Inisial avatar: maksimal 2 huruf dari nama lengkap
$parts = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY);
$initials = strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));

$role   = ucfirst((string) ($user['role'] ?? 'buyer'));
$status = (string) ($user['account_status'] ?? 'active');
$isActive = strtolower($status) === 'active';
$since  = ! empty($user['created_at']) ? date('F Y', strtotime($user['created_at'])) : '-';

$expLabel = static fn (array $c): string => sprintf('%02d/%02d', (int) $c['exp_month'], (int) $c['exp_year'] % 100);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'My Profile - MuazaGo') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/profile.css') ?>">
</head>

<body class="muazago-home mz-address-body mz-profile-body">

<?= $this->include('components/header') ?>

<main class="mz-profile-page">

    <?= view('components/page-header', [
        'title' => 'My Profile',
        'description' => 'Manage your personal details, saved cards, and delivery addresses.',
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => base_url('/')],
            ['label' => 'My Profile'],
        ],
    ]) ?>

    <div class="mz-container mz-profile-container">

        <?php if (session('success')): ?>
            <div class="mz-flash"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
        <?php endif; ?>

        <div class="mz-profile-layout">

            <!-- SIDEBAR -->
            <aside class="mz-profile-side">

                <section class="mz-profile-card mz-profile-summary">
                    <div class="mz-avatar" aria-hidden="true"><?= esc($initials) ?></div>
                    <h2><?= esc($fullName) ?></h2>
                    <p class="mz-handle">@<?= esc($username) ?></p>

                    <div class="mz-chip-row">
                        <span class="mz-tag"><?= esc($role) ?></span>
                        <span class="mz-tag mz-tag-green"><?= $isActive ? '<i class="mz-dot"></i> Active' : esc(ucfirst($status)) ?></span>
                    </div>

                    <ul class="mz-profile-meta">
                        <li><ion-icon name="mail-outline"></ion-icon> <?= esc($user['email'] ?? '') ?></li>
                        <li><ion-icon name="sparkles-outline"></ion-icon> Magic Link Authentication</li>
                        <li><ion-icon name="calendar-outline"></ion-icon> Member Since <?= esc($since) ?></li>
                    </ul>
                </section>

                <section class="mz-profile-card mz-hub">
                    <h3>My Account Hub</h3>

                    <a href="<?= site_url('orders') ?>">
                        <span class="mz-hub-icon"><ion-icon name="bag-handle-outline"></ion-icon></span>
                        <span><strong>Order History</strong><small>Track and review your purchases</small></span>
                        <ion-icon name="chevron-forward-outline" class="mz-hub-arrow"></ion-icon>
                    </a>
                    <a href="#cards">
                        <span class="mz-hub-icon"><ion-icon name="card-outline"></ion-icon></span>
                        <span><strong>Payment Cards</strong><small>Manage credit &amp; debit cards</small></span>
                        <ion-icon name="chevron-forward-outline" class="mz-hub-arrow"></ion-icon>
                    </a>
                    <a href="<?= site_url('addresses') ?>">
                        <span class="mz-hub-icon"><ion-icon name="location-outline"></ion-icon></span>
                        <span><strong>Delivery Addresses</strong><small>Manage saved shipping destinations</small></span>
                        <ion-icon name="chevron-forward-outline" class="mz-hub-arrow"></ion-icon>
                    </a>
                    <a href="<?= site_url('wishlist') ?>">
                        <span class="mz-hub-icon"><ion-icon name="heart-outline"></ion-icon></span>
                        <span><strong>Saved Wishlist</strong><small>View garments and items you like</small></span>
                        <ion-icon name="chevron-forward-outline" class="mz-hub-arrow"></ion-icon>
                    </a>
                </section>

            </aside>

            <!-- MAIN -->
            <div class="mz-profile-main">

                <!-- PERSONAL INFORMATION -->
                <section class="mz-profile-card" id="personal">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="person-outline"></ion-icon></span>
                        <div>
                            <h3>Personal Information</h3>
                            <p>Update your name and public handle displayed across MuazaGo.</p>
                        </div>
                    </div>

                    <form method="post" action="<?= site_url('profile') ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mz-field">
                            <label for="full_name">Full Name <b>*</b></label>
                            <div class="mz-input-icon">
                                <ion-icon name="person-outline"></ion-icon>
                                <input type="text" id="full_name" name="full_name" maxlength="120" required
                                       class="<?= $bad($errors, 'full_name') ?>"
                                       value="<?= esc(old('full_name', $fullName)) ?>">
                            </div>
                            <?= $err($errors, 'full_name') ?>
                        </div>

                        <div class="mz-field">
                            <label for="username">Public Handle / Username</label>
                            <div class="mz-input-icon">
                                <span class="mz-at">@</span>
                                <input type="text" id="username" name="username" maxlength="30" required
                                       autocapitalize="none" spellcheck="false"
                                       class="<?= $bad($errors, 'username') ?>"
                                       value="<?= esc(old('username', $username)) ?>">
                            </div>
                            <small>3 to 30 characters: lowercase letters, digits, and single hyphens.</small>
                            <?= $err($errors, 'username') ?>
                        </div>

                        <div class="mz-field">
                            <label for="email">Email Address</label>
                            <div class="mz-input-icon is-readonly">
                                <ion-icon name="mail-outline"></ion-icon>
                                <input type="email" id="email" value="<?= esc($user['email'] ?? '') ?>" readonly tabindex="-1">
                            </div>
                            <small><ion-icon name="sparkles-outline"></ion-icon> Registered account email (logins use magic link).</small>
                        </div>

                        <div class="mz-form-actions">
                            <button type="submit" class="mz-btn">
                                <ion-icon name="save-outline"></ion-icon> Save Changes
                            </button>
                        </div>
                    </form>
                </section>

                <!-- SAVED PAYMENT CARDS -->
                <section class="mz-profile-card" id="cards">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="card-outline"></ion-icon></span>
                        <div>
                            <h3>Saved Payment Cards</h3>
                            <p>Manage your credit and debit cards for fast, secure checkout.</p>
                        </div>
                        <?php if (count($cards) < $maxCards): ?>
                            <button type="button" class="mz-btn mz-head-btn" data-open-card-modal>
                                <ion-icon name="add-outline"></ion-icon> Add New Card
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($cards)): ?>
                        <div class="mz-address-empty mz-empty-compact">
                            <div class="mz-address-empty-icon"><ion-icon name="card-outline"></ion-icon></div>
                            <h3>No payment cards saved yet.</h3>
                            <p>Save a credit or debit card for faster checkout on your next order.</p>
                            <button type="button" class="mz-btn" data-open-card-modal>
                                <ion-icon name="add-outline"></ion-icon> Add New Card
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="mz-address-list">
                            <?php foreach ($cards as $c): ?>
                                <article class="mz-address-card mz-card-row <?= (int) $c['is_default'] === 1 ? 'is-default' : '' ?>">
                                    <header>
                                        <strong><?= esc($c['brand']) ?> &bull;&bull;&bull;&bull; <?= esc($c['last4']) ?></strong>
                                        <?php if ((int) $c['is_default'] === 1): ?><span class="mz-tag mz-tag-green">Default</span><?php endif; ?>
                                    </header>
                                    <p><?= esc($c['holder_name']) ?> &middot; Expires <?= esc($expLabel($c)) ?></p>

                                    <div class="mz-address-actions">
                                        <?php if ((int) $c['is_default'] !== 1): ?>
                                            <form method="post" action="<?= site_url('profile/cards/' . (int) $c['id'] . '/default') ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="mz-link-btn">Set as default</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="post" action="<?= site_url('profile/cards/' . (int) $c['id'] . '/delete') ?>"
                                              onsubmit="return confirm('Remove this card?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="mz-link-btn is-danger">Remove</button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- HUBUNGKAN PEMBAYARAN -->
                <section class="mz-profile-card" id="connect-payment">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="wallet-outline"></ion-icon></span>
                        <div>
                            <h3>Hubungkan Pembayaran</h3>
                            <p>Hubungkan metode pembayaran untuk memudahkan pembayaran otomatis.</p>
                        </div>
                    </div>

                    <button type="button" class="mz-btn" data-connect-payment>Hubungkan Pembayaran</button>
                    <p class="mz-inline-note" data-connect-note hidden>Fitur ini belum tersedia. Tombol ini disiapkan untuk integrasi penyedia pembayaran.</p>
                </section>

                <!-- DELIVERY ADDRESSES -->
                <section class="mz-profile-card" id="addresses">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="location-outline"></ion-icon></span>
                        <div>
                            <h3>Delivery Addresses</h3>
                            <p>Manage where your orders get delivered.</p>
                        </div>
                        <a href="<?= site_url('addresses') ?>" class="mz-btn mz-head-btn">
                            <ion-icon name="add-outline"></ion-icon> Add New Address
                        </a>
                    </div>

                    <?php if (empty($addresses)): ?>
                        <div class="mz-address-empty mz-empty-compact">
                            <div class="mz-address-empty-icon"><ion-icon name="location-outline"></ion-icon></div>
                            <h3>No delivery addresses saved yet.</h3>
                            <p>Add a shipping address so you can place orders smoothly.</p>
                            <a href="<?= site_url('addresses') ?>" class="mz-btn">
                                <ion-icon name="add-outline"></ion-icon> Add New Address
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="mz-address-list">
                            <?php foreach (array_slice($addresses, 0, 3) as $a): ?>
                                <article class="mz-address-card <?= (int) $a['is_default'] === 1 ? 'is-default' : '' ?>">
                                    <header>
                                        <strong><?= esc($a['recipient']) ?></strong>
                                        <?php if (! empty($a['label'])): ?><span class="mz-tag"><?= esc($a['label']) ?></span><?php endif; ?>
                                        <?php if ((int) $a['is_default'] === 1): ?><span class="mz-tag mz-tag-green">Default</span><?php endif; ?>
                                    </header>
                                    <p><?= esc($a['phone']) ?></p>
                                    <p>
                                        <?= esc($a['street']) ?><?= ! empty($a['unit']) ? ', ' . esc($a['unit']) : '' ?>,
                                        <?= esc($a['city']) ?><?= ! empty($a['region']) ? ', ' . esc($a['region']) : '' ?><?= ! empty($a['postal']) ? ' ' . esc($a['postal']) : '' ?>,
                                        <?= esc($a['country']) ?>
                                    </p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= site_url('addresses') ?>" class="mz-link-btn mz-manage-link">
                            Manage all addresses (<?= count($addresses) ?>) &rarr;
                        </a>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </div>
</main>

<!-- MODAL: ADD NEW CARD -->
<div class="mz-modal" id="mzCardModal" role="dialog" aria-modal="true" aria-labelledby="mzCardTitle" hidden>
    <div class="mz-modal-backdrop" data-close-card-modal></div>

    <div class="mz-modal-dialog">
        <div class="mz-modal-head">
            <h3 id="mzCardTitle">Add New Card</h3>
            <button type="button" class="mz-modal-close" aria-label="Close" data-close-card-modal>
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>

        <form method="post" action="<?= site_url('profile/cards') ?>" autocomplete="off" novalidate>
            <?= csrf_field() ?>

            <div class="mz-modal-body">
                <div class="mz-field">
                    <label for="holder_name">Cardholder Name <b>*</b></label>
                    <input type="text" id="holder_name" name="holder_name" maxlength="120" autocomplete="cc-name"
                           placeholder="Name as printed on card" class="<?= $bad($cardErrors, 'holder_name') ?>"
                           value="<?= esc($cardOld['holder_name'] ?? '') ?>" required>
                    <?= $err($cardErrors, 'holder_name') ?>
                </div>

                <div class="mz-field">
                    <label for="card_number">Card Number <b>*</b></label>
                    <div class="mz-card-number">
                        <input type="text" id="card_number" name="card_number" inputmode="numeric" maxlength="23"
                               autocomplete="cc-number" placeholder="Card number" class="<?= $bad($cardErrors, 'card_number') ?>" required>
                        <span class="mz-brands" aria-hidden="true">
                            <i class="mz-brand mz-brand-visa">VISA</i>
                            <i class="mz-brand mz-brand-mc"></i>
                            <i class="mz-brand mz-brand-jcb">JCB</i>
                            <i class="mz-brand mz-brand-amex">AMEX</i>
                        </span>
                    </div>
                    <?= $err($cardErrors, 'card_number') ?>
                </div>

                <div class="mz-field-row mz-field-row-2">
                    <div class="mz-field">
                        <label for="expiry">Expiration Date <b>*</b></label>
                        <input type="text" id="expiry" name="expiry" inputmode="numeric" maxlength="5"
                               autocomplete="cc-exp" placeholder="MM/YY" class="<?= $bad($cardErrors, 'expiry') ?>"
                               value="<?= esc($cardOld['expiry'] ?? '') ?>" required>
                        <?= $err($cardErrors, 'expiry') ?>
                    </div>
                    <div class="mz-field">
                        <label for="cvv">Security Code (CVV) <b>*</b></label>
                        <input type="password" id="cvv" name="cvv" inputmode="numeric" maxlength="4"
                               autocomplete="cc-csc" placeholder="123" class="<?= $bad($cardErrors, 'cvv') ?>" required>
                        <?= $err($cardErrors, 'cvv') ?>
                    </div>
                </div>

                <label class="mz-check">
                    <input type="checkbox" name="is_default" value="1" <?= ! empty($cardOld['is_default']) ? 'checked' : '' ?>>
                    <span>Set as default payment card</span>
                </label>
            </div>

            <div class="mz-modal-foot">
                <button type="button" class="mz-btn-ghost" data-close-card-modal>Cancel</button>
                <button type="submit" class="mz-btn">
                    <ion-icon name="save-outline"></ion-icon> Save Card
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
(function () {
    var modal = document.getElementById('mzCardModal');
    var lastFocus = null;

    function openModal() {
        lastFocus = document.activeElement;
        modal.hidden = false;
        document.body.classList.add('mz-modal-open');
        document.getElementById('holder_name').focus();
    }

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('mz-modal-open');
        if (lastFocus) lastFocus.focus();
    }

    document.querySelectorAll('[data-open-card-modal]').forEach(function (b) { b.addEventListener('click', openModal); });
    document.querySelectorAll('[data-close-card-modal]').forEach(function (b) { b.addEventListener('click', closeModal); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

    // Format nomor kartu (grup 4 digit) dan tanggal kedaluwarsa (MM/YY)
    document.getElementById('card_number').addEventListener('input', function () {
        var d = this.value.replace(/\D/g, '').slice(0, 19);
        this.value = d.replace(/(.{4})/g, '$1 ').trim();
    });

    document.getElementById('expiry').addEventListener('input', function () {
        var d = this.value.replace(/\D/g, '').slice(0, 4);
        this.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
    });

    document.getElementById('cvv').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 4);
    });

    var connectBtn = document.querySelector('[data-connect-payment]');
    var connectNote = document.querySelector('[data-connect-note]');
    if (connectBtn) connectBtn.addEventListener('click', function () { connectNote.hidden = false; });

    <?php if ($openModal): ?>openModal();<?php endif; ?>
})();
</script>

</body>
</html>
