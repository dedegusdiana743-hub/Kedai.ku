<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');

?>
<section class="page-header"><h1>Laporan penjualan</h1><p class="muted">30 hari terakhir, berdasarkan pembayaran terkonfirmasi.</p></section>

<div class="grid grid-2">
    <section class="card card-pad"><h2>Omzet harian</h2>
        <div class="table-wrapper"><table class="table-stack">
            <thead><tr><th>Hari</th><th>Pesanan</th><th>Omzet</th></tr></thead>
            <tbody>
            <?php if (empty($daily)): ?><tr><td colspan="3" class="empty">Belum ada omzet.</td></tr><?php endif; ?>
            <?php foreach ($daily as $row): ?>
                <tr><td data-label="Hari"><?= e($row['day']) ?></td><td data-label="Pesanan"><?= (int) $row['order_count'] ?></td><td data-label="Omzet"><?= e($money($row['paid_revenue'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <section class="card card-pad"><h2>Menu terlaris</h2>
        <div class="table-wrapper"><table class="table-stack">
            <thead><tr><th>Menu</th><th>Qty</th><th>Omzet</th></tr></thead>
            <tbody>
            <?php if (empty($topMenus)): ?><tr><td colspan="3" class="empty">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($topMenus as $row): ?>
                <tr><td data-label="Menu"><?= e($row['name_snapshot']) ?></td><td data-label="Qty"><?= (int) $row['quantity'] ?></td><td data-label="Omzet"><?= e($money($row['revenue'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
</div>
