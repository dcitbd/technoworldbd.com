<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div class="card">
      <h2 style="margin-top:0;">যোগাযোগ করুন</h2>
      <p><strong>শপ:</strong> <?= Helpers::e(Helpers::setting('site_name_bn', 'টেকনো ওয়ার্ল্ড বি.ডি')) ?> (<?= Helpers::e(Helpers::setting('site_name', 'Techno World BD')) ?>)</p>
      <p><strong>মোবাইল:</strong> <?= Helpers::e(Helpers::setting('phone', '+880 1351-003958')) ?></p>
      <p><strong>ইমেইল:</strong> <?= Helpers::e(Helpers::setting('email', 'contact@technoworldbd.com')) ?></p>
      <p><strong>ঠিকানা:</strong> <?= Helpers::e(Helpers::setting('address', 'ঢাকা, বাংলাদেশ')) ?></p>
    </div>
    <div class="card">
      <h3 style="margin-top:0;">মেসেজ পাঠান</h3>
      <form method="post" action="<?= Helpers::baseUrl('contact') ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group"><label>নাম</label><input name="name" class="form-control" required></div>
        <div class="form-group"><label>ইমেইল</label><input name="email" type="email" class="form-control"></div>
        <div class="form-group"><label>মোবাইল</label><input name="phone" class="form-control"></div>
        <div class="form-group"><label>বিষয়</label><input name="subject" class="form-control"></div>
        <div class="form-group"><label>বার্তা</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
        <button type="submit" class="btn btn-primary">পাঠান</button>
      </form>
    </div>
  </div>
</section>
