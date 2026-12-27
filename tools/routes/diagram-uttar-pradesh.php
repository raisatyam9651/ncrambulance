<?php
/**
 * Draws the schematic corridor map used on /ambulance-service-delhi-to-uttar-pradesh/.
 *   php tools/routes/diagram-uttar-pradesh.php   → assets/img/routes/delhi-to-uttar-pradesh-road-corridors.svg
 * Town positions are real longitude/latitude; the state outline is a simplified trace, cut off at the top.
 * Distance labels come from data/routes/destinations/uttar-pradesh.php so the map never disagrees with the tables.
 */
require_once __DIR__ . '/../../inc/routes.php';

$W = 960; $Hh = 650; $D = route_dest('uttar-pradesh');
$xy = fn($lon, $lat) => [round(64 + ($lon - 77.0) * 111), round(38 + (29.05 - $lat) * 118)];
$T = ['Delhi' => [77.21, 28.61], 'Meerut' => [77.80, 28.85], 'Agra' => [78.01, 27.18], 'Budaun' => [79.12, 28.03], 'Hardoi' => [80.13, 27.40], 'Unnao' => [80.45, 26.80],
    'Lucknow' => [80.95, 26.85], 'Raebareli' => [81.24, 26.23], 'Pratapgarh' => [81.94, 25.90], 'Prayagraj' => [81.83, 25.44], 'Varanasi' => [83.00, 25.32], 'Jaunpur' => [82.69, 25.75],
    'Ghazipur' => [83.58, 25.58], 'Sultanpur' => [82.07, 26.26], 'Azamgarh' => [83.18, 26.07], 'Mau' => [83.56, 25.94], 'Ballia' => [84.15, 25.76], 'Ayodhya' => [82.20, 26.79],
    'Basti' => [82.73, 26.80], 'Gorakhpur' => [83.37, 26.76], 'Deoria' => [83.78, 26.50], 'Padrauna' => [83.98, 26.90], 'Sitapur' => [80.68, 27.56], 'Bahraich' => [81.60, 27.57],
    'Balrampur' => [82.18, 27.43], 'Naugarh' => [83.09, 27.28], 'Etah' => [78.67, 27.56], 'Kanpur' => [80.33, 26.45], 'Jhansi' => [78.57, 25.45], 'Banda' => [80.33, 25.47], 'Etawah' => [79.02, 26.78]];
$P = fn($n) => implode(',', $xy(...$T[$n]));
$line = fn(array $names, $color, $w = 6, $dash = '') => '<polyline points="' . implode(' ', array_map($P, $names)) . '" fill="none" stroke="' . $color . '" stroke-width="' . $w . '" stroke-linecap="round" stroke-linejoin="round"' . ($dash ? ' stroke-dasharray="' . $dash . '"' : '') . '/>';
$C = ['trunk' => '#1a1147', 'gs' => '#2563EB', 'pu' => '#DC2626', 'ew' => '#059669', 'te' => '#D97706', 'sw' => '#6B7280'];

$svg = ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $W . ' ' . $Hh . '" width="' . $W . '" height="' . $Hh . '" role="img" aria-labelledby="t d" font-family="system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif">',
    '<title id="t">Delhi to Uttar Pradesh road corridors for ambulance transfers (schematic)</title>',
    '<desc id="d">From Delhi the Ganga Expressway leads to Prayagraj, with NH-19 on to Varanasi and NH-31 to Jaunpur and Ghazipur. A link to Lucknow joins NH-27 to Basti and Gorakhpur and the Purvanchal Expressway to Azamgarh, Mau and Ballia. Distances are road distances from AIIMS New Delhi.</desc>',
    '<rect width="100%" height="100%" rx="24" fill="#FFFFFF"/>',
    '<clipPath id="c"><rect x="0" y="24" width="' . $W . '" height="516"/></clipPath>',
    '<polygon clip-path="url(#c)" points="' . implode(' ', array_map(fn($p) => implode(',', $xy(...$p)), $D['outline'])) . '" fill="#F5F3FF" stroke="#C4B5FD" stroke-width="2" stroke-dasharray="8 6" stroke-linejoin="round"/>'];
