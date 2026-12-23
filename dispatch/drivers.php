<?php
/** The saved drivers: list, add, edit, pause and delete. */
require __DIR__ . '/_lib.php';

if (dp_dir() === '') dp_fail('Setup problem: the website cannot create a folder to keep driver details in.');
dp_require_login();

/** Clean form fields into a driver record (location is set separately, never taken from the form). */
function dp_from_post(array $p, ?array $old): array
{
    $hours = (string) ($p['hours'] ?? '');
    return [
        'id'       => $old['id'] ?? bin2hex(random_bytes(5)),
        'name'     => dp_clean((string) ($p['name'] ?? ''), 80),
        'phone'    => dp_phone((string) ($p['phone'] ?? '')),
        'phone2'   => dp_phone((string) ($p['phone2'] ?? '')),
        'types'    => array_values(array_intersect(array_keys(DP_TYPES), array_map('strval', (array) ($p['types'] ?? [])))),
        'vehicle'  => dp_clean((string) ($p['vehicle'] ?? ''), 60),
        'base'     => dp_clean((string) ($p['base'] ?? ''), 120),
        'district' => dp_clean((string) ($p['district'] ?? ''), 60),
        'state'    => dp_clean((string) ($p['state'] ?? ''), 60),
        'areas'    => dp_clean((string) ($p['areas'] ?? ''), 400),
        'hours'    => in_array($hours, DP_HOURS, true) ? $hours : '',
        'notes'    => dp_clean((string) ($p['notes'] ?? ''), 400),
        'active'   => !empty($p['active']),
        'lat'      => $old['lat'] ?? null,
        'lng'      => $old['lng'] ?? null,
        'place_label' => $old['place_label'] ?? '',
        'loc_for'  => $old['loc_for'] ?? '',
        'added'    => $old['added'] ?? date('Y-m-d'),
        'updated'  => date('Y-m-d H:i'),
    ];
}

function dp_set_place(array &$d, ?array $r): void
{
    $d['lat'] = $r ? round($r['lat'], 6) : null;
    $d['lng'] = $r ? round($r['lng'], 6) : null;
    $d['place_label'] = $r['label'] ?? '';
    $d['loc_for'] = $d['base'];
    if ($r && $d['district'] === '') $d['district'] = dp_clean($r['district'], 60);
    if ($r && $d['state'] === '') $d['state'] = dp_clean($r['state'], 60);
}

function dp_csv_cell($v): string
{
    $v = (string) $v;
    return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;   // keep spreadsheets from running cell text as a formula
}

/* ---------------------------------------------------------------- export */
if (isset($_GET['export'])) {
    $rows = dp_drivers();
    usort($rows, fn($a, $b) => strcasecmp($a['name'] ?? '', $b['name'] ?? ''));
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="ambulance-drivers-' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-store, private');
    header('X-Robots-Tag: noindex, nofollow');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Name', 'Mobile', 'Second mobile', 'Ambulance types', 'Vehicle', 'Base location', 'Map location', 'District', 'State',
        'Latitude', 'Longitude', 'Areas covered', 'Available', 'Notes', 'Active', 'Added'], ',', '"', '');
    foreach ($rows as $d) {
        fputcsv($out, array_map('dp_csv_cell', [$d['name'] ?? '', $d['phone'] ?? '', $d['phone2'] ?? '',
            implode(', ', array_map(fn($t) => DP_TYPES[$t] ?? $t, $d['types'] ?? [])), $d['vehicle'] ?? '', $d['base'] ?? '',
            $d['place_label'] ?? '', $d['district'] ?? '', $d['state'] ?? '', $d['lat'] ?? '', $d['lng'] ?? '', $d['areas'] ?? '',
            $d['hours'] ?? '', $d['notes'] ?? '', !empty($d['active']) ? 'yes' : 'no', $d['added'] ?? '']), ',', '"', '');
    }
    exit;
}

