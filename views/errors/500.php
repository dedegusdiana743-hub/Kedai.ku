<?php declare(strict_types=1); ?>
<section class="card card-pad center" style="max-width:520px;margin-inline:auto"><div class="badge badge-error">500</div><h1 class="mt">Terjadi kesalahan</h1><p class="muted"><?= e($title ?? 'Kami mencatat masalah ini. Silakan coba lagi.') ?></p>
<?php if (!empty($debugMessage)): ?><pre class="alert alert-error small" style="text-align:left;overflow:auto"><?= e($debugMessage) ?></pre><?php endif; ?>
<p><a class="btn btn-secondary" href="<?= e(url('/')) ?>">Kembali ke beranda</a></p></section>
