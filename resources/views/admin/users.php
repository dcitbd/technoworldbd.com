<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;"><?= Helpers::e(ucfirst($role)) ?> তালিকা</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>নাম</th><th>ফোন</th><th>ইমেইল</th><th>দোকান</th><th>ভেরিফায়েড</th><th>স্ট্যাটাস</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= Helpers::e($u['name']) ?></strong></td>
          <td><?= Helpers::e($u['phone']) ?></td>
          <td><?= Helpers::e($u['email']) ?></td>
          <td><?= Helpers::e($u['shop_name'] ?: '-') ?></td>
          <td><?= $u['email_verified_at'] ? 'হ্যাঁ' : 'না' ?></td>
          <td><?= Helpers::e($u['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($users)): ?><tr><td colspan="6">কোনো অ্যাকাউন্ট পাওয়া যায়নি।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
