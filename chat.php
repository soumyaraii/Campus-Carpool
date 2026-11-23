<?php
require_once __DIR__ . '/config/db.php'; require_once __DIR__ . '/includes/auth-check.php'; require_login();
$user = current_user($pdo);
$uid = (int)$user['user_id'];
$bookingId = (int)($_GET['booking'] ?? 0);

$stmt = $pdo->prepare('SELECT b.booking_id, b.status, b.passenger_id, r.ride_id, r.driver_id, r.source, r.destination, r.departure_time, pu.name AS passenger_name, du.name AS driver_name FROM bookings b JOIN rides r ON r.ride_id = b.ride_id JOIN users pu ON pu.user_id = b.passenger_id JOIN users du ON du.user_id = r.driver_id WHERE b.booking_id = ?');
$stmt->execute([$bookingId]);
$c = $stmt->fetch();

// ACCESS RULE: a chat exists only between the ride's driver and ONE passenger whose booking is ACCEPTED,
// and only those two people can open it.
$isPassenger = $c && (int)$c['passenger_id'] === $uid;
$isDriver = $c && (int)$c['driver_id'] === $uid;
$allowed = $c && $c['status'] === 'accepted' && ($isPassenger || $isDriver);
if ($allowed) {
    $otherName = $isPassenger ? $c['driver_name'] : $c['passenger_name'];
    $otherRole = $isPassenger ? 'Driver' : 'Passenger';
}

$pageTitle = 'Chat'; require __DIR__ . '/includes/navbar.php';
$activeLink = $isDriver ? 'my-rides.php' : 'my-bookings.php';
$menu = [['dashboard.php','▦','Overview'],['find-ride.php','⌕','Find rides'],['offer-ride.php','＋','Offer a ride'],['my-rides.php','↗','My rides'],['my-bookings.php','▤','My bookings'],['profile.php','◉','Profile']];
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/trip.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css">
<div class="app-shell"><aside class="sidebar"><div class="sidebar-user"><div class="user-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><small>Student account</small></div></div><span class="sidebar-label">MENU</span><?php foreach ($menu as [$href,$icon,$label]): ?><a class="side-link<?= $href === $activeLink ? ' active' : '' ?>" href="<?= $href ?>"><?= $icon ?> <span><?= $label ?></span></a><?php endforeach; ?><a class="side-link side-logout" href="api/auth/logout.php">↪ <span>Logout</span></a></aside>
<section class="app-content narrow-content">
<?php if (!$allowed): ?>
  <div class="empty-state"><div>💬</div><h3>This chat isn't available</h3><p>Chat opens between a driver and a passenger once the driver has accepted the booking.</p><a class="btn btn-primary" href="my-bookings.php">My bookings</a> <a class="btn btn-outline-primary" href="my-rides.php">My rides</a></div>
<?php else: ?>
  <a class="trip-back" href="trip.php?id=<?= (int)$c['ride_id'] ?>">← Back to ride details</a>
  <div class="chat-shell">
    <div class="chat-head">
      <div class="person-avatar"><?= htmlspecialchars(strtoupper(substr($otherName, 0, 1))) ?></div>
      <div class="chat-head-info">
        <strong><?= htmlspecialchars($otherName) ?></strong>
        <small><?= $otherRole ?> · <?= htmlspecialchars($c['source']) ?> → <?= htmlspecialchars($c['destination']) ?> · <?= date('D, d M · h:i A', strtotime($c['departure_time'])) ?></small>
      </div>
      <a class="btn btn-sm btn-outline-primary" href="trip.php?id=<?= (int)$c['ride_id'] ?>">Ride details</a>
    </div>
    <div class="chat-notice">Preview: in-app chat isn't connected yet. Messages you type appear on this screen only and are not saved or delivered.</div>
    <div class="chat-body" id="chatBody" aria-live="polite">
      <div class="chat-system">Booking confirmed. Use chat to agree on the exact pickup spot.</div>
      <div class="chat-empty" id="chatEmpty"><div>👋</div>No messages yet. Say hello to <?= htmlspecialchars($otherName) ?>!</div>
    </div>
    <div class="chat-chips">
      <button type="button" class="chat-chip" data-quick="Hi! Looking forward to the ride.">👋 Hi!</button>
      <button type="button" class="chat-chip" data-quick="Where should we meet exactly?">📍 Where to meet?</button>
      <button type="button" class="chat-chip" data-quick="I'm at the pickup point.">✅ I'm at pickup</button>
      <button type="button" class="chat-chip" data-quick="Running about 5 minutes late.">⏱ Running late</button>
    </div>
    <form class="chat-form" id="chatForm" autocomplete="off">
      <input type="text" id="chatInput" maxlength="500" placeholder="Type a message…" aria-label="Type a message">
      <button class="btn btn-primary" type="submit">Send</button>
    </form>
  </div>
  <script>
  (function () {
    var body = document.getElementById('chatBody'), form = document.getElementById('chatForm'),
        input = document.getElementById('chatInput'), empty = document.getElementById('chatEmpty');
    function send(text) {
      text = (text || '').trim();
      if (!text) return;
      if (empty) { empty.remove(); empty = null; }
      var msg = document.createElement('div'); msg.className = 'msg me';
      var span = document.createElement('span'); span.textContent = text;       // textContent: never parsed as HTML
      var time = document.createElement('time');
      time.textContent = new Date().toLocaleTimeString('en-IN', {hour: 'numeric', minute: '2-digit'});
      msg.appendChild(span); msg.appendChild(time); body.appendChild(msg);
      body.scrollTop = body.scrollHeight;
    }
    form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); input.value = ''; input.focus(); });
    document.querySelectorAll('[data-quick]').forEach(function (b) {
      b.addEventListener('click', function () { send(b.dataset.quick); });
    });
  })();
  </script>
<?php endif; ?>
</section></div>
<?php require __DIR__ . '/includes/footer.php'; ?>