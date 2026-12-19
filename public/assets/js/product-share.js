document.addEventListener('click', async function (event) {
    const button = event.target.closest('[data-product-share]');
    if (!button) return;

    const url = button.dataset.shareUrl || window.location.href;
    const title = button.dataset.shareTitle || document.title;

    try {
        if (navigator.share) {
            await navigator.share({
                title: title,
                text: 'View this product on MuazaGo.',
                url: new URL(url, window.location.origin).href
            });
            return;
        }

        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(new URL(url, window.location.origin).href);
            showProductShareNotice(button, 'Product link copied.');
            return;
        }

        showProductShareNotice(button, 'Copy the product URL from your browser address bar.');
    } catch (error) {
        if (error && error.name !== 'AbortError') {
            showProductShareNotice(button, 'Unable to share this product from the current browser.');
        }
    }
});

function showProductShareNotice(button, message) {
    const page = button.closest('[data-product-detail], [data-store-page]');
    const toast = page?.querySelector('[data-product-toast], [data-store-toast]');

    if (toast) {
        toast.textContent = message;
        toast.hidden = false;
        window.clearTimeout(toast._shareTimer);
        toast._shareTimer = window.setTimeout(function () {
            toast.hidden = true;
        }, 2600);
        return;
    }

    window.alert(message);
}