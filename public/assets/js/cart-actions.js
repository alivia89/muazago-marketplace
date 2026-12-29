/* =========================================
   MUAZAGO - ADD TO CART / BUY NOW (bersama)
   Tombol cukup diberi:
     data-cart-action="add" | "buy"
     data-product-id="123"  data-product-name="Nama produk"
   Konfigurasi URL dibaca dari window.MZ (dicetak di components/header.php).
========================================= */

(function () {
    'use strict';

    const cfg = window.MZ || {};
    let root = null;
    let current = null; // { productId, name, action, variants }

    const $ = (selector, scope) => (scope || document).querySelector(selector);

    // ---------- CSRF (satu sumber dengan wishlist.js: meta di <head>) ----------
    const csrfMeta = () => ({
        header: document.querySelector('meta[name="csrf-header"]'),
        token: document.querySelector('meta[name="csrf-token"]')
    });

    // Token berganti tiap POST, jadi permintaan bergiliran dalam satu antrean dengan wishlist.js.
    if (typeof wishlistQueue === 'undefined') window.wishlistQueue = Promise.resolve();

    async function request(url, options) {
        const previous = wishlistQueue;
        let release;
        wishlistQueue = new Promise((resolve) => { release = resolve; });

        let response;
        let data;

        try {
            await previous;

            const meta = csrfMeta();
            const headers = Object.assign({
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }, options.headers || {});

            if (options.method === 'POST') {
                headers['Content-Type'] = 'application/x-www-form-urlencoded; charset=UTF-8';
                if (meta.header && meta.token) headers[meta.header.content] = meta.token.content;
            }

            response = await fetch(url, Object.assign({ credentials: 'same-origin' }, options, { headers }));
            data = await response.json().catch(() => ({}));

            if (data.csrfHash && meta.token) meta.token.content = data.csrfHash;
        } finally {
            release();
        }

        if (response.status === 401 && data.loginUrl) {
            window.location.href = data.loginUrl;
            return new Promise(() => {});
        }

        // Ditolak filter CSRF, misalnya token sudah berganti di tab lain
        if (response.status === 403) {
            throw new Error('This page is out of date. Please reload it and try again.');
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong. Please try again.');
        }

        return data;
    }

    const post = (url, values) => request(url, { method: 'POST', body: new URLSearchParams(values).toString() });

    // ---------- UI kecil ----------
    function toast(message) {
        let el = $('.mz-cm-toast');
        if (!el) {
            el = document.createElement('div');
            el.className = 'mz-cm-toast';
            el.setAttribute('role', 'status');
            document.body.appendChild(el);
        }
        el.textContent = message;
        el.classList.add('is-visible');
        clearTimeout(el._timer);
        el._timer = setTimeout(() => el.classList.remove('is-visible'), 3200);
    }

    function setBadge(count) {
        document.querySelectorAll('[data-cart-count]').forEach((el) => {
            el.textContent = count;
            el.hidden = count <= 0;
        });
    }

    function goToLogin() {
        window.location.href = (cfg.loginUrl || '/login') + '?redirect=' +
            encodeURIComponent(window.location.pathname + window.location.search);
    }

    // ---------- Modal ----------
    function ensureModals() {
        if (root) return;

        root = document.createElement('div');
        root.innerHTML = `
            <div class="mz-cm" id="mzCmVariant" hidden>
                <button type="button" class="mz-cm-backdrop" data-cm-close aria-label="Close"></button>
                <div class="mz-cm-card" role="dialog" aria-modal="true" aria-labelledby="mzCmVariantTitle">
                    <button type="button" class="mz-cm-x" data-cm-close aria-label="Close"><ion-icon name="close-outline"></ion-icon></button>
                    <h2 id="mzCmVariantTitle">Select variant</h2>
                    <p class="mz-cm-sub" data-cm-name></p>
                    <div class="mz-cm-options" data-cm-options></div>
                    <label class="mz-cm-qty-label" for="mzCmQty">Quantity</label>
                    <div class="mz-cm-qty">
                        <button type="button" data-cm-minus aria-label="Decrease quantity">&minus;</button>
                        <input type="number" id="mzCmQty" min="1" value="1" inputmode="numeric" data-cm-qty>
                        <button type="button" data-cm-plus aria-label="Increase quantity">+</button>
                    </div>
                    <p class="mz-cm-error" data-cm-error hidden></p>
                    <div class="mz-cm-actions">
                        <button type="button" class="mz-cm-secondary" data-cm-close>Cancel</button>
                        <button type="button" class="mz-cm-primary" data-cm-confirm>Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="mz-cm" id="mzCmAdded" hidden>
                <button type="button" class="mz-cm-backdrop" data-cm-close aria-label="Close"></button>
                <div class="mz-cm-card mz-cm-center" role="dialog" aria-modal="true" aria-labelledby="mzCmAddedTitle">
                    <button type="button" class="mz-cm-x" data-cm-close aria-label="Close"><ion-icon name="close-outline"></ion-icon></button>
                    <div class="mz-cm-check"><ion-icon name="checkmark-outline"></ion-icon></div>
                    <h2 id="mzCmAddedTitle">Added to Cart!</h2>
                    <p class="mz-cm-sub"><span data-cm-added-name></span> has been added to your shopping bag.</p>
                    <div class="mz-cm-actions">
                        <button type="button" class="mz-cm-secondary" data-cm-close>Continue Shopping</button>
                        <a class="mz-cm-primary" href="${cfg.cartUrl || '/cart'}"><ion-icon name="bag-handle-outline"></ion-icon> View Cart</a>
                    </div>
                </div>
            </div>`;

        document.body.appendChild(root);
    }

    const open = (id) => { ensureModals(); $('#' + id).hidden = false; document.body.classList.add('mz-cm-lock'); };
    const closeAll = () => {
        if (!root) return;
        root.querySelectorAll('.mz-cm').forEach((m) => { m.hidden = true; });
        document.body.classList.remove('mz-cm-lock');
    };

    function selectedOption() {
        return root.querySelector('input[name="mz_cm_variant"]:checked');
    }

    function syncQuantity() {
        const option = selectedOption();
        const input = $('[data-cm-qty]', root);
        const max = option ? Math.max(1, Number(option.dataset.stock)) : 1;
        input.max = String(max);
        input.value = String(Math.min(Math.max(1, Number(input.value) || 1), max));
    }

    function openPicker(state) {
        ensureModals();
        current = state;

        $('[data-cm-name]', root).textContent = state.name;
        $('[data-cm-error]', root).hidden = true;
        $('[data-cm-qty]', root).value = '1';
        $('[data-cm-confirm]', root).textContent = state.action === 'buy' ? 'Buy Now' : 'Add to Cart';

        const list = $('[data-cm-options]', root);
        list.replaceChildren();

        const available = state.variants.filter((v) => v.quantity > 0);

        if (available.length === 0) {
            const p = document.createElement('p');
            p.className = 'mz-cm-empty';
            p.textContent = 'There are currently no available sizes for this product.';
            list.appendChild(p);
            $('[data-cm-confirm]', root).disabled = true;
        } else {
            state.variants.forEach((variant) => {
                const label = document.createElement('label');
                label.className = 'mz-cm-option';

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'mz_cm_variant';
                input.value = String(variant.id);
                input.dataset.stock = String(variant.quantity);
                input.disabled = variant.quantity <= 0;

                const size = document.createElement('strong');
                size.textContent = variant.size || 'One Size';

                const stock = document.createElement('small');
                stock.textContent = variant.quantity > 0 ? variant.quantity + ' available' : 'Out of stock';

                label.append(input, size, stock);
                list.appendChild(label);
            });

            list.querySelector('input:not(:disabled)').checked = true;
            $('[data-cm-confirm]', root).disabled = false;
            syncQuantity();
        }

        open('mzCmVariant');
    }

    function showAdded(name) {
        ensureModals();
        $('[data-cm-added-name]', root).textContent = '"' + name + '"';
        closeAll();
        open('mzCmAdded');
    }

    // ---------- Aksi ----------
    async function perform(action, productId, variantId, quantity, name) {
        if (!cfg.loggedIn) {
            goToLogin();
            return;
        }

        const values = { product_id: productId, quantity: quantity };
        if (variantId) values.variant_id = variantId;

        if (action === 'buy') {
            const result = await post(cfg.buyNowUrl, values);
            window.location.href = result.redirect;
            return;
        }

        const result = await post(cfg.cartAddUrl, values);
        setBadge(result.count);
        showAdded(name);
    }

    async function start(button) {
        const action = button.dataset.cartAction === 'buy' ? 'buy' : 'add';
        const card = button.closest('[data-product-id]');
        const productId = Number(button.dataset.productId || (card && card.dataset.productId) || 0);
        const name = button.dataset.productName || 'This product';

        if (!productId) return;

        if (!cfg.loggedIn) {
            goToLogin();
            return;
        }

        button.disabled = true;

        try {
            const data = await request(cfg.variantsUrl + '/' + productId + '/variants', { method: 'GET' });
            const variants = data.variants || [];

            if (variants.length === 0) {
                await perform(action, productId, null, 1, name); // produk tanpa ukuran: langsung
            } else {
                openPicker({ productId, name, action, variants });
            }
        } catch (error) {
            toast(error.message);
        } finally {
            button.disabled = false;
        }
    }

    // ---------- Event ----------
    document.addEventListener('click', async (event) => {
        const trigger = event.target.closest('[data-cart-action]');
        if (trigger) {
            event.preventDefault();
            start(trigger);
            return;
        }

        if (!root) return;

        if (event.target.closest('[data-cm-close]')) {
            closeAll();
            return;
        }

        if (event.target.closest('[data-cm-minus]')) {
            const input = $('[data-cm-qty]', root);
            input.value = String(Math.max(1, Number(input.value || 1) - 1));
            return;
        }

        if (event.target.closest('[data-cm-plus]')) {
            const input = $('[data-cm-qty]', root);
            input.value = String(Math.min(Number(input.max || 1), Number(input.value || 1) + 1));
            return;
        }

        const confirm = event.target.closest('[data-cm-confirm]');
        if (confirm) {
            const option = selectedOption();
            const quantity = Number($('[data-cm-qty]', root).value || 1);
            const error = $('[data-cm-error]', root);

            if (!option) {
                error.textContent = 'Please choose an available size.';
                error.hidden = false;
                return;
            }

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > Number(option.dataset.stock)) {
                error.textContent = 'Quantity exceeds the available stock.';
                error.hidden = false;
                return;
            }

            confirm.disabled = true;
            error.hidden = true;

            try {
                await perform(current.action, current.productId, Number(option.value), quantity, current.name);
            } catch (err) {
                error.textContent = err.message;
                error.hidden = false;
            } finally {
                confirm.disabled = false;
            }
        }
    });

    document.addEventListener('change', (event) => {
        if (root && event.target.matches('input[name="mz_cm_variant"]')) syncQuantity();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeAll();
    });

    // Dipakai halaman detail produk (pemilihan ukuran & jumlah ada di halaman itu sendiri)
    window.MuazaCart = { perform: perform, toast: toast };
})();
