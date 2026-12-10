<?php
function admin_head(string $title): void { ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Harbor Point Staff</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-page="admin">
<header class="site-header">
  <a class="brand" href="dashboard.php">Harbor Point · Staff</a>
  <nav>
    <a href="dashboard.php">Dashboard</a><a href="bookings.php">Bookings</a><a href="rooms.php">Rooms</a>
    <a href="logout.php">Sign out</a>
  </nav>
</header>
<main>
<?php }
function admin_foot(): void { echo '</main></body></html>'; }
