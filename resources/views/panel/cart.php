<?php
use App\Core\Helpers;
use App\Models\ProductModel;
$subtotal = 0.0;
?>
<h2 style="margin-top:0;">কার্ট লিস্ট</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>প্রোডাক্ট</th><th>মূল্য</th><th>পরিমাণ</th><th>মোট</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): $p = ProductModel::effectivePrice($it, $role); $line = $p * (int) $it['qty']; $subtotal += $line; ?>
        <tr>
          <td><strong><?= Helpers::e($it['name']) ?></strong></td>
          <td><?= Helpers::money($p) ?></td>
          <td><?= (int) $it['qty'] ?></td>
          <td><?= Helpers::money($line) ?></td>
          <td>
            <form method="post" action="<?= Helpers::baseUrl('cart/remove') ?>">
              <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
              <input type="hidden" name="redirect" value="/<?= Helpers::e($role) ?>/cart">
              <button class="btn btn-danger btn-sm" type="submit">মুছুন</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="5">কার্ট খালি।</td></tr><?php endif; ?>
    </tbody>
  </table>
  <?php if (!empty($items)): ?>
    <div style="margin-top:16px;display:flex;justify-content:space-between;align-items:center;">
      <strong>মোট: <?= Helpers::money($subtotal) ?></strong>
      <a href="<?= Helpers::baseUrl('checkout') ?>" class="btn btn-primary">চেকআউট করুন</a>
    </div>
  <?php endif; ?>
</div>
