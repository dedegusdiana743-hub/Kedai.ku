<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$statuses = ['PENDING_PAYMENT','PENDING_CONFIRMATION','ACCEPTED','PREPARING','READY_FOR_PICKUP','READY_FOR_DELIVERY','OUT_FOR_DELIVERY','COMPLETED','REJECTED','CANCELLED','EXPIRED'];

?>
<section class="page-header"><h1>Pesanan masuk</h1></section>

<form class="field mb" method="get" action="<?= e(url('/penjual/pesanan')) ?>" style="max-width:280px">
    <label for="status">Filter status</label>
    <select id="status" name="status">
        <option value="">Semua</option>
        <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-secondary btn-sm mt" type="submit">Terapkan</button>
</form>

<div class="table-wrapper">
    <table class="table-stack">
        <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
        <tbody>
        <?php if (empty($orders)): ?><tr><td colspan="7" class="empty">Belum ada pesanan.</td></tr><?php endif; ?>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td data-label="Nomor"><?= e($order['order_number']) ?></td>
                <td data-label="Pelanggan"><?= e($order['customer_name']) ?></td>
                <td data-label="Total"><?= e($money($order['total'])) ?></td>
                <td data-label="Pembayaran"><?= e($order['payment_method']) ?> · <?= e($order['payment_status']) ?></td>
                <td data-label="Status"><?= e($order['status']) ?></td>
                <td data-label="Waktu"><?= e($order['created_at']) ?></td>
                <td data-label=""><a class="btn btn-secondary btn-sm" href="<?= e(url('/penjual/pesanan/' . (int) $order['id'])) ?>">Detail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
