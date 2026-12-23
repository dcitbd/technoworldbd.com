<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">প্রোফাইল এবং সেটিংস</h2>
<div class="card" style="max-width:600px;">
  <form method="post" action="<?= Helpers::baseUrl($role . '/profile') ?>">
    <?= Helpers::csrfField() ?>
    <div class="form-group"><label>নাম</label><input name="name" class="form-control" value="<?= Helpers::e($user['name'] ?? '') ?>" required></div>
    <div class="form-group"><label>ইমেইল (অপরিবর্তনীয়)</label><input class="form-control" value="<?= Helpers::e($user['email'] ?? '') ?>" disabled></div>
    <div class="form-group"><label>মোবাইল (অপরিবর্তনীয়)</label><input class="form-control" value="<?= Helpers::e($user['phone'] ?? '') ?>" disabled></div>
    <div class="form-group"><label>দোকান/প্রতিষ্ঠানের নাম</label><input name="shop_name" class="form-control" value="<?= Helpers::e($user['shop_name'] ?? '') ?>"></div>
    <div class="form-group"><label>ঠিকানা</label><textarea name="address" class="form-control" rows="3"><?= Helpers::e($user['address'] ?? '') ?></textarea></div>
    <div class="form-group"><label>নতুন পাসওয়ার্ড (পরিবর্তন করতে চাইলে)</label><input name="new_password" type="password" minlength="6" class="form-control"></div>
    <button type="submit" class="btn btn-primary">আপডেট করুন</button>
  </form>
</div>
