<?php

declare(strict_types=1);

$s = $seller ?? [];
$money = static fn ($n) => (string) $n;

?>
<section class="page-header"><h1>Pengaturan toko</h1></section>
<form class="card card-pad form" method="post" action="<?= e(url('/penjual/pengaturan')) ?>" data-single-submit novalidate style="max-width:640px">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Nama toko</label><input id="name" name="name" type="text" required maxlength="120" value="<?= e(old('name', $s['name'] ?? '')) ?>"></div>
    <div class="field"><label for="slug">Slug (URL toko)</label><input id="slug" name="slug" type="text" required maxlength="140" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" value="<?= e(old('slug', $s['slug'] ?? '')) ?>"><span class="hint">Huruf kecil, angka, tanda hubung. Link: <code>/toko/<?= e($s['slug'] ?? '') ?></code></span></div>
    <div class="field"><label for="address">Alamat</label><textarea id="address" name="address" maxlength="500"><?= e(old('address', $s['address'] ?? '')) ?></textarea></div>
    <div class="field"><label for="whatsapp">WhatsApp</label><input id="whatsapp" name="whatsapp" type="tel" maxlength="30" value="<?= e(old('whatsapp', $s['whatsapp'] ?? '')) ?>"></div>
    <div class="grid grid-2">
        <div class="field"><label for="shipping_fee">Ongkos antar (Rp)</label><input id="shipping_fee" name="shipping_fee" type="number" min="0" step="1" inputmode="numeric" value="<?= e(old('shipping_fee', $s['shipping_fee'] ?? 0)) ?>"></div>
        <div class="field"><label for="tax_rate">Tarif pajak (%)</label><input id="tax_rate" name="tax_rate" type="number" min="0" max="100" step="0.01" value="<?= e(old('tax_rate', $s['tax_rate'] ?? 10)) ?>"></div>
    </div>
    <label class="checkbox"><input type="checkbox" name="is_active" value="1" <?= old('is_active', (string) ($s['is_active'] ?? '1')) === '1' || (int) ($s['is_active'] ?? 1) === 1 ? 'checked' : '' ?>> Toko aktif (tampil di katalog)</label>
    <button class="btn btn-primary" type="submit">Simpan pengaturan</button>
</form>
