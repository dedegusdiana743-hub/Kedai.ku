<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$payment = $payment ?? [];
$qrUrl = (string) ($payment['qr_url'] ?? '');
$paymentStatus = (string) ($payment['status'] ?? 'PENDING');
$orderTotal = (int) ($order['total'] ?? 0);
$expiry = (string) ($payment['expiry_at'] ?? '');
$tracking = url('/lacak/' . rawurlencode($token));
$statusUrl = url('/qris/status');

?>
<section class="card card-pad qris-box" data-qris
         data-token="<?= e($token) ?>"
         data-status-url="<?= e($statusUrl) ?>"
         data-tracking-url="<?= e($tracking) ?>">
    <div class="badge badge-info">Pembayaran QRIS</div>
    <h1 class="center">Scan QRIS</h1>
    <p class="muted center">Bayar <strong><?= e($money($orderTotal)) ?></strong> untuk pesanan <strong><?= e($order['order_number']) ?></strong>.</p>

    <div class="alert alert-info" role="status" data-qris-status>Menunggu pembayaran…</div>

    <?php if ($qrUrl !== ''): ?>
        <img data-qris-image src="<?= e($qrUrl) ?>" alt="Kode QRIS untuk pembayaran <?= e($order['order_number']) ?>" width="260" height="260">
    <?php else: ?>
        <div class="alert alert-warning" role="alert">QRIS belum tersedia. Gunakan tombol <em>Buat ulang QRIS</em> di bawah.</div>
    <?php endif; ?>

    <?php if ($expiry !== ''): ?><p class="muted small">Kedaluwarsa: <?= e($expiry) ?></p><?php endif; ?>
    <p class="muted small">Status pembayaran: <?= e($paymentStatus) ?></p>

    <form method="post" action="<?= e(url('/qris/retry')) ?>" data-single-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <button class="btn btn-secondary btn-block" type="submit">Buat ulang QRIS</button>
    </form>
    <p><a class="btn btn-primary btn-block" href="<?= e($tracking) ?>">Lacak pesanan</a></p>
</section>