/* ---------------------------------------------------------------- actions */
$errors  = [];
$form    = null;      // driver being edited after a POST that did not finish
$options = null;      // map matches for "Find on map"
$all     = dp_drivers();
$old     = null;      // the saved driver a POST is about

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    dp_check_csrf();
    if (!empty($GLOBALS['dp_error'])) dp_fail($GLOBALS['dp_error']);
    $action = (string) ($_POST['action'] ?? '');
    $id = (string) ($_POST['id'] ?? '');
    $old = $id !== '' ? dp_find_driver($id) : null;

    if ($action === 'delete' && $old) {
        dp_change_drivers(fn($list) => array_filter($list, fn($d) => ($d['id'] ?? '') !== $id));
        header('Location: drivers.php?done=deleted&name=' . rawurlencode($old['name'] ?? ''));
        exit;
    }
    if ($action === 'toggle' && $old) {
        dp_change_drivers(fn($list) => array_map(function ($d) use ($id) {
            if (($d['id'] ?? '') === $id) $d['active'] = empty($d['active']);
            return $d;
        }, $list));
        header('Location: drivers.php?done=' . (empty($old['active']) ? 'resumed' : 'paused') . '&d=' . rawurlencode($id));
        exit;
    }
    if ($action === 'save') {
        $form = dp_from_post($_POST, $old);
        if ($id !== '' && !$old) $errors[] = 'This driver was deleted in the meantime. Saving will add them again.';
        if (isset($_POST['find'])) {
            if ($form['base'] === '') $errors[] = 'Type the base location first, then press Find on map.';
            else $options = dp_geocode($form['base']);
        } else {
            if ($form['name'] === '') $errors[] = 'Add the driver\'s name.';
            if (strlen($form['phone']) < 10 || strlen($form['phone']) > 13) $errors[] = 'Add a mobile number of 10 digits.';
            if ($form['phone2'] !== '' && (strlen($form['phone2']) < 10 || strlen($form['phone2']) > 13)) $errors[] = 'The second mobile number needs 10 digits, or leave it empty.';
            if ($form['base'] === '') $errors[] = 'Add the base location: the village or town where the ambulance usually stands.';
            foreach ($all as $d) {
                if (($d['id'] ?? '') !== $form['id'] && $form['phone'] !== '' && in_array($form['phone'], [$d['phone'] ?? '', $d['phone2'] ?? ''], true)) {
                    $errors[] = 'This mobile number is already saved for ' . ($d['name'] ?? 'another driver') . '.';
                }
            }
            if (!$errors) {
                $choice = $_POST['loc'] ?? null;
                if ($choice !== null && ($_POST['loc_q'] ?? '') === $form['base']) {
                    dp_set_place($form, dp_geocode($form['base'])['results'][(int) $choice] ?? null);      // cached by "Find on map"
                } elseif (!($old && ($old['loc_for'] ?? '') === $form['base'] && is_numeric($old['lat'] ?? null))) {
                    dp_set_place($form, dp_geocode($form['base'])['results'][0] ?? null);
                }
                $saved = $form;
                dp_change_drivers(function ($list) use ($saved) {
                    foreach ($list as $i => $d) if (($d['id'] ?? '') === $saved['id']) { $list[$i] = $saved; return $list; }
                    $list[] = $saved;
                    return $list;
                });
                header('Location: drivers.php?done=saved&d=' . rawurlencode($form['id']));
                exit;
            }
        }
    }
}

