<?php
declare(strict_types=1);

use App\Controllers\PublicController;
use App\Controllers\AuthController;
use App\Controllers\PanelController;
use App\Controllers\AdminController;

// ==================== PUBLIC PAGES (20+) ====================
$router->get('/', [PublicController::class, 'home']);
$router->get('/products', [PublicController::class, 'products']);
$router->get('/product/{slug}', [PublicController::class, 'productDetail']);
$router->post('/product/{slug}/review', [PublicController::class, 'addReview']);
$router->get('/brands', [PublicController::class, 'brands']);
$router->get('/categories', [PublicController::class, 'categories']);
$router->get('/search', [PublicController::class, 'search']);
$router->get('/api/search', [PublicController::class, 'apiSearch']);
$router->get('/cart', [PublicController::class, 'cart']);
$router->post('/cart/add', [PublicController::class, 'addToCart']);
$router->post('/cart/update', [PublicController::class, 'updateCart']);
$router->post('/cart/remove', [PublicController::class, 'removeCart']);
$router->get('/favorites', [PublicController::class, 'favorites']);
$router->post('/favorites/toggle', [PublicController::class, 'toggleFavorite']);
$router->get('/checkout', [PublicController::class, 'checkout']);
$router->post('/checkout/place', [PublicController::class, 'placeOrder']);
$router->get('/order-success', [PublicController::class, 'orderSuccess']);
$router->get('/track', [PublicController::class, 'track']);
$router->get('/apps', [PublicController::class, 'apps']);
$router->get('/contact', [PublicController::class, 'contact']);
$router->post('/contact', [PublicController::class, 'submitContact']);
$router->get('/about', [PublicController::class, 'about']);
$router->get('/privacy-policy', [PublicController::class, 'privacy']);
$router->get('/custom-order', [PublicController::class, 'customOrder']);
$router->post('/custom-order', [PublicController::class, 'submitCustomOrder']);
$router->get('/lp/{slug}', [PublicController::class, 'landingPage']);
$router->get('/404', [PublicController::class, 'notFound']);

// ==================== AUTH ROUTES (ROLE-LOCKED) ====================
foreach (['customer', 'reseller', 'wholesaler', 'admin'] as $r) {
    $router->get("/login/{$r}", static fn() => (new AuthController())->showLogin($r));
    $router->post("/login/{$r}", static fn() => (new AuthController())->login($r));
}
foreach (['customer', 'reseller', 'wholesaler'] as $r) {
    $router->get("/register/{$r}", static fn() => (new AuthController())->showRegister($r));
    $router->post("/register/{$r}", static fn() => (new AuthController())->register($r));
}
$router->get('/verify-email', [AuthController::class, 'verifyEmail']);
$router->get('/auth/google', [AuthController::class, 'googleRedirect']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);
$router->get('/logout', [AuthController::class, 'logout']);

// ==================== CUSTOMER / RESELLER / WHOLESALER PANELS ====================
foreach (['customer', 'reseller', 'wholesaler'] as $role) {
    $router->get("/{$role}/dashboard", static fn() => (new PanelController())->dashboard($role));
    $router->get("/{$role}/orders", static fn() => (new PanelController())->orders($role));
    $router->get("/{$role}/cart", static fn() => (new PanelController())->cart($role));
    $router->get("/{$role}/favorites", static fn() => (new PanelController())->favorites($role));
    $router->get("/{$role}/support", static fn() => (new PanelController())->support($role));
    $router->post("/{$role}/support", static fn() => (new PanelController())->sendSupport($role));
    $router->get("/{$role}/profile", static fn() => (new PanelController())->profile($role));
    $router->post("/{$role}/profile", static fn() => (new PanelController())->updateProfile($role));
    if ($role !== 'customer') {
        $router->get("/{$role}/catalog", static fn() => (new PanelController())->catalog($role));
    }
}

// ==================== ADMIN PANEL (MODULES 1 - 8 + SUPPORT + BACKUP) ====================
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);

