<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_header.php';
require_admin();
$pdo = db(); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    if (isset($_POST['toggle'])) {
        $pdo->prepare('UPDATE rooms SET active = 1 - active WHERE id=?')->execute([(int)$_POST['toggle']]);
        header('Location: rooms.php'); exit;
    }
    $f = [trim($_POST['number'] ?? ''), trim($_POST['type'] ?? ''), (int)($_POST['capacity'] ?? 0), (float)($_POST['price'] ?? 0),
          (int)($_POST['size'] ?? 0), in_array($_POST['tone'] ?? '', ['sea','dusk','reef','brass'], true) ? $_POST['tone'] : 'sea',
          trim($_POST['tags'] ?? '')];
    if ($f[0] === '' || $f[1] === '' || $f[2] < 1 || $f[3] <= 0) $error = 'Enter a room number, type, capacity and a price above zero.';
    else {
        try {
            if (!empty($_POST['id'])) $pdo->prepare('UPDATE rooms SET number=?,type=?,capacity=?,price=?,size=?,tone=?,tags=? WHERE id=?')->execute([...$f, (int)$_POST['id']]);
            else $pdo->prepare('INSERT INTO rooms (number,type,capacity,price,size,tone,tags) VALUES (?,?,?,?,?,?,?)')->execute($f);
            header('Location: rooms.php'); exit;
        } catch (PDOException $ex) { $error = 'That room number already exists.'; }
    }
}
$edit = null;
if (isset($_GET['edit'])) { $st = $pdo->prepare('SELECT * FROM rooms WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch() ?: null; }
$rooms = $pdo->query('SELECT * FROM rooms ORDER BY number')->fetchAll();
admin_head('Rooms'); ?>
<h1>Rooms</h1>
<div class="tbl"><table>
  <tr><th>No.</th><th>Type</th><th>Sleeps</th><th>Price / night</th><th>Status</th><th></th></tr>
  <?php foreach ($rooms as $r): ?>
  <tr class="<?= $r['active'] ? '' : 'cancelled' ?>">
    <td><?= e($r['number']) ?></td><td><?= e($r['type']) ?></td><td><?= (int)$r['capacity'] ?></td><td><?= peso($r['price']) ?></td>
    <td><?= $r['active'] ? 'Bookable' : 'Hidden' ?></td>
    <td style="display:flex;gap:8px">
      <a class="btn ghost" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
      <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button name="toggle" value="<?= (int)$r['id'] ?>"><?= $r['active'] ? 'Hide' : 'Show' ?></button></form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>

<h2 style="margin-top:40px"><?= $edit ? 'Edit room ' . e($edit['number']) : 'Add a room' ?></h2>
<?php if ($error): ?><div class="err" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="stack">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
  <label>Room number <input name="number" value="<?= e($edit['number'] ?? '') ?>" required></label>
  <label>Type <input name="type" value="<?= e($edit['type'] ?? '') ?>" required></label>
  <label>Sleeps up to <input type="number" min="1" max="10" name="capacity" value="<?= e($edit['capacity'] ?? 2) ?>" required></label>
  <label>Price per night (₱) <input type="number" min="1" step="0.01" name="price" value="<?= e($edit['price'] ?? '') ?>" required></label>
  <label>Size (m²) <input type="number" min="0" name="size" value="<?= e($edit['size'] ?? 0) ?>"></label>
  <label>Card color
    <select name="tone"><?php foreach (['sea','dusk','reef','brass'] as $t) echo '<option' . (($edit['tone'] ?? 'sea') === $t ? ' selected' : '') . ">$t</option>"; ?></select></label>
  <label>Features (comma separated) <input name="tags" value="<?= e($edit['tags'] ?? '') ?>"></label>
  <button type="submit"><?= $edit ? 'Save changes' : 'Add room' ?></button>
</form>
<?php admin_foot();
