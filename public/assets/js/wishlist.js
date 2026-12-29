// Token CSRF berganti tiap POST, jadi permintaan dikirim bergiliran.
let wishlistQueue = Promise.resolve();

document.addEventListener('click', async function (event) {

    const button = event.target.closest('[data-wishlist-toggle]');

    if (!button || button.disabled) return;

    const productCard = button.closest('[data-product-id]');
    const productId = button.dataset.productId
        || productCard?.dataset.productId;

    const url = button.dataset.wishlistUrl;

    if (!productId || !url) return;

    button.disabled = true;

    const previous = wishlistQueue;
    let release;
    wishlistQueue = new Promise(resolve => { release = resolve; });

    try {
        await previous;

        const headers = {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        };

        const csrfHeader = document.querySelector(
            'meta[name="csrf-header"]'
        );

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (csrfHeader && csrfToken) {
            headers[csrfHeader.content] = csrfToken.content;
        }

        const response = await fetch(url, {
            method: 'POST',
            headers: headers,
            credentials: 'same-origin',
            body: new URLSearchParams({
                product_id: productId
            })
        });

        const result = await response.json().catch(() => ({}));

        // Simpan token baru sebelum mengecek hasil, karena token tetap berganti walaupun aksinya ditolak
        if (result.csrfHash && csrfToken) {
            csrfToken.content = result.csrfHash;
        }

        if (response.status === 401) {
            const loginBase = url.replace(/wishlist\/toggle.*$/, 'login');
            const here = location.pathname + location.search;
            window.location.href = result.loginUrl
                || (loginBase + '?redirect=' + encodeURIComponent(here));
            return;
        }

        // Ditolak filter CSRF, misalnya token sudah berganti di tab lain
        if (response.status === 403) {
            throw new Error('This page is out of date. Please reload it and try again.');
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Wishlist gagal diperbarui.');
        }

        // Update icon love
        const icon = button.querySelector('ion-icon');

        if (icon) {
            icon.setAttribute(
                'name',
                result.wishlisted ? 'heart' : 'heart-outline'
            );
        }

        button.classList.toggle('is-active', result.wishlisted);

        button.setAttribute(
            'aria-pressed',
            result.wishlisted ? 'true' : 'false'
        );

        // Update jumlah wishlist di header
        const countElement = document.querySelector(
            '[data-wishlist-count]'
        );

        if (countElement) {
            countElement.textContent = result.count;
            countElement.hidden = result.count <= 0;
        }

    } catch (error) {
        console.error('Wishlist error:', error);
        alert(error.message || 'Terjadi kesalahan.');
    } finally {
        release();
        button.disabled = false;
    }

});