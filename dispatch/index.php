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
$radius = isset($_GET['km']) && in_array((int) $_GET['km'], DP_RADII, true) ? (int) $_GET['km'] : DP_RADIUS;   // 0 = any distance

$all    = dp_drivers();
$active = array_values(array_filter($all, fn($d) => !empty($d['active'])));
$pool   = $type === '' ? $active : array_values(array_filter($active, fn($d) => in_array($type, $d['types'] ?? [], true)));

$geo = ['results' => [], 'error' => ''];
$place = null;
$kind = 'point';
$rows = [];
$farther = 0;          // drivers with a map location left out because they are outside the area
$suggest = [];
$byName = [];
if ($q !== '') {
    $needle = dp_lower($q);
    $digits = preg_replace('/\D+/', '', $q) ?? '';
    $nameHit = fn(array $d) => str_contains(dp_lower($d['name'] ?? ''), $needle)
        || (strlen($digits) >= 5 && str_contains(($d['phone'] ?? '') . ' ' . ($d['phone2'] ?? ''), $digits));
    // Searching a driver's name or number: show them, unless the words are also a real place.
    $byName = array_filter($pool, $nameHit);
    $geo   = dp_geocode($q);
    $place = $geo['results'][$pick] ?? ($geo['results'][0] ?? null);
    if ($byName && $place && !($place['place'] ?? true) && !isset($_GET['pick'])) $place = null;
    $kind = $place['kind'] ?? 'point';

    foreach ($pool as $d) {
        $hasLoc = is_numeric($d['lat'] ?? null) && is_numeric($d['lng'] ?? null);
        $km = ($place && $hasLoc) ? dp_km($place['lat'], $place['lng'], (float) $d['lat'], (float) $d['lng']) : null;
        // Which drivers belong to the searched place:
        //   a state (Delhi, Bihar) -> drivers saved in that state;
        //   a district, tehsil or city -> drivers inside its border or within the radius;
        //   a village, town or pincode -> drivers within the radius (50 km unless changed).
        if (!$place) $inArea = false;
        elseif ($radius === 0) $inArea = $km !== null;
        elseif ($kind === 'state') $inArea = dp_same_state($d, $place['name']) || (trim($d['state'] ?? '') === '' && dp_in_box($d, $place['bbox'] ?? null));
        else $inArea = ($km !== null && $km <= $radius) || ($kind === 'area' && dp_in_box($d, $place['bbox'] ?? null));
        // Drivers who list the place among the areas they cover, or whose saved place has these words, always show.
        $covers = str_contains(dp_lower($d['areas'] ?? ''), $needle);
        $savedHere = str_contains(dp_lower(($d['base'] ?? '') . ' | ' . ($d['place_label'] ?? '') . ' | ' . ($d['district'] ?? '')), $needle);
        if (!$inArea && !$covers && !$savedHere && !$nameHit($d)) {
            if ($km !== null) $farther++;
            continue;
        }
        $rows[] = ['d' => $d, 'km' => $km, 'covers' => $covers];
    }
    // Nearest first; drivers without a map location go last.
    usort($rows, function ($a, $b) {
        if (($a['km'] === null) !== ($b['km'] === null)) return $a['km'] === null ? 1 : -1;
        return ($a['km'] ?? 0) <=> ($b['km'] ?? 0) ?: strcasecmp($a['d']['name'] ?? '', $b['d']['name'] ?? '');
    });
    if ($radius === 0 && count($rows) > DP_NEAREST) { $farther = count($rows) - DP_NEAREST; $rows = array_slice($rows, 0, DP_NEAREST); }
    if (!$geo['results']) $suggest = dp_suggest($q, $all);
}
$placeName = $place['name'] ?? $q;

