<?php declare(strict_types=1); ?>
<section class="page-header"><h1>Kategori menu</h1><p class="muted">Kategori per toko. Jenis: MAKANAN / MINUMAN.</p></section>

<div class="grid grid-2">
    <form class="card card-pad form" method="post" action="<?= e(url('/penjual/kategori')) ?>">
        <?= csrf_field() ?>
        <div class="field"><label for="name">Nama kategori</label><input id="name" name="name" type="text" required maxlength="80"></div>
        <div class="field"><label for="category_type">Jenis</label>
            <select id="category_type" name="category_type"><option value="MAKANAN">MAKANAN</option><option value="MINUMAN">MINUMAN</option></select>
        </div>
        <button class="btn btn-primary" type="submit">Tambah kategori</button>
    </form>

    <div class="table-wrapper">
        <table class="table-stack">
            <thead><tr><th>Nama</th><th>Jenis</th><th>Jumlah menu</th><th></th></tr></thead>
            <tbody>
            <?php if (empty($categories)): ?><tr><td colspan="4" class="empty">Belum ada kategori.</td></tr><?php endif; ?>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td data-label="Nama"><?= e($category['name']) ?></td>
                    <td data-label="Jenis"><?= e($category['category_type']) ?></td>
                    <td data-label="Jumlah menu"><?= (int) $category['menu_count'] ?></td>
                    <td data-label="">
                        <form method="post" action="<?= e(url('/penjual/kategori/' . (int) $category['id'] . '/hapus')) ?>" data-confirm="Hapus kategori ini? Kategori berisi menu tidak dapat dihapus.">
                            <?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
