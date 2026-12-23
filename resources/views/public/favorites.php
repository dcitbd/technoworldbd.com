<?php
use App\Core\Helpers;
use App\Models\ProductModel;
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>ফেভারিট তালিকা</h2></div>
    <?php if (empty($items)): ?>
      <div class="card"><p>কোনো ফেভারিট প্রোডাক্ট যুক্ত নেই।</p></div>
    <?php else: ?>
      <div class="product-grid-4">
        <?php foreach ($items as $p): $price = ProductModel::effectivePrice($p, $role); ?>
          <article class="product-card">
            <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="thumb">
              <img src="<?= Helpers::productImage($p['image'] ?? null) ?>" alt="<?= Helpers::e($p['name']) ?>">
            </a>
            <div class="body">
              <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="title"><?= Helpers::e($p['name']) ?></a>
              <div class="price-row"><span class="price-now"><?= Helpers::money($price) ?></span></div>
              <div class="actions">
                <form method="post" action="<?= Helpers::baseUrl('cart/add') ?>">
                  <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                  <button type="submit" class="btn btn-primary btn-sm">কার্টে যোগ</button>
                </form>
                <form method="post" action="<?= Helpers::baseUrl('favorites/toggle') ?>">
                  <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                  <button type="submit" class="btn btn-soft btn-sm">বাদ দিন</button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
