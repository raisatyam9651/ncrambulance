<?php
/**
 * Ambulance finder: a private tool for the dispatch desk (https://ncrambulance.in/dispatch/).
 * Type the patient's place (village, town, district or pincode); it lists the saved ambulance drivers
 * nearest to it, each with Call and WhatsApp buttons.
 *
 * Driver names and numbers never go into Git (this repository is public). They are kept as JSON in a
 * data folder OUTSIDE the website folder: "ncr-dispatch-data" next to public_html on the server.
 * If that folder cannot be made, dispatch/data/ is used instead (blocked by .htaccess, ignored by Git)
 * and the tool shows a warning. NCR_DISPATCH_DATA (environment) picks another folder, e.g. for local tests.
 *
 * Places are looked up on OpenStreetMap: Photon (photon.komoot.io) first, then Nominatim. Answers are cached.
 */
require_once dirname(__DIR__) . '/config.php';
require_once __DIR__ . '/_config.php';

date_default_timezone_set('Asia/Kolkata');

const DP_COOKIE       = 'ncr_dispatch';
const DP_SESSION_DAYS = 30;
const DP_UA           = 'DispatchFinder/1.0';
const DP_NEAREST      = 25;                 // drivers listed per search
const DP_FAR_KM       = 100;                // cards beyond this are marked "far"
const DP_RADIUS       = 50;                 // default search radius around a village or town (km)
const DP_RADII        = [25, 50, 100, 200, 0];   // choices offered; 0 = any distance
const DP_TYPES = [
    'bls' => 'BLS', 'als' => 'ALS', 'cardiac' => 'Cardiac', 'icu' => 'ICU', 'ventilator' => 'Ventilator',
    'neonatal' => 'Neonatal', 'transfer' => 'Patient transfer', 'deadbody' => 'Dead body', 'air' => 'Air ambulance',
];
const DP_HOURS = ['24 hours', 'Daytime only', 'Night only', 'On call, when free'];

function h($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function dp_lower(string $s): string { return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s); }
function dp_clean(string $s, int $max): string
{
    $s = trim(preg_replace('/[\x00-\x09\x0B-\x1F\x7F]+/u', ' ', $s) ?? '');
    return function_exists('mb_substr') ? mb_substr($s, 0, $max, 'UTF-8') : substr($s, 0, $max);
}

/* ------------------------------------------------------------------ storage */

/** The data folder, created on first use; '' when no folder can be written. */
function dp_dir(): string
{
    static $dir = null;
    if ($dir !== null) return $dir;
    $cands = [];
    if ($env = getenv('NCR_DISPATCH_DATA')) $cands[] = [$env, 'custom'];
    if (!in_array(PHP_SAPI, ['cli', 'cli-server'], true)) $cands[] = [dirname(__DIR__, 2) . '/ncr-dispatch-data', 'outside'];
    $cands[] = [__DIR__ . '/data', 'inside'];
    foreach ($cands as [$d, $kind]) {
        if (!@is_dir($d)) @mkdir($d, 0700, true);
        if (!@is_dir($d) || !@is_writable($d)) continue;
        if ($kind === 'inside') {
            if (!is_file("$d/.htaccess")) @file_put_contents("$d/.htaccess", "Require all denied\n");
            if (!is_file("$d/index.html")) @file_put_contents("$d/index.html", '');
        }
        $GLOBALS['dp_dir_kind'] = $kind;
        return $dir = $d;
    }
    return $dir = '';
}

function dp_path(string $name): string
{
    $d = dp_dir();
    if ($d === '') throw new RuntimeException('No folder to save data in.');
    return $d . '/' . $name;
}

function dp_read(string $name): array
{
    $f = dp_path($name);
    $raw = is_file($f) ? @file_get_contents($f) : '';
    $d = $raw ? json_decode($raw, true) : [];
    return is_array($d) ? $d : [];
}

