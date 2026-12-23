<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:640px;margin:0 auto;text-align:center;padding:42px;">
      <h1 style="color:#059669;margin-top:0;">অর্ডার সফলভাবে সম্পন্ন হয়েছে!</h1>
      <?php if ($order): ?>
        <p style="font-size:16px;">অর্ডার নম্বর: <strong><?= Helpers::e($order['order_number']) ?></strong></p>
        <p>মোট মূল্য: <strong><?= Helpers::money($order['total']) ?></strong></p>
        <p style="color:#64748b;">স্ট্যাটাস: <?= Helpers::e(ucfirst($order['order_status'])) ?></p>
        <a href="<?= Helpers::baseUrl('track?order=' . urlencode($order['order_number'])) ?>" class="btn btn-primary">অর্ডার ট্র্যাক করুন</a>
      <?php endif; ?>
      <a href="<?= Helpers::baseUrl('products') ?>" class="btn btn-soft">আরও শপিং করুন</a>
    </div>
  </div>
</section>
