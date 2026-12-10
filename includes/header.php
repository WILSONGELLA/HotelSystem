<?php
$title = $title ?? 'Harbor Point';
$page = $page ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Harbor Point</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="<?= e($page) ?>">
<header class="site-header<?= $page === 'home' ? ' over-hero' : '' ?>">
  <a class="brand" href="index.php">Harbor Point</a>
  <nav>
    <a href="index.php#rooms">Rooms</a>
    <a href="index.php#stay">Facilities</a>
  </nav>
</header>
<main>
