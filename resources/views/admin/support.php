<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">সাপোর্ট ইনবক্স (Customer / Reseller / Wholesaler)</h2>
<div class="grid-2" style="grid-template-columns:280px 1fr;align-items:start;">
  <div class="card" style="padding:12px;">
    <?php foreach ($threads as $t): ?>
      <a href="<?= Helpers::baseUrl('admin/support?user_id=' . (int) $t['id']) ?>"
         style="display:block;padding:10px;border-radius:10px;margin-bottom:6px;background:<?= $activeUserId === (int) $t['id'] ? '#e0f2fe' : '#f8fafc' ?>;">
        <strong><?= Helpers::e($t['name']) ?></strong> (<?= Helpers::e($t['role']) ?>)
        <?php if ((int) $t['unread_count'] > 0): ?><span class="icon-badge" style="position:static;margin-left:6px;"><?= (int) $t['unread_count'] ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
    <?php if (empty($threads)): ?><p style="font-size:13px;color:#64748b;">কোনো মেসেজ নেই।</p><?php endif; ?>
  </div>
  <div class="card">
    <div class="chat-box">
      <?php foreach ($messages as $m): ?>
        <div class="msg <?= $m['sender_role'] === 'admin' ? 'me' : 'them' ?>">
          <div><?= nl2br(Helpers::e($m['message'])) ?></div>
          <div style="font-size:11px;opacity:.75;margin-top:4px;"><?= Helpers::e(substr($m['created_at'], 0, 16)) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($activeUserId > 0): ?>
      <form method="post" action="<?= Helpers::baseUrl('admin/support') ?>" style="display:flex;gap:10px;margin-top:12px;">
        <?= Helpers::csrfField() ?>
        <input type="hidden" name="user_id" value="<?= (int) $activeUserId ?>">
        <input name="message" class="form-control" required>
        <button class="btn btn-primary" type="submit">উত্তর দিন</button>
      </form>
    <?php endif; ?>
  </div>
</div>
