<?php

$redirect = $redirect ?? '/';
$sentEmail = session('sent_email');
$devLink = session('dev_link');
$error = session('error');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sign in - MuazaGo') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>

<body class="mz-login-body">

<header class="mz-login-top">
    <a href="<?= base_url('/') ?>" class="mz-login-logo">MuazaGo</a>
</header>

<main class="mz-login-main">
    <section class="mz-login-card">

        <div class="mz-login-badge">
            <ion-icon name="shield-checkmark-outline"></ion-icon>
            <div>
                <strong>MuazaGo Protection</strong>
                <span>Guaranteed protection on authentic curated vintage &amp; apparel.</span>
            </div>
        </div>

        <?php if ($sentEmail): ?>

            <div class="mz-login-sent">
                <div class="mz-login-sent-icon"><ion-icon name="mail-open-outline"></ion-icon></div>
                <h1>Check your email</h1>
                <p>We sent a one-click sign-in link to <strong><?= esc($sentEmail) ?></strong>. It expires in 15 minutes and can be used once.</p>

                <?php if ($devLink): ?>
                    <div class="mz-login-dev">
                        <b>Development mode</b>
                        <p>Email is not sent while developing. Open the link below to sign in:</p>
                        <a href="<?= esc($devLink, 'attr') ?>">Open sign-in link</a>
                    </div>
                <?php endif; ?>

                <a class="mz-login-again" href="<?= site_url('login') . '?redirect=' . rawurlencode($redirect) ?>">Use a different email</a>
            </div>

        <?php else: ?>

            <h1>Sign in to MuazaGo</h1>
            <p class="mz-login-sub">Enter your email address to receive a one-click Magic Link to sign in or register instantly.</p>

            <?php if ($error): ?>
                <div class="mz-login-error" role="alert"><?= esc($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login') ?>" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="redirect" value="<?= esc($redirect, 'attr') ?>">

                <label for="email">Email Address <b>*</b></label>
                <div class="mz-login-input">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="email" id="email" name="email" value="<?= esc(old('email', null, false), 'attr') ?>" placeholder="name@email.com" autocomplete="email" required autofocus>
                </div>
                <small>A one-click sign-in &amp; registration link will be sent to this email.</small>

                <button type="submit" class="mz-login-btn">
                    <ion-icon name="paper-plane-outline"></ion-icon> Send Magic Link
                </button>
            </form>

            <ul class="mz-login-points">
                <li><strong>1 Unified Account:</strong> Same email works for both Buyer &amp; Seller.</li>
                <li><strong>Passwordless:</strong> Safer against phishing and password leaks.</li>
                <li><strong>Automatic Sign Up:</strong> New users are instantly registered via email link.</li>
            </ul>

        <?php endif; ?>

    </section>
</main>

<footer class="mz-login-foot">&copy; <?= date('Y') ?> MuazaGo. All rights reserved.</footer>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>