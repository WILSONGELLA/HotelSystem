<?php
require_once __DIR__ . '/functions.php';

function admin_logged_in(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!admin_logged_in()) { header('Location: login.php'); exit; }
}
