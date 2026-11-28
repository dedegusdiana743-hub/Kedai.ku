<?php declare(strict_types=1); ?>
<section class="card card-pad center" style="max-width:520px;margin-inline:auto"><div class="badge badge-error">403</div><h1 class="mt">Akses ditolak</h1><p class="muted"><?= e($title ?? 'Anda tidak punya izin untuk membuka halaman ini.') ?></p><p><a class="btn btn-secondary" href="<?= e(url('/')) ?>">Kembali ke beranda</a></p></section>
