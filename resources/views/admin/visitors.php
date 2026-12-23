<?php use App\Core\Helpers; ?>
<h2 style="margin-top:0;">লাইভ ভিজিটর (গত ৩০ মিনিট)</h2>
<div class="card table-wrap">
  <table class="data-table">
    <thead><tr><th>IP Address</th><th>বর্তমান পেজ</th><th>সর্বশেষ সক্রিয়</th></tr></thead>
    <tbody>
      <?php foreach ($visitors as $v): ?>
        <tr>
          <td><?= Helpers::e($v['ip_address']) ?></td>
          <td><?= Helpers::e($v['current_page']) ?></td>
          <td><?= Helpers::e($v['last_seen']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($visitors)): ?><tr><td colspan="3">এই মুহূর্তে কোনো লাইভ ভিজিটর নেই।</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
