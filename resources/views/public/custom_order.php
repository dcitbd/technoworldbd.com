<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:680px;margin:0 auto;">
      <h2 style="margin-top:0;">কাস্টম অর্ডার অনুরোধ</h2>
      <form method="post" action="<?= Helpers::baseUrl('custom-order') ?>">
        <?= Helpers::csrfField() ?>
        <div class="grid-2">
          <div class="form-group"><label>আপনার নাম</label><input name="name" class="form-control" required></div>
          <div class="form-group"><label>মোবাইল নম্বর</label><input name="phone" class="form-control" required></div>
        </div>
        <div class="form-group"><label>ইমেইল</label><input name="email" type="email" class="form-control"></div>
        <div class="form-group"><label>প্রোডাক্টের নাম</label><input name="product_title" class="form-control" required></div>
        <div class="grid-3">
          <div class="form-group"><label>ব্র্যান্ড/মডেল</label><input name="brand_model" class="form-control"></div>
          <div class="form-group"><label>পরিমাণ</label><input name="quantity" type="number" value="1" min="1" class="form-control"></div>
          <div class="form-group"><label>বাজেট</label><input name="budget" class="form-control"></div>
        </div>
        <div class="form-group"><label>বিস্তারিত তথ্য</label><textarea name="details" class="form-control" rows="4"></textarea></div>
        <button type="submit" class="btn btn-primary">অনুরোধ পাঠান</button>
      </form>
    </div>
  </div>
</section>
