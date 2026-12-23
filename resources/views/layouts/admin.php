<?php
use App\Core\Helpers;
$flashSuccess = Helpers::flash('success');
$flashError = Helpers::flash('error');
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Helpers::e($pageTitle ?? 'Admin Panel — Techno World BD') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::asset('css/app.css') ?>">
  <script>window.TWBD_BASE_URL = <?= json_encode(Helpers::baseUrl()) ?>;</script>
</head>
<body>
<div class="dashboard-shell">
  <aside class="sidebar">
    <a href="<?= Helpers::baseUrl('admin/dashboard') ?>" class="logo-box">
      <img src="<?= Helpers::asset('images/logo.jpg') ?>" alt="Logo">
      <div>
        <div style="font-weight:700;color:#fff;font-size:15px;">TWBD Admin</div>
        <div style="font-size:11.5px;color:#7dd3fc;">admin-TWBD</div>
      </div>
    </a>

    <a class="side-link" href="<?= Helpers::baseUrl('admin/dashboard') ?>">১. ড্যাশবোর্ড</a>

    <div class="side-group">২. প্রোডাক্ট ম্যানেজমেন্ট</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/products') ?>">২.১ প্রোডাক্ট লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/products/add') ?>">২.২ এড প্রোডাক্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/products/bulk') ?>">২.৩ এড বাল্ক প্রোডাক্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/products/low-stock') ?>">২.৪ লো স্টক প্রোডাক্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/products/issues') ?>">২.৫ সমস্যা প্রোডাক্ট</a>

    <div class="side-group">৩. ব্র্যান্ড, ক্যাটাগরি ও ভেরিয়েন্ট</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/brands') ?>">৩.১ ব্র্যান্ড ম্যানেজমেন্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/categories') ?>">৩.২ ক্যাটাগরি ম্যানেজমেন্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/variants') ?>">৩.৩ ভেরিয়েন্ট কালার ও সাইজ</a>

    <div class="side-group">৪. প্রমোশন ম্যানেজমেন্ট</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/banners') ?>">৪.১ ব্যানার ম্যানেজমেন্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/ads') ?>">৪.২ অ্যাডস ম্যানেজমেন্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/landing-pages') ?>">৪.৩ ল্যান্ডিং পেজ’স</a>

    <div class="side-group">৫. অর্ডার ম্যানেজমেন্ট</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders') ?>">৫.১ অর্ডার লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders/incomplete') ?>">৫.২ ইনকমপ্লিট অর্ডার</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders/success') ?>">৫.৩ সাকসেস অর্ডার</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders/due') ?>">৫.৪ ডিউ অর্ডার</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders/custom') ?>">৫.৫ কাস্টম অর্ডার</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/orders/create') ?>">৫.৬ ক্রিয়েট অর্ডার</a>

    <div class="side-group">৬. রিভিউ ও কাস্টমার</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/users/customers') ?>">৬.১ কাস্টমার লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/users/resellers') ?>">৬.২ রিসেলার লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/users/wholesalers') ?>">৬.৩ হোলসেলার লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/visitors') ?>">৬.৪ লাইভ ভিজিটর</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/fraud-check') ?>">৬.৫ ফ্রড চেক</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/reviews') ?>">৬.৬ রিভিউ’স</a>

    <div class="side-group">৭. রিপোর্ট ও সাপোর্ট</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/reports') ?>">৭. রিপোর্ট সেন্টার</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/support') ?>">সাপোর্ট ইনবক্স</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/backup') ?>">ডাটাবেস ব্যাকআপ</a>

    <div class="side-group">৮. সেটিং’স</div>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/couriers') ?>">৮.১ কুরিয়ার ম্যানেজমেন্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/payments') ?>">৮.২ পেমেন্ট ও ডেলিভারি ফি</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/staff') ?>">৮.৩ এডমিন ও কর্মী</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/audit-log') ?>">৮.৪ অডিট ও কর্মী লগ</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/coupons') ?>">৮.৫ অফার ও কুপন</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/website') ?>">৮.৬ ওয়েবসাইট তথ্য আপডেট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/profile') ?>">৮.৭ প্রোফাইল আপডেট</a>
    <a class="side-link" href="<?= Helpers::baseUrl('admin/settings/password') ?>">৮.৮ পাসওয়ার্ড পরিবর্তন</a>

    <div class="side-group">অন্যান্য</div>
    <a class="side-link" href="<?= Helpers::baseUrl('/') ?>">ওয়েবসাইট দেখুন</a>
    <a class="side-link" href="<?= Helpers::baseUrl('logout') ?>" style="color:#fca5a5;">লগআউট</a>
  </aside>

  <main class="dashboard-main">
    <?php if ($flashSuccess): ?><div class="alert alert-success"><?= Helpers::e($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error"><?= Helpers::e($flashError) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= Helpers::asset('js/app.js') ?>"></script>
</body>
</html>
