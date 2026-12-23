<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">বাল্ক প্রোডাক্ট আপলোড (CSV)</h2>
<div class="card" style="max-width:640px;">
  <p style="font-size:14px;color:#52627a;">CSV কলাম ক্রম: <code>sku,name,regular_price,sale_price,reseller_price,wholesale_price,stock</code></p>
  <form method="post" action="<?= Helpers::baseUrl('admin/products/bulk') ?>" enctype="multipart/form-data">
    <?= Helpers::csrfField() ?>
    <div class="form-group"><label>CSV ফাইল নির্বাচন করুন</label><input type="file" name="csv_file" accept=".csv" class="form-control" required></div>
    <button type="submit" class="btn btn-primary">ইম্পোর্ট করুন</button>
  </form>
</div>
