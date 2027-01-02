// Halaman Listings seller: kiriman ke server, tombol di daftar produk, lalu form tambah dan edit.

/**
 * Kirim POST ke server. Kembalikan isi balasan, atau lempar Error yang pesannya siap ditampilkan.
 * Token CSRF berganti tiap POST, jadi panggil bergiliran: tiap bagian di bawah mengunci tombolnya selama menunggu.
 */
async function sellerPost(url, data) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const csrfHeader = document.querySelector('meta[name="csrf-header"]');
    let response;
    try {
        response = await fetch(url, {
            method: 'POST',
            headers: { [csrfHeader.content]: csrfToken.content, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
            credentials: 'same-origin',
            body: data
        });
    } catch (e) {
        throw new Error('Could not reach the server. Check your connection and try again.');
    }
    const result = await response.json().catch(() => ({}));

    // Simpan token baru sebelum mengecek hasil, karena token tetap berganti walaupun ditolak
    if (result.csrfHash) csrfToken.content = result.csrfHash;
    if (response.ok && result.success) return result;

    let text = result.message || 'Your listing could not be saved. Please try again.';
    if (response.status === 401) text = 'You have been signed out. Please sign in again to continue.';
    // 403 dari filter CSRF tidak punya "success", 403 dari filter seller punya pesan sendiri
    else if (response.status === 403 && result.success !== false) text = 'This page is out of date. Please reload it and try again.';

    const error = new Error(text);
    error.data = result.data;
    throw error;
}

// Daftar produk: aktifkan, nonaktifkan, dan hapus
(function () {
    const table = document.getElementById('mzListingTable');
    if (!table) return;

    const message = document.getElementById('mzListMessage');
    const buttons = table.querySelectorAll('button[data-url]');
    let sending = false;

    table.addEventListener('click', async function (e) {
        const button = e.target.closest('button[data-url]');
        if (!button || sending) return;

        const data = new FormData();
        if (button.hasAttribute('data-active')) {
            data.append('is_active', button.dataset.active);
        } else if (!window.confirm('Delete "' + button.dataset.delete + '"? This cannot be undone.')) {
            return;
        }

        const label = button.textContent;
        sending = true;
        message.hidden = true;
        buttons.forEach((item) => { item.disabled = true; });
        button.textContent = button.dataset.busy;

        try {
            await sellerPost(button.dataset.url, data);
            window.location.reload(); // angka tab, status, dan pesan sukses dari server. Tombol tetap terkunci
        } catch (error) {
            sending = false;
            buttons.forEach((item) => { item.disabled = false; });
            button.textContent = label;
            message.textContent = error.message;
            message.hidden = false;
            message.scrollIntoView({ block: 'center' });
            message.focus({ preventScroll: true });
        }
    });

    // Halaman yang dipulihkan lewat tombol Back bisa memuat status dan token lama
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload();
    });
})();

