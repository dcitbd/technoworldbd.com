<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\ProductModel;
$role = Auth::role();
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>সার্চ রেজাল্ট: <?= Helpers::e($query) ?> (<?= (int) $result['total'] ?>)</h2></div>
    <?php if (empty($result['items'])): ?>
      <div class="card"><p>এই নামে কোনো প্রোডাক্ট পাওয়া যায়নি।</p></div>
    <?php else: ?>
      <div class="product-grid-4">
        <?php foreach ($result['items'] as $p): $price = ProductModel::effectivePrice($p, $role); ?>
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
      <?= Helpers::paginationLinks((int) $result['page'], (int) $result['total_pages'], ['q' => $query]) ?>
    <?php endif; ?>
  </div>
</section>
