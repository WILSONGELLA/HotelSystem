<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_header.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && isset($_POST['cancel'])) {
    db()->prepare("UPDATE bookings SET status='cancelled' WHERE id=?")->execute([(int)$_POST['cancel']]);
    header('Location: bookings.php'); exit;
}
$rows = db()->query('SELECT b.*, r.number, r.type FROM bookings b JOIN rooms r ON r.id=b.room_id ORDER BY b.check_in DESC')->fetchAll();
admin_head('Bookings'); ?>
<h1>Bookings (<?= count($rows) ?>)</h1>
<?php if (!$rows): ?><p class="muted">No bookings yet.</p><?php else: ?>
<div class="tbl"><table>
  <tr><th>Ref</th><th>Guest</th><th>Contact</th><th>Room</th><th>Stay</th><th>Total</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $b): ?>
  <tr class="<?= $b['status'] === 'cancelled' ? 'cancelled' : '' ?>">
    <td><?= e($b['ref']) ?></td>
    <td><?= e($b['guest_name']) ?> (<?= (int)$b['guests'] ?>)</td>
    <td><?= e($b['email']) ?><br><?= e($b['phone']) ?></td>
    <td><?= e($b['number']) ?> <?= e($b['type']) ?></td>
    <td><?= e($b['check_in']) ?> to <?= e($b['check_out']) ?></td>
    <td><?= peso($b['total']) ?></td><td><?= e($b['status']) ?></td>
    <td><?php if ($b['status'] === 'confirmed'): ?>
      <form method="post" onsubmit="return confirm('Cancel this booking?')">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button name="cancel" value="<?= (int)$b['id'] ?>">Cancel</button>
      </form><?php endif; ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; admin_foot();
