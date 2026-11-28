<?php

declare(strict_types=1);

use PesanMenu\Core\App;
use PesanMenu\Core\Flash;

$app = $app instanceof App ? $app : App::instance();
$title = isset($title) && $title !== '' ? $title : 'PesanMenu';
$seller = $app->auth()->seller();
$isSeller = $seller !== null;
$success = Flash::get('success');
$error = Flash::get('error');
$extraScripts = $extraScripts ?? [];

// Indikator keranjang sederhana (tidak wajib).
$cartCount = 0;
$lastSellerId = (int) ($_SESSION['last_seller_id'] ?? 0);
if ($lastSellerId > 0 && isset($_SESSION['_cart'][$lastSellerId]) && is_array($_SESSION['_cart'][$lastSellerId])) {
    $cartCount = array_sum(array_map('intval', $_SESSION['_cart'][$lastSellerId]));
}

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title><?= e($title) ?> · Kedai.ku</title>
    <link rel="stylesheet" href="<?= e($app->asset('css/app.css')) ?>">
    <link rel="icon" href="data:,">
</head>
<body class="<?= e($isSeller ? 'is-seller' : 'is-public') ?>">
<a class="sr-only" href="#main">Lewati ke konten</a>

<header class="app-header" role="banner">
    <div class="container bar">
        <a class="brand" href="<?= e($app->url('/')) ?>">
            <span class="dot" aria-hidden="true"></span> Kedai.ku
        </a>
        <button class="btn btn-secondary btn-sm" type="button" data-nav-toggle aria-expanded="false" aria-controls="nav" aria-label="Buka menu navigasi">Menu</button>
        <nav class="nav" id="nav" data-nav aria-label="Navigasi utama">
            <?php if ($isSeller): ?>
                <a href="<?= e($app->url('/penjual')) ?>">Dashboard</a>
                <a href="<?= e($app->url('/penjual/menu')) ?>">Menu</a>
                <a href="<?= e($app->url('/penjual/kategori')) ?>">Kategori</a>
                <a href="<?= e($app->url('/penjual/pesanan')) ?>">Pesanan</a>
                <a href="<?= e($app->url('/penjual/laporan')) ?>">Laporan</a>
                <a href="<?= e($app->url('/penjual/pengaturan')) ?>">Pengaturan</a>
                <form method="post" action="<?= e($app->url('/penjual/logout')) ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                </form>
            <?php else: ?>
                <a href="<?= e($app->url('/keranjang')) ?>">Keranjang<?= $cartCount > 0 ? ' (' . (int) $cartCount . ')' : '' ?></a>
                <a href="<?= e($app->url('/lacak')) ?>">Lacak pesanan</a>
                <a href="<?= e($app->url('/penjual/login')) ?>">Penjual</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="main" class="page" role="main">
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error" role="alert" aria-live="assertive" data-dismiss>
                <?= e($error) ?>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss-btn aria-label="Tutup">×</button>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success" role="status" aria-live="polite" data-dismiss>
                <?= e($success) ?>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss-btn aria-label="Tutup">×</button>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</main>

<footer class="app-footer" role="contentinfo">
    <div class="container">
        <span>Kedai.ku · PesanMenu</span>
        <span class="muted small">Pemesanan menu tanpa ribet.</span>
    </div>
</footer>

<script src="<?= e($app->asset('js/app.js')) ?>" defer></script>
<?php foreach ($extraScripts as $script): ?>
    <script src="<?= e($app->asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
