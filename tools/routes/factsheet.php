<?php
/**
 * Prints the measured facts for each place of a destination state, for writing district pages.
 *   php tools/routes/factsheet.php bihar [place ...]
 * Every number a page shows must come from here (through the text tokens), never typed in by hand.
 */
$root = dirname(__DIR__, 2);
require $root . '/config.php';
require $root . '/inc/routes.php';
$state = $argv[1] ?? 'bihar';
$only = array_slice($argv, 2);
$D = route_dest($state);
$G = json_decode(@file_get_contents("$root/data/routes/geometry/$state-routes.json"), true)['routes'] ?? [];
foreach ($D['places'] as $slug => $p) {
    if ($only && !in_array($slug, $only, true)) continue;
    $m = $p['m'] ?? [];
    echo "== $slug: {$p['name']} (HQ {$p['hq']}, {$p['division']} division)  page={$p['page']}  corridor={$p['corridor']}\n";
    echo "   AIIMS->HQ {$p['km']} km = " . route_km($p['km']) . ", plan for " . route_hours($p['km']) . "\n";
    echo "   pickups: " . implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($m['pickups'] ?? []), $m['pickups'] ?? [])) . "\n";
    $t = $m['towns'] ?? []; uasort($t, fn($a, $b) => $a['km'] <=> $b['km']);
    echo "   towns (AIIMS km / from HQ km): " . implode('; ', array_map(fn($k, $v) => "$k {$v['km']}/{$v['from_hq']}" . ($v['extra'] ? '*' : ''), array_keys($t), $t)) . "\n";
    $air = $m['air'] ?? []; asort($air);
    echo "   airports->HQ: " . implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($air), $air)) . "\n";
    $care = $m['care'] ?? []; asort($care);
    echo "   hospitals->HQ: " . implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($care), $care)) . "\n";
}
