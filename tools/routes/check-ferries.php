<?php
/**
 * Flags shown distances whose OSRM route uses a ferry (OSRM's car profile treats ferries and some seasonal
 * pontoon crossings as part of the road network; an ambulance cannot rely on them).
 *   php tools/routes/check-ferries.php [state]
 * Checks, for every district page of the state: AIIMS -> HQ, each pickup -> HQ, every measured town (AIIMS -> town
 * and HQ -> town, as the towns table shows them), and each {air:} / {care:} token the page uses.
 * Results are cached in tools/routes/build/ferry-cache.json; delete it to re-check.
 */
$root = dirname(__DIR__, 2);
require $root . '/config.php';
require $root . '/inc/routes.php';
$state = $argv[1] ?? 'bihar';
$GLOBALS['ROUTE_STATE'] = $state;   // place slugs are looked up in this state
$gc = json_decode(file_get_contents(__DIR__ . '/measure/geo-cache-2.json'), true);
$pick = ['aiims' => [77.2100, 28.5672], 'igi' => [77.0868, 28.5562], 'noida' => [77.3260, 28.5708], 'medanta' => [77.0405, 28.4396], 'anand-vihar' => [77.3159, 28.6469]];
$cacheF = __DIR__ . '/build/ferry-cache.json';
$cache = is_file($cacheF) ? json_decode(file_get_contents($cacheF), true) : [];
$ctx = stream_context_create(['http' => ['timeout' => 90, 'header' => "User-Agent: route-distance-check/1.0\r\n"]]);
$route = function ($a, $b) use (&$cache, $ctx, $cacheF) {
    $k = implode(',', $a) . ';' . implode(',', $b);
    if (isset($cache[$k])) return $cache[$k];
    usleep(1200000);
    $r = @file_get_contents("https://router.project-osrm.org/route/v1/driving/$k?overview=false&steps=true", false, $ctx);
    if ($r === false) { sleep(3); $r = @file_get_contents("https://routing.openstreetmap.de/routed-car/route/v1/driving/$k?overview=false&steps=true", false, $ctx); }
    $j = json_decode($r ?: '{}', true);
    if (($j['code'] ?? '') !== 'Ok') return null;
    $ferry = 0;
    foreach ($j['routes'][0]['legs'] as $leg) foreach ($leg['steps'] as $s) if (($s['mode'] ?? '') === 'ferry') $ferry += $s['distance'];
    $cache[$k] = ['km' => round($j['routes'][0]['distance'] / 1000), 'ferry_km' => round($ferry / 1000, 1)];
    file_put_contents($cacheF, json_encode($cache));
    return $cache[$k];
};
$pt = fn($g) => [round($g['lon'], 5), round($g['lat'], 5)];
$bad = 0; $n = 0;
foreach (route_pages() as $slug => $P) {
    if (($P['type'] ?? '') !== 'district' || ($P['state'] ?? '') !== $state) continue;
    $place = $P['place']; $PL = route_place($place); $m = $PL['m'];
    $hq = [round($m['hq_lon'], 5), round($m['hq_lat'], 5)];
    $checks = [];
    foreach ($pick as $pk => $p) $checks["pickup $pk -> HQ"] = [$p, $hq];
    foreach ($m['towns'] ?? [] as $tn => $t) {
        $g = $gc["town:$place:$tn"] ?? null; if (!$g) { echo "  ? no coordinates for town $tn ($place)\n"; continue; }
        $checks["AIIMS -> $tn"] = [$pick['aiims'], $pt($g)];
        $checks["HQ -> $tn"] = [$hq, $pt($g)];
    }
    $src = file_get_contents($root . "/data/routes/pages/$slug.php");
    preg_match_all('/\{(air|care):' . preg_quote($place, '/') . ':([a-z0-9-]+)\}/', $src, $mm, PREG_SET_ORDER);
    foreach ($mm as $x) {
        $g = $gc[($x[1] === 'air' ? 'air:' : 'hosp:') . $x[2]] ?? null; if (!$g) { echo "  ? no coordinates for {$x[1]} {$x[2]}\n"; continue; }
        $checks["{$x[1]} {$x[2]} -> HQ"] = [$pt($g), $hq];
    }
    foreach ($checks as $label => [$a, $b]) {
        $r = $route($a, $b); $n++;
        if (!$r) { echo "  ! $slug: $label: route failed\n"; continue; }
        if ($r['ferry_km'] > 0) { $bad++; echo "  FERRY $slug: $label = {$r['km']} km incl. {$r['ferry_km']} km ferry\n"; }
    }
    echo "checked $slug (" . count($checks) . ")\n";
}
echo "\n$n route(s) checked, $bad use a ferry\n";
exit($bad ? 1 : 0);
