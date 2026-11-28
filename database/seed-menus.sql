-- Seed menu & kategori Kedai.ku (aman, tidak menimpa existing).
-- Jalankan SETELAH database/schema.sql (atau setelah migrations/002_add_stock.sql pada DB existing).
-- Sesuaikan @seller dengan seller_id Anda: SELECT id, slug FROM sellers;
-- Harga contoh; sesuaikan. Rupiah integer (tanpa pemisah).
-- Diselaraskan dengan aplikasi: category_type ENUM('MAKANAN','MINUMAN'),
-- filter kategori Makanan/Minuman, `menu_items.image_key`, `menu_items.stock`, `menu_image()`,
-- `menu_items.is_available`, `deleted_at`, `order_items` snapshot. TIDAK UPDATE/DELETE existing.

SET @seller := 1; -- ganti seller_id Anda

-- ---------------------------------------------------------------------------
-- Kategori.
--   'Makanan Berat'            -> MAKANAN  (filter "Makanan")
--   'Cemilan / Makanan Ringan' -> MAKANAN  (filter "Makanan")
--   'Minuman'                  -> MINUMAN  (filter "Minuman")
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO categories (seller_id, name, category_type) VALUES
    (@seller, 'Makanan Berat', 'MAKANAN'),
    (@seller, 'Cemilan / Makanan Ringan', 'MAKANAN'),
    (@seller, 'Minuman', 'MINUMAN');

-- Ambil id kategori (untuk verifikasi):
-- SELECT id, name, category_type FROM categories WHERE seller_id = @seller;

-- ---------------------------------------------------------------------------
-- Menu. Anti-duplikat. `image_key` aset statis repo + `stock`.
-- (Kalau `stock` belum ada, jalankan database/migrations/002_add_stock.sql.)
-- ---------------------------------------------------------------------------

-- --- Makanan Berat ---
INSERT INTO menu_items (seller_id, category_id, name, description, price, image_key, is_available, stock)
SELECT @seller, c.id, m.name, m.description, m.price, m.image_key, 1, m.stock
FROM categories c
JOIN (
    SELECT 'Nasi Goreng' AS name, 'Nasi goreng dengan telur dan ayam.' AS description, 15000 AS price, 'assets/img/menu/nasi-goreng-spesial.svg' AS image_key, 50 AS stock UNION ALL
    SELECT 'Ayam Geprek', 'Ayam goreng digoreng lalu digeprek dengan sambal.', 18000, 'assets/img/menu/ayam-geprek-sambal-bawang.svg', 50 UNION ALL
    SELECT 'Ayam Bakar', 'Ayam bakar dengan bumbu khas.', 20000, 'assets/img/menu-placeholder.svg', 50
) m ON 1=1
WHERE c.seller_id = @seller AND c.name = 'Makanan Berat'
  AND NOT EXISTS (
      SELECT 1 FROM menu_items mi
      WHERE mi.seller_id = @seller AND mi.category_id = c.id AND mi.name = m.name AND mi.deleted_at IS NULL
  );

-- --- Cemilan / Makanan Ringan ---
INSERT INTO menu_items (seller_id, category_id, name, description, price, image_key, is_available, stock)
SELECT @seller, c.id, m.name, NULL, m.price, m.image_key, 1, m.stock
FROM categories c
JOIN (
    SELECT 'Kentang Goreng' AS name, 12000 AS price, 'assets/img/menu/kentang-goreng.svg' AS image_key, 50 AS stock UNION ALL
    SELECT 'Cireng', 10000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Tahu Baso', 12000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Tempe Mendoan', 10000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Pisang Goreng', 10000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Roti Bakar', 15000, 'assets/img/menu-placeholder.svg', 50
) m ON 1=1
WHERE c.seller_id = @seller AND c.name = 'Cemilan / Makanan Ringan'
  AND NOT EXISTS (
      SELECT 1 FROM menu_items mi
      WHERE mi.seller_id = @seller AND mi.category_id = c.id AND mi.name = m.name AND mi.deleted_at IS NULL
  );

-- --- Minuman ---
INSERT INTO menu_items (seller_id, category_id, name, description, price, image_key, is_available, stock)
SELECT @seller, c.id, m.name, NULL, m.price, m.image_key, 1, m.stock
FROM categories c
JOIN (
    SELECT 'Es Teh' AS name, 4000 AS price, 'assets/img/menu/es-teh-manis.svg' AS image_key, 50 AS stock UNION ALL
    SELECT 'Es Jeruk', 5000, 'assets/img/menu/es-jeruk-peras.svg', 50 UNION ALL
    SELECT 'Teh Hangat', 4000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Jeruk Hangat', 5000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Teh Tarik', 6000, 'assets/img/menu-placeholder.svg', 50 UNION ALL
    SELECT 'Matcha', 8000, 'assets/img/menu/matcha-latte.svg', 50
) m ON 1=1
WHERE c.seller_id = @seller AND c.name = 'Minuman'
  AND NOT EXISTS (
      SELECT 1 FROM menu_items mi
      WHERE mi.seller_id = @seller AND mi.category_id = c.id AND mi.name = m.name AND mi.deleted_at IS NULL
  );

-- Verifikasi (harus langsung tampil di `/` dan `/toko/<slug>`):
-- SELECT c.category_type, c.name kategori, mi.name, mi.price, mi.stock, mi.image_key, mi.is_available
-- FROM menu_items mi JOIN categories c ON c.id = mi.category_id
-- WHERE mi.seller_id = @seller AND mi.deleted_at IS NULL ORDER BY c.category_type, c.name, mi.name;
