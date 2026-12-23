<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ব্র্যান্ড ম্যানেজমেন্ট</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-top:0;">নতুন ব্র্যান্ড যোগ করুন</h3>
    <form method="post" action="<?= Helpers::baseUrl('admin/brands') ?>" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>ব্র্যান্ডের নাম</label><input name="name" class="form-control" required></div>
      <div class="form-group"><label>লোগো/ছবি</label><input type="file" name="image" class="form-control"></div>
      <div class="form-group"><label><input type="checkbox" name="is_weekly_top" value="1"> Top Weekly Brand</label></div>
      <button type="submit" class="btn btn-primary">সংরক্ষণ</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>নাম</th><th>Slug</th><th>Top Weekly</th></tr></thead>
      <tbody>
        <?php foreach ($brands as $b): ?>
          <tr><td><strong><?= Helpers::e($b['name']) ?></strong></td><td><?= Helpers::e($b['slug']) ?></td><td><?= $b['is_weekly_top'] ? 'হ্যাঁ' : 'না' ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
