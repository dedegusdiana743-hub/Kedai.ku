<?php

declare(strict_types=1);

namespace PesanMenu\Controllers;

use PesanMenu\Core\Controller;


use PesanMenu\Core\Request;

final class StoreController extends Controller
{
    public function show(Request $request, string $slug): void
    {
        $seller = $this->orderService()->sellerBySlug($slug);
        if (!$seller) {
            http_response_code(404);
            $this->app->render('errors/404', ['title' => 'Toko tidak ditemukan']);
            return;
        }

        $_SESSION['last_seller_id'] = (int) $seller['id'];

        // Pencarian menu + filter kategori (Makanan / Minuman).
        $q = trim((string) $request->query('q', ''));
        $categoryFilter = strtoupper(trim((string) $request->query('category', '')));
        if (!in_array($categoryFilter, ['MAKANAN', 'MINUMAN'], true)) {
            $categoryFilter = '';
        }

        $params = [(int) $seller['id']];
        $where = 'c.seller_id = ?';
        if ($categoryFilter !== '') {
            $where .= ' AND c.category_type = ?';
            $params[] = $categoryFilter;
        }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $where .= ' AND (mi.name LIKE ? OR mi.description LIKE ? OR mi.name IS NULL)';
            $params[] = $like;
            $params[] = $like;
        }

        $rows = $this->app->db()->all(
            'SELECT c.id AS category_id, c.name AS category_name, c.category_type,
                    mi.id, mi.name, mi.description, mi.price, mi.image_key, mi.is_available, mi.stock
             FROM categories c
             LEFT JOIN menu_items mi ON mi.category_id = c.id AND mi.seller_id = c.seller_id AND mi.deleted_at IS NULL
             WHERE ' . $where . '
             ORDER BY c.category_type, c.name, mi.name',
            $params
        );
        $categories = [];
        foreach ($rows as $row) {
            $categoryId = (int) $row['category_id'];
            if (!isset($categories[$categoryId])) {
                $categories[$categoryId] = [
                    'id' => $categoryId,
                    'name' => $row['category_name'],
                    'type' => $row['category_type'],
                    'items' => [],
                ];
            }
            if ($row['id'] !== null) {
                // saat mencari, buang menu yang tidak cocok (baris LEFT JOIN null dipertahankan hanya tanpa filter)
                if ($q !== '' && $row['id'] !== null) {
                    $categories[$categoryId]['items'][] = $row;
                } elseif ($q === '') {
                    $categories[$categoryId]['items'][] = $row;
                }
            }
        }

        $this->app->render('public/store', [
            'title' => $seller['name'],
            'seller' => $seller,
            'categories' => $categories,
            'q' => $q,
            'category' => $categoryFilter,
        ]);
    }
    public function image(Request $request, string $filename): void
    {
        $path = $this->imageService()->path('menu/' . $filename);
        if (!$path) {
            http_response_code(404);
            return;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($path));
        header('Cache-Control: public, max-age=86400');
        readfile($path);
    }
}
