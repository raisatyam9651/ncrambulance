<?php
/** Find the saved ambulance drivers nearest to the patient's place. */
require __DIR__ . '/_lib.php';

if (preg_match('#/dispatch$#', (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH))) { header('Location: /dispatch/'); exit; }
if (dp_dir() === '') dp_fail('Setup problem: the website cannot create a folder to keep driver details in.');
dp_require_login();

$q    = dp_clean((string) ($_GET['q'] ?? ''), 120);
$type = (string) ($_GET['type'] ?? '');
if (!isset(DP_TYPES[$type])) $type = '';
$pick = max(0, (int) ($_GET['pick'] ?? 0));

$all    = dp_drivers();
$active = array_values(array_filter($all, fn($d) => !empty($d['active'])));
$pool   = $type === '' ? $active : array_values(array_filter($active, fn($d) => in_array($type, $d['types'] ?? [], true)));

$geo = ['results' => [], 'error' => ''];
$place = null;
$rows = [];
$suggest = [];
if ($q !== '') {
    $needle = dp_lower($q);
    $digits = preg_replace('/\D+/', '', $q) ?? '';
    // Searching a driver's name or number: show them, unless the words are also a real place.
    $byName = array_filter($pool, fn($d) => str_contains(dp_lower($d['name'] ?? ''), $needle)
        || (strlen($digits) >= 5 && str_contains(($d['phone'] ?? '') . ' ' . ($d['phone2'] ?? ''), $digits)));
    $geo   = dp_geocode($q);
    $place = $geo['results'][$pick] ?? ($geo['results'][0] ?? null);
    if ($byName && $place && !($place['place'] ?? true) && !isset($_GET['pick'])) $place = null;
    foreach ($pool as $d) {
        $hit = str_contains(dp_haystack($d), $needle)
            || (strlen($digits) >= 5 && str_contains(($d['phone'] ?? '') . ' ' . ($d['phone2'] ?? ''), $digits));
        $hasLoc = isset($d['lat'], $d['lng']) && is_numeric($d['lat']) && is_numeric($d['lng']);
        $km = ($place && $hasLoc) ? dp_km($place['lat'], $place['lng'], (float) $d['lat'], (float) $d['lng']) : null;
        if ($km === null && !$hit) continue;
        $rows[] = ['d' => $d, 'km' => $km, 'hit' => $hit, 'covers' => $hit && str_contains(dp_lower($d['areas'] ?? ''), $needle)];
    }
    // Nearest first; drivers matched only by their saved words (no map location) go last.
    usort($rows, function ($a, $b) {
        if (($a['km'] === null) !== ($b['km'] === null)) return $a['km'] === null ? 1 : -1;
        return ($a['km'] ?? 0) <=> ($b['km'] ?? 0) ?: strcasecmp($a['d']['name'] ?? '', $b['d']['name'] ?? '');
    });
    $kept = []; $n = 0;
    foreach ($rows as $r) if ($r['hit'] || $n++ < DP_NEAREST) $kept[] = $r;
    $rows = $kept;
    if (!$geo['results']) $suggest = dp_suggest($q, $all);
}
$placeName = $place['name'] ?? $q;

function dp_card(array $r, string $placeName): string
{
    $d = $r['d'];
    $km = $r['km'];
    $types = array_map(fn($t) => '<span class="tag">' . h(DP_TYPES[$t] ?? $t) . '</span>', $d['types'] ?? []);
    $wa = 'Namaste ' . ($d['name'] ?? '') . ' ji, ' . BRAND . ' se baat kar rahe hain. ' . $placeName . ' mein ambulance chahiye. Kya aap abhi available hain?';
    $far = $km !== null && $km > DP_FAR_KM;
    ob_start(); ?>
  <article class="card<?= $far ? ' far' : '' ?>">
    <div class="card-head">
      <h2 class="card-name"><?= h($d['name'] ?? '') ?></h2>
      <?php if ($km !== null): ?><span class="dist<?= $far ? ' dist-far' : '' ?>"><?= h(dp_km_show($km)) ?></span><?php elseif (!is_numeric($d['lat'] ?? null)): ?><span class="dist dist-none">no map location</span><?php endif; ?>
    </div>
    <p class="card-place"><?= h(($d['place_label'] ?? '') ?: ($d['base'] ?? '')) ?></p>
    <?php if ($r['covers']): ?><p class="covers">Covers <?= h($placeName) ?></p><?php endif; ?>
    <?php if ($types): ?><p class="tags"><?= implode(' ', $types) ?></p><?php endif; ?>
    <ul class="facts">
      <?php if (!empty($d['hours'])): ?><li><?= h($d['hours']) ?></li><?php endif; ?>
      <?php if (!empty($d['vehicle'])): ?><li><?= h($d['vehicle']) ?></li><?php endif; ?>
      <?php if (!empty($d['areas'])): ?><li>Areas: <?= h($d['areas']) ?></li><?php endif; ?>
      <?php if (!empty($d['notes'])): ?><li><?= h($d['notes']) ?></li><?php endif; ?>
    </ul>
    <div class="acts">
      <a class="btn btn-call" href="tel:<?= h(dp_tel($d['phone'] ?? '')) ?>">Call <?= h(dp_phone_show($d['phone'] ?? '')) ?></a>
      <a class="btn btn-wa" href="https://wa.me/<?= h(dp_wa_digits($d['phone'] ?? '')) ?>?text=<?= h(rawurlencode($wa)) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
      <?php if (!empty($d['phone2'])): ?><a class="btn btn-line" href="tel:<?= h(dp_tel($d['phone2'])) ?>">Call <?= h(dp_phone_show($d['phone2'])) ?></a><?php endif; ?>
    </div>
    <a class="edit-link" href="drivers.php?id=<?= h($d['id'] ?? '') ?>">Edit</a>
  </article>
<?php
    return (string) ob_get_clean();
}

