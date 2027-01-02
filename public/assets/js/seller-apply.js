// Form pendaftaran seller. Memakai sellerPost() dari seller-listings.js, jadi file itu harus dimuat lebih dulu.
// Pemeriksaan di sini hanya supaya pesannya cepat, server tetap yang menentukan.
(function () {
    const form = document.getElementById('mzApplyForm');
    if (!form) return;

    const message = document.getElementById('mzFormMessage');
    const send = document.getElementById('mzApplySend');
    const sendLabel = send.textContent;
    const names = ['store_name', 'store_username', 'country', 'description'];
    let sending = false;

    // Dihitung per karakter seperti mb_strlen di server, supaya emoji tidak dihitung dua
    const count = (text) => Array.from(text).length;

    const checks = {
        store_name: (v) => (count(v) < 2 || count(v) > 100 ? 'Enter a shop name of 2 to 100 characters.' : ''),
        store_username: (v) => (/^[a-z0-9](?:[a-z0-9-]{0,98}[a-z0-9])?$/.test(v.toLowerCase()) ? '' : 'Use letters, numbers, and hyphens. It cannot start or end with a hyphen.'),
        country: (v) => (v === '' ? 'Select a country.' : ''),
        description: (v) => (count(v) > 500 ? 'Keep the description under 500 characters. It has ' + count(v) + ' now.' : '')
    };

    function setError(name, text) {
        const box = document.getElementById(name + 'Error');
        const field = form.elements[name];
        box.textContent = text;
        box.hidden = text === '';
        field.classList.toggle('is-invalid', text !== '');
        field.setAttribute('aria-invalid', text !== '' ? 'true' : 'false');
    }

    names.forEach(function (name) {
        form.elements[name].addEventListener('input', () => setError(name, ''));
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (sending) return;

        message.hidden = true;
        const wrong = names.filter(function (name) {
            const text = checks[name](form.elements[name].value.trim());
            setError(name, text);
            return text !== '';
        });
        if (wrong.length > 0) {
            form.elements[wrong[0]].focus();
            return;
        }

        const data = new FormData();
        names.forEach((name) => data.append(name, form.elements[name].value));

        sending = true;
        send.disabled = true;
        send.textContent = 'Sending...';

        try {
            await sellerPost(form.action, data);
            window.location.reload(); // status terbaru dari server. Tombol tetap terkunci
        } catch (error) {
            sending = false;
            send.disabled = false;
            send.textContent = sendLabel;

            const field = (error.data || {}).field;
            if (names.includes(field)) {
                setError(field, error.message);
                form.elements[field].focus();
                return;
            }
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
