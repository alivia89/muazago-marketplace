document.addEventListener('DOMContentLoaded', function () {

    const root = document.querySelector('[data-product-detail]');

    if (!root) return;


    // =====================================
    // TOAST NOTIFICATION
    // =====================================

    const toast = root.querySelector('[data-product-toast]');
    let toastTimer;

    function showToast(message) {

        if (!toast) return;

        toast.textContent = message;
        toast.hidden = false;

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {
            toast.hidden = true;
        }, 3000);
    }


    // =====================================
    // PRODUCT IMAGE GALLERY
    // =====================================

    const mainImage = root.querySelector('[data-main-product-image]');
    const thumbnails = Array.from(
        root.querySelectorAll('[data-gallery-thumbnail]')
    );

    let currentImageIndex = 0;

    function changeImage(index) {

        if (!mainImage || thumbnails.length === 0) return;

        currentImageIndex =
            (index + thumbnails.length) % thumbnails.length;

        const selectedThumbnail = thumbnails[currentImageIndex];

        mainImage.src = selectedThumbnail.dataset.imageSrc;

        thumbnails.forEach((thumbnail, i) => {

            const active = i === currentImageIndex;

            thumbnail.classList.toggle('is-active', active);
            thumbnail.setAttribute('aria-pressed', active ? 'true' : 'false');

        });
    }

    thumbnails.forEach((thumbnail, index) => {

        thumbnail.addEventListener('click', () => {
            changeImage(index);
        });

    });

    root.querySelector('[data-gallery-prev]')?.addEventListener(
        'click',
        () => changeImage(currentImageIndex - 1)
    );

    root.querySelector('[data-gallery-next]')?.addEventListener(
        'click',
        () => changeImage(currentImageIndex + 1)
    );


    // =====================================
    // FULLSCREEN IMAGE
    // =====================================

    const lightbox = root.querySelector('[data-image-lightbox]');
    const lightboxImage = root.querySelector('[data-lightbox-image]');

    function closeLightbox() {

        if (!lightbox) return;

        lightbox.hidden = true;
        document.body.style.overflow = '';
    }

    root.querySelector('[data-fullscreen-open]')?.addEventListener(
        'click',
        () => {

            if (!mainImage || !lightbox || !lightboxImage) return;

            lightboxImage.src = mainImage.src;
            lightbox.hidden = false;

            document.body.style.overflow = 'hidden';

        }
    );

    root.querySelector('[data-lightbox-close]')?.addEventListener(
        'click',
        closeLightbox
    );


    // =====================================
    // SIZE SELECTION MODAL
    // =====================================

    const sizeModal = root.querySelector('[data-size-modal]');
    const sizeOptions = Array.from(
        root.querySelectorAll('[data-variant-option]')
    );

    const confirmSizeButton = root.querySelector('[data-size-confirm]');

    const selectedSizeLabel = root.querySelector(
        '[data-selected-size-label]'
    );

    const sizeButtonLabel = root.querySelector(
        '[data-size-button-label]'
    );

    let selectedVariant = null;
    let quantity = 1;
    let maximumStock = 0;

    function closeSizeModal() {

        if (!sizeModal) return;

        sizeModal.hidden = true;
        document.body.style.overflow = '';
    }

    root.querySelector('[data-size-modal-open]')?.addEventListener(
        'click',
        () => {

            if (!sizeModal) return;

            sizeModal.hidden = false;
            document.body.style.overflow = 'hidden';

        }
    );

    root.querySelectorAll('[data-size-modal-close]').forEach(button => {

        button.addEventListener('click', closeSizeModal);

    });


    // Select size

    sizeOptions.forEach(option => {

        option.addEventListener('click', () => {

            if (option.disabled) return;

            sizeOptions.forEach(item => {
                item.classList.remove('is-selected');
            });

            option.classList.add('is-selected');

            selectedVariant = {
                id: option.dataset.variantId,
                size: option.dataset.size,
                stock: Number(option.dataset.stock)
            };

            if (confirmSizeButton) {
                confirmSizeButton.disabled = false;
            }

        });

    });


    // Confirm size

    confirmSizeButton?.addEventListener('click', () => {

        if (!selectedVariant) return;

        maximumStock = selectedVariant.stock;
        quantity = 1;

        root.dataset.variantId = selectedVariant.id;
        root.dataset.selectedSize = selectedVariant.size;

        if (selectedSizeLabel) {
            selectedSizeLabel.textContent = selectedVariant.size;
        }

        if (sizeButtonLabel) {
            sizeButtonLabel.textContent =
                'Size: ' + selectedVariant.size;
        }

        const stockLabel = root.querySelector('[data-product-stock]');

        if (stockLabel) {
            stockLabel.textContent =
                maximumStock + ' items available';
        }

        updateQuantity();

        root.querySelector('[data-quantity-decrease]').disabled = false;
        root.querySelector('[data-quantity-increase]').disabled =
            maximumStock <= 1;

        closeSizeModal();

        showToast('Size ' + selectedVariant.size + ' selected.');

    });


    // =====================================
    // QUANTITY SELECTOR
    // =====================================

    const quantityDisplay = root.querySelector('[data-quantity-value]');

    const decreaseButton = root.querySelector(
        '[data-quantity-decrease]'
    );

    const increaseButton = root.querySelector(
        '[data-quantity-increase]'
    );

    function updateQuantity() {

        if (quantityDisplay) {
            quantityDisplay.textContent = quantity;
        }

        if (decreaseButton) {
            decreaseButton.disabled = quantity <= 1;
        }

        if (increaseButton) {
            increaseButton.disabled = quantity >= maximumStock;
        }

    }

    decreaseButton?.addEventListener('click', () => {

        if (quantity > 1) {
            quantity--;
            updateQuantity();
        }

    });

    increaseButton?.addEventListener('click', () => {

        if (quantity < maximumStock) {
            quantity++;
            updateQuantity();
        }

    });


    // =====================================
    // PRODUCT TABS
    // =====================================

    const tabButtons = root.querySelectorAll('[data-tab-button]');
    const tabPanels = root.querySelectorAll('[data-tab-panel]');

    tabButtons.forEach(button => {

        button.addEventListener('click', () => {

            const selectedTab = button.dataset.tabButton;

            tabButtons.forEach(item => {

                const active = item === button;

                item.classList.toggle('is-active', active);
                item.setAttribute(
                    'aria-selected',
                    active ? 'true' : 'false'
                );

            });

            tabPanels.forEach(panel => {

                const active =
                    panel.dataset.tabPanel === selectedTab;

                panel.classList.toggle('is-active', active);
                panel.hidden = !active;

            });

        });

    });


    // =====================================
    // PURCHASE ACTIONS
    // =====================================

    // Produk tanpa ukuran: tidak perlu memilih varian
    if (root.dataset.noVariants === '1') {
        maximumStock = 99;
        updateQuantity();
    }

    root.querySelectorAll('[data-pending-action]').forEach(button => {

        button.addEventListener('click', async () => {

            const action = button.dataset.pendingAction;
            const cfg = window.MZ || {};

            if (action === 'login') {

                window.location.href = (cfg.loginUrl || '/login') +
                    '?redirect=' + encodeURIComponent(location.pathname + location.search);

                return;
            }

            if (action === 'chat') {

                showToast(
                    'Fitur Chat Seller akan dihubungkan pada tahap berikutnya.'
                );

                return;
            }

            const noVariants = root.dataset.noVariants === '1';

            if (!noVariants && !selectedVariant) {

                showToast('Please select a product size first.');

                return;
            }

            if (quantity < 1 || quantity > maximumStock) {

                showToast('Product quantity is not available.');

                return;
            }

            if (!window.MuazaCart) {

                showToast('Please reload the page and try again.');

                return;
            }

            const name = root.querySelector('h1')?.textContent.trim() || 'This product';

            button.disabled = true;

            try {

                await window.MuazaCart.perform(
                    action === 'buy' ? 'buy' : 'add',
                    Number(root.dataset.productId),
                    noVariants ? null : Number(selectedVariant.id),
                    quantity,
                    name
                );

            } catch (error) {

                showToast(error.message);

            } finally {

                button.disabled = false;

            }

        });

    });


    // =====================================
    // ESCAPE KEY
    // =====================================

    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {

            closeSizeModal();
            closeLightbox();

        }

    });

});
