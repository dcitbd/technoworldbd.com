<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ক্যাটাগরি ম্যানেজমেন্ট</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-top:0;">নতুন ক্যাটাগরি যোগ করুন</h3>
    <form method="post" action="<?= Helpers::baseUrl('admin/categories') ?>" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>ক্যাটাগরির নাম</label><input name="name" class="form-control" required></div>
      <div class="form-group"><label>ছবি</label><input type="file" name="image" class="form-control"></div>
      <div class="form-group"><label><input type="checkbox" name="is_popular" value="1"> সার্চ পপআপে সাজেস্ট করুন</label></div>
      <button type="submit" class="btn btn-primary">সংরক্ষণ</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>নাম</th><th>Slug</th><th>Popular</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr><td><strong><?= Helpers::e($c['name']) ?></strong></td><td><?= Helpers::e($c['slug']) ?></td><td><?= $c['is_popular'] ? 'হ্যাঁ' : 'না' ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
