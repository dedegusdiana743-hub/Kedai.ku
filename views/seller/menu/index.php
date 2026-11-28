<?php

declare(strict_types=1);

$money = static fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');

?>
<section class="page-header row between">
    <div><h1>Kelola menu</h1><p class="muted"><?= e($seller['name'] ?? '') ?></p></div>
    <a class="btn btn-primary" href="<?= e(url('/penjual/menu/tambah')) ?>">Tambah menu</a>
</section>

<div class="table-wrapper">
    <table class="table-stack">
        <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if (empty($items)): ?><tr><td colspan="7" class="empty">Belum ada menu. <a href="<?= e(url('/penjual/menu/tambah')) ?>">Tambah menu</a></td></tr><?php endif; ?>
        <?php foreach ($items as $item):
            $imageKey = (string) ($item['image_key'] ?? '');
        ?>
            <tr>
                <td data-label="Gambar"><?php if ($imageKey !== ''): ?><img src="<?= e(menu_image($imageKey)) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:8px"><?php else: ?><span class="muted small">—</span><?php endif; ?></td>
                <td data-label="Nama"><strong><?= e($item['name']) ?></strong><?php if (!empty($item['description'])): ?><div class="muted small"><?= e(mb_substr($item['description'], 0, 80)) ?></div><?php endif; ?></td>
                <td data-label="Kategori"><?= e($item['category_name'] ?? '') ?></td>
                <td data-label="Harga"><?= e($money($item['price'])) ?></td><td data-label="Stok"><?= $item['stock']===null ? '8' : e((string)(int)$item['stock']) ?></td>
                <td data-label="Status"><span class="badge <?= (int) $item['is_available'] === 1 ? 'badge-success' : 'badge-error' ?>"><?= (int) $item['is_available'] === 1 ? 'Tersedia' : 'Habis' ?></span></td>
                <td data-label="">
                    <div class="cart-actions">
                        <a class="btn btn-secondary btn-sm" href="<?= e(url('/penjual/menu/' . (int) $item['id'] . '/ubah')) ?>">Ubah</a>
                        <form method="post" action="<?= e(url('/penjual/menu/' . (int) $item['id'] . '/hapus')) ?>" data-confirm="Hapus menu ini dari katalog? (soft delete; tidak menghapus pesanan lama)">
                            <?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
