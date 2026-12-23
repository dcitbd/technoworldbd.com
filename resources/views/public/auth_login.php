<?php
use App\Core\Helpers;
$titles = [
    'customer' => 'কাস্টমার লগইন',
    'reseller' => 'রিসেলার লগইন',
    'wholesaler' => 'হোলসেলার লগইন',
    'admin' => 'এডমিন লগইন',
];
?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:460px;margin:18px auto;">
      <h2 style="margin-top:0;"><?= Helpers::e($titles[$role] ?? 'লগইন') ?></h2>
      <form method="post" action="<?= Helpers::baseUrl('login/' . $role) ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group">
          <label><?= $role === 'admin' ? 'ইউজার আইডি বা ইমেইল' : 'ইমেইল বা মোবাইল নম্বর' ?></label>
          <input name="identifier" class="form-control" required>
        </div>
        <div class="form-group">
          <label>পাসওয়ার্ড</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">লগইন করুন</button>
      </form>
      <?php if ($role !== 'admin'): ?>
        <div style="margin:14px 0;text-align:center;">
          <a href="<?= Helpers::baseUrl('auth/google?role=' . urlencode($role)) ?>" class="btn btn-soft" style="width:100%;">Google অ্যাকাউন্ট দিয়ে লগইন</a>
        </div>
        <p style="text-align:center;font-size:14px;margin-bottom:0;">
          নতুন অ্যাকাউন্ট দরকার? <a href="<?= Helpers::baseUrl('register/' . $role) ?>" style="color:#0284c7;font-weight:600;">রেজিস্টার করুন</a>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>
