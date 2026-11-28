<?php

declare(strict_types=1);

namespace PesanMenu\Services;

use PesanMenu\Core\Database;

/**
 * Seed otomatis bila tabel kosong (data awal minimal 12 menu makanan+minuman).
 * Tidak menimpa data existing; aman dipanggil berulang. Diabaikan bila DB belum siap.
 */
final class SeedService
{
    public const DEFAULT_SLUG = 'kedai-ku';

    public function seedIfEmpty(Database $db): void
    {
        try {
            // Pastikan skema ada; kalau tidak, abaikan (jangan crash halaman).
            $db->value('SELECT 1 FROM sellers LIMIT 1');
        } catch (\Throwable) {
            return;
        }

        try {
            $db->transaction(function (Database $db): void {
                $sellerId = (int) $db->value('SELECT id FROM sellers WHERE slug = ? AND is_active = 1 LIMIT 1', [self::DEFAULT_SLUG]);
                if ($sellerId < 1) {
                    // Hanya seed default toko kalau belum ada toko sama sekali.
                    $existing = (int) $db->value('SELECT COUNT(*) FROM sellers');
                    if ($existing > 0) {
                        $sellerId = (int) $db->value('SELECT id FROM sellers WHERE is_active = 1 ORDER BY id LIMIT 1');
                        if ($sellerId < 1) {
                            return;
                        }
                    } else {
                        $db->execute(
                            "INSERT IGNORE INTO sellers (name, slug, address, whatsapp, shipping_fee, tax_rate, is_active)
                             VALUES ('Kedai.ku', ?, 'Kedai.ku', NULL, 0, 10.00, 1)",
                            [self::DEFAULT_SLUG]
                        );
                        $sellerId = (int) $db->value('SELECT id FROM sellers WHERE slug = ? LIMIT 1', [self::DEFAULT_SLUG]);
                    }
                }
                if ($sellerId < 1) {
                    return;
                }

                $catMakanan = $this->ensureCategory($db, $sellerId, 'Makanan', 'MAKANAN');
                $catMinuman = $this->ensureCategory($db, $sellerId, 'Minuman', 'MINUMAN');

                // Seed 12 menu bila tabel menu kosong untuk toko ini.
                $menuCount = (int) $db->value('SELECT COUNT(*) FROM menu_items WHERE seller_id = ? AND deleted_at IS NULL', [$sellerId]);
                if ($menuCount > 0) {
                    return;
                }

                foreach (self::menuSeed($catMakanan, $catMinuman) as $m) {
                    $exists = (int) $db->value('SELECT COUNT(*) FROM menu_items WHERE seller_id = ? AND name = ? AND deleted_at IS NULL', [$sellerId, $m['name']]);
                    if ($exists > 0) {
                        continue;
                    }
                    $db->execute(
                        'INSERT INTO menu_items (seller_id, category_id, name, description, price, image_key, is_available, stock)
                         VALUES (?, ?, ?, ?, ?, ?, 1, ?)',
                        [$sellerId, $m['category_id'], $m['name'], $m['description'], $m['price'], $m['image_key'], $m['stock']]
                    );
                }
            });
        } catch (\Throwable) {
            // Seed best-effort; jangan gagalkan permintaan.
        }
    }

    private function ensureCategory(Database $db, int $sellerId, string $name, string $type): int
    {
        $id = (int) $db->value('SELECT id FROM categories WHERE seller_id = ? AND name = ? LIMIT 1', [$sellerId, $name]);
        if ($id > 0) {
            return $id;
        }
        $db->execute('INSERT IGNORE INTO categories (seller_id, name, category_type) VALUES (?, ?, ?)', [$sellerId, $name, $type]);
        return (int) $db->value('SELECT id FROM categories WHERE seller_id = ? AND name = ? LIMIT 1', [$sellerId, $name]);
    }

    /** @return list<array{name:string,description:string,price:int,category_id:int,image_key:string,stock:int}> */
    public static function menuSeed(int $catMakanan, int $catMinuman): array
    {
        $img = static fn (string $slug): string => 'assets/img/menu/' . $slug . '.svg';

        return [
            ['name' => 'Nasi Goreng Spesial', 'description' => 'Nasi goreng dengan telur, ayam, dan kerupuk, bumbu khas.', 'price' => 18000, 'category_id' => $catMakanan, 'image_key' => $img('nasi-goreng-spesial'), 'stock' => 50],
            ['name' => 'Mie Ayam Bakso', 'description' => 'Mie ayam dengan pangsit dan bakso sapi.', 'price' => 20000, 'category_id' => $catMakanan, 'image_key' => $img('mie-ayam-bakso'), 'stock' => 50],
            ['name' => 'Ayam Geprek Sambal Bawang', 'description' => 'Ayam goreng geprek dengan sambal bawang pedas.', 'price' => 18000, 'category_id' => $catMakanan, 'image_key' => $img('ayam-geprek-sambal-bawang'), 'stock' => 50],
            ['name' => 'Soto Ayam', 'description' => 'Soto ayam kuah bening dengan kentang dan telur.', 'price' => 15000, 'category_id' => $catMakanan, 'image_key' => $img('soto-ayam'), 'stock' => 50],
            ['name' => 'Kentang Goreng', 'description' => 'Kentang goreng renyah dengan saus sambal.', 'price' => 15000, 'category_id' => $catMakanan, 'image_key' => $img('kentang-goreng'), 'stock' => 50],
            ['name' => 'Pisang Bakar Cokelat', 'description' => 'Pisang bakar dengan cokelat dan keju.', 'price' => 12000, 'category_id' => $catMakanan, 'image_key' => $img('pisang-bakar-cokelat'), 'stock' => 50],
            ['name' => 'Es Teh Manis', 'description' => 'Teh manis dingin segar.', 'price' => 4000, 'category_id' => $catMinuman, 'image_key' => $img('es-teh-manis'), 'stock' => 50],
            ['name' => 'Kopi Susu Gula Aren', 'description' => 'Kopi susu dengan gula aren.', 'price' => 12000, 'category_id' => $catMinuman, 'image_key' => $img('kopi-susu-gula-aren'), 'stock' => 50],
            ['name' => 'Jus Alpukat', 'description' => 'Jus alpukat segar.', 'price' => 15000, 'category_id' => $catMinuman, 'image_key' => $img('jus-alpukat'), 'stock' => 50],
            ['name' => 'Matcha Latte', 'description' => 'Matcha latte lembut.', 'price' => 15000, 'category_id' => $catMinuman, 'image_key' => $img('matcha-latte'), 'stock' => 50],
            ['name' => 'Es Jeruk Peras', 'description' => 'Jeruk peras segar dengan es.', 'price' => 8000, 'category_id' => $catMinuman, 'image_key' => $img('es-jeruk-peras'), 'stock' => 50],
            ['name' => 'Air Mineral', 'description' => 'Air mineral botol.', 'price' => 4000, 'category_id' => $catMinuman, 'image_key' => $img('air-mineral'), 'stock' => 50],
        ];
    }
}
