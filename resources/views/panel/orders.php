<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">অর্ডার তালিকা</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>অর্ডার নম্বর</th><th>মোট</th><th>পরিশোধিত</th><th>বাকি</th><th>কুরিয়ার</th><th>স্ট্যাটাস</th><th>তারিখ</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong><?= Helpers::e($o['order_number']) ?></strong></td>
          <td><?= Helpers::money($o['total']) ?></td>
          <td><?= Helpers::money($o['paid_amount']) ?></td>
          <td><?= Helpers::money($o['due_amount']) ?></td>
          <td><?= Helpers::e($o['courier_name'] ?: '-') ?></td>
          <td><?= Helpers::e(ucfirst($o['order_status'])) ?></td>
          <td><?= Helpers::e(substr($o['created_at'], 0, 10)) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($orders)): ?><tr><td colspan="7">কোনো অর্ডার পাওয়া যায়নি।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
