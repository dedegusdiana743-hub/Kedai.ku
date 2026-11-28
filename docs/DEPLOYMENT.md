# Deployment

**PesanMenu adalah PHP web app + MySQL.** Butuh **PHP 8.1+** (`pdo_mysql`, `mbstring`, `fileinfo`, `session`, `json`; `curl` atau `allow_url_fopen` untuk Midtrans) dan **MySQL 8 / MariaDB yang menegakkan CHECK**, HTTPS di produksi.

## Catatan "deployed GitHub Pages"
**GitHub Pages hanya menyajikan file statis.** Ia **tidak bisa** menjalankan PHP, sesi, MySQL, CSRF, upload, atau checkout. Jadi **PesanMenu tidak dapat di-"deployed GitHub Pages" sebagai aplikasi.**

Pilihan aman:
1. **App PHP + MySQL** di hosting PHP / VPS / PaaS yang mendukung PHP+MySQL (repo siap `Dockerfile`, `docker-compose.yml`, `deploy/` Nginx + systemd + HTTPS, `scripts/` XAMPP, README). 
2. **GitHub Pages hanya untuk dokumentasi** (`README`, `docs/`) **terpisah** dari app PHP. 

## Langkah (PHP + MySQL)
1. `cp .env.example .env`; isi `DB_*`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `TRUST_PROXY`, `PUBLIC_HOST`, `PAYMENT_MODE`, `MAIL_*`; **jangan commit `.env`**. 
2. Impor `database/schema.sql`. 
3. `php bin/create-seller.php --email=... --password="PasswordKuat123" --name=... --slug=... [--demo]`. 
4. (opsional) `database/seed-menus.sql`. 
5. Document root = `public/`; `mod_rewrite`/Nginx; `storage/` writable, di luar docroot. 
6. `php bin/health-check.php`; `/health`, `/ready`. 
7. QRIS opsional `PAYMENT_MODE=QRIS` + `MIDTRANS_SERVER_KEY` + webhook HTTPS `/payment/midtrans/notification`. 

## Lokal (tanpa php di PATH)
`D:\xampp\php\php.exe -S 127.0.0.1:8080 -t public public\index.php`. XAMPP MariaDB sering **port 3307** (`DB_PORT=3307`).
