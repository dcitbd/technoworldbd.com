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

class PublicController
{
    public function home(): void
    {
        $hotDeals = ProductModel::hotDeals(9);
        $data = [
            'pageTitle' => Helpers::setting('site_name', 'Techno World BD') . ' — ' . Helpers::setting('tagline'),
            'categories' => CatalogModel::categories(true, 12),
            'heroMain' => CatalogModel::bannersByPlacement('hero_main'),
            'gridTop1' => CatalogModel::bannersByPlacement('grid_top_1'),
            'gridTop2' => CatalogModel::bannersByPlacement('grid_top_2'),
            'gridBottom1' => CatalogModel::bannersByPlacement('grid_bottom_1'),
            'gridBottom2' => CatalogModel::bannersByPlacement('grid_bottom_2'),
            'ads1' => CatalogModel::adsBySlot('ads1'),
            'ads2' => CatalogModel::adsBySlot('ads2'),
            'ads3' => CatalogModel::adsBySlot('ads3'),
            'swiperNotices' => json_decode(Helpers::setting('swiper_notices', '[]'), true) ?: [],
            'hotLarge' => array_slice($hotDeals, 0, 3),
            'hotSmall' => array_slice($hotDeals, 3, 6),
            'trending' => ProductModel::trending(8),
            'featured' => ProductModel::featured(8),
            'newArrivals' => ProductModel::newArrivals(8),
            'topRated' => ProductModel::topRated(8),
            'bestSellers' => ProductModel::bestSellers(8),
            'weeklyBrands' => CatalogModel::weeklyTopBrands(),
        ];
        View::render('public/home', $data);
    }

