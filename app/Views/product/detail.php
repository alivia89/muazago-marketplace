<?php
$isWishlisted = (bool) ($isWishlisted ?? false);
$product = $product ?? [];
$productImages = $productImages ?? [];
$productVariants = $productVariants ?? [];
$relatedProducts = $relatedProducts ?? [];
$otherStoreProducts = $otherStoreProducts ?? [];

$productId = (int) ($product['id'] ?? 0);
$productName = (string) ($product['name'] ?? 'Untitled Product');
$productPrice = (float) ($product['price'] ?? 0);
$productDescription = trim((string) ($product['description'] ?? ''));
$categoryName = (string) ($product['category_name'] ?? 'Apparel');
$storeName = (string) ($storeName ?? $product['store_name'] ?? 'Independent Seller');
$storeUsername = (string) ($storeUsername ?? $product['store_username'] ?? '');
$storeUrl = (string) ($storeUrl ?? site_url('catalog'));
$storeVerified = (bool) ($storeVerified ?? false);
$storeLogo = trim((string) ($storeLogo ?? ''));
$storeProductCount = (int) ($storeProductCount ?? 0);

$isVintage = (int) ($product['is_vintage'] ?? 0) === 1;
$isLoggedIn = (int) session()->get('user_id') > 0;

$formatPrice = static function ($price): string {
    return '$' . number_format((float) $price, 2, '.', ',');
};

$imageUrl = static function ($path): string {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }

    return preg_match('#^https?://#i', $path)
        ? $path
        : base_url(ltrim($path, '/'));
};

$productImages = array_values(array_filter(
    $productImages,
    static fn ($image) => !empty($image['image_url'])
));

if ($productImages === []) {
    $productImages[] = ['image_url' => 'assets/images/products/clothes-1.jpg'];
}

$firstImage = $productImages[0]['image_url'];

$totalStock = array_sum(array_map(
    static fn ($variant) => (int) ($variant['quantity'] ?? 0),
    $productVariants
));

$availableVariants = array_values(array_filter(
    $productVariants,
    static fn ($variant) => (int) ($variant['quantity'] ?? 0) > 0
));

$sizeNames = array_values(array_unique(array_column($availableVariants, 'size')));

$storeInitial = mb_strtoupper(mb_substr(trim($storeName) !== '' ? trim($storeName) : 'M', 0, 1));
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
    <meta name="description" content="<?= esc(mb_substr($productDescription, 0, 155)) ?>">

    <link rel="shortcut icon" href="<?= base_url('assets/images/logo/favicon.ico') ?>" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/product-detail.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/product-marketplace.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart-modals.css') ?>">
</head>
<body class="muazago-home mz-product-detail-body">
<?= $this->include('components/header') ?>

