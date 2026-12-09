/* =========================================
   MUAZAGO - CATALOG (filter, cari, urutkan, load more)
   Semua produk sudah dirender server; skrip ini menyaringnya di browser.
   Kartu: [data-catalog-product] dengan data-product-name / -category / -price / -rating
========================================= */

(function () {
    'use strict';

    const grid = document.querySelector('[data-catalog-grid]');
    if (!grid) return;

    const PAGE_SIZE = 12;

    const form = document.querySelector('[data-catalog-form]');
    const searchInput = document.querySelector('[data-catalog-search]');
    const categorySelect = document.querySelector('[data-catalog-category]');
    const minInput = document.querySelector('[data-catalog-min]');
    const maxInput = document.querySelector('[data-catalog-max]');
    const sortSelect = document.querySelector('[data-catalog-sort]');
    const countEl = document.querySelector('[data-catalog-count]');
    const emptyEl = document.querySelector('[data-catalog-empty]');
    const moreButton = document.querySelector('[data-catalog-load-more]');

    // urutan asli dari server = "Newest first"
    const cards = Array.from(grid.querySelectorAll('[data-catalog-product]'));
    const originalIndex = new Map(cards.map((card, index) => [card, index]));

    let visibleLimit = PAGE_SIZE;

    const num = (value) => {
        const parsed = parseFloat(value);
        return Number.isFinite(parsed) ? parsed : null;
    };

    function matches(card) {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const category = categorySelect ? categorySelect.value : '';
        const min = minInput ? num(minInput.value) : null;
        const max = maxInput ? num(maxInput.value) : null;

        const name = (card.dataset.productName || '').toLowerCase();
        const cardCategory = card.dataset.productCategory || '';
        const price = num(card.dataset.productPrice) || 0;

        if (keyword && !(name.includes(keyword) || cardCategory.replace(/-/g, ' ').includes(keyword))) return false;
        if (category && cardCategory !== category) return false;
        if (min !== null && price < min) return false;
        if (max !== null && price > max) return false;

        return true;
    }

    function sortCards(list) {
        const mode = sortSelect ? sortSelect.value : 'newest';
        const price = (card) => num(card.dataset.productPrice) || 0;
        const rating = (card) => num(card.dataset.productRating) || 0;

        return list.slice().sort((a, b) => {
            if (mode === 'price-low') return price(a) - price(b) || originalIndex.get(a) - originalIndex.get(b);
            if (mode === 'price-high') return price(b) - price(a) || originalIndex.get(a) - originalIndex.get(b);
            if (mode === 'rating') return rating(b) - rating(a) || originalIndex.get(a) - originalIndex.get(b);
            return originalIndex.get(a) - originalIndex.get(b);
        });
    }

    function render() {
        const matched = sortCards(cards.filter(matches));
        const matchedSet = new Set(matched);

        // susun ulang DOM sesuai urutan, yang tidak cocok disembunyikan
        matched.forEach((card) => grid.appendChild(card));

        cards.forEach((card) => {
            if (!matchedSet.has(card)) card.style.display = 'none';
        });

        matched.forEach((card, index) => {
            card.style.display = index < visibleLimit ? '' : 'none';
        });

        if (countEl) countEl.textContent = String(matched.length);
        if (emptyEl) emptyEl.hidden = matched.length > 0;
        if (moreButton) moreButton.hidden = matched.length <= visibleLimit;
    }

    function syncUrl() {
        const params = new URLSearchParams();
        if (searchInput && searchInput.value.trim()) params.set('q', searchInput.value.trim());
        if (categorySelect && categorySelect.value) params.set('category', categorySelect.value);

        const query = params.toString();
        history.replaceState(null, '', window.location.pathname + (query ? '?' + query : ''));
    }

    function update(resetPage) {
        if (resetPage) visibleLimit = PAGE_SIZE;
        render();
    }

    if (form) {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            update(true);
            syncUrl();
        });

        form.addEventListener('reset', () => {
            // nilai form baru kembali ke awal setelah event reset selesai
            setTimeout(() => {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                update(true);
                syncUrl();
            }, 0);
        });
    }

    [searchInput, minInput, maxInput].forEach((input) => {
        if (input) input.addEventListener('input', () => update(true));
    });

    if (categorySelect) categorySelect.addEventListener('change', () => { update(true); syncUrl(); });
    if (sortSelect) sortSelect.addEventListener('change', () => update(true));

    if (moreButton) {
        moreButton.addEventListener('click', () => {
            visibleLimit += PAGE_SIZE;
            render();
        });
    }

    render();
})();