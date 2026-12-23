<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">রিপোর্ট সেন্টার</h2>
<div class="grid-3" style="margin-bottom:20px;">
  <div class="kpi-card"><div class="label">মোট বিক্রি</div><div class="val"><?= Helpers::money($stats['total_sales']) ?></div></div>
  <div class="kpi-card"><div class="label">মোট অর্ডার</div><div class="val"><?= (int) $stats['total_orders'] ?></div></div>
  <div class="kpi-card"><div class="label">মোট বাকি</div><div class="val"><?= Helpers::money($stats['total_due']) ?></div></div>
</div>
<div class="card table-wrap">
  <h3 style="margin-top:0;">দৈনিক বিক্রয় রিপোর্ট (শেষ ১৪ দিন)</h3>
  <table class="data-table">
    <thead><tr><th>তারিখ</th><th>অর্ডার সংখ্যা</th><th>মোট বিক্রি</th></tr></thead>
    <tbody>
      <?php foreach ($daily as $d): ?>
        <tr><td><?= Helpers::e($d['d']) ?></td><td><?= (int) $d['orders_cnt'] ?></td><td><?= Helpers::money($d['sales']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (empty($daily)): ?><tr><td colspan="3">কোনো বিক্রয় ডেটা নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
