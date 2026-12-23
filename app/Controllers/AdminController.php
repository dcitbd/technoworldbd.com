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
use App\Models\UserModel;

class AdminController
{
    private function guard(): array
    {
        Auth::requireRole(['admin', 'staff'], '/login/admin');
        return Auth::user() ?? [];
    }

    public function dashboard(): void
    {
        $this->guard();
        View::render('admin/dashboard', [
            'pageTitle' => 'এডমিন ড্যাশবোর্ড — Techno World BD',
            'stats' => OrderModel::summaryStats(),
            'recentOrders' => array_slice(OrderModel::listByFilter('all'), 0, 8),
            'lowStock' => array_slice(ProductModel::allAdmin('low_stock'), 0, 6),
        ], 'layouts/admin');
    }

    // 2. Product Management
    public function products(string $filter = 'all'): void
    {
        $this->guard();
        $titles = [
            'all' => 'প্রোডাক্ট লিস্ট',
            'low_stock' => 'লো স্টক প্রোডাক্ট',
            'issues' => 'সমস্যাযুক্ত প্রোডাক্ট',
        ];
        View::render('admin/products', [
            'pageTitle' => ($titles[$filter] ?? 'প্রোডাক্ট লিস্ট') . ' — Admin',
            'filter' => $filter,
            'products' => ProductModel::allAdmin($filter),
        ], 'layouts/admin');
    }

    public function productForm(?string $id = null): void
    {
        $this->guard();
        $product = $id ? ProductModel::findById((int) $id) : null;
        View::render('admin/product_form', [
            'pageTitle' => ($product ? 'প্রোডাক্ট এডিট' : 'নতুন প্রোডাক্ট যোগ করুন') . ' — Admin',
            'product' => $product,
            'brands' => CatalogModel::brands(false),
            'categories' => CatalogModel::categories(false),
            'variants' => Database::fetchAll('SELECT * FROM variants ORDER BY type, name'),
        ], 'layouts/admin');
    }

