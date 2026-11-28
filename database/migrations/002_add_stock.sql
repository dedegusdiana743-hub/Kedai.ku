-- Tambah stok menu (stok kuantitas) untuk instalasi existing.
-- NULL = stok tak terbatas; integer = stok tersedia.
ALTER TABLE menu_items
    ADD COLUMN IF NOT EXISTS stock INT UNSIGNED NULL DEFAULT NULL COMMENT 'NULL = stok tak terbatas; integer = stok tersedia';
