<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">সাপোর্ট মেসেঞ্জার (Admin এর সাথে সরাসরি চ্যাট)</h2>
<div class="card">
  <div class="chat-box" id="supportChatBox">
    <?php foreach ($messages as $m): ?>
      <div class="msg <?= $m['sender_role'] === 'user' ? 'me' : 'them' ?>">
        <div><?= nl2br(Helpers::e($m['message'])) ?></div>
        <div style="font-size:11px;opacity:.75;margin-top:4px;"><?= Helpers::e(substr($m['created_at'], 0, 16)) ?></div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($messages)): ?>
      <div style="text-align:center;color:#64748b;font-size:14px;">আপনার প্রশ্ন বা সহযোগিতার জন্য নিচে মেসেজ লিখুন।</div>
    <?php endif; ?>
  </div>
  <form method="post" action="<?= Helpers::baseUrl($role . '/support') ?>" style="display:flex;gap:10px;margin-top:14px;">
    <?= Helpers::csrfField() ?>
    <input name="message" class="form-control" required autocomplete="off">
    <button type="submit" class="btn btn-primary">পাঠান</button>
  </form>
</div>
