<?php

declare(strict_types=1);

$slug = $seller['slug'];
$totals = $totals ?? ['subtotal' => 0, 'shipping_fee' => 0, 'tax_rate' => 0, 'tax_amount' => 0, 'total' => 0];
$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');

?>
<section class="page-header"><h1>Keranjang</h1><p class="muted"><?= e($seller['name']) ?></p></section>

<?php if (empty($items)): ?>
    <div class="card empty">
        <strong>Keranjang kosong</strong>
        <span>Belum ada menu yang ditambahkan.</span>
        <div class="mt"><a class="btn btn-primary" href="<?= e(url('/toko/' . rawurlencode($slug))) ?>">Pilih menu</a></div>
    </div>
<?php else: ?>
    <div class="grid" style="gap:var(--space)">
        <div class="table-wrapper">
            <table class="table-stack">
                <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($items as $item):
                    $menuId = (int) $item['id']; $qty = (int) $item['quantity']; $price = (int) $item['price'];
                ?>
                    <tr>
                        <td data-label="Menu"><strong><?= e($item['name']) ?></strong></td>
                        <td data-label="Harga"><?= e($money($price)) ?></td>
                        <td data-label="Jumlah">
                            <form method="post" action="<?= e(url('/keranjang/ubah')) ?>" class="row" data-single-submit>
                                <?= csrf_field() ?>
                                <input type="hidden" name="seller_slug" value="<?= e($slug) ?>">
                                <input type="hidden" name="menu_id" value="<?= $menuId ?>">
                                <label class="sr-only" for="qty-<?= $menuId ?>">Jumlah <?= e($item['name']) ?></label>
                                <input class="qty" id="qty-<?= $menuId ?>" type="number" name="quantity" value="<?= $qty ?>" min="1" max="99" inputmode="numeric">
                                <button class="btn btn-secondary btn-sm" type="submit">Ubah</button>
                            </form>
                        </td>
                        <td data-label="Subtotal"><?= e($money($price * $qty)) ?></td>
                        <td data-label="">
                            <form method="post" action="<?= e(url('/keranjang/hapus')) ?>" data-confirm="Hapus menu ini dari keranjang?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="seller_slug" value="<?= e($slug) ?>">
                                <input type="hidden" name="menu_id" value="<?= $menuId ?>">
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card card-pad">
            <form method="get" action="<?= e(url('/keranjang')) ?>" class="field mb">
                <input type="hidden" name="slug" value="<?= e($slug) ?>">
                <label for="delivery">Metode pengiriman</label>
                <select id="delivery" name="delivery">
                    <option value="PICKUP" <?= $deliveryType === 'PICKUP' ? 'selected' : '' ?>>Ambil di toko (PICKUP)</option>
                    <option value="DELIVERY" <?= $deliveryType === 'DELIVERY' ? 'selected' : '' ?>>Antar (DELIVERY)</option>
                </select>
                <button class="btn btn-secondary btn-sm mt" type="submit">Terapkan</button>
            </form>
            <table>
                <tbody>
                    <tr><td>Subtotal</td><td class="bold"><?= e($money($totals['subtotal'])) ?></td></tr>
                    <tr><td>Ongkir antar</td><td><?= e($money($totals['shipping_fee'])) ?></td></tr>
                    <tr><td>Pajak (<?= e((string) $totals['tax_rate']) ?>%)</td><td><?= e($money($totals['tax_amount'])) ?></td></tr>
                    <tr><td class="bold">Total</td><td class="bold" style="color:var(--brand)"><?= e($money($totals['total'])) ?></td></tr>
                </tbody>
            </table>
            <div class="mt row">
                <a class="btn btn-secondary" href="<?= e(url('/toko/' . rawurlencode($slug))) ?>">Lanjut belanja</a>
                <a class="btn btn-primary" href="<?= e(url('/checkout?slug=' . rawurlencode($slug) . '&delivery=' . $deliveryType)) ?>">Checkout</a>
            </div>
        </div>
    </div>
<?php endif; ?>
