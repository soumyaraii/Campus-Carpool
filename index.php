<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Share the ride. Split the cost.';
require __DIR__ . '/includes/navbar.php';
?>
<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow"><span class="eyebrow-dot"></span> MADE FOR STUDENT COMMUTES</span>
      <h1>Same way?<br><span>Ride together.</span></h1>
      <p class="hero-lead">Find students heading your way, share empty seats and make everyday travel a little easier on your wallet.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= BASE_URL ?>/register.php">Get started <span>→</span></a>
        <a class="btn btn-outline-dark btn-lg" href="<?= BASE_URL ?>/find-ride.php">Explore rides</a>
      </div>
      <div class="hero-proof"><div class="avatar-stack"><i>S</i><i>A</i><i>R</i><i>+</i></div><span>Built around your campus community</span></div>
    </div>
    <div class="hero-art">
      <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
      <div class="ride-card-float">
        <div class="ride-card-top"><span class="live-dot"></span> UPCOMING RIDE <span class="mini-tag">2 seats left</span></div>
        <div class="route-line"><div class="route-point"><b></b><span>IGDTUW</span></div><div class="route-dash"></div><div class="route-point"><b class="teal-point"></b><span>Connaught Place</span></div></div>
        <div class="ride-card-bottom"><div><small>LEAVING AT</small><strong>5:30 PM</strong></div><div><small>YOUR SHARE</small><strong>₹60</strong></div><span class="car-emoji">🚗</span></div>
      </div>
      <div class="floating-note note-top">✦ Less spend, more connection</div><div class="floating-note note-bottom">🧋 Your campus. Your people.</div>
      <div class="hero-sun"></div>
    </div>
  </div>
</section>
<section class="stats-strip"><div class="container stats-grid"><div><strong>01</strong><span>Find a shared route</span></div><div><strong>02</strong><span>Request your seat</span></div><div><strong>03</strong><span>Split the travel cost</span></div></div></section>
<section class="section-pad" id="how-it-works"><div class="container">
  <div class="section-heading"><span class="eyebrow">THE SIMPLE WAY TO MOVE</span><h2>Your commute, <span>reimagined.</span></h2><p>Three small steps to make your next journey easier.</p></div>
  <div class="feature-grid">
    <article class="feature-card"><div class="feature-icon purple-icon">⌕</div><span class="feature-number">01</span><h3>Find your ride</h3><p>Search available rides by pickup, destination and departure time.</p></article>
    <article class="feature-card"><div class="feature-icon teal-icon">↗</div><span class="feature-number">02</span><h3>Connect with students</h3><p>View ride details and request the number of seats you need.</p></article>
    <article class="feature-card"><div class="feature-icon coral-icon">₹</div><span class="feature-number">03</span><h3>Share the cost</h3><p>Travel together and make the journey more affordable for everyone.</p></article>
  </div>
</div></section>
<section class="cta-section"><div class="container cta-inner"><div><span class="eyebrow light-eyebrow">YOUR NEXT RIDE IS CLOSER</span><h2>Good journeys are<br>better shared.</h2></div><a class="btn btn-light btn-lg" href="<?= BASE_URL ?>/register.php">Join CampusCarpool <span>→</span></a><div class="cta-decoration">✳</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