/** Link to this search with some settings changed. */
function dp_search_url(array $change): string
{
    global $q, $type, $radius, $pick;
    $p = array_merge(['q' => $q, 'type' => $type, 'km' => $radius === DP_RADIUS ? null : $radius, 'pick' => $pick ?: null], $change);
    return 'index.php?' . http_build_query(array_filter($p, fn($v) => $v !== null && $v !== ''));
}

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
      <option value="">All types</option>
      <?php foreach (DP_TYPES as $k => $label): ?><option value="<?= h($k) ?>"<?= $type === $k ? ' selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?>
    </select>
    <select name="km" aria-label="How far" data-autosubmit>
      <?php foreach (DP_RADII as $r): ?><option value="<?= $r ?>"<?= $radius === $r ? ' selected' : '' ?>><?= $r ? 'Within ' . $r . ' km' : 'Any distance' ?></option><?php endforeach; ?>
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
  <?php if ($place):
      $n = count($rows);
      $scope = $radius === 0 ? 'nearest to' : ($kind === 'state' ? 'in' : ($kind === 'area' ? 'in or within ' . $radius . ' km of' : 'within ' . $radius . ' km of')); ?>
    <div class="where">
      <p><?= $n ? $n . ' driver' . ($n === 1 ? '' : 's') . ' ' . h($scope) : 'Searched' ?> <strong><?= h($place['label']) ?></strong> <a href="https://www.google.com/maps?q=<?= h($place['lat'] . ',' . $place['lng']) ?>" target="_blank" rel="noopener noreferrer">map</a></p>
      <?php if (count($geo['results']) > 1): ?>
        <details class="alts"><summary>Not this place? <?= count($geo['results']) - 1 ?> other match<?= count($geo['results']) === 2 ? '' : 'es' ?></summary>
          <?php foreach ($geo['results'] as $i => $r): if ($r === $place) continue; ?>
            <a href="<?= h(dp_search_url(['pick' => $i])) ?>"><?= h($r['label']) ?></a>
          <?php endforeach; ?>
        </details>
      <?php endif; ?>
      <?php if ($rows): ?><p class="muted small">Distances are in a straight line; the road distance is longer.</p><?php endif; ?>
    </div>
  <?php elseif ($byName): ?>
    <div class="where"><p>Drivers matching <strong>&ldquo;<?= h($q) ?>&rdquo;</strong><?php if ($geo['results']): ?> &middot; <a href="<?= h(dp_search_url(['pick' => 0])) ?>">search it as a place</a><?php endif; ?></p></div>
  <?php elseif (!$geo['error']): ?>
    <p class="msg warn">"<?= h($q) ?>" was not found on the map. Check the spelling, or try the nearest town, the tehsil, the district or the pincode.</p>
  <?php endif; ?>
  <?php if ($suggest): ?>
    <p class="alts">Did you mean
      <?php foreach ($suggest as $s): ?><a href="index.php?<?= h(http_build_query(['q' => $s, 'type' => $type])) ?>"><?= h($s) ?></a> <?php endforeach; ?>
    </p>
  <?php endif; ?>

  <?php
    // Wider searches to offer when drivers were left out: the next radius up, then any distance.
    $wider = [];
    if ($place && $farther > 0 && $radius !== 0) {
        if ($kind !== 'state') foreach (DP_RADII as $r) if ($r > $radius) { $wider[] = ['Within ' . $r . ' km', dp_search_url(['km' => $r])]; break; }
        $wider[] = ['Nearest at any distance', dp_search_url(['km' => 0])];
    }
  ?>
  <?php if ($rows): ?>
    <div class="cards"><?php foreach ($rows as $r) echo dp_card($r, $placeName); ?></div>
    <?php if ($wider): ?>
      <p class="wider"><?= $farther ?> more driver<?= $farther === 1 ? '' : 's' ?> farther away:
        <?php foreach ($wider as [$label, $url]): ?><a class="btn btn-line btn-sm" href="<?= h($url) ?>"><?= h($label) ?></a> <?php endforeach; ?></p>
    <?php endif; ?>
  <?php elseif ($place || $geo['error']): ?>
    <div class="empty">
      <?php if (!$pool): ?>
        <p><?= $type ? 'No active driver has a ' . h(DP_TYPES[$type]) . ' ambulance saved.' : 'No active drivers saved yet.' ?> <a href="drivers.php?new=1">Add a driver</a></p>
      <?php elseif ($place): ?>
        <p><strong>No saved driver <?= $kind === 'state' && $radius !== 0 ? 'in' : 'within ' . $radius . ' km of' ?> <?= h($place['name']) ?>.</strong></p>
        <?php if ($wider): ?><p class="wider"><?php foreach ($wider as [$label, $url]): ?><a class="btn btn-line btn-sm" href="<?= h($url) ?>"><?= h($label) ?></a> <?php endforeach; ?></p><?php endif; ?>
        <p class="small muted"><a href="drivers.php?new=1">Add a driver</a> for this area.</p>
      <?php else: ?>
        <p>No saved driver matches. <a href="drivers.php?new=1">Add a driver</a></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php dp_end();
