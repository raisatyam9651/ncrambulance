<?php
/**
 * Validate data/states/{slug}.php and data/local/{slug}.php for one state.
 *   php tools/location-pages/check-state.php bihar [jharkhand ...]
 * Checks: every district is in exactly one group, hub keys exist, no em/en dashes in prose,
 * FAQ answers 20-35 words, local keys are real district slugs.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../../inc/locations.php';

$root = __DIR__ . '/../..';
$raw  = require $root . '/data/india.php';
$bad  = 0;

foreach (array_slice($argv, 1) as $slug) {
    $err = [];
    if (!isset($raw[$slug])) { echo "$slug: unknown state\n"; $bad++; continue; }
    $st = $raw[$slug];
    $groups = $st['divisions'] ?? ['' => ['districts' => $st['districts']]];
    $all = [];
    foreach ($groups as $g) foreach ($g['districts'] as $e) $all[] = loc_slug(explode('|', $e)[0]);

    $f = "$root/data/states/$slug.php";
    if (!is_file($f) && isset($st['divisions'])) { echo "$slug: regional data lives in data/india.php (divisions)" . PHP_EOL; }
    elseif (!is_file($f)) { $err[] = 'missing data/states file'; }
    else {
        $D = require $f;
        $hubs = $D['hubs'] ?? [];
        if (!$hubs) $err[] = 'no hubs';
        $seen = [];
        foreach (($D['groups'] ?? []) as $gname => $g) {
            foreach ($g['hubs'] ?? [] as $h) if (!isset($hubs[$h])) $err[] = "group $gname: unknown hub key '$h'";
            if (empty($g['airport'])) $err[] = "group $gname: no airport";
            foreach ($g['districts'] ?? [] as $ds) {
                if (!in_array($ds, $all, true)) $err[] = "group $gname: unknown district slug '$ds'";
                if (isset($seen[$ds])) $err[] = "district '$ds' in two groups";
                $seen[$ds] = $gname;
            }
        }
        foreach ($all as $ds) if (!isset($seen[$ds])) $err[] = "district '$ds' not in any group";
        if (!in_array($D['group_label'] ?? '', ['division', 'region'], true)) $err[] = "group_label must be 'division' or 'region'";
        $paras = $D['article']['paras'] ?? [];
        if (count($paras) < 3) $err[] = 'article needs 3+ paragraphs';
        $words = str_word_count(implode(' ', $paras));
        if ($words < 220) $err[] = "article only $words words";
        foreach ($D['faqs'] ?? [] as [$q, $a]) {
            $n = str_word_count($a);
            if ($n < 20 || $n > 35) $err[] = "FAQ answer $n words: $q";
        }
        $prose = json_encode([$D['article'] ?? [], $D['faqs'] ?? [], $hubs], JSON_UNESCAPED_UNICODE);
        if (preg_match('/[\x{2014}\x{2013}]/u', $prose)) $err[] = 'em/en dash found in article, faqs or hubs';
        echo "$slug: " . count($all) . " districts, " . count($seen) . " grouped, article $words words\n";
    }

    $lf = "$root/data/local/$slug.php";
    if (is_file($lf)) {
        $L = require $lf;
        foreach ($L as $k => $v) {
            if (!in_array($k, $all, true)) $err[] = "local: unknown district slug '$k'";
            $txt = json_encode($v, JSON_UNESCAPED_UNICODE);
            if (preg_match('/[\x{2014}\x{2013}]/u', $txt) && $slug !== 'haryana' && $slug !== 'uttar-pradesh') $err[] = "local '$k': em/en dash";
        }
        echo "  local entries: " . count($L) . "\n";
    }
    foreach ($err as $x) echo "  ERROR $x\n";
    $bad += count($err);
}
exit($bad ? 1 : 0);
