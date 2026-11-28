<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$items = $items ?? [];
$events = $events ?? [];
$order = $order ?? null;

$label = static function (string $status): string {
    return match ($status) {
        'PENDING_PAYMENT' => 'Menunggu pembayaran',
        'PENDING_CONFIRMATION' => 'Menunggu konfirmasi toko',
        'ACCEPTED' => 'Diterima toko',
        'PREPARING' => 'Sedang disiapkan',
        'READY_FOR_PICKUP' => 'Siap diambil',
        'READY_FOR_DELIVERY' => 'Siap dikirim',
        'OUT_FOR_DELIVERY' => 'Dalam perjalanan',
        'COMPLETED' => 'Selesai',
        'REJECTED' => 'Ditolak toko',
        'CANCELLED' => 'Dibatalkan',
        'EXPIRED' => 'Kedaluwarsa',
        default => $status,
    };
};

?>
<section class="page-header"><h1>Lacak pesanan</h1></section>

<?php if (!$order): ?>
    <div class="card card-pad" style="max-width:520px;margin-inline:auto">
        <form class="form" method="get" action="<?= e(url('/lacak')) ?>">
            <div class="field">
                <label for="token">Tautan lacak atau token</label>
                <input id="token" name="token" type="text" value="<?= e($token) ?>" placeholder="Token lacak pesanan" autocomplete="off">
                <span class="hint">Gunakan tautan lacak yang dikirim setelah pesanan. Atau tempel token.</span>
            </div>
            <button class="btn btn-primary" type="submit">Lacak</button>
        </form>
        <p class="muted small mt">Tautan lacak bersifat rahasia; jangan bagikan ke orang lain.</p>
    </div>
<?php else: ?>
    <div class="grid grid-2">
        <section class="card card-pad">
            <div class="row between"><h2><?= e($order['order_number']) ?></h2><span class="badge badge-info"><?= e($label($order['status'])) ?></span></div>
            <table><tbody>
                <tr><td>Toko</td><td><?= e($order['seller_name'] ?? '') ?></td></tr>
                <tr><td>Nama</td><td><?= e($order['customer_name']) ?></td></tr>
                <tr><td>Pengiriman</td><td><?= e($order['delivery_type']) ?></td></tr>
                <tr><td>Pembayaran</td><td><?= e($order['payment_method']) ?> · <?= e($order['payment_status']) ?></td></tr>
                <tr><td>Total</td><td class="bold" style="color:var(--brand)"><?= e($money($order['total'])) ?></td></tr>
                <tr><td>Dibuat</td><td><?= e($order['created_at']) ?></td></tr>
            </tbody></table>
        </section>
        <section class="card card-pad">
            <h2>Item</h2>
            <table class="table-stack"><tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td data-label="Menu"><?= e($item['name_snapshot']) ?></td>
                        <td data-label="Qty"><?= (int) $item['quantity'] ?></td>
                        <td data-label="Subtotal"><?= e($money($item['line_total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody></table>
        </section>
    </div>

    <section class="card card-pad mt" aria-label="Riwayat status">
        <h2>Riwayat status</h2>
        <?php if (!$events): ?><p class="muted">Belum ada riwayat.</p><?php else: ?>
            <ul class="stack">
                <?php foreach ($events as $event): ?>
                    <li>
                        <strong><?= e($label((string) $event['to_status'])) ?></strong>
                        <span class="muted small"> · <?= e($event['created_at']) ?><?= !empty($event['note']) ? ' · ' . e($event['note']) : '' ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php endif; ?>
