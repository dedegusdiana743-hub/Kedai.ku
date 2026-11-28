<?php

declare(strict_types=1);

$item = $item ?? null;
$isEdit = $item !== null;
$action = $isEdit ? url('/penjual/menu/' . (int) $item['id'] . '/ubah') : url('/penjual/menu/tambah');
$imageKey = (string) ($item['image_key'] ?? '');

// repopulate old bila validasi gagal
$name = old('name', $item['name'] ?? '');
$description = old('description', $item['description'] ?? '');
$price = old('price', $item['price'] ?? '');
$categoryId = (string) old('category_id', $item['category_id'] ?? '');
$availableChecked = old('is_available', (string) ((int) ($item['is_available'] ?? 1))) === '1' || (int) ($item['is_available'] ?? 1) === 1;

?>
<section class="page-header"><h1><?= $isEdit ? 'Ubah menu' : 'Tambah menu' ?></h1></section>
<form class="card card-pad form" method="post" action="<?= e($action) ?>" enctype="multipart/form-data" data-single-submit novalidate style="max-width:640px">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Nama menu</label><input id="name" name="name" type="text" required maxlength="140" value="<?= e($name) ?>"></div>
    <div class="field"><label for="description">Deskripsi</label><textarea id="description" name="description" maxlength="1000"><?= e($description) ?></textarea></div>
    <div class="field"><label for="price">Harga (Rp, angka tanpa pemisah)</label><input id="price" name="price" type="text" required inputmode="numeric" pattern="[0-9]{1,15}" value="<?= e($price) ?>"></div>
    <div class="field"><label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">— pilih kategori —</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) (int) $category['id'] === $categoryId ? 'selected' : '' ?>><?= e($category['name']) ?> (<?= e($category['category_type']) ?>)</option>
            <?php endforeach; ?>
        </select>
        <span class="hint">Belum ada kategori? <a href="<?= e(url('/penjual/kategori')) ?>">Tambah kategori</a>.</span>
    </div>
    <div class="field"><label for="image">Gambar (JPG/PNG/WebP, maks 2 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
        <?php if ($imageKey !== ''): ?><img src="<?= e(menu_image($imageKey)) ?>" alt="Gambar saat ini" style="width:96px;height:96px;object-fit:cover;border-radius:8px;margin-top:.5rem"><?php endif; ?>
    </div>
    <div class="field"><label for="stock">Stok (kosong = tak terbatas)</label><input id="stock" name="stock" type="number" min="0" step="1" inputmode="numeric" value="<?= e(old('stock', $item['stock'] ?? '')) ?>"><span class="hint">0 = habis; kosong = tidak dibatasi.</span></div>
    <label class="checkbox"><input type="checkbox" name="is_available" value="1" <?= $availableChecked ? 'checked' : '' ?>> Tersedia untuk dipesan</label>
    <div class="row"><button class="btn btn-primary" type="submit"><?= $isEdit ? 'Simpan' : 'Tambah' ?></button><a class="btn btn-secondary" href="<?= e(url('/penjual/menu')) ?>">Batal</a></div>
</form>
