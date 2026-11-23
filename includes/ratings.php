<?php
/**
 * Ratings: the "is this ride finished?" rule, rating statistics, and the small HTML pieces
 * (badge + star picker) shared by several pages.
 *
 * HOW THE APP KNOWS A RIDE IS FINISHED (there is no background job in XAMPP):
 * every time it matters, we compare the clock with the ride. A ride counts as finished when
 *   (a) the driver tapped "Mark completed"  (rides.status = 'completed'), OR
 *   (b) it is still 'active' but RATING_BUFFER_MINUTES have passed since the departure time.
 */
const RATING_BUFFER_MINUTES = 90;

function ride_is_finished(string $rideStatus, string $departureTime): bool {
    if ($rideStatus === 'completed') return true;
    if ($rideStatus !== 'active') return false;               // cancelled rides never "finish"
    return strtotime($departureTime) + RATING_BUFFER_MINUTES * 60 <= time();
}

/** Unix time at which rating opens automatically (used for the "Rating opens ..." hint). */
function rating_opens_at(string $departureTime): int {
    return strtotime($departureTime) + RATING_BUFFER_MINUTES * 60;
}

/**
 * Average + count for several people in ONE query, for one role.
 * Returns [userId => ['avg' => 4.5, 'count' => 12]]; people with no ratings are simply absent.
 */
function rating_stats(PDO $pdo, array $userIds, string $role): array {
    $userIds = array_values(array_unique(array_map('intval', $userIds)));
    if (!$userIds) return [];
    $marks = implode(',', array_fill(0, count($userIds), '?'));
    $stmt = $pdo->prepare("SELECT ratee_id, AVG(stars) AS avg_stars, COUNT(*) AS cnt FROM ratings WHERE ratee_role = ? AND ratee_id IN ($marks) GROUP BY ratee_id");
    $stmt->execute(array_merge([$role], $userIds));
    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[(int)$row['ratee_id']] = ['avg' => round((float)$row['avg_stars'], 1), 'count' => (int)$row['cnt']];
    }
    return $out;
}

/** "★ 4.8 (12)" or "New". Returns an HTML string (built only from numbers, so it is safe to echo). */
function rating_badge(?array $stat): string {
    if (!$stat || (int)$stat['count'] < 1) {
        return '<span class="rating-badge new" title="No ratings yet">New</span>';
    }
    $avg = number_format((float)$stat['avg'], 1);
    $cnt = (int)$stat['count'];
    return '<span class="rating-badge" title="' . $avg . ' out of 5 from ' . $cnt . ' rating' . ($cnt === 1 ? '' : 's') . '">★ ' . $avg . ' <small>(' . $cnt . ')</small></span>';
}

/** 4 -> "★★★★☆" */
function star_text(int $n): string {
    $n = max(0, min(5, $n));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}

/** The clickable 1-5 star picker + submit button. js/rating.js sends it. Pure-CSS stars (see css/ratings.css). */
function render_rating_form(int $bookingId, string $name): void { ?>
<form class="rating-form" id="rate-<?= $bookingId ?>" data-booking="<?= $bookingId ?>" data-who="<?= htmlspecialchars($name) ?>">
  <div class="star-picker" role="radiogroup" aria-label="Rate <?= htmlspecialchars($name) ?> from 1 to 5 stars">
    <?php for ($i = 5; $i >= 1; $i--): ?>
      <input type="radio" name="stars" value="<?= $i ?>" id="star-<?= $bookingId ?>-<?= $i ?>"><label for="star-<?= $bookingId ?>-<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><span class="sr-only"><?= $i ?> star<?= $i > 1 ? 's' : '' ?></span>★</label>
    <?php endfor; ?>
  </div>
  <button class="btn btn-primary btn-sm" type="submit">Submit rating</button>
  <small class="rating-hint">Ratings are final once submitted.</small>
  <div class="rating-msg" aria-live="polite"></div>
</form>
<?php }