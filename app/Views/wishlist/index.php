<?php
$wishlistProducts = $wishlistProducts ?? [];
$totalProducts = count($wishlistProducts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title><?= esc($title ?? 'My Wishlist - MuazaGo') ?></title>
    <meta name="description" content="Your favorite fashion pieces saved in one place on MuazaGo.">

    <link rel="shortcut icon"
          href="<?= base_url('assets/images/logo/favicon.ico') ?>"
          type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/catalog.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/wishlist.css') ?>">
</head>

<body class="muazago-home">

    <?= $this->include('components/header') ?>

    <main class="mz-wishlist-page">

        <?= view('components/page-header', [
            'title' => 'Wishlist',
            'description' => 'Your saved items, all in one place.',
            'breadcrumbs' => [
                ['label' => 'Home', 'href' => base_url('/')],
                ['label' => 'Wishlist'],
            ],
        ]) ?>

        <div class="mz-container mz-wl-container">

            <div class="mz-wl-toolbar">
                <div>
                    <h2>Saved listings</h2>
                    <p>
                        <span data-wishlist-total><?= $totalProducts ?></span>
                        <?= $totalProducts === 1 ? 'item in your wishlist' : 'items in your wishlist' ?>
                    </p>
                </div>

                <a href="<?= site_url('catalog') ?>" class="mz-wl-continue">
                    <ion-icon name="arrow-back-outline"></ion-icon>
                    Continue Shopping
                </a>
            </div>

            <?php if (!empty($wishlistProducts)): ?>

                <div class="mz-wl-list" data-wishlist-list>

                    <?php foreach ($wishlistProducts as $product): ?>
                        <?php
                        $image = trim((string) ($product['image'] ?? ''));
                        $imageSrc = '';

                        if ($image !== '') {
                            $imageSrc = preg_match('~^https?://~i', $image)
                                ? $image
                                : base_url(ltrim($image, '/'));
                        }

                        $variantsJson = json_encode(
                            $product['variants'] ?? [],
                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                        );

                        $hasStock = empty($product['variants']) || (int) ($product['stockTotal'] ?? 0) > 0;
                        $productUrl = site_url('product/' . (int) $product['id']);
                        ?>

                        <article class="mz-wl-row"
                                 data-wishlist-item
                                 data-product-id="<?= (int) $product['id'] ?>">

                            <a href="<?= $productUrl ?>"
                               class="mz-wl-image"
                               aria-label="View <?= esc($product['name']) ?>">

                                <?php if ($imageSrc !== ''): ?>
                                    <img src="<?= esc($imageSrc) ?>"
                                         alt="<?= esc($product['name']) ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <ion-icon name="image-outline"></ion-icon>
                                <?php endif; ?>

                                <span class="mz-wl-heart" aria-hidden="true">
                                    <ion-icon name="heart"></ion-icon>
                                </span>
                            </a>

                            <div class="mz-wl-info">

                                <div class="mz-wl-meta">
                                    <span class="mz-wl-store">
                                        <ion-icon name="storefront-outline"></ion-icon>
                                        <?= esc($product['storeName']) ?>
                                    </span>
                                    <span class="mz-wl-chip"><?= esc($product['category']) ?></span>
                                    <span class="mz-wl-chip mz-wl-chip-green"><?= esc($product['type']) ?></span>
                                    <span class="mz-wl-stock <?= $hasStock ? 'is-in-stock' : 'is-out-stock' ?>">
                                        <i></i>
                                        <?= $hasStock ? 'In Stock' : 'Out of Stock' ?>
                                    </span>
                                </div>

                                <h3><a href="<?= $productUrl ?>"><?= esc($product['name']) ?></a></h3>

                                <strong class="mz-wl-price"><?= esc($product['price']) ?></strong>
                            </div>

                            <div class="mz-wl-actions">
                                <button type="button"
                                        class="mz-wl-add"
                                        data-add-to-cart
                                        data-product-id="<?= (int) $product['id'] ?>"
                                        data-product-name="<?= esc($product['name'], 'attr') ?>"
                                        data-variants="<?= esc((string) $variantsJson, 'attr') ?>"
                                        <?= !$hasStock ? 'disabled' : '' ?>>
                                    <ion-icon name="bag-handle-outline"></ion-icon>
                                    <?= $hasStock ? 'Add to Cart' : 'Out of Stock' ?>
                                </button>

                                <button type="button"
                                        class="mz-wl-remove"
                                        data-wishlist-remove
                                        aria-label="Remove <?= esc($product['name']) ?> from wishlist"
                                        title="Remove from wishlist">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </div>

                        </article>
                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="mz-wishlist-empty">
                    <div class="mz-wishlist-empty-icon">
                        <ion-icon name="heart-outline"></ion-icon>
                    </div>

                    <h2>Your wishlist is looking a little empty.</h2>
                    <p>Save the pieces you love and keep all your favorite finds in one place.</p>

                    <a href="<?= site_url('catalog') ?>" class="mz-wishlist-shop-button">
                        Discover Products
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </main>

    <!-- SELECT VARIANT MODAL -->
    <div class="mz-wishlist-modal" id="mz-variant-modal" hidden>
        <button type="button" class="mz-wishlist-modal-backdrop" data-close-variant aria-label="Close"></button>

        <section class="mz-wishlist-modal-card"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="mz-variant-title">

            <button type="button" class="mz-wishlist-modal-close" data-close-variant aria-label="Close">
                <ion-icon name="close-outline"></ion-icon>
            </button>

            <h2 id="mz-variant-title">Select variant</h2>
            <p class="mz-wishlist-modal-product" data-variant-product-name></p>

            <div class="mz-wishlist-variant-options" data-variant-options></div>

            <label class="mz-wishlist-quantity-label" for="mz-wishlist-quantity">
                Quantity
            </label>

            <div class="mz-wishlist-quantity-control">
                <button type="button" data-quantity-minus aria-label="Decrease quantity">−</button>
                <input type="number" id="mz-wishlist-quantity" min="1" max="1" value="1" inputmode="numeric">
                <button type="button" data-quantity-plus aria-label="Increase quantity">+</button>
            </div>

            <p class="mz-wishlist-modal-error" data-variant-error role="alert" hidden></p>

            <div class="mz-wishlist-modal-actions">
                <button type="button" class="mz-wishlist-cancel" data-close-variant>
                    Cancel
                </button>

                <button type="button" class="mz-wishlist-confirm-add" data-confirm-add>
                    Add to Cart
                </button>
            </div>
        </section>
    </div>

    <!-- ADD TO CART SUCCESS MODAL -->
    <div class="mz-wishlist-modal" id="mz-cart-success-modal" hidden>
        <button type="button" class="mz-wishlist-modal-backdrop" data-close-success aria-label="Close"></button>

        <section class="mz-wishlist-modal-card mz-wishlist-success-card"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="mz-cart-success-title">

            <button type="button" class="mz-wishlist-modal-close" data-close-success aria-label="Close">
                <ion-icon name="close-outline"></ion-icon>
            </button>

            <div class="mz-wishlist-success-icon">
                <ion-icon name="checkmark-outline"></ion-icon>
            </div>

            <h2 id="mz-cart-success-title">Added to Cart!</h2>
            <p>
                <strong data-success-product-name></strong>
                has been added to your shopping bag.
            </p>

            <div class="mz-wishlist-success-actions">
                <button type="button" class="mz-wishlist-continue-button" data-close-success>
                    Continue Shopping
                </button>

                <a href="<?= site_url('cart') ?>" class="mz-wishlist-view-cart">
                    <ion-icon name="bag-handle-outline"></ion-icon>
                    View Cart
                </a>
            </div>
        </section>
    </div>

    <div class="mz-wishlist-toast" data-wishlist-toast role="status" aria-live="polite"></div>

    <?= $this->include('components/footer') ?>

    <script type="module"
            src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule
            src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
    (() => {
        const csrfName = <?= json_encode(csrf_token()) ?>;
        let csrfHash = <?= json_encode(csrf_hash()) ?>;

        const wishlistToggleUrl = <?= json_encode(site_url('wishlist/toggle')) ?>;
        const cartAddUrl = <?= json_encode(site_url('cart/add')) ?>;

        const variantModal = document.getElementById('mz-variant-modal');
        const successModal = document.getElementById('mz-cart-success-modal');
        const variantOptions = document.querySelector('[data-variant-options]');
        const variantProductName = document.querySelector('[data-variant-product-name]');
        const quantityInput = document.getElementById('mz-wishlist-quantity');
        const variantError = document.querySelector('[data-variant-error]');
        const confirmAddButton = document.querySelector('[data-confirm-add]');
        const successProductName = document.querySelector('[data-success-product-name]');
        const toast = document.querySelector('[data-wishlist-toast]');

        let activeProductId = 0;
        let activeProductName = '';

        // Token CSRF berganti tiap POST, jadi setiap aksi menunggu aksi sebelumnya selesai.
        let queue = Promise.resolve();
        let pending = 0;
        let needsReload = false;
        let toastTimer = 0;

        const inTurn = (job) => {
            pending++;
            const run = queue.then(job);
            queue = run.catch(() => {}).then(() => {
                pending--;
                window.setTimeout(reloadIfIdle);
            });
            return run;
        };

        // Setelah produk dihapus, halaman dimuat ulang hanya kalau tidak ada aksi, pop-up,
        // atau pesan yang masih berjalan, supaya aksi lain tidak terputus.
        const reloadIfIdle = () => {
            if (!needsReload || pending > 0 || !variantModal.hidden || !successModal.hidden
                || toast?.classList.contains('is-visible')) return;

            queue = new Promise(() => {}); // halaman berpindah, aksi berikutnya tidak dikirim
            window.location.reload();
        };

        const showToast = (message) => {
            if (!toast) return;
            toast.textContent = message;
            toast.classList.add('is-visible');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => {
                toast.classList.remove('is-visible');
                reloadIfIdle();
            }, 3200);
        };

        const openModal = (modal) => {
            modal.hidden = false;
            document.body.classList.add('mz-modal-open');
        };

        const closeModal = (modal) => {
            modal.hidden = true;
            if (variantModal.hidden && successModal.hidden) {
                document.body.classList.remove('mz-modal-open');
                reloadIfIdle();
            }
        };

        const postForm = (url, values) => inTurn(async () => {
            const body = new URLSearchParams();

            Object.entries(values).forEach(([key, value]) => {
                body.set(key, String(value));
            });

            body.set(csrfName, csrfHash);

            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: body.toString()
            });

            const result = await response.json().catch(() => ({}));

            if (result.csrfHash) {
                csrfHash = result.csrfHash;
            }

            if (response.status === 401 && result.loginUrl) {
                window.location.href = result.loginUrl;
                return new Promise(() => {});
            }

            // Ditolak filter CSRF, misalnya token sudah berganti di tab lain
            if (response.status === 403) {
                throw new Error('This page is out of date. Please reload it and try again.');
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Permintaan tidak dapat diproses.');
            }

            return result;
        });

        const getSelectedVariant = () => {
            return variantOptions.querySelector('input[name="wishlist_variant"]:checked');
        };

        const updateQuantityLimit = () => {
            const selected = getSelectedVariant();
            if (!selected) return;

            const stock = Math.max(1, Number(selected.dataset.stock || 1));
            quantityInput.max = String(stock);

            const current = Number(quantityInput.value || 1);
            quantityInput.value = String(Math.min(Math.max(1, current), stock));
        };

        const setCartBadge = (count) => {
            document.querySelectorAll('[data-cart-count]').forEach((el) => {
                el.textContent = count;
                el.hidden = count <= 0;
            });
        };

        // Produk tanpa pilihan ukuran: langsung masuk keranjang
        const addWithoutVariant = async (button) => {
            const productName = activeProductName;
            button.disabled = true;

            try {
                const added = await postForm(cartAddUrl, { product_id: activeProductId, quantity: 1 });
                setCartBadge(added.count);
                successProductName.textContent = `"${productName}"`;
                openModal(successModal);
            } catch (error) {
                showToast(error.message);
            } finally {
                button.disabled = false;
            }
        };

        const openVariantModal = (button) => {
            activeProductId = Number(button.dataset.productId || 0);
            activeProductName = button.dataset.productName || 'This product';

            let variants = [];
            try {
                variants = JSON.parse(button.dataset.variants || '[]');
            } catch (error) {
                variants = [];
            }

            if (variants.length === 0) {
                addWithoutVariant(button);
                return;
            }

            variantProductName.textContent = activeProductName;
            variantOptions.replaceChildren();
            variantError.hidden = true;
            quantityInput.value = '1';
            confirmAddButton.disabled = true;

            const availableVariants = variants.filter((variant) => Number(variant.quantity) > 0);

            if (availableVariants.length === 0) {
                const message = document.createElement('p');
                message.className = 'mz-wishlist-no-variants';
                message.textContent = 'There are currently no available sizes for this product.';
                variantOptions.appendChild(message);
            } else {
                variants.forEach((variant) => {
                    const label = document.createElement('label');
                    label.className = 'mz-wishlist-variant-option';

                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'wishlist_variant';
                    input.value = String(variant.id);
                    input.dataset.stock = String(variant.quantity);
                    input.disabled = Number(variant.quantity) <= 0;

                    const size = document.createElement('strong');
                    size.textContent = variant.size || 'One Size';

                    const stock = document.createElement('small');
                    stock.textContent = Number(variant.quantity) > 0
                        ? `${variant.quantity} available`
                        : 'Out of stock';

                    label.append(input, size, stock);
                    variantOptions.appendChild(label);
                });

                const firstAvailable = variantOptions.querySelector('input:not(:disabled)');
                if (firstAvailable) {
                    firstAvailable.checked = true;
                    confirmAddButton.disabled = false;
                    updateQuantityLimit();
                }
            }

            openModal(variantModal);
        };

        document.addEventListener('click', async (event) => {
            const addButton = event.target.closest('[data-add-to-cart]');
            if (addButton) {
                if (addButton.disabled) return;
                openVariantModal(addButton);
                return;
            }

            const removeButton = event.target.closest('[data-wishlist-remove]');
            if (removeButton) {
                if (removeButton.disabled) return;
                const card = removeButton.closest('[data-wishlist-item]');
                const productId = Number(card?.dataset.productId || 0);

                if (!productId) return;

                removeButton.disabled = true;

                try {
                    const result = await postForm(wishlistToggleUrl, {
                        product_id: productId
                    });

                    if (result.wishlisted) {
                        throw new Error('Status wishlist berubah. Muat ulang halaman dan coba lagi.');
                    }

                    card.remove();
                    needsReload = true;
                } catch (error) {
                    removeButton.disabled = false;
                    showToast(error.message);
                }
                return;
            }

            if (event.target.closest('[data-close-variant]')) {
                closeModal(variantModal);
                return;
            }

            if (event.target.closest('[data-close-success]')) {
                closeModal(successModal);
                return;
            }

            if (event.target.matches('[data-quantity-minus]')) {
                quantityInput.value = String(Math.max(1, Number(quantityInput.value || 1) - 1));
                return;
            }

            if (event.target.matches('[data-quantity-plus]')) {
                const max = Number(quantityInput.max || 1);
                quantityInput.value = String(Math.min(max, Number(quantityInput.value || 1) + 1));
                return;
            }
        });

        variantOptions.addEventListener('change', (event) => {
            if (event.target.matches('input[name="wishlist_variant"]')) {
                confirmAddButton.disabled = confirmAddButton.classList.contains('is-loading');
                updateQuantityLimit();
            }
        });

        quantityInput.addEventListener('change', updateQuantityLimit);

        confirmAddButton.addEventListener('click', async () => {
            const selected = getSelectedVariant();
            const quantity = Number(quantityInput.value || 1);

            if (!selected) {
                variantError.textContent = 'Please choose an available size.';
                variantError.hidden = false;
                return;
            }

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > Number(selected.dataset.stock)) {
                variantError.textContent = 'Quantity exceeds the available stock.';
                variantError.hidden = false;
                return;
            }

            const productId = activeProductId;
            const productName = activeProductName;

            confirmAddButton.disabled = true;
            confirmAddButton.classList.add('is-loading');
            variantError.hidden = true;

            try {
                const added = await postForm(cartAddUrl, {
                    product_id: productId,
                    variant_id: selected.value,
                    quantity: quantity
                });

                closeModal(variantModal);
                setCartBadge(added.count);
                successProductName.textContent = `"${productName}"`;
                openModal(successModal);
            } catch (error) {
                variantError.textContent = error.message;
                variantError.hidden = false;
            } finally {
                confirmAddButton.disabled = false;
                confirmAddButton.classList.remove('is-loading');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                if (!variantModal.hidden) closeModal(variantModal);
                if (!successModal.hidden) closeModal(successModal);
            }
        });

        // Halaman yang dipulihkan lewat tombol Back memakai token lama
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) window.location.reload();
        });
    })();
    </script>

</body>
</html>