<?php
declare(strict_types=1);

/**
 * Techno World BD — Front Controller (Laravel-Structured MVC for cPanel)
 * Developer: Jainal Abedin (https://jainalabedin.com)
 * CEO, Dream Career IT Bangladesh (https://dcitbd.com)
 */

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

define('BASE_PATH', __DIR__);
define('APP_START', microtime(true));

require_once BASE_PATH . '/config/config.php';

// Simple PSR-4-like autoloader for App\ namespace
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = BASE_PATH . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Dhaka');

if (!empty($config['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

use App\Core\Database;
use App\Core\Router;
use App\Core\Helpers;

// Initialize DB config
Database::configure($config['db']);

// Track live visitor gently (non-blocking)
try {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (!str_starts_with($uriPath, '/api/') && !str_starts_with($uriPath, '/public/') && !str_starts_with($uriPath, '/admin/')) {
        Helpers::trackVisitor($uriPath);
    }
} catch (\Throwable $e) {
    // Ignore visitor tracking failure if DB is not yet installed
}

$router = new Router();
require BASE_PATH . '/routes/web.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

$router->dispatch($method, $uri);
