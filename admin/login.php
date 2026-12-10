<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_header.php';
if (admin_logged_in()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $error = 'Session expired. Reload and try again.';
    else {
        $st = db()->prepare('SELECT * FROM admins WHERE email=?');
        $st->execute([trim($_POST['email'] ?? '')]);
        $a = $st->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $a['id']; $_SESSION['admin_name'] = $a['name'];
            header('Location: dashboard.php'); exit;
        }
        $error = 'Wrong email or password.';
    }
}
admin_head('Sign in'); ?>
<h1>Staff sign-in</h1>
<?php if ($error): ?><div class="err" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="stack">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button type="submit">Sign in</button>
</form>
<?php admin_foot();
