<?php /* Dipakai header marketplace dan halaman seller. Panggil satu kali per halaman. */ ?>
<script>
// Dropdown header (wishlist & akun): satu terbuka pada satu waktu
(function () {
    const menus = ['wishlist', 'account'].map(function (name) {
        const root = document.querySelector('[data-' + name + '-menu]');
        if (!root) return null;
        return {
            root: root,
            trigger: root.querySelector('[data-' + name + '-trigger]'),
            panel: root.querySelector('[data-' + name + '-dropdown]')
        };
    }).filter(Boolean);

    function setOpen(menu, open) {
        menu.panel.hidden = !open;
        menu.trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    menus.forEach(function (menu) {
        menu.trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            const willOpen = menu.panel.hidden;
            menus.forEach(function (m) { setOpen(m, false); });
            setOpen(menu, willOpen);
        });
    });

    document.addEventListener('click', function (e) {
        menus.forEach(function (m) { if (!m.root.contains(e.target)) setOpen(m, false); });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        menus.forEach(function (m) {
            if (!m.panel.hidden) { setOpen(m, false); m.trigger.focus(); }
        });
    });
})();
</script>

<script>
// Kunci form POST setelah kiriman pertama. Semua form di satu halaman memakai token CSRF
// yang sama, jadi kiriman kedua (klik dobel, Enter, atau form lain) pasti ditolak 403.
(function () {
    let sending = false;

    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented || e.target.method !== 'post') return; // misalnya konfirmasi dibatalkan

        if (sending) {
            e.preventDefault();
            return;
        }

        sending = true;
        if (e.submitter) e.submitter.disabled = true;
    });

    // Halaman yang dipulihkan lewat tombol Back masih terkunci dan memakai token lama
    window.addEventListener('pageshow', function (e) {
        if (e.persisted && sending) window.location.reload();
    });
})();
</script>
