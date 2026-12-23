<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class ProductModel
{
    public static function effectivePrice(array $product, string $role = 'customer'): float
    {
        if ($role === 'wholesaler' && (float) ($product['wholesale_price'] ?? 0) > 0) {
            return (float) $product['wholesale_price'];
        }
        if ($role === 'reseller' && (float) ($product['reseller_price'] ?? 0) > 0) {
            return (float) $product['reseller_price'];
        }
        $sale = (float) ($product['sale_price'] ?? 0);
        if ($sale > 0 && $sale < (float) ($product['regular_price'] ?? 0)) {
            return $sale;
        }
        return (float) ($product['regular_price'] ?? 0);
    }

    public static function hotDeals(int $limit = 9): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name,
                    CASE WHEN p.sale_price > 0 AND p.regular_price > p.sale_price
                         THEN ((p.regular_price - p.sale_price) / p.regular_price) * 100
                         ELSE 0 END AS discount_pct
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active'
             ORDER BY discount_pct DESC, p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function trending(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active' AND p.is_trending = 1
             ORDER BY p.sold_count DESC, p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function featured(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active' AND p.is_featured = 1
             ORDER BY p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function newArrivals(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active'
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function topRated(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active'
             ORDER BY p.rating DESC, p.review_count DESC, p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function bestSellers(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'active'
             ORDER BY p.sold_count DESC, p.id DESC
             LIMIT {$limit}"
        );
    }

    public static function quickSearch(string $q, int $limit = 5): array
    {
        $like = '%' . trim($q) . '%';
        return Database::fetchAll(
            "SELECT p.id, p.name, p.slug, p.image, p.regular_price, p.sale_price, b.name AS brand_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'active' AND (p.name LIKE ? OR p.sku LIKE ? OR b.name LIKE ?)
             ORDER BY p.sold_count DESC, p.id DESC
             LIMIT {$limit}",
            [$like, $like, $like]
        );
    }

    public static function filter(array $filters, int $page = 1, int $perPage = 30): array
    {
        $where = ["p.status = 'active'"];
        $params = [];

        if (!empty($filters['q'])) {
            $like = '%' . trim((string) $filters['q']) . '%';
            $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR b.name LIKE ? OR c.name LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($filters['brand'])) {
            $where[] = '(b.slug = ? OR b.id = ?)';
            $params[] = $filters['brand'];
            $params[] = (int) $filters['brand'];
        }
        if (!empty($filters['category'])) {
            $where[] = '(c.slug = ? OR c.id = ?)';
            $params[] = $filters['category'];
            $params[] = (int) $filters['category'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(NULLIF(p.sale_price, 0), p.regular_price) >= ?';
            $params[] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(NULLIF(p.sale_price, 0), p.regular_price) <= ?';
            $params[] = (float) $filters['max_price'];
        }
        if (!empty($filters['rating'])) {
            $where[] = 'p.rating >= ?';
            $params[] = (float) $filters['rating'];
        }

        $orderSql = match ($filters['sort'] ?? 'latest') {
            'price_asc' => 'COALESCE(NULLIF(p.sale_price, 0), p.regular_price) ASC',
            'price_desc' => 'COALESCE(NULLIF(p.sale_price, 0), p.regular_price) DESC',
            'rating' => 'p.rating DESC, p.review_count DESC',
            'popular' => 'p.sold_count DESC',
            default => 'p.created_at DESC, p.id DESC',
        };

        $whereSql = implode(' AND ', $where);
        $countRow = Database::fetch(
            "SELECT COUNT(*) AS cnt FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE {$whereSql}",
            $params
        );
        $total = (int) ($countRow['cnt'] ?? 0);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $items = Database::fetchAll(
            "SELECT p.*, b.name AS brand_name, c.name AS category_name
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE {$whereSql}
             ORDER BY {$orderSql}
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            "SELECT p.*, b.name AS brand_name, b.slug AS brand_slug, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? LIMIT 1",
            [$slug]
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::fetch('SELECT * FROM products WHERE id = ? LIMIT 1', [$id]);
    }

    public static function allAdmin(string $filter = 'all'): array
    {
        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name
                FROM products p
                LEFT JOIN brands b ON b.id = p.brand_id
                LEFT JOIN categories c ON c.id = p.category_id";
        if ($filter === 'low_stock') {
            $sql .= ' WHERE p.stock <= p.low_stock_alert';
        } elseif ($filter === 'issues') {
            $sql .= ' WHERE p.has_issue = 1';
        }
        $sql .= ' ORDER BY p.id DESC';
        return Database::fetchAll($sql);
    }
}
