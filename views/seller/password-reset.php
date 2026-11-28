<?php declare(strict_types=1); ?>
<section class="card card-pad" style="max-width:480px;margin-inline:auto"><h1>Atur ulang password</h1>
<form class="form mt" method="post" action="<?= e(url('/penjual/reset-password')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="field"><label for="password">Password baru</label><input id="password" name="password" type="password" required minlength="10" autocomplete="new-password"><span class="hint">Minimal 10 karakter, huruf + angka.</span></div>
    <div class="field"><label for="password_confirmation">Konfirmasi password</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit">Atur ulang password</button>
</form></section>
