<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class SupportModel
{
    public static function conversation(int $userId): array
    {
        return Database::fetchAll(
            'SELECT * FROM support_messages WHERE user_id = ? ORDER BY id ASC',
            [$userId]
        );
    }

    public static function sendMessage(int $userId, string $senderRole, string $message): void
    {
        $message = trim($message);
        if ($message === '') {
            return;
        }
        Database::query(
            'INSERT INTO support_messages (user_id, sender_role, message) VALUES (?, ?, ?)',
            [$userId, $senderRole, $message]
        );
    }

    public static function threadsForAdmin(): array
    {
        return Database::fetchAll(
            "SELECT u.id, u.name, u.role, u.phone, u.email,
                    MAX(s.created_at) AS last_at,
                    SUM(CASE WHEN s.sender_role = 'user' AND s.is_read = 0 THEN 1 ELSE 0 END) AS unread_count
             FROM support_messages s
             JOIN users u ON u.id = s.user_id
             GROUP BY u.id, u.name, u.role, u.phone, u.email
             ORDER BY last_at DESC"
        );
    }
}
