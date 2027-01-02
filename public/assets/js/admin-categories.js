// Halaman kategori admin. Memakai sellerPost() dari seller-listings.js, jadi file itu harus dimuat lebih dulu.
(function () {
    const box = document.getElementById('mzCategories');
    if (!box) return;

    const message = document.getElementById('mzFormMessage');
    let sending = false;

    function setError(form, text) {
        const input = form.elements.name;
        const error = form.querySelector('.mz-field-error');
        error.textContent = text;
        error.hidden = text === '';
        input.classList.toggle('is-invalid', text !== '');
        input.setAttribute('aria-invalid', text !== '' ? 'true' : 'false');
        if (text !== '') input.focus();
    }

    // Satu baris dalam mode ganti nama pada satu waktu
    function setEditing(row, open) {
        box.querySelectorAll('tr.is-editing').forEach((item) => { toggle(item, false); });
        if (open) toggle(row, true);
    }

    function toggle(row, open) {
        const form = row.querySelector('form[data-rename]');
        row.classList.toggle('is-editing', open);
        row.querySelector('[data-view]').hidden = open;
        row.querySelector('.mz-listing-actions').hidden = open;
        form.hidden = !open;
        form.reset();
        setError(form, '');
        if (open) form.elements.name.select();
    }

    box.addEventListener('input', function (e) {
        if (e.target.name === 'name') setError(e.target.form, '');
    });

    box.addEventListener('keydown', function (e) {
        const row = e.target.closest('tr.is-editing');
        if (e.key !== 'Escape' || !row || sending) return;
        setEditing(row, false);
        row.querySelector('[data-edit]').focus();
    });

    box.addEventListener('click', function (e) {
        const button = e.target.closest('button[data-edit], button[data-cancel], button[data-delete]');
        if (!button || sending) return;
        const row = button.closest('tr');

        if (button.hasAttribute('data-delete')) {
            if (window.confirm('Delete "' + button.dataset.delete + '"? This cannot be undone.')) send(button.dataset.url, new FormData(), button, null);
            return;
        }
        setEditing(row, button.hasAttribute('data-edit'));
        if (button.hasAttribute('data-cancel')) row.querySelector('[data-edit]').focus();
    });

    box.addEventListener('submit', function (e) {
        e.preventDefault();
        if (sending) return;

        const form = e.target;
        const name = form.elements.name.value.trim();
        if (name === '') {
            setError(form, 'Enter a category name.');
            return;
        }
        setError(form, '');
        const data = new FormData();
        data.append('name', name);
        send(form.action, data, form.querySelector('button[type="submit"]'), form);
    });

    // form null untuk hapus: pesannya tampil di atas daftar, bukan di isian
    async function send(url, data, button, form) {
        const buttons = box.querySelectorAll('button');
        const label = button.textContent;
        sending = true;
        message.hidden = true;
        buttons.forEach((item) => { item.disabled = true; });
        button.textContent = form ? 'Saving...' : 'Deleting...';

        try {
            await sellerPost(url, data);
            history.scrollRestoration = 'manual'; // mulai dari atas, tempat pesan sukses tampil
            window.location.reload(); // tombol tetap terkunci
        } catch (error) {
            sending = false;
            buttons.forEach((item) => { item.disabled = false; });
            button.textContent = label;
            if (form) {
                setError(form, error.message);
                return;
            }
            message.textContent = error.message;
            message.hidden = false;
            message.scrollIntoView({ block: 'center' });
            message.focus({ preventScroll: true });
        }
    }

    // Halaman yang dipulihkan lewat tombol Back bisa memuat daftar dan token lama
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload();
    });
})();
