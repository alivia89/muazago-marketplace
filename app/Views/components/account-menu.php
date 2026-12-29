<?php
/**
 * Menu akun, dipakai header marketplace dan bar atas halaman seller.
 * $inSeller = true menyembunyikan link belanja dan Shop Manager.
 */
$inSeller = $inSeller ?? false;
$showSoon = $showSoon ?? false;
$accountId = (int) session()->get('user_id');
$accountUsername = (string) session()->get('username');
$accountFullName = trim((string) session()->get('full_name'));
$accountQuery = service('request')->getUri()->getQuery();
$accountHere = '/' . ltrim(uri_string(), '/') . ($accountQuery !== '' ? '?' . $accountQuery : '');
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

<?php if (session()->get('role') === 'seller'): ?>
            <a href="<?= site_url('seller/listings') ?>">
                <ion-icon name="storefront-outline"></ion-icon> Shop Manager
            </a>
<?php endif; ?>

<?php if ($showSoon): ?>
            <a href="#sell-now">
                <ion-icon name="storefront-outline"></ion-icon> Sell now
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
