<?php
require_once __DIR__ . '/config/db.php'; require_once __DIR__ . '/includes/auth-check.php'; require_login(); require_once __DIR__ . '/includes/preferences.php'; require_once __DIR__ . '/includes/women-only.php';
$user = current_user($pdo); $id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM rides WHERE ride_id = ? AND driver_id = ?');
$stmt->execute([$id, $user['user_id']]);
$ride = $stmt->fetch();

$editable = $ride && $ride['status'] === 'active' && strtotime($ride['departure_time']) > time();
$accepted = 0; $live = 0;
if ($editable) {
    $q = $pdo->prepare("SELECT COALESCE(SUM(CASE WHEN status='accepted' THEN seats_requested END),0) AS a, COALESCE(SUM(status IN ('pending','accepted')),0) AS l FROM bookings WHERE ride_id = ?");
    $q->execute([$id]); $c = $q->fetch(); $accepted = (int)$c['a']; $live = (int)$c['l'];
}
$lock = $live > 0 ? 'readonly' : '';
$pageTitle = 'Edit ride'; require __DIR__ . '/includes/navbar.php';
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/prefs.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css">
<div class="app-shell"><aside class="sidebar"><div class="sidebar-user"><div class="user-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><small>Student account</small></div></div><span class="sidebar-label">MENU</span><a class="side-link" href="dashboard.php">▦ <span>Overview</span></a><a class="side-link" href="find-ride.php">⌕ <span>Find rides</span></a><a class="side-link" href="offer-ride.php">＋ <span>Offer a ride</span></a><a class="side-link active" href="my-rides.php">↗ <span>My rides</span></a><a class="side-link" href="my-bookings.php">▤ <span>My bookings</span></a><a class="side-link" href="profile.php">◉ <span>Profile</span></a><a class="side-link side-logout" href="api/auth/logout.php">↪ <span>Logout</span></a></aside>
<section class="app-content narrow-content"><div class="page-heading"><div><span class="eyebrow">UPDATE YOUR JOURNEY</span><h1>Edit <span>ride.</span></h1><p>Change the details of a ride you've offered.</p></div></div>
<?php if (!$ride): ?>
<div class="empty-state"><h3>Ride not found</h3><p>This ride doesn't exist or isn't yours.</p><a class="btn btn-primary" href="my-rides.php">Back to My rides</a></div>
<?php elseif (!$editable): ?>
<div class="empty-state"><h3>This ride can't be edited</h3><p>Only active rides that haven't departed can be edited.</p><a class="btn btn-primary" href="my-rides.php">Back to My rides</a></div>
<?php else: ?>
<form id="editRideForm" class="form-card wide-form"><div id="formMessage"></div>
<input type="hidden" name="ride_id" value="<?= (int)$ride['ride_id'] ?>">
<?php if ($live > 0): ?><div class="alert alert-warning py-2">Passengers have requested or booked seats on this ride, so the route, time and fare are locked. You can still change seats, vehicle and notes. To change anything else, cancel the ride and post a new one.</div><?php endif; ?>
<div class="form-section-title">Route details</div><div class="row"><div class="col-md-6"><label class="form-label">Pickup location</label><input class="form-control" name="source" required maxlength="150" value="<?= htmlspecialchars($ride['source']) ?>" <?= $lock ?>></div><div class="col-md-6"><label class="form-label">Destination</label><input class="form-control" name="destination" required maxlength="150" value="<?= htmlspecialchars($ride['destination']) ?>" <?= $lock ?>></div></div>
<div class="form-section-title mt-4">Ride details</div><div class="row"><div class="col-md-6"><label class="form-label">Departure date & time</label><input class="form-control" type="datetime-local" name="departure_time" required value="<?= date('Y-m-d\TH:i', strtotime($ride['departure_time'])) ?>" <?= $lock ?>></div><div class="col-md-3"><label class="form-label">Total seats<?= $accepted > 0 ? ' (min ' . $accepted . ')' : '' ?></label><input class="form-control" type="number" name="total_seats" min="<?= max(1, $accepted) ?>" max="8" value="<?= (int)$ride['total_seats'] ?>" required></div><div class="col-md-3"><label class="form-label">Fare per seat (₹)</label><input class="form-control" type="number" name="fare" min="0" step="1" value="<?= htmlspecialchars((string)(float)$ride['fare']) ?>" required <?= $lock ?>></div></div>
<div class="row mt-3"><div class="col-md-6"><label class="form-label">Vehicle</label><select class="form-select" name="vehicle"><?php foreach (['Car','Bike','Auto','Cab','Other'] as $v): ?><option value="<?= $v ?>" <?= $ride['vehicle'] === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Additional details (optional)</label><input class="form-control" name="description" maxlength="500" value="<?= htmlspecialchars((string)$ride['description']) ?>"></div></div>
<div class="row mt-3"><div class="col-md-6"><label class="form-label">Car name / model</label><input class="form-control" name="car_name" required maxlength="60" placeholder="e.g. Maruti Swift" value="<?= htmlspecialchars((string)($ride['car_name'] ?? '')) ?>"></div><div class="col-md-6"><label class="form-label">Car number</label><input class="form-control" name="car_number" required maxlength="20" placeholder="e.g. DL 01 AB 1234" style="text-transform:uppercase" value="<?= htmlspecialchars((string)($ride['car_number'] ?? '')) ?>"><small class="muted">Shown to passengers only after you accept their request.</small></div></div>
<?php if(($user['gender']??'')==='female') render_women_only_field((int)$ride['women_only']===1); ?>
<?php render_preference_field(preference_items($ride['preferences'] ?? null)); ?>
<button class="btn btn-primary mt-4" type="submit">Save changes →</button> <a class="btn btn-outline-secondary mt-4" href="my-rides.php">Cancel</a></form>
<?php endif; ?></section></div>
<script src="<?= BASE_URL ?>/js/preferences.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>