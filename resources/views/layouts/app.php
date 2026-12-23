<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\CatalogModel;

$navBrands = [];
$navBrandCount = 0;
$navCats = [];
$navCatCount = 0;
$popularCats = [];
$cartCount = 0;
$favCount = 0;
try {
    $navBrands = CatalogModel::brands(true, 10);
    $navBrandCount = CatalogModel::countBrands(true);
    $navCats = CatalogModel::categories(true, 20);
    $navCatCount = CatalogModel::countCategories(true);
    $popularCats = CatalogModel::popularCategories(6);
    $cartCount = CatalogModel::cartCount(Auth::user()['id'] ?? null, session_id());
    $favCount = CatalogModel::favCount(Auth::user()['id'] ?? null, session_id());
} catch (\Throwable $e) {
    // Graceful fallback before DB setup
}
$currentUser = Auth::user();
$flashSuccess = Helpers::flash('success');
$flashError = Helpers::flash('error');
$siteName = Helpers::setting('site_name', 'Techno World BD');
$siteNameBn = Helpers::setting('site_name_bn', 'টেকনো ওয়ার্ল্ড বি.ডি');
$socialMap = [
    'Facebook' => Helpers::setting('facebook_url'),
    'Instagram' => Helpers::setting('instagram_url'),
    'TikTok' => Helpers::setting('tiktok_url'),
    'YouTube' => Helpers::setting('youtube_url'),
    'WhatsApp' => Helpers::setting('whatsapp_url'),
    'Telegram' => Helpers::setting('telegram_url'),
    'X' => Helpers::setting('twitter_url'),
    'LinkedIn' => Helpers::setting('linkedin_url'),
    'Messenger' => Helpers::setting('messenger_url'),
    'Threads' => Helpers::setting('threads_url'),
    'Pinterest' => Helpers::setting('pinterest_url'),
];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Helpers::e($pageTitle ?? $siteName) ?></title>
  <link rel="icon" href="<?= Helpers::asset('images/logo.jpg') ?>">
  <link rel="manifest" href="<?= Helpers::asset('manifest-customer.json') ?>">
  <meta name="theme-color" content="#0284c7">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::asset('css/app.css') ?>">
  <script>window.TWBD_BASE_URL = <?= json_encode(Helpers::baseUrl()) ?>;</script>
</head>
<body>

<!-- Notice Bar -->
<div class="notice-bar">
  <div class="container notice-inner">
    <div class="notice-marquee">
      <span><?= Helpers::e(Helpers::setting('notice_text', 'টেকনো ওয়ার্ল্ড বি.ডি তে স্বাগতম।')) ?></span>
    </div>
    <div class="notice-actions">
      <a href="<?= Helpers::baseUrl('apps') ?>">Install App</a>
      <a href="<?= Helpers::baseUrl('register/reseller') ?>">As Reseller</a>
      <a href="<?= Helpers::baseUrl('register/wholesaler') ?>">As a Wholesaler</a>
    </div>
  </div>
</div>

