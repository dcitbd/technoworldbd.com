<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Helpers;
use App\Core\View;
use App\Models\CatalogModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\SupportModel;

class PanelController
{
    private function guard(string $role): array
    {
        Auth::requireRole([$role], '/login/' . $role);
        return Auth::user() ?? [];
    }

    public function dashboard(string $role): void
    {
        $user = $this->guard($role);
        $orders = OrderModel::byUser((int) $user['id']);
        $totalSpent = array_sum(array_map(static fn($o) => (float) $o['total'], $orders));
        View::render('panel/dashboard', [
            'pageTitle' => ucfirst($role) . ' Dashboard — Techno World BD',
            'role' => $role,
            'user' => $user,
            'orderCount' => count($orders),
            'totalSpent' => $totalSpent,
            'recentOrders' => array_slice($orders, 0, 5),
            'cartCount' => CatalogModel::cartCount((int) $user['id'], session_id()),
            'favCount' => CatalogModel::favCount((int) $user['id'], session_id()),
        ], 'layouts/panel');
    }

    public function catalog(string $role): void
    {
        $user = $this->guard($role);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = ProductModel::filter(['q' => trim((string) ($_GET['q'] ?? ''))], $page, 24);
        View::render('panel/catalog', [
            'pageTitle' => ($role === 'wholesaler' ? 'হোলসেলার প্রাইস ক্যাটালগ' : 'রিসেলিং প্রাইস ক্যাটালগ') . ' — Techno World BD',
            'role' => $role,
            'user' => $user,
            'result' => $result,
        ], 'layouts/panel');
    }

    public function orders(string $role): void
    {
        $user = $this->guard($role);
        View::render('panel/orders', [
            'pageTitle' => 'আমার অর্ডারসমূহ — Techno World BD',
            'role' => $role,
            'user' => $user,
            'orders' => OrderModel::byUser((int) $user['id']),
        ], 'layouts/panel');
    }

    public function cart(string $role): void
    {
        $user = $this->guard($role);
        View::render('panel/cart', [
            'pageTitle' => 'কার্ট তালিকা — Techno World BD',
            'role' => $role,
            'user' => $user,
            'items' => CatalogModel::cartItems((int) $user['id'], session_id()),
        ], 'layouts/panel');
    }

    public function favorites(string $role): void
    {
        $user = $this->guard($role);
        View::render('panel/favorites', [
            'pageTitle' => 'ফেভারিট তালিকা — Techno World BD',
            'role' => $role,
            'user' => $user,
            'items' => CatalogModel::favoriteItems((int) $user['id'], session_id()),
        ], 'layouts/panel');
    }

    public function support(string $role): void
    {
        $user = $this->guard($role);
        $messages = SupportModel::conversation((int) $user['id']);
        View::render('panel/support', [
            'pageTitle' => 'সাপোর্ট মেসেঞ্জার — Techno World BD',
            'role' => $role,
            'user' => $user,
            'messages' => $messages,
        ], 'layouts/panel');
    }

    public function sendSupport(string $role): void
    {
        $user = $this->guard($role);
        if (Helpers::verifyCsrf()) {
            SupportModel::sendMessage((int) $user['id'], 'user', (string) ($_POST['message'] ?? ''));
        }
        if (!empty($_POST['ajax'])) {
            Helpers::jsonResponse(['ok' => true, 'messages' => SupportModel::conversation((int) $user['id'])]);
        }
        Helpers::redirect('/' . $role . '/support');
    }

    public function profile(string $role): void
    {
        $user = $this->guard($role);
        $fresh = Database::fetch('SELECT * FROM users WHERE id = ?', [$user['id']]);
        View::render('panel/profile', [
            'pageTitle' => 'প্রোফাইল এবং সেটিংস — Techno World BD',
            'role' => $role,
            'user' => $fresh ?: $user,
        ], 'layouts/panel');
    }

    public function updateProfile(string $role): void
    {
        $user = $this->guard($role);
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/' . $role . '/profile');
        }
        $name = trim($_POST['name'] ?? '');
        $shopName = trim($_POST['shop_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        Database::query(
            'UPDATE users SET name = ?, shop_name = ?, address = ? WHERE id = ?',
            [$name !== '' ? $name : $user['name'], $shopName, $address, $user['id']]
        );
        $_SESSION['user']['name'] = $name !== '' ? $name : $user['name'];
        $_SESSION['user']['shop_name'] = $shopName;
        $_SESSION['user']['address'] = $address;

        $newPass = (string) ($_POST['new_password'] ?? '');
        if (strlen($newPass) >= 6) {
            Database::query('UPDATE users SET password = ? WHERE id = ?', [password_hash($newPass, PASSWORD_BCRYPT), $user['id']]);
        }
        Helpers::flash('success', 'প্রোফাইল তথ্য আপডেট করা হয়েছে।');
        Helpers::redirect('/' . $role . '/profile');
    }
}
