<?php
/**
 * Ride comfort preferences ("No smoking", "No pets" ...): validation + the HTML for the
 * driver's form field and for the passenger-facing box.
 * Stored in rides.preferences as ONE preference per line.
 */
const PREF_MAX_ITEMS  = 8;
const PREF_MAX_LENGTH = 80;
const PREF_SUGGESTIONS = ['No smoking', 'No pets', 'No loud music', 'No eating or drinking', 'Please be on time', 'Limited luggage space'];

function pref_length(string $v): int {
    return function_exists('mb_strlen') ? mb_strlen($v) : strlen($v);
}

/**
 * Clean whatever the form sent. Accepts the preferences[] array from our form (or a
 * newline-separated string). Returns [list of clean strings, null] or [[], "error message"].
 */
function parse_preference_list($raw): array {
    if ($raw === null || $raw === '') return [[], null];
    if (!is_array($raw)) $raw = preg_split('/\R/u', (string)$raw) ?: [];

    $items = []; $seen = [];
    foreach ($raw as $entry) {
        if (!is_string($entry)) return [[], 'Invalid preferences.'];
        // control characters / newlines / runs of spaces -> one space
        $t = preg_replace('/[\p{Cc}\s]+/u', ' ', $entry);
        if ($t === null) return [[], 'Preferences contain invalid characters.'];
        $t = trim($t);
        if ($t === '') continue;
        if (pref_length($t) > PREF_MAX_LENGTH) {
            return [[], 'Each preference can be at most ' . PREF_MAX_LENGTH . ' characters.'];
        }
        $key = function_exists('mb_strtolower') ? mb_strtolower($t) : strtolower($t);
        if (isset($seen[$key])) continue;            // "No smoking" and "no SMOKING" count once
        $seen[$key] = true;
        $items[] = $t;
    }
    if (count($items) > PREF_MAX_ITEMS) {
        return [[], 'You can add at most ' . PREF_MAX_ITEMS . ' preferences.'];
    }
    return [$items, null];
}

/** Stored text (one per line) -> array of items. */
function preference_items(?string $stored): array {
    if ($stored === null || trim($stored) === '') return [];
    return array_values(array_filter(array_map('trim', explode("\n", $stored)), 'strlen'));
}

/** The passenger-facing box. */
function render_preference_box(array $items, string $heading, string $subheading, string $emptyText): void { ?>
<aside class="pref-box">
  <div class="pref-box-head">
    <span class="pref-box-icon">✨</span>
    <div><h3><?= htmlspecialchars($heading) ?></h3><small><?= htmlspecialchars($subheading) ?></small></div>
  </div>
  <?php if ($items): ?>
    <ul class="pref-list"><?php foreach ($items as $item): ?><li><?= htmlspecialchars($item) ?></li><?php endforeach; ?></ul>
  <?php else: ?>
    <p class="pref-empty"><?= htmlspecialchars($emptyText) ?></p>
  <?php endif; ?>
</aside>
<?php }

/** The driver's form field (chips + input + quick suggestions). js/preferences.js makes it interactive. */
function render_preference_field(array $items): void { ?>
<div class="pref-field" id="prefField" data-max="<?= PREF_MAX_ITEMS ?>" data-maxlen="<?= PREF_MAX_LENGTH ?>">
  <label class="form-label" for="prefInput">Ride preferences <span class="muted">(optional)</span></label>
  <p class="pref-help">Add short bullet points about what you prefer in your ride. Passengers see them before they book.</p>
  <div class="pref-chips" id="prefChips"><?php foreach ($items as $item): ?><span class="pref-chip" data-text="<?= htmlspecialchars($item) ?>"><span><?= htmlspecialchars($item) ?></span><button type="button" class="pref-x" aria-label="Remove <?= htmlspecialchars($item) ?>">×</button><input type="hidden" name="preferences[]" value="<?= htmlspecialchars($item) ?>"></span><?php endforeach; ?></div>
  <div class="pref-add"><input class="form-control" type="text" id="prefInput" maxlength="<?= PREF_MAX_LENGTH ?>" placeholder="e.g. No smoking"><button type="button" class="btn btn-outline-primary" id="prefAdd">Add</button></div>
  <div class="pref-suggest"><span>Quick add:</span><?php foreach (PREF_SUGGESTIONS as $s): ?><button type="button" data-pref="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></button><?php endforeach; ?></div>
  <div class="pref-meta"><span class="pref-note" id="prefNote"></span><span><b id="prefCount">0</b>/<?= PREF_MAX_ITEMS ?></span></div>
</div>
<?php }