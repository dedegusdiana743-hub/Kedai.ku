<?php declare(strict_types=1); ?>
<section class="card card-pad center" style="max-width:520px;margin-inline:auto"><div class="badge badge-warning">404</div><h1 class="mt">Halaman tidak ditemukan</h1><p class="muted"><?= e($title ?? 'Halaman atau data yang Anda cari tidak ada.') ?></p><p><a class="btn btn-secondary" href="<?= e(url('/')) ?>">Kembali ke beranda</a></p></section>
