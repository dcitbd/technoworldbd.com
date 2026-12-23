<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class UserModel
{
    public static function byRole(string $role): array
    {
        return Database::fetchAll('SELECT * FROM users WHERE role = ? ORDER BY id DESC', [$role]);
    }

    public static function findById(int $id): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE id = ? LIMIT 1', [$id]);
    }

    public static function liveVisitors(): array
    {
        return Database::fetchAll(
            'SELECT * FROM live_visitors WHERE last_seen >= DATE_SUB(NOW(), INTERVAL 30 MINUTE) ORDER BY last_seen DESC LIMIT 100'
        );
    }

    public static function auditLogs(int $limit = 100): array
    {
        return Database::fetchAll("SELECT * FROM audit_logs ORDER BY id DESC LIMIT {$limit}");
    }
}
