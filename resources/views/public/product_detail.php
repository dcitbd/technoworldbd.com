<?php
use App\Core\Auth;
use App\Core\Helpers;
use App\Models\ProductModel;

$role = Auth::role();
$price = ProductModel::effectivePrice($product, $role);
$reg = (float) $product['regular_price'];
$off = Helpers::discountPercent($reg, $price);
?>
<section class="section">
  <div class="container">
    <div class="card grid-2" style="gap:28px;align-items:start;">
      <div style="border-radius:16px;overflow:hidden;background:#f8fafc;border:1px solid #dbe5f0;">
        <img src="<?= Helpers::productImage($product['image'] ?? null) ?>" alt="<?= Helpers::e($product['name']) ?>" style="width:100%;object-fit:contain;max-height:460px;">
      </div>
      <div>
        <?php if (!empty($product['brand_name'])): ?><span class="brand-tag" style="color:#0284c7;font-weight:700;"><?= Helpers::e($product['brand_name']) ?></span><?php endif; ?>
        <h1 style="margin:6px 0 10px;font-size:26px;"><?= Helpers::e($product['name']) ?></h1>
        <div style="font-size:14px;color:#52627a;margin-bottom:14px;">
          SKU: <?= Helpers::e($product['sku']) ?> | স্টক: <?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' টি' : 'স্টক আউট' ?> | রেটিং: <?= number_format((float) $product['rating'], 1) ?>★ (<?= (int) $product['review_count'] ?>)
        </div>
        <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:16px;">
          <span style="font-size:30px;font-weight:700;color:#0f1c2e;"><?= Helpers::money($price) ?></span>
          <?php if ($off > 0): ?>
            <span style="text-decoration:line-through;color:#64748b;"><?= Helpers::money($reg) ?></span>
            <span style="background:#ef4444;color:#fff;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:700;">-<?= $off ?>%</span>
          <?php endif; ?>
        </div>
        <?php if (!empty($product['short_description'])): ?>
          <p style="color:#334155;"><?= Helpers::e($product['short_description']) ?></p>
        <?php endif; ?>
        <form method="post" action="<?= Helpers::baseUrl('cart/add') ?>" style="display:flex;gap:10px;margin:20px 0;align-items:center;flex-wrap:wrap;">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <input type="number" name="qty" value="1" min="1" class="form-control" style="width:90px;">
          <button type="submit" class="btn btn-primary">কার্টে যোগ করুন</button>
        </form>
        <form method="post" action="<?= Helpers::baseUrl('favorites/toggle') ?>">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <button type="submit" class="btn btn-soft btn-sm">♥ ফেভারিট তালিকায় রাখুন</button>
        </form>
      </div>
    </div>

    <?php if (!empty($product['description'])): ?>
      <div class="card" style="margin-top:22px;">
        <h3 style="margin-top:0;">বিস্তারিত বিবরণ</h3>
        <div><?= nl2br(Helpers::e($product['description'])) ?></div>
      </div>
    <?php endif; ?>

    <div class="card" style="margin-top:22px;">
      <h3 style="margin-top:0;">রিভিউ ও রেটিং</h3>
      <form method="post" action="<?= Helpers::baseUrl('product/' . urlencode($product['slug']) . '/review') ?>" class="grid-2" style="margin-bottom:20px;">
        <?= Helpers::csrfField() ?>
        <div class="form-group">
          <label>আপনার নাম</label>
          <input name="reviewer_name" class="form-control" required value="<?= Helpers::e(Auth::user()['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>রেটিং</label>
          <select name="rating" class="form-control">
            <option value="5">৫ স্টার</option>
            <option value="4">৪ স্টার</option>
            <option value="3">৩ স্টার</option>
            <option value="2">২ স্টার</option>
            <option value="1">১ স্টার</option>
          </select>
        </div>
        <div class="form-group" style="grid-column:1 / -1;">
          <label>মতামত</label>
          <textarea name="comment" class="form-control" rows="3" required></textarea>
        </div>
        <div><button type="submit" class="btn btn-primary btn-sm">রিভিউ সাবমিট করুন</button></div>
      </form>
      <?php foreach ($reviews as $rv): ?>
        <div style="border-top:1px solid #e2e8f0;padding:12px 0;">
          <strong><?= Helpers::e($rv['reviewer_name']) ?></strong> — <?= str_repeat('★', (int) $rv['rating']) ?>
          <p style="margin:4px 0 0;color:#475569;"><?= Helpers::e($rv['comment']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