$router->get('/admin/products', static fn() => (new AdminController())->products('all'));
$router->get('/admin/products/add', static fn() => (new AdminController())->productForm(null));
$router->get('/admin/products/edit/{id}', [AdminController::class, 'productForm']);
$router->post('/admin/products/save', [AdminController::class, 'saveProduct']);
$router->post('/admin/products/delete', [AdminController::class, 'deleteProduct']);
$router->get('/admin/products/bulk', [AdminController::class, 'bulkProducts']);
$router->post('/admin/products/bulk', [AdminController::class, 'importBulkProducts']);
$router->get('/admin/products/low-stock', static fn() => (new AdminController())->products('low_stock'));
$router->get('/admin/products/issues', static fn() => (new AdminController())->products('issues'));

$router->get('/admin/brands', [AdminController::class, 'brands']);
$router->post('/admin/brands', [AdminController::class, 'saveBrand']);
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->post('/admin/categories', [AdminController::class, 'saveCategory']);
$router->get('/admin/variants', [AdminController::class, 'variants']);
$router->post('/admin/variants', [AdminController::class, 'saveVariant']);

$router->get('/admin/banners', [AdminController::class, 'banners']);
$router->post('/admin/banners', [AdminController::class, 'saveBanner']);
$router->get('/admin/ads', [AdminController::class, 'ads']);
$router->post('/admin/ads', [AdminController::class, 'saveAd']);
$router->get('/admin/landing-pages', [AdminController::class, 'landingPages']);
$router->post('/admin/landing-pages', [AdminController::class, 'saveLandingPage']);

$router->get('/admin/orders', static fn() => (new AdminController())->orders('all'));
$router->get('/admin/orders/incomplete', static fn() => (new AdminController())->orders('incomplete'));
$router->get('/admin/orders/success', static fn() => (new AdminController())->orders('success'));
$router->get('/admin/orders/due', static fn() => (new AdminController())->orders('due'));
$router->get('/admin/orders/custom', [AdminController::class, 'customOrders']);
$router->get('/admin/orders/create', [AdminController::class, 'createOrder']);
$router->post('/admin/orders/create', [AdminController::class, 'storeManualOrder']);
$router->post('/admin/orders/status', [AdminController::class, 'updateOrderStatus']);

$router->get('/admin/users/customers', static fn() => (new AdminController())->users('customer'));
$router->get('/admin/users/resellers', static fn() => (new AdminController())->users('reseller'));
$router->get('/admin/users/wholesalers', static fn() => (new AdminController())->users('wholesaler'));
$router->get('/admin/visitors', [AdminController::class, 'visitors']);
$router->get('/admin/fraud-check', [AdminController::class, 'fraudCheck']);
$router->get('/admin/reviews', [AdminController::class, 'reviews']);

$router->get('/admin/reports', [AdminController::class, 'reports']);
$router->get('/admin/support', [AdminController::class, 'support']);
$router->post('/admin/support', [AdminController::class, 'replySupport']);
$router->get('/admin/backup', [AdminController::class, 'backup']);
$router->post('/admin/backup/create', [AdminController::class, 'createBackup']);
$router->get('/admin/backup/download/{filename}', [AdminController::class, 'downloadBackup']);

foreach (['couriers', 'payments', 'staff', 'audit-log', 'coupons', 'website', 'profile', 'password'] as $tab) {
    $router->get("/admin/settings/{$tab}", static fn() => (new AdminController())->settings($tab));
}
$router->post('/admin/settings/website', [AdminController::class, 'saveWebsiteSettings']);
$router->post('/admin/settings/coupons', [AdminController::class, 'saveCoupon']);
$router->post('/admin/settings/couriers', [AdminController::class, 'saveCourier']);
$router->post('/admin/settings/delivery-areas', [AdminController::class, 'saveDeliveryArea']);
$router->post('/admin/settings/password', [AdminController::class, 'saveAdminPassword']);