<!-- Menubar -->
<header class="site-header">
  <div class="container nav-row">
    <a href="<?= Helpers::baseUrl('/') ?>" class="brand-logo">
      <img src="<?= Helpers::asset('images/logo.jpg') ?>" alt="<?= Helpers::e($siteName) ?>">
      <span><?= Helpers::e($siteNameBn) ?></span>
    </a>

    <ul class="nav-links">
      <li><a href="<?= Helpers::baseUrl('products') ?>">প্রোডাক্ট’স</a></li>

      <li class="has-dropdown">
        <a href="<?= Helpers::baseUrl('brands') ?>">ব্র্যান্ড’স ▾</a>
        <div class="dropdown-menu">
          <?php foreach ($navBrands as $b): ?>
            <a href="<?= Helpers::baseUrl('products?brand=' . urlencode($b['slug'])) ?>"><?= Helpers::e($b['name']) ?></a>
          <?php endforeach; ?>
          <?php if ($navBrandCount > 10): ?>
            <a class="view-all" href="<?= Helpers::baseUrl('brands') ?>">সব দেখুন →</a>
          <?php endif; ?>
        </div>
      </li>

      <li class="has-dropdown">
        <a href="<?= Helpers::baseUrl('categories') ?>">ক্যাটাগরি ▾</a>
        <div class="dropdown-menu two-col">
          <?php foreach ($navCats as $c): ?>
            <a href="<?= Helpers::baseUrl('products?category=' . urlencode($c['slug'])) ?>"><?= Helpers::e($c['name']) ?></a>
          <?php endforeach; ?>
          <?php if ($navCatCount > 20): ?>
            <a class="view-all" href="<?= Helpers::baseUrl('categories') ?>">সব দেখুন →</a>
          <?php endif; ?>
        </div>
      </li>

      <li><a href="<?= Helpers::baseUrl('track') ?>">ট্র্যাক</a></li>
      <li><a href="<?= Helpers::baseUrl('contact') ?>">কন্টাক্ট</a></li>
    </ul>

    <div class="nav-icons">
      <button type="button" class="icon-btn" id="openSearchBtn" aria-label="Search" title="সার্চ">🔍</button>

      <a href="<?= Helpers::baseUrl('favorites') ?>" class="icon-btn" aria-label="Favorites" title="ফেভারিট">
        ♥
        <span class="icon-badge" id="favBadge"><?= $favCount ?></span>
      </a>

      <div class="has-dropdown" style="position:relative;">
        <button type="button" class="icon-btn" aria-label="Account" title="একাউন্ট">👤</button>
        <div class="dropdown-menu right">
          <?php if ($currentUser): ?>
            <div style="padding:6px 10px;border-bottom:1px solid #e2e8f0;margin-bottom:6px;font-size:13px;">
              <strong><?= Helpers::e($currentUser['name']) ?></strong>
              <div style="color:#64748b;font-size:12px;"><?= Helpers::e(ucfirst($currentUser['role'])) ?></div>
            </div>
            <?php if (in_array($currentUser['role'], ['admin', 'staff'], true)): ?>
              <a href="<?= Helpers::baseUrl('admin/dashboard') ?>">Admin Dashboard</a>
            <?php else: ?>
              <a href="<?= Helpers::baseUrl($currentUser['role'] . '/dashboard') ?>">ড্যাশবোর্ড</a>
              <a href="<?= Helpers::baseUrl($currentUser['role'] . '/orders') ?>">আমার অর্ডার</a>
            <?php endif; ?>
            <a href="<?= Helpers::baseUrl('logout') ?>" style="color:#dc2626;">লগআউট</a>
          <?php else: ?>
            <a href="<?= Helpers::baseUrl('login/customer') ?>">As a Customer</a>
            <a href="<?= Helpers::baseUrl('login/reseller') ?>">As a Reseller</a>
            <a href="<?= Helpers::baseUrl('login/wholesaler') ?>">As a Wholesaler</a>
          <?php endif; ?>
        </div>
      </div>

      <a href="<?= Helpers::baseUrl('cart') ?>" class="icon-btn" aria-label="Cart" title="কার্ট">
        🛒
        <span class="icon-badge" id="cartBadge"><?= $cartCount ?></span>
      </a>
    </div>
  </div>
</header>

