<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class CatalogModel
{
    public static function brands(bool $onlyActive = true, ?int $limit = null): array
    {
        $sql = 'SELECT * FROM brands' . ($onlyActive ? " WHERE status = 'active'" : '') . ' ORDER BY sort_order ASC, name ASC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        return Database::fetchAll($sql);
    }

    public static function countBrands(bool $onlyActive = true): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS cnt FROM brands' . ($onlyActive ? " WHERE status = 'active'" : ''));
        return (int) ($row['cnt'] ?? 0);
    }

    public static function weeklyTopBrands(): array
    {
        return Database::fetchAll("SELECT * FROM brands WHERE status = 'active' AND is_weekly_top = 1 ORDER BY sort_order ASC, name ASC");
    }

    public static function categories(bool $onlyActive = true, ?int $limit = null): array
    {
        $sql = 'SELECT * FROM categories' . ($onlyActive ? " WHERE status = 'active'" : '') . ' ORDER BY sort_order ASC, name ASC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        return Database::fetchAll($sql);
    }

    public static function countCategories(bool $onlyActive = true): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS cnt FROM categories' . ($onlyActive ? " WHERE status = 'active'" : ''));
        return (int) ($row['cnt'] ?? 0);
    }

    public static function popularCategories(int $limit = 6): array
    {
        return Database::fetchAll("SELECT * FROM categories WHERE status = 'active' AND is_popular = 1 ORDER BY sort_order ASC LIMIT {$limit}");
    }

    public static function bannersByPlacement(string $placement): array
    {
        return Database::fetchAll("SELECT * FROM banners WHERE status = 'active' AND placement = ? ORDER BY sort_order ASC, id DESC", [$placement]);
    }

    public static function adsBySlot(string $slot): ?array
    {
        return Database::fetch("SELECT * FROM ads WHERE status = 'active' AND slot = ? ORDER BY id DESC LIMIT 1", [$slot]);
    }

    public static function cartItems(?int $userId, string $sessionId): array
    {
        if ($userId) {
            return Database::fetchAll(
                'SELECT c.id AS cart_id, c.qty, c.variant_info, p.*
                 FROM carts c
                 JOIN products p ON p.id = c.product_id
                 WHERE c.user_id = ?
                 ORDER BY c.id DESC',
                [$userId]
            );
        }
        return Database::fetchAll(
            'SELECT c.id AS cart_id, c.qty, c.variant_info, p.*
             FROM carts c
             JOIN products p ON p.id = c.product_id
             WHERE c.session_id = ? AND c.user_id IS NULL
             ORDER BY c.id DESC',
            [$sessionId]
        );
    }

    public static function favoriteItems(?int $userId, string $sessionId): array
    {
        if ($userId) {
            return Database::fetchAll(
                'SELECT f.id AS fav_id, p.*, b.name AS brand_name
                 FROM favorites f
                 JOIN products p ON p.id = f.product_id
                 LEFT JOIN brands b ON b.id = p.brand_id
                 WHERE f.user_id = ?
                 ORDER BY f.id DESC',
                [$userId]
            );
        }
        return Database::fetchAll(
            'SELECT f.id AS fav_id, p.*, b.name AS brand_name
             FROM favorites f
             JOIN products p ON p.id = f.product_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE f.session_id = ? AND f.user_id IS NULL
             ORDER BY f.id DESC',
            [$sessionId]
        );
    }

    public static function cartCount(?int $userId, string $sessionId): int
    {
        try {
            if ($userId) {
                $r = Database::fetch('SELECT COALESCE(SUM(qty),0) AS cnt FROM carts WHERE user_id = ?', [$userId]);
            } else {
                $r = Database::fetch('SELECT COALESCE(SUM(qty),0) AS cnt FROM carts WHERE session_id = ? AND user_id IS NULL', [$sessionId]);
            }
            return (int) ($r['cnt'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function favCount(?int $userId, string $sessionId): int
    {
        try {
            if ($userId) {
                $r = Database::fetch('SELECT COUNT(*) AS cnt FROM favorites WHERE user_id = ?', [$userId]);
            } else {
                $r = Database::fetch('SELECT COUNT(*) AS cnt FROM favorites WHERE session_id = ? AND user_id IS NULL', [$sessionId]);
            }
            return (int) ($r['cnt'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
