<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">নতুন অর্ডার তৈরি করুন</h2>
<div class="card" style="max-width:680px;">
  <form method="post" action="<?= Helpers::baseUrl('admin/orders/create') ?>">
    <?= Helpers::csrfField() ?>
    <div class="grid-2">
      <div class="form-group"><label>ক্রেতার নাম</label><input name="customer_name" class="form-control" required></div>
      <div class="form-group"><label>মোবাইল</label><input name="phone" class="form-control" required></div>
    </div>
    <div class="form-group"><label>ঠিকানা</label><textarea name="address" class="form-control" rows="2" required></textarea></div>
    <div class="form-group">
      <label>প্রোডাক্ট</label>
      <select name="product_id" class="form-control" required>
        <?php foreach ($products as $p): ?>
          <option value="<?= (int) $p['id'] ?>"><?= Helpers::e($p['name']) ?> — <?= Helpers::money($p['regular_price']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="grid-3">
      <div class="form-group"><label>পরিমাণ</label><input type="number" name="qty" value="1" min="1" class="form-control"></div>
      <div class="form-group"><label>ডেলিভারি চার্জ</label><input type="number" name="delivery_fee" value="70" class="form-control"></div>
      <div class="form-group"><label>পরিশোধিত (Paid)</label><input type="number" name="paid_amount" value="0" class="form-control"></div>
    </div>
    <button type="submit" class="btn btn-primary">অর্ডার তৈরি করুন</button>
  </form>
</div>
