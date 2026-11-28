<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$seller = $seller ?? [];

?>
<section class="page-header"><h1>Dashboard</h1><p class="muted"><?= e($seller['name'] ?? '') ?></p></section>

<div class="grid grid-3">
    <div class="card card-pad"><div class="muted small">Pesanan hari ini</div><h2><?= (int) $todayOrders ?></h2></div>
    <div class="card card-pad"><div class="muted small">Perlu diproses</div><h2><?= (int) $pendingOrders ?></h2></div>
    <div class="card card-pad"><div class="muted small">Menu aktif</div><h2><?= (int) $menuCount ?></h2></div>
    <div class="card card-pad"><div class="muted small">Omzet hari ini</div><h2><?= e($money($dailyRevenue)) ?></h2></div>
    <div class="card card-pad"><div class="muted small">Total omzet</div><h2><?= e($money($totalRevenue)) ?></h2></div>
</div>

<section class="mt">
    <div class="row between"><h2>Pesanan terbaru</h2><a class="btn btn-secondary btn-sm" href="<?= e(url('/penjual/pesanan')) ?>">Lihat semua</a></div>
    <div class="table-wrapper">
        <table class="table-stack">
            <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
            <tbody>
            <?php if (empty($recentOrders)): ?>
                <tr><td colspan="6" class="empty">Belum ada pesanan.</td></tr>
            <?php else: foreach ($recentOrders as $order): ?>
                <tr>
                    <td data-label="Nomor"><?= e($order['order_number']) ?></td>
                    <td data-label="Pelanggan"><?= e($order['customer_name']) ?></td>
                    <td data-label="Total"><?= e($money($order['total'])) ?></td>
                    <td data-label="Status"><?= e($order['status']) ?></td>
                    <td data-label="Waktu"><?= e($order['created_at']) ?></td>
                    <td data-label=""><a class="btn btn-secondary btn-sm" href="<?= e(url('/penjual/pesanan/' . (int) $order['id'])) ?>">Detail</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
