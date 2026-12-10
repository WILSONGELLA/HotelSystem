<?php
// Run once from the command line:  php database/create_admin.php "Name" email@example.com "password"
if (PHP_SAPI !== 'cli') exit('Run this from the command line.');
require __DIR__ . '/../config/database.php';
[$script, $name, $email, $pass] = $argv + [null, null, null, null];
if (!$name || !$email || strlen((string)$pass) < 8) exit("Usage: php create_admin.php \"Name\" email \"password (8+ chars)\"\n");
db()->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)')
    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
echo "Admin created: $email\n";
