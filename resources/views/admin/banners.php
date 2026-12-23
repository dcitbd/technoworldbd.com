<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ব্যানার ম্যানেজমেন্ট</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <form method="post" action="<?= Helpers::baseUrl('admin/banners') ?>" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>শিরোনাম</label><input name="title" class="form-control" required></div>
      <div class="form-group"><label>সাবটাইটেল</label><input name="subtitle" class="form-control"></div>
      <div class="form-group"><label>লিংক URL</label><input name="link_url" class="form-control"></div>
      <div class="form-group">
        <label>অবস্থান</label>
        <select name="placement" class="form-control">
          <option value="hero_main">Hero Main (75%)</option>
          <option value="grid_top_1">Grid Top 1</option>
          <option value="grid_top_2">Grid Top 2</option>
          <option value="grid_bottom_1">Grid Bottom 1</option>
          <option value="grid_bottom_2">Grid Bottom 2</option>
        </select>
      </div>
      <div class="form-group"><label>ছবি আপলোড</label><input type="file" name="image" class="form-control"></div>
      <div class="form-group"><label>অথবা ছবির URL</label><input name="image_url" class="form-control"></div>
      <button type="submit" class="btn btn-primary">সংরক্ষণ</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>শিরোনাম</th><th>অবস্থান</th><th>স্ট্যাটাস</th></tr></thead>
      <tbody>
        <?php foreach ($banners as $b): ?>
          <tr><td><?= Helpers::e($b['title']) ?></td><td><?= Helpers::e($b['placement']) ?></td><td><?= Helpers::e($b['status']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
