<?php use App\Core\Helpers; $p = $product ?? []; ?>
<h2 style="margin-top:0;"><?= !empty($p['id']) ? 'প্রোডাক্ট এডিট করুন' : 'নতুন প্রোডাক্ট যোগ করুন' ?></h2>
<div class="card">
  <form method="post" action="<?= Helpers::baseUrl('admin/products/save') ?>" enctype="multipart/form-data">
    <?= Helpers::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">
    <div class="grid-3">
      <div class="form-group"><label>SKU</label><input name="sku" class="form-control" value="<?= Helpers::e($p['sku'] ?? '') ?>" required></div>
      <div class="form-group" style="grid-column:span 2;"><label>প্রোডাক্টের নাম</label><input name="name" class="form-control" value="<?= Helpers::e($p['name'] ?? '') ?>" required></div>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label>ব্র্যান্ড</label>
        <select name="brand_id" class="form-control">
          <option value="">নির্বাচন করুন</option>
          <?php foreach ($brands as $b): ?>
            <option value="<?= (int) $b['id'] ?>" <?= (int) ($p['brand_id'] ?? 0) === (int) $b['id'] ? 'selected' : '' ?>><?= Helpers::e($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>ক্যাটাগরি</label>
        <select name="category_id" class="form-control">
          <option value="">নির্বাচন করুন</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (int) ($p['category_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= Helpers::e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="grid-4">
      <div class="form-group"><label>রেগুলার মূল্য</label><input type="number" step="0.01" name="regular_price" class="form-control" value="<?= Helpers::e((string) ($p['regular_price'] ?? 0)) ?>" required></div>
      <div class="form-group"><label>সেল মূল্য</label><input type="number" step="0.01" name="sale_price" class="form-control" value="<?= Helpers::e((string) ($p['sale_price'] ?? '')) ?>"></div>
      <div class="form-group"><label>রিসেলার মূল্য</label><input type="number" step="0.01" name="reseller_price" class="form-control" value="<?= Helpers::e((string) ($p['reseller_price'] ?? 0)) ?>"></div>
      <div class="form-group"><label>হোলসেল মূল্য</label><input type="number" step="0.01" name="wholesale_price" class="form-control" value="<?= Helpers::e((string) ($p['wholesale_price'] ?? 0)) ?>"></div>
    </div>
    <div class="grid-3">
      <div class="form-group"><label>স্টক পরিমাণ</label><input type="number" name="stock" class="form-control" value="<?= (int) ($p['stock'] ?? 0) ?>"></div>
      <div class="form-group"><label>লো স্টক অ্যালার্ট</label><input type="number" name="low_stock_alert" class="form-control" value="<?= (int) ($p['low_stock_alert'] ?? 5) ?>"></div>
      <div class="form-group"><label>হোলসেল সর্বনিম্ন Qty</label><input type="number" name="wholesale_min_qty" class="form-control" value="<?= (int) ($p['wholesale_min_qty'] ?? 3) ?>"></div>
    </div>
    <div class="grid-2">
      <div class="form-group"><label>ছবি আপলোড করুন</label><input type="file" name="image" class="form-control" accept="image/*"></div>
      <div class="form-group"><label>অথবা ছবির URL</label><input name="image_url" class="form-control" value="<?= Helpers::e($p['image'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>সংক্ষিপ্ত বিবরণ</label><textarea name="short_description" rows="2" class="form-control"><?= Helpers::e($p['short_description'] ?? '') ?></textarea></div>
    <div class="form-group"><label>বিস্তারিত বিবরণ</label><textarea name="description" rows="4" class="form-control"><?= Helpers::e($p['description'] ?? '') ?></textarea></div>
    <div style="display:flex;gap:18px;flex-wrap:wrap;margin:12px 0;">
      <label><input type="checkbox" name="is_trending" value="1" <?= !empty($p['is_trending']) ? 'checked' : '' ?>> Trending</label>
      <label><input type="checkbox" name="is_featured" value="1" <?= !empty($p['is_featured']) ? 'checked' : '' ?>> Featured</label>
      <label><input type="checkbox" name="is_new" value="1" <?= !isset($p['is_new']) || !empty($p['is_new']) ? 'checked' : '' ?>> New Arrival</label>
      <label><input type="checkbox" name="has_issue" value="1" <?= !empty($p['has_issue']) ? 'checked' : '' ?>> সমস্যাযুক্ত প্রোডাক্ট</label>
    </div>
    <div class="form-group"><label>সমস্যার নোট (যদি থাকে)</label><input name="issue_note" class="form-control" value="<?= Helpers::e($p['issue_note'] ?? '') ?>"></div>
    <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
  </form>
</div>
