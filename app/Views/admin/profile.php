<?php
$errors = session('profile_errors') ?? [];
$err = static fn (string $f): string => isset($errors[$f])
    ? '<small class="mz-field-error" id="' . $f . 'Error">' . esc($errors[$f]) . '</small>' : '';
$bad = static fn (string $f): string => isset($errors[$f]) ? ' class="is-invalid" aria-invalid="true" aria-describedby="' . $f . 'Error"' : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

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

    <?= view('components/admin-sidebar', ['active' => 'profile']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <?php if (session('success')): ?>
                <div class="mz-flash" role="status"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mz-flash is-error" role="alert"><ion-icon name="alert-circle-outline"></ion-icon> <?= esc(session('error')) ?></div>
            <?php endif; ?>

            <section class="mz-profile-card mz-admin-profile">
                <div class="mz-section-head">
                    <span class="mz-section-icon"><ion-icon name="person-outline"></ion-icon></span>
                    <div>
                        <h3>Account information</h3>
                        <p>Account created on <?= empty($user['created_at']) ? '-' : date('j M Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>

                <form method="post" action="<?= site_url('admin/profile') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mz-field">
                        <label for="full_name">Full name <b>*</b></label>
                        <input type="text" id="full_name" name="full_name" maxlength="120" autocomplete="name" required<?= $bad('full_name') ?>
                               value="<?= esc(old('full_name', (string) $user['full_name'], false), 'attr') ?>">
                        <?= $err('full_name') ?>
                    </div>

                    <div class="mz-field">
                        <label for="username">Username <b>*</b></label>
                        <input type="text" id="username" name="username" maxlength="30" autocapitalize="none" spellcheck="false" required<?= $bad('username') ?>
                               value="<?= esc(old('username', $user['username'], false), 'attr') ?>">
                        <small>3 to 30 characters: lowercase letters, digits, and single hyphens.</small>
                        <?= $err('username') ?>
                    </div>

                    <div class="mz-field">
                        <label for="email">Email address</label>
                        <div class="mz-input-icon is-readonly">
                            <ion-icon name="mail-outline"></ion-icon>
                            <input type="email" id="email" value="<?= esc($user['email'], 'attr') ?>" readonly>
                        </div>
                        <small>Used to sign in to the Admin Panel. Email and password cannot be changed on this page.</small>
                    </div>

                    <div class="mz-form-actions">
                        <button type="submit" class="mz-btn">Save changes</button>
                    </div>
                </form>
            </section>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
