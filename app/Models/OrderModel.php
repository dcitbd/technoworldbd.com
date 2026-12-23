<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class OrderModel
{
    public static function generateOrderNumber(): string
    {
        return 'TWBD-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }

    public static function byUser(int $userId): array
    {
        return Database::fetchAll(
            'SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC',
            [$userId]
        );
    }

    public static function findByNumber(string $orderNumber): ?array
    {
        $order = Database::fetch('SELECT * FROM orders WHERE order_number = ? LIMIT 1', [$orderNumber]);
        if ($order) {
            $order['items'] = Database::fetchAll('SELECT * FROM order_items WHERE order_id = ?', [$order['id']]);
        }
        return $order;
    }

    public static function listByFilter(string $filter = 'all'): array
    {
        $sql = 'SELECT * FROM orders';
        switch ($filter) {
            case 'incomplete':
                $sql .= " WHERE order_status = 'incomplete'";
                break;
            case 'success':
                $sql .= " WHERE order_status = 'delivered'";
                break;
            case 'due':
                $sql .= ' WHERE due_amount > 0';
                break;
        }
        $sql .= ' ORDER BY id DESC';
        return Database::fetchAll($sql);
    }

    public static function fraudCheckByPhone(string $phone): array
    {
        $total = Database::fetch('SELECT COUNT(*) AS cnt, COALESCE(SUM(total),0) AS amt FROM orders WHERE phone = ?', [$phone]);
        $delivered = Database::fetch("SELECT COUNT(*) AS cnt FROM orders WHERE phone = ? AND order_status = 'delivered'", [$phone]);
        $cancelled = Database::fetch("SELECT COUNT(*) AS cnt FROM orders WHERE phone = ? AND order_status IN ('cancelled','returned')", [$phone]);

        $totalCnt = (int) ($total['cnt'] ?? 0);
        $delivCnt = (int) ($delivered['cnt'] ?? 0);
        $cancCnt = (int) ($cancelled['cnt'] ?? 0);
        $cancelRate = $totalCnt > 0 ? round(($cancCnt / $totalCnt) * 100, 1) : 0.0;

        $risk = 'Low';
        if ($cancCnt >= 3 || ($totalCnt >= 2 && $cancelRate >= 50)) {
            $risk = 'High';
        } elseif ($cancCnt >= 1 || ($totalCnt >= 1 && $cancelRate >= 25)) {
            $risk = 'Medium';
        }

        return [
            'phone' => $phone,
            'total_orders' => $totalCnt,
            'total_amount' => (float) ($total['amt'] ?? 0),
            'delivered' => $delivCnt,
            'cancelled_returned' => $cancCnt,
            'cancel_rate' => $cancelRate,
            'risk_level' => $risk,
        ];
    }

    public static function summaryStats(): array
    {
        $sales = Database::fetch("SELECT COALESCE(SUM(total),0) AS total_sales, COALESCE(SUM(due_amount),0) AS total_due, COUNT(*) AS total_orders FROM orders WHERE order_status != 'cancelled'");
        $products = Database::fetch('SELECT COUNT(*) AS cnt FROM products');
        $lowStock = Database::fetch('SELECT COUNT(*) AS cnt FROM products WHERE stock <= low_stock_alert');
        $users = Database::fetch("SELECT
            SUM(role = 'customer') AS customers,
            SUM(role = 'reseller') AS resellers,
            SUM(role = 'wholesaler') AS wholesalers
            FROM users");
        $visitors = Database::fetch('SELECT COUNT(*) AS cnt FROM live_visitors WHERE last_seen >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)');

        return [
            'total_sales' => (float) ($sales['total_sales'] ?? 0),
            'total_due' => (float) ($sales['total_due'] ?? 0),
            'total_orders' => (int) ($sales['total_orders'] ?? 0),
            'total_products' => (int) ($products['cnt'] ?? 0),
            'low_stock' => (int) ($lowStock['cnt'] ?? 0),
            'customers' => (int) ($users['customers'] ?? 0),
            'resellers' => (int) ($users['resellers'] ?? 0),
            'wholesalers' => (int) ($users['wholesalers'] ?? 0),
            'live_visitors' => (int) ($visitors['cnt'] ?? 0),
        ];
    }
}
