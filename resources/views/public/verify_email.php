<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:520px;margin:0 auto;text-align:center;padding:38px;">
      <h2 style="color:<?= $ok ? '#059669' : '#dc2626' ?>;margin-top:0;"><?= $ok ? 'সফল' : 'ব্যর্থ' ?></h2>
      <p><?= Helpers::e($message) ?></p>
      <a href="<?= Helpers::baseUrl('login/customer') ?>" class="btn btn-primary">লগইন পেজে যান</a>
    </div>
  </div>
</section>
