<?php
/** Add many drivers at once from a CSV file with the same columns as "Download the list". */
require __DIR__ . '/_lib.php';

if (dp_dir() === '') dp_fail('Setup problem: the website cannot create a folder to keep driver details in.');
dp_require_login();

const DP_IMPORT_MAX = 2000;

/** Read the CSV into rows keyed by lower-case column name. */
function dp_csv_rows(string $file): array
{
    $fh = fopen($file, 'r');
    if (!$fh) return [];
    if (fread($fh, 3) !== "\xEF\xBB\xBF") rewind($fh);
    $head = array_map(fn($c) => dp_lower(trim((string) $c)), fgetcsv($fh, null, ',', '"', '') ?: []);
    $rows = [];
    while (($r = fgetcsv($fh, null, ',', '"', '')) !== false && count($rows) < DP_IMPORT_MAX) {
        if (trim(implode('', array_map('strval', $r))) === '') continue;
        $row = [];
        // The download puts a ' before cells that start like a formula; take it off again.
        foreach ($head as $i => $k) $row[$k] = preg_replace("/^'(?=[=+\-@])/", '', trim((string) ($r[$i] ?? '')));
        $rows[] = $row;
    }
    fclose($fh);
    return $rows;
}

/** A driver record from one CSV row, or a message saying why it cannot be used. */
function dp_from_csv(array $r): array|string
{
    foreach ($r as $v) if (!preg_match('//u', $v)) return 'the file is not saved as UTF-8';
    $phone = dp_phone($r['mobile'] ?? '');
    $phone2 = dp_phone($r['second mobile'] ?? '');
    $base = dp_clean($r['base location'] ?? '', 120);
    $name = dp_clean($r['name'] ?? '', 80);
    if ($name === '') return 'no name';
    if (strlen($phone) < 10 || strlen($phone) > 13) return 'no 10-digit mobile number';
    if ($base === '') return 'no base location';
    $want = array_map(fn($t) => dp_lower(trim($t)), explode(',', $r['ambulance types'] ?? ''));
    $lat = $r['latitude'] ?? ''; $lng = $r['longitude'] ?? '';
    $loc = is_numeric($lat) && is_numeric($lng) && $lat >= 6 && $lat <= 38 && $lng >= 68 && $lng <= 98;   // inside India
    $hours = $r['available'] ?? '';
    return [
        'id'       => bin2hex(random_bytes(5)),
        'name'     => $name,
        'phone'    => $phone,
        'phone2'   => strlen($phone2) >= 10 && strlen($phone2) <= 13 ? $phone2 : '',
        'types'    => array_keys(array_filter(DP_TYPES, fn($label) => in_array(dp_lower($label), $want, true))),
        'vehicle'  => dp_clean($r['vehicle'] ?? '', 60),
        'base'     => $base,
        'district' => dp_clean($r['district'] ?? '', 60),
        'state'    => dp_clean($r['state'] ?? '', 60),
        'areas'    => dp_clean($r['areas covered'] ?? '', 400),
        'hours'    => in_array($hours, DP_HOURS, true) ? $hours : '',
        'notes'    => dp_clean($r['notes'] ?? '', 400),
        'active'   => dp_lower($r['active'] ?? '') !== 'no',
        'lat'      => $loc ? round((float) $lat, 6) : null,
        'lng'      => $loc ? round((float) $lng, 6) : null,
        'place_label' => $loc ? dp_clean($r['map location'] ?? '', 200) : '',
        'loc_for'  => $loc ? $base : '',
        'added'    => date('Y-m-d'),
        'updated'  => date('Y-m-d H:i'),
    ];
}

$bad = ''; $added = null; $noMap = 0; $dupes = []; $skipped = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    dp_check_csrf();
    dp_drivers();                                             // sets dp_error when the saved list is damaged
    if (!empty($GLOBALS['dp_error'])) dp_fail($GLOBALS['dp_error']);
    $f = $_FILES['csv'] ?? null;
    if (!is_array($f) || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) $bad = 'Choose the CSV file first.';
    elseif (!($rows = dp_csv_rows($f['tmp_name'])) || !isset($rows[0]['name'], $rows[0]['mobile'], $rows[0]['base location'])) {
        $bad = 'That file could not be used. It must be a CSV with the columns Name, Mobile and Base location.';
    } else {
        $new = [];
        foreach ($rows as $i => $r) {
            $d = dp_from_csv($r);
            if (is_string($d)) $skipped[] = (($r['name'] ?? '') !== '' && preg_match('//u', $r['name']) ? $r['name'] : 'Row ' . ($i + 2)) . ': ' . $d;
            else $new[] = $d;
        }
        $added = 0;
        dp_change_drivers(function (array $list) use ($new, &$added, &$noMap, &$dupes) {
            $have = [];
            foreach ($list as $d) foreach (['phone', 'phone2'] as $k) if (!empty($d[$k])) $have[$d[$k]] = $d['name'] ?? '';
            foreach ($new as $d) {
                if (isset($have[$d['phone']])) { $dupes[] = $d['name'] . ': number already saved for ' . $have[$d['phone']]; continue; }
                foreach (['phone', 'phone2'] as $k) if ($d[$k] !== '') $have[$d[$k]] = $d['name'];
                $list[] = $d;
                $added++;
                if ($d['lat'] === null) $noMap++;
            }
            return $list;
        });
    }
}

dp_start('Import drivers', 'drivers');
?>
<p class="back"><a href="drivers.php">&larr; All drivers</a></p>
<h1>Import drivers</h1>
<?php if ($bad): ?><p class="msg bad"><?= h($bad) ?></p><?php endif; ?>
<?php if ($added !== null): ?>
  <div class="msg ok"><p><strong><?= $added ?> driver<?= $added === 1 ? '' : 's' ?> added.</strong> <a href="drivers.php">See the list</a></p></div>
  <?php if ($noMap): ?><p class="msg warn"><?= $noMap ?> of them have no map location, so distance search cannot use them yet. Edit them and use Find on map.</p><?php endif; ?>
  <?php if ($dupes || $skipped): ?><div class="msg warn"><p>Not added:</p><?php foreach (array_merge($dupes, $skipped) as $m) echo '<p>' . h($m) . '</p>'; ?></div><?php endif; ?>
<?php endif; ?>
<form method="post" action="import.php" enctype="multipart/form-data" class="stack">
  <?= dp_csrf_field() ?>
  <label class="field"><span>CSV file</span><input type="file" name="csv" accept=".csv,text/csv" required></label>
  <p class="small muted">Use the same columns as <a href="drivers.php?export=1">Download the list</a>. Drivers already saved are not changed; a number that is already saved is not added twice.</p>
  <div class="form-acts"><button type="submit" class="btn btn-main">Add these drivers</button></div>
</form>
<?php dp_end();
