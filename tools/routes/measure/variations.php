<?php
// Route variations from AIIMS New Delhi via fixed waypoints (OSRM), using the corrected HQ coordinates.
$S = __DIR__;
$ctx = stream_context_create(['http' => ['timeout' => 120, 'header' => "User-Agent: route-distance-check/1.0\r\n"]]);
$get = function ($url) use ($ctx) { usleep(1500000); $r = @file_get_contents($url, false, $ctx); return $r === false ? null : json_decode($r, true); };
$g = json_decode(file_get_contents("$S/geo-cache.json"), true);
$P = fn($slug) => [$g[$slug]['lon'], $g[$slug]['lat']];
$O = [77.2100, 28.5672];
$W = ['agra' => [78.0081, 27.1767], 'varanasi' => [82.9739, 25.3176], 'mohania' => [83.6150, 25.1700], 'arrah' => $P('bhojpur'),
      'patna' => $P('patna'), 'munger' => [86.4730, 25.3750], 'lakhisarai' => $P('lakhisarai'), 'naugachhia' => [87.0970, 25.3890],
      'kursela' => [87.2330, 25.4500], 'purnia' => $P('purnia'), 'bhagalpur' => $P('bhagalpur'), 'gaya' => $P('gaya')];
$v = [
    'patna_via_agra'        => [$O, $W['agra'], $W['patna']],
    'patna_via_nh19'        => [$O, $W['varanasi'], $W['mohania'], $W['arrah'], $W['patna']],
    'gaya_via_agra'         => [$O, $W['agra'], $W['gaya']],
    'bhagalpur_south_bank'  => [$O, $W['patna'], $W['lakhisarai'], $W['munger'], $W['bhagalpur']],
    'bhagalpur_vikramshila' => [$O, $W['naugachhia'], $W['bhagalpur']],
    'bhagalpur_fastest'     => [$O, $W['bhagalpur']],
    'purnia_via_patna'      => [$O, $W['patna'], $W['kursela'], $W['purnia']],
    'purnia_fastest'        => [$O, $W['purnia']],
];
$out = [];
foreach ($v as $k => $pts) {
    $r = $get('https://router.project-osrm.org/route/v1/driving/' . implode(';', array_map(fn($p) => $p[0] . ',' . $p[1], $pts)) . '?overview=false&steps=true');
    if (($r['code'] ?? '') !== 'Ok') { echo "$k FAIL\n"; continue; }
    $names = [];
    foreach ($r['routes'][0]['legs'] as $leg) foreach ($leg['steps'] as $st) { $n = $st['name'] ?? ''; if (stripos($n, 'setu') !== false || stripos($n, 'bridge') !== false) $names[$n] = true; }
    $out[$k] = round($r['routes'][0]['distance'] / 1000);
    printf("%-24s %5d km   bridges named on route: %s\n", $k, $out[$k], implode(', ', array_keys($names)) ?: '-');
}
file_put_contents("$S/variations.json", json_encode($out, JSON_PRETTY_PRINT));
