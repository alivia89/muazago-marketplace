<?php
/**
 * Sidebar halaman seller. Kirim: $store (store_name, store_username) dan $active.
 * Tambahkan menu di sini hanya kalau halamannya sudah ada (Orders 7A, Dashboard dan Shop Profile 7D).
 */
$sellerMenu = [
    'listings' => ['label' => 'Listings', 'icon' => 'pricetags-outline', 'url' => site_url('seller/listings')],
];
$storeName = (string) ($store['store_name'] ?? '');
?>
<aside class="mz-seller-side">
    <div class="mz-seller-shop">
        <span class="mz-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($storeName, 0, 1))) ?></span>
        <div>
            <strong><?= esc($storeName) ?></strong>
            <a href="<?= site_url('store/' . rawurlencode((string) ($store['store_username'] ?? ''))) ?>">View my shop</a>
        </div>
        <button type="button" class="mz-seller-toggle" aria-expanded="false" aria-controls="mzSellerMenu">
            <ion-icon name="menu-outline"></ion-icon> Menu
        </button>
    </div>

    <div class="mz-seller-menu" id="mzSellerMenu">
        <nav class="mz-hub" aria-label="Shop Manager">
            <?php foreach ($sellerMenu as $key => $item): ?>
                <?php $isActive = ($active ?? '') === $key; ?>
                <a href="<?= $item['url'] ?>"<?= $isActive ? ' class="is-active" aria-current="page"' : '' ?>>
                    <span class="mz-hub-icon"><ion-icon name="<?= $item['icon'] ?>"></ion-icon></span>
                    <span><strong><?= $item['label'] ?></strong></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php /* Hanya pindah halaman, akun tetap login. Sign Out ada di menu akun */ ?>
        <a href="<?= site_url('/') ?>" class="mz-seller-back">
            <ion-icon name="arrow-back-outline"></ion-icon> Back to MuazaGo
        </a>
    </div>
</aside>

<script>
// Di layar kecil menu dibuka-tutup lewat tombol, di layar lebar selalu tampil (seller.css)
document.querySelector('.mz-seller-toggle').addEventListener('click', function () {
    var open = document.getElementById('mzSellerMenu').classList.toggle('is-open');
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
});
</script>