// Form tambah dan edit produk seller. Pemeriksaan di sini hanya supaya pesannya cepat, server tetap yang menentukan.
(function () {
    const form = document.getElementById('mzListingForm');
    if (!form) return;

    const MAX_PHOTOS = 5;
    const MAX_BYTES = 2 * 1024 * 1024;
    const MAX_SIDE = 3000;

    // Saat edit: kondisi, tipe, dan nama ukuran lama terkunci.
    // Foto langsung disimpan lewat seller/products/{id}/images, jadi tidak ikut dikirim tombol Save changes
    const editing = form.hasAttribute('data-editing');

    const byId = (id) => document.getElementById(id);
    const message = byId('mzFormMessage');
    const publish = byId('mzPublish');
    const publishLabel = publish.textContent;
    const photoInput = byId('photos');
    const sizeRows = byId('mzSizeRows');

    const photos = []; // { file, url } saat tambah, { id, url } saat edit. Urutannya sama dengan urutan simpan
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
            remove.disabled = editing && sending;
            remove.addEventListener('click', function () {
                if (sending) return;
                if (editing) {
                    removeSaved(photo, index);
                    return;
                }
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

    /** Edit: ganti daftar foto dengan yang benar-benar ada di server. */
    function useSaved(data) {
        if (!data || !Array.isArray(data.images)) return;
        const saved = data.images.map((image) => ({
            id: image.id,
            url: new URL(image.image_url.replace(/^\/+/, ''), form.dataset.baseUrl).href
        }));
        photos.splice(0, photos.length, ...saved);
    }

    /** Edit: kunci form selama foto diproses, supaya token CSRF tidak dipakai dua kiriman sekaligus. */
    function setPhotoBusy(on, label) {
        sending = on;
        publish.disabled = on;
        photoInput.disabled = on;
        byId('mzPhotoLabel').textContent = on ? label : 'Add photos';
        drawPhotos();
        if (on) return;
        // Fokus hilang saat tombolnya dikunci atau digambar ulang
        if (!byId('mzPhotoAdd').hidden) photoInput.focus({ preventScroll: true });
        else form.querySelector('.mz-photo-item:nth-of-type(' + photos.length + ') button').focus({ preventScroll: true });
    }

    async function removeSaved(photo, index) {
        byId('photosStatus').textContent = '';
        setError('photos', '');
        if (photos.length < 2) {
            setError('photos', 'A listing needs at least 1 photo. Add another photo before removing this one.');
            return;
        }
        if (!window.confirm('Remove this photo? This cannot be undone.' + (index === 0 ? ' The next photo will become your main photo.' : ''))) return;

        setPhotoBusy(true, 'Removing...');
        let problem = '';
        try {
            useSaved((await sellerPost(form.action + '/images/' + photo.id + '/delete', new FormData())).data);
            byId('photosStatus').textContent = 'Photo removed.';
        } catch (error) {
            useSaved(error.data);
            problem = error.message;
        }
        setPhotoBusy(false);
        setError('photos', problem);
    }

    /** Kembalikan pesan gagal, atau teks kosong kalau tersimpan. */
    async function uploadPhotos(added) {
        const data = new FormData();
        added.forEach((photo) => data.append('images[]', photo.file, photo.file.name));
        try {
            useSaved((await sellerPost(form.action + '/images', data)).data);
            byId('photosStatus').textContent = added.length === 1 ? 'Photo added.' : added.length + ' photos added.';
            return '';
        } catch (error) {
            useSaved(error.data);
            return error.message;
        } finally {
            added.forEach((photo) => URL.revokeObjectURL(photo.url));
        }
    }

    photoInput.addEventListener('change', async function () {
        const files = Array.from(photoInput.files);
        const problems = [];
        photoInput.value = ''; // supaya file yang sama bisa dipilih lagi
        if (sending || files.length === 0) return;

        const added = editing ? [] : photos;
        const total = () => (editing ? photos.length + added.length : photos.length);
        byId('photosStatus').textContent = '';
        if (editing) {
            setError('photos', '');
            setPhotoBusy(true, 'Uploading...');
        }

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
            if (problem === '' && total() >= MAX_PHOTOS) problem = file.name + ' was not added. You can add up to 5 photos.';

            if (problem !== '') {
                URL.revokeObjectURL(url);
                problems.push(problem);
            } else {
                added.push({ file: file, url: url });
            }
        }
        checking--;

        if (editing) {
            const failed = added.length ? await uploadPhotos(added) : '';
            if (failed !== '') problems.push(failed);
            setPhotoBusy(false);
        } else {
            drawPhotos();
        }
        setError('photos', problems.join(' '));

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
            await sellerPost(form.action, data);
            window.location.href = form.dataset.doneUrl; // tombol tetap terkunci sampai pindah halaman
        } catch (error) {
            setSending(false);
            showMessage(error.message);
        }
    });

    // Dibuka lagi lewat tombol Back setelah tersimpan: muat ulang supaya tidak terkirim dua kali
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload();
    });

    if (editing) {
        form.querySelectorAll('.mz-photo-item').forEach(function (item) {
            photos.push({ id: item.dataset.imageId, url: item.querySelector('img').src });
        });
        drawPhotos();
    }
    syncType();
})();
