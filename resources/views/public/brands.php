<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>সকল ব্র্যান্ড</h2></div>
    <div class="cat-strip" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));">
      <?php foreach ($brands as $b): ?>
        <a class="cat-card" href="<?= Helpers::baseUrl('products?brand=' . urlencode($b['slug'])) ?>">
          <img src="<?= Helpers::productImage($b['image'] ?? null) ?>" alt="<?= Helpers::e($b['name']) ?>">
          <span><?= Helpers::e($b['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
