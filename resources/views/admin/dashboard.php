<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">এডমিন ড্যাশবোর্ড</h2>
<div class="grid-4" style="margin-bottom:20px;">
  <div class="kpi-card"><div class="label">মোট বিক্রি</div><div class="val"><?= Helpers::money($stats['total_sales']) ?></div></div>
  <div class="kpi-card"><div class="label">মোট বাকি (Due)</div><div class="val"><?= Helpers::money($stats['total_due']) ?></div></div>
  <div class="kpi-card"><div class="label">মোট অর্ডার</div><div class="val"><?= (int) $stats['total_orders'] ?></div></div>
  <div class="kpi-card"><div class="label">লাইভ ভিজিটর (১৫ মি.)</div><div class="val"><?= (int) $stats['live_visitors'] ?></div></div>
</div>
<div class="grid-4" style="margin-bottom:22px;">
  <div class="kpi-card"><div class="label">মোট প্রোডাক্ট</div><div class="val"><?= (int) $stats['total_products'] ?></div></div>
  <div class="kpi-card"><div class="label">লো স্টক</div><div class="val" style="color:#d97706;"><?= (int) $stats['low_stock'] ?></div></div>
  <div class="kpi-card"><div class="label">কাস্টমার / রিসেলার</div><div class="val"><?= (int) $stats['customers'] ?> / <?= (int) $stats['resellers'] ?></div></div>
  <div class="kpi-card"><div class="label">হোলসেলার</div><div class="val"><?= (int) $stats['wholesalers'] ?></div></div>
</div>
<div class="card table-wrap">
  <h3 style="margin-top:0;">সাম্প্রতিক অর্ডারসমূহ</h3>
  <table class="data-table">
    <thead><tr><th>অর্ডার</th><th>ক্রেতা</th><th>ফোন</th><th>মোট</th><th>স্ট্যাটাস</th></tr></thead>
    <tbody>
      <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><strong><?= Helpers::e($o['order_number']) ?></strong></td>
          <td><?= Helpers::e($o['customer_name']) ?></td>
          <td><?= Helpers::e($o['phone']) ?></td>
          <td><?= Helpers::money($o['total']) ?></td>
          <td><?= Helpers::e(ucfirst($o['order_status'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentOrders)): ?><tr><td colspan="5">কোনো অর্ডার নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
