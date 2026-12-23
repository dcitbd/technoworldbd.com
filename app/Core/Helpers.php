<?php
declare(strict_types=1);

namespace App\Core;

class Helpers
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function baseUrl(string $path = ''): string
    {
        $base = rtrim($GLOBALS['APP_CONFIG']['app']['url'] ?? '', '/');
        if ($path === '') {
            return $base;
        }
        return $base . '/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        return self::baseUrl('public/' . ltrim($path, '/'));
    }

    public static function redirect(string $path): never
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            header('Location: ' . $path);
        } else {
            header('Location: ' . self::baseUrl($path));
        }
        exit;
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="' . self::e(self::csrfToken()) . '">';
    }

    public static function verifyCsrf(): bool
    {
        $sent = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $stored = $_SESSION['_csrf_token'] ?? '';
        return $sent !== '' && $stored !== '' && hash_equals($stored, (string) $sent);
    }

    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        if (isset($_SESSION['_flash'][$key])) {
            $msg = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $msg;
        }
        return null;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\p{Bengali}\s-]/u', '', $text) ?? $text;
        $text = preg_replace('/[\s-]+/', '-', $text) ?? $text;
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . time();
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '880') && strlen($digits) === 13) {
            return '0' . substr($digits, 3);
        }
        if (str_starts_with($digits, '1') && strlen($digits) === 10) {
            return '0' . $digits;
        }
        return $digits;
    }

    public static function money(float|int|string $amount): string
    {
        $currency = $GLOBALS['APP_CONFIG']['app']['currency'] ?? '৳';
        return $currency . number_format((float) $amount, 0);
    }

    public static function discountPercent(float|int|string $regular, float|int|string|null $sale): int
    {
        $r = (float) $regular;
        $s = (float) ($sale ?? 0);
        if ($r <= 0 || $s <= 0 || $s >= $r) {
            return 0;
        }
        return (int) round((($r - $s) / $r) * 100);
    }

    public static function getSettings(): array
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $cache = [];
        try {
            $rows = Database::fetchAll('SELECT setting_key, setting_value FROM settings');
            foreach ($rows as $r) {
                $cache[$r['setting_key']] = $r['setting_value'];
            }
        } catch (\Throwable $e) {
            $cache = [
                'site_name' => 'Techno World BD',
                'site_name_bn' => 'টেকনো ওয়ার্ল্ড বি.ডি',
                'phone' => '+880 1351-003958',
                'email' => 'contact@technoworldbd.com',
                'notice_text' => 'টেকনো ওয়ার্ল্ড বি.ডি তে স্বাগতম।',
            ];
        }
        return $cache;
    }

    public static function setting(string $key, string $default = ''): string
    {
        $all = self::getSettings();
        return isset($all[$key]) ? (string) $all[$key] : $default;
    }

    public static function uploadImage(array $file, string $subDir = 'products'): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            return null;
        }
        $targetDir = BASE_PATH . '/storage/uploads/' . trim($subDir, '/');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $filename = uniqid('tw_', true) . '.' . $ext;
        $dest = $targetDir . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return 'storage/uploads/' . trim($subDir, '/') . '/' . $filename;
        }
        return null;
    }

    public static function sendMail(string $to, string $subject, string $htmlBody): bool
    {
        $fromEmail = $GLOBALS['APP_CONFIG']['mail']['from_email'] ?? 'contact@technoworldbd.com';
        $fromName = $GLOBALS['APP_CONFIG']['mail']['from_name'] ?? 'Techno World BD';
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            "From: {$fromName} <{$fromEmail}>",
            "Reply-To: {$fromEmail}",
        ];
        return @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
    }

    public static function auditLog(string $action, ?int $userId = null, ?string $label = null): void
    {
        try {
            $uid = $userId ?? ($_SESSION['user']['id'] ?? null);
            $lbl = $label ?? ($_SESSION['user']['name'] ?? 'Guest');
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            Database::query(
                'INSERT INTO audit_logs (user_id, user_label, action, ip_address) VALUES (?, ?, ?, ?)',
                [$uid, $lbl, $action, $ip]
            );
        } catch (\Throwable $e) {
            // Non-fatal
        }
    }

    public static function trackVisitor(string $page): void
    {
        $sid = session_id();
        if ($sid === '') {
            return;
        }
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250);
        Database::query(
            'INSERT INTO live_visitors (session_id, ip_address, current_page, user_agent, last_seen)
             VALUES (?, ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE ip_address = VALUES(ip_address), current_page = VALUES(current_page), last_seen = NOW()',
            [$sid, $ip, substr($page, 0, 250), $ua]
        );
    }

    public static function jsonResponse(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function productImage(?string $path): string
    {
        if ($path === null || trim($path) === '') {
            return self::asset('images/logo.jpg');
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return self::baseUrl($path);
    }

    public static function paginationLinks(int $current, int $totalPages, array $query = []): string
    {
        if ($totalPages <= 1) {
            return '';
        }
        $build = static function (int $p) use ($query): string {
            $query['page'] = $p;
            return '?' . http_build_query($query);
        };
        $html = '<nav class="pagination" aria-label="Pagination">';
        if ($current > 1) {
            $html .= '<a href="' . self::e($build($current - 1)) . '">&lt;</a>';
        }
        $pages = [];
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i <= 3 || $i > $totalPages - 2 || abs($i - $current) <= 1) {
                $pages[] = $i;
            }
        }
        $pages = array_values(array_unique($pages));
        $prev = 0;
        foreach ($pages as $p) {
            if ($prev && $p > $prev + 1) {
                $html .= '<span class="dots">......</span>';
            }
            $active = $p === $current ? ' class="active"' : '';
            $html .= '<a' . $active . ' href="' . self::e($build($p)) . '">' . $p . '</a>';
            $prev = $p;
        }
        if ($current < $totalPages) {
            $html .= '<a href="' . self::e($build($current + 1)) . '">&gt;</a>';
        }
        $html .= '</nav>';
        return $html;
    }
}
