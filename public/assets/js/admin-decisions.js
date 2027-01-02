// Tombol keputusan admin: setujui, tolak, aktifkan, dan nonaktifkan toko. Memakai sellerPost() dari seller-listings.js, jadi file itu harus dimuat lebih dulu.
(function () {
    const box = document.getElementById('mzDecision');
    if (!box) return;

    const message = document.getElementById('mzFormMessage');
    const reason = document.getElementById('reason');
    const reasonError = document.getElementById('reasonError');
    const buttons = box.querySelectorAll('button');
    let sending = false;

    function setReasonError(text) {
        if (!reason) return; // hanya ada di form tolak
        reasonError.textContent = text;
        reasonError.hidden = text === '';
        reason.classList.toggle('is-invalid', text !== '');
        reason.setAttribute('aria-invalid', text !== '' ? 'true' : 'false');
    }

    if (reason) reason.addEventListener('input', () => setReasonError(''));

    box.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (sending) return;

        const form = e.target;
        const button = form.querySelector('button');
        const data = new FormData();
        setReasonError('');

        if (form.elements.is_active) data.append('is_active', form.elements.is_active.value);
        if (reason && form.contains(reason)) {
            const text = reason.value.trim();
            const length = Array.from(text).length; // dihitung per karakter seperti mb_strlen di server
            if (length === 0 || length > 2000) {
                setReasonError(length === 0 ? 'Enter a reason for the applicant.' : 'Keep the reason under 2000 characters.');
                reason.focus();
                return;
            }
            data.append('reason', text);
        }
        if (!window.confirm(form.dataset.confirm)) return;

        const label = button.textContent;
        sending = true;
        message.hidden = true;
        buttons.forEach((item) => { item.disabled = true; });
        button.textContent = 'Saving...';

        try {
            await sellerPost(form.action, data);
            history.scrollRestoration = 'manual'; // mulai dari atas, tempat pesan sukses tampil
            window.location.reload(); // status dan riwayat terbaru dari server. Tombol tetap terkunci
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
