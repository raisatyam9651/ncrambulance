<?php
/**
 * Writes every location page as its own folder: ambulance/{state}/{district}/{service}/index.php
 * Each file holds that page's own title, description, schema and full HTML. Only the header, the footer and the
 * phone / WhatsApp number (config.php) are shared, as on the hand-built UP and Haryana pages.
 *
 *   php tools/location-pages/materialize.php            write missing pages, refresh generated ones
 *   php tools/location-pages/materialize.php --check    write nothing; compare each folder page with the templates
 *   php tools/location-pages/materialize.php bihar goa  only these states
 *
 * - Hand-built pages (no "@generated" line) are never touched.
 * - A generated page edited by hand is skipped too (its checksum no longer matches). --force overwrites it.
 * - After changing data/ or templates/loc-*.php, run this again: folder pages do not pick the change up by themselves.
 * - Robots stays live: each page asks loc_is_indexable(), so the 8-day release schedule keeps working.
 */
if (PHP_SAPI !== 'cli') exit(1);
ini_set('memory_limit', '1G');
// Any PHP warning stops the run: a warning must never end up inside a page.
set_error_handler(function ($no, $msg, $file, $line) { throw new ErrorException($msg, 0, $no, $file, $line); });
$root = str_replace('\\', '/', realpath(__DIR__ . '/../..'));
require_once $root . '/inc/partials.php';
require_once $root . '/inc/aiims.php';
require_once $root . '/inc/routes.php';

$args  = array_slice($argv, 1);
$check = in_array('--check', $args, true);
$force = in_array('--force', $args, true);
$only  = array_values(array_filter($args, fn($a) => $a[0] !== '-'));
foreach ($only as $o) if (!loc_state($o)) { fwrite(STDERR, "Unknown state: $o\n"); exit(1); }

const PAGE_VARS = ['page_title', 'page_desc', 'page_keywords', 'page_tagline', 'page_og_image', 'mob_book_href'];

/** Template source with its paths fixed; $split captures the body between header and footer. */
function tpl_code($name, $split) {
    global $root;
    static $c = [];
    if (isset($c["$name$split"])) return $c["$name$split"];
    $src = file_get_contents("$root/templates/$name.php");
    if ($split) {
        $src = str_replace(["include __DIR__ . '/../header.php';", "include __DIR__ . '/../footer.php';"],
            ['ob_start();', '$__body = ob_get_clean();'], $src, $n);
        if ($n !== 2) throw new RuntimeException("$name: expected one header and one footer include, found $n");
    }
    return $c["$name$split"] = '?>' . str_replace('__DIR__', var_export("$root/templates", true), $src);
}
/** Same variables location.php / ambulance.php hand to a template. */
function run_tpl(array $p, $split) {
    $S = $p['S']; $D = $p['D']; $R = $p['R']; $svcSlug = $p['svc'];
    $stateSlug = $S['slug'] ?? null; $SVC = ($svcSlug === 'dead-body-ambulance' ? ['dead-body-ambulance' => loc_dead_body_service()] : []) + loc_services(); $type = $p['type']; $preview = false; $static_page = true;
    $page_canonical = $canonPath = $p['url'];
    $_SERVER['REQUEST_URI'] = $p['url'];
    if ($p['engine'] === 'loc') $page_robots = p_robots($p);
    if (!$split) { ob_start(); eval(tpl_code($p['tpl'], false)); return ob_get_clean(); }
    $__body = null;
    eval(tpl_code($p['tpl'], true));
    $out = ['body' => $__body, 'schema' => $page_schema ?? [], 'ctx' => $AREAS['ctx'] ?? null];
    foreach (PAGE_VARS as $v) if (isset($$v)) $out['vars'][$v] = $$v;
    return $out;
}
function lf($s) { return str_replace("\r\n", "\n", $s); }   // Windows checkouts have CRLF
function p_robots(array $p) {
    $ok = !$p['S'] || loc_is_indexable($p['S']['slug'], $p['type'], $p['D']['slug'] ?? null, $p['svc']);
    return $ok ? 'index, follow, max-image-preview:large' : 'noindex, follow';
}
function run_file($f, $url) { $_SERVER['REQUEST_URI'] = $url; ob_start(); include $f; return ob_get_clean(); }

