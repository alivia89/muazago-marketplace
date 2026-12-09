
<?php
$id = $id ?? '';
$isWishlisted = (bool) ($isWishlisted ?? false);
$name = $name ?? '';
$category = $category ?? '';
$image = $image ?? '';
$price = $price ?? '';
$oldPrice = $oldPrice ?? '';
$rating = max(0, min(5, (int) ($rating ?? 0)));
$badge = trim((string) ($badge ?? ''));

$storeName = trim((string) (
    $storeName ?? $store_name ?? $shopName ?? $shop_name ?? ''
));

if (strtolower($storeName) === 'nama toko produk ini') {
    $storeName = '';
}

$currentPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $price);
$oldPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $oldPrice);

$hasDiscount = $oldPriceValue > $currentPriceValue && $currentPriceValue > 0;

$discountPercent = $hasDiscount
    ? (int) round((($oldPriceValue - $currentPriceValue) / $oldPriceValue) * 100)
    : 0;

$categorySlug = strtolower(trim(
    (string) preg_replace('/[^a-z0-9]+/i', '-', $category),
    '-'
));

$productUrl = $id !== ''
    ? site_url('product/' . rawurlencode((string) $id))
    : site_url('catalog');
?>

<article
    class="mz-product-card mz-catalog-product-card"
    data-catalog-product
    data-product-id="<?= esc($id) ?>"
    data-product-name="<?= esc($name) ?>"
    data-product-category="<?= esc($categorySlug) ?>"
    data-product-price="<?= esc((string) $currentPriceValue) ?>"
    data-product-rating="<?= esc((string) $rating) ?>"
>
    <div class="mz-product-image-wrap">

        <a
            href="<?= esc($productUrl) ?>"
            class="mz-product-image-link"
            aria-label="View <?= esc($name) ?>"
        >
            <img
                src="<?= base_url($image) ?>"
                alt="<?= esc($name) ?>"
                loading="lazy"
            >
        </a>

        <?php if ($hasDiscount): ?>
            <span class="mz-product-badge">-<?= $discountPercent ?>%</span>
        <?php elseif ($badge !== ''): ?>
            <span class="mz-product-badge <?= strtolower($badge) === 'new' ? 'is-new' : '' ?>">
                <?= esc($badge) ?>
            </span>
        <?php endif; ?>

        <button
            class="mz-wishlist-button <?= $isWishlisted ? 'is-active' : '' ?>"
            type="button"
            data-wishlist-toggle
            data-product-id="<?= esc($id) ?>"
            data-wishlist-url="<?= site_url('wishlist/toggle') ?>"
            aria-label="Add <?= esc($name) ?> to wishlist"
            aria-pressed="<?= $isWishlisted ? 'true' : 'false' ?>"
        >
            <ion-icon name="<?= $isWishlisted ? 'heart' : 'heart-outline' ?>"></ion-icon>
        </button>

    </div>

    <div class="mz-product-content">

        <span class="mz-product-category">
            <?= esc($category) ?>
        </span>

        <h3>
            <a href="<?= esc($productUrl) ?>">
                <?= esc($name) ?>
            </a>
        </h3>

        <div class="mz-product-price-row">
            <span class="mz-product-price">
                <?= esc($price) ?>
            </span>

            <?php if ($hasDiscount): ?>
                <del><?= esc($oldPrice) ?></del>
            <?php endif; ?>
        </div>

        <div class="mz-catalog-card-bottom">

            <span class="mz-product-rating">
                <ion-icon name="star"></ion-icon>
                <?= number_format((float) $rating, 1) ?>
            </span>

            <div class="mz-product-actions" aria-label="Product actions">

                <button
                    type="button"
                    aria-label="Add <?= esc($name) ?> to cart"
                    title="Add to cart"
                    data-cart-action="add"
                    data-product-id="<?= esc($id) ?>"
                    data-product-name="<?= esc($name, 'attr') ?>"
                >
                    <ion-icon name="cart-outline"></ion-icon>
                </button>

                <button
                    type="button"
                    aria-label="Buy <?= esc($name) ?> now"
                    title="Buy now"
                    data-cart-action="buy"
                    data-product-id="<?= esc($id) ?>"
                    data-product-name="<?= esc($name, 'attr') ?>"
                >
                    <ion-icon name="flash-outline"></ion-icon>
                </button>

            </div>

        </div>

        <?php if ($storeName !== ''): ?>
            <div class="mz-catalog-store-name">
                <ion-icon name="checkmark-circle"></ion-icon>
                <span><?= esc($storeName) ?></span>
            </div>
        <?php endif; ?>

    </div>
</article>
