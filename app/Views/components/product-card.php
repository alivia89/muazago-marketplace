<?php
$id = $id ?? '';
$isWishlisted = (bool) ($isWishlisted ?? false);
$name = $name ?? '';
$category = $category ?? '';
$image = $image ?? '';
$hoverImage = $hoverImage ?? '';
$price = $price ?? '';
$oldPrice = $oldPrice ?? '';
$rating = max(0, min(5, (int) ($rating ?? 0)));
$badge = trim((string) ($badge ?? ''));

$storeName = trim((string) (
    $storeName
    ?? $store_name
    ?? $shopName
    ?? $shop_name
    ?? ''
));

$currentPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $price);
$oldPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $oldPrice);
$hasDiscount = $oldPriceValue > $currentPriceValue && $currentPriceValue > 0;
$discountPercent = $hasDiscount ? (int) round((($oldPriceValue - $currentPriceValue) / $oldPriceValue) * 100) : 0;
$categoryKey = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $category), '-'));
?>

<article class="mz-product-card" data-product-id="<?= esc($id) ?>" data-product-category="<?= esc($categoryKey) ?>">
    <div class="mz-product-image-wrap">
        <a href="<?= site_url('product/' . (int) $id) ?>" class="mz-product-image-link">
            <img src="<?= base_url($image) ?>" alt="<?= esc($name) ?>" class="mz-product-image-main" loading="lazy">
            <?php if (!empty($hoverImage) && $hoverImage !== $image): ?>
                <img src="<?= base_url($hoverImage) ?>" alt="<?= esc($name) ?>" class="mz-product-image-hover" loading="lazy">
            <?php endif; ?>
        </a>

        <?php if ($hasDiscount): ?>
            <span class="mz-product-badge">-<?= $discountPercent ?>%</span>
        <?php elseif ($badge !== ''): ?>
            <span class="mz-product-badge <?= strtolower($badge) === 'new' ? 'is-new' : '' ?>"><?= esc($badge) ?></span>
        <?php endif; ?>

        <button
            class="mz-wishlist-button <?= $isWishlisted ? 'is-active' : '' ?>"
            type="button"
            aria-label="Add <?= esc($name) ?> to wishlist"
            data-wishlist-toggle
            data-product-id="<?= esc($id) ?>"
            data-wishlist-url="<?= site_url('wishlist/toggle') ?>"
            aria-pressed="<?= $isWishlisted ? 'true' : 'false' ?>"
        >
            <ion-icon name="<?= $isWishlisted ? 'heart' : 'heart-outline' ?>"></ion-icon>
        </button>

        <div class="mz-product-actions" aria-label="Product actions">
            <button type="button" aria-label="Add <?= esc($name) ?> to cart" title="Add to cart"
                data-cart-action="add" data-product-id="<?= esc($id) ?>" data-product-name="<?= esc($name, 'attr') ?>">
                <ion-icon name="cart-outline"></ion-icon>
            </button>
            <button type="button" aria-label="Buy <?= esc($name) ?> now" title="Buy now"
                data-cart-action="buy" data-product-id="<?= esc($id) ?>" data-product-name="<?= esc($name, 'attr') ?>">
                <ion-icon name="flash-outline"></ion-icon>
            </button>
        </div>
    </div>

    <div class="mz-product-content">
        <span class="mz-product-category"><?= esc($category) ?></span>
        <h3><a href="<?= site_url('product/' . (int) $id) ?>"><?= esc($name) ?></a></h3>

        <div class="mz-product-price-row">
            <span class="mz-product-price"><?= esc($price) ?></span>
            <?php if ($hasDiscount): ?><del><?= esc($oldPrice) ?></del><?php endif; ?>
        </div>

        <div class="mz-product-bottom-row">
            <span class="mz-product-rating"><ion-icon name="star"></ion-icon> <?= number_format((float) $rating, 1) ?></span>
            <span class="mz-seller-check">
                <ion-icon name="checkmark-circle"></ion-icon>
                <span><?= esc($storeName) ?></span>
            </span>
        </div>
    </div>

    <button
        class="mz-more-like-button"
        type="button"
        data-more-like-this="<?= esc($categoryKey) ?>"
        aria-label="Show more products like <?= esc($name) ?>"
    >
        <ion-icon name="search-outline" aria-hidden="true"></ion-icon>
        <span>More like this</span>
    </button>
</article>