/** Read, change and save a JSON file under a lock. The file is replaced in one step, so a crash never leaves half a file. */
function dp_update(string $name, callable $fn, bool $strict = false): array
{
    $f = dp_path($name);
    $lock = @fopen($f . '.lock', 'c');
    if (!$lock) throw new RuntimeException("Cannot lock $name.");
    flock($lock, LOCK_EX);
    try {
        $raw = is_file($f) ? (string) file_get_contents($f) : '';
        $d = $raw === '' ? [] : json_decode($raw, true);
        if (!is_array($d)) {
            if ($strict) throw new RuntimeException("$name is damaged, so it was not overwritten.");
            $d = [];
        }
        $new = $fn($d);
        $tmp = $f . '.tmp';
        if (@file_put_contents($tmp, json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false || !@rename($tmp, $f)) {
            throw new RuntimeException("Could not save $name.");
        }
        return $new;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

/* ------------------------------------------------------------------ drivers */

function dp_drivers(): array
{
    $f = dp_path('drivers.json');
    if (!is_file($f)) return [];
    $d = json_decode((string) file_get_contents($f), true);
    if (!is_array($d)) {
        $GLOBALS['dp_error'] = 'The saved driver list could not be read, so changes are blocked until it is fixed. Daily copies are in the "backups" folder next to it.';
        return [];
    }
    return $d['drivers'] ?? [];
}

function dp_find_driver(string $id): ?array
{
    foreach (dp_drivers() as $d) if (($d['id'] ?? '') === $id) return $d;
    return null;
}

/** Change the driver list; keeps one copy per day (last 14 days) in backups/. */
function dp_change_drivers(callable $fn): void
{
    $f = dp_path('drivers.json');
    if (is_file($f)) {
        $dir = dp_path('backups');
        if (!is_dir($dir)) @mkdir($dir, 0700);
        $copy = $dir . '/drivers-' . date('Y-m-d') . '.json';
        if (!is_file($copy) && @copy($f, $copy)) {
            $all = glob($dir . '/drivers-*.json') ?: [];
            sort($all);
            while (count($all) > 14) @unlink(array_shift($all));
        }
    }
    dp_update('drivers.json', function (array $d) use ($fn) {
        return ['version' => 1, 'drivers' => array_values($fn($d['drivers'] ?? []))];
    }, true);
}

function dp_haystack(array $d): string
{
    return dp_lower(implode(' | ', [$d['name'] ?? '', $d['base'] ?? '', $d['place_label'] ?? '', $d['district'] ?? '',
        $d['state'] ?? '', $d['areas'] ?? '', $d['vehicle'] ?? '', $d['phone'] ?? '', $d['phone2'] ?? '']));
}

/* ------------------------------------------------------------------ phones */

/** Keep digits only; drop a leading +91 / 91 / 0 from Indian numbers. */
function dp_phone(string $p): string
{
    $d = preg_replace('/\D+/', '', $p) ?? '';
    if (strlen($d) === 12 && str_starts_with($d, '91')) $d = substr($d, 2);
    elseif (strlen($d) === 11 && $d[0] === '0') $d = substr($d, 1);
    return $d;
}
function dp_tel(string $d): string { return strlen($d) === 10 ? '+91' . $d : $d; }
function dp_wa_digits(string $d): string { return strlen($d) === 10 ? '91' . $d : $d; }
function dp_phone_show(string $d): string { return strlen($d) === 10 ? substr($d, 0, 5) . ' ' . substr($d, 5) : $d; }

/* ------------------------------------------------------------------ login */

function dp_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        || ($_SERVER['SERVER_PORT'] ?? '') == 443;
}

function dp_secret(): string
{
    $f = dp_path('secret.key');
    if (!is_file($f) && ($h = @fopen($f, 'x'))) { fwrite($h, bin2hex(random_bytes(32))); fclose($h); }
    $s = trim((string) @file_get_contents($f));
    if (strlen($s) < 32) throw new RuntimeException('Could not create the secret key.');
    return $s;
}

function dp_password_hash(): string
{
    return dp_read('auth.json')['hash'] ?? DP_INITIAL_HASH;
}

function dp_session(): ?array
{
    static $s = false;
    if ($s !== false) return $s;
    $tok = $_COOKIE[DP_COOKIE] ?? '';
    if (!is_string($tok) || !preg_match('/^[a-f0-9]{64}$/', $tok) || dp_dir() === '') return $s = null;
    $id = hash('sha256', $tok);
    $row = dp_read('sessions.json')[$id] ?? null;
    if (!$row || ($row['exp'] ?? 0) < time()) return $s = null;
    return $s = ['id' => $id] + $row;
}

function dp_require_login(): array
{
    $s = dp_session();
    if (!$s) { header('Location: login.php'); exit; }
    return $s;
}

function dp_start_session(): void
{
    $tok = bin2hex(random_bytes(32));
    $id  = hash('sha256', $tok);
    $exp = time() + DP_SESSION_DAYS * 86400;
    dp_update('sessions.json', function (array $all) use ($id, $exp) {
        foreach ($all as $k => $r) if (($r['exp'] ?? 0) < time()) unset($all[$k]);
        $all[$id] = ['exp' => $exp, 'since' => date('Y-m-d H:i')];
        return $all;
    });
    setcookie(DP_COOKIE, $tok, ['expires' => $exp, 'path' => '/dispatch/', 'secure' => dp_https(), 'httponly' => true, 'samesite' => 'Lax']);
}

/** End this session, or with $others every session except this one. */
function dp_end_sessions(bool $others = false): void
{
    $me = dp_session()['id'] ?? '';
    dp_update('sessions.json', function (array $all) use ($me, $others) {
        foreach ($all as $k => $r) if ($others ? $k !== $me : $k === $me) unset($all[$k]);
        return $all;
    });
    if (!$others) setcookie(DP_COOKIE, '', ['expires' => time() - 3600, 'path' => '/dispatch/', 'secure' => dp_https(), 'httponly' => true, 'samesite' => 'Lax']);
}

function dp_ip_key(): string { return hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', dp_secret()); }

/** Seconds this visitor must wait before trying the password again (8 wrong tries lock for 15 minutes). */
function dp_login_wait(): int
{
    $r = dp_read('attempts.json')[dp_ip_key()] ?? null;
    if (!$r || ($r['n'] ?? 0) < 8) return 0;
    return max(0, 900 - (time() - (int) $r['t']));
}

function dp_login_attempt(bool $ok): void
{
    $key = dp_ip_key();
    dp_update('attempts.json', function (array $a) use ($key, $ok) {
        foreach ($a as $k => $r) if (time() - ($r['t'] ?? 0) > 900) unset($a[$k]);
        if ($ok) { unset($a[$key]); return $a; }
        $a[$key] = ['n' => ($a[$key]['n'] ?? 0) + 1, 't' => time()];
        return $a;
    });
}

function dp_csrf(): string { return hash_hmac('sha256', 'form|' . (dp_session()['id'] ?? ''), dp_secret()); }
function dp_csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h(dp_csrf()) . '">'; }
function dp_check_csrf(): void
{
    if (!hash_equals(dp_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('This form had expired. Go back, reload the page and try again.');
    }
}

/* ------------------------------------------------------------------ places */

function dp_http_json(string $url): ?array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_USERAGENT => DP_UA, CURLOPT_HTTPHEADER => ['Accept: application/json']]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        unset($ch);
    } else {
        $ctx = stream_context_create(['http' => ['timeout' => 8, 'header' => "User-Agent: " . DP_UA . "\r\nAccept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $ctx);
        $code = $body === false ? 0 : 200;
    }
    if ($body === false || $code !== 200) return null;
    $d = json_decode((string) $body, true);
    return is_array($d) ? $d : null;
}

function dp_label(array $parts): string
{
    $out = [];
    foreach ($parts as $p) {
        $p = trim((string) $p);
        if ($p !== '' && !in_array(dp_lower($p), array_map('dp_lower', $out), true)) $out[] = $p;
    }
    return implode(', ', $out);
}

function dp_photon(string $q): ?array
{
    $d = dp_http_json('https://photon.komoot.io/api/?' . http_build_query(['q' => $q, 'limit' => 10, 'lang' => 'en', 'bbox' => '68.1,6.5,97.5,35.7']));
    if ($d === null) return null;
    $out = [];
    foreach ($d['features'] ?? [] as $f) {
        $p = $f['properties'] ?? [];
        $c = $f['geometry']['coordinates'] ?? null;
        if (($p['countrycode'] ?? '') !== 'IN' || !is_array($c)) continue;
        $name = $p['name'] ?? ($p['postcode'] ?? '');
        $placeish = in_array($p['osm_key'] ?? '', ['place', 'boundary'], true) || in_array($p['type'] ?? '', ['city', 'district', 'county', 'state', 'locality'], true) || ($p['osm_value'] ?? '') === 'postcode';
        $type = $p['type'] ?? '';
        $kind = ($type === 'state' || ($p['osm_value'] ?? '') === 'state') ? 'state'
            : (in_array($type, ['county', 'district', 'city'], true) || ($p['osm_key'] ?? '') === 'boundary' ? 'area' : 'point');
        $ext = $p['extent'] ?? null;                                   // [west, north, east, south]
        $out[] = ['name' => $name, 'label' => dp_label([$name, $p['city'] ?? '', $p['county'] ?? '', $p['state'] ?? '']),
            'district' => $p['county'] ?? '', 'state' => $p['state'] ?? '', 'lat' => (float) $c[1], 'lng' => (float) $c[0], 'rank' => $placeish ? 0 : 1,
            'kind' => $kind, 'bbox' => is_array($ext) && count($ext) === 4 ? [(float) $ext[3], (float) $ext[0], (float) $ext[1], (float) $ext[2]] : null];
    }
    return $out;
}

function dp_nominatim(string $q): ?array
{
    // Nominatim allows one request a second: wait our turn.
    if ($h = @fopen(dp_path('nominatim.last'), 'c+')) {
        flock($h, LOCK_EX);
        $wait = (float) stream_get_contents($h) + 1.1 - microtime(true);
        if ($wait > 0) usleep((int) ($wait * 1e6));
        ftruncate($h, 0); rewind($h); fwrite($h, (string) microtime(true));
        flock($h, LOCK_UN); fclose($h);
    }
    $params = ['format' => 'jsonv2', 'addressdetails' => 1, 'limit' => 8, 'countrycodes' => 'in', 'accept-language' => 'en'];
    $params += preg_match('/^\d{6}$/', $q) ? ['postalcode' => $q] : ['q' => $q];
    $d = dp_http_json('https://nominatim.openstreetmap.org/search?' . http_build_query($params));
    if ($d === null) return null;
    $out = [];
    foreach ($d as $r) {
        $a = $r['address'] ?? [];
        $name = ($r['name'] ?? '') ?: ($a['village'] ?? $a['town'] ?? $a['city'] ?? $a['postcode'] ?? '');
        $district = $a['state_district'] ?? $a['county'] ?? '';
        $placeish = in_array($r['category'] ?? '', ['place', 'boundary'], true) || ($r['addresstype'] ?? '') === 'postcode';
        $at = $r['addresstype'] ?? '';
        $bb = $r['boundingbox'] ?? null;                               // [south, north, west, east]
        $out[] = ['name' => $name, 'label' => dp_label([$name, $a['village'] ?? $a['town'] ?? $a['city'] ?? '', $district, $a['state'] ?? '']),
            'district' => $district, 'state' => $a['state'] ?? '', 'lat' => (float) $r['lat'], 'lng' => (float) $r['lon'], 'rank' => $placeish ? 0 : 1,
            'kind' => $at === 'state' ? 'state' : (in_array($at, ['state_district', 'county', 'city', 'district', 'municipality'], true) ? 'area' : 'point'),
            'bbox' => is_array($bb) && count($bb) === 4 ? [(float) $bb[0], (float) $bb[2], (float) $bb[1], (float) $bb[3]] : null];
    }
    return $out;
}

/**
 * Find a place in India. Returns ['results' => [[name, label, district, state, lat, lng, place, kind, bbox], ...], 'error' => ''|message].
 * kind is 'state', 'area' (district, tehsil, city) or 'point'; bbox is [south, west, north, east] or null.
 * Towns, villages, districts and pincodes come before shops, roads and other points.
 */
function dp_geocode(string $q): array
{
    $q = dp_clean($q, 120);
    $norm = dp_lower(preg_replace('/\s+/', ' ', $q) ?? $q);
    if ($norm === '') return ['results' => [], 'error' => ''];
    $key = 'v2|' . $norm;                     // v2: answers carry kind and bbox
    $cache = dp_read('geocache.json');
    $hit = $cache[$key] ?? null;
    if ($hit && time() - ($hit['t'] ?? 0) < ($hit['r'] ? 30 * 86400 : 86400)) return ['results' => $hit['r'], 'error' => ''];

    $photon = dp_photon($q);
    $found = $photon ?: [];
    if (!$found) $found = dp_nominatim($q) ?? [];
    if (!$found && $photon === null) return ['results' => [], 'error' => 'The map search is not answering right now. Try again in a minute; drivers whose saved place matches your words are shown below.'];

    usort($found, fn($a, $b) => $a['rank'] <=> $b['rank']);   // usort is stable in PHP 8
    $out = [];
    foreach ($found as $r) {
        foreach ($out as $o) {
            if (dp_lower($o['label']) === dp_lower($r['label'])) continue 2;
            if (dp_lower($o['name']) === dp_lower($r['name']) && dp_km($o['lat'], $o['lng'], $r['lat'], $r['lng']) < 3) continue 2;
        }
        $r['place'] = $r['rank'] === 0;   // a town, village, district or pincode (not a shop, road or office)
        unset($r['rank']);
        $out[] = $r;
        if (count($out) >= 8) break;
    }
    dp_update('geocache.json', function (array $c) use ($key, $out) {
        foreach ($c as $k => $v) if (!str_starts_with((string) $k, 'v2|')) unset($c[$k]);   // drop answers saved before v2
        if (count($c) > 3000) { uasort($c, fn($a, $b) => ($a['t'] ?? 0) <=> ($b['t'] ?? 0)); $c = array_slice($c, 500, null, true); }
        $c[$key] = ['t' => time(), 'r' => $out];
        return $c;
    });
    return ['results' => $out, 'error' => ''];
}

/** Straight-line distance in km. */
function dp_km(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $x = sin(deg2rad($lat2 - $lat1) / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;
    return 2 * 6371 * asin(min(1, sqrt($x)));
}

function dp_km_show(float $km): string
{
    if ($km < 1) return 'under 1 km';
    return ($km < 10 ? number_format($km, 1) : number_format($km)) . ' km';
}

/** Is the driver's map point inside a [south, west, north, east] box? */
function dp_in_box(array $d, ?array $box): bool
{
    if (!$box || !is_numeric($d['lat'] ?? null) || !is_numeric($d['lng'] ?? null)) return false;
    return $d['lat'] >= $box[0] && $d['lat'] <= $box[2] && $d['lng'] >= $box[1] && $d['lng'] <= $box[3];
}

/** Is the driver saved in this state? (A driver's state is filled in from the map when they are added.) */
function dp_same_state(array $d, string $state): bool
{
    $a = dp_lower(trim($d['state'] ?? ''));
    $b = dp_lower(trim($state));
    return $a !== '' && $b !== '' && ($a === $b || str_contains($a, $b) || str_contains($b, $a));
}

/** Places saved with drivers that are spelled like $q (for "Did you mean"). */
function dp_suggest(string $q, array $drivers): array
{
    $norm = fn(string $s) => trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9 ]+/', '', strtolower($s)) ?? '') ?? '');
    $nq = $norm($q);
    if (strlen($nq) < 4) return [];
    $max = strlen($nq) >= 8 ? 2 : 1;
    $out = [];
    foreach ($drivers as $d) {
        $names = array_merge(preg_split('/[,;\n]+/', ($d['base'] ?? '') . ',' . ($d['areas'] ?? '') . ',' . ($d['district'] ?? '')) ?: []);
        foreach ($names as $n) {
            $n = trim($n);
            $k = $norm($n);
            if ($k === '' || $k === $nq || isset($out[$k])) continue;
            $close = levenshtein($nq, $k) <= $max;
            if (!$close) foreach (explode(' ', $k) as $w) if (strlen($w) >= 4 && levenshtein($nq, $w) <= $max) { $close = true; $n = $w === $k ? $n : ucwords($w); break; }
            if ($close) $out[$k] = $n;
        }
    }
    return array_slice(array_values($out), 0, 5);
}

/* ------------------------------------------------------------------ page */

function dp_headers(): void
{
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, private');
    header('Referrer-Policy: no-referrer');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'");
}

function dp_start(string $title, string $nav = ''): void
{
    dp_headers();
    $in = dp_dir() !== '' && dp_session();
    $v = fn(string $f) => @filemtime(__DIR__ . '/' . $f);
    $link = fn(string $href, string $key, string $text) => '<a href="' . $href . '"' . ($nav === $key ? ' class="on" aria-current="page"' : '') . '>' . $text . '</a>';
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#1a1147">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<title><?= h($title) ?> · Ambulance finder</title>
<link rel="stylesheet" href="app.css?v=<?= $v('app.css') ?>">
<script src="app.js?v=<?= $v('app.js') ?>" defer></script>
</head>
<body>
<header class="top">
  <div class="top-in">
    <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">+</span>Ambulance finder</a>
    <?php if ($in): ?>
    <nav class="nav"><?= $link('index.php', 'find', 'Find') . $link('drivers.php', 'drivers', 'Drivers') . $link('settings.php', 'settings', 'Settings') ?></nav>
    <?php endif; ?>
  </div>
</header>
<main class="wrap">
<?php if (!empty($GLOBALS['dp_error'])): ?><p class="msg bad"><?= h($GLOBALS['dp_error']) ?></p><?php endif; ?>
<?php if ($in && ($GLOBALS['dp_dir_kind'] ?? '') === 'inside'): ?><p class="msg warn">Driver details are being saved inside the website folder because the safer folder outside it could not be made. They are protected, but download a backup from Settings now and then.</p><?php endif; ?>
<?php
}

function dp_end(): void
{
    echo "</main>\n</body>\n</html>\n";
}

/** Plain error page for setup problems (no data folder). */
function dp_fail(string $msg): void
{
    http_response_code(500);
    dp_start('Problem');
    echo '<p class="msg bad">' . h($msg) . '</p>';
    dp_end();
    exit;
}
