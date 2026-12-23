<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">কাস্টম অর্ডারসমূহ</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>নাম</th><th>ফোন</th><th>প্রোডাক্ট</th><th>পরিমাণ</th><th>বাজেট</th><th>স্ট্যাটাস</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= Helpers::e($o['name']) ?></td>
          <td><?= Helpers::e($o['phone']) ?></td>
          <td><strong><?= Helpers::e($o['product_title']) ?></strong><br><small><?= Helpers::e($o['brand_model']) ?></small></td>
          <td><?= (int) $o['quantity'] ?></td>
          <td><?= Helpers::e($o['budget']) ?></td>
          <td><?= Helpers::e(ucfirst($o['status'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($orders)): ?><tr><td colspan="6">কোনো কাস্টম অর্ডার নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
