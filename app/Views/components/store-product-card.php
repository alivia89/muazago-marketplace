<?php
$id = (int) ($id ?? 0);
$name = (string) ($name ?? '');
$category = (string) ($category ?? 'Apparel');
$image = trim((string) ($image ?? ''));
$price = (string) ($price ?? '$0.00');
$rating = max(0, min(5, (float) ($rating ?? 0)));
$badge = trim((string) ($badge ?? ''));
$storeName = trim((string) ($storeName ?? ''));
$storeVerified = (bool) ($storeVerified ?? false);
$isWishlisted = (bool) ($isWishlisted ?? false);

if ($image === '') {
    $image = 'assets/images/products/clothes-1.jpg';
}

$imageSrc = preg_match('#^https?://#i', $image)
    ? $image
    : base_url(ltrim($image, '/'));

$productUrl = site_url('product/' . $id);
?>
<article
    class="mz-product-card mz-store-product-card"
    data-catalog-product
    data-product-id="<?= $id ?>"
    data-product-name="<?= esc($name, 'attr') ?>"
    data-product-price="<?= esc((string) preg_replace('/[^0-9.]/', '', $price), 'attr') ?>"
    data-product-rating="<?= esc((string) $rating, 'attr') ?>">

    <div class="mz-product-image-wrap">
        <a href="<?= esc($productUrl, 'attr') ?>" class="mz-product-image-link" aria-label="View <?= esc($name, 'attr') ?>">
            <img src="<?= esc($imageSrc, 'attr') ?>" alt="<?= esc($name) ?>" loading="lazy">
        </a>

        <?php if ($badge !== ''): ?>
            <span class="mz-product-badge <?= strtolower($badge) === 'new' ? 'is-new' : '' ?>"><?= esc($badge) ?></span>
        <?php endif; ?>

        <button
            class="mz-wishlist-button <?= $isWishlisted ? 'is-active' : '' ?>"
            type="button"
            data-wishlist-toggle
            data-product-id="<?= $id ?>"
            data-wishlist-url="<?= site_url('wishlist/toggle') ?>"
            aria-label="Add <?= esc($name, 'attr') ?> to wishlist"
            aria-pressed="<?= $isWishlisted ? 'true' : 'false' ?>">
            <ion-icon name="<?= $isWishlisted ? 'heart' : 'heart-outline' ?>"></ion-icon>
        </button>

        <button
            class="mz-product-share-button"
            type="button"
            data-product-share
            data-share-url="<?= esc($productUrl, 'attr') ?>"
            data-share-title="<?= esc($name, 'attr') ?>"
            aria-label="Share <?= esc($name, 'attr') ?>"
            title="Share product">
            <ion-icon name="share-social-outline"></ion-icon>
        </button>
    </div>

    <div class="mz-product-content">
        <span class="mz-product-category"><?= esc($category) ?></span>
        <h3><a href="<?= esc($productUrl, 'attr') ?>"><?= esc($name) ?></a></h3>

        <div class="mz-product-price-row">
            <span class="mz-product-price"><?= esc($price) ?></span>
        </div>

        <div class="mz-product-bottom-row">
            <span class="mz-product-rating">
                <ion-icon name="star"></ion-icon>
                <?= number_format($rating, 1) ?>
            </span>

            <div class="mz-product-actions" aria-label="Product actions">
                <button
                    type="button"
                    title="Add to cart"
                    aria-label="Add <?= esc($name, 'attr') ?> to cart"
                    data-cart-action="add"
                    data-product-id="<?= $id ?>"
                    data-product-name="<?= esc($name, 'attr') ?>">
                    <ion-icon name="cart-outline"></ion-icon>
                </button>
                <button
                    type="button"
                    title="Buy now"
                    aria-label="Buy <?= esc($name, 'attr') ?> now"
                    data-cart-action="buy"
                    data-product-id="<?= $id ?>"
                    data-product-name="<?= esc($name, 'attr') ?>">
                    <ion-icon name="flash-outline"></ion-icon>
                </button>
            </div>
        </div>

        <?php if ($storeName !== ''): ?>
            <div class="mz-catalog-store-name">
                <span><?= esc($storeName) ?></span>
                <?php if ($storeVerified): ?>
                    <ion-icon name="checkmark-circle" aria-label="Verified store"></ion-icon>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</article>