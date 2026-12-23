<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\ProductModel;

$role = Auth::role();
$renderCard = static function (array $p) use ($role): void {
    $price = ProductModel::effectivePrice($p, $role);
    $reg = (float) ($p['regular_price'] ?? 0);
    $off = Helpers::discountPercent($reg, $price);
    ?>
    <article class="product-card">
      <?php if ($off > 0): ?><span class="badge-off">-<?= $off ?>%</span><?php endif; ?>
      <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="thumb">
        <img src="<?= Helpers::productImage($p['image'] ?? null) ?>" alt="<?= Helpers::e($p['name']) ?>">
      </a>
      <div class="body">
        <?php if (!empty($p['brand_name'])): ?><span class="brand-tag"><?= Helpers::e($p['brand_name']) ?></span><?php endif; ?>
        <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="title"><?= Helpers::e($p['name']) ?></a>
        <div class="price-row">
          <span class="price-now"><?= Helpers::money($price) ?></span>
          <?php if ($off > 0): ?><span class="price-old"><?= Helpers::money($reg) ?></span><?php endif; ?>
        </div>
        <div class="actions">
          <form method="post" action="<?= Helpers::baseUrl('cart/add') ?>" class="ajax-cart-form">
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <button type="submit" class="btn btn-primary btn-sm">কার্টে যোগ</button>
          </form>
          <form method="post" action="<?= Helpers::baseUrl('favorites/toggle') ?>" class="ajax-fav-form" style="flex:0 0 38px;">
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <button type="submit" class="btn btn-soft btn-sm" title="ফেভারিট">♥</button>
          </form>
        </div>
      </div>
    </article>
    <?php
};
?>