    public function saveProduct(): void
    {
        $this->guard();
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/admin/products');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? ('SKU-' . time()));
        $slug = trim($_POST['slug'] ?? '') ?: Helpers::slugify($name . '-' . substr(uniqid(), -4));
        $brandId = (int) ($_POST['brand_id'] ?? 0) ?: null;
        $catId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $regular = (float) ($_POST['regular_price'] ?? 0);
        $sale = $_POST['sale_price'] !== '' ? (float) $_POST['sale_price'] : null;
        $reseller = (float) ($_POST['reseller_price'] ?? 0);
        $wholesale = (float) ($_POST['wholesale_price'] ?? 0);
        $wholesaleMin = max(1, (int) ($_POST['wholesale_min_qty'] ?? 3));
        $stock = (int) ($_POST['stock'] ?? 0);
        $lowStock = (int) ($_POST['low_stock_alert'] ?? 5);
        $shortDesc = trim($_POST['short_description'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $isTrending = !empty($_POST['is_trending']) ? 1 : 0;
        $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
        $isNew = !empty($_POST['is_new']) ? 1 : 0;
        $hasIssue = !empty($_POST['has_issue']) ? 1 : 0;
        $issueNote = trim($_POST['issue_note'] ?? '');
        $status = $_POST['status'] ?? 'active';

        $uploaded = isset($_FILES['image']) ? Helpers::uploadImage($_FILES['image'], 'products') : null;
        $imageUrl = $uploaded ?: (trim($_POST['image_url'] ?? '') ?: null);

        if ($id > 0) {
            if ($imageUrl !== null) {
                Database::query(
                    'UPDATE products SET sku=?, name=?, slug=?, brand_id=?, category_id=?, short_description=?, description=?, image=?, regular_price=?, sale_price=?, reseller_price=?, wholesale_price=?, wholesale_min_qty=?, stock=?, low_stock_alert=?, is_trending=?, is_featured=?, is_new=?, has_issue=?, issue_note=?, status=? WHERE id=?',
                    [$sku, $name, $slug, $brandId, $catId, $shortDesc, $desc, $imageUrl, $regular, $sale, $reseller, $wholesale, $wholesaleMin, $stock, $lowStock, $isTrending, $isFeatured, $isNew, $hasIssue, $issueNote, $status, $id]
                );
            } else {
                Database::query(
                    'UPDATE products SET sku=?, name=?, slug=?, brand_id=?, category_id=?, short_description=?, description=?, regular_price=?, sale_price=?, reseller_price=?, wholesale_price=?, wholesale_min_qty=?, stock=?, low_stock_alert=?, is_trending=?, is_featured=?, is_new=?, has_issue=?, issue_note=?, status=? WHERE id=?',
                    [$sku, $name, $slug, $brandId, $catId, $shortDesc, $desc, $regular, $sale, $reseller, $wholesale, $wholesaleMin, $stock, $lowStock, $isTrending, $isFeatured, $isNew, $hasIssue, $issueNote, $status, $id]
                );
            }
            Helpers::auditLog("Updated product #{$id}: {$name}");
        } else {
            Database::query(
                'INSERT INTO products (sku, name, slug, brand_id, category_id, short_description, description, image, regular_price, sale_price, reseller_price, wholesale_price, wholesale_min_qty, stock, low_stock_alert, is_trending, is_featured, is_new, has_issue, issue_note, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$sku, $name, $slug, $brandId, $catId, $shortDesc, $desc, $imageUrl, $regular, $sale, $reseller, $wholesale, $wholesaleMin, $stock, $lowStock, $isTrending, $isFeatured, $isNew, $hasIssue, $issueNote, $status]
            );
            Helpers::auditLog("Added product: {$name}");
        }
        Helpers::flash('success', 'প্রোডাক্ট সংরক্ষিত হয়েছে।');
        Helpers::redirect('/admin/products');
    }

    public function deleteProduct(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $id = (int) ($_POST['id'] ?? 0);
            Database::query('DELETE FROM products WHERE id = ?', [$id]);
            Helpers::auditLog("Deleted product #{$id}");
        }
        Helpers::redirect('/admin/products');
    }

    public function bulkProducts(): void
    {
        $this->guard();
        View::render('admin/products_bulk', ['pageTitle' => 'বাল্ক প্রোডাক্ট আপলোড — Admin'], 'layouts/admin');
    }

    public function importBulkProducts(): void
    {
        $this->guard();
        if (!Helpers::verifyCsrf() || empty($_FILES['csv_file']['tmp_name'])) {
            Helpers::flash('error', 'সঠিক CSV ফাইল নির্বাচন করুন।');
            Helpers::redirect('/admin/products/bulk');
        }
        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $imported = 0;
        if ($handle) {
            $header = fgetcsv($handle);
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 3) {
                    continue;
                }
                $sku = trim($row[0] ?? ('SKU-' . uniqid()));
                $name = trim($row[1] ?? '');
                if ($name === '') {
                    continue;
                }
                $slug = Helpers::slugify($name . '-' . substr(uniqid(), -4));
                $regular = (float) ($row[2] ?? 0);
                $sale = isset($row[3]) && $row[3] !== '' ? (float) $row[3] : null;
                $reseller = (float) ($row[4] ?? $regular);
                $wholesale = (float) ($row[5] ?? $regular);
                $stock = (int) ($row[6] ?? 0);
                try {
                    Database::query(
                        'INSERT IGNORE INTO products (sku, name, slug, regular_price, sale_price, reseller_price, wholesale_price, stock, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [$sku, $name, $slug, $regular, $sale, $reseller, $wholesale, $stock, 'active']
                    );
                    $imported++;
                } catch (\Throwable $e) {
                    continue;
                }
            }
            fclose($handle);
        }
        Helpers::auditLog("Bulk imported {$imported} products via CSV");
        Helpers::flash('success', "{$imported} টি প্রোডাক্ট সফলভাবে ইম্পোর্ট হয়েছে।");
        Helpers::redirect('/admin/products');
    }

    // 3. Brands, Categories & Variants
    public function brands(): void
    {
        $this->guard();
        View::render('admin/brands', [
            'pageTitle' => 'ব্র্যান্ড ম্যানেজমেন্ট — Admin',
            'brands' => CatalogModel::brands(false),
        ], 'layouts/admin');
    }

    public function saveBrand(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $name = trim($_POST['name'] ?? '');
            $slug = Helpers::slugify($name);
            $top = !empty($_POST['is_weekly_top']) ? 1 : 0;
            $img = isset($_FILES['image']) ? Helpers::uploadImage($_FILES['image'], 'brands') : null;
            Database::query('INSERT INTO brands (name, slug, image, is_weekly_top, status) VALUES (?, ?, ?, ?, ?)', [$name, $slug, $img, $top, 'active']);
            Helpers::auditLog("Added brand: {$name}");
        }
        Helpers::redirect('/admin/brands');
    }

    public function categories(): void
    {
        $this->guard();
        View::render('admin/categories', [
            'pageTitle' => 'ক্যাটাগরি ম্যানেজমেন্ট — Admin',
            'categories' => CatalogModel::categories(false),
        ], 'layouts/admin');
    }

    public function saveCategory(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $name = trim($_POST['name'] ?? '');
            $slug = Helpers::slugify($name);
            $pop = !empty($_POST['is_popular']) ? 1 : 0;
            $img = isset($_FILES['image']) ? Helpers::uploadImage($_FILES['image'], 'categories') : null;
            Database::query('INSERT INTO categories (name, slug, image, is_popular, status) VALUES (?, ?, ?, ?, ?)', [$name, $slug, $img, $pop, 'active']);
            Helpers::auditLog("Added category: {$name}");
        }
        Helpers::redirect('/admin/categories');
    }

    public function variants(): void
    {
        $this->guard();
        View::render('admin/variants', [
            'pageTitle' => 'ভেরিয়েন্ট কালার ও সাইজ — Admin',
            'variants' => Database::fetchAll('SELECT * FROM variants ORDER BY type, id DESC'),
        ], 'layouts/admin');
    }

    public function saveVariant(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $type = ($_POST['type'] ?? 'color') === 'size' ? 'size' : 'color';
            $name = trim($_POST['name'] ?? '');
            $code = trim($_POST['code'] ?? '');
            Database::query('INSERT INTO variants (type, name, code) VALUES (?, ?, ?)', [$type, $name, $code]);
        }
        Helpers::redirect('/admin/variants');
    }

    // 4. Promotions
    public function banners(): void
    {
        $this->guard();
        View::render('admin/banners', [
            'pageTitle' => 'ব্যানার ম্যানেজমেন্ট — Admin',
            'banners' => Database::fetchAll('SELECT * FROM banners ORDER BY placement, sort_order ASC, id DESC'),
        ], 'layouts/admin');
    }

    public function saveBanner(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $link = trim($_POST['link_url'] ?? '');
            $placement = $_POST['placement'] ?? 'hero_main';
            $img = (isset($_FILES['image']) ? Helpers::uploadImage($_FILES['image'], 'banners') : null) ?: trim($_POST['image_url'] ?? '');
            if ($img !== '') {
                Database::query('INSERT INTO banners (title, subtitle, image, link_url, placement, status) VALUES (?, ?, ?, ?, ?, ?)', [$title, $subtitle, $img, $link, $placement, 'active']);
            }
        }
        Helpers::redirect('/admin/banners');
    }

    public function ads(): void
    {
        $this->guard();
        View::render('admin/ads', [
            'pageTitle' => 'অ্যাডস ম্যানেজমেন্ট — Admin',
            'ads' => Database::fetchAll('SELECT * FROM ads ORDER BY slot, id DESC'),
        ], 'layouts/admin');
    }

    public function saveAd(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $title = trim($_POST['title'] ?? '');
            $link = trim($_POST['link_url'] ?? '');
            $slot = $_POST['slot'] ?? 'ads1';
            $img = (isset($_FILES['image']) ? Helpers::uploadImage($_FILES['image'], 'ads') : null) ?: trim($_POST['image_url'] ?? '');
            if ($img !== '') {
                Database::query('INSERT INTO ads (title, image, link_url, slot, status) VALUES (?, ?, ?, ?, ?)', [$title, $img, $link, $slot, 'active']);
            }
        }
        Helpers::redirect('/admin/ads');
    }

    public function landingPages(): void
    {
        $this->guard();
        View::render('admin/landing_pages', [
            'pageTitle' => 'ল্যান্ডিং পেজসমূহ — Admin',
            'pages' => Database::fetchAll('SELECT * FROM landing_pages ORDER BY id DESC'),
        ], 'layouts/admin');
    }

    public function saveLandingPage(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $title = trim($_POST['title'] ?? '');
            $slug = Helpers::slugify($title);
            $content = (string) ($_POST['content_html'] ?? '');
            $pids = trim($_POST['product_ids'] ?? '');
            $img = isset($_FILES['hero_image']) ? Helpers::uploadImage($_FILES['hero_image'], 'landing') : null;
            Database::query('INSERT INTO landing_pages (title, slug, hero_image, content_html, product_ids, status) VALUES (?, ?, ?, ?, ?, ?)', [$title, $slug, $img, $content, $pids, 'active']);
        }
        Helpers::redirect('/admin/landing-pages');
    }

    // 5. Orders
    public function orders(string $filter = 'all'): void
    {
        $this->guard();
        View::render('admin/orders', [
            'pageTitle' => 'অর্ডার ম্যানেজমেন্ট — Admin',
            'filter' => $filter,
            'orders' => OrderModel::listByFilter($filter),
            'couriers' => Database::fetchAll("SELECT * FROM couriers WHERE status = 'active'"),
        ], 'layouts/admin');
    }

    public function updateOrderStatus(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $id = (int) ($_POST['order_id'] ?? 0);
            $status = $_POST['order_status'] ?? 'pending';
            $paid = (float) ($_POST['paid_amount'] ?? 0);
            $courier = trim($_POST['courier_name'] ?? '');
            $tracking = trim($_POST['tracking_code'] ?? '');
            $order = Database::fetch('SELECT total FROM orders WHERE id = ?', [$id]);
            if ($order) {
                $due = max(0, (float) $order['total'] - $paid);
                Database::query(
                    'UPDATE orders SET order_status = ?, paid_amount = ?, due_amount = ?, courier_name = ?, tracking_code = ? WHERE id = ?',
                    [$status, $paid, $due, $courier, $tracking, $id]
                );
                Helpers::auditLog("Updated order #{$id} to {$status}");
            }
        }
        Helpers::redirect($_SERVER['HTTP_REFERER'] ?? '/admin/orders');
    }

    public function createOrder(): void
    {
        $this->guard();
        View::render('admin/order_create', [
            'pageTitle' => 'নতুন অর্ডার তৈরি করুন — Admin',
            'products' => ProductModel::allAdmin('all'),
            'areas' => Database::fetchAll("SELECT * FROM delivery_areas WHERE status = 'active'"),
        ], 'layouts/admin');
    }

    public function storeManualOrder(): void
    {
        $this->guard();
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/admin/orders/create');
        }
        $name = trim($_POST['customer_name'] ?? '');
        $phone = Helpers::normalizePhone((string) ($_POST['phone'] ?? ''));
        $address = trim($_POST['address'] ?? '');
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $fee = (float) ($_POST['delivery_fee'] ?? 0);
        $paid = (float) ($_POST['paid_amount'] ?? 0);
        $p = ProductModel::findById($productId);
        if (!$p || $name === '' || $phone === '') {
            Helpers::flash('error', 'সঠিক তথ্য দিন।');
            Helpers::redirect('/admin/orders/create');
        }
        $unit = ProductModel::effectivePrice($p, 'customer');
        $subtotal = $unit * $qty;
        $total = $subtotal + $fee;
        $due = max(0, $total - $paid);
        $orderNo = OrderModel::generateOrderNumber();
        Database::query(
            'INSERT INTO orders (order_number, order_role, customer_name, phone, address, delivery_fee, subtotal, total, paid_amount, due_amount, payment_method, order_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$orderNo, 'customer', $name, $phone, $address, $fee, $subtotal, $total, $paid, $due, 'cod', 'confirmed']
        );
        $oid = (int) Database::lastInsertId();
        Database::query('INSERT INTO order_items (order_id, product_id, product_name, unit_price, qty, line_total) VALUES (?, ?, ?, ?, ?, ?)', [$oid, $p['id'], $p['name'], $unit, $qty, $subtotal]);
        Helpers::auditLog("Admin created order {$orderNo}");
        Helpers::redirect('/admin/orders');
    }

    public function customOrders(): void
    {
        $this->guard();
        View::render('admin/custom_orders', [
            'pageTitle' => 'কাস্টম অর্ডারসমূহ — Admin',
            'orders' => Database::fetchAll('SELECT * FROM custom_orders ORDER BY id DESC'),
        ], 'layouts/admin');
    }

    // 6. Users, Visitors, Fraud Check, Reviews
    public function users(string $role): void
    {
        $this->guard();
        View::render('admin/users', [
            'pageTitle' => ucfirst($role) . ' তালিকা — Admin',
            'role' => $role,
            'users' => UserModel::byRole($role),
        ], 'layouts/admin');
    }

    public function visitors(): void
    {
        $this->guard();
        View::render('admin/visitors', [
            'pageTitle' => 'লাইভ ভিজিটর — Admin',
            'visitors' => UserModel::liveVisitors(),
        ], 'layouts/admin');
    }

    public function fraudCheck(): void
    {
        $this->guard();
        $phone = Helpers::normalizePhone((string) ($_GET['phone'] ?? ''));
        $result = $phone !== '' ? OrderModel::fraudCheckByPhone($phone) : null;
        View::render('admin/fraud_check', [
            'pageTitle' => 'ফ্রড চেক — Admin',
            'phone' => $phone,
            'result' => $result,
        ], 'layouts/admin');
    }

    public function reviews(): void
    {
        $this->guard();
        $reviews = Database::fetchAll(
            'SELECT r.*, p.name AS product_name FROM reviews r JOIN products p ON p.id = r.product_id ORDER BY r.id DESC'
        );
        View::render('admin/reviews', [
            'pageTitle' => 'রিভিউ ম্যানেজমেন্ট — Admin',
            'reviews' => $reviews,
        ], 'layouts/admin');
    }

    // 7. Report Center
    public function reports(): void
    {
        $this->guard();
        $daily = Database::fetchAll(
            "SELECT DATE(created_at) AS d, COUNT(*) AS orders_cnt, COALESCE(SUM(total),0) AS sales
             FROM orders WHERE order_status != 'cancelled'
             GROUP BY DATE(created_at) ORDER BY d DESC LIMIT 14"
        );
        View::render('admin/reports', [
            'pageTitle' => 'রিপোর্ট সেন্টার — Admin',
            'stats' => OrderModel::summaryStats(),
            'daily' => $daily,
        ], 'layouts/admin');
    }

    // Support Inbox
    public function support(): void
    {
        $this->guard();
        $threads = SupportModel::threadsForAdmin();
        $activeUserId = (int) ($_GET['user_id'] ?? ($threads[0]['id'] ?? 0));
        $messages = $activeUserId > 0 ? SupportModel::conversation($activeUserId) : [];
        if ($activeUserId > 0) {
            Database::query("UPDATE support_messages SET is_read = 1 WHERE user_id = ? AND sender_role = 'user'", [$activeUserId]);
        }
        View::render('admin/support', [
            'pageTitle' => 'সাপোর্ট ইনবক্স — Admin',
            'threads' => $threads,
            'activeUserId' => $activeUserId,
            'messages' => $messages,
        ], 'layouts/admin');
    }

    public function replySupport(): void
    {
        $this->guard();
        $uid = (int) ($_POST['user_id'] ?? 0);
        if (Helpers::verifyCsrf() && $uid > 0) {
            SupportModel::sendMessage($uid, 'admin', (string) ($_POST['message'] ?? ''));
        }
        Helpers::redirect('/admin/support?user_id=' . $uid);
    }

    // Backup System
    public function backup(): void
    {
        $this->guard();
        $dir = BASE_PATH . '/storage/backups';
        $files = is_dir($dir) ? array_values(array_diff(scandir($dir), ['.', '..', '.gitkeep'])) : [];
        rsort($files);
        View::render('admin/backup', [
            'pageTitle' => 'ডাটাবেস ব্যাকআপ সিস্টেম — Admin',
            'files' => $files,
        ], 'layouts/admin');
    }

    public function createBackup(): void
    {
        $this->guard();
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/admin/backup');
        }
        $pdo = Database::getInstance();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        $dump = "-- Techno World BD DB Backup " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        foreach ($tables as $t) {
            $create = $pdo->query("SHOW CREATE TABLE `{$t}`")->fetch(\PDO::FETCH_NUM);
            $dump .= "DROP TABLE IF EXISTS `{$t}`;\n" . $create[1] . ";\n\n";
            $rows = $pdo->query("SELECT * FROM `{$t}`")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = '`' . implode('`,`', array_keys($row)) . '`';
                $vals = array_map(static fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                $dump .= "INSERT INTO `{$t}` ({$cols}) VALUES (" . implode(',', $vals) . ");\n";
            }
            $dump .= "\n";
        }
        $dump .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $filename = 'twbd_backup_' . date('Ymd_His') . '.sql';
        file_put_contents(BASE_PATH . '/storage/backups/' . $filename, $dump);
        Helpers::auditLog("Created DB backup: {$filename}");
        Helpers::flash('success', "ব্যাকআপ তৈরি হয়েছে: {$filename}");
        Helpers::redirect('/admin/backup');
    }

    public function downloadBackup(string $filename): void
    {
        $this->guard();
        $safe = basename($filename);
        $path = BASE_PATH . '/storage/backups/' . $safe;
        if (!is_file($path)) {
            Helpers::redirect('/admin/backup');
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safe . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    // 8. Settings Hub (8.1 - 8.8)
    public function settings(string $tab = 'website'): void
    {
        $this->guard();
        View::render('admin/settings', [
            'pageTitle' => 'সেটিংস — Admin',
            'tab' => $tab,
            'settings' => Helpers::getSettings(),
            'couriers' => Database::fetchAll('SELECT * FROM couriers ORDER BY id DESC'),
            'payments' => Database::fetchAll('SELECT * FROM payment_methods ORDER BY id ASC'),
            'areas' => Database::fetchAll('SELECT * FROM delivery_areas ORDER BY id ASC'),
            'staff' => Database::fetchAll("SELECT * FROM users WHERE role IN ('admin','staff') ORDER BY id ASC"),
            'auditLogs' => UserModel::auditLogs(80),
            'coupons' => Database::fetchAll('SELECT * FROM coupons ORDER BY id DESC'),
            'adminUser' => Auth::user(),
        ], 'layouts/admin');
    }

    public function saveWebsiteSettings(): void
    {
        $this->guard();
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/admin/settings/website');
        }
        $keys = [
            'site_name', 'site_name_bn', 'tagline', 'phone', 'email', 'address',
            'notice_text', 'swiper_notices', 'facebook_url', 'instagram_url',
            'tiktok_url', 'youtube_url', 'whatsapp_url', 'telegram_url',
            'twitter_url', 'linkedin_url', 'messenger_url', 'threads_url',
            'pinterest_url', 'google_client_id', 'google_client_secret',
            'about_html', 'privacy_html',
        ];
        foreach ($keys as $k) {
            if (array_key_exists($k, $_POST)) {
                $val = (string) $_POST[$k];
                Database::query(
                    'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
                     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                    [$k, $val]
                );
            }
        }
        Helpers::auditLog('Updated website & social media settings');
        Helpers::flash('success', 'ওয়েবসাইটের তথ্য সফলভাবে আপডেট হয়েছে।');
        Helpers::redirect('/admin/settings/website');
    }

    public function saveCoupon(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $code = strtoupper(trim($_POST['code'] ?? ''));
            $type = ($_POST['discount_type'] ?? 'percent') === 'fixed' ? 'fixed' : 'percent';
            $val = (float) ($_POST['discount_value'] ?? 0);
            $min = (float) ($_POST['min_order'] ?? 0);
            $exp = trim($_POST['expires_at'] ?? '') ?: null;
            if ($code !== '') {
                Database::query('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, expires_at, status) VALUES (?, ?, ?, ?, ?, ?)', [$code, $type, $val, $min, $exp, 'active']);
            }
        }
        Helpers::redirect('/admin/settings/coupons');
    }

    public function saveCourier(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $name = trim($_POST['name'] ?? '');
            $url = trim($_POST['api_url'] ?? '');
            $key = trim($_POST['api_key'] ?? '');
            $secret = trim($_POST['api_secret'] ?? '');
            if ($name !== '') {
                Database::query('INSERT INTO couriers (name, api_url, api_key, api_secret, status) VALUES (?, ?, ?, ?, ?)', [$name, $url, $key, $secret, 'active']);
            }
        }
        Helpers::redirect('/admin/settings/couriers');
    }

    public function saveDeliveryArea(): void
    {
        $this->guard();
        if (Helpers::verifyCsrf()) {
            $area = trim($_POST['area_name'] ?? '');
            $fee = (float) ($_POST['fee'] ?? 0);
            $days = trim($_POST['estimated_days'] ?? '');
            if ($area !== '') {
                Database::query('INSERT INTO delivery_areas (area_name, fee, estimated_days, status) VALUES (?, ?, ?, ?)', [$area, $fee, $days, 'active']);
            }
        }
        Helpers::redirect('/admin/settings/payments');
    }

    public function saveAdminPassword(): void
    {
        $user = $this->guard();
        if (Helpers::verifyCsrf()) {
            $newPass = (string) ($_POST['new_password'] ?? '');
            if (strlen($newPass) >= 6) {
                Database::query('UPDATE users SET password = ? WHERE id = ?', [password_hash($newPass, PASSWORD_BCRYPT), $user['id']]);
                Helpers::auditLog('Changed admin password');
                Helpers::flash('success', 'পাসওয়ার্ড পরিবর্তন করা হয়েছে।');
            } else {
                Helpers::flash('error', 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।');
            }
        }
        Helpers::redirect('/admin/settings/password');
    }
}
