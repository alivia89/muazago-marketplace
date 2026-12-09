<?php
$product = $product ?? [];
$productImages = $productImages ?? [];
$productVariants = $productVariants ?? [];
$isWishlisted = (bool) ($isWishlisted ?? false);

$productId = (int) ($product['id'] ?? 0);
$productName = $product['name'] ?? 'Untitled Product';
$productPrice = (float) ($product['price'] ?? 0);
$productDescription = trim((string) ($product['description'] ?? ''));
$categoryName = $product['category_name'] ?? 'Apparel';
$storeName = $product['store_name'] ?? 'Independent Seller';
$storeUsername = $product['store_username'] ?? '';

$isVintage = (int) ($product['is_vintage'] ?? 0) === 1;
$isLoggedIn = (int) session()->get('user_id') > 0;

$formatPrice = static function ($price): string {
    return '$' . number_format((float) $price, 2);
};

$imageUrl = static function ($path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    return base_url(ltrim($path, '/'));
};

$productImages = array_values(array_filter(
    $productImages,
    static fn($image) => !empty($image['image_url'])
));

$firstImage = $productImages[0]['image_url'] ?? '';

$totalStock = array_sum(array_map(
    static fn($variant) => (int) ($variant['quantity'] ?? 0),
    $productVariants
));

$availableSizes = array_values(array_filter(
    $productVariants,
    static fn($variant) => (int) ($variant['quantity'] ?? 0) > 0
));

