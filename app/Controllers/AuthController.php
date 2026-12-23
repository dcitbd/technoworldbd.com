<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Helpers;
use App\Core\View;

class AuthController
{
    public function showLogin(string $role): void
    {
        if (!in_array($role, ['customer', 'reseller', 'wholesaler', 'admin'], true)) {
            $role = 'customer';
        }
        View::render('public/auth_login', [
            'pageTitle' => ucfirst($role) . ' Login — Techno World BD',
            'role' => $role,
        ]);
    }

    public function login(string $role): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::flash('error', 'সেশন মেয়াদোত্তীর্ণ হয়েছে, আবার চেষ্টা করুন।');
            Helpers::redirect('/login/' . $role);
        }
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $res = Auth::attempt($identifier, $password, $role);
        if (!$res['ok']) {
            Helpers::flash('error', $res['message']);
            Helpers::redirect('/login/' . $role);
        }

        $target = match ($role) {
            'admin' => '/admin/dashboard',
            'reseller' => '/reseller/dashboard',
            'wholesaler' => '/wholesaler/dashboard',
            default => '/customer/dashboard',
        };
        Helpers::redirect($target);
    }

    public function showRegister(string $role): void
    {
        if (!in_array($role, ['customer', 'reseller', 'wholesaler'], true)) {
            $role = 'customer';
        }
        View::render('public/auth_register', [
            'pageTitle' => ucfirst($role) . ' Register — Techno World BD',
            'role' => $role,
        ]);
    }

    public function register(string $role): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::flash('error', 'সেশন মেয়াদোত্তীর্ণ হয়েছে, আবার চেষ্টা করুন।');
            Helpers::redirect('/register/' . $role);
        }
        $res = Auth::register($_POST, $role);
        if (!$res['ok']) {
            Helpers::flash('error', $res['message']);
            Helpers::redirect('/register/' . $role);
        }
        Helpers::flash('success', $res['message']);
        Helpers::redirect('/login/' . $role);
    }

    public function verifyEmail(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $ok = false;
        $msg = 'ভেরিফিকেশন টোকেন সঠিক নয় বা মেয়াদোত্তীর্ণ।';
        if ($token !== '') {
            $user = Database::fetch('SELECT id, role FROM users WHERE verification_token = ? LIMIT 1', [$token]);
            if ($user) {
                Database::query('UPDATE users SET email_verified_at = NOW(), verification_token = NULL WHERE id = ?', [$user['id']]);
                $ok = true;
                $msg = 'আপনার ইমেইল সফলভাবে ভেরিফাই হয়েছে! এখন লগইন করতে পারবেন।';
            }
        }
        View::render('public/verify_email', [
            'pageTitle' => 'ইমেইল ভেরিফিকেশন — Techno World BD',
            'ok' => $ok,
            'message' => $msg,
        ]);
    }

    public function googleRedirect(): void
    {
        $role = $_GET['role'] ?? 'customer';
        if (!in_array($role, ['customer', 'reseller', 'wholesaler'], true)) {
            $role = 'customer';
        }
        $_SESSION['oauth_role'] = $role;

        $clientId = Helpers::setting('google_client_id', $GLOBALS['APP_CONFIG']['google_oauth']['client_id'] ?? '');
        $redirectUri = Helpers::baseUrl('auth/google/callback');
        if ($clientId === '') {
            Helpers::flash('error', 'Google OAuth Client ID এখনো Admin Settings এ সেট করা হয়নি।');
            Helpers::redirect('/login/' . $role);
        }
        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;
        $params = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
        Helpers::redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    }

    public function googleCallback(): void
    {
        $role = $_SESSION['oauth_role'] ?? 'customer';
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';
        if ($code === '' || empty($_SESSION['oauth_state']) || !hash_equals($_SESSION['oauth_state'], $state)) {
            Helpers::flash('error', 'Google লগইন যাচাই ব্যর্থ হয়েছে।');
            Helpers::redirect('/login/' . $role);
        }
        unset($_SESSION['oauth_state']);

        $clientId = Helpers::setting('google_client_id', $GLOBALS['APP_CONFIG']['google_oauth']['client_id'] ?? '');
        $clientSecret = Helpers::setting('google_client_secret', $GLOBALS['APP_CONFIG']['google_oauth']['client_secret'] ?? '');
        $redirectUri = Helpers::baseUrl('auth/google/callback');

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
            ]),
        ]);
        $resp = curl_exec($ch);
        curl_close($ch);
        $tokenData = json_decode((string) $resp, true);
        $accessToken = $tokenData['access_token'] ?? '';

        if ($accessToken === '') {
            Helpers::flash('error', 'Google টোকেন পাওয়া যায়নি।');
            Helpers::redirect('/login/' . $role);
        }

        $ch2 = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
        curl_setopt_array($ch2, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer {$accessToken}"],
        ]);
        $profileResp = curl_exec($ch2);
        curl_close($ch2);
        $profile = json_decode((string) $profileResp, true);

        $email = strtolower(trim((string) ($profile['email'] ?? '')));
        $googleId = (string) ($profile['id'] ?? '');
        $name = (string) ($profile['name'] ?? 'User');

        if ($email === '' || $googleId === '') {
            Helpers::flash('error', 'Google প্রোফাইল তথ্য পাওয়া যায়নি।');
            Helpers::redirect('/login/' . $role);
        }

        $user = Database::fetch('SELECT * FROM users WHERE google_id = ? OR email = ? LIMIT 1', [$googleId, $email]);
        if ($user) {
            if ($user['role'] !== $role) {
                Helpers::flash('error', 'এই ইমেইলটি অন্য ধরনের অ্যাকাউন্টে নিবন্ধিত। সঠিক পোর্টাল ব্যবহার করুন।');
                Helpers::redirect('/login/' . $role);
            }
            Database::query('UPDATE users SET google_id = ?, email_verified_at = COALESCE(email_verified_at, NOW()), last_login_at = NOW() WHERE id = ?', [$googleId, $user['id']]);
        } else {
            $randPass = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
            Database::query(
                'INSERT INTO users (name, email, password, role, google_id, email_verified_at, status) VALUES (?, ?, ?, ?, ?, NOW(), ?)',
                [$name, $email, $randPass, $role, $googleId, 'active']
            );
            $user = Database::fetch('SELECT * FROM users WHERE id = ?', [Database::lastInsertId()]);
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => $user['username'] ?? null,
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'] ?? null,
            'role' => $user['role'],
            'shop_name' => $user['shop_name'] ?? null,
            'address' => $user['address'] ?? null,
        ];
        Helpers::redirect('/' . $role . '/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect('/');
    }
}
