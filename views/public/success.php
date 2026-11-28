<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$tracking = url('/lacak/' . rawurlencode($token));

?>
<section class="card card-pad center" style="max-width:640px;margin-inline:auto">
    <div class="badge badge-success">Pesanan berhasil</div>
    <h1 class="mt">Terima kasih!</h1>
    <p class="muted">Pesanan Anda telah kami terima. Pantau statusnya kapan saja.</p>

    <table style="text-align:left;margin-top:1rem"><tbody>
        <tr><td>Nomor pesanan</td><td class="bold"><?= e($order['order_number']) ?></td></tr>
        <tr><td>Nama</td><td><?= e($order['customer_name']) ?></td></tr>
        <tr><td>Total</td><td class="bold" style="color:var(--brand)"><?= e($money($order['total'])) ?></td></tr>
        <tr><td>Pembayaran</td><td><?= e($order['payment_method']) ?> · <?= e($order['payment_status']) ?></td></tr>
        <tr><td>Status</td><td><?= e($order['status']) ?></td></tr>
    </tbody></table>

    <p class="alert alert-info" role="status" style="margin-top:1rem">
        Simpan tautan ini untuk melacak pesanan. Tautan bersifat rahasia.
    </p>
    <div class="row" style="justify-content:center">
        <a class="btn btn-primary" href="<?= e($tracking) ?>">Lacak pesanan</a>
        <a class="btn btn-secondary" href="<?= e(url('/toko/' . rawurlencode($order['seller_slug']))) ?>">Pesan lagi</a>
    </div>
    <p class="muted small mt">Tautan lacak: <code><?= e($tracking) ?></code></p>
</section>
