<?php
require_once __DIR__ . '/config/db.php'; require_once __DIR__ . '/includes/auth-check.php'; require_login(); require_once __DIR__ . '/includes/preferences.php'; require_once __DIR__ . '/includes/ratings.php';
$user = current_user($pdo);
$rideId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT r.*, u.name AS driver_name, u.gender AS driver_gender, u.phone AS driver_phone, u.branch AS driver_branch, u.year AS driver_year FROM rides r JOIN users u ON u.user_id = r.driver_id WHERE r.ride_id = ?');
$stmt->execute([$rideId]);
$ride = $stmt->fetch();

// ACCESS RULE: the page exists only for the ride's driver (once someone is accepted) or for a
// passenger whose booking was ACCEPTED. The driver loads every accepted passenger; a passenger
// only ever loads their OWN accepted booking, so other riders' details never reach this page.
$isDriver = $ride && (int)$ride['driver_id'] === (int)$user['user_id'];
$passengers = [];
if ($ride) {
    $sql = "SELECT b.booking_id, b.passenger_id, b.seats_requested, u.name, u.gender, u.phone, u.branch, u.year FROM bookings b JOIN users u ON u.user_id = b.passenger_id WHERE b.ride_id = ? AND b.status = 'accepted'";
    $params = [$rideId];
    if (!$isDriver) { $sql .= ' AND b.passenger_id = ?'; $params[] = $user['user_id']; }
    $q = $pdo->prepare($sql . ' ORDER BY b.created_at');
    $q->execute($params);
    $passengers = $q->fetchAll();
}
$allowed = $ride && count($passengers) > 0;

