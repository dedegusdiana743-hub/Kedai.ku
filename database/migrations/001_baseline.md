# Baseline

`database/schema.sql` adalah baseline tunggal (15 tabel, MySQL 8 / MariaDB dengan CHECK & composite FK).
Impor dengan:

```bash
mysql -u root pesanmenu < database/schema.sql
```

Untuk instalasi lama, gunakan migrasi `ALTER TABLE` manual yang sesuai; tidak ada migration runner bawaan.
`database/seed-menus.sql` menambahkan kategori & menu contoh (aman/idempoten).
