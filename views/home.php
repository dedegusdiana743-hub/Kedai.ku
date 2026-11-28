<?php declare(strict_types=1); ?>
<section class="hero" aria-label="Selamat datang">
    <div class="container hero-inner">
        <div class="eyebrow">Selamat Datang di Kedai.ku, Pelanggan!</div>
        <h1>Pesan menu makanan & minuman, lengkapi keranjang, dan checkout dengan mudah.</h1>
        <p class="muted">Pilih toko, pilih menu, dan pantau status pesanan Anda dengan transparan.</p>
        <div class="hero-actions row">
            <a class="btn btn-primary" href="#toko">Lihat toko</a>
            <a class="btn btn-secondary" href="<?= e(url('/lacak')) ?>">Lacak pesanan</a>
        </div>
    </div>
</section>

<section class="page" id="toko">
    <div class="page-header">
        <div class="eyebrow">Mulai belanja</div>
        <h2>Pilih toko</h2>
        <p class="muted">Toko aktif akan tampil di sini.</p>
    </div>
    <?php if (empty($sellers)): ?>
        <div class="card empty">
            <strong>Belum ada toko aktif</strong>
            <span>Penjual dapat membuat toko melalui dashboard.</span>
        </div>
    <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($sellers as $store): ?>
                <a class="card card-pad" href="<?= e(url('/toko/' . rawurlencode($store['slug']))) ?>">
                    <div class="row between">
                        <span class="badge badge-info">Toko</span>
                        <span class="muted small"><?= e($store['whatsapp'] ?: 'WhatsApp belum diisi') ?></span>
                    </div>
                    <h3 class="mt"><?= e($store['name']) ?></h3>
                    <p class="muted small"><?= e($store['address'] ?: 'Alamat toko belum diisi.') ?></p>
                    <span class="bold" style="color:var(--brand)">Lihat menu →</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
