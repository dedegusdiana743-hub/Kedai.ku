<?php

declare(strict_types=1);

$slug = $seller['slug'];
$totals = $totals ?? ['subtotal' => 0, 'shipping_fee' => 0, 'tax_rate' => 0, 'tax_amount' => 0, 'total' => 0];
$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$deliveryType = $deliveryType ?? 'PICKUP';
$paymentMethod = old('payment_method', 'COD');

?>
<section class="page-header"><h1>Checkout</h1><p class="muted"><?= e($seller['name']) ?></p></section>

<div class="grid grid-2">
    <form class="card card-pad form" method="post" action="<?= e(url('/checkout/proses')) ?>" data-single-submit novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="seller_slug" value="<?= e($slug) ?>">
        <input type="hidden" name="idempotency_key" value="<?= e($idempotencyKey) ?>">

        <h2>Data pelanggan</h2>

        <div class="field">
            <label for="name">Nama penerima <span aria-hidden="true">*</span></label>
            <input id="name" name="name" type="text" required minlength="2" maxlength="120" autocomplete="name"
                   value="<?= e(old('name')) ?>" aria-describedby="name-hint">
            <span class="hint" id="name-hint">2–120 karakter.</span>
        </div>

        <div class="field">
            <label for="phone">Nomor WhatsApp <span aria-hidden="true">*</span></label>
            <input id="phone" name="phone" type="tel" required maxlength="30" inputmode="tel" autocomplete="tel"
                   pattern="[0-9+() .\-]{8,30}" value="<?= e(old('phone')) ?>" aria-describedby="phone-hint">
            <span class="hint" id="phone-hint">8–30 karakter; angka, +, ( ), spasi, titik, strip.</span>
        </div>

        <div class="field">
            <label for="delivery_type">Metode pengiriman <span aria-hidden="true">*</span></label>
            <select id="delivery_type" name="delivery_type" required>
                <option value="PICKUP" <?= $deliveryType === 'PICKUP' ? 'selected' : '' ?>>Ambil di toko (PICKUP)</option>
                <option value="DELIVERY" <?= $deliveryType === 'DELIVERY' ? 'selected' : '' ?>>Antar (DELIVERY)</option>
            </select>
        </div>

        <div class="field">
            <label for="address">Alamat antar</label>
            <textarea id="address" name="address" maxlength="500" autocomplete="street-address"><?= e(old('address')) ?></textarea>
            <span class="hint">Wajib untuk pengiriman ANTAR; minimal 8 karakter.</span>
        </div>

        <div class="field">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" maxlength="500"><?= e(old('notes')) ?></textarea>
        </div>

        <div class="field">
            <label for="payment_method">Metode pembayaran <span aria-hidden="true">*</span></label>
            <select id="payment_method" name="payment_method" required>
                <option value="COD" <?= $paymentMethod === 'COD' ? 'selected' : '' ?>>COD (bayar di tempat)</option>
                <?php if (!empty($qrisEnabled)): ?>
                    <option value="QRIS" <?= $paymentMethod === 'QRIS' ? 'selected' : '' ?>>QRIS</option>
                <?php endif; ?>
            </select>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Buat pesanan</button>
        <p class="muted small center">Harga & total dihitung ulang di server. Dengan melanjutkan, Anda menyetujui pesanan ini.</p>
    </form>

    <aside class="card card-pad" aria-label="Ringkasan pesanan">
        <h2>Ringkasan</h2>
        <table><tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></td><td><?= e($money((int) $item['price'] * (int) $item['quantity'])) ?></td></tr>
            <?php endforeach; ?>
            <tr><td>Subtotal</td><td><?= e($money($totals['subtotal'])) ?></td></tr>
            <tr><td>Ongkir</td><td><?= e($money($totals['shipping_fee'])) ?></td></tr>
            <tr><td>Pajak (<?= e((string) $totals['tax_rate']) ?>%)</td><td><?= e($money($totals['tax_amount'])) ?></td></tr>
            <tr><td class="bold">Total</td><td class="bold" style="color:var(--brand)"><?= e($money($totals['total'])) ?></td></tr>
        </tbody></table>
        <p class="mt"><a class="btn btn-secondary btn-block" href="<?= e(url('/keranjang?slug=' . rawurlencode($slug))) ?>">Ubah keranjang</a></p>
    </aside>
</div>
