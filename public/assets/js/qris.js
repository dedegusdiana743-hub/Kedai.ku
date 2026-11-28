/* QRIS polling status pembayaran — CSP-safe, endpoint sendiri. */
(function () {
    'use strict';
    var root = document.querySelector('[data-qris]');
    if (!root) { return; }
    var statusEl = root.querySelector('[data-qris-status]');
    var qrImg = root.querySelector('[data-qris-image]');
    var token = root.getAttribute('data-token') || '';
    var base = root.getAttribute('data-status-url') || '/qris/status';
    var trackingUrl = root.getAttribute('data-tracking-url') || '';
    var pollMs = 4000;
    var timer = null;
    var stopped = false;

    function setStatus(text, kind) {
        if (!statusEl) { return; }
        statusEl.textContent = text;
        statusEl.className = 'alert ' + (kind || 'alert-info');
    }

    function poll() {
        if (stopped) { return; }
        fetch(base + (base.indexOf('?') === -1 ? '?' : '&') + 'token=' + encodeURIComponent(token), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        }).then(function (res) { return res.ok ? res.json() : null; })
          .then(function (data) {
              if (!data || !data.ok) { return; }
              var ps = (data.payment_status || '').toUpperCase();
              var os = (data.order_status || '').toUpperCase();
              if (data.qr_url && qrImg && qrImg.getAttribute('src') !== data.qr_url) {
                  qrImg.setAttribute('src', data.qr_url);
              }
              if (ps === 'PAID' || os === 'PENDING_CONFIRMATION' || os === 'ACCEPTED' || os === 'PREPARING' || os === 'COMPLETED') {
                  setStatus('Pembayaran diterima. Mengalihkan…', 'alert-success');
                  stopped = true;
                  if (timer) { window.clearInterval(timer); }
                  var target = trackingUrl || ('/lacak/' + encodeURIComponent(token));
                  window.setTimeout(function () { window.location.href = target; }, 1500);
              } else if (ps === 'FAILED') {
                  setStatus('Pembayaran gagal. Silakan coba lagi.', 'alert-error');
              } else if (ps === 'EXPIRED' || os === 'EXPIRED') {
                  setStatus('QRIS kedaluwarsa. Buat ulang QRIS.', 'alert-warning');
              } else {
                  setStatus('Menunggu pembayaran…', 'alert-info');
              }
          })
          .catch(function () { /* abaikan error jaringan sementara */ });
    }

    poll();
    timer = window.setInterval(poll, pollMs);
})();
