<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">ফ্রড চেক (ফোন নম্বর দিয়ে অর্ডার ইতিহাস যাচাই)</h2>
<div class="card" style="max-width:640px;">
  <form method="get" action="<?= Helpers::baseUrl('admin/fraud-check') ?>" style="display:flex;gap:10px;">
    <input name="phone" class="form-control" value="<?= Helpers::e($phone) ?>" required>
    <button type="submit" class="btn btn-primary">চেক করুন</button>
  </form>
  <?php if ($result): ?>
    <div style="margin-top:18px;border-top:1px solid #e2e8f0;padding-top:14px;">
      <p><strong>ফোন:</strong> <?= Helpers::e($result['phone']) ?></p>
      <p><strong>মোট অর্ডার:</strong> <?= (int) $result['total_orders'] ?> (<?= Helpers::money($result['total_amount']) ?>)</p>
      <p><strong>সফল ডেলিভারি:</strong> <?= (int) $result['delivered'] ?></p>
      <p><strong>বাতিল/রিটার্ন:</strong> <?= (int) $result['cancelled_returned'] ?> (<?= $result['cancel_rate'] ?>%)</p>
      <p><strong>ঝুঁকির মাত্রা:</strong> <strong><?= Helpers::e($result['risk_level']) ?></strong></p>
    </div>
  <?php endif; ?>
</div>
