<?php
declare(strict_types=1);

/**
 * Techno World BD — CLI Helper (Laravel-style artisan.php)
 * Usage:
 *   php artisan.php backup
 *   php artisan.php reset-admin
 */

if (PHP_SAPI !== 'cli') {
    exit("CLI only.\n");
}

require __DIR__ . '/config/config.php';
require __DIR__ . '/app/Core/Database.php';

use App\Core\Database;
Database::configure($config['db']);

$cmd = $argv[1] ?? 'help';

switch ($cmd) {
    case 'backup':
        $file = __DIR__ . '/storage/backups/db_backup_' . date('Ymd_His') . '.sql';
        $pdo = Database::getInstance();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $dump = "-- Techno World BD DB Backup " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        foreach ($tables as $t) {
            $create = $pdo->query("SHOW CREATE TABLE `{$t}`")->fetch(PDO::FETCH_NUM);
            $dump .= "DROP TABLE IF EXISTS `{$t}`;\n" . $create[1] . ";\n\n";
            $rows = $pdo->query("SELECT * FROM `{$t}`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = '`' . implode('`,`', array_keys($row)) . '`';
                $vals = array_map(static fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                $dump .= "INSERT INTO `{$t}` ({$cols}) VALUES (" . implode(',', $vals) . ");\n";
            }
            $dump .= "\n";
        }
        $dump .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($file, $dump);
        echo "Backup created: {$file}\n";
        break;

    case 'reset-admin':
        $pdo = Database::getInstance();
        $hash = password_hash('Twbd@2026', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin-TWBD'");
        $stmt->execute([$hash]);
        echo "Admin password reset to Twbd@2026\n";
        break;

    default:
        echo "Available commands:\n  php artisan.php backup\n  php artisan.php reset-admin\n";
}
