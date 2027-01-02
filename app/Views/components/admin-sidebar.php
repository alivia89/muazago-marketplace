<?php
/**
 * Sidebar halaman admin, gayanya memakai seller.css. Kirim: $active.
 * Tambahkan menu di sini hanya kalau halamannya sudah ada (komisi di 7C).
 */
$adminMenu = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'grid-outline', 'url' => site_url('admin')],
    'applications' => ['label' => 'Seller Applications', 'icon' => 'document-text-outline', 'url' => site_url('admin/applications')],
    'shops' => ['label' => 'Seller Management', 'icon' => 'storefront-outline', 'url' => site_url('admin/shops')],
    'categories' => ['label' => 'Categories', 'icon' => 'albums-outline', 'url' => site_url('admin/categories')],
    'profile' => ['label' => 'My Profile', 'icon' => 'person-outline', 'url' => site_url('admin/profile')],
];
$adminName = trim((string) session('full_name')) ?: (string) session('username');
?>
<aside class="mz-seller-side">
    <div class="mz-seller-shop">
        <span class="mz-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($adminName, 0, 1))) ?></span>
        <div>
            <strong><?= esc($adminName) ?></strong>
            <small>Administrator</small>
        </div>
        <button type="button" class="mz-seller-toggle" aria-expanded="false" aria-controls="mzSellerMenu">
            <ion-icon name="menu-outline"></ion-icon> Menu
        </button>
    </div>

    <div class="mz-seller-menu" id="mzSellerMenu">
        <nav class="mz-hub" aria-label="Admin Panel">
            <?php foreach ($adminMenu as $key => $item): ?>
                <?php $isActive = ($active ?? '') === $key; ?>
                <a href="<?= $item['url'] ?>"<?= $isActive ? ' class="is-active" aria-current="page"' : '' ?>>
                    <span class="mz-hub-icon"><ion-icon name="<?= $item['icon'] ?>"></ion-icon></span>
                    <span><strong><?= $item['label'] ?></strong></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="<?= site_url('/') ?>" class="mz-seller-back">
            <ion-icon name="arrow-back-outline"></ion-icon> Back to MuazaGo
        </a>
    </div>
</aside>

<script>
// Sama dengan seller-sidebar: di layar kecil menu dibuka-tutup lewat tombol
document.querySelector('.mz-seller-toggle').addEventListener('click', function () {
    var open = document.getElementById('mzSellerMenu').classList.toggle('is-open');
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
});
</script>
