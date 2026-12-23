<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ভেরিয়েন্ট কালার ও সাইজ</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <form method="post" action="<?= Helpers::baseUrl('admin/variants') ?>">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>টাইপ</label><select name="type" class="form-control"><option value="color">Color</option><option value="size">Size</option></select></div>
      <div class="form-group"><label>নাম</label><input name="name" class="form-control" required></div>
      <div class="form-group"><label>কালার কোড (ঐচ্ছিক)</label><input name="code" class="form-control"></div>
      <button type="submit" class="btn btn-primary">যুক্ত করুন</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>টাইপ</th><th>নাম</th><th>কোড</th></tr></thead>
      <tbody>
        <?php foreach ($variants as $v): ?>
          <tr><td><?= Helpers::e($v['type']) ?></td><td><?= Helpers::e($v['name']) ?></td><td><?= Helpers::e($v['code']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
