<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="card" style="max-width:860px;margin:0 auto;">
      <h1 style="margin-top:0;">আমাদের সম্পর্কে — <?= Helpers::e(Helpers::setting('site_name_bn', 'টেকনো ওয়ার্ল্ড বি.ডি')) ?></h1>
      <div><?= Helpers::setting('about_html') ?></div>
    </div>
  </div>
</section>
