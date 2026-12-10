<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_header.php';
require_admin();
$pdo = db(); $today = date('Y-m-d');
$count = function (string $where, array $p = []) use ($pdo) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status='confirmed' AND $where"); $st->execute($p); return (int)$st->fetchColumn();
};
$totalRooms = (int)$pdo->query('SELECT COUNT(*) FROM rooms WHERE active=1')->fetchColumn();
$inHouse = $count('check_in <= ? AND check_out > ?', [$today, $today]);
$list = function (string $col) use ($pdo, $today) {
    $st = $pdo->prepare("SELECT b.ref,b.guest_name,b.phone,r.number,r.type FROM bookings b JOIN rooms r ON r.id=b.room_id
                         WHERE b.status='confirmed' AND b.$col = ? ORDER BY r.number");
    $st->execute([$today]); return $st->fetchAll();
};
admin_head('Dashboard'); ?>
<h1>Today, <?= e(date('j F Y')) ?></h1>
<div class="facts">
  <div><h3><?= $inHouse ?> / <?= $totalRooms ?></h3><p>Rooms occupied tonight</p></div>
  <div><h3><?= $count('check_in = ?', [$today]) ?></h3><p>Arrivals today</p></div>
  <div><h3><?= $count('check_out = ?', [$today]) ?></h3><p>Departures today</p></div>
  <div><h3><?= $count('check_in > ?', [$today]) ?></h3><p>Upcoming bookings</p></div>
</div>
<?php foreach (['check_in' => 'Arrivals today', 'check_out' => 'Departures today'] as $col => $label): $rows = $list($col); ?>
  <h2 style="margin-top:36px"><?= $label ?></h2>
  <?php if (!$rows): ?><p class="muted">None.</p><?php else: ?>
  <div class="tbl"><table>
    <tr><th>Ref</th><th>Guest</th><th>Phone</th><th>Room</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['ref']) ?></td><td><?= e($r['guest_name']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['number']) ?> <?= e($r['type']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
<?php endforeach; admin_foot();
