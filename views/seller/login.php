<?php declare(strict_types=1); ?>
<section class="card card-pad" style="max-width:420px;margin-inline:auto">
    <h1>Masuk penjual</h1>
    <p class="muted">Kelola toko, menu, dan pesanan Anda.</p>
    <form class="form mt" method="post" action="<?= e(url('/penjual/login')) ?>" data-single-submit novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Nama</label>
            <input id="email" name="email" type="text" required maxlength="190" autocomplete="username" value="<?= e(old('email')) ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    </form>
    <p class="center mt"><a href="<?= e(url('/penjual/lupa-password')) ?>">Lupa password?</a></p>
    <p class="center muted small"><a href="<?= e(url('/')) ?>">Kembali ke toko</a></p>
</section>
