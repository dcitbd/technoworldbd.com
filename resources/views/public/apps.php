<?php use App\Core\Helpers; ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>সফটওয়্যার ও অ্যাপস (Techno World BD)</h2></div>
    <div class="apps-grid">
      <div class="app-card">
        <h3>Customer App</h3>
        <p style="font-size:14px;color:#52627a;">মোবাইল ও ডেস্কটপ থেকে সরাসরি শপিং ও অর্ডার ট্র্যাকিংয়ের জন্য।</p>
        <button type="button" class="btn btn-primary pwa-install-btn">ইন্সটল করুন</button>
        <a class="btn btn-soft btn-sm" href="<?= Helpers::baseUrl('customer/dashboard') ?>">ওপেন করুন</a>
      </div>
      <div class="app-card">
        <h3>Reseller App</h3>
        <p style="font-size:14px;color:#52627a;">রিসেলার ক্যাটালগ, অর্ডার এবং এডমিন সাপোর্টের জন্য।</p>
        <button type="button" class="btn btn-primary pwa-install-btn">ইন্সটল করুন</button>
        <a class="btn btn-soft btn-sm" href="<?= Helpers::baseUrl('reseller/dashboard') ?>">ওপেন করুন</a>
      </div>
      <div class="app-card">
        <h3>Wholesaler App</h3>
        <p style="font-size:14px;color:#52627a;">পাইকারি মূল্য ও বাল্ক অর্ডার পরিচালনার জন্য।</p>
        <button type="button" class="btn btn-dark pwa-install-btn">ইন্সটল করুন</button>
        <a class="btn btn-soft btn-sm" href="<?= Helpers::baseUrl('wholesaler/dashboard') ?>">ওপেন করুন</a>
      </div>
    </div>
  </div>
</section>
