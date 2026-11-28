-- Kedai.ku / PesanMenu — seed data (aman, tidak menimpa existing).
-- Jalankan SETELAH `database/schema.sql`. Sesuaikan @seller atau biarkan kedai-ku.
-- Minimal 12 menu: 6 Makanan + 6 Minuman, lengkap harga, deskripsi, stok, gambar.
-- Gambar = aset statis repo `public/assets/img/menu/<slug>.svg` (image_key 'assets/img/menu/<slug>.svg').
-- Catatan: jika `menu_items.stock` belum ada, jalankan `database/migrations/002_add_stock.sql` dulu.

SET @seller := NULL; -- NULL = cari/buat seller 'kedai-ku'

-- 1) Default seller kedai-ku bila tabel kosong / belum ada.
INSERT IGNORE INTO sellers (name, slug, address, whatsapp, shipping_fee, tax_rate, is_active)
VALUES ('Kedai.ku', 'kedai-ku', 'Kedai.ku', NULL, 0, 10.00, 1);

SET @seller := COALESCE(@seller, (SELECT id FROM sellers WHERE slug = 'kedai-ku' LIMIT 1));
SET @seller := COALESCE(@seller, (SELECT id FROM sellers WHERE is_active = 1 ORDER BY id LIMIT 1));

-- 2) Kategori.
INSERT IGNORE INTO categories (seller_id, name, category_type) VALUES
    (@seller, 'Makanan', 'MAKANAN'),
    (@seller, 'Minuman', 'MINUMAN');

-- 3) Menu (anti-duplikat nama per kategori; tidak UPDATE/DELETE existing).
INSERT INTO menu_items (seller_id, category_id, name, description, price, image_key, is_available, stock)
SELECT @seller, c.id, m.name, m.description, m.price, m.image_key, 1, m.stock
FROM categories c
JOIN (
    -- ---- Makanan ----
    SELECT 'Makanan' kat, 'Nasi Goreng Spesial' name, 'Nasi goreng dengan telur, ayam, dan kerupuk, bumbu khas.' description, 18000 price, 'assets/img/menu/nasi-goreng-spesial.svg' image_key, 50 stock UNION ALL
    SELECT 'Makanan', 'Mie Ayam Bakso', 'Mie ayam dengan pangsit dan bakso sapi.', 20000, 'assets/img/menu/mie-ayam-bakso.svg', 50 UNION ALL
    SELECT 'Makanan', 'Ayam Geprek Sambal Bawang', 'Ayam goreng geprek dengan sambal bawang pedas.', 18000, 'assets/img/menu/ayam-geprek-sambal-bawang.svg', 50 UNION ALL
    SELECT 'Makanan', 'Soto Ayam', 'Soto ayam kuah bening dengan kentang dan telur.', 15000, 'assets/img/menu/soto-ayam.svg', 50 UNION ALL
    SELECT 'Makanan', 'Kentang Goreng', 'Kentang goreng renyah dengan saus sambal.', 15000, 'assets/img/menu/kentang-goreng.svg', 50 UNION ALL
    SELECT 'Makanan', 'Pisang Bakar Cokelat', 'Pisang bakar dengan cokelat dan keju.', 12000, 'assets/img/menu/pisang-bakar-cokelat.svg', 50 UNION ALL
    -- ---- Minuman ----
    SELECT 'Minuman', 'Es Teh Manis', 'Teh manis dingin segar.', 4000, 'assets/img/menu/es-teh-manis.svg', 50 UNION ALL
    SELECT 'Minuman', 'Kopi Susu Gula Aren', 'Kopi susu dengan gula aren.', 12000, 'assets/img/menu/kopi-susu-gula-aren.svg', 50 UNION ALL
    SELECT 'Minuman', 'Jus Alpukat', 'Jus alpukat segar.', 15000, 'assets/img/menu/jus-alpukat.svg', 50 UNION ALL
    SELECT 'Minuman', 'Matcha Latte', 'Matcha latte lembut.', 15000, 'assets/img/menu/matcha-latte.svg', 50 UNION ALL
    SELECT 'Minuman', 'Es Jeruk Peras', 'Jeruk peras segar dengan es.', 8000, 'assets/img/menu/es-jeruk-peras.svg', 50 UNION ALL
    SELECT 'Minuman', 'Air Mineral', 'Air mineral botol.', 4000, 'assets/img/menu/air-mineral.svg', 50
) m ON c.name = m.kat AND c.seller_id = @seller
WHERE NOT EXISTS (
    SELECT 1 FROM menu_items mi
    WHERE mi.seller_id = @seller AND mi.category_id = c.id AND mi.name = m.name AND mi.deleted_at IS NULL
);

-- Verifikasi:
-- SELECT c.category_type, c.name kategori, mi.name, mi.price, mi.stock, mi.image_key, mi.is_available
-- FROM menu_items mi JOIN categories c ON c.id = mi.category_id
-- WHERE mi.seller_id = @seller AND mi.deleted_at IS NULL ORDER BY c.category_type, mi.name;
