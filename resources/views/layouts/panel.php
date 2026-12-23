<?php
use App\Core\Helpers;
$flashSuccess = Helpers::flash('success');
$flashError = Helpers::flash('error');
$roleLabel = match ($role ?? 'customer') {
    'reseller' => 'রিসেলার প্যানেল',
    'wholesaler' => 'হোলসেলার প্যানেল',
    default => 'কাস্টমার প্যানেল',
};
$manifest = match ($role ?? 'customer') {
    'reseller' => 'manifest-reseller.json',
    'wholesaler' => 'manifest-wholesaler.json',
    default => 'manifest-customer.json',
};
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Helpers::e($pageTitle ?? $roleLabel) ?></title>
  <link rel="manifest" href="<?= Helpers::asset($manifest) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::asset('css/app.css') ?>">
  <script>window.TWBD_BASE_URL = <?= json_encode(Helpers::baseUrl()) ?>;</script>
</head>
<body>
<div class="dashboard-shell">
  <aside class="sidebar">
    <a href="<?= Helpers::baseUrl('/') ?>" class="logo-box">
      <img src="<?= Helpers::asset('images/logo.jpg') ?>" alt="Logo">
      <div>
        <div style="font-weight:700;color:#fff;font-size:15px;">Techno World BD</div>
        <div style="font-size:12px;color:#7dd3fc;"><?= Helpers::e($roleLabel) ?></div>
      </div>
    </a>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/dashboard') ?>">ড্যাশবোর্ড</a>
    <?php if ($role !== 'customer'): ?>
      <a class="side-link" href="<?= Helpers::baseUrl($role . '/catalog') ?>"><?= $role === 'wholesaler' ? 'হোলসেলার প্রাইস/ক্যাটালগ' : 'রিসেলিং প্রাইস/ক্যাটালগ' ?></a>
    <?php endif; ?>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/orders') ?>">অর্ডার লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/cart') ?>">কার্ট লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/favorites') ?>">ফেভারিট লিস্ট</a>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/support') ?>">সাপোর্ট (মেসেঞ্জার)</a>
    <a class="side-link" href="<?= Helpers::baseUrl($role . '/profile') ?>">প্রোফাইল এবং সেটিংস</a>
    <div class="side-group">অন্যান্য</div>
    <a class="side-link" href="<?= Helpers::baseUrl('products') ?>">শপ ভিজিট করুন</a>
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
