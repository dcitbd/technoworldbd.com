<?php
use App\Core\Helpers;
use App\Models\ProductModel;
$subtotal = 0.0;
foreach ($items as $it) {
    $subtotal += ProductModel::effectivePrice($it, $role) * (int) $it['qty'];
}
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>চেকআউট</h2></div>
    <form method="post" action="<?= Helpers::baseUrl('checkout/place') ?>" class="grid-2" style="align-items:start;">
      <?= Helpers::csrfField() ?>
      <div class="card">
        <h3 style="margin-top:0;">ডেলিভারি তথ্য</h3>
        <div class="form-group">
          <label>পূর্ণ নাম</label>
          <input name="customer_name" class="form-control" required value="<?= Helpers::e($user['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>মোবাইল নম্বর</label>
          <input name="phone" class="form-control" required value="<?= Helpers::e($user['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>ইমেইল</label>
          <input name="email" type="email" class="form-control" value="<?= Helpers::e($user['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>ডেলিভারি এরিয়া</label>
          <select name="delivery_area_id" class="form-control" required>
            <?php foreach ($areas as $a): ?>
              <option value="<?= (int) $a['id'] ?>"><?= Helpers::e($a['area_name']) ?> — <?= Helpers::money($a['fee']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>সম্পূর্ণ ঠিকানা</label>
          <textarea name="address" class="form-control" rows="3" required><?= Helpers::e($user['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>পেমেন্ট মেথড</label>
          <select name="payment_method" class="form-control">
            <?php foreach ($payments as $pm): ?>
              <option value="<?= Helpers::e($pm['code']) ?>"><?= Helpers::e($pm['name']) ?><?= $pm['account_number'] ? ' (' . Helpers::e($pm['account_number']) . ')' : '' ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Transaction ID (বিকাশ/নগদ/রকেট হলে)</label>
          <input name="payment_trx_id" class="form-control">
        </div>
        <div class="form-group">
          <label>কুপন কোড (ঐচ্ছিক)</label>
          <input name="coupon_code" class="form-control">
        </div>
        <div class="form-group">
          <label>নোট (ঐচ্ছিক)</label>
          <textarea name="notes" class="form-control" rows="2"></textarea>
        </div>
      </div>

      <div class="card">
        <h3 style="margin-top:0;">অর্ডার সামারি</h3>
        <?php foreach ($items as $it): $p = ProductModel::effectivePrice($it, $role); ?>
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;font-size:14px;">
            <span><?= Helpers::e($it['name']) ?> × <?= (int) $it['qty'] ?></span>
            <strong><?= Helpers::money($p * (int) $it['qty']) ?></strong>
          </div>
        <?php endforeach; ?>
        <div style="display:flex;justify-content:space-between;margin:16px 0;font-size:18px;font-weight:700;">
          <span>সাবটোটাল</span>
          <span><?= Helpers::money($subtotal) ?></span>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;">অর্ডার কনফার্ম করুন</button>
      </div>
    </form>
  </div>
</section>