/** Split text on the phone / WhatsApp numbers, so config.php stays the one place to change them. */
function phone_split($s) {
    static $map = null, $re = null;
    if ($map === null) {
        $map = [];
        foreach (['PHONE_DISPLAY', 'PHONE_TEL', 'WHATSAPP_DIGITS', 'PHONE_NUMBER'] as $c) $map[constant($c)] ??= $c;
        $re = '/(' . implode('|', array_map(fn($x) => preg_quote($x, '/'), array_keys($map))) . ')/';
    }
    $out = [];
    foreach (preg_split($re, $s, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $t) $out[] = [isset($map[$t]), $map[$t] ?? $t];
    return $out;
}
function php_val($v, $ind = '') {
    if (is_string($v)) return implode(' . ', array_map(fn($t) => $t[0] ? $t[1] : var_export($t[1], true), phone_split($v))) ?: "''";
    if (!is_array($v)) return $v === null ? 'null' : var_export($v, true);
    if (!$v) return '[]';
    $list = array_is_list($v); $in = $ind . '  '; $rows = [];
    foreach ($v as $k => $x) $rows[] = ($list ? '' : var_export($k, true) . ' => ') . php_val($x, $in);
    $flat = '[' . implode(', ', $rows) . ']';
    return strlen($flat) < 100 && !str_contains($flat, "\n") ? $flat : "[\n$in" . implode(",\n$in", $rows) . ",\n$ind]";
}
function html_body($s) {
    if (str_contains($s, '<?')) throw new RuntimeException('PHP tag inside page HTML');
    $h = '';
    foreach (phone_split($s) as [$isConst, $t]) $h .= $isConst ? "<?= $t ?>" : ($h !== '' && str_ends_with($h, '?>') && $t[0] === "\n" ? "\n$t" : $t);
    return $h;
}
function build_page(array $p) {
    $r  = run_tpl($p, true);
    $r['body'] = lf($r['body']);
    $up = str_repeat('../', substr_count(trim($p['url'], '/'), '/') + 1);
    $code  = "require_once __DIR__ . '/{$up}config.php';\nrequire_once __DIR__ . '/{$up}inc/locations.php';\n\$static_page = true;\n";
    foreach ($r['vars'] as $k => $v) $code .= "\$$k = " . php_val($v) . ";\n";
    $code .= '$page_canonical = ' . php_val($p['url']) . ";\n";
    if ($p['engine'] === 'loc') {
        $code .= $p['S']
            ? "// noindex until this page's release date (data/release-schedule.php)\n\$page_robots = loc_is_indexable("
              . implode(', ', array_map('php_val', [$p['S']['slug'], $p['type'], $p['D']['slug'] ?? null, $p['svc']]))
              . ") ? 'index, follow, max-image-preview:large' : 'noindex, follow';\n"
            : "\$page_robots = 'index, follow, max-image-preview:large';\n";
    }
    $code .= '$page_schema = ' . php_val($r['schema']) . ";\n";
    if ($r['ctx']) $code .= '$AREAS = ' . php_val(['ctx' => $r['ctx']]) . ";\n";
    $code .= "include __DIR__ . '/{$up}header.php';\n?>" . (str_starts_with($r['body'], "\n") ? "\n" : '') . html_body($r['body'])
        . "<?php include __DIR__ . '/{$up}footer.php'; ?>\n";
    return "<?php\n// @generated " . md5($code) . " by tools/location-pages/materialize.php\n" . $code;
}
/** missing | stub (old 3-line loader) | generated | edited | hand */
function file_kind($f) {
    if (!is_file($f)) return 'missing';
    $s = str_replace("\r\n", "\n", file_get_contents($f));
    if (preg_match('/^<\?php\n\/\/ @generated ([0-9a-f]{32}) [^\n]*\n/', $s, $m)) return md5(substr($s, strlen($m[0]))) === $m[1] ? 'generated' : 'edited';
    return strlen($s) < 600 && preg_match('#(ambulance|location)\.php\';\s*$#', $s) ? 'stub' : 'hand';
}

// ---------------------------------------------------------------- page list
$pages = [];
$add = function ($engine, $tpl, $type, $url, $S = null, $D = null, $svc = null, $R = null) use (&$pages) {
    $pages[$url] ??= compact('engine', 'tpl', 'type', 'url', 'S', 'D', 'svc', 'R');
};
if (!$only) {
    $add('loc', 'loc-india', 'india', url_india());
    $add('loc', 'loc-dead-body-ambulance', 'dead-body-ambulance', url_dead_body_india());
}
foreach (loc_published_states() as $s) {
    if ($only && !in_array($s['slug'], $only, true)) continue;
    $hubUrl = '/ambulance/' . $s['slug'] . '/';
    if (in_array($s['slug'], ['bihar', 'jharkhand'], true)) $add('aiims', 'aiims-state', 'state', $hubUrl, $s);
    elseif (url_state($s) === $hubUrl) $add('loc', 'loc-state', 'state', $hubUrl, $s);
    foreach (loc_services() as $slug => $_) $add('loc', 'loc-state-service', 'state-service', url_state_service($s, $slug), $s, null, $slug);
    $add('loc', 'loc-state-service', 'state-service', url_dead_body_state($s), $s, null, 'dead-body-ambulance');
    if (in_array($s['slug'], AIIMS_STATES, true)) foreach (aiims_routes_for_state($s['slug']) as $r) $add('aiims', 'aiims-route', 'route', $r['url'], $s, null, null, $r);
    if (loc_single_district($s)) continue;                       // district URLs redirect to the hub
    foreach ($s['districts'] as $d) {
        if (!isset($s['override'][$d['slug']])) $add('loc', 'loc-district', 'district', url_district($s, $d), $s, $d);   // overrides 301 to a hand-built page
        foreach (loc_services() as $slug => $_) $add('loc', 'loc-district-service', 'district-service', url_district_service($s, $d, $slug), $s, $d, $slug);
        $add('loc', 'loc-district-service', 'district-service', url_dead_body_district($s, $d), $s, $d, 'dead-body-ambulance');
    }
}

// ---------------------------------------------------------------- write / check
$n = ['written' => 0, 'unchanged' => 0, 'hand-built, left alone' => 0, 'edited by hand, skipped' => 0, 'missing' => 0, 'out of date' => 0];
$bad = [];
foreach ($pages as $url => $p) {
    $f = $root . $url . 'index.php';
    $kind = file_kind($f);
    if ($kind === 'hand') { $n['hand-built, left alone']++; continue; }
    if ($kind === 'edited' && !$force) { $n['edited by hand, skipped']++; echo "edited: $url\n"; continue; }
    if ($check) {
        if ($kind === 'missing' || $kind === 'stub') { $n['missing']++; $bad[] = "missing $url"; continue; }
        $same = true;
        foreach (['', '2027-05-01'] as $day) {                   // today, and after the last release batch
            putenv($day ? "LOC_TODAY=$day" : 'LOC_TODAY');
            if (lf(run_file($f, $url)) !== lf(run_tpl($p, false))) $same = false;
        }
        putenv('LOC_TODAY');
        if ($same) $n['unchanged']++; else { $n['out of date']++; $bad[] = "differs $url"; }
        continue;
    }
    $new = build_page($p);
    if ($kind === 'generated' && str_replace("\r\n", "\n", file_get_contents($f)) === $new) { $n['unchanged']++; continue; }
    if (!is_dir(dirname($f))) mkdir(dirname($f), 0755, true);
    file_put_contents($f, $new);
    $n['written']++;
}
echo count($pages) . " pages\n";
foreach ($n as $k => $v) if ($v) echo "  $k: $v\n";
foreach (array_slice($bad, 0, 15) as $b) echo "  $b\n";
exit($bad ? 1 : 0);
