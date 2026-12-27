<?php
/** Alternative routes quoted on the Uttar Pradesh pages (km from AIIMS New Delhi through a waypoint, OSRM). */
$ctx = stream_context_create(['http' => ['timeout' => 60, 'header' => "User-Agent: route-distance-check/1.0\r\n"]]);
$A = [77.2100, 28.5672]; $agra = [77.990, 27.225]; // Agra ring road, start of the Agra–Lucknow Expressway side
$V = ['lucknow via Agra' => [$A, [78.10, 27.17], [80.949, 26.850]], 'varanasi via Lucknow and Purvanchal Exp' => [$A, [81.10, 26.72], [82.30, 26.22], [82.987, 25.318]],
 'gorakhpur via Link Expressway' => [$A, [83.10, 26.17], [83.373, 26.760]], 'padrauna via Gorakhpur and Kasia' => [$A, [83.373, 26.735], [83.917, 26.740], [83.981, 26.902]],
 'ghazipur via Purvanchal Exp' => [$A, [81.10, 26.72], [83.10, 26.02], [83.577, 25.580]], 'jaunpur via Purvanchal Exp' => [$A, [81.10, 26.72], [82.10, 26.32], [82.685, 25.748]],
 'azamgarh via Ganga Exp and Jaunpur' => [$A, [82.685, 25.760], [83.184, 26.068]], 'prayagraj via Agra and Kanpur' => [$A, [78.10, 27.17], [80.30, 26.40], [81.833, 25.448]]];
foreach ($V as $n => $pts) {
    $r = null;
    foreach (['https://router.project-osrm.org', 'https://routing.openstreetmap.de/routed-car'] as $b) { usleep(1100000);
        $r = json_decode(@file_get_contents($b . '/route/v1/driving/' . implode(';', array_map(fn($p) => "$p[0],$p[1]", $pts)) . '?overview=false&steps=true', false, $ctx) ?: '{}', true); if (($r['code'] ?? '') === 'Ok') break; }
    if (($r['code'] ?? '') !== 'Ok') { echo "$n FAIL\n"; continue; }
    $t = []; foreach ($r['routes'][0]['legs'] as $l) foreach ($l['steps'] as $s) { $k = trim($s['name'] . ' ' . ($s['ref'] ?? '')); $t[$k] = ($t[$k] ?? 0) + $s['distance']; }
    echo "$n: " . round($r['routes'][0]['distance'] / 1000) . ' km, ' . round($r['routes'][0]['duration'] / 3600, 1) . ' h | ' . implode(' > ', array_map(fn($k) => $k . ' ' . round($t[$k] / 1000), array_keys(array_filter($t, fn($v) => $v > 12000)))) . "\n";
}
