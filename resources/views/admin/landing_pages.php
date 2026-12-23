<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ল্যান্ডিং পেজ ম্যানেজমেন্ট</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <form method="post" action="<?= Helpers::baseUrl('admin/landing-pages') ?>" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>শিরোনাম</label><input name="title" class="form-control" required></div>
      <div class="form-group"><label>হিরো ছবি</label><input type="file" name="hero_image" class="form-control"></div>
      <div class="form-group"><label>প্রোডাক্ট ID সমূহ (কমা দিয়ে)</label><input name="product_ids" class="form-control"></div>
      <div class="form-group"><label>HTML কন্টেন্ট</label><textarea name="content_html" rows="5" class="form-control"></textarea></div>
      <button type="submit" class="btn btn-primary">তৈরি করুন</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>শিরোনাম</th><th>লিংক</th></tr></thead>
      <tbody>
        <?php foreach ($pages as $lp): ?>
          <tr><td><?= Helpers::e($lp['title']) ?></td><td><a href="<?= Helpers::baseUrl('lp/' . urlencode($lp['slug'])) ?>" target="_blank">/lp/<?= Helpers::e($lp['slug']) ?></a></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
