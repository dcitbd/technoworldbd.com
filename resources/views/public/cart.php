<?php
use App\Core\Helpers;
use App\Models\ProductModel;
$subtotal = 0.0;
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>শপিং কার্ট</h2></div>
    <?php if (empty($items)): ?>
      <div class="card" style="text-align:center;padding:42px;">
        <p>আপনার কার্টটি খালি।</p>
        <a href="<?= Helpers::baseUrl('products') ?>" class="btn btn-primary">শপিং শুরু করুন</a>
      </div>
    <?php else: ?>
      <div class="card table-wrap">
        <table class="data-table">
          <thead><tr><th>প্রোডাক্ট</th><th>মূল্য</th><th>পরিমাণ</th><th>মোট</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($items as $it):
              $price = ProductModel::effectivePrice($it, $role);
              $line = $price * (int) $it['qty'];
              $subtotal += $line;
            ?>
              <tr>
                <td><strong><?= Helpers::e($it['name']) ?></strong></td>
                <td><?= Helpers::money($price) ?></td>
                <td>
                  <form method="post" action="<?= Helpers::baseUrl('cart/update') ?>" style="display:flex;gap:6px;">
                    <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                    <input type="number" name="qty" value="<?= (int) $it['qty'] ?>" min="1" class="form-control" style="width:74px;padding:6px;">
                    <button class="btn btn-soft btn-sm" type="submit">আপডেট</button>
                  </form>
                </td>
                <td><strong><?= Helpers::money($line) ?></strong></td>
                <td>
                  <form method="post" action="<?= Helpers::baseUrl('cart/remove') ?>">
                    <input type="hidden" name="cart_id" value="<?= (int) $it['cart_id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">মুছুন</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;flex-wrap:wrap;gap:12px;">
          <div style="font-size:20px;font-weight:700;">সাবটোটাল: <?= Helpers::money($subtotal) ?></div>
          <a href="<?= Helpers::baseUrl('checkout') ?>" class="btn btn-primary">চেকআউট করুন →</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