<main class="mz-product-detail-page mz-product-marketplace-page"
      data-product-detail
      data-product-id="<?= $productId ?>"
      data-no-variants="<?= empty($productVariants) ? '1' : '0' ?>">

    <div class="mz-container mz-product-detail-container">
        <nav class="mz-product-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/') ?>">Home</a>
            <ion-icon name="chevron-forward-outline"></ion-icon>
            <a href="<?= site_url('catalog') ?>">Clothing</a>
            <ion-icon name="chevron-forward-outline"></ion-icon>
            <a href="<?= site_url('catalog?category=' . rawurlencode(strtolower($categoryName))) ?>"><?= esc($categoryName) ?></a>
            <ion-icon name="chevron-forward-outline"></ion-icon>
            <span><?= esc($productName) ?></span>
        </nav>

        <section class="mz-product-top-grid">
            <div class="mz-product-gallery-column">
                <div class="mz-product-gallery-layout <?= count($productImages) > 1 ? 'has-thumbnails' : '' ?>">
                    <?php if (count($productImages) > 1): ?>
                        <div class="mz-product-thumbnails" aria-label="Product images">
                            <?php foreach ($productImages as $index => $image): ?>
                                <button
                                    type="button"
                                    class="mz-product-thumbnail <?= $index === 0 ? 'is-active' : '' ?>"
                                    data-gallery-thumbnail
                                    data-image-src="<?= esc($imageUrl($image['image_url']), 'attr') ?>"
                                    aria-label="View product image <?= $index + 1 ?>"
                                    aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                                    <img src="<?= esc($imageUrl($image['image_url']), 'attr') ?>" alt="<?= esc($productName) ?> image <?= $index + 1 ?>" loading="lazy">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mz-product-main-image" data-gallery-main>
                        <img
                            src="<?= esc($imageUrl($firstImage), 'attr') ?>"
                            alt="<?= esc($productName) ?>"
                            data-main-product-image>

                        <button type="button" class="mz-gallery-fullscreen" data-fullscreen-open aria-label="View fullscreen">
                            <ion-icon name="expand-outline"></ion-icon>
                        </button>

                        <button
                            type="button"
                            class="mz-gallery-wishlist mz-wishlist-button <?= $isWishlisted ? 'is-active' : '' ?>"
                            data-wishlist-toggle
                            data-product-id="<?= $productId ?>"
                            data-wishlist-url="<?= site_url('wishlist/toggle') ?>"
                            aria-label="Add to wishlist"
                            aria-pressed="<?= $isWishlisted ? 'true' : 'false' ?>">
                            <ion-icon name="<?= $isWishlisted ? 'heart' : 'heart-outline' ?>"></ion-icon>
                        </button>

                        <?php if (count($productImages) > 1): ?>
                            <button type="button" class="mz-gallery-arrow mz-gallery-prev" data-gallery-prev aria-label="Previous image">
                                <ion-icon name="chevron-back-outline"></ion-icon>
                            </button>
                            <button type="button" class="mz-gallery-arrow mz-gallery-next" data-gallery-next aria-label="Next image">
                                <ion-icon name="chevron-forward-outline"></ion-icon>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <section class="mz-product-information">
                <div class="mz-product-price-block mz-product-price-block-top">
                    <span class="mz-product-current-price"><?= esc($formatPrice($productPrice)) ?></span>
                    <span class="mz-product-price-note"><?= $isVintage ? 'Vintage apparel listing' : 'Listed by an independent seller' ?></span>
                </div>

                <div class="mz-product-title-row mz-product-title-row-marketplace">
                    <div>
                        <h1><?= esc($productName) ?></h1>
                        <a href="<?= esc($storeUrl, 'attr') ?>" class="mz-product-seller-link">
                            <ion-icon name="storefront-outline"></ion-icon>
                            <?= esc($storeName) ?>
                            <?php if ($storeVerified): ?>
                                <ion-icon name="checkmark-circle" class="mz-verified-icon"></ion-icon>
                            <?php endif; ?>
                        </a>
                    </div>

                    <div class="mz-product-rating">
                        <ion-icon name="star-outline"></ion-icon>
                        <span>No rating</span>
                        <span class="mz-rating-divider">·</span>
                        <span>0 reviews</span>
                    </div>
                </div>

                <div class="mz-product-condition mz-product-condition-compact">
                    <div class="mz-product-condition-icon">
                        <ion-icon name="shield-checkmark-outline"></ion-icon>
                    </div>
                    <div>
                        <strong>Condition Notes</strong>
                        <p><?= $isVintage
                            ? 'Vintage item. Please review the product details and images before purchasing.'
                            : 'Please review the product description and size options before purchasing.' ?></p>
                    </div>
                </div>

                <div class="mz-product-option-section">
                    <div class="mz-product-option-heading">
                        <label>Size / Color</label>
                        <span data-selected-size-label>No option selected</span>
                    </div>

                    <button type="button" class="mz-size-select-button" data-size-modal-open <?= empty($productVariants) ? 'disabled' : '' ?>>
                        <span data-size-button-label>
                            <?= empty($productVariants) ? 'One size / No selection needed' : 'Select Options' ?>
                        </span>
                        <ion-icon name="chevron-down-outline"></ion-icon>
                    </button>

                    <?php if (!empty($productVariants)): ?>
                        <small class="mz-product-option-hint">Select an available size to check stock.</small>
                    <?php endif; ?>
                </div>

                <div class="mz-product-quantity-section">
                    <label>Quantity</label>
                    <div class="mz-quantity-control">
                        <button type="button" data-quantity-decrease aria-label="Decrease quantity" disabled>
                            <ion-icon name="remove-outline"></ion-icon>
                        </button>
                        <span data-quantity-value>1</span>
                        <button type="button" data-quantity-increase aria-label="Increase quantity" disabled>
                            <ion-icon name="add-outline"></ion-icon>
                        </button>
                    </div>
                    <span class="mz-product-stock" data-product-stock>
                        <?= empty($productVariants) ? 'Ready to ship' : 'Select size to check stock' ?>
                    </span>
                </div>

                <div class="mz-product-shipping-section mz-product-shipping-marketplace">
                    <div class="mz-shipping-heading">
                        <ion-icon name="airplane-outline"></ion-icon>
                        <strong>Ship to &amp; Destination</strong>
                    </div>
                    <label for="mz-shipping-destination">Shipping destination</label>
                    <select id="mz-shipping-destination" data-shipping-destination>
                        <option value="">Select destination</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="United States">United States</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="Canada">Canada</option>
                        <option value="Australia">Australia</option>
                        <option value="Japan">Japan</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                    </select>
                    <p>Shipping availability, fees, and delivery estimates will be confirmed during checkout.</p>
                </div>

                <?php if ($isLoggedIn): ?>
                    <div class="mz-product-purchase-actions">
                        <button type="button" class="mz-product-add-cart" data-pending-action="cart">
                            <ion-icon name="bag-add-outline"></ion-icon> Add to Cart
                        </button>
                        <button type="button" class="mz-product-buy-now" data-pending-action="buy">
                            <ion-icon name="flash-outline"></ion-icon> Buy Now
                        </button>
                        <button type="button" class="mz-product-chat-seller" data-pending-action="chat">
                            <ion-icon name="chatbubble-outline"></ion-icon> Chat Seller
                        </button>
                    </div>
                <?php else: ?>
                    <div class="mz-sign-in-to-buy">
                        <div class="mz-sign-in-icon"><ion-icon name="person-outline"></ion-icon></div>
                        <div class="mz-sign-in-content">
                            <strong>Sign in to buy</strong>
                            <p>You need a MuazaGo account to save this item and complete your purchase.</p>
                        </div>
                        <button type="button" data-pending-action="login">
                            Sign In <ion-icon name="arrow-forward-outline"></ion-icon>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="mz-product-benefits">
                    <div><ion-icon name="shirt-outline"></ion-icon><span>Curated Apparel</span></div>
                    <div><ion-icon name="shield-checkmark-outline"></ion-icon><span>Buyer Protection</span></div>
                    <div><ion-icon name="pricetag-outline"></ion-icon><span>Independent Sellers</span></div>
                </div>
            </section>
        </section>

        <section class="mz-product-lower-grid">
            <div class="mz-product-tabs-section">
                <div class="mz-product-tabs" role="tablist" aria-label="Product information">
                    <button type="button" class="is-active" data-tab-button="description" aria-selected="true">Description</button>
                    <button type="button" data-tab-button="specifications" aria-selected="false">Specifications</button>
                    <button type="button" data-tab-button="shipping" aria-selected="false">Shipping &amp; Returns</button>
                    <button type="button" data-tab-button="reviews" aria-selected="false">Reviews (0)</button>
                </div>

                <div class="mz-product-tab-panel is-active" data-tab-panel="description">
                    <h3>Product Description</h3>
                    <?php if ($productDescription !== ''): ?>
                        <div class="mz-product-description"><?= nl2br(esc($productDescription)) ?></div>
                    <?php else: ?>
                        <p class="mz-product-empty-text">No product description has been provided by the seller.</p>
                    <?php endif; ?>
                </div>

                <div class="mz-product-tab-panel" data-tab-panel="specifications" hidden>
                    <h3>Product Specifications</h3>
                    <div class="mz-specification-list">
                        <div><span>Category</span><strong><?= esc($categoryName) ?></strong></div>
                        <div><span>Collection</span><strong><?= $isVintage ? 'Vintage Archive' : 'Ready Stock' ?></strong></div>
                        <div><span>Seller</span><strong><?= esc($storeName) ?></strong></div>
                        <div><span>Available Sizes</span><strong><?= $sizeNames !== [] ? esc(implode(', ', $sizeNames)) : 'Not specified' ?></strong></div>
                        <div><span>Total Available Stock</span><strong><?= empty($productVariants) ? 'Seller confirmation required' : number_format($totalStock) . ' units' ?></strong></div>
                    </div>
                </div>

                <div class="mz-product-tab-panel" data-tab-panel="shipping" hidden>
                    <h3>Shipping &amp; Returns</h3>
                    <div class="mz-shipping-detail">
                        <ion-icon name="airplane-outline"></ion-icon>
                        <div>
                            <strong>Shipping information</strong>
                            <p>Shipping destinations, delivery estimates, and fees depend on the seller and the delivery address. The final shipping details appear during checkout after the seller confirms the order.</p>
                        </div>
                    </div>
                    <div class="mz-shipping-detail">
                        <ion-icon name="refresh-outline"></ion-icon>
                        <div>
                            <strong>Returns</strong>
                            <p>Please contact the seller and review the applicable marketplace terms before placing an order. A product-specific return policy is not available in the current database.</p>
                        </div>
                    </div>
                </div>

                <div class="mz-product-tab-panel" data-tab-panel="reviews" hidden>
                    <h3>Customer Reviews</h3>
                    <div class="mz-review-empty">
                        <ion-icon name="chatbox-ellipses-outline"></ion-icon>
                        <strong>No reviews yet</strong>
                        <p>Customer reviews will appear here when the review feature is available.</p>
                    </div>
                </div>
            </div>

            <aside class="mz-product-seller-card" id="seller-information">
                <div class="mz-seller-card-top">
                    <div class="mz-seller-card-avatar">
                        <?php if ($storeLogo !== ''): ?>
                            <img src="<?= esc($imageUrl($storeLogo), 'attr') ?>" alt="<?= esc($storeName) ?>">
                        <?php else: ?>
                            <span><?= esc($storeInitial) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="mz-seller-card-information">
                        <span>PRODUCT SOLD BY</span>
                        <h3>
                            <?= esc($storeName) ?>
                            <?php if ($storeVerified): ?><ion-icon name="checkmark-circle"></ion-icon><?php endif; ?>
                        </h3>
                        <?php if ($storeUsername !== ''): ?><p>@<?= esc($storeUsername) ?></p><?php endif; ?>
                    </div>

                    <a href="<?= esc($storeUrl, 'attr') ?>" class="mz-seller-view-store">View Store</a>
                </div>

                <div class="mz-seller-card-stats">
                    <div>
                        <strong><?= number_format($storeProductCount) ?></strong>
                        <span>Products</span>
                    </div>
                    <div>
                        <strong>—</strong>
                        <span>Seller Rating</span>
                    </div>
                </div>
            </aside>
        </section>

        <?php if ($relatedProducts !== []): ?>
            <section class="mz-related-products-section">
                <div class="mz-related-heading">
                    <div>
                        <h2>More from this seller</h2>
                        <p>Other listings from <?= esc($storeName) ?> in this category.</p>
                    </div>
                    <a href="<?= esc($storeUrl, 'attr') ?>">View Store <ion-icon name="arrow-forward-outline"></ion-icon></a>
                </div>
                <div class="mz-related-product-grid">
                    <?php foreach ($relatedProducts as $relatedProduct): ?>
                        <?= view('components/store-product-card', $relatedProduct) ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($otherStoreProducts !== []): ?>
            <section class="mz-related-products-section mz-other-store-products">
                <div class="mz-related-heading">
                    <div>
                        <h2>Other Products from <?= esc($storeName) ?></h2>
                        <p>Explore more items available from this store.</p>
                    </div>
                    <a href="<?= esc($storeUrl, 'attr') ?>">View All <ion-icon name="arrow-forward-outline"></ion-icon></a>
                </div>
                <div class="mz-related-product-grid mz-related-product-grid-wide">
                    <?php foreach ($otherStoreProducts as $otherProduct): ?>
                        <?= view('components/store-product-card', $otherProduct) ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div class="mz-product-toast" data-product-toast role="status" aria-live="polite" hidden></div>
    </div>

    <div class="mz-size-modal" data-size-modal hidden>
        <div class="mz-size-modal-backdrop" data-size-modal-close></div>
        <div class="mz-size-modal-content" role="dialog" aria-modal="true" aria-labelledby="mz-size-modal-title">
            <div class="mz-size-modal-heading">
                <div>
                    <span>PRODUCT OPTIONS</span>
                    <h2 id="mz-size-modal-title">Select Your Size</h2>
                    <p>Choose an available size before adding this item to your cart.</p>
                </div>
                <button type="button" data-size-modal-close aria-label="Close modal">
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
                        data-size="<?= esc($variant['size'], 'attr') ?>"
                        data-stock="<?= $stock ?>"
                        <?= $stock <= 0 ? 'disabled' : '' ?>>
                        <span class="mz-size-option-radio"></span>
                        <span class="mz-size-option-name">
                            <strong><?= esc($variant['size']) ?></strong>
                            <small><?= $stock > 0 ? $stock . ' available' : 'Out of stock' ?></small>
                        </span>
                        <span class="mz-size-option-price"><?= esc($formatPrice($productPrice)) ?></span>
                    </button>
                <?php endforeach; ?>

                <?php if ($productVariants === []): ?>
                    <p class="mz-product-empty-text">This product does not require a size selection.</p>
                <?php endif; ?>
            </div>

            <div class="mz-size-modal-footer">
                <button type="button" class="mz-size-cancel" data-size-modal-close>Cancel</button>
                <button type="button" class="mz-size-confirm" data-size-confirm disabled>
                    Confirm Selection <ion-icon name="arrow-forward-outline"></ion-icon>
                </button>
            </div>
        </div>
    </div>

    <div class="mz-image-lightbox" data-image-lightbox hidden>
        <button type="button" data-lightbox-close aria-label="Close fullscreen">
            <ion-icon name="close-outline"></ion-icon>
        </button>
        <img src="<?= esc($imageUrl($firstImage), 'attr') ?>" alt="<?= esc($productName) ?>" data-lightbox-image>
    </div>
</main>

<?= $this->include('components/footer') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="<?= base_url('assets/js/homepage.js') ?>" defer></script>
<script src="<?= base_url('assets/js/wishlist.js') ?>" defer></script>
<script src="<?= base_url('assets/js/cart-actions.js') ?>" defer></script>
<script src="<?= base_url('assets/js/product-share.js') ?>" defer></script>
<script src="<?= base_url('assets/js/product-detail.js') ?>" defer></script>
</body>
</html>