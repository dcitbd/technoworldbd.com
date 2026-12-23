<?php
use App\Core\Helpers;
use App\Models\ProductModel;
?>
<h2 style="margin-top:0;"><?= $role === 'wholesaler' ? 'হোলসেলার প্রাইস / ক্যাটালগ' : 'রিসেলিং প্রাইস / ক্যাটালগ' ?></h2>
<form method="get" style="display:flex;gap:10px;margin-bottom:18px;max-width:480px;">
  <input name="q" class="form-control" value="<?= Helpers::e($_GET['q'] ?? '') ?>">
  <button class="btn btn-primary" type="submit">খুঁজুন</button>
</form>
<div class="card table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>প্রোডাক্ট</th>
        <th>রেগুলার মূল্য</th>
        <th><?= $role === 'wholesaler' ? 'হোলসেল মূল্য' : 'রিসেলিং মূল্য' ?></th>
        <th>স্টক</th>
        <th>অ্যাকশন</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($result['items'] as $p): $special = ProductModel::effectivePrice($p, $role); ?>
        <tr>
          <td><strong><?= Helpers::e($p['name']) ?></strong><br><small style="color:#64748b;"><?= Helpers::e($p['sku']) ?></small></td>
          <td><?= Helpers::money($p['regular_price']) ?></td>
          <td style="color:#0284c7;font-weight:700;"><?= Helpers::money($special) ?></td>
          <td><?= (int) $p['stock'] ?></td>
          <td>
            <form method="post" action="<?= Helpers::baseUrl('cart/add') ?>" style="display:flex;gap:6px;">
              <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
              <input type="number" name="qty" value="<?= $role === 'wholesaler' ? (int) ($p['wholesale_min_qty'] ?? 3) : 1 ?>" min="1" class="form-control" style="width:70px;padding:6px;">
              <button class="btn btn-primary btn-sm" type="submit">কার্টে যোগ</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= Helpers::paginationLinks((int) $result['page'], (int) $result['total_pages'], $_GET) ?>
