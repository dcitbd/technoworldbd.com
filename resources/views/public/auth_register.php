<?php
use App\Core\Helpers;
$titles = [
    'customer' => 'কাস্টমার রেজিস্ট্রেশন',
    'reseller' => 'রিসেলার রেজিস্ট্রেশন',
    'wholesaler' => 'হোলসেলার রেজিস্ট্রেশন',
];
?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:520px;margin:18px auto;">
      <h2 style="margin-top:0;"><?= Helpers::e($titles[$role] ?? 'রেজিস্ট্রেশন') ?></h2>
      <form method="post" action="<?= Helpers::baseUrl('register/' . $role) ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group"><label>পূর্ণ নাম</label><input name="name" class="form-control" required></div>
        <div class="form-group"><label>মোবাইল নম্বর (একটি নম্বরে একটিই অ্যাকাউন্ট)</label><input name="phone" class="form-control" required></div>
        <div class="form-group"><label>ইমেইল ঠিকানা</label><input name="email" type="email" class="form-control" required></div>
        <?php if ($role !== 'customer'): ?>
          <div class="form-group"><label>দোকান/পেজের নাম</label><input name="shop_name" class="form-control" required></div>
        <?php endif; ?>
        <div class="form-group"><label>ঠিকানা</label><textarea name="address" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label>পাসওয়ার্ড</label><input name="password" type="password" minlength="6" class="form-control" required></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">রেজিস্টার করুন</button>
      </form>
      <div style="margin:14px 0;">
        <a href="<?= Helpers::baseUrl('auth/google?role=' . urlencode($role)) ?>" class="btn btn-soft" style="width:100%;">Google অ্যাকাউন্ট দিয়ে রেজিস্টার</a>
      </div>
      <p style="text-align:center;font-size:14px;margin-bottom:0;">
        ইতিমধ্যেই অ্যাকাউন্ট আছে? <a href="<?= Helpers::baseUrl('login/' . $role) ?>" style="color:#0284c7;font-weight:600;">লগইন করুন</a>
      </p>
    </div>
  </div>
</section>
