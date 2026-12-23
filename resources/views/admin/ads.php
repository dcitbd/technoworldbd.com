<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">অ্যাডস ম্যানেজমেন্ট</h2>
<div class="grid-2" style="align-items:start;">
  <div class="card">
    <form method="post" action="<?= Helpers::baseUrl('admin/ads') ?>" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>শিরোনাম</label><input name="title" class="form-control" required></div>
      <div class="form-group"><label>লিংক URL</label><input name="link_url" class="form-control"></div>
      <div class="form-group">
        <label>স্লট</label>
        <select name="slot" class="form-control">
          <option value="ads1">Ads 1</option><option value="ads2">Ads 2</option><option value="ads3">Ads 3</option><option value="sidebar">Sidebar</option>
        </select>
      </div>
      <div class="form-group"><label>ছবি আপলোড</label><input type="file" name="image" class="form-control"></div>
      <div class="form-group"><label>অথবা ছবির URL</label><input name="image_url" class="form-control"></div>
      <button type="submit" class="btn btn-primary">সংরক্ষণ</button>
    </form>
  </div>
  <div class="card table-wrap">
    <table class="data-table">
      <thead><tr><th>শিরোনাম</th><th>স্লট</th><th>স্ট্যাটাস</th></tr></thead>
      <tbody>
        <?php foreach ($ads as $a): ?>
          <tr><td><?= Helpers::e($a['title']) ?></td><td><?= Helpers::e($a['slot']) ?></td><td><?= Helpers::e($a['status']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
