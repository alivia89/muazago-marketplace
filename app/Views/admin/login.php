<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>

<body class="mz-login-body">

<header class="mz-login-top">
    <a href="<?= base_url('/') ?>" class="mz-login-logo">MuazaGo</a>
</header>

<main class="mz-login-main">
    <section class="mz-login-card">

        <h1>Admin sign in</h1>
        <p class="mz-login-sub">For MuazaGo administrators only.</p>

        <?php if (session('error')): ?>
            <div class="mz-login-error" role="alert"><?= esc(session('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('admin/login') ?>" novalidate>
            <?= csrf_field() ?>

            <label for="email">Email Address <b>*</b></label>
            <div class="mz-login-input">
                <ion-icon name="mail-outline"></ion-icon>
                <input type="email" id="email" name="email" value="<?= esc(session('admin_email') ?? '', 'attr') ?>" autocomplete="username" required autofocus>
            </div>

            <label for="password">Password <b>*</b></label>
            <div class="mz-login-input">
                <ion-icon name="lock-closed-outline"></ion-icon>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="mz-login-btn">
                <ion-icon name="log-in-outline"></ion-icon> Sign in
            </button>
        </form>

    </section>
</main>

<footer class="mz-login-foot">&copy; <?= date('Y') ?> MuazaGo. All rights reserved.</footer>

<?= view('components/page-scripts') ?>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