if ($allowed) {
    $dep = strtotime($ride['departure_time']);
    $upcoming = $dep > time();
    $fare = (float)$ride['fare'];
    $seatsBooked = (int)array_sum(array_column($passengers, 'seats_requested'));
    $mine = $isDriver ? null : $passengers[0];

    // --- ratings ---
    $finished    = ride_is_finished($ride['status'], $ride['departure_time']);       // 90 min after departure, or marked completed
    $canComplete = $isDriver && $ride['status'] === 'active' && !$upcoming;          // driver may close a departed ride early
    $opensAt     = date('D, d M · h:i A', rating_opens_at($ride['departure_time']));
    $ids = array_map('intval', array_column($passengers, 'booking_id'));
    $q = $pdo->prepare('SELECT booking_id, stars FROM ratings WHERE rater_id = ? AND booking_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
    $q->execute(array_merge([(int)$user['user_id']], $ids));
    $myRatings = [];                                                                  // booking_id => stars I already gave
    foreach ($q->fetchAll() as $row) { $myRatings[(int)$row['booking_id']] = (int)$row['stars']; }
    $driverStat     = rating_stats($pdo, [(int)$ride['driver_id']], 'driver')[(int)$ride['driver_id']] ?? null;
    $passengerStats = $isDriver ? rating_stats($pdo, array_column($passengers, 'passenger_id'), 'passenger') : [];
}

function trip_countdown(int $dep): string {
    $s = $dep - time();
    if ($s <= 0) return 'Departed';
    $d = intdiv($s, 86400); $h = intdiv($s % 86400, 3600); $m = intdiv($s % 3600, 60);
    if ($d > 0) return 'Departs in ' . $d . ' day' . ($d > 1 ? 's' : '') . ($h > 0 ? ' ' . $h . ' hr' : '');
    if ($h > 0) return 'Departs in ' . $h . ' hr' . ($m > 0 ? ' ' . $m . ' min' : '');
    return 'Departs in ' . max(1, $m) . ' min';
}

$pageTitle = 'Trip details'; require __DIR__ . '/includes/navbar.php';
$activeLink = $isDriver ? 'my-rides.php' : 'my-bookings.php';
$menu = [['dashboard.php','▦','Overview'],['find-ride.php','⌕','Find rides'],['offer-ride.php','＋','Offer a ride'],['my-rides.php','↗','My rides'],['my-bookings.php','▤','My bookings'],['profile.php','◉','Profile']];
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/trip.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/prefs.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/ratings.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css">
<div class="app-shell"><aside class="sidebar"><div class="sidebar-user"><div class="user-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><small>Student account</small></div></div><span class="sidebar-label">MENU</span><?php foreach ($menu as [$href,$icon,$label]): ?><a class="side-link<?= $href === $activeLink ? ' active' : '' ?>" href="<?= $href ?>"><?= $icon ?> <span><?= $label ?></span></a><?php endforeach; ?><a class="side-link side-logout" href="api/auth/logout.php">↪ <span>Logout</span></a></aside>
<section class="app-content narrow-content">
<?php if (!$allowed): ?>
  <div class="empty-state"><div>🔒</div><h3>Ride details aren't available</h3><p>This page opens once a driver has accepted a booking on the ride. Check My bookings or My rides.</p><a class="btn btn-primary" href="my-bookings.php">My bookings</a> <a class="btn btn-outline-primary" href="my-rides.php">My rides</a></div>
<?php else: ?>
  <a class="trip-back" href="<?= $activeLink ?>">← Back to <?= $isDriver ? 'My rides' : 'My bookings' ?></a>

  <div class="trip-hero">
    <div class="trip-hero-top">
      <?php $badge = $ride['status'] === 'completed' ? 'Completed' : ($upcoming ? 'Confirmed' : 'Departed'); ?><span class="trip-badge<?= $upcoming ? '' : ' past' ?>"><?= $badge ?></span>
      <span class="trip-countdown"><?= htmlspecialchars($ride['status'] === 'completed' ? 'Ride completed' : trip_countdown($dep)) ?></span>
    </div>
    <div class="trip-route">
      <div class="trip-place"><small>PICKUP</small><strong><?= htmlspecialchars($ride['source']) ?></strong></div>
      <div class="trip-path"><span></span><i>🚗</i><span></span></div>
      <div class="trip-place end"><small>DESTINATION</small><strong><?= htmlspecialchars($ride['destination']) ?></strong></div>
    </div>
    <div class="trip-when">
      <div><small>DATE</small><strong><?= date('D, d M Y', $dep) ?></strong></div>
      <div><small>DEPARTURE TIME</small><strong><?= date('h:i A', $dep) ?></strong></div>
    </div>
  </div>

  <div class="trip-layout">
    <div class="trip-card">
      <h3>Trip summary</h3>
      <div class="trip-tiles">
        <div class="trip-tile"><small>VEHICLE</small><strong><?= htmlspecialchars($ride['vehicle']) ?></strong></div>
        <?php if (!empty($ride['car_name']) || !empty($ride['car_number'])): ?><div class="trip-tile"><small>CAR</small><strong><?= htmlspecialchars((string)$ride['car_name']) ?></strong><small><?= htmlspecialchars((string)$ride['car_number']) ?></small></div><?php endif; ?>
        <?php if ($isDriver): ?>
          <div class="trip-tile"><small>SEATS BOOKED</small><strong><?= $seatsBooked ?> of <?= (int)$ride['total_seats'] ?></strong></div>
          <div class="trip-tile"><small>FARE PER SEAT</small><strong>₹<?= number_format($fare, 0) ?></strong></div>
          <div class="trip-tile accent"><small>EXPECTED TOTAL</small><strong>₹<?= number_format($fare * $seatsBooked, 0) ?></strong></div>
        <?php else: ?>
          <div class="trip-tile"><small>YOUR SEATS</small><strong><?= (int)$mine['seats_requested'] ?></strong></div>
          <div class="trip-tile"><small>FARE PER SEAT</small><strong>₹<?= number_format($fare, 0) ?></strong></div>
          <div class="trip-tile accent"><small>TOTAL FARE</small><strong>₹<?= number_format($fare * (int)$mine['seats_requested'], 0) ?></strong></div>
        <?php endif; ?>
      </div>
      <?php if (!empty($ride['description'])): ?><div class="trip-note"><b><?= $isDriver ? 'YOUR NOTE' : 'NOTE FROM THE DRIVER' ?></b><?= htmlspecialchars($ride['description']) ?></div><?php endif; ?>
      <p class="trip-hint">Fares are settled directly between the passenger and the driver. Be at the pickup point a few minutes early, and let someone you trust know your trip details.</p>
      <div class="trip-actions">
        <?php if ($isDriver): ?>
          <?php if ($canComplete): ?><button class="btn btn-success" data-complete-ride="<?= (int)$ride['ride_id'] ?>">✓ Mark ride completed</button><?php endif; ?>
          <a class="btn btn-outline-primary" href="my-rides.php">Manage this ride</a>
        <?php elseif ($upcoming): ?>
          <button class="btn btn-outline-danger" data-cancel-booking="<?= (int)$mine['booking_id'] ?>">Cancel booking</button>
        <?php endif; ?>
      </div>
    </div>

    <div class="trip-side">
    <div class="trip-card">
      <?php if ($isDriver): ?>
        <h3>Passengers (<?= count($passengers) ?>)</h3>
        <?php if (!$finished): ?><p class="rate-wait">You can rate passengers from <?= $opensAt ?>, or as soon as you mark the ride completed (once it has departed).</p><?php endif; ?>
        <?php foreach ($passengers as $p): ?>
          <div class="person-card">
            <div class="person-avatar"><?= htmlspecialchars(strtoupper(substr($p['name'], 0, 1))) ?></div>
            <div class="person-info">
              <strong><?= htmlspecialchars($p['name']) ?><?= rating_badge($passengerStats[(int)$p['passenger_id']] ?? null) ?></strong>
              <small><?= htmlspecialchars($p['branch'] ?: 'Campus member') ?> · Year <?= htmlspecialchars($p['year'] ?: '—') ?></small>
              <span class="chip teal"><?= (int)$p['seats_requested'] ?> seat<?= (int)$p['seats_requested'] > 1 ? 's' : '' ?></span><?php if ($p['gender']): ?><span class="chip"><?= htmlspecialchars(ucfirst($p['gender'])) ?></span><?php endif; ?>
              <div class="person-actions">
                <a class="btn btn-sm btn-primary" href="chat.php?booking=<?= (int)$p['booking_id'] ?>">💬 Chat</a>
                <?php if ($p['phone']): ?><a class="btn btn-sm btn-outline-primary" href="tel:<?= htmlspecialchars($p['phone']) ?>">📞 <?= htmlspecialchars($p['phone']) ?></a><?php endif; ?>
              </div>
              <?php $given = $myRatings[(int)$p['booking_id']] ?? null; if ($given): ?><div class="rate-done">You rated <?= htmlspecialchars($p['name']) ?> <span class="stars"><?= star_text($given) ?></span></div><?php elseif ($finished): ?><?php render_rating_form((int)$p['booking_id'], $p['name']); ?><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <h3>Your driver</h3>
        <div class="person-card">
          <div class="person-avatar"><?= htmlspecialchars(strtoupper(substr($ride['driver_name'], 0, 1))) ?></div>
          <div class="person-info">
            <strong><?= htmlspecialchars($ride['driver_name']) ?><?= rating_badge($driverStat) ?></strong>
            <small><?= htmlspecialchars($ride['driver_branch'] ?: 'Campus member') ?> · Year <?= htmlspecialchars($ride['driver_year'] ?: '—') ?></small>
            <?php if ($ride['driver_gender']): ?><span class="chip"><?= htmlspecialchars(ucfirst($ride['driver_gender'])) ?></span><?php endif; ?>
            <div class="person-actions">
              <a class="btn btn-primary" href="chat.php?booking=<?= (int)$mine['booking_id'] ?>">💬 Chat with driver</a>
              <?php if ($ride['driver_phone']): ?><a class="btn btn-outline-primary" href="tel:<?= htmlspecialchars($ride['driver_phone']) ?>">📞 <?= htmlspecialchars($ride['driver_phone']) ?></a><?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!$isDriver): $given = $myRatings[(int)$mine['booking_id']] ?? null; ?>
    <div class="trip-card rate-card">
      <h3>Rate your driver</h3>
      <?php if ($given): ?>
        <p class="rate-done">You rated <?= htmlspecialchars($ride['driver_name']) ?> <span class="stars"><?= star_text($given) ?></span><br><small>Thanks! Ratings are final once submitted.</small></p>
      <?php elseif ($finished): ?>
        <?php render_rating_form((int)$mine['booking_id'], $ride['driver_name']); ?>
      <?php else: ?>
        <p class="rate-wait">Rating opens after the ride (from <?= $opensAt ?>), or sooner if the driver marks the ride completed.</p>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php render_preference_box(preference_items($ride['preferences'] ?? null), $isDriver ? 'Your ride preferences' : "Driver's preferences", $isDriver ? 'Passengers see this on the ride page' : 'What ' . $ride['driver_name'] . ' prefers on this ride', $isDriver ? "You haven't added any preferences. Use Edit on My rides to add some." : "The driver hasn't listed any special preferences for this ride."); ?>
    </div>
  </div>
<?php endif; ?>
</section></div>
<script src="<?= BASE_URL ?>/js/rating.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>