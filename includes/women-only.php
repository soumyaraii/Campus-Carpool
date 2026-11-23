<?php
/**
 * "Women only" rides: a female driver can tick a box so that ONLY female passengers
 * can see, request and be accepted on that ride.
 * The rule is enforced on the SERVER (search, dashboard, ride page, booking, accept);
 * the UI only mirrors it. Eligibility is based on the gender saved on the profile.
 */

/** Is this user's profile gender "female"? */
function user_is_female(PDO $pdo, int $userId): bool {
    $stmt = $pdo->prepare('SELECT gender FROM users WHERE user_id = ?');
    $stmt->execute([$userId]);
    return $stmt->fetchColumn() === 'female';
}

/** Small pink "Women only" badge (HTML). */
function women_badge(): string {
    return '<span class="women-badge" title="Only female passengers can see and book this ride">♀ Women only</span>';
}

/** The tick box on the offer-ride / edit-ride forms (call only for female drivers). */
function render_women_only_field(bool $checked): void { ?>
<div class="women-only-field">
  <label class="women-only-label">
    <input type="checkbox" name="women_only" value="1" <?= $checked ? 'checked' : '' ?>>
    <span class="women-only-text">
      <strong>♀ Women riders only</strong>
      <small>Only female passengers will be able to see and request this ride. Safer, women-only travel.</small>
    </span>
  </label>
</div>
<?php }
