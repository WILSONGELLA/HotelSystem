<?php
$title = 'Booking confirmed';
$page = 'confirmation';
require __DIR__ . '/includes/functions.php';
$ref = $_SESSION['last_booking'] ?? '';
include __DIR__ . '/includes/header.php';
?>
<section class="ok">
  <h1>Booking confirmed</h1>
  <?php if ($ref): ?>
    <p>Your confirmation reference</p>
    <p class="ref"><?= e($ref) ?></p>
  <?php else: ?>
    <p>We could not find a recent booking in this browser session.</p>
  <?php endif; ?>
  <p>Payment is due at the front desk. We look forward to welcoming you.</p>
  <a class="btn" href="index.php">Return to rooms</a>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
