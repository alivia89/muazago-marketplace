<?php
$id = $id ?? '';
$name = $name ?? '';
$category = $category ?? '';
$image = $image ?? '';
$price = $price ?? '';
$oldPrice = $oldPrice ?? '';
$rating = max(0, min(5, (int) ($rating ?? 0)));
$currentPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $price);
$oldPriceValue = (float) preg_replace('/[^0-9.]/', '', (string) $oldPrice);
$hasDiscount = $oldPriceValue > $currentPriceValue && $currentPriceValue > 0;
?>

<article class="mz-mini-product" data-product-id="<?= esc($id) ?>">
    <a href="<?= site_url('product/' . (int) $id) ?>" class="mz-mini-product-image">
        <img src="<?= base_url($image) ?>" alt="<?= esc($name) ?>" loading="lazy">
    </a>
    <div class="mz-mini-product-content">
        <span class="mz-mini-category"><?= esc($category) ?></span>
        <h3><a href="<?= site_url('product/' . (int) $id) ?>"><?= esc($name) ?></a></h3>
        <div class="mz-mini-rating">
            <?php for ($star = 0; $star < $rating; $star++): ?><ion-icon name="star"></ion-icon><?php endfor; ?>
            <span><?= number_format((float) $rating, 1) ?></span>
        </div>
        <div class="mz-mini-price"><strong><?= esc($price) ?></strong><?php if ($hasDiscount): ?><del><?= esc($oldPrice) ?></del><?php endif; ?></div>

        <button type="button" class="mz-mini-cart" title="Add to cart"
            aria-label="Add <?= esc($name) ?> to cart"
            data-cart-action="add" data-product-id="<?= esc($id) ?>" data-product-name="<?= esc($name, 'attr') ?>">
            <ion-icon name="cart-outline"></ion-icon>
        </button>
    </div>
</article>