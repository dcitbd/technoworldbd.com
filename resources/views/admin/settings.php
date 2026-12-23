<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">সেটিংস — <?= Helpers::e(ucfirst($tab)) ?></h2>

<?php if ($tab === 'website'): ?>
  <div class="card">
    <form method="post" action="<?= Helpers::baseUrl('admin/settings/website') ?>">
      <?= Helpers::csrfField() ?>
      <div class="grid-2">
        <div class="form-group"><label>Shop Name (EN)</label><input name="site_name" class="form-control" value="<?= Helpers::e($settings['site_name'] ?? '') ?>"></div>
        <div class="form-group"><label>Shop Name (BN)</label><input name="site_name_bn" class="form-control" value="<?= Helpers::e($settings['site_name_bn'] ?? '') ?>"></div>
        <div class="form-group"><label>Mobile</label><input name="phone" class="form-control" value="<?= Helpers::e($settings['phone'] ?? '') ?>"></div>
        <div class="form-group"><label>Email</label><input name="email" class="form-control" value="<?= Helpers::e($settings['email'] ?? '') ?>"></div>
      </div>
      <div class="form-group"><label>Tagline</label><input name="tagline" class="form-control" value="<?= Helpers::e($settings['tagline'] ?? '') ?>"></div>
      <div class="form-group"><label>Notice Bar Text</label><input name="notice_text" class="form-control" value="<?= Helpers::e($settings['notice_text'] ?? '') ?>"></div>
      <div class="form-group"><label>Swiper Notifications (JSON Array)</label><textarea name="swiper_notices" rows="2" class="form-control"><?= Helpers::e($settings['swiper_notices'] ?? '[]') ?></textarea></div>
      <h3>Social Media Links (বাংলাদেশের জনপ্রিয় সকল সোশ্যাল একাউন্ট)</h3>
      <div class="grid-2">
        <?php foreach (['facebook_url'=>'Facebook','instagram_url'=>'Instagram','tiktok_url'=>'TikTok','youtube_url'=>'YouTube','whatsapp_url'=>'WhatsApp','telegram_url'=>'Telegram','twitter_url'=>'X / Twitter','linkedin_url'=>'LinkedIn','messenger_url'=>'Messenger','threads_url'=>'Threads','pinterest_url'=>'Pinterest'] as $k => $lbl): ?>
          <div class="form-group"><label><?= $lbl ?></label><input name="<?= $k ?>" class="form-control" value="<?= Helpers::e($settings[$k] ?? '') ?>"></div>
        <?php endforeach; ?>
      </div>
      <h3>Google OAuth Settings</h3>
      <div class="grid-2">
        <div class="form-group"><label>Google Client ID</label><input name="google_client_id" class="form-control" value="<?= Helpers::e($settings['google_client_id'] ?? '') ?>"></div>
        <div class="form-group"><label>Google Client Secret</label><input name="google_client_secret" class="form-control" value="<?= Helpers::e($settings['google_client_secret'] ?? '') ?>"></div>
      </div>
      <button type="submit" class="btn btn-primary">আপডেট সংরক্ষণ করুন</button>
    </form>
  </div>

<?php elseif ($tab === 'couriers'): ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card">
      <form method="post" action="<?= Helpers::baseUrl('admin/settings/couriers') ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group"><label>কুরিয়ার নাম</label><input name="name" class="form-control" required></div>
        <div class="form-group"><label>API URL</label><input name="api_url" class="form-control"></div>
        <div class="form-group"><label>API Key</label><input name="api_key" class="form-control"></div>
        <div class="form-group"><label>API Secret</label><input name="api_secret" class="form-control"></div>
        <button class="btn btn-primary" type="submit">যুক্ত করুন</button>
      </form>
    </div>
    <div class="card table-wrap">
      <table class="data-table"><thead><tr><th>নাম</th><th>স্ট্যাটাস</th></tr></thead><tbody>
        <?php foreach ($couriers as $c): ?><tr><td><?= Helpers::e($c['name']) ?></td><td><?= Helpers::e($c['status']) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
  </div>

