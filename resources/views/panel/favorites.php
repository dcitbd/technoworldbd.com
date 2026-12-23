<?php
use App\Core\Helpers;
use App\Models\ProductModel;
?>
<h2 style="margin-top:0;">ফেভারিট লিস্ট</h2>
<div class="product-grid-4">
  <?php foreach ($items as $p): $price = ProductModel::effectivePrice($p, $role); ?>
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
<?php if (empty($items)): ?><div class="card">কোনো ফেভারিট প্রোডাক্ট নেই।</div><?php endif; ?>
