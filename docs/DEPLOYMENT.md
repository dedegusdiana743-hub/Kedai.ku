# Deployment

## A. Halaman GitHub Pages — standalone 100% (tanpa localhost/laptop)
**`docs/index.html`** adalah aplikasi **sepenuhnya statis** yang berjalan di browser pengunjung dengan **JavaScript `localStorage`**. 
- Tidak bergantung `127.0.0.1` / `localhost`, tidak ada server, tidak ada `.env`, tidak ada MySQL/PHP untuk halaman ini. 
- Fitur: **12 menu makanan & minuman**, **filter kategori Makanan/Minuman**, **pencarian**, **keranjang**, **checkout**, **pengurangan stok otomatis**, **lacak status pesanan**, riwayat pesanan, notifikasi, responsif. 
- **Skema warna asli tidak diubah.** 
- **Tautan:** `https://dedegusdiana743-hub.github.io/Kedai.ku/` (GitHub Pages source `/docs`; repo juga punya `index.html` root redirect bila source `/`). 
- **`.nojekyll`** + `docs/_config.yml`. Gambar `docs/img/menu`. 
- **Kejujuran:** checkout/penyimpanan di halaman statis menyimpan order & stok **hanya di `localStorage` browser pengunjung** (per perangkat); **bukan payment gateway sungguhan**, bukan database server, tidak sinkron antar pengguna, bukan admin penjual real. **Tidak ada real-time backend, tidak ada pembayaran nyata.** Untuk **aplikasi PHP+MySQL real (CRUD server, checkout server-side, stok atomik di DB, penjual, QRIS)**, deploy **PesanMenu** terpisah (B di bawah); halaman statis **tidak menggantikan** backend.

## B. Aplikasi PesanMenu PHP + MySQL (full backend)
**PesanMenu adalah PHP web app + MySQL.** Butuh **PHP 8.1+** (`pdo_mysql`, `mbstring`, `fileinfo`, `session`, `json`; `curl` atau `allow_url_fopen` untuk Midtrans) dan **MySQL 8 / MariaDB yang menegakkan CHECK**, HTTPS di produksi. **Aplikasi ini tidak bisa dijalankan di GitHub Pages**; halaman statis di atas hanya versi client-side/`localStorage`.

### Langkah (PHP + MySQL)
1. `cp .env.example .env`; isi `DB_*`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `TRUST_PROXY`, `PUBLIC_HOST`, `PAYMENT_MODE`, `MAIL_*`; **jangan commit `.env`**. 
2. Impor `database/schema.sql`. 
3. `php bin/create-seller.php --email=... --password="PasswordKuat123" --name=... --slug=... [--demo]`. 
4. `database/seed.sql` / `database/seed-menus.sql`; DB existing `database/migrations/002_add_stock.sql`. 
5. Document root = `public/`; `mod_rewrite`/Nginx; `storage/` writable, di luar docroot. 
6. `php bin/health-check.php`; `/health`, `/ready`. 
7. QRIS opsional `PAYMENT_MODE=QRIS` + `MIDTRANS_SERVER_KEY` + webhook HTTPS `/payment/midtrans/notification`. 

Repo siap `Dockerfile`, `docker-compose.yml`, `deploy/` Nginx + systemd + HTTPS, `scripts/`, README. 