<?php elseif ($tab === 'payments'): ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card">
      <h3 style="margin-top:0;">নতুন ডেলিভারি এরিয়া ও ফি</h3>
      <form method="post" action="<?= Helpers::baseUrl('admin/settings/delivery-areas') ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group"><label>এরিয়ার নাম</label><input name="area_name" class="form-control" required></div>
        <div class="form-group"><label>ডেলিভারি ফি</label><input name="fee" type="number" class="form-control" required></div>
        <div class="form-group"><label>সম্ভাব্য সময়</label><input name="estimated_days" class="form-control"></div>
        <button class="btn btn-primary" type="submit">যুক্ত করুন</button>
      </form>
    </div>
    <div class="card table-wrap">
      <table class="data-table"><thead><tr><th>এরিয়া</th><th>ফি</th><th>সময়</th></tr></thead><tbody>
        <?php foreach ($areas as $a): ?><tr><td><?= Helpers::e($a['area_name']) ?></td><td><?= Helpers::money($a['fee']) ?></td><td><?= Helpers::e($a['estimated_days']) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
  </div>

<?php elseif ($tab === 'coupons'): ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card">
      <form method="post" action="<?= Helpers::baseUrl('admin/settings/coupons') ?>">
        <?= Helpers::csrfField() ?>
        <div class="form-group"><label>কুপন কোড</label><input name="code" class="form-control" required></div>
        <div class="form-group"><label>টাইপ</label><select name="discount_type" class="form-control"><option value="percent">Percent (%)</option><option value="fixed">Fixed (৳)</option></select></div>
        <div class="form-group"><label>মান</label><input name="discount_value" type="number" class="form-control" required></div>
        <div class="form-group"><label>ন্যূনতম অর্ডার</label><input name="min_order" type="number" value="0" class="form-control"></div>
        <div class="form-group"><label>মেয়াদ শেষ</label><input name="expires_at" type="date" class="form-control"></div>
        <button class="btn btn-primary" type="submit">তৈরি করুন</button>
      </form>
    </div>
    <div class="card table-wrap">
      <table class="data-table"><thead><tr><th>কোড</th><th>ডিসকাউন্ট</th><th>ব্যবহৃত</th></tr></thead><tbody>
        <?php foreach ($coupons as $cp): ?><tr><td><strong><?= Helpers::e($cp['code']) ?></strong></td><td><?= Helpers::e((string) $cp['discount_value']) ?> (<?= Helpers::e($cp['discount_type']) ?>)</td><td><?= (int) $cp['used_count'] ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
  </div>

<?php elseif ($tab === 'staff'): ?>
  <div class="card table-wrap">
    <table class="data-table"><thead><tr><th>নাম</th><th>ইউজারনেম</th><th>ইমেইল</th><th>রোল</th></tr></thead><tbody>
      <?php foreach ($staff as $s): ?><tr><td><?= Helpers::e($s['name']) ?></td><td><?= Helpers::e($s['username'] ?? '-') ?></td><td><?= Helpers::e($s['email']) ?></td><td><?= Helpers::e($s['role']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
  </div>

<?php elseif ($tab === 'audit-log'): ?>
  <div class="card table-wrap">
    <table class="data-table"><thead><tr><th>ব্যবহারকারী</th><th>অ্যাকশন</th><th>IP</th><th>সময়</th></tr></thead><tbody>
      <?php foreach ($auditLogs as $lg): ?><tr><td><?= Helpers::e($lg['user_label']) ?></td><td><?= Helpers::e($lg['action']) ?></td><td><?= Helpers::e($lg['ip_address']) ?></td><td><?= Helpers::e($lg['created_at']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
  </div>

<?php elseif ($tab === 'password'): ?>
  <div class="card" style="max-width:480px;">
    <form method="post" action="<?= Helpers::baseUrl('admin/settings/password') ?>">
      <?= Helpers::csrfField() ?>
      <div class="form-group"><label>নতুন পাসওয়ার্ড</label><input name="new_password" type="password" minlength="6" class="form-control" required></div>
      <button type="submit" class="btn btn-primary">পাসওয়ার্ড পরিবর্তন করুন</button>
    </form>
  </div>

<?php else: ?>
  <div class="card" style="max-width:520px;">
    <p><strong>নাম:</strong> <?= Helpers::e($adminUser['name'] ?? '') ?></p>
    <p><strong>ইউজার আইডি:</strong> <?= Helpers::e($adminUser['username'] ?? 'admin-TWBD') ?></p>
    <p><strong>ইমেইল:</strong> <?= Helpers::e($adminUser['email'] ?? '') ?></p>
  </div>
<?php endif; ?>