/* ---------------------------------------------------------------- form */
$editId = (string) ($_GET['id'] ?? '');
$editing = $form ?? ($editId !== '' ? dp_find_driver($editId) : null);
if ($form !== null || isset($_GET['new']) || $editing) {
    $isNew = $form !== null ? $old === null : $editing === null;
    $d = $editing ?? ['active' => true, 'types' => []];
    $self = 'drivers.php' . ($isNew ? '?new=1' : '?id=' . rawurlencode($d['id']));
    $hasLoc = is_numeric($d['lat'] ?? null) && ($d['loc_for'] ?? '') === ($d['base'] ?? '');
    $v = fn(string $k) => h($d[$k] ?? '');
    dp_start($isNew ? 'Add a driver' : 'Edit ' . ($d['name'] ?? ''), 'drivers');
    ?>
<p class="back"><a href="drivers.php">&larr; All drivers</a></p>
<h1><?= $isNew ? 'Add a driver' : 'Edit ' . h($d['name'] ?? '') ?></h1>
<?php if ($errors): ?><div class="msg bad"><?php foreach ($errors as $e) echo '<p>' . h($e) . '</p>'; ?></div><?php endif; ?>

<form method="post" action="<?= h($self) ?>" class="stack driver-form" id="driver-form">
  <button type="submit" class="sr-only" tabindex="-1" aria-hidden="true">Save</button>
  <?= dp_csrf_field() ?>
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= $isNew ? '' : $v('id') ?>">

  <?php if ($isNew): ?>
  <details class="paste">
    <summary>Paste a registration from WhatsApp</summary>
    <p class="small muted">When a driver registers on the Work With Us page, you get a WhatsApp message. Paste it here to fill the form.</p>
    <textarea rows="6" data-paste aria-label="WhatsApp registration message"></textarea>
    <button type="button" class="btn btn-line" data-parse>Fill the form</button>
    <p class="small" data-parse-note aria-live="polite"></p>
  </details>
  <?php endif; ?>

  <label class="field"><span>Driver's name *</span><input name="name" value="<?= $v('name') ?>" maxlength="80" required autocomplete="off"></label>
  <div class="two">
    <label class="field"><span>Mobile *</span><input name="phone" value="<?= $v('phone') ?>" inputmode="tel" maxlength="16" required autocomplete="off"></label>
    <label class="field"><span>Second mobile</span><input name="phone2" value="<?= $v('phone2') ?>" inputmode="tel" maxlength="16" autocomplete="off"></label>
  </div>

  <fieldset class="field types">
    <legend>Ambulance types</legend>
    <?php foreach (DP_TYPES as $k => $label): ?>
      <label class="check"><input type="checkbox" name="types[]" value="<?= h($k) ?>"<?= in_array($k, $d['types'] ?? [], true) ? ' checked' : '' ?>> <?= h($label) ?></label>
    <?php endforeach; ?>
  </fieldset>

  <div class="field" id="loc">
    <label for="base"><span>Base location * <span class="muted small">(village or town where the ambulance stands)</span></span></label>
    <div class="inline">
      <input id="base" name="base" value="<?= $v('base') ?>" maxlength="120" required autocomplete="off" placeholder="e.g. Sikariganj, Gorakhpur">
      <button type="submit" name="find" value="1" class="btn btn-line" formnovalidate formaction="<?= h($self) ?>#loc">Find on map</button>
    </div>
    <?php if ($options !== null): ?>
      <input type="hidden" name="loc_q" value="<?= $v('base') ?>">
      <?php if ($options['error']): ?><p class="msg warn"><?= h($options['error']) ?></p>
      <?php elseif (!$options['results']): ?><p class="msg warn">Not found on the map. Try the spelling used on Google Maps, a nearby town, or the pincode.</p>
      <?php else: ?>
        <p class="small muted">Pick the right place:</p>
        <div class="opts">
        <?php foreach ($options['results'] as $i => $r): ?>
          <label class="check opt"><input type="radio" name="loc" value="<?= $i ?>"<?= $i === 0 ? ' checked' : '' ?>> <?= h($r['label']) ?>
            <a href="https://www.google.com/maps?q=<?= h($r['lat'] . ',' . $r['lng']) ?>" target="_blank" rel="noopener noreferrer">map</a></label>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php elseif ($hasLoc): ?>
      <p class="small">On the map: <?= $v('place_label') ?> <a href="https://www.google.com/maps?q=<?= h($d['lat'] . ',' . $d['lng']) ?>" target="_blank" rel="noopener noreferrer">map</a></p>
    <?php else: ?>
      <p class="small muted">When you save, the place is looked up on the map. Use Find on map to choose it yourself.</p>
    <?php endif; ?>
  </div>

  <div class="two">
    <label class="field"><span>District</span><input name="district" value="<?= $v('district') ?>" maxlength="60" autocomplete="off"></label>
    <label class="field"><span>State</span><input name="state" value="<?= $v('state') ?>" maxlength="60" autocomplete="off"></label>
  </div>
  <label class="field"><span>Other areas they cover <span class="muted small">(comma between names)</span></span><input name="areas" value="<?= $v('areas') ?>" maxlength="400" autocomplete="off" placeholder="e.g. Khajni, Bansgaon, Unwal"></label>
  <div class="two">
    <label class="field"><span>Vehicle number</span><input name="vehicle" value="<?= $v('vehicle') ?>" maxlength="60" autocomplete="off"></label>
    <label class="field"><span>Available</span>
      <select name="hours"><option value="">Not known</option>
        <?php foreach (DP_HOURS as $o): ?><option<?= ($d['hours'] ?? '') === $o ? ' selected' : '' ?>><?= h($o) ?></option><?php endforeach; ?>
      </select></label>
  </div>
  <label class="field"><span>Notes</span><textarea name="notes" rows="3" maxlength="400"><?= $v('notes') ?></textarea></label>
  <label class="check"><input type="checkbox" name="active" value="1"<?= !empty($d['active']) ? ' checked' : '' ?>> Active (show in search)</label>

  <div class="form-acts">
    <button type="submit" class="btn btn-main">Save</button>
    <a class="btn btn-line" href="drivers.php">Cancel</a>
  </div>
</form>

<?php if (!$isNew): ?>
<form method="post" action="drivers.php" class="danger-zone" data-confirm="Delete <?= $v('name') ?>? This cannot be undone.">
  <?= dp_csrf_field() ?>
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id" value="<?= $v('id') ?>">
  <button type="submit" class="btn btn-danger">Delete this driver</button>
</form>
<?php endif;
    dp_end();
    exit;
}