dp_start($q !== '' ? 'Near ' . $q : 'Find', 'find');
?>
<form class="search" method="get" action="index.php" role="search">
  <label class="field"><span>Patient's place</span>
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Village, town, district or pincode" autocomplete="off" enterkeyhint="search" <?= $q === '' ? 'autofocus' : '' ?> required>
  </label>
  <div class="search-row">
    <select name="type" aria-label="Ambulance type" data-autosubmit>
      <option value="">Any ambulance type</option>
      <?php foreach (DP_TYPES as $k => $label): ?><option value="<?= h($k) ?>"<?= $type === $k ? ' selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-main" type="submit">Search</button>
  </div>
</form>

<?php if ($q === ''): ?>
  <?php if (!$all): ?>
    <div class="empty">
      <p><strong>No drivers saved yet.</strong> Add the ambulance drivers you work with, then search any place to see who is nearest.</p>
      <a class="btn btn-main" href="drivers.php?new=1">Add a driver</a>
    </div>
  <?php else: ?>
    <p class="muted"><?= count($active) ?> active driver<?= count($active) === 1 ? '' : 's' ?> saved<?= count($all) > count($active) ? ' (' . (count($all) - count($active)) . ' paused)' : '' ?>. Type the place the patient is calling from; a pincode works too.</p>
  <?php endif; ?>
<?php else: ?>
  <?php if ($geo['error']): ?><p class="msg warn"><?= h($geo['error']) ?></p><?php endif; ?>
  <?php if ($place): ?>
    <div class="where">
      <p>Nearest to <strong><?= h($place['label']) ?></strong> <a href="https://www.google.com/maps?q=<?= h($place['lat'] . ',' . $place['lng']) ?>" target="_blank" rel="noopener noreferrer">map</a></p>
      <?php if (count($geo['results']) > 1): ?>
        <p class="alts">Not this place?
          <?php foreach ($geo['results'] as $i => $r): if ($r === $place) continue; ?>
            <a href="index.php?<?= h(http_build_query(['q' => $q, 'type' => $type, 'pick' => $i])) ?>"><?= h($r['label']) ?></a>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>
      <p class="muted small">Distances are in a straight line; the road distance is longer.</p>
    </div>
  <?php elseif ($byName): ?>
    <div class="where"><p>Drivers matching <strong>&ldquo;<?= h($q) ?>&rdquo;</strong><?php if ($geo['results']): ?> &middot; <a href="index.php?<?= h(http_build_query(['q' => $q, 'type' => $type, 'pick' => 0])) ?>">search it as a place</a><?php endif; ?></p></div>
  <?php elseif (!$geo['error']): ?>
    <p class="msg warn">"<?= h($q) ?>" was not found on the map. Check the spelling, or try the nearest town, the tehsil, the district or the pincode.</p>
  <?php endif; ?>
  <?php if ($suggest): ?>
    <p class="alts">Did you mean
      <?php foreach ($suggest as $s): ?><a href="index.php?<?= h(http_build_query(['q' => $s, 'type' => $type])) ?>"><?= h($s) ?></a> <?php endforeach; ?>
    </p>
  <?php endif; ?>

  <?php if ($rows): ?>
    <div class="cards"><?php foreach ($rows as $r) echo dp_card($r, $placeName); ?></div>
  <?php elseif ($place || $geo['error']): ?>
    <p class="empty"><?= $pool ? 'No saved driver matches.' : ($type ? 'No active driver has a ' . h(DP_TYPES[$type]) . ' ambulance saved.' : 'No active drivers saved yet.') ?> <a href="drivers.php?new=1">Add a driver</a></p>
  <?php endif; ?>
<?php endif; ?>
<?php dp_end();
