<?php
/**
 * Menu akun, dipakai header marketplace dan bar atas halaman seller serta admin.
 * $inSeller = true menyembunyikan link belanja dan link toko.
 */
$inSeller = $inSeller ?? false;
$showSoon = $showSoon ?? false;
$accountId = (int) session()->get('user_id');
$accountUsername = (string) session()->get('username');
$accountFullName = trim((string) session()->get('full_name'));
$accountQuery = service('request')->getUri()->getQuery();
$accountHere = '/' . ltrim(uri_string(), '/') . ($accountQuery !== '' ? '?' . $accountQuery : '');

// Link toko atau Admin Panel: [alamat, teks, ikon]. Dibaca dari database, bukan sesi, supaya langsung berubah setelah keputusan admin.
$shopLink = null;
if ($accountId > 0 && ! $inSeller) {
    $shopAccount = db_connect()->table('users u')
        ->select('u.role, s.approval_status')
        ->join('stores s', 's.user_id = u.id', 'left')
        ->where('u.id', $accountId)
        ->get()->getRowArray();
    $shopStatus = strtolower((string) ($shopAccount['approval_status'] ?? ''));

    if ($shopAccount === null) {
        $shopLink = null; // akun sudah tidak ada
    } elseif ($shopAccount['role'] === 'admin') {
        $shopLink = ['admin', 'Admin Panel', 'shield-checkmark-outline'];
    } elseif ($shopStatus === 'approved') {
        $shopLink = $shopAccount['role'] === 'seller' ? ['seller/listings', 'Shop Manager', 'storefront-outline'] : null;
    } else {
        $shopLink = ['seller/apply', $shopStatus === '' ? 'Sell now' : 'My application', 'storefront-outline'];
    }
}
?>
<div class="mz-account-menu" data-account-menu>

    <button type="button"
        class="mz-icon-button <?= $accountId > 0 ? 'mz-account-pill' : '' ?>"
        aria-label="Account"
        aria-haspopup="true"
        aria-expanded="false"
        data-account-trigger>
        <?php if ($accountId > 0): ?>
            <span class="mz-account-avatar"><?= esc(strtoupper(mb_substr($accountUsername !== '' ? $accountUsername : 'U', 0, 1))) ?></span>
            <span class="mz-account-name"><?= esc($accountUsername) ?></span>
            <ion-icon name="chevron-down-outline" class="mz-account-caret"></ion-icon>
        <?php else: ?>
            <ion-icon name="person-outline"></ion-icon>
        <?php endif; ?>
    </button>

    <div class="mz-account-dropdown" data-account-dropdown hidden>

        <?php if ($accountId > 0): ?>

            <div class="mz-account-head">
                <strong><?= esc($accountFullName !== '' ? $accountFullName : ($accountUsername !== '' ? $accountUsername : 'My account')) ?></strong>
                <?php if ($accountUsername !== ''): ?><small>@<?= esc($accountUsername) ?></small><?php endif; ?>
            </div>

            <a href="<?= site_url('profile') ?>">
                <ion-icon name="person-outline"></ion-icon> My Profile
            </a>

<?php if (! $inSeller): ?>
<?php if ($showSoon): ?>
            <a href="#messages">
                <ion-icon name="chatbubble-outline"></ion-icon> Messages
            </a>
<?php endif; ?>

            <a href="<?= site_url('orders') ?>">
                <ion-icon name="bag-handle-outline"></ion-icon> My Orders
            </a>

<?php if ($shopLink !== null): ?>
            <a href="<?= site_url($shopLink[0]) ?>">
                <ion-icon name="<?= $shopLink[2] ?>"></ion-icon> <?= $shopLink[1] ?>
            </a>
<?php endif; ?>
<?php endif; ?>

            <div class="mz-account-divider"></div>

            <form method="post" action="<?= site_url('logout') ?>">
                <?= csrf_field() ?>
                <button type="submit">
                    <ion-icon name="log-out-outline"></ion-icon> Sign Out
                </button>
            </form>

        <?php else: ?>

            <div class="mz-account-head">
                <strong>Welcome to MuazaGo</strong>
                <small>Sign in to check out faster and save your favorites.</small>
            </div>

            <a href="<?= site_url('login') . '?redirect=' . rawurlencode($accountHere) ?>">
                <ion-icon name="log-in-outline"></ion-icon> Sign in / Register
            </a>

        <?php endif; ?>

    </div>
</div>
