<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">স্বাগতম, <?= Helpers::e($user['name'] ?? '') ?></h2>
<div class="grid-4" style="margin-bottom:22px;">
  <div class="kpi-card"><div class="label">মোট অর্ডার</div><div class="val"><?= (int) $orderCount ?></div></div>
  <div class="kpi-card"><div class="label">মোট ক্রয়</div><div class="val"><?= Helpers::money($totalSpent) ?></div></div>
  <div class="kpi-card"><div class="label">কার্টে আছে</div><div class="val"><?= (int) $cartCount ?></div></div>
  <div class="kpi-card"><div class="label">ফেভারিট</div><div class="val"><?= (int) $favCount ?></div></div>
</div>
<div class="card table-wrap">
  <h3 style="margin-top:0;">সাম্প্রতিক অর্ডারসমূহ</h3>
  <table class="data-table">
    <thead><tr><th>অর্ডার নম্বর</th><th>মোট</th><th>বাকি</th><th>স্ট্যাটাস</th><th>তারিখ</th></tr></thead>
    <tbody>
      <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><strong><?= Helpers::e($o['order_number']) ?></strong></td>
          <td><?= Helpers::money($o['total']) ?></td>
          <td><?= Helpers::money($o['due_amount']) ?></td>
          <td><?= Helpers::e(ucfirst($o['order_status'])) ?></td>
          <td><?= Helpers::e(substr($o['created_at'], 0, 10)) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentOrders)): ?><tr><td colspan="5">এখনো কোনো অর্ডার নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