/* ---------------------------------------------------------------- list */
usort($all, fn($a, $b) => strcasecmp($a['name'] ?? '', $b['name'] ?? ''));
$done = (string) ($_GET['done'] ?? '');
$doneDriver = isset($_GET['d']) ? dp_find_driver((string) $_GET['d']) : null;   // ?d= (not ?id=, which opens the edit form)
dp_start('Drivers', 'drivers');
?>
<div class="list-head">
  <h1>Drivers <span class="count"><?= count($all) ?></span></h1>
  <div class="form-acts"><a class="btn btn-line" href="import.php">Import</a> <a class="btn btn-main" href="drivers.php?new=1">+ Add a driver</a></div>
</div>

<?php if ($done === 'saved' && $doneDriver): ?>
  <div class="msg ok">
    <p>Saved <strong><?= h($doneDriver['name']) ?></strong>.</p>
    <?php if (is_numeric($doneDriver['lat'] ?? null)): ?>
      <p>On the map: <?= h($doneDriver['place_label']) ?> <a href="https://www.google.com/maps?q=<?= h($doneDriver['lat'] . ',' . $doneDriver['lng']) ?>" target="_blank" rel="noopener noreferrer">check map</a>. Wrong place? <a href="drivers.php?id=<?= h($doneDriver['id']) ?>#loc">Edit</a> and use Find on map.</p>
    <?php else: ?>
      <p class="warn-text">"<?= h($doneDriver['base']) ?>" was not found on the map, so distance search cannot use this driver yet. <a href="drivers.php?id=<?= h($doneDriver['id']) ?>#loc">Edit</a> and try a nearby town or the pincode.</p>
    <?php endif; ?>
  </div>
<?php elseif ($done === 'deleted'): ?><p class="msg ok">Deleted <?= h($_GET['name'] ?? 'the driver') ?>.</p>
<?php elseif (($done === 'paused' || $done === 'resumed') && $doneDriver): ?><p class="msg ok"><?= h($doneDriver['name']) ?> is <?= $done === 'paused' ? 'paused and hidden from search' : 'active again' ?>.</p>
<?php endif; ?>

<?php if (!$all): ?>
  <p class="empty">No drivers yet. Add the drivers you work with; each one needs a name, a mobile number and the place where the ambulance stands.</p>
<?php else: ?>
  <input type="search" class="filter" placeholder="Filter by name, place or number" data-filter aria-label="Filter drivers">
  <ul class="rows">
  <?php foreach ($all as $d): $loc = is_numeric($d['lat'] ?? null); ?>
    <li class="row<?= empty($d['active']) ? ' paused' : '' ?>" data-row data-text="<?= h(dp_haystack($d)) ?>">
      <div class="row-main">
        <a class="row-name" href="drivers.php?id=<?= h($d['id']) ?>"><?= h($d['name']) ?></a>
        <?php if (empty($d['active'])): ?><span class="pill">Paused</span><?php endif; ?>
        <?php if (!$loc): ?><span class="pill pill-warn">No map location</span><?php endif; ?>
        <p class="row-sub"><?= h(($d['place_label'] ?? '') ?: ($d['base'] ?? '')) ?></p>
        <?php if (!empty($d['types'])): ?><p class="tags"><?php foreach ($d['types'] as $t) echo '<span class="tag">' . h(DP_TYPES[$t] ?? $t) . '</span> '; ?></p><?php endif; ?>
      </div>
      <div class="row-acts">
        <a class="btn btn-call btn-sm" href="tel:<?= h(dp_tel($d['phone'])) ?>"><?= h(dp_phone_show($d['phone'])) ?></a>
        <a class="btn btn-line btn-sm" href="drivers.php?id=<?= h($d['id']) ?>">Edit</a>
        <form method="post" action="drivers.php">
          <?= dp_csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= h($d['id']) ?>">
          <button type="submit" class="btn btn-line btn-sm"><?= empty($d['active']) ? 'Make active' : 'Pause' ?></button>
        </form>
      </div>
    </li>
  <?php endforeach; ?>
  </ul>
  <p class="none-match" data-none hidden>No driver matches.</p>
  <p class="small muted"><a href="drivers.php?export=1">Download the list</a> (opens in Excel or Google Sheets).</p>
<?php endif;
dp_end();
