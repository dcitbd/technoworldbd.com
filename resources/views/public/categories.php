<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>সকল ক্যাটাগরি</h2></div>
    <div class="cat-strip" style="grid-template-columns:repeat(auto-fill,minmax(170px,1fr));">
      <?php foreach ($categories as $c): ?>
        <a class="cat-card" href="<?= Helpers::baseUrl('products?category=' . urlencode($c['slug'])) ?>">
          <img src="<?= Helpers::productImage($c['image'] ?? null) ?>" alt="<?= Helpers::e($c['name']) ?>">
          <span><?= Helpers::e($c['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
