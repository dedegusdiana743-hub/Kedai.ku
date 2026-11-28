<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$order = $order ?? [];
$items = $items ?? [];
$events = $events ?? [];
$nextStatuses = $nextStatuses ?? [];
$refunds = $refunds ?? [];
$refundedTotal = (int) ($refundedTotal ?? 0);
$isQris = ($order['payment_method'] ?? '') === 'QRIS';
$canManage = in_array($seller['role'] ?? '', ['OWNER','MANAGER'], true);
$canPay = in_array($seller['role'] ?? '', ['OWNER','MANAGER','CASHIER'], true);

?>
<section class="page-header row between">
    <div><h1><?= e($order['order_number'] ?? '') ?></h1><p class="muted">Dibuat <?= e($order['created_at'] ?? '') ?></p></div>
    <a class="btn btn-secondary" href="<?= e(url('/penjual/pesanan')) ?>">← Kembali</a>
</section>

<div class="grid grid-2">
    <section class="card card-pad">
        <h2>Ringkasan</h2>
        <table><tbody>
            <tr><td>Status</td><td><span class="badge badge-info"><?= e($order['status'] ?? '') ?></span></td></tr>
            <tr><td>Pembayaran</td><td><?= e($order['payment_method'] ?? '') ?> · <?= e($order['payment_status'] ?? '') ?></td></tr>
            <tr><td>Pelanggan</td><td><?= e($order['customer_name'] ?? '') ?></td></tr>
            <tr><td>WhatsApp</td><td><?= e($order['phone'] ?? '') ?></td></tr>
            <tr><td>Pengiriman</td><td><?= e($order['delivery_type'] ?? '') ?><?= !empty($order['address']) ? ' · ' . e($order['address']) : '' ?></td></tr>
            <?php if (!empty($order['notes'])): ?><tr><td>Catatan</td><td><?= e($order['notes']) ?></td></tr><?php endif; ?>
            <tr><td>Subtotal</td><td><?= e($money($order['subtotal'] ?? 0)) ?></td></tr>
            <tr><td>Ongkir</td><td><?= e($money($order['shipping_fee'] ?? 0)) ?></td></tr>
            <tr><td>Pajak</td><td><?= e($money($order['tax_amount'] ?? 0)) ?></td></tr>
            <tr><td class="bold">Total</td><td class="bold" style="color:var(--brand)"><?= e($money($order['total'] ?? 0)) ?></td></tr>
        </tbody></table>
    </section>

    <section class="card card-pad">
        <h2>Item</h2>
        <table class="table-stack"><tbody>
            <?php foreach ($items as $item): ?>
                <tr><td data-label="Menu"><?= e($item['name_snapshot']) ?></td><td data-label="Qty"><?= (int) $item['quantity'] ?></td><td data-label="Harga"><?= e($money($item['unit_price'])) ?></td><td data-label="Subtotal"><?= e($money($item['line_total'])) ?></td></tr>
            <?php endforeach; ?>
        </tbody></table>
    </section>
</div>

<?php if ($nextStatuses || (($order['payment_method'] ?? '') === 'COD' && !in_array($order['payment_status'] ?? '', ['PAID','REFUNDED'], true) && !in_array($order['status'] ?? '', ['CANCELLED','REJECTED','EXPIRED'], true))): ?>
<section class="card card-pad mt">
    <h2>Aksi penjual</h2>
    <div class="grid grid-2">
        <?php if ($nextStatuses): ?>
        <form class="form" method="post" action="<?= e(url('/penjual/pesanan/' . (int) $order['id'] . '/status')) ?>">
            <?= csrf_field() ?>
            <div class="field"><label for="status">Ubah status</label><select id="status" name="status"><?php foreach ($nextStatuses as $s): ?><option value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label for="note">Catatan (opsional)</label><input id="note" name="note" type="text" maxlength="255"></div>
            <button class="btn btn-primary" type="submit">Perbarui status</button>
        </form>
        <?php endif; ?>

        <?php if (($order['payment_method'] ?? '') === 'COD' && !in_array($order['payment_status'] ?? '', ['PAID','REFUNDED'], true) && !in_array($order['status'] ?? '', ['CANCELLED','REJECTED','EXPIRED'], true) && $canPay): ?>
        <form method="post" action="<?= e(url('/penjual/pesanan/' . (int) $order['id'] . '/bayar')) ?>" data-confirm="Tandai pembayaran COD sudah dibayar?">
            <?= csrf_field() ?><button class="btn btn-secondary" type="submit">COD sudah dibayar</button>
        </form>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($isQris && $canManage && ($order['payment_status'] ?? '') === 'PAID' || $isQris && $canManage && ($order['payment_status'] ?? '') === 'PARTIALLY_REFUNDED'): ?>
<section class="card card-pad mt">
    <h2>Refund QRIS</h2>
    <p class="muted small">Sudah direfund: <?= e($money($refundedTotal)) ?>. Sisa: <?= e($money(max(0, (int) $order['total'] - $refundedTotal))) ?>.</p>
    <form class="form" method="post" action="<?= e(url('/penjual/pesanan/' . (int) $order['id'] . '/refund')) ?>" style="max-width:420px" data-confirm="Proses refund? Tidak dapat diurungkan.">
        <?= csrf_field() ?>
        <div class="field"><label for="amount">Nominal (Rp)</label><input id="amount" name="amount" type="text" inputmode="numeric" required></div>
        <div class="field"><label for="reason">Alasan (3–255)</label><input id="reason" name="reason" type="text" required minlength="3" maxlength="255"></div>
        <button class="btn btn-danger" type="submit">Proses refund</button>
    </form>
</section>
<?php endif; ?>

<section class="card card-pad mt"><h2>Riwayat</h2>
    <ul class="stack">
        <?php foreach ($events as $event): ?>
            <li><strong><?= e($event['to_status']) ?></strong> <span class="muted small">· <?= e($event['created_at']) ?><?= !empty($event['note']) ? ' · ' . e($event['note']) : '' ?><?= !empty($event['actor_name']) ? ' · ' . e($event['actor_name']) : '' ?></span></li>
        <?php endforeach; ?>
    </ul>
</section>
