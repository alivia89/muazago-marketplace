<?php /* Bar atas halaman seller dan admin. Kirim: $title */ ?>
<header class="mz-seller-top">
    <h1><?= esc($title) ?></h1>
    <div class="mz-header-actions">
        <?= view('components/account-menu', ['inSeller' => true]) ?>
    </div>
</header>