    public function products(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'brand' => trim((string) ($_GET['brand'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
            'min_price' => trim((string) ($_GET['min_price'] ?? '')),
            'max_price' => trim((string) ($_GET['max_price'] ?? '')),
            'rating' => trim((string) ($_GET['rating'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'latest')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = ProductModel::filter($filters, $page, 30);

        View::render('public/products', [
            'pageTitle' => 'সকল প্রোডাক্ট — Techno World BD',
            'result' => $result,
            'filters' => $filters,
            'brands' => CatalogModel::brands(true),
            'categories' => CatalogModel::categories(true),
        ]);
    }

    public function productDetail(string $slug): void
    {
        $product = ProductModel::findBySlug($slug);
        if (!$product) {
            $this->notFound();
            return;
        }
        $reviews = Database::fetchAll(
            "SELECT * FROM reviews WHERE product_id = ? AND status = 'approved' ORDER BY id DESC",
            [$product['id']]
        );
        $related = Database::fetchAll(
            "SELECT p.*, b.name AS brand_name FROM products p
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'active' AND p.category_id = ? AND p.id != ?
             ORDER BY p.sold_count DESC LIMIT 4",
            [$product['category_id'], $product['id']]
        );
        View::render('public/product_detail', [
            'pageTitle' => $product['name'] . ' — Techno World BD',
            'product' => $product,
            'reviews' => $reviews,
            'related' => $related,
        ]);
    }

    public function addReview(string $slug): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::flash('error', 'নিরাপত্তা টোকেন মেয়াদোত্তীর্ণ হয়েছে।');
            Helpers::redirect('/product/' . $slug);
        }
        $product = ProductModel::findBySlug($slug);
        if (!$product) {
            $this->notFound();
            return;
        }
        $name = trim($_POST['reviewer_name'] ?? (Auth::user()['name'] ?? ''));
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');
        if ($name === '' || $comment === '') {
            Helpers::flash('error', 'নাম এবং রিভিউ লিখুন।');
            Helpers::redirect('/product/' . $slug);
        }
        Database::query(
            'INSERT INTO reviews (product_id, user_id, reviewer_name, rating, comment, status) VALUES (?, ?, ?, ?, ?, ?)',
            [$product['id'], Auth::user()['id'] ?? null, $name, $rating, $comment, 'approved']
        );
        $avg = Database::fetch("SELECT AVG(rating) AS avg_r, COUNT(*) AS cnt FROM reviews WHERE product_id = ? AND status = 'approved'", [$product['id']]);
        Database::query('UPDATE products SET rating = ?, review_count = ? WHERE id = ?', [
            round((float) ($avg['avg_r'] ?? 0), 2),
            (int) ($avg['cnt'] ?? 0),
            $product['id'],
        ]);
        Helpers::flash('success', 'আপনার রিভিউ যুক্ত হয়েছে।');
        Helpers::redirect('/product/' . $slug);
    }

    public function brands(): void
    {
        View::render('public/brands', [
            'pageTitle' => 'সকল ব্র্যান্ড — Techno World BD',
            'brands' => CatalogModel::brands(true),
        ]);
    }

    public function categories(): void
    {
        View::render('public/categories', [
            'pageTitle' => 'সকল ক্যাটাগরি — Techno World BD',
            'categories' => CatalogModel::categories(true),
        ]);
    }

    public function search(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = ProductModel::filter(['q' => $q], $page, 30);
        View::render('public/search', [
            'pageTitle' => 'সার্চ রেজাল্ট: ' . $q,
            'query' => $q,
            'result' => $result,
        ]);
    }

    public function apiSearch(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        if ($q === '') {
            Helpers::jsonResponse(['items' => []]);
        }
        $role = Auth::role();
        $rows = ProductModel::quickSearch($q, 5);
        $items = [];
        foreach ($rows as $r) {
            $price = ProductModel::effectivePrice($r, $role);
            $items[] = [
                'id' => (int) $r['id'],
                'name' => $r['name'],
                'brand' => $r['brand_name'] ?? '',
                'url' => Helpers::baseUrl('product/' . $r['slug']),
                'image' => Helpers::productImage($r['image'] ?? null),
                'price_formatted' => Helpers::money($price),
            ];
        }
        Helpers::jsonResponse(['items' => $items]);
    }

    public function cart(): void
    {
        $items = CatalogModel::cartItems(Auth::user()['id'] ?? null, session_id());
        View::render('public/cart', [
            'pageTitle' => 'শপিং কার্ট — Techno World BD',
            'items' => $items,
            'role' => Auth::role(),
        ]);
    }

    public function addToCart(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $variant = trim((string) ($_POST['variant_info'] ?? ''));
        $product = ProductModel::findById($productId);
        if (!$product) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                Helpers::jsonResponse(['ok' => false, 'message' => 'প্রোডাক্ট পাওয়া যায়নি।'], 404);
            }
            Helpers::redirect('/products');
        }
        $uid = Auth::user()['id'] ?? null;
        $sid = session_id();

        if ($uid) {
            $existing = Database::fetch('SELECT id, qty FROM carts WHERE user_id = ? AND product_id = ? LIMIT 1', [$uid, $productId]);
        } else {
            $existing = Database::fetch('SELECT id, qty FROM carts WHERE session_id = ? AND user_id IS NULL AND product_id = ? LIMIT 1', [$sid, $productId]);
        }

        if ($existing) {
            Database::query('UPDATE carts SET qty = qty + ? WHERE id = ?', [$qty, $existing['id']]);
        } else {
            Database::query(
                'INSERT INTO carts (session_id, user_id, product_id, qty, variant_info) VALUES (?, ?, ?, ?, ?)',
                [$sid, $uid, $productId, $qty, $variant !== '' ? $variant : null]
            );
        }

        $count = CatalogModel::cartCount($uid, $sid);
        if (!empty($_POST['ajax'])) {
            Helpers::jsonResponse(['ok' => true, 'cart_count' => $count, 'message' => 'কার্টে যুক্ত হয়েছে।']);
        }
        Helpers::flash('success', 'প্রোডাক্ট কার্টে যুক্ত হয়েছে।');
        Helpers::redirect('/cart');
    }

    public function updateCart(): void
    {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);
        if ($qty <= 0) {
            Database::query('DELETE FROM carts WHERE id = ?', [$cartId]);
        } else {
            Database::query('UPDATE carts SET qty = ? WHERE id = ?', [$qty, $cartId]);
        }
        Helpers::redirect($_POST['redirect'] ?? '/cart');
    }

    public function removeCart(): void
    {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        Database::query('DELETE FROM carts WHERE id = ?', [$cartId]);
        Helpers::redirect($_POST['redirect'] ?? '/cart');
    }

    public function favorites(): void
    {
        $items = CatalogModel::favoriteItems(Auth::user()['id'] ?? null, session_id());
        View::render('public/favorites', [
            'pageTitle' => 'ফেভারিট তালিকা — Techno World BD',
            'items' => $items,
            'role' => Auth::role(),
        ]);
    }

    public function toggleFavorite(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $uid = Auth::user()['id'] ?? null;
        $sid = session_id();

        if ($uid) {
            $existing = Database::fetch('SELECT id FROM favorites WHERE user_id = ? AND product_id = ? LIMIT 1', [$uid, $productId]);
        } else {
            $existing = Database::fetch('SELECT id FROM favorites WHERE session_id = ? AND user_id IS NULL AND product_id = ? LIMIT 1', [$sid, $productId]);
        }

        if ($existing) {
            Database::query('DELETE FROM favorites WHERE id = ?', [$existing['id']]);
            $added = false;
        } else {
            Database::query('INSERT INTO favorites (session_id, user_id, product_id) VALUES (?, ?, ?)', [$sid, $uid, $productId]);
            $added = true;
        }

        $count = CatalogModel::favCount($uid, $sid);
        if (!empty($_POST['ajax'])) {
            Helpers::jsonResponse(['ok' => true, 'added' => $added, 'fav_count' => $count]);
        }
        Helpers::redirect($_SERVER['HTTP_REFERER'] ?? '/favorites');
    }

