# Rubric UTS — PesanMenu / Kedai.ku (dilengkapi)

Sumber kriteria (ditempel user, `NILAI_UTS_KELAS_C.pdf`): **PesanMenu PHP web app; 5 commit; README + `.env.example` + tests; deployed GitHub Pages.**  
Skor PDF awal → target 4/4 pada C1, C2, C5. Nilai akhir PDF awal: **85.0**.

## Tabel

| Kode | Kriteria | Bobot | Skor PDF | Target | Cara capai 4 | Status |
|---|---|---|---|---|---|---|
| C1 | Kesesuaian & kelengkapan fitur | 25% | 3 | 4 | App bisa boot; keranjang; CRUD menu/kategori; status pesanan; riwayat/laporan; validasi menu/stok; role; docs. Menu/kategori permintaan + seed. | Perbaikan aditif; **belum dinilai ulang / belum commit**. **Stok kuantitas opsional belum**. |
| C2 | Fungsionalitas aplikasi | 25% | 3 | 4 | No bug/broken link/query error; CRUD/checkout/DB/error; sanitasi; tests unit+integration+skenario baru; verifikasi. | `php -l` 72 ok; unit+integration ok; smoke+COD ok. |
| C3 | Struktur repo & organisasi kode | 15% | 4 | 4 | Struktur rapi; namespace; composer; file hilang; `.gitignore`. | **5 commit** dibuat user. |
| C4 | Kualitas kode & praktik dasar | 10% | 4 | 4 | strict types; escaping; hashing; CSRF; prepared; `.env.example`; no secret. | pertahankan. |
| C5 | UI/UX & responsivitas | 10% | 3 | 4 | Layout; CSS token; mobile-first responsif; feedback; a11y; JS; no inline JS. | verifikasi browser. |
| C6 | GitHub & dokumentasi | 10% | 4 | 4 | README + `.env.example` + tests + docs; 5 commit + remote; `.env` ignore. | perlu push. |
| C7 | Kreativitas/orisinalitas & deployment | 5% | 4 | 4 | Docker/Nginx/systemd; health; **PHP+MySQL**, bukan GitHub Pages app. | klarifikasi deployment. |

## Catatan
- **GitHub Pages** statis tidak menjalankan PHP/MySQL. Untuk app, deploy **PHP 8.1+ + MySQL 8/MariaDB + HTTPS**; atau Pages hanya untuk dokumentasi. Lihat `docs/DEPLOYMENT.md`.
- **5 commit**: kumpulkan minimal 5 commit per fitur.
- **README + `.env.example` + tests**: ada & diperluas; jangan commit `.env`.
- Skor **belum resmi 100** sampai commit + dinilai + app dideploy.
