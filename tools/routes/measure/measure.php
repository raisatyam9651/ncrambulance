<?php
/**
 * Bihar distance measurement (OSRM + Nominatim), kept for re-runs. Order:
 *   php tools/routes/measure/measure.php      HQ routes, pickups, towns, airports, hospitals -> measured.json (here)
 *   php tools/routes/measure/extras.php       block towns for single-subdivision districts -> measured.json
 *   php tools/routes/measure/variations.php   alternative routes via fixed waypoints -> variations.json
 *   php tools/routes/import-measured.php tools/routes/measure/measured.json   -> data/routes/destinations/bihar-measured.php
 * geo-cache.json holds the corrected district HQ town centres (Nominatim often returns district centroids, 5-26 km off);
 * geo-cache-2.json holds airports, hospitals and towns; entries with src "manual" were checked by hand and are kept.
 * Then update km in data/routes/destinations/bihar.php and the variations block from these files.
 */
// District-page measurements: OSRM (router.project-osrm.org, fallback routing.openstreetmap.de) + Nominatim.
// Polite: >= 1.1 s between calls. Output: measured.json next to this file.
$S = __DIR__;
$ctx = stream_context_create(['http' => ['timeout' => 120, 'header' => "User-Agent: route-distance-check/1.0\r\nAccept-Language: en\r\n"]]);
$get = function ($url) use ($ctx) { usleep(1150000); $r = @file_get_contents($url, false, $ctx); return $r === false ? null : json_decode($r, true); };
$osrm = function ($path) use ($get) {
    foreach (['https://router.project-osrm.org', 'https://routing.openstreetmap.de/routed-car'] as $base) {
        $r = $get($base . $path);
        if ($r && ($r['code'] ?? '') === 'Ok') return $r;
        fwrite(STDERR, "  osrm fail on $base\n");
    }
    return null;
};
$hav = function ($a, $b) { $R = 6371; $dl = deg2rad($b[1] - $a[1]); $dp = deg2rad($b[0] - $a[0]);
    $x = sin($dl / 2) ** 2 + cos(deg2rad($a[1])) * cos(deg2rad($b[1])) * sin($dp / 2) ** 2; return 2 * $R * asin(sqrt($x)); };

