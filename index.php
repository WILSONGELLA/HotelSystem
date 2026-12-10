<?php $title = 'Book your stay'; $page = 'home'; include 'includes/header.php'; ?>
<section class="hero">
  <div class="hero-inner">
    <h1>Wake up to the harbor.</h1>
    <p>Six rooms and suites on the Cebu waterfront, from a quiet queen to a top-floor penthouse.</p>
  </div>
</section>

<form class="booking-bar" method="get" action="index.php#rooms" id="searchForm">
  <label>Check-in <input type="date" name="in" required></label>
  <label>Check-out <input type="date" name="out" required></label>
  <label>Guests
    <select name="guests">
      <option>1</option><option selected>2</option><option>3</option><option>4</option><option>5</option>
    </select>
  </label>
  <button type="submit">Check availability</button>
</form>

<section class="section" id="rooms">
  <h2 id="roomsTitle">Our rooms</h2>
  <div id="message" role="alert"></div>
  <div id="results"></div>
</section>

<section class="section stay" id="stay">
  <h2>Everything included in your stay</h2>
  <div class="facts">
    <div><h3>Rooftop pool</h3><p>Open daily, 6 AM to 10 PM, with views over the harbor.</p></div>
    <div><h3>Breakfast</h3><p>Served from 6:30 to 10:30 AM, with Cebuano and continental dishes.</p></div>
    <div><h3>Airport transfer</h3><p>Ask the front desk. Mactan-Cebu airport is about 40 minutes away.</p></div>
    <div><h3>Fast Wi-Fi</h3><p>Free in every room and in the lobby lounge.</p></div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
