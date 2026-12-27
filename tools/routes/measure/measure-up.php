<?php
/**
 * Uttar Pradesh distance measurement (OSRM + Nominatim). Same method as measure.php for Bihar.
 *   php tools/routes/measure/measure-up.php        -> measured-up.json (re-runs reuse geo-cache-2.json)
 *   php tools/routes/import-measured.php tools/routes/measure/measured-up.json uttar-pradesh
 * Every geocoded point is compared with a reference point (district HQ, airport, hospital) or with its district
 * HQ (towns); anything further off than expected is printed as SUSPECT and must be checked by hand.
 */
$S = __DIR__;
$ctx = stream_context_create(['http' => ['timeout' => 60, 'header' => "User-Agent: route-distance-check/1.0\r\nAccept-Language: en\r\n"]]);
$last = [];
$get = function ($url) use ($ctx, &$last) {               // at most one call a second per server
    $h = parse_url($url, PHP_URL_HOST); $wait = 1.1 - (microtime(true) - ($last[$h] ?? 0));
    if ($wait > 0) usleep((int)($wait * 1e6));
    $r = @file_get_contents($url, false, $ctx); $last[$h] = microtime(true);
    return $r === false ? null : json_decode($r, true);
};
$osrm = function ($path) use ($get) {
    foreach (['https://router.project-osrm.org', 'https://routing.openstreetmap.de/routed-car'] as $b) { $r = $get($b . $path); if (($r['code'] ?? '') === 'Ok') return $r; }
    return null;
};
$hav = function ($a, $b) { $dl = deg2rad($b[1] - $a[1]); $dp = deg2rad($b[0] - $a[0]); $x = sin($dl / 2) ** 2 + cos(deg2rad($a[1])) * cos(deg2rad($b[1])) * sin($dp / 2) ** 2; return 12742 * asin(sqrt($x)); };
$gcF = "$S/geo-cache-2.json"; $gc = json_decode(file_get_contents($gcF), true);
$save = function () use (&$gc, $gcF) { file_put_contents($gcF, json_encode($gc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); };
/** Nearest of the first 5 hits to $ref ([lon, lat]) within $max km. */
$geocode = function ($key, array $qs, $ref, $max, $settle) use (&$gc, $get, $hav, $save) {
    if (isset($gc[$key])) return $gc[$key];
    foreach ($qs as $q) {
        $best = null;
        foreach ($get('https://nominatim.openstreetmap.org/search?format=json&limit=5&countrycodes=in' . ($settle ? '&featureType=settlement' : '') . '&q=' . rawurlencode($q)) ?? [] as $g) {
            $d = $hav([(float)$g['lon'], (float)$g['lat']], $ref);
            if ($d <= $max && (!$best || $d < $best[0])) $best = [$d, $g];
        }
        if ($best) { $gc[$key] = ['lat' => (float)$best[1]['lat'], 'lon' => (float)$best[1]['lon'], 'display' => $best[1]['display_name'], 'src' => 'nominatim']; $save(); return $gc[$key]; }
    }
    return null;
};
// slug => [HQ town, reference lat, lon]
$hq = ['lucknow'=>['Lucknow',26.850,80.949],'varanasi'=>['Varanasi',25.318,82.987],'gorakhpur'=>['Gorakhpur',26.760,83.373],'prayagraj'=>['Prayagraj',25.448,81.833],
 'azamgarh'=>['Azamgarh',26.068,83.184],'ballia'=>['Ballia',25.760,84.147],'deoria'=>['Deoria',26.504,83.780],'kushinagar'=>['Padrauna',26.902,83.981],
 'basti'=>['Basti',26.796,82.733],'jaunpur'=>['Jaunpur',25.748,82.685],'ghazipur'=>['Ghazipur',25.580,83.577],'mau'=>['Mau',25.942,83.561],
 'sant-kabir-nagar'=>['Khalilabad',26.777,83.072],'siddharthnagar'=>['Naugarh',27.298,83.093],'maharajganj'=>['Maharajganj',27.144,83.562],
 'ambedkar-nagar'=>['Akbarpur',26.435,82.540],'ayodhya'=>['Ayodhya',26.785,82.170],'sultanpur'=>['Sultanpur',26.264,82.073],'amethi'=>['Gauriganj',26.206,81.687],
 'raebareli'=>['Raebareli',26.230,81.240],'pratapgarh'=>['Pratapgarh',25.897,81.945],'kaushambi'=>['Manjhanpur',25.530,81.375],'fatehpur'=>['Fatehpur',25.930,80.813],
 'kanpur-nagar'=>['Kanpur',26.460,80.332],'gonda'=>['Gonda',27.133,81.962],'balrampur'=>['Balrampur',27.430,82.180],'bahraich'=>['Bahraich',27.574,81.596],
 'shravasti'=>['Bhinga',27.703,81.934],'barabanki'=>['Barabanki',26.938,81.190],'sitapur'=>['Sitapur',27.567,80.682],'hardoi'=>['Hardoi',27.395,80.131],
 'lakhimpur-kheri'=>['Lakhimpur',27.947,80.779],'unnao'=>['Unnao',26.547,80.488],'chandauli'=>['Chandauli',25.260,83.268],'bhadohi'=>['Gyanpur',25.330,82.466],
 'mirzapur'=>['Mirzapur',25.146,82.569],'sonbhadra'=>['Robertsganj',24.690,83.065],'banda'=>['Banda',25.476,80.335],'chitrakoot'=>['Karwi',25.210,80.915],'jhansi'=>['Jhansi',25.448,78.568]];
$towns = ['lucknow'=>['Malihabad','Mohanlalganj','Bakshi Ka Talab','Kakori'],'varanasi'=>['Pindra','Ramnagar','Rajatalab'],
 'gorakhpur'=>['Bansgaon','Sahjanwa','Chauri Chaura','Gola Bazar','Campierganj','Barhalganj'],'prayagraj'=>['Phulpur','Handia','Soraon','Meja','Koraon','Shankargarh'],
 'azamgarh'=>['Mubarakpur','Phulpur','Lalganj','Mehnagar','Atraulia','Jiyanpur'],'ballia'=>['Rasra','Bansdih','Belthara Road','Sikanderpur','Bairia'],
 'deoria'=>['Salempur','Rudrapur','Barhaj','Bhatpar Rani','Lar'],'kushinagar'=>['Kasia','Hata','Tamkuhi Raj','Khadda','Kaptanganj'],
 'basti'=>['Harraiya','Rudhauli','Bhanpur','Kaptanganj'],'jaunpur'=>['Shahganj','Machhlishahr','Mariahu','Kerakat','Badlapur'],
 'ghazipur'=>['Mohammadabad','Saidpur','Zamania','Jakhania','Dildarnagar'],'mau'=>['Ghosi','Madhuban','Muhammadabad Gohna','Kopaganj']];
$alt = ['Hata'=>'Hata','Gola Bazar'=>'Gola','Belthara Road'=>'Belthara','Tamkuhi Raj'=>'Tamkuhi','Mohammadabad'=>'Yusufpur Mohammadabad','Harraiya'=>'Haraiya','Zamania'=>'Zamaniya','Barhalganj'=>'Badhalganj','Sikanderpur'=>'Sikandarpur','Bairia'=>'Bairiya','Mariahu'=>'Mariyahu','Rajatalab'=>'Raja Talab','Jakhania'=>'Jakhanian','Mehnagar'=>'Mehanagar','Khadda'=>'Khadda Bazar','Machhlishahr'=>'Machhali Shahar','Jiyanpur'=>'Jianpur','Muhammadabad Gohna'=>'Muhammadabad','Sahjanwa'=>'Sahjanwan','Campierganj'=>'Campiarganj'];
$pickups = ['aiims' => [77.2100, 28.5672], 'igi' => [77.0868, 28.5562], 'noida' => [77.3260, 28.5708], 'medanta' => [77.0405, 28.4396], 'anand-vihar' => [77.3159, 28.6469]];
$air = ['lko'=>['Chaudhary Charan Singh International Airport, Lucknow',26.7606,80.8893],'vns'=>['Lal Bahadur Shastri International Airport, Varanasi',25.4524,82.8593],
 'gop'=>['Gorakhpur Airport',26.7397,83.4497],'ixd'=>['Prayagraj Airport',25.4401,81.7340],'ayj'=>['Maharishi Valmiki International Airport',26.7510,82.1540],
 'azh'=>['Azamgarh Airport',26.1570,83.1140],'kbk'=>['Kushinagar International Airport',26.7760,83.8880]];
$care = ['kgmu'=>['King George\'s Medical University, Lucknow',26.8690,80.9160],'sgpgi'=>['Sanjay Gandhi Postgraduate Institute of Medical Sciences, Lucknow',26.7440,80.9460],
'ims-bhu'=>['Sir Sunderlal Hospital, Banaras Hindu University',25.2770,82.9990],
 'brd'=>['BRD Medical College, Gorakhpur',26.8127,83.4010],'aiims-gkp'=>['AIIMS Gorakhpur',26.7460,83.4210],'srn'=>['Swaroop Rani Nehru Hospital, Prayagraj',25.4480,81.8490],
 'gmc-azamgarh'=>['Government Medical College, Azamgarh',26.0000,83.2600]];

$out = ['measured' => date('Y-m-d'), 'state' => 'uttar-pradesh', 'districts' => []]; $pt = [];
foreach ($hq as $s => [$n, $la, $lo]) {
    $g = $geocode("hq:$s", ["$n, Uttar Pradesh"], [$lo, $la], 6, true);
    if (!$g) { echo "SUSPECT hq $s: no settlement within 6 km of the reference, reference used\n"; $g = $gc["hq:$s"] = ['lat' => $la, 'lon' => $lo, 'display' => "manual: $n", 'src' => 'manual']; $save(); }
    $pt[$s] = [round($g['lon'], 5), round($g['lat'], 5)];
}
foreach ($hq as $s => [$n]) {
    [$lo, $la] = $pt[$s];
    $r = $osrm("/route/v1/driving/77.2100,28.5672;$lo,$la?overview=simplified&geometries=geojson&steps=true");
    if (!$r) { echo "ROUTE FAIL $s\n"; continue; }
    $tot = []; $ord = []; $ferry = 0;
    foreach ($r['routes'][0]['legs'][0]['steps'] as $st) { $k = trim(($st['name'] ?? '') . ' ' . (($st['ref'] ?? '') ? "({$st['ref']})" : '')); if ($st['mode'] === 'ferry') $ferry++; if ($k !== '') { $tot[$k] = ($tot[$k] ?? 0) + $st['distance']; if (!in_array($k, $ord, true)) $ord[] = $k; } }
    $out['districts'][$s] = ['hq' => $n, 'lat' => $la, 'lon' => $lo, 'km' => round($r['routes'][0]['distance'] / 1000), 'geom' => $r['routes'][0]['geometry']['coordinates']];
    echo "$s {$out['districts'][$s]['km']} km" . ($ferry ? ' FERRY' : '') . ' | ' . implode(' > ', array_map(fn($k) => $k . ' ' . round($tot[$k] / 1000), array_filter($ord, fn($k) => $tot[$k] > 12000))) . "\n";
}
$table = function (array $src, array $dst) use ($osrm) {
    $c = array_merge(array_values($src), array_values($dst)); $a = count($src);
    $r = $osrm('/table/v1/driving/' . implode(';', array_map(fn($p) => "$p[0],$p[1]", $c)) . '?annotations=distance&sources=' . implode(';', range(0, $a - 1)) . '&destinations=' . implode(';', range($a, count($c) - 1)));
    $o = []; foreach ($r['distances'] ?? [] as $i => $row) foreach ($row as $j => $m) $o[array_keys($src)[$i]][array_keys($dst)[$j]] = $m === null ? null : round($m / 1000);
    if (!$o) echo "TABLE FAIL\n"; return $o;
};
foreach ($table($pickups, $pt) as $k => $row) foreach ($row as $s => $km) $out['districts'][$s]['pickups'][$k] = $km;
foreach ($towns as $s => $list) {
    $dst = [];
    foreach ($list as $t) {
        $dn = ucwords($s); $qs = ["$t, $dn, Uttar Pradesh", "$t, Uttar Pradesh"]; if (isset($alt[$t])) array_push($qs, "{$alt[$t]}, $dn, Uttar Pradesh", "{$alt[$t]}, Uttar Pradesh");
        $g = $geocode("town:$s:$t", $qs, $pt[$s], 75, true);
        if (!$g) { echo "TOWN NOT FOUND $t ($s)\n"; continue; }
        if (stripos($g['display'], $dn) === false) echo "SUSPECT town $t ($s): {$g['display']}\n";
        $dst[$t] = [round($g['lon'], 5), round($g['lat'], 5)];
    }
    foreach ($table(['aiims' => $pickups['aiims'], 'hq' => $pt[$s]], $dst) as $k => $row) foreach ($row as $t => $km) $out['districts'][$s]['towns'][$t][$k === 'aiims' ? 'km' : 'from_hq'] = $km;
}
foreach (['air' => [$air, 'air:'], 'care' => [$care, 'hosp:']] as $kind => [$list, $pre]) {
    $src = [];
    foreach ($list as $k => [$q, $la, $lo]) {
        $g = $geocode($pre . $k, [$q], [$lo, $la], 12, false);
        if (!$g) { echo "SUSPECT $kind $k: not found near the reference, left out\n"; continue; }
        $src[$k] = [round($g['lon'], 5), round($g['lat'], 5)]; echo "$kind $k: {$g['lat']},{$g['lon']} " . mb_substr($g['display'], 0, 90) . "\n";
    }
    foreach ($table($src, array_intersect_key($pt, $towns)) as $k => $row) foreach ($row as $s => $km) $out['districts'][$s][$kind][$k] = $km;
}
file_put_contents("$S/measured-up.json", json_encode($out, JSON_UNESCAPED_UNICODE)); echo "done\n";
