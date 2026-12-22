<?php
// Adds block-headquarters towns for districts with a single subdivision (or, like Muzaffarpur, two with the same HQ).
$S = __DIR__;
$ctx = stream_context_create(['http' => ['timeout' => 90, 'header' => "User-Agent: route-distance-check/1.0\r\nAccept-Language: en\r\n"]]);
$get = function ($url) use ($ctx) { usleep(1200000); $r = @file_get_contents($url, false, $ctx); return $r === false ? null : json_decode($r, true); };
$J = json_decode(file_get_contents("$S/measured.json"), true);
$extras = [
    'muzaffarpur' => ['Kanti', 'Sakra', 'Saraiya'],   // Motipur dropped: Nominatim returns Baruraj (Motipur), not Motipur town
    'jehanabad'   => ['Makhdumpur', 'Ghosi', 'Kako'],
    'arwal'       => ['Kurtha', 'Karpi'],
    'lakhisarai'  => ['Barahiya', 'Suryagarha'],
    'sheikhpura'  => ['Barbigha'],
    'jamui'       => ['Jhajha', 'Sikandra', 'Chakai'],
    'kishanganj'  => ['Bahadurganj', 'Thakurganj'],
    'banka'       => ['Amarpur', 'Katoria', 'Belhar', 'Bounsi'],
];
$dist = ['muzaffarpur' => 'Muzaffarpur', 'jehanabad' => 'Jehanabad', 'arwal' => 'Arwal', 'lakhisarai' => 'Lakhisarai', 'sheikhpura' => 'Sheikhpura', 'jamui' => 'Jamui', 'kishanganj' => 'Kishanganj', 'banka' => 'Banka'];
$km = fn($a, $b) => 111.2 * hypot(($a[0] - $b[0]) * cos(deg2rad(26)), $a[1] - $b[1]);
$gcF = "$S/geo-cache-2.json"; $gc = json_decode(file_get_contents($gcF), true);
foreach ($extras as $slug => $list) {
    $hq = [$J['districts'][$slug]['lon'], $J['districts'][$slug]['lat']];
    foreach ($list as $tn) {
        $hit = null;
        if (($gc["town:$slug:$tn"]['src'] ?? '') === 'manual') { $m = $gc["town:$slug:$tn"]; $hit = [$m['lon'], $m['lat'], $m['display'], $km([$m['lon'], $m['lat']], $hq)]; }
        if (!$hit) foreach (["$tn, {$dist[$slug]}, Bihar", "$tn, Bihar"] as $q) {
            $g = $get('https://nominatim.openstreetmap.org/search?format=json&limit=3&countrycodes=in&featureType=settlement&q=' . rawurlencode($q));
            foreach ($g ?? [] as $h) { $d = $km([(float)$h['lon'], (float)$h['lat']], $hq); if ($d <= 60) { $hit = [(float)$h['lon'], (float)$h['lat'], $h['display_name'], $d]; break 2; } }
        }
        if (!$hit) { echo "NOT FOUND $tn ($slug)\n"; continue; }
        $gc["town:$slug:$tn"] = ($gc["town:$slug:$tn"] ?? []) + ['lat' => $hit[1], 'lon' => $hit[0], 'display' => $hit[2], 'src' => 'nominatim'];
        $r1 = $get("https://router.project-osrm.org/route/v1/driving/77.2100,28.5672;{$hit[0]},{$hit[1]}?overview=false");
        $r2 = $get("https://router.project-osrm.org/route/v1/driving/{$hq[0]},{$hq[1]};{$hit[0]},{$hit[1]}?overview=false");
        if (($r1['code'] ?? '') !== 'Ok' || ($r2['code'] ?? '') !== 'Ok') { echo "ROUTE FAIL $tn\n"; continue; }
        $J['districts'][$slug]['towns'][$tn] = ['extra' => true, 'crow_from_hq' => round($hit[3]), 'display' => $hit[2],
            'km' => round($r1['routes'][0]['distance'] / 1000), 'from_hq' => round($r2['routes'][0]['distance'] / 1000)];
        printf("%-12s %-12s %5d km from AIIMS, %3d km from HQ  (%s)\n", $slug, $tn, $J['districts'][$slug]['towns'][$tn]['km'], $J['districts'][$slug]['towns'][$tn]['from_hq'], mb_substr($hit[2], 0, 50));
    }
}
file_put_contents($gcF, json_encode($gc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents("$S/measured.json", json_encode($J, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
