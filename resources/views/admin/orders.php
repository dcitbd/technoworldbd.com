<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">অর্ডার ম্যানেজমেন্ট (<?= Helpers::e($filter) ?>)</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>অর্ডার</th><th>ক্রেতা</th><th>মোট/বাকি</th><th>স্ট্যাটাস ও কুরিয়ার আপডেট</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong><?= Helpers::e($o['order_number']) ?></strong><br><small><?= Helpers::e(substr($o['created_at'], 0, 16)) ?></small></td>
          <td><?= Helpers::e($o['customer_name']) ?><br><small><?= Helpers::e($o['phone']) ?></small></td>
          <td><?= Helpers::money($o['total']) ?><br><small style="color:#dc2626;">Due: <?= Helpers::money($o['due_amount']) ?></small></td>
          <td>
            <form method="post" action="<?= Helpers::baseUrl('admin/orders/status') ?>" style="display:flex;gap:6px;flex-wrap:wrap;">
              <?= Helpers::csrfField() ?>
              <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
              <select name="order_status" class="form-control" style="width:130px;padding:6px;">
                <?php foreach (['incomplete','pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $st): ?>
                  <option value="<?= $st ?>" <?= $o['order_status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                <?php endforeach; ?>
              </select>
              <input name="paid_amount" type="number" step="0.01" value="<?= Helpers::e((string) $o['paid_amount']) ?>" class="form-control" style="width:95px;padding:6px;" title="Paid">
              <select name="courier_name" class="form-control" style="width:135px;padding:6px;">
                <option value="">কুরিয়ার</option>
                <?php foreach ($couriers as $c): ?>
                  <option value="<?= Helpers::e($c['name']) ?>" <?= $o['courier_name'] === $c['name'] ? 'selected' : '' ?>><?= Helpers::e($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
              <input name="tracking_code" value="<?= Helpers::e((string) $o['tracking_code']) ?>" class="form-control" style="width:120px;padding:6px;" title="Tracking Code">
              <button class="btn btn-primary btn-sm" type="submit">আপডেট</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($orders)): ?><tr><td colspan="4">কোনো অর্ডার পাওয়া যায়নি।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