$geo = json_decode(file_get_contents("$S/geo-cache.json"), true);            // district HQs (lat, lon)
$gcF = "$S/geo-cache-2.json";
$gc = is_file($gcF) ? json_decode(file_get_contents($gcF), true) : [];
$geocode = function ($key, $q, $fallback = null) use (&$gc, $gcF, $get) {
    if (isset($gc[$key])) return $gc[$key];
    $g = $get('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=in' . (strpos($key, 'town:') === 0 ? '&featureType=settlement' : '') . '&q=' . rawurlencode($q));
    if ($g) $gc[$key] = ['lat' => (float)$g[0]['lat'], 'lon' => (float)$g[0]['lon'], 'display' => $g[0]['display_name'], 'src' => 'nominatim'];
    elseif ($fallback) $gc[$key] = ['lat' => $fallback[0], 'lon' => $fallback[1], 'display' => "manual: $q", 'src' => 'manual'];
    else { fwrite(STDERR, "GEOCODE FAIL $key ($q)\n"); return null; }
    file_put_contents($gcF, json_encode($gc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return $gc[$key];
};

$hqName = ['patna'=>'Patna','gaya'=>'Gaya','nalanda'=>'Bihar Sharif','bhojpur'=>'Arrah','buxar'=>'Buxar','rohtas'=>'Sasaram','kaimur'=>'Bhabua',
 'jehanabad'=>'Jehanabad','arwal'=>'Arwal','nawada'=>'Nawada','aurangabad'=>'Aurangabad','muzaffarpur'=>'Muzaffarpur','vaishali'=>'Hajipur',
 'sitamarhi'=>'Sitamarhi','sheohar'=>'Sheohar','east-champaran'=>'Motihari','west-champaran'=>'Bettiah','saran'=>'Chhapra','siwan'=>'Siwan',
 'gopalganj'=>'Gopalganj','darbhanga'=>'Darbhanga','madhubani'=>'Madhubani','samastipur'=>'Samastipur','begusarai'=>'Begusarai',
 'khagaria'=>'Khagaria','purnia'=>'Purnia','katihar'=>'Katihar','araria'=>'Araria','kishanganj'=>'Kishanganj','supaul'=>'Supaul',
 'madhepura'=>'Madhepura','saharsa'=>'Saharsa','bhagalpur'=>'Bhagalpur','banka'=>'Banka','munger'=>'Munger','lakhisarai'=>'Lakhisarai',
 'sheikhpura'=>'Sheikhpura','jamui'=>'Jamui'];
$distName = ['east-champaran' => 'Purba Champaran', 'west-champaran' => 'Pashchim Champaran'];

// Subdivision HQ towns other than the district HQ, plus a few large towns families ask about.
$towns = [
 'patna' => ['Danapur', 'Barh', 'Masaurhi', 'Paliganj', '+Bihta', '+Mokama'],
 'nalanda' => ['Hilsa', 'Rajgir'], 'bhojpur' => ['Jagdishpur', 'Piro'], 'buxar' => ['Dumraon'], 'rohtas' => ['Dehri-on-Sone', 'Bikramganj'],
 'kaimur' => ['Mohania'], 'gaya' => ['Sherghati', 'Tekari', 'Neemchak Bathani', '+Bodh Gaya'], 'nawada' => ['Rajauli'], 'aurangabad' => ['Daudnagar'],
 'east-champaran' => ['Raxaul', 'Areraj', 'Pakaridayal', 'Chakia', 'Dhaka'], 'west-champaran' => ['Bagaha', 'Narkatiaganj'],
 'sitamarhi' => ['Belsand', 'Pupri'], 'vaishali' => ['Mahua', 'Mahnar'], 'saran' => ['Marhaura', 'Sonepur'], 'siwan' => ['Maharajganj'],
 'gopalganj' => ['Hathua'], 'darbhanga' => ['Benipur', 'Biraul'], 'madhubani' => ['Jhanjharpur', 'Benipatti', 'Jainagar', 'Phulparas'],
 'samastipur' => ['Dalsinghsarai', 'Rosera', 'Shahpur Patori'], 'begusarai' => ['Balia', 'Bakhri', 'Manjhaul', 'Teghra', '+Barauni'],
 'khagaria' => ['Gogri'], 'munger' => ['Haveli Kharagpur', 'Tarapur', '+Jamalpur'], 'purnia' => ['Banmankhi', 'Baisi', 'Dhamdaha'],
 'katihar' => ['Barsoi', 'Manihari'], 'araria' => ['Forbesganj', '+Jogbani'], 'supaul' => ['Birpur', 'Nirmali', 'Triveniganj'],
 'madhepura' => ['Udakishunganj'], 'saharsa' => ['Simri Bakhtiyarpur'], 'bhagalpur' => ['Kahalgaon', 'Naugachhia', '+Sultanganj'],
];
$pickups = ['aiims' => [77.2100, 28.5672], 'igi' => [77.0868, 28.5562], 'noida' => [77.3260, 28.5708], 'medanta' => [77.0405, 28.4396], 'anand-vihar' => [77.3159, 28.6469]];
$airports = [ // key => [query, fallback lat, lon]
 'pat' => ['Jay Prakash Narayan Airport, Patna', 25.5913, 85.0880], 'gay' => ['Gaya Airport', 24.7443, 84.9512], 'dbr' => ['Darbhanga Airport', 26.1928, 85.9171],
 'pxn' => ['Purnea Airport', 25.7596, 87.4106], 'ixb' => ['Bagdogra Airport', 26.6812, 88.3286], 'gop' => ['Gorakhpur Airport', 26.7397, 83.4497],
 'vns' => ['Lal Bahadur Shastri International Airport, Varanasi', 25.4524, 82.8593], 'dgh' => ['Deoghar Airport', 24.4469, 86.7058],
];
$hosp = [ // key => [query, fallback lat, lon]
 'aiims-patna' => ['AIIMS Patna, Phulwari Sharif', 25.5584, 85.0468], 'igims' => ['Indira Gandhi Institute of Medical Sciences, Patna', 25.6108, 85.0866],
 'pmch' => ['Patna Medical College and Hospital', 25.6198, 85.1590], 'skmch' => ['Sri Krishna Medical College and Hospital, Muzaffarpur', 26.1065, 85.4085],
 'dmch' => ['Darbhanga Medical College and Hospital', 26.1500, 85.9020], 'anmmch' => ['Anugrah Narayan Magadh Medical College, Gaya', 24.7480, 84.9700],
 'jlnmch' => ['Jawaharlal Nehru Medical College and Hospital, Bhagalpur', 25.2580, 87.0210], 'gmch-purnia' => ['Government Medical College, Purnia', 25.7790, 87.4740],
 'vims' => ['Vardhman Institute of Medical Sciences, Pawapuri', 25.0920, 85.5420], 'gmc-bettiah' => ['Government Medical College, Bettiah', 26.8010, 84.5070],
 'jnktmch' => ['Jan Nayak Karpoori Thakur Medical College, Madhepura', 25.9390, 86.7920], 'ims-bhu' => ['Sir Sunderlal Hospital, Banaras Hindu University', 25.2770, 82.9990],
 'nbmch' => ['North Bengal Medical College and Hospital', 26.6900, 88.3770],
];

$out = ['measured' => date('Y-m-d'), 'districts' => [], 'airports' => [], 'hospitals' => []];

// 1. Geometry AIIMS -> HQ (for maps) and fastest distance
foreach ($hqName as $slug => $n) {
    $c = $geo[$slug];
    $r = $osrm("/route/v1/driving/77.2100,28.5672;{$c['lon']},{$c['lat']}?overview=simplified&geometries=geojson&steps=true");
    if (!$r) { fwrite(STDERR, "ROUTE FAIL $slug\n"); continue; }
    $out['districts'][$slug] = ['hq' => $n, 'lat' => $c['lat'], 'lon' => $c['lon'], 'km' => round($r['routes'][0]['distance'] / 1000),
        'order' => (function ($steps) { $tot = []; foreach ($steps as $st) { $k = trim(($st['ref'] ?? '') !== '' ? $st['ref'] : ($st['name'] ?? '')); if ($k !== '') $tot[$k] = ($tot[$k] ?? 0) + $st['distance']; } $o = []; foreach ($steps as $st) { $k = trim(($st['ref'] ?? '') !== '' ? $st['ref'] : ($st['name'] ?? '')); if ($k !== '' && ($tot[$k] ?? 0) >= 25000 && !in_array($k, $o, true)) $o[] = $k; } return $o; })($r['routes'][0]['legs'][0]['steps']),
        'geom' => array_map(fn($p) => [round($p[0], 4), round($p[1], 4)], $r['routes'][0]['geometry']['coordinates'])];
    fwrite(STDERR, "geom $slug {$out['districts'][$slug]['km']} km, " . count($out['districts'][$slug]['geom']) . " pts\n");
}
file_put_contents("$S/measured.json", json_encode($out, JSON_UNESCAPED_UNICODE));

// 2. Table helper: sources x destinations, distances in km
$table = function (array $src, array $dst) use ($osrm) {
    $coords = array_merge(array_values($src), array_values($dst));
    $path = '/table/v1/driving/' . implode(';', array_map(fn($p) => $p[0] . ',' . $p[1], $coords))
        . '?annotations=distance&sources=' . implode(';', range(0, count($src) - 1))
        . '&destinations=' . implode(';', range(count($src), count($coords) - 1));
    $r = $osrm($path);
    if (!$r) return null;
    $res = []; $sk = array_keys($src); $dk = array_keys($dst);
    foreach ($r['distances'] as $i => $row) foreach ($row as $j => $m) $res[$sk[$i]][$dk[$j]] = $m === null ? null : round($m / 1000);
    return $res;
};
$hqPts = []; foreach ($hqName as $slug => $n) $hqPts[$slug] = [$geo[$slug]['lon'], $geo[$slug]['lat']];

// 3. Pickups x HQs
$t = $table($pickups, $hqPts);
foreach ($t ?? [] as $pk => $row) foreach ($row as $slug => $km) $out['districts'][$slug]['pickups'][$pk] = $km;
fwrite(STDERR, "pickup table " . ($t ? 'ok' : 'FAIL') . "\n");

// 4. Towns: geocode, sanity-check against HQ, then AIIMS -> towns and HQ -> town
$townPts = [];
foreach ($towns as $slug => $list) foreach ($list as $tn) {
    $extra = $tn[0] === '+'; $tn = ltrim($tn, '+');
    $dn = $distName[$slug] ?? ($slug === 'nalanda' ? 'Nalanda' : ucwords(str_replace('-', ' ', $slug)));
    $alt = ['Neemchak Bathani' => 'Nimchak Bathani', 'Pakaridayal' => 'Pakri Dayal', 'Haveli Kharagpur' => 'Kharagpur', 'Udakishunganj' => 'Udakishanganj', 'Dehri-on-Sone' => 'Dehri', 'Jainagar' => 'Jaynagar', 'Naugachhia' => 'Naugachia'];
    $g = null;
    foreach ([($alt[$tn] ?? $tn) . ", $dn, Bihar", ($alt[$tn] ?? $tn) . ", Bihar"] as $q) {
        if (($gc["town:$slug:$tn"]['src'] ?? '') === 'manual') { $g = $gc["town:$slug:$tn"]; break; } // hand-checked point (Overpass or a named landmark): keep
        unset($gc["town:$slug:$tn"]);
        $g = $geocode("town:$slug:$tn", $q);
        if ($g && $hav([$g['lon'], $g['lat']], $hqPts[$slug]) <= 100) break;
        $g = null;
    }
    if (!$g) { fwrite(STDERR, "TOWN NOT FOUND $tn ($slug)\n"); continue; }
    $d = $hav([$g['lon'], $g['lat']], $hqPts[$slug]);
    if ($d > 95) fwrite(STDERR, "SUSPECT $tn ($slug): {$g['display']} is " . round($d) . " km from HQ\n");
    $townPts["$slug|$tn"] = [$g['lon'], $g['lat']];
    $out['districts'][$slug]['towns'][$tn] = ['extra' => $extra, 'crow_from_hq' => round($d), 'display' => $g['display']];
}
$t = $table(['aiims' => $pickups['aiims']], $townPts);
foreach ($t['aiims'] ?? [] as $k => $km) { [$slug, $tn] = explode('|', $k); $out['districts'][$slug]['towns'][$tn]['km'] = $km; }
fwrite(STDERR, "town table " . ($t ? 'ok' : 'FAIL') . "\n");
// HQ -> its own towns (one small table per district)
foreach ($towns as $slug => $list) {
    $dst = []; foreach ($townPts as $k => $p) if (strpos($k, "$slug|") === 0) $dst[$k] = $p;
    if (!$dst) continue;
    $t = $table([$slug => $hqPts[$slug]], $dst);
    foreach ($t[$slug] ?? [] as $k => $km) { [, $tn] = explode('|', $k); $out['districts'][$slug]['towns'][$tn]['from_hq'] = $km; }
}
file_put_contents("$S/measured.json", json_encode($out, JSON_UNESCAPED_UNICODE));

// 5. Airports and hospitals -> HQs
$ap = []; foreach ($airports as $k => [$q, $la, $lo]) { $g = $geocode("air:$k", $q, [$la, $lo]); $ap[$k] = [$g['lon'], $g['lat']]; $out['airports'][$k] = $g; }
$t = $table($ap, $hqPts);
foreach ($t ?? [] as $k => $row) foreach ($row as $slug => $km) $out['districts'][$slug]['air'][$k] = $km;
fwrite(STDERR, "airport table " . ($t ? 'ok' : 'FAIL') . "\n");
$hp = []; foreach ($hosp as $k => [$q, $la, $lo]) { $g = $geocode("hosp:$k", $q, [$la, $lo]); $hp[$k] = [$g['lon'], $g['lat']]; $out['hospitals'][$k] = $g; }
$t = $table($hp, $hqPts);
foreach ($t ?? [] as $k => $row) foreach ($row as $slug => $km) $out['districts'][$slug]['care'][$k] = $km;
fwrite(STDERR, "hospital table " . ($t ? 'ok' : 'FAIL') . "\n");

file_put_contents("$S/measured.json", json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "done\n";
