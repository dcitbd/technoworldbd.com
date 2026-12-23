<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\ProductModel;

$role = Auth::role();
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>সকল প্রোডাক্ট (<?= (int) $result['total'] ?>)</h2>
    </div>
    <div class="catalog-layout">
      <aside class="card">
        <form method="get" action="<?= Helpers::baseUrl('products') ?>">
          <div class="form-group">
            <label>ব্র্যান্ড</label>
            <select name="brand" class="form-control">
              <option value="">সকল ব্র্যান্ড</option>
              <?php foreach ($brands as $b): ?>
                <option value="<?= Helpers::e($b['slug']) ?>" <?= $filters['brand'] === $b['slug'] ? 'selected' : '' ?>><?= Helpers::e($b['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>ক্যাটাগরি</label>
            <select name="category" class="form-control">
              <option value="">সকল ক্যাটাগরি</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= Helpers::e($c['slug']) ?>" <?= $filters['category'] === $c['slug'] ? 'selected' : '' ?>><?= Helpers::e($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>রেটিং</label>
            <select name="rating" class="form-control">
              <option value="">যেকোনো রেটিং</option>
              <option value="4" <?= $filters['rating'] === '4' ? 'selected' : '' ?>>৪★ বা তার বেশি</option>
              <option value="3" <?= $filters['rating'] === '3' ? 'selected' : '' ?>>৩★ বা তার বেশি</option>
            </select>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label>সর্বনিম্ন মূল্য</label>
              <input type="number" name="min_price" class="form-control" value="<?= Helpers::e($filters['min_price']) ?>">
            </div>
            <div class="form-group">
              <label>সর্বোচ্চ মূল্য</label>
              <input type="number" name="max_price" class="form-control" value="<?= Helpers::e($filters['max_price']) ?>">
            </div>
          </div>
          <div class="form-group">
            <label>সাজান (Sort)</label>
            <select name="sort" class="form-control">
              <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>নতুন</option>
              <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>জনপ্রিয়</option>
              <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>সর্বোচ্চ রেটিং</option>
              <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>কম থেকে বেশি দাম</option>
              <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>বেশি থেকে কম দাম</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">ফিল্টার করুন</button>
          <a href="<?= Helpers::baseUrl('products') ?>" class="btn btn-soft" style="width:100%;margin-top:8px;">রিসেট</a>
        </form>
      </aside>

      <div>
        <?php if (empty($result['items'])): ?>
          <div class="card" style="text-align:center;padding:48px;">
            <h3>কোনো প্রোডাক্ট পাওয়া যায়নি</h3>
            <p style="color:#64748b;">অন্য ফিল্টার চেষ্টা করুন অথবা এডমিন প্যানেল থেকে নতুন প্রোডাক্ট যোগ করুন।</p>
          </div>
        <?php else: ?>
          <div class="product-grid-4">
            <?php foreach ($result['items'] as $p):
              $price = ProductModel::effectivePrice($p, $role);
              $reg = (float) $p['regular_price'];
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
                      <button type="submit" class="btn btn-soft btn-sm">♥</button>
                    </form>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
          <?= Helpers::paginationLinks((int) $result['page'], (int) $result['total_pages'], $filters) ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
