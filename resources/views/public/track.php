<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:680px;margin:0 auto;">
      <h2 style="margin-top:0;">অর্ডার ট্র্যাকিং</h2>
      <form method="get" action="<?= Helpers::baseUrl('track') ?>" style="display:flex;gap:10px;">
        <input name="order" class="form-control" value="<?= Helpers::e($orderNo) ?>" required>
        <button type="submit" class="btn btn-primary">ট্র্যাক করুন</button>
      </form>
      <?php if ($orderNo !== '' && !$order): ?>
        <div class="alert alert-error">এই অর্ডার নম্বরে কোনো তথ্য পাওয়া যায়নি।</div>
      <?php elseif ($order): ?>
        <div style="margin-top:20px;border-top:1px solid #e2e8f0;padding-top:16px;">
          <p><strong>অর্ডার নম্বর:</strong> <?= Helpers::e($order['order_number']) ?></p>
          <p><strong>স্ট্যাটাস:</strong> <?= Helpers::e(ucfirst($order['order_status'])) ?></p>
          <p><strong>কুরিয়ার:</strong> <?= Helpers::e($order['courier_name'] ?: 'প্রক্রিয়াধীন') ?></p>
          <p><strong>মোট মূল্য:</strong> <?= Helpers::money($order['total']) ?> | বাকি: <?= Helpers::money($order['due_amount']) ?></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
