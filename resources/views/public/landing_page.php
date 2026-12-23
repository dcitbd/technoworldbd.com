<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\ProductModel;
$role = Auth::role();
?>
<section class="section">
  <div class="container">
    <div class="card" style="margin-bottom:24px;">
      <?php if (!empty($lp['hero_image'])): ?>
        <img src="<?= Helpers::productImage($lp['hero_image']) ?>" alt="<?= Helpers::e($lp['title']) ?>" style="border-radius:14px;width:100%;max-height:380px;object-fit:cover;margin-bottom:18px;">
      <?php endif; ?>
      <h1 style="margin-top:0;"><?= Helpers::e($lp['title']) ?></h1>
      <div><?= $lp['content_html'] ?></div>
    </div>
    <?php if (!empty($products)): ?>
      <div class="product-grid-4">
        <?php foreach ($products as $p): $price = ProductModel::effectivePrice($p, $role); ?>
          <article class="product-card">
            <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="thumb">
              <img src="<?= Helpers::productImage($p['image'] ?? null) ?>" alt="<?= Helpers::e($p['name']) ?>">
            </a>
            <div class="body">
              <a href="<?= Helpers::baseUrl('product/' . urlencode($p['slug'])) ?>" class="title"><?= Helpers::e($p['name']) ?></a>
              <div class="price-row"><span class="price-now"><?= Helpers::money($price) ?></span></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
