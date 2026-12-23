<?php use App\Core\Helpers; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
  <h2 style="margin:0;">ডাটাবেস ব্যাকআপ সিস্টেম</h2>
  <form method="post" action="<?= Helpers::baseUrl('admin/backup/create') ?>">
    <?= Helpers::csrfField() ?>
    <button type="submit" class="btn btn-primary">+ নতুন ব্যাকআপ তৈরি করুন</button>
  </form>
</div>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>ব্যাকআপ ফাইল</th><th>ডাউনলোড</th></tr></thead>
    <tbody>
      <?php foreach ($files as $f): ?>
        <tr>
          <td><?= Helpers::e($f) ?></td>
          <td><a class="btn btn-soft btn-sm" href="<?= Helpers::baseUrl('admin/backup/download/' . urlencode($f)) ?>">ডাউনলোড</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($files)): ?><tr><td colspan="2">এখনো কোনো ব্যাকআপ তৈরি করা হয়নি।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
