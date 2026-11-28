<?php declare(strict_types=1); ?>
<section class="card card-pad" style="max-width:480px;margin-inline:auto"><h1>Ganti password</h1>
<form class="form mt" method="post" action="<?= e(url('/penjual/password')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="field"><label for="current_password">Password saat ini</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
    <div class="field"><label for="password">Password baru</label><input id="password" name="password" type="password" required minlength="10" autocomplete="new-password"><span class="hint">Minimal 10 karakter, huruf + angka.</span></div>
    <div class="field"><label for="password_confirmation">Konfirmasi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
</form></section>