[$bx, $by] = $xy(80.65, 27.98);
$svg[] = '<text x="' . $bx . '" y="' . $by . '" text-anchor="middle" font-size="17" font-weight="900" letter-spacing="4" fill="#7C3AED">UTTAR PRADESH</text>';
$svg[] = $line(['Delhi', 'Etah', 'Kanpur'], $C['sw'], 4);
$svg[] = $line(['Delhi', 'Agra', 'Jhansi'], $C['sw'], 4);
$svg[] = $line(['Agra', 'Etawah', 'Banda'], $C['sw'], 4);
$svg[] = $line(['Hardoi', 'Sitapur', 'Bahraich', 'Balrampur', 'Naugarh'], $C['te'], 5);
$svg[] = $line(['Unnao', 'Raebareli', 'Pratapgarh', 'Jaunpur', 'Ghazipur'], $C['gs'], 5);
$svg[] = $line(['Raebareli', 'Prayagraj', 'Varanasi'], $C['gs'], 6);
$svg[] = $line(['Delhi', 'Meerut', 'Budaun', 'Hardoi', 'Unnao', 'Lucknow'], $C['trunk'], 7);
$svg[] = $line(['Lucknow', 'Sultanpur', 'Azamgarh', 'Mau', 'Ballia'], $C['pu'], 6);
$svg[] = $line(['Lucknow', 'Ayodhya', 'Basti', 'Gorakhpur', 'Padrauna'], $C['ew'], 6);
$svg[] = $line(['Gorakhpur', 'Deoria'], $C['ew'], 5);
$svg[] = $line(['Azamgarh', 'Gorakhpur'], $C['ew'], 4, '8 7');
// name => [label position, major (with distance), place slug]
$towns = ['Delhi' => ['l', 1, ''], 'Agra' => ['l', 0, ''], 'Hardoi' => ['tr', 0, ''], 'Lucknow' => ['t', 1, 'lucknow'], 'Prayagraj' => ['b', 1, 'prayagraj'], 'Varanasi' => ['b', 1, 'varanasi'],
    'Jaunpur' => ['b', 0, ''], 'Ghazipur' => ['b', 0, ''], 'Azamgarh' => ['b', 0, ''], 'Mau' => ['t', 0, ''], 'Ballia' => ['b', 1, 'ballia'], 'Ayodhya' => ['t', 0, ''], 'Basti' => ['b', 0, ''],
    'Gorakhpur' => ['t', 1, 'gorakhpur'], 'Deoria' => ['r', 0, ''], 'Padrauna' => ['t', 0, ''], 'Kanpur' => ['b', 0, ''], 'Jhansi' => ['b', 0, ''], 'Banda' => ['b', 0, ''], 'Bahraich' => ['t', 0, ''], 'Naugarh' => ['t', 0, '']];
foreach ($towns as $n => [$pos, $major, $slug]) {
    [$x, $y] = $xy(...$T[$n]);
    $svg[] = '<circle cx="' . $x . '" cy="' . $y . '" r="' . ($major ? 8 : 5) . '" fill="#fff" stroke="#1a1147" stroke-width="' . ($major ? 3 : 2) . '"/>';
    if ($n === 'Delhi') { $x += 58; $y -= 30; }
    [$tx, $ty, $anc, $dy] = match ($pos) { 'l' => [$x - 13, $y + 5, 'end', 16], 'r' => [$x + 11, $y + 5, 'start', 16], 't' => [$x, $y - 15, 'middle', -17], 'tr' => [$x + 6, $y - 11, 'start', -17], default => [$x, $y + 25, 'middle', 16] };
    $halo = ' paint-order="stroke" stroke="#fff" stroke-width="4" stroke-linejoin="round"';
    $svg[] = '<text x="' . $tx . '" y="' . $ty . '" text-anchor="' . $anc . '" font-size="' . ($major ? 16 : 13) . '" font-weight="' . ($major ? 800 : 600) . '" fill="#1a1147"' . $halo . '>' . $n . '</text>';
    if ($slug) $svg[] = '<text x="' . $tx . '" y="' . ($ty + $dy) . '" text-anchor="' . $anc . '" font-size="13" font-weight="700" fill="#6D28D9"' . $halo . '>' . route_km($D['places'][$slug]['km']) . '</text>';
}
$legend = [[$C['trunk'], '', 'Ganga Expressway to Lucknow (shared start)'], [$C['gs'], '', 'Ganga Expressway, NH-19 and NH-31: Prayagraj, Varanasi'], [$C['ew'], '', 'NH-27: Ayodhya, Basti, Gorakhpur'],
    [$C['pu'], '', 'Purvanchal Expressway: Azamgarh, Mau, Ballia'], [$C['te'], '', 'Hardoi, Sitapur and the Terai'], [$C['sw'], '', 'NH-34, NH-44 and Bundelkhand Expressway'], [$C['ew'], '8 7', 'Gorakhpur Link Expressway']];
foreach ($legend as $i => [$col, $dash, $txt]) {
    $cx = 40 + ($i % 2) * 450; $cy = 556 + intdiv($i, 2) * 23;
    $svg[] = '<line x1="' . $cx . '" y1="' . $cy . '" x2="' . ($cx + 34) . '" y2="' . $cy . '" stroke="' . $col . '" stroke-width="6" stroke-linecap="round"' . ($dash ? ' stroke-dasharray="' . $dash . '"' : '') . '/>';
    $svg[] = '<text x="' . ($cx + 46) . '" y="' . ($cy + 5) . '" font-size="14" fill="#3E3560">' . htmlspecialchars($txt) . '</text>';
}
$svg[] = '<text x="' . ($W - 24) . '" y="' . ($Hh - 12) . '" text-anchor="end" font-size="11" fill="#6B7280">Schematic. Road distances from AIIMS New Delhi, OpenStreetMap data, ' . date('M Y', strtotime($D['measured'])) . '</text>';
$svg[] = '</svg>';
$out = __DIR__ . '/../../assets/img/routes/delhi-to-uttar-pradesh-road-corridors.svg';
file_put_contents($out, implode("\n", $svg) . "\n");
echo 'wrote ' . realpath($out) . ' (' . filesize($out) . " bytes)\n";
