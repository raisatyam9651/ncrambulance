<?php
/**
 * Route maps for district pages: one SVG per page of type 'district', drawn from the real route line
 * (data/routes/geometry/{state}-routes.json, OSRM on OpenStreetMap data) on a plain lon/lat projection.
 *
 *   php tools/routes/map-district.php [page-slug ...]   → tools/routes/build/maps/{page-slug}.svg
 *   node tools/routes/render-maps.mjs                    → assets/img/routes/delhi-to-{name}-route-map.webp
 *
 * Text on the map (distance, plan-for time) comes from the same data as the page, so they cannot disagree.
 * The page's 'map' field supplies the road label and the via towns: ['road' => 'NH-27', 'via' => '...'].
 */
require_once __DIR__ . '/../../inc/routes.php';

$only = array_slice($argv, 1);
$outDir = __DIR__ . '/build/maps';
if (!is_dir($outDir)) mkdir($outDir, 0777, true);

$W = 1000; $H = 825;
// Projection: lon 76.7–88.6 across x 40–960; y scaled by 1/cos(26.5°) so shapes are not squashed.
$kx = 920 / 11.9; $ky = $kx / cos(deg2rad(26.5));
$latTop = 29.35;
$xy = function ($lon, $lat) use (&$kx, &$ky, &$latTop) { return [round(40 + ($lon - 76.7) * $kx, 1), round(150 + ($latTop - $lat) * $ky, 1)]; };
$pts = fn(array $ll) => implode(' ', array_map(fn($p) => implode(',', $xy($p[0], $p[1])), $ll));
$esc = fn($s) => htmlspecialchars($s, ENT_QUOTES | ENT_XML1);
$halo = 'paint-order="stroke" stroke="#fff" stroke-width="5" stroke-linejoin="round"';
// Towns that may be labelled when the route passes within 15 km of them, in order of preference
$viaTowns = ['Lucknow' => [80.95, 26.85], 'Prayagraj' => [81.85, 25.44], 'Gorakhpur' => [83.38, 26.76], 'Varanasi' => [82.97, 25.32],
    'Patna' => [85.14, 25.61], 'Muzaffarpur' => [85.39, 26.12], 'Darbhanga' => [85.90, 26.15], 'Buxar' => [83.98, 25.56], 'Arrah' => [84.66, 25.56],
    'Sasaram' => [84.03, 24.95], 'Aurangabad' => [84.37, 24.75], 'Gaya' => [85.00, 24.79], 'Chhapra' => [84.73, 25.78], 'Hajipur' => [85.21, 25.69],
    'Gopalganj' => [84.44, 26.46], 'Begusarai' => [86.13, 25.42], 'Munger' => [86.47, 25.38], 'Saharsa' => [86.60, 25.88], 'Bihar Sharif' => [85.52, 25.20],
    'Ballia' => [84.15, 25.76], 'Ayodhya' => [82.20, 26.79], 'Kanpur' => [80.33, 26.45], 'Agra' => [78.01, 27.18], 'Ghazipur' => [83.58, 25.58]];
// More towns for maps of Uttar Pradesh, where the route stays inside the state
$viaUP = ['Basti' => [82.73, 26.80], 'Jaunpur' => [82.69, 25.75], 'Azamgarh' => [83.18, 26.07], 'Raebareli' => [81.24, 26.23], 'Hardoi' => [80.13, 27.40], 'Budaun' => [79.12, 28.03]];
// Boxes already taken on the canvas: [x1, y1, x2, y2]
$hit = function (array $box, array $taken) { foreach ($taken as $t) if ($box[0] < $t[2] + 6 && $box[2] > $t[0] - 6 && $box[1] < $t[3] + 6 && $box[3] > $t[1] - 6) return true; return false; };
$km2 = function ($a, $b) { $dx = ($a[0] - $b[0]) * 111.3 * cos(deg2rad(26.5)); $dy = ($a[1] - $b[1]) * 111.3; return hypot($dx, $dy); };
$segDist = function ($p, $a, $b) use ($km2) { // approx km from p to segment ab
    $t = 0; $dx = $b[0] - $a[0]; $dy = $b[1] - $a[1]; $l = $dx * $dx + $dy * $dy;
    if ($l > 0) $t = max(0, min(1, (($p[0] - $a[0]) * $dx + ($p[1] - $a[1]) * $dy) / $l));
    return $km2($p, [$a[0] + $t * $dx, $a[1] + $t * $dy]);
};

