/* Kedai.ku / PesanMenu — JS ringan, CSP-safe (tidak ada inline handler). */
(function () {
    'use strict';

    // 1. Auto-dismiss flash/alert setelah 6 detik (tetap bisa di-close manual).
    document.querySelectorAll('.alert[data-dismiss]').forEach(function (el) {
        var btn = el.querySelector('[data-dismiss-btn]');
        if (btn) {
            btn.addEventListener('click', function () { el.remove(); });
        }
        window.setTimeout(function () {
            if (el.parentNode) { el.remove(); }
        }, 6000);
    });

    // 2. Toggle navigasi mobile.
    var navToggle = document.querySelector('[data-nav-toggle]');
    var nav = document.querySelector('[data-nav]');
    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // 3. Konfirmasi sebelum aksi destruktif (hapus).
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('submit', function (ev) {
            var message = el.getAttribute('data-confirm') || 'Anda yakin?';
            if (!window.confirm(message)) { ev.preventDefault(); }
        });
        if (el.tagName !== 'FORM') {
            el.addEventListener('click', function (ev) {
                var message = el.getAttribute('data-confirm') || 'Anda yakin?';
                if (!window.confirm(message)) { ev.preventDefault(); }
            });
        }
    });

    // 4. Submit sekali (anti double-submit checkout/CRUD).
    document.querySelectorAll('form[data-single-submit]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var submitter = form.querySelector('[type="submit"]');
            if (submitter) {
                submitter.disabled = true;
                var original = submitter.textContent;
                submitter.textContent = 'Memproses…';
                // Re-enable jika validation gagal di browser.
                window.setTimeout(function () { submitter.disabled = false; submitter.textContent = original; }, 8000);
            }
        });
    });
})();