$sizeNames = array_unique(array_column($availableSizes, 'size'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title ?? ($productName . ' - MuazaGo')) ?></title>

    <meta name="description"
          content="<?= esc(substr($productDescription, 0, 155)) ?>">

    <link rel="shortcut icon"
          href="<?= base_url('assets/images/logo/favicon.ico') ?>"
          type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/product-detail.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart-modals.css') ?>">
</head>

<body class="muazago-home mz-product-detail-body">

<?= $this->include('components/header') ?>

<main class="mz-product-detail-page"
      data-product-detail
      data-product-id="<?= $productId ?>"
      data-no-variants="<?= empty($productVariants) ? '1' : '0' ?>">

    <div class="mz-container mz-product-detail-container">

        <!-- BREADCRUMB -->
        <nav class="mz-product-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_url('/') ?>">Home</a>
            <ion-icon name="chevron-forward-outline"></ion-icon>

            <a href="<?= site_url('catalog') ?>">Catalog</a>
            <ion-icon name="chevron-forward-outline"></ion-icon>

            <a href="<?= site_url('catalog?category=' . rawurlencode(strtolower($categoryName))) ?>">
                <?= esc($categoryName) ?>
            </a>

            <ion-icon name="chevron-forward-outline"></ion-icon>

            <span><?= esc($productName) ?></span>
        </nav>


        <!-- =================================
             PRODUCT IMAGE GALLERY
        ================================== -->

        <section class="mz-product-gallery">

            <div class="mz-product-main-image" data-gallery-main>

                <?php if ($firstImage !== ''): ?>

                    <img
                        src="<?= esc($imageUrl($firstImage)) ?>"
                        alt="<?= esc($productName) ?>"
                        data-main-product-image
                    >

                    <button
                        type="button"
                        class="mz-gallery-fullscreen"
                        data-fullscreen-open
                        aria-label="View fullscreen"
                    >
                        <ion-icon name="expand-outline"></ion-icon>
                    </button>

                    <button
                        type="button"
                        class="mz-gallery-wishlist mz-wishlist-button <?= $isWishlisted ? 'is-active' : '' ?>"
                        data-wishlist-toggle
                        data-product-id="<?= $productId ?>"
                        data-wishlist-url="<?= site_url('wishlist/toggle') ?>"
                        aria-label="Add to wishlist"
                        aria-pressed="<?= $isWishlisted ? 'true' : 'false' ?>"
                    >
                        <ion-icon name="<?= $isWishlisted ? 'heart' : 'heart-outline' ?>"></ion-icon>
                    </button>

                    <?php if (count($productImages) > 1): ?>
                        <button
                            type="button"
                            class="mz-gallery-arrow mz-gallery-prev"
                            data-gallery-prev
                            aria-label="Previous image"
                        >
                            <ion-icon name="chevron-back-outline"></ion-icon>
                        </button>

                        <button
                            type="button"
                            class="mz-gallery-arrow mz-gallery-next"
                            data-gallery-next
                            aria-label="Next image"
                        >
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </button>
                    <?php endif; ?>

                <?php else: ?>

                    <div class="mz-product-no-image">
                        <ion-icon name="image-outline"></ion-icon>
                        <span>Product image not available</span>
                    </div>

                <?php endif; ?>

            </div>


            <!-- THUMBNAILS -->
            <?php if (count($productImages) > 1): ?>

                <div class="mz-product-thumbnails">

                    <?php foreach ($productImages as $index => $image): ?>

                        <button
                            type="button"
                            class="mz-product-thumbnail <?= $index === 0 ? 'is-active' : '' ?>"
                            data-gallery-thumbnail
                            data-image-src="<?= esc($imageUrl($image['image_url'])) ?>"
                            aria-label="View product image <?= $index + 1 ?>"
                            aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                        >
                            <img
                                src="<?= esc($imageUrl($image['image_url'])) ?>"
                                alt="<?= esc($productName) ?> image <?= $index + 1 ?>"
                                loading="lazy"
                            >
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>


        <!-- =================================
             PRODUCT INFORMATION
        ================================== -->

        <section class="mz-product-information">

            <div class="mz-product-category-label">
                <?= esc($categoryName) ?>
                <?php if ($isVintage): ?>
                    <span>VINTAGE ARCHIVE</span>
                <?php endif; ?>
            </div>


            <div class="mz-product-title-row">

                <div>
                    <h1><?= esc($productName) ?></h1>

                    <a href="#seller-information" class="mz-product-seller-link">
                        <ion-icon name="storefront-outline"></ion-icon>
                        <?= esc($storeName) ?>

                        <ion-icon
                            name="checkmark-circle"
                            class="mz-verified-icon"
                        ></ion-icon>
                    </a>
                </div>

                <div class="mz-product-rating">
                    <ion-icon name="star-outline"></ion-icon>
                    <span>New listing</span>
                    <span class="mz-rating-divider">·</span>
                    <span>No reviews yet</span>
                </div>

            </div>


            <!-- PRICE -->
            <div class="mz-product-price-block">

                <span class="mz-product-current-price">
                    <?= esc($formatPrice($productPrice)) ?>
                </span>

                <span class="mz-product-price-note">
                    Listed by independent seller
                </span>

            </div>


            <!-- CONDITION -->
            <div class="mz-product-condition">

                <div class="mz-product-condition-icon">
                    <ion-icon name="shield-checkmark-outline"></ion-icon>
                </div>

                <div>
                    <strong>Condition Notes</strong>
                    <p>
                        <?= $isVintage
                            ? 'Vintage collection. Please review the product details before purchasing.'
                            : 'Please review the product description and specifications before purchasing.' ?>
                    </p>
                </div>

            </div>


            <!-- SIZE SELECTION -->
            <div class="mz-product-option-section">

                <div class="mz-product-option-heading">
                    <label>Size</label>

                    <span data-selected-size-label>
                        No size selected
                    </span>
                </div>

                <button
                    type="button"
                    class="mz-size-select-button"
                    data-size-modal-open
                    <?= empty($productVariants) ? 'disabled' : '' ?>
                >
                    <span data-size-button-label>
                        <?= empty($productVariants)
                            ? 'One size (no selection needed)'
                            : 'Select your size' ?>
                    </span>

                    <ion-icon name="chevron-down-outline"></ion-icon>
                </button>

                <?php if (!empty($productVariants)): ?>
                    <small class="mz-product-option-hint">
                        Select a size to check availability.
                    </small>
                <?php endif; ?>

            </div>


            <!-- QUANTITY -->
            <div class="mz-product-quantity-section">

                <label>Quantity</label>

                <div class="mz-quantity-control">

                    <button
                        type="button"
                        data-quantity-decrease
                        aria-label="Decrease quantity"
                        disabled
                    >
                        <ion-icon name="remove-outline"></ion-icon>
                    </button>

                    <span data-quantity-value>1</span>

                    <button
                        type="button"
                        data-quantity-increase
                        aria-label="Increase quantity"
                        disabled
                    >
                        <ion-icon name="add-outline"></ion-icon>
                    </button>

                </div>

                <span class="mz-product-stock" data-product-stock>
                    Select size to check stock
                </span>

            </div>


            <!-- SHIPPING -->
            <div class="mz-product-shipping-section">

                <div class="mz-shipping-heading">
                    <ion-icon name="airplane-outline"></ion-icon>
                    <strong>Shipping Information</strong>
                </div>

                <label for="mz-shipping-type">Shipping destination</label>

                <select id="mz-shipping-type" data-shipping-destination>
                    <option value="">Select shipping destination</option>
                    <option value="domestic">Domestic</option>
                    <option value="international">International</option>
                </select>

                <p>
                    Shipping options and costs will be calculated at checkout.
                </p>

            </div>


            <!-- =================================
                 PURCHASE ACTIONS
            ================================== -->

            <?php if ($isLoggedIn): ?>

                <div class="mz-product-purchase-actions">

                    <button
                        type="button"
                        class="mz-product-add-cart"
                        data-pending-action="cart"
                    >
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>

                    <button
                        type="button"
                        class="mz-product-buy-now"
                        data-pending-action="buy"
                    >
                        Buy Now
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </button>

                    <button
                        type="button"
                        class="mz-product-chat-seller"
                        data-pending-action="chat"
                    >
                        <ion-icon name="chatbubble-outline"></ion-icon>
                        Chat Seller
                    </button>

                </div>

            <?php else: ?>

                <div class="mz-sign-in-to-buy">

                    <div class="mz-sign-in-icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </div>

                    <div class="mz-sign-in-content">
                        <strong>Sign in to buy</strong>

                        <p>
                            Please sign in to your MuazaGo account
                            to add products to your shopping bag
                            and complete your purchase.
                        </p>
                    </div>

                    <button
                        type="button"
                        data-pending-action="login"
                    >
                        Sign In
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </button>

                </div>

            <?php endif; ?>


            <!-- BENEFITS -->
            <div class="mz-product-benefits">

                <div>
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                    <span>Curated Apparel</span>
                </div>

                <div>
                    <ion-icon name="shield-checkmark-outline"></ion-icon>
                    <span>Buyer Protection</span>
                </div>

                <div>
                    <ion-icon name="storefront-outline"></ion-icon>
                    <span>Independent Sellers</span>
                </div>

            </div>

        </section>


        <!-- =================================
             PRODUCT DETAIL TABS
        ================================== -->

        <section class="mz-product-tabs-section">

            <div class="mz-product-tabs" role="tablist">

                <button
                    type="button"
                    class="is-active"
                    data-tab-button="description"
                    aria-selected="true"
                >
                    Description
                </button>

                <button
                    type="button"
                    data-tab-button="specifications"
                    aria-selected="false"
                >
                    Specifications
                </button>

                <button
                    type="button"
                    data-tab-button="shipping"
                    aria-selected="false"
                >
                    Shipping
                </button>

                <button
                    type="button"
                    data-tab-button="reviews"
                    aria-selected="false"
                >
                    Reviews (0)
                </button>

            </div>


            <!-- DESCRIPTION -->
            <div class="mz-product-tab-panel is-active"
                 data-tab-panel="description">

                <h3>Product Description</h3>

                <?php if ($productDescription !== ''): ?>

                    <div class="mz-product-description">
                        <?= nl2br(esc($productDescription)) ?>
                    </div>

                <?php else: ?>

                    <p class="mz-product-empty-text">
                        No product description has been provided by the seller.
                    </p>

                <?php endif; ?>

            </div>


            <!-- SPECIFICATIONS -->
            <div class="mz-product-tab-panel"
                 data-tab-panel="specifications"
                 hidden>

                <h3>Product Specifications</h3>

                <div class="mz-specification-list">

                    <div>
                        <span>Category</span>
                        <strong><?= esc($categoryName) ?></strong>
                    </div>

                    <div>
                        <span>Collection</span>
                        <strong><?= $isVintage ? 'Vintage' : 'Regular Collection' ?></strong>
                    </div>

                    <div>
                        <span>Seller</span>
                        <strong><?= esc($storeName) ?></strong>
                    </div>

                    <div>
                        <span>Available Sizes</span>
                        <strong>
                            <?= !empty($sizeNames)
                                ? esc(implode(', ', $sizeNames))
                                : 'Not specified' ?>
                        </strong>
                    </div>

                    <div>
                        <span>Total Available Stock</span>
                        <strong><?= number_format($totalStock) ?> units</strong>
                    </div>

                </div>

            </div>


            <!-- SHIPPING -->
            <div class="mz-product-tab-panel"
                 data-tab-panel="shipping"
                 hidden>

                <h3>Shipping Information</h3>

                <div class="mz-shipping-detail">

                    <ion-icon name="airplane-outline"></ion-icon>

                    <div>
                        <strong>Shipping options</strong>

                        <p>
                            Shipping availability, delivery estimates,
                            and shipping fees will be confirmed
                            during checkout.
                        </p>
                    </div>

                </div>

            </div>


            <!-- REVIEWS -->
            <div class="mz-product-tab-panel"
                 data-tab-panel="reviews"
                 hidden>

                <h3>Customer Reviews</h3>

                <div class="mz-review-empty">

                    <ion-icon name="chatbox-ellipses-outline"></ion-icon>

                    <strong>No reviews yet</strong>

                    <p>
                        Be the first to share your experience
                        with this product.
                    </p>

                </div>

            </div>

        </section>


        <!-- =================================
             SELLER INFORMATION
        ================================== -->

        <section class="mz-product-seller-card"
                 id="seller-information">

            <div class="mz-seller-card-icon">
                <ion-icon name="storefront-outline"></ion-icon>
            </div>

            <div class="mz-seller-card-information">

                <span>PRODUCT SOLD BY</span>

                <h3>
                    <?= esc($storeName) ?>

                    <ion-icon name="checkmark-circle"></ion-icon>
                </h3>

                <?php if ($storeUsername !== ''): ?>
                    <p>@<?= esc($storeUsername) ?></p>
                <?php endif; ?>

            </div>

            <div class="mz-seller-card-action">
                <span>Independent Seller</span>
            </div>

        </section>


        <!-- TOAST -->
        <div class="mz-product-toast"
             data-product-toast
             role="status"
             aria-live="polite"
             hidden>
        </div>

    </div>


    <!-- =================================
         SIZE SELECTION MODAL
    ================================== -->

    <div class="mz-size-modal"
         data-size-modal
         hidden>

        <div class="mz-size-modal-backdrop"
             data-size-modal-close></div>

        <div class="mz-size-modal-content"
             role="dialog"
             aria-modal="true"
             aria-labelledby="mz-size-modal-title">

            <div class="mz-size-modal-heading">

                <div>
                    <span>PRODUCT VARIANTS</span>
                    <h2 id="mz-size-modal-title">Select Your Size</h2>
                    <p>Choose the size that fits you best.</p>
                </div>

                <button type="button"
                        data-size-modal-close
                        aria-label="Close modal">
                    <ion-icon name="close-outline"></ion-icon>
                </button>

            </div>


            <div class="mz-size-option-list">

                <?php foreach ($productVariants as $variant): ?>

                    <?php $stock = (int) ($variant['quantity'] ?? 0); ?>

                    <button
                        type="button"
                        class="mz-size-option"
                        data-variant-option
                        data-variant-id="<?= (int) $variant['id'] ?>"
                        data-size="<?= esc($variant['size']) ?>"
                        data-stock="<?= $stock ?>"
                        <?= $stock <= 0 ? 'disabled' : '' ?>
                    >

                        <span class="mz-size-option-radio"></span>

                        <span class="mz-size-option-name">
                            <strong><?= esc($variant['size']) ?></strong>

                            <small>
                                <?= $stock > 0
                                    ? $stock . ' available'
                                    : 'Out of stock' ?>
                            </small>
                        </span>

                        <span class="mz-size-option-price">
                            <?= esc($formatPrice($productPrice)) ?>
                        </span>

                    </button>

                <?php endforeach; ?>

                <?php if (empty($productVariants)): ?>

                    <p class="mz-product-empty-text">
                        No size variants have been added yet.
                    </p>

                <?php endif; ?>

            </div>


            <div class="mz-size-modal-footer">

                <button type="button"
                        class="mz-size-cancel"
                        data-size-modal-close>
                    Cancel
                </button>

                <button type="button"
                        class="mz-size-confirm"
                        data-size-confirm
                        disabled>
                    Confirm Selection
                    <ion-icon name="arrow-forward-outline"></ion-icon>
                </button>

            </div>

        </div>

    </div>


    <!-- =================================
         FULLSCREEN IMAGE
    ================================== -->

    <div class="mz-image-lightbox"
         data-image-lightbox
         hidden>

        <button type="button"
                data-lightbox-close
                aria-label="Close fullscreen">
            <ion-icon name="close-outline"></ion-icon>
        </button>

        <img src="" alt="<?= esc($productName) ?>" data-lightbox-image>

    </div>

</main>

<?= $this->include('components/footer') ?>


<script type="module"
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js">
</script>

<script nomodule
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js">
</script>

<script src="<?= base_url('assets/js/homepage.js') ?>" defer></script>
<script src="<?= base_url('assets/js/wishlist.js') ?>" defer></script>
<script src="<?= base_url('assets/js/cart-actions.js') ?>" defer></script>
<script src="<?= base_url('assets/js/product-detail.js') ?>" defer></script>

</body>
</html>
