<?php

declare(strict_types=1);

namespace PesanMenu\Services;

/**
 * Keranjang server-side per toko (sesi), disimpan di $_SESSION.
 *
 * - key seller_id terpisah per toko (isolasi antar toko)
 * - menu id integer
 * - quantity integer 1..99
 */
final class CartService
{
    public const MAX_QUANTITY = 99;
    private const SESSION_KEY = '_cart';

    /**
     * @return array<int, int> map menu_item_id => quantity
     */
    public function all(int $sellerId): array
    {
        $cart = $_SESSION[self::SESSION_KEY][$sellerId] ?? [];
        if (!is_array($cart)) {
            return [];
        }
        $result = [];
        foreach ($cart as $menuId => $quantity) {
            $menuId = (int) $menuId;
            $quantity = (int) $quantity;
            if ($menuId > 0 && $quantity > 0) {
                $result[$menuId] = min(self::MAX_QUANTITY, $quantity);
            }
        }
        // sinkronkan kembali ke sesi (bersihkan entri rusak)
        $_SESSION[self::SESSION_KEY][$sellerId] = $result;
        return $result;
    }

    public function add(int $sellerId, int $menuId, int $quantity = 1): void
    {
        if ($menuId < 1 || $quantity < 1) {
            return;
        }
        $current = $this->all($sellerId);
        $existing = $current[$menuId] ?? 0;
        $this->set($sellerId, $menuId, $existing + $quantity);
    }

    public function update(int $sellerId, int $menuId, int $quantity): void
    {
        if ($menuId < 1) {
            return;
        }
        $this->set($sellerId, $menuId, $quantity);
    }

    public function remove(int $sellerId, int $menuId): void
    {
        $this->set($sellerId, $menuId, 0);
    }

    public function clear(int $sellerId): void
    {
        unset($_SESSION[self::SESSION_KEY][$sellerId]);
    }

    private function set(int $sellerId, int $menuId, int $quantity): void
    {
        $cart = $this->all($sellerId);
        if ($quantity < 1) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId] = min(self::MAX_QUANTITY, $quantity);
        }
        if ($cart === []) {
            unset($_SESSION[self::SESSION_KEY][$sellerId]);
        } else {
            $_SESSION[self::SESSION_KEY][$sellerId] = $cart;
        }
    }
}
