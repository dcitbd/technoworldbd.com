<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']['id']);
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? 'guest';
    }

    public static function requireRole(array $roles, string $loginRedirect = '/login/customer'): void
    {
        if (!self::check()) {
            Helpers::flash('error', 'অনুগ্রহ করে প্রথমে লগইন করুন।');
            Helpers::redirect($loginRedirect);
        }
        if (!in_array(self::role(), $roles, true)) {
            Helpers::flash('error', 'এই প্যানেলে প্রবেশের অনুমতি আপনার নেই।');
            Helpers::redirect('/');
        }
    }

    /**
     * Strict role-locked login:
     * A customer account CANNOT log in to reseller/wholesaler portal and vice versa.
     */
    public static function attempt(string $identifier, string $password, string $expectedRole): array
    {
        $identifier = trim($identifier);
        $normalizedPhone = Helpers::normalizePhone($identifier);

        $user = Database::fetch(
            'SELECT * FROM users WHERE email = ? OR username = ? OR phone = ? LIMIT 1',
            [$identifier, $identifier, $normalizedPhone]
        );

        if (!$user) {
            return ['ok' => false, 'message' => 'অ্যাকাউন্ট পাওয়া যায়নি।'];
        }

        // Strict role isolation check
        if ($expectedRole === 'admin') {
            if (!in_array($user['role'], ['admin', 'staff'], true)) {
                return ['ok' => false, 'message' => 'এই অ্যাকাউন্টটি এডমিন প্যানেলের জন্য অনুমোদিত নয়।'];
            }
        } elseif ($user['role'] !== $expectedRole) {
            $roleNames = [
                'customer' => 'কাস্টমার',
                'reseller' => 'রিসেলার',
                'wholesaler' => 'হোলসেলার',
            ];
            $targetLabel = $roleNames[$expectedRole] ?? $expectedRole;
            return ['ok' => false, 'message' => "এই নম্বর/ইমেইলটি {$targetLabel} অ্যাকাউন্ট নয়। সঠিক পোর্টাল থেকে লগইন করুন।"];
        }

        if ($user['status'] === 'suspended') {
            return ['ok' => false, 'message' => 'আপনার অ্যাকাউন্টটি স্থগিত করা হয়েছে।'];
        }

        $stored = (string) $user['password'];
        $verified = false;

        if ($stored === 'sha256:9f0d8a7b6c5e4d3a:BOOTSTRAP' && $user['username'] === 'admin-TWBD' && hash_equals('Twbd@2026', $password)) {
            $verified = true;
            // Upgrade bootstrap password to bcrypt immediately
            $newHash = password_hash($password, PASSWORD_BCRYPT);
            Database::query('UPDATE users SET password = ? WHERE id = ?', [$newHash, $user['id']]);
        } elseif (password_verify($password, $stored)) {
            $verified = true;
        }

        if (!$verified) {
            return ['ok' => false, 'message' => 'পাসওয়ার্ড সঠিক নয়।'];
        }

        if ($expectedRole !== 'admin' && empty($user['email_verified_at'])) {
            return ['ok' => false, 'message' => 'লগইন করার আগে আপনার ইমেইল ভেরিফাই করুন।'];
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role'],
            'shop_name' => $user['shop_name'],
            'address' => $user['address'],
        ];

        Database::query('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);
        Helpers::auditLog("Logged in as {$user['role']}", (int) $user['id'], $user['name']);

        return ['ok' => true, 'user' => $_SESSION['user']];
    }

    public static function register(array $data, string $role): array
    {
        if (!in_array($role, ['customer', 'reseller', 'wholesaler'], true)) {
            return ['ok' => false, 'message' => 'অবৈধ অ্যাকাউন্ট টাইপ।'];
        }

        $name = trim($data['name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = Helpers::normalizePhone((string) ($data['phone'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $shopName = trim($data['shop_name'] ?? '');
        $address = trim($data['address'] ?? '');

        if ($name === '' || $email === '' || $phone === '' || strlen($password) < 6) {
            return ['ok' => false, 'message' => 'সকল তথ্য সঠিকভাবে পূরণ করুন (পাসওয়ার্ড কমপক্ষে ৬ অক্ষর)।'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'সঠিক ইমেইল ঠিকানা দিন।'];
        }

        // Strict uniqueness across ALL account roles
        $existing = Database::fetch(
            'SELECT id, role FROM users WHERE phone = ? OR email = ? LIMIT 1',
            [$phone, $email]
        );
        if ($existing) {
            return ['ok' => false, 'message' => 'এই মোবাইল নম্বর অথবা ইমেইল দিয়ে ইতিমধ্যেই একটি অ্যাকাউন্ট খোলা আছে। একই নম্বর দিয়ে একাধিক অ্যাকাউন্ট খোলা যাবে না।'];
        }

        $token = bin2hex(random_bytes(24));
        $hash = password_hash($password, PASSWORD_BCRYPT);

        Database::query(
            'INSERT INTO users (name, email, phone, password, role, shop_name, address, verification_token, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$name, $email, $phone, $hash, $role, $shopName !== '' ? $shopName : null, $address !== '' ? $address : null, $token, 'active']
        );

        $verifyUrl = Helpers::baseUrl('verify-email?token=' . urlencode($token));
        $subject = 'Techno World BD — ইমেইল ভেরিফিকেশন';
        $body = "<div style='font-family:sans-serif;padding:20px;'>"
            . "<h2>টেকনো ওয়ার্ল্ড বি.ডি তে স্বাগতম, " . Helpers::e($name) . "!</h2>"
            . "<p>আপনার অ্যাকাউন্টটি সক্রিয় করতে নিচের লিংকে ক্লিক করুন:</p>"
            . "<p><a href='{$verifyUrl}' style='display:inline-block;padding:12px 20px;background:#0284c7;color:#fff;border-radius:8px;text-decoration:none;'>ইমেইল ভেরিফাই করুন</a></p>"
            . "<p>অথবা লিংক কপি করুন: {$verifyUrl}</p>"
            . "</div>";
        Helpers::sendMail($email, $subject, $body);

        Helpers::auditLog("Registered new {$role}: {$email}", (int) Database::lastInsertId(), $name);

        return ['ok' => true, 'verify_url' => $verifyUrl, 'message' => 'রেজিস্ট্রেশন সম্পন্ন হয়েছে! আপনার ইমেইলে ভেরিফিকেশন লিংক পাঠানো হয়েছে।'];
    }

    public static function logout(): void
    {
        if (self::check()) {
            Helpers::auditLog('Logged out');
        }
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