$made = 0;
foreach (route_pages() as $slug => $P) {
    if (($P['type'] ?? '') !== 'district' || ($only && !in_array($slug, $only, true))) continue;
    // Uttar Pradesh is drawn larger (lon 76.7–85.7); its far south, which no route here reaches, is cut off
    [$kx, $latTop] = $P['state'] === 'bihar' ? [920 / 11.9, 29.35] : [102, 29.15];
    $ky = $kx / cos(deg2rad(26.5));
    $D = route_dest($P['state']);
    $G = json_decode(file_get_contents(__DIR__ . "/../../data/routes/geometry/{$P['state']}-routes.json"), true);
    $PL = $D['places'][$P['place']];
    $line = $G['routes'][$P['place']] ?? null;
    if (!$line) { fwrite(STDERR, "no geometry for {$P['place']}\n"); continue; }
    $dest = [$PL['m']['hq_lon'], $PL['m']['hq_lat']];
    $map = $P['map'] ?? [];
    $hq = $PL['hq'];

    $s = [];
    $s[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $W . ' ' . $H . '" width="' . $W . '" height="' . $H . '" font-family="Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif">';
    $s[] = '<rect width="100%" height="100%" fill="#FFFFFF"/>';
    // Heading
    $s[] = '<text x="48" y="64" font-size="15" font-weight="800" letter-spacing="3" fill="#7C3AED">AMBULANCE ROUTE BY ROAD</text>';
    $s[] = '<text x="46" y="112" font-size="42" font-weight="900" letter-spacing="-1" fill="#1a1147">Delhi to ' . $esc($hq) . '</text>';
    if ($hq !== $PL['name']) $s[] = '<text x="48" y="140" font-size="17" font-weight="600" fill="#6B6489">' . $esc($PL['name']) . ' district, ' . $esc($D['name']) . '</text>';
    // Outline of the destination state and labels
    $s[] = '' . ($P['state'] === 'bihar' ? '<polygon' : '<clipPath id="c"><rect x="0" y="156" width="1000" height="452"/></clipPath><polygon clip-path="url(#c)"') . ' points="' . $pts($D['outline']) . '" fill="#F5F3FF" stroke="#C4B5FD" stroke-width="2" stroke-dasharray="7 6" stroke-linejoin="round"/>';
    if ($P['state'] === 'bihar') {
    [$bx, $by] = $xy(86.6, 24.75);
    $s[] = '<text x="' . $bx . '" y="' . $by . '" text-anchor="middle" font-size="17" font-weight="900" letter-spacing="5" fill="#A78BFA">BIHAR</text>';
    [$ux, $uy] = $xy(78.3, 25.0);
    $s[] = '<text x="' . $ux . '" y="' . $uy . '" font-size="15" font-weight="800" letter-spacing="3" fill="#C9C5D6">UTTAR PRADESH</text>';
    } else {
        [$ux, $uy] = $xy(...($D['label_at'] ?? [80, 25]));
        $s[] = '<text x="' . $ux . '" y="' . $uy . '" text-anchor="middle" font-size="17" font-weight="900" letter-spacing="5" fill="#A78BFA">' . $esc(mb_strtoupper($D['name'])) . '</text>';
    }
    // Other district headquarters, faint
    foreach ($D['places'] as $k => $o) {
        if ($k === $P['place'] || empty($o['m'])) continue;
        [$x, $y] = $xy($o['m']['hq_lon'], $o['m']['hq_lat']);
        if ($y > 604) continue;
        $s[] = '<circle cx="' . $x . '" cy="' . $y . '" r="3" fill="#C4B5FD"/>';
    }
    // Route line with a white casing
    $s[] = '<polyline points="' . $pts($line) . '" fill="none" stroke="#FFFFFF" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>';
    $s[] = '<polyline points="' . $pts($line) . '" fill="none" stroke="#6D28D9" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>';
    // Via towns near the line (not crowding the ends)
    [$dx0, $dy0] = $xy(...$dest);
    $labels = 0; $placed = [];
    $right = $dx0 < ($P['state'] === 'bihar' ? 800 : 840); $dw = 13 * mb_strlen($hq) + 24;
    [$ox0, $oy0] = $xy(...$G['origin']);
    $taken = [[$dx0 - 14, $dy0 - 14, $dx0 + 14, $dy0 + 14], $right ? [$dx0 + 14, $dy0 - 16, $dx0 + $dw, $dy0 + 12] : [$dx0 - $dw, $dy0 - 16, $dx0 - 14, $dy0 + 12],
        [$ox0 - 30, $oy0 - 12, $ox0 + 30, $oy0 + 36]];
    foreach ($P['state'] === 'bihar' ? $viaTowns : $viaTowns + $viaUP as $tn => $tp) {
        if ($labels >= 4 || $tn === $hq) continue;
        $near = INF;
        for ($i = 1; $i < count($line); $i++) $near = min($near, $segDist($tp, $line[$i - 1], $line[$i]));
        if ($near > 15) continue;
        [$x, $y] = $xy(...$tp);
        $w = 8.4 * mb_strlen($tn) / 2 + 4;
        $box = [$x - $w, $y - 28, $x + $w, $y + 6];
        if ($hit($box, $taken)) continue;
        $taken[] = $box; $placed[] = $tn;
        $s[] = '<circle cx="' . $x . '" cy="' . $y . '" r="5" fill="#fff" stroke="#1a1147" stroke-width="2"/>';
        $s[] = '<text x="' . $x . '" y="' . ($y - 13) . '" text-anchor="middle" font-size="14" font-weight="700" fill="#3E3560" ' . $halo . '>' . $tn . '</text>';
        $labels++;
    }
    echo str_pad($slug, 44) . ' labels: ' . (implode(', ', $placed) ?: '-') . "\n";
    // Delhi and destination markers
    [$ox, $oy] = $xy(...$G['origin']);
    $s[] = '<circle cx="' . $ox . '" cy="' . $oy . '" r="9" fill="#1a1147" stroke="#fff" stroke-width="3"/>';
    $s[] = '<text x="' . ($ox + 2) . '" y="' . ($oy + 30) . '" text-anchor="middle" font-size="18" font-weight="900" fill="#1a1147" ' . $halo . '>Delhi</text>';
    $s[] = '<circle cx="' . $dx0 . '" cy="' . $dy0 . '" r="11" fill="#DC2626" stroke="#fff" stroke-width="3.5"/>';
    $s[] = '<text x="' . ($dx0 + ($right ? 18 : -18)) . '" y="' . ($dy0 + 7) . '" text-anchor="' . ($right ? 'start' : 'end') . '" font-size="21" font-weight="900" fill="#1a1147" ' . $halo . '>' . $esc($hq) . '</text>';
    $s[] = '<text x="' . ($W - 40) . '" y="628" text-anchor="end" font-size="12" fill="#9A94AE">Route line: OSRM on OpenStreetMap data © OpenStreetMap contributors. Not to scale for navigation.</text>';
    // Stat panel
    $s[] = '<rect x="40" y="652" width="920" height="138" rx="26" fill="#F5F3FF"/>';
    $cols = [
        [route_km($PL['km']), 'by road from AIIMS New Delhi'],
        [route_hours($PL['km']), 'plan for, with a patient (estimate)'],
        [$map['road'] ?? '', $map['via'] ?? ''],
    ];
    foreach ($cols as $i => [$big, $small]) {
        $x = 72 + $i * 300;
        if ($i) $s[] = '<line x1="' . ($x - 26) . '" y1="676" x2="' . ($x - 26) . '" y2="766" stroke="#DDD6FE" stroke-width="2"/>';
        $s[] = '<text x="' . $x . '" y="716" font-size="34" font-weight="900" letter-spacing="-0.5" fill="#1a1147">' . $esc($big) . '</text>';
        $s[] = '<text x="' . $x . '" y="752" font-size="16" font-weight="600" fill="#6B6489">' . $esc($small) . '</text>';
    }
    $s[] = '</svg>';
    file_put_contents("$outDir/$slug.svg", implode("\n", $s) . "\n");
    $made++;
}
echo "wrote $made map(s) to " . realpath($outDir) . "\n";
