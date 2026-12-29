// Form tambah dan edit produk seller. Pemeriksaan di sini hanya supaya pesannya cepat, server tetap yang menentukan.
(function () {
    const form = document.getElementById('mzListingForm');
    if (!form) return;

    const MAX_PHOTOS = 5;
    const MAX_BYTES = 2 * 1024 * 1024;
    const MAX_SIDE = 3000;
    const OUT_OF_DATE = 'This page is out of date. Please reload it and try again.';

    // Saat edit: kondisi, tipe, dan nama ukuran lama terkunci, dan foto tidak ikut dikirim
    const editing = form.hasAttribute('data-editing');

    const byId = (id) => document.getElementById(id);
    const message = byId('mzFormMessage');
    const publish = byId('mzPublish');
    const publishLabel = publish.textContent;
    const photoInput = byId('photos'); // null saat edit
    const sizeRows = byId('mzSizeRows');
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const csrfHeader = document.querySelector('meta[name="csrf-header"]').content;

    const photos = []; // { file, url }, urutannya sama dengan urutan simpan
    let checking = 0; // foto yang ukurannya masih dibaca
    let sending = false;

    const picked = (name) => (form.querySelector('[name="' + name + '"]:checked') || {}).value || '';

    // ---------- pesan ----------
    function showMessage(text) {
        message.textContent = text;
        message.hidden = text === '';
        if (text !== '') {
            message.scrollIntoView({ block: 'center' });
            message.focus({ preventScroll: true });
        }
    }

    function setError(id, text, fields) {
        const box = byId(id + 'Error');
        box.textContent = text;
        box.hidden = text === '';
        (fields || []).forEach(function (field) {
            field.classList.toggle('is-invalid', text !== '');
            field.setAttribute('aria-invalid', text !== '' ? 'true' : 'false');
        });
    }

    // ---------- foto ----------
    function readSize(url) {
        return new Promise(function (resolve, reject) {
            const img = new Image();
            img.onload = () => resolve([img.naturalWidth, img.naturalHeight]);
            img.onerror = reject;
            img.src = url;
        });
    }

    function drawPhotos() {
        document.querySelectorAll('.mz-photo-item').forEach((item) => item.remove());

        photos.forEach(function (photo, index) {
            const item = document.createElement('div');
            const img = document.createElement('img');
            const remove = document.createElement('button');
            item.className = 'mz-photo-item';
            img.src = photo.url;
            img.alt = 'Photo ' + (index + 1);
            remove.type = 'button';
            remove.textContent = '\u00d7';
            remove.setAttribute('aria-label', 'Remove photo ' + (index + 1));
            remove.addEventListener('click', function () {
                if (sending) return;
                URL.revokeObjectURL(photo.url);
                photos.splice(photos.indexOf(photo), 1);
                setError('photos', '');
                drawPhotos();
                photoInput.focus();
            });
            item.append(img, remove);
            if (index === 0) {
                const tag = document.createElement('span');
                tag.textContent = 'Main';
                item.append(tag);
            }
            byId('mzPhotoGrid').insertBefore(item, byId('mzPhotoAdd'));
        });

        byId('mzPhotoLeft').textContent = (MAX_PHOTOS - photos.length) + ' remaining';
        byId('mzPhotoAdd').hidden = photos.length >= MAX_PHOTOS;
    }

    if (photoInput) photoInput.addEventListener('change', async function () {
        const files = Array.from(photoInput.files);
        const problems = [];
        photoInput.value = ''; // supaya file yang sama bisa dipilih lagi
        if (sending) return;

        checking++;
        for (const file of files) {
            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                problems.push(file.name + ' is not a JPEG or PNG.');
                continue;
            }
            if (file.size > MAX_BYTES) {
                problems.push(file.name + ' is larger than 2 MB.');
                continue;
            }

            const url = URL.createObjectURL(file);
            let problem = '';
            try {
                const [width, height] = await readSize(url);
                if (width > MAX_SIDE || height > MAX_SIDE) problem = file.name + ' is larger than 3000 x 3000 pixels.';
            } catch (e) {
                problem = file.name + ' could not be read as an image.';
            }
            if (problem === '' && photos.length >= MAX_PHOTOS) problem = file.name + ' was not added. You can add up to 5 photos.';

            if (problem !== '') {
                URL.revokeObjectURL(url);
                problems.push(problem);
            } else {
                photos.push({ file: file, url: url });
            }
        }
        checking--;

        setError('photos', problems.join(' '));
        drawPhotos();
    });

    // ---------- tipe dan ukuran ----------
    function addSizeRow(focus) {
        const row = byId('mzSizeRow').content.firstElementChild.cloneNode(true);
        row.querySelector('[data-remove-size]').addEventListener('click', function () {
            if (sending) return;
            row.remove();
            if (sizeRows.children.length === 0) addSizeRow(false);
            byId('mzAddSize').focus();
        });
        sizeRows.append(row);
        if (focus) row.querySelector('[data-size]').focus();
    }

    function syncType() {
        const variant = form.querySelector('[name="product_type"][value="variant"]');
        const preloved = picked('product_condition') === 'preloved';
        if (preloved) form.querySelector('[name="product_type"][value="single"]').checked = true;
        variant.disabled = preloved;
        variant.closest('label').classList.toggle('is-disabled', preloved);

        const bySize = picked('product_type') === 'variant';
        byId('mzStockField').hidden = bySize;
        byId('mzSizeField').hidden = !bySize;
        if (bySize && sizeRows.children.length === 0) addSizeRow(false);
    }

    form.addEventListener('change', function (e) {
        if (e.target.type === 'radio') syncType();
    });
    byId('mzAddSize').addEventListener('click', () => addSizeRow(true));

    // ---------- kirim ----------
    const wholeNumber = (value) => /^(0|[1-9][0-9]{0,9})$/.test(value) && Number(value) <= 4294967295;

    /** Kembalikan data siap kirim, atau null kalau ada isian yang salah. */
    function collect() {
        const data = new FormData();
        const bad = [];
        const check = function (id, text, fields) {
            setError(id, text, fields);
            if (text !== '') bad.push(fields[0]);
        };
        const value = (id) => byId(id).value.trim();
        const type = picked('product_type');

        if (!editing) {
            const conditions = Array.from(form.querySelectorAll('[name="product_condition"]'));
            check('photos', photos.length === 0 ? 'Add at least 1 photo.' : '', [photoInput]);
            check('product_condition', picked('product_condition') === '' ? 'Choose a condition.' : '', conditions);
            photos.forEach((photo) => data.append('images[]', photo.file, photo.file.name));
            data.append('product_condition', picked('product_condition'));
            data.append('product_type', type);
        }

        check('category_id', value('category_id') === '' ? 'Choose a category.' : '', [byId('category_id')]);
        check('name', value('name') === '' ? 'Enter a title.' : '', [byId('name')]);
        check('price', !/^[0-9]{1,10}(\.[0-9]{1,2})?$/.test(value('price')) || Number(value('price')) <= 0
            ? 'Enter a price above 0, for example 15.50.' : '', [byId('price')]);

        ['category_id', 'name', 'description', 'price'].forEach((id) => data.append(id, value(id)));

        if (type === 'single') {
            check('stock', wholeNumber(value('stock')) ? '' : 'Enter a whole number, 0 or more.', [byId('stock')]);
            data.append('stock', value('stock'));
        } else {
            const seen = new Set();
            const problems = new Set();
            const wrong = [];
            Array.from(sizeRows.children).forEach(function (row, index) {
                const size = row.querySelector('[data-size]');
                const quantity = row.querySelector('[data-quantity]');
                const variantId = row.dataset.variantId; // hanya ada di ukuran lama
                const key = size.value.trim().toUpperCase();
                let sizeText = '';
                if (!variantId && key === '') sizeText = 'Enter a name for every size.';
                else if (!variantId && seen.has(key)) sizeText = 'Each size can only be listed once.';
                const quantityText = wholeNumber(quantity.value.trim()) ? '' : 'Quantity must be a whole number, 0 or more.';
                seen.add(key);
                [[size, sizeText], [quantity, quantityText]].forEach(function ([field, text]) {
                    field.classList.toggle('is-invalid', text !== '');
                    field.setAttribute('aria-invalid', text !== '' ? 'true' : 'false');
                    if (text !== '') { problems.add(text); wrong.push(field); }
                });
                if (variantId) data.append('variants[' + index + '][id]', variantId);
                else data.append('variants[' + index + '][size]', size.value.trim());
                data.append('variants[' + index + '][quantity]', quantity.value.trim());
            });
            setError('sizes', Array.from(problems).join(' '));
            if (wrong.length) bad.push(wrong[0]);
        }

        if (bad.length) {
            bad[0].focus();
            return null;
        }

        return data;
    }

    function setSending(on) {
        sending = on;
        publish.disabled = on;
        publish.textContent = on ? publish.dataset.busy : publishLabel;
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (sending) return;
        showMessage('');
        if (checking > 0) {
            showMessage('Your photos are still being checked. Please try again in a moment.');
            return;
        }

        const data = collect();
        if (!data) return;

        setSending(true);
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { [csrfHeader]: csrfToken.content, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                credentials: 'same-origin',
                body: data
            });
            const result = await response.json().catch(() => ({}));

            // Simpan token baru sebelum mengecek hasil, karena token tetap berganti walaupun ditolak
            if (result.csrfHash) csrfToken.content = result.csrfHash;

            if (response.ok && result.success) {
                window.location.href = form.dataset.doneUrl; // tombol tetap terkunci sampai pindah halaman
                return;
            }

            if (response.status === 401) throw new Error('You have been signed out. Please sign in again to save this listing.');
            // 403 dari filter CSRF tidak punya "success", 403 dari filter seller punya pesan sendiri
            if (response.status === 403 && result.success !== false) throw new Error(OUT_OF_DATE);
            throw new Error(result.message || 'Your listing could not be saved. Please try again.');
        } catch (error) {
            setSending(false);
            showMessage(error instanceof TypeError ? 'Could not reach the server. Check your connection and try again.' : error.message);
        }
    });

    // Dibuka lagi lewat tombol Back setelah tersimpan: muat ulang supaya tidak terkirim dua kali
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload();
    });

    syncType();
})();
