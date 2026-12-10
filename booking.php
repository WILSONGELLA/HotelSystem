<?php $title = 'Confirm booking'; $page = 'booking'; include 'includes/header.php'; ?>
<h1>Confirm your booking</h1>
<div class="summary" id="summary"></div>

<form class="stack" id="bookingForm" novalidate>
  <label>Full name <input name="guest" autocomplete="name" required></label>
  <label>Email <input type="email" name="email" autocomplete="email" required></label>
  <label>Phone <input type="tel" name="phone" autocomplete="tel" required></label>
  <div id="formError" class="err" role="alert" hidden></div>
  <button type="submit">Confirm booking</button>
  <a href="index.php" id="backLink">Choose a different room</a>
</form>
<?php include 'includes/footer.php'; ?>