<!-- Category Section with Image -->
<section class="section" style="padding-bottom:14px;">
  <div class="container">
    <div class="cat-strip">
      <?php foreach ($categories as $cat): ?>
        <a class="cat-card" href="<?= Helpers::baseUrl('products?category=' . urlencode($cat['slug'])) ?>">
          <img src="<?= Helpers::productImage($cat['image'] ?? null) ?>" alt="<?= Helpers::e($cat['name']) ?>">
          <span><?= Helpers::e($cat['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Banners & Ads Section (75% Main Banner | Ads 1, Ads 2, Ads 3) -->
<section class="section" style="padding-top:10px;padding-bottom:10px;">
  <div class="container">
    <div class="hero-grid">
      <?php $main = $heroMain[0] ?? null; ?>
      <div class="hero-main">
        <?php if ($main && !empty($main['image'])): ?>
          <img class="bg" src="<?= Helpers::productImage($main['image']) ?>" alt="<?= Helpers::e($main['title']) ?>">
        <?php endif; ?>
        <div class="hero-overlay">
          <h1><?= Helpers::e($main['title'] ?? 'টেকনো ওয়ার্ল্ড বি.ডি') ?></h1>
          <p><?= Helpers::e($main['subtitle'] ?? Helpers::setting('tagline', 'ক্যামেরা ও প্রফেশনাল গিয়ারের বিশ্বস্ত ঠিকানা')) ?></p>
          <a href="<?= Helpers::e($main['link_url'] ?? Helpers::baseUrl('products')) ?>" class="btn btn-primary">শপ করুন →</a>
        </div>
      </div>

      <div class="ads-stack">
        <?php foreach ([$ads1, $ads2, $ads3] as $idx => $ad): ?>
          <a href="<?= Helpers::e($ad['link_url'] ?? Helpers::baseUrl('products')) ?>" class="ad-card">
            <?php if ($ad && !empty($ad['image'])): ?>
              <img src="<?= Helpers::productImage($ad['image']) ?>" alt="<?= Helpers::e($ad['title']) ?>">
            <?php endif; ?>
            <span><?= Helpers::e($ad['title'] ?? ('বিশেষ অফার ' . ($idx + 1))) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Swiper Notification -->
    <?php if (!empty($swiperNotices)): ?>
      <div class="swiper-notif">
        <div class="swiper-track">
          <?php foreach ($swiperNotices as $sn): ?>
            <span>✦ <?= Helpers::e((string) $sn) ?></span>
          <?php endforeach; ?>
          <?php foreach ($swiperNotices as $sn): ?>
            <span>✦ <?= Helpers::e((string) $sn) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Hot Deals of the Day (First 3 Large, Next 6 Small) -->
<?php if (!empty($hotLarge) || !empty($hotSmall)): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Hot Deals of the Day</h2>
      <a class="more" href="<?= Helpers::baseUrl('products?sort=popular') ?>">সব দেখুন →</a>
    </div>
    <?php if (!empty($hotLarge)): ?>
      <div class="hot-large-grid">
        <?php foreach ($hotLarge as $p) { $renderCard($p); } ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($hotSmall)): ?>
      <div class="hot-small-grid">
        <?php foreach ($hotSmall as $p) { $renderCard($p); } ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- 2x2 Banner Grid (2 top + 2 bottom) -->
<section class="section" style="padding-top:6px;">
  <div class="container">
    <div class="banner-2x2">
      <?php foreach ([$gridTop1[0] ?? null, $gridTop2[0] ?? null, $gridBottom1[0] ?? null, $gridBottom2[0] ?? null] as $idx => $bn): ?>
        <a href="<?= Helpers::e($bn['link_url'] ?? Helpers::baseUrl('products')) ?>" class="banner-tile">
          <?php if ($bn && !empty($bn['image'])): ?>
            <img src="<?= Helpers::productImage($bn['image']) ?>" alt="<?= Helpers::e($bn['title']) ?>">
          <?php endif; ?>
          <div class="txt">
            <h3 style="margin:0 0 6px;font-size:20px;"><?= Helpers::e($bn['title'] ?? 'ক্যামেরা ও গিয়ার কালেকশন') ?></h3>
            <p style="margin:0;font-size:13.5px;color:#e2e8f0;"><?= Helpers::e($bn['subtitle'] ?? 'অরিজিনাল ব্র্যান্ড ওয়ারেন্টি সহ') ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Trending, Featured, New Arrivals, Top Rated, Best Seller (8 cards each) -->
<?php
$sections = [
    ['Trending Products', $trending, 'products?sort=popular'],
    ['Featured Products', $featured, 'products'],
    ['New Arrivals', $newArrivals, 'products?sort=latest'],
    ['Top Rated', $topRated, 'products?sort=rating'],
    ['Best Seller', $bestSellers, 'products?sort=popular'],
];
foreach ($sections as [$title, $items, $moreUrl]):
    if (empty($items)) { continue; }
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2><?= Helpers::e($title) ?></h2>
      <a class="more" href="<?= Helpers::baseUrl($moreUrl) ?>">সব দেখুন →</a>
    </div>
    <div class="product-grid-4">
      <?php foreach ($items as $p) { $renderCard($p); } ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- Top Weekly Brands -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Top Weekly Brands</h2>
      <a class="more" href="<?= Helpers::baseUrl('brands') ?>">সব দেখুন →</a>
    </div>
    <div class="cat-strip">
      <?php foreach ($weeklyBrands as $br): ?>
        <a class="cat-card" href="<?= Helpers::baseUrl('products?brand=' . urlencode($br['slug'])) ?>">
          <img src="<?= Helpers::productImage($br['image'] ?? null) ?>" alt="<?= Helpers::e($br['name']) ?>">
          <span><?= Helpers::e($br['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Download Apps Section (Customer, Reseller, Wholesaler) -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Download Apps</h2>
      <a class="more" href="<?= Helpers::baseUrl('apps') ?>">সকল অ্যাপ দেখুন →</a>
    </div>
    <div class="apps-grid">
      <div class="app-card">
        <h3 style="margin:0 0 8px;">Customer App</h3>
        <p style="font-size:14px;color:#52627a;">সহজে অর্ডার, ট্র্যাকিং এবং সাপোর্টের জন্য কাস্টমার অ্যাপ ইন্সটল করুন।</p>
        <a class="btn btn-primary btn-sm" href="<?= Helpers::baseUrl('apps?type=customer') ?>">Install Customer App</a>
      </div>
      <div class="app-card">
        <h3 style="margin:0 0 8px;">Reseller App</h3>
        <p style="font-size:14px;color:#52627a;">রিসেলিং ক্যাটালগ ও দ্রুত অর্ডার ম্যানেজমেন্টের জন্য রিসেলার অ্যাপ।</p>
        <a class="btn btn-primary btn-sm" href="<?= Helpers::baseUrl('apps?type=reseller') ?>">Install Reseller App</a>
      </div>
      <div class="app-card">
        <h3 style="margin:0 0 8px;">Wholesaler App</h3>
        <p style="font-size:14px;color:#52627a;">পাইকারি মূল্য ও বাল্ক অর্ডারের জন্য হোলসেলার অ্যাপ।</p>
        <a class="btn btn-dark btn-sm" href="<?= Helpers::baseUrl('apps?type=wholesaler') ?>">Install Wholesaler App</a>
      </div>
    </div>
  </div>
</section>
