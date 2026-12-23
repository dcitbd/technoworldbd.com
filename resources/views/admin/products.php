<?php use App\Core\Helpers; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
  <h2 style="margin:0;">প্রোডাক্ট ম্যানেজমেন্ট (<?= Helpers::e($filter) ?>)</h2>
  <a href="<?= Helpers::baseUrl('admin/products/add') ?>" class="btn btn-primary">+ নতুন প্রোডাক্ট</a>
</div>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>SKU</th><th>নাম</th><th>রেগুলার</th><th>সেল</th><th>রিসেলার</th><th>হোলসেল</th><th>স্টক</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= Helpers::e($p['sku']) ?></td>
          <td><strong><?= Helpers::e($p['name']) ?></strong><br><small style="color:#64748b;"><?= Helpers::e($p['brand_name'] ?? '') ?> <?= $p['has_issue'] ? '• সমস্যা চিহ্নিত' : '' ?></small></td>
          <td><?= Helpers::money($p['regular_price']) ?></td>
          <td><?= $p['sale_price'] ? Helpers::money($p['sale_price']) : '-' ?></td>
          <td><?= Helpers::money($p['reseller_price']) ?></td>
          <td><?= Helpers::money($p['wholesale_price']) ?></td>
          <td><?= (int) $p['stock'] ?></td>
          <td style="display:flex;gap:6px;">
            <a href="<?= Helpers::baseUrl('admin/products/edit/' . (int) $p['id']) ?>" class="btn btn-soft btn-sm">এডিট</a>
            <form method="post" action="<?= Helpers::baseUrl('admin/products/delete') ?>" onsubmit="return confirm('মুছে ফেলবেন?')">
              <?= Helpers::csrfField() ?>
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">মুছুন</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($products)): ?><tr><td colspan="8">কোনো প্রোডাক্ট পাওয়া যায়নি।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