    public function checkout(): void
    {
        $items = CatalogModel::cartItems(Auth::user()['id'] ?? null, session_id());
        if (empty($items)) {
            Helpers::flash('error', 'চেকআউট করার আগে কার্টে প্রোডাক্ট যোগ করুন।');
            Helpers::redirect('/products');
        }
        $areas = Database::fetchAll("SELECT * FROM delivery_areas WHERE status = 'active'");
        $payments = Database::fetchAll("SELECT * FROM payment_methods WHERE status = 'active'");
        View::render('public/checkout', [
            'pageTitle' => 'চেকআউট — Techno World BD',
            'items' => $items,
            'areas' => $areas,
            'payments' => $payments,
            'role' => Auth::role(),
            'user' => Auth::user(),
        ]);
    }

    public function placeOrder(): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::flash('error', 'নিরাপত্তা টোকেন যাচাই ব্যর্থ হয়েছে।');
            Helpers::redirect('/checkout');
        }
        $uid = Auth::user()['id'] ?? null;
        $sid = session_id();
        $role = Auth::role();
        $items = CatalogModel::cartItems($uid, $sid);
        if (empty($items)) {
            Helpers::redirect('/products');
        }

        $name = trim($_POST['customer_name'] ?? '');
        $phone = Helpers::normalizePhone((string) ($_POST['phone'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $areaId = (int) ($_POST['delivery_area_id'] ?? 0);
        $paymentCode = trim($_POST['payment_method'] ?? 'cod');
        $trxId = trim($_POST['payment_trx_id'] ?? '');
        $couponCode = strtoupper(trim($_POST['coupon_code'] ?? ''));
        $notes = trim($_POST['notes'] ?? '');

        if ($name === '' || $phone === '' || $address === '') {
            Helpers::flash('error', 'নাম, মোবাইল নম্বর এবং ডেলিভারি ঠিকানা পূরণ করুন।');
            Helpers::redirect('/checkout');
        }

        $area = Database::fetch('SELECT * FROM delivery_areas WHERE id = ? LIMIT 1', [$areaId]);
        $deliveryFee = (float) ($area['fee'] ?? 0);
        $deliveryAreaName = $area['area_name'] ?? '';

        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += ProductModel::effectivePrice($it, $role) * (int) $it['qty'];
        }

        $discount = 0.0;
        if ($couponCode !== '') {
            $coupon = Database::fetch(
                "SELECT * FROM coupons WHERE code = ? AND status = 'active' AND (expires_at IS NULL OR expires_at >= CURDATE()) LIMIT 1",
                [$couponCode]
            );
            if ($coupon && $subtotal >= (float) $coupon['min_order']) {
                $discount = $coupon['discount_type'] === 'percent'
                    ? ($subtotal * ((float) $coupon['discount_value'] / 100))
                    : (float) $coupon['discount_value'];
                $discount = min($discount, $subtotal);
                Database::query('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?', [$coupon['id']]);
            }
        }

        $total = max(0, $subtotal - $discount + $deliveryFee);
        $orderNumber = OrderModel::generateOrderNumber();

        Database::query(
            'INSERT INTO orders (order_number, user_id, order_role, customer_name, phone, email, address, delivery_area, delivery_fee, subtotal, discount, coupon_code, total, paid_amount, due_amount, payment_method, payment_trx_id, order_status, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?)',
            [$orderNumber, $uid, $role, $name, $phone, $email, $address, $deliveryAreaName, $deliveryFee, $subtotal, $discount, $couponCode !== '' ? $couponCode : null, $total, $total, $paymentCode, $trxId !== '' ? $trxId : null, 'pending', $notes]
        );
        $orderId = (int) Database::lastInsertId();

        foreach ($items as $it) {
            $unitPrice = ProductModel::effectivePrice($it, $role);
            $qty = (int) $it['qty'];
            Database::query(
                'INSERT INTO order_items (order_id, product_id, product_name, variant_info, unit_price, qty, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$orderId, $it['id'], $it['name'], $it['variant_info'] ?? null, $unitPrice, $qty, $unitPrice * $qty]
            );
            Database::query('UPDATE products SET stock = GREATEST(0, stock - ?), sold_count = sold_count + ? WHERE id = ?', [$qty, $qty, $it['id']]);
        }

        if ($uid) {
            Database::query('DELETE FROM carts WHERE user_id = ?', [$uid]);
        } else {
            Database::query('DELETE FROM carts WHERE session_id = ? AND user_id IS NULL', [$sid]);
        }

        $_SESSION['last_order_number'] = $orderNumber;
        Helpers::auditLog("Order placed: {$orderNumber} ({$total})");
        Helpers::redirect('/order-success?order=' . urlencode($orderNumber));
    }

    public function orderSuccess(): void
    {
        $orderNo = trim((string) ($_GET['order'] ?? ($_SESSION['last_order_number'] ?? '')));
        $order = $orderNo !== '' ? OrderModel::findByNumber($orderNo) : null;
        View::render('public/order_success', [
            'pageTitle' => 'অর্ডার সফল — Techno World BD',
            'order' => $order,
        ]);
    }

    public function track(): void
    {
        $orderNo = trim((string) ($_GET['order'] ?? ''));
        $order = null;
        if ($orderNo !== '') {
            $order = OrderModel::findByNumber($orderNo);
        }
        View::render('public/track', [
            'pageTitle' => 'অর্ডার ট্র্যাকিং — Techno World BD',
            'orderNo' => $orderNo,
            'order' => $order,
        ]);
    }

    public function apps(): void
    {
        View::render('public/apps', [
            'pageTitle' => 'অ্যাপস ডাউনলোড — Techno World BD',
            'selectedType' => $_GET['type'] ?? 'all',
        ]);
    }

    public function contact(): void
    {
        View::render('public/contact', [
            'pageTitle' => 'যোগাযোগ — Techno World BD',
        ]);
    }

    public function submitContact(): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/contact');
        }
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($name === '' || $message === '') {
            Helpers::flash('error', 'নাম এবং বার্তা লিখুন।');
            Helpers::redirect('/contact');
        }
        Database::query(
            'INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)',
            [$name, $email, $phone, $subject, $message]
        );
        Helpers::flash('success', 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে।');
        Helpers::redirect('/contact');
    }

    public function about(): void
    {
        View::render('public/about', [
            'pageTitle' => 'আমাদের সম্পর্কে — Techno World BD',
        ]);
    }

    public function privacy(): void
    {
        View::render('public/privacy', [
            'pageTitle' => 'প্রাইভেসি পলিসি — Techno World BD',
        ]);
    }

    public function customOrder(): void
    {
        View::render('public/custom_order', [
            'pageTitle' => 'কাস্টম অর্ডার — Techno World BD',
        ]);
    }

    public function submitCustomOrder(): void
    {
        if (!Helpers::verifyCsrf()) {
            Helpers::redirect('/custom-order');
        }
        $name = trim($_POST['name'] ?? '');
        $phone = Helpers::normalizePhone((string) ($_POST['phone'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $title = trim($_POST['product_title'] ?? '');
        $model = trim($_POST['brand_model'] ?? '');
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $budget = trim($_POST['budget'] ?? '');
        $details = trim($_POST['details'] ?? '');

        if ($name === '' || $phone === '' || $title === '') {
            Helpers::flash('error', 'নাম, মোবাইল নম্বর এবং পণ্যের নাম লিখুন।');
            Helpers::redirect('/custom-order');
        }
        Database::query(
            'INSERT INTO custom_orders (user_id, name, phone, email, product_title, brand_model, quantity, budget, details)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [Auth::user()['id'] ?? null, $name, $phone, $email, $title, $model, $qty, $budget, $details]
        );
        Helpers::flash('success', 'আপনার কাস্টম অর্ডার অনুরোধ গ্রহণ করা হয়েছে।');
        Helpers::redirect('/custom-order');
    }

    public function landingPage(string $slug): void
    {
        $lp = Database::fetch("SELECT * FROM landing_pages WHERE slug = ? AND status = 'active' LIMIT 1", [$slug]);
        if (!$lp) {
            $this->notFound();
            return;
        }
        $products = [];
        if (!empty($lp['product_ids'])) {
            $ids = array_filter(array_map('intval', explode(',', $lp['product_ids'])));
            if (!empty($ids)) {
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $products = Database::fetchAll("SELECT * FROM products WHERE id IN ({$placeholders}) AND status = 'active'", $ids);
            }
        }
        View::render('public/landing_page', [
            'pageTitle' => $lp['title'] . ' — Techno World BD',
            'lp' => $lp,
            'products' => $products,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        View::render('public/404', ['pageTitle' => '৪০৪ — পেজ পাওয়া যায়নি']);
    }
}
