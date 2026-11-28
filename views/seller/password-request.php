<?php declare(strict_types=1); ?>
<section class="card card-pad" style="max-width:480px;margin-inline:auto"><h1>Lupa password</h1>
<p class="muted">Masukkan email penjual. Kami kirim tautan reset bila email terdaftar.</p>
<form class="form mt" method="post" action="<?= e(url('/penjual/lupa-password')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="190" autocomplete="email"></div>
    <button class="btn btn-primary" type="submit">Kirim tautan reset</button>
</form>
<p class="center mt"><a href="<?= e(url('/penjual/login')) ?>">Kembali login</a></p></section>
