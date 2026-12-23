<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">রিভিউ ম্যানেজমেন্ট</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>প্রোডাক্ট</th><th>রিভিউয়ার</th><th>রেটিং</th><th>মতামত</th></tr></thead>
    <tbody>
      <?php foreach ($reviews as $r): ?>
        <tr>
          <td><?= Helpers::e($r['product_name']) ?></td>
          <td><?= Helpers::e($r['reviewer_name']) ?></td>
          <td><?= (int) $r['rating'] ?>★</td>
          <td><?= Helpers::e($r['comment']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($reviews)): ?><tr><td colspan="4">কোনো রিভিউ নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
