<?php

declare(strict_types=1);

$sellerSlug = $seller['slug'];
$cart = $_SESSION['_cart'][(int) $seller['id']] ?? [];
$q = $q ?? '';
$category = $category ?? '';
$currentUrl = url('/toko/' . rawurlencode($sellerSlug));
// preserve filters in forms
$baseQuery = ($q !== '' ? 'q=' . rawurlencode($q) . '&' : '') . ($category !== '' ? 'category=' . rawurlencode($category) . '&' : '');

?>
<section class="page-header">
    <div class="eyebrow">Selamat Datang di Kedai.ku, Pelanggan!</div>
    <h1><?= e($seller['name']) ?></h1>
    <p class="muted">Pilih menu, atur jumlah, lalu checkout dengan mudah. Semua harga dalam Rupiah.</p>
    <?php if (!empty($seller['address'])): ?><p class="muted small"><?= e($seller['address']) ?></p><?php endif; ?>
    <div class="row">
        <?php if (!empty($seller['whatsapp'])): ?><span class="badge"><?= e($seller['whatsapp']) ?></span><?php endif; ?>
        <span class="muted small">Ongkir antar: Rp<?= number_format((int) $seller['shipping_fee'], 0, ',', '.') ?></span>
        <span class="muted small">Pajak: <?= e((string) $seller['tax_rate']) ?>%</span>
    </div>
</section>

<!-- Pencarian + filter kategori Makanan / Minuman -->
<div class="card card-pad mb" aria-label="Cari dan filter menu">
    <form method="get" action="<?= e($currentUrl) ?>" class="form" role="search">
        <div class="grid grid-2">
            <div class="field">
                <label for="q">Cari menu</label>
                <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="mis. Nasi Goreng, Matcha…" autocomplete="off">
            </div>
            <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="">Semua kategori</option>
                    <option value="MAKANAN" <?= $category === 'MAKANAN' ? 'selected' : '' ?>>Makanan</option>
                    <option value="MINUMAN" <?= $category === 'MINUMAN' ? 'selected' : '' ?>>Minuman</option>
                </select>
            </div>
        </div>
        <div class="row">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a class="btn btn-secondary" href="<?= e($currentUrl) ?>">Reset</a>
            <a class="btn btn-secondary" href="<?= e(url('/keranjang?slug=' . rawurlencode($sellerSlug))) ?>">Keranjang</a>
            <a class="btn btn-primary" href="<?= e(url('/checkout?slug=' . rawurlencode($sellerSlug))) ?>">Checkout</a>
        </div>
    </form>
</div>

<?php if (empty($categories)): ?>
    <div class="card empty"><strong>Belum ada menu</strong><span>Toko ini belum menambahkan menu.</span></div>
<?php else: ?>
    <?php foreach ($categories as $catCategory): ?>
        <?php if (empty($catCategory['items'])): ?><?php continue; ?><?php endif; ?>
        <section class="page" aria-labelledby="cat-<?= (int) $catCategory['id'] ?>">
            <h2 id="cat-<?= (int) $catCategory['id'] ?>"><?= e($catCategory['name']) ?> <span class="badge badge-info"><?= e($catCategory['type'] === 'MINUMAN' ? 'Minuman' : 'Makanan') ?></span></h2>
            <div class="grid grid-3">
                <?php foreach ($catCategory['items'] as $item):
                    $available = (int) $item['is_available'] === 1;
                    $imageKey = (string) ($item['image_key'] ?? '');
                    $qty = (int) ($cart[(int) $item['id']] ?? 0);
                    $stock = array_key_exists('stock', $item) && $item['stock'] !== null ? (int) $item['stock'] : null;
                    $outOfStock = $stock !== null && $stock < 1;
                ?>
                    <article class="card card-pad menu-card" id="menu-<?= (int) $item['id'] ?>">
                        <img class="thumb" src="<?= e(menu_image($imageKey)) ?>" alt="<?= e($item['name']) ?>" loading="lazy" width="400" height="300">
                        <div class="name"><?= e($item['name']) ?></div>
                        <?php if (!empty($item['description'])): ?><p class="muted small"><?= e($item['description']) ?></p><?php endif; ?>
                        <div class="row between">
                            <span class="price">Rp<?= number_format((int) $item['price'], 0, ',', '.') ?></span>
                            <span class="badge <?= ($available && !$outOfStock) ? 'badge-success' : 'badge-error' ?>"><?= ($available && !$outOfStock) ? 'Tersedia' : 'Habis' ?></span>
                        </div>
                        <span class="muted small"><?= $stock === null ? 'Stok tak terbatas' : ('Stok: ' . (int) $stock) ?></span>
                        <form method="post" action="<?= e(url('/keranjang/tambah')) ?>" class="row" aria-label="Tambah <?= e($item['name']) ?> ke keranjang">
                            <?= csrf_field() ?>
                            <input type="hidden" name="seller_slug" value="<?= e($sellerSlug) ?>">
                            <input type="hidden" name="menu_id" value="<?= (int) $item['id'] ?>">
                            <label class="sr-only" for="qty-<?= (int) $item['id'] ?>">Jumlah <?= e($item['name']) ?></label>
                            <input class="qty" id="qty-<?= (int) $item['id'] ?>" type="number" name="quantity" value="1" min="1" max="<?= $stock !== null ? max(1, $stock) : 99 ?>" inputmode="numeric" <?= ($available && !$outOfStock) ? '' : 'disabled' ?>>
                            <button class="btn btn-primary btn-sm" type="submit" <?= ($available && !$outOfStock) ? '' : 'disabled' ?>><?= $qty > 0 ? 'Tambah lagi' : 'Tambah' ?></button>
                        </form>
                        <?php if ($qty > 0): ?><span class="muted small">Di keranjang: <?= (int) $qty ?></span><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