<!-- Popup Search Modal -->
<div class="search-modal" id="searchModal">
  <div class="search-box">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <strong style="font-size:16px;">প্রোডাক্ট সার্চ করুন</strong>
      <button type="button" id="closeSearchBtn" class="btn btn-soft btn-sm">✕</button>
    </div>
    <form action="<?= Helpers::baseUrl('search') ?>" method="get" class="search-input-row">
      <input type="text" id="popupSearchInput" name="q" autocomplete="off" required>
      <button type="submit" class="btn btn-primary">সার্চ</button>
    </form>
    <?php if (!empty($popularCats)): ?>
      <div class="chip-row">
        <?php foreach ($popularCats as $pc): ?>
          <a class="chip" href="<?= Helpers::baseUrl('products?category=' . urlencode($pc['slug'])) ?>"><?= Helpers::e($pc['name']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="search-preview" id="searchPreviewList"></div>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($flashSuccess || $flashError): ?>
  <div class="container">
    <?php if ($flashSuccess): ?><div class="alert alert-success"><?= Helpers::e($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error"><?= Helpers::e($flashError) ?></div><?php endif; ?>
  </div>
<?php endif; ?>

<main><?= $content ?></main>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
          <img src="<?= Helpers::asset('images/logo.jpg') ?>" alt="<?= Helpers::e($siteName) ?>" style="width:46px;height:46px;border-radius:10px;">
          <div>
            <div style="color:#fff;font-weight:700;font-size:18px;"><?= Helpers::e($siteNameBn) ?></div>
            <div style="font-size:13px;color:#94a3b8;"><?= Helpers::e($siteName) ?></div>
          </div>
        </div>
        <p style="font-size:14px;color:#cbd5e1;margin:0 0 10px;"><?= Helpers::e(Helpers::setting('tagline')) ?></p>
        <div style="font-size:13.5px;">
          মোবাইল: <?= Helpers::e(Helpers::setting('phone', '+880 1351-003958')) ?><br>
          ইমেইল: <?= Helpers::e(Helpers::setting('email', 'contact@technoworldbd.com')) ?>
        </div>
      </div>

      <div>
        <h4>পাবলিক লিংক</h4>
        <ul>
          <li><a href="<?= Helpers::baseUrl('products') ?>">সকল প্রোডাক্ট</a></li>
          <li><a href="<?= Helpers::baseUrl('brands') ?>">ব্র্যান্ডসমূহ</a></li>
          <li><a href="<?= Helpers::baseUrl('categories') ?>">ক্যাটাগরিসমূহ</a></li>
          <li><a href="<?= Helpers::baseUrl('custom-order') ?>">কাস্টম অর্ডার</a></li>
          <li><a href="<?= Helpers::baseUrl('track') ?>">অর্ডার ট্র্যাকিং</a></li>
        </ul>
      </div>

      <div>
        <h4>একাউন্ট ও তথ্য</h4>
        <ul>
          <li><a href="<?= Helpers::baseUrl('login/customer') ?>">Customer Login</a></li>
          <li><a href="<?= Helpers::baseUrl('login/reseller') ?>">Reseller Login</a></li>
          <li><a href="<?= Helpers::baseUrl('login/wholesaler') ?>">Wholesaler Login</a></li>
          <li><a href="<?= Helpers::baseUrl('about') ?>">আমাদের সম্পর্কে</a></li>
          <li><a href="<?= Helpers::baseUrl('privacy-policy') ?>">প্রাইভেসি পলিসি</a></li>
          <li><a href="<?= Helpers::baseUrl('apps') ?>">Apps ডাউনলোড</a></li>
        </ul>
      </div>

      <div>
        <h4>সোশ্যাল মিডিয়া</h4>
        <div class="social-links">
          <?php foreach ($socialMap as $label => $url): ?>
            <?php if (trim((string) $url) !== ''): ?>
              <a href="<?= Helpers::e($url) ?>" target="_blank" rel="noopener"><?= Helpers::e($label) ?></a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= Helpers::e($siteName) ?>। সর্বস্বত্ব সংরক্ষিত।</span>
      <span>
        Developed by <a href="https://jainalabedin.com" target="_blank" rel="noopener">Jainal Abedin</a>,
        CEO, <a href="https://dcitbd.com" target="_blank" rel="noopener">Dream Career IT Bangladesh</a>
      </span>
    </div>
  </div>
</footer>

<script src="<?= Helpers::asset('js/app.js') ?>"></script>
</body>
</html>
