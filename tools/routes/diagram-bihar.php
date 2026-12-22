<?php
/**
 * Draws the schematic corridor map used on /ambulance-service-delhi-to-bihar/.
 *   php tools/routes/diagram-bihar.php   → assets/img/routes/delhi-to-bihar-road-corridors.svg
 * Town positions are real longitude/latitude on a piecewise scale (Uttar Pradesh compressed, Bihar stretched so its towns stay\n * readable); the Bihar outline is a simplified trace of the state border. Distance labels come from
 * data/routes/destinations/bihar.php so the map never disagrees with the tables.
 */
require_once __DIR__ . '/../../inc/routes.php';

$W = 960; $Hh = 650;
$xy = fn($lon, $lat) => [round($lon < 83.5 ? 70 + ($lon - 77.0) * 56 : 434 + ($lon - 83.5) * 102), round(40 + (29.1 - $lat) * 95)];
$T = [ // lon, lat
    'Delhi' => [77.21, 28.61], 'Meerut' => [77.71, 28.98], 'Agra' => [78.01, 27.18], 'Budaun' => [79.12, 28.03],
    'Hardoi' => [80.13, 27.40], 'Unnao' => [80.49, 26.70], 'Lucknow' => [80.95, 26.85], 'Raebareli' => [81.24, 26.23],
    'Prayagraj' => [81.85, 25.44], 'Varanasi' => [82.97, 25.32], 'Mohania' => [83.61, 25.17], 'Sasaram' => [84.03, 24.95],
    'Aurangabad' => [84.37, 24.75], 'Gaya' => [85.00, 24.79], 'Sultanpur' => [82.07, 26.26], 'Azamgarh' => [83.18, 26.07],
    'Ghazipur' => [83.58, 25.58], 'Buxar' => [83.98, 25.56], 'Arrah' => [84.66, 25.56], 'Patna' => [85.14, 25.61],
    'Mokama' => [86.00, 25.40], 'Bhagalpur' => [87.01, 25.25], 'Ballia' => [84.15, 25.76], 'Chhapra' => [84.73, 25.78],
    'Hajipur' => [85.21, 25.83], 'Ayodhya' => [82.20, 26.79], 'Gorakhpur' => [83.38, 26.76], 'Kushinagar' => [83.89, 26.74],
    'Gopalganj' => [84.37, 26.47], 'Muzaffarpur' => [85.39, 26.12], 'Darbhanga' => [85.90, 26.15], 'Araria' => [87.47, 26.15],
    'Purnia' => [87.47, 25.78], 'Kishanganj' => [87.95, 26.10], 'Mau' => [83.56, 25.94],
];
$P = fn($n) => implode(',', $xy(...$T[$n]));
$line = fn(array $names, $color, $w = 6, $dash = '') => '<polyline points="' . implode(' ', array_map($P, $names)) . '" fill="none" stroke="' . $color . '" stroke-width="' . $w . '" stroke-linecap="round" stroke-linejoin="round"' . ($dash ? ' stroke-dasharray="' . $dash . '"' : '') . '/>';

$C = ['gt' => '#2563EB', 'gp' => '#DC2626', 'pb' => '#D97706', 'ew' => '#059669', 'trunk' => '#1a1147', 'old' => '#9CA3AF'];
$km = fn($slug) => route_km(route_place($slug)['km']);

$svg = [];
$svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $W . ' ' . $Hh . '" width="' . $W . '" height="' . $Hh . '" role="img" aria-labelledby="t d" font-family="system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif">';
$svg[] = '<title id="t">Delhi to Bihar road corridors for ambulance transfers (schematic)</title>';
$svg[] = '<desc id="d">From Delhi the Ganga Expressway leads to Prayagraj and NH-19 to Gaya; a link to Lucknow joins the Purvanchal Expressway to Buxar and Patna, a branch via Ballia to Chhapra and Hajipur, and NH-27 through Gorakhpur to Muzaffarpur, Darbhanga and Purnia. Distances are road distances from AIIMS New Delhi.</desc>';
$svg[] = '<rect width="100%" height="100%" rx="24" fill="#FFFFFF"/>';
// Bihar outline: simplified trace of the state border (lon, lat), clockwise from Valmikinagar
$bihar = route_dest('bihar')['outline'];
$svg[] = '<polygon points="' . implode(' ', array_map(fn($p) => implode(',', $xy(...$p)), $bihar)) . '" fill="#F5F3FF" stroke="#C4B5FD" stroke-width="2" stroke-dasharray="8 6" stroke-linejoin="round"/>';
[$bx, $by] = $xy(86.05, 24.85);
$svg[] = '<text x="' . $bx . '" y="' . $by . '" text-anchor="middle" font-size="22" font-weight="900" letter-spacing="5" fill="#7C3AED">BIHAR</text>';
[$ux, $uy] = $xy(77.35, 25.5);
$svg[] = '<text x="' . $ux . '" y="' . $uy . '" font-size="16" font-weight="800" letter-spacing="3" fill="#9CA3AF">UTTAR PRADESH</text>';

// Older route via Agra, then shared trunk and corridors
$svg[] = $line(['Delhi', 'Agra', 'Lucknow'], $C['old'], 4, '3 9');
$svg[] = $line(['Delhi', 'Meerut', 'Budaun', 'Hardoi', 'Unnao', 'Raebareli', 'Prayagraj'], $C['trunk'], 7);
$svg[] = $line(['Unnao', 'Lucknow'], $C['trunk'], 5);
$svg[] = $line(['Prayagraj', 'Varanasi', 'Mohania', 'Sasaram', 'Aurangabad', 'Gaya'], $C['gt'], 6);
$svg[] = $line(['Lucknow', 'Sultanpur', 'Azamgarh', 'Mau', 'Ghazipur', 'Buxar', 'Arrah', 'Patna', 'Mokama', 'Bhagalpur'], $C['gp'], 6);
$svg[] = $line(['Mau', 'Ballia', 'Chhapra', 'Hajipur'], $C['pb'], 5);
$svg[] = $line(['Lucknow', 'Ayodhya', 'Gorakhpur', 'Kushinagar', 'Gopalganj', 'Muzaffarpur', 'Darbhanga', 'Araria', 'Purnia'], $C['ew'], 6);
$svg[] = $line(['Araria', 'Kishanganj'], $C['ew'], 4);
$svg[] = $line(['Azamgarh', 'Gorakhpur'], $C['ew'], 4, '8 7');

// Towns: [label position, major, distance slug]. Positions: l/r = left/right, t/b = above/below, tr/br = above/below-right, bl = below-left.
$towns = [
    'Delhi' => ['l', 1, ''], 'Meerut' => ['r', 0, ''], 'Agra' => ['l', 0, ''], 'Lucknow' => ['t', 0, ''], 'Prayagraj' => ['b', 0, ''],
    'Varanasi' => ['b', 0, ''], 'Gorakhpur' => ['t', 0, ''], 'Azamgarh' => ['bl', 0, ''], 'Ghazipur' => ['l', 0, ''], 'Ballia' => ['t', 0, ''],
    'Buxar' => ['b', 0, ''], 'Sasaram' => ['b', 0, ''], 'Chhapra' => ['t', 0, ''], 'Hajipur' => ['r', 0, ''], 'Gopalganj' => ['tr', 0, ''],
    'Gaya' => ['b', 1, 'gaya'], 'Patna' => ['b', 1, 'patna'], 'Muzaffarpur' => ['tr', 1, 'muzaffarpur'], 'Darbhanga' => ['br', 1, 'darbhanga'],
    'Purnia' => ['b', 1, 'purnia'], 'Bhagalpur' => ['b', 1, 'bhagalpur'], 'Kishanganj' => ['t', 0, ''],
];
foreach ($towns as $n => [$pos, $major, $slug]) {
    [$x, $y] = $xy(...$T[$n]);
    $svg[] = '<circle cx="' . $x . '" cy="' . $y . '" r="' . ($major ? 8 : 5) . '" fill="#fff" stroke="#1a1147" stroke-width="' . ($major ? 3 : 2) . '"/>';
    [$tx, $ty, $anc, $kmDy] = match ($pos) {
        'l' => [$x - 13, $y + 5, 'end', 16], 'r' => [$x + 13, $y + 5, 'start', 16],
        't' => [$x, $y - 15, 'middle', -17], 'tr' => [$x + 8, $y - 15, 'start', -17], 'bl' => [$x - 10, $y + 18, 'end', 16], 'br' => [$x + 8, $y + 26, 'start', 16],
        default => [$x, $y + 26, 'middle', 16],
    };
    $svg[] = '<text x="' . $tx . '" y="' . $ty . '" text-anchor="' . $anc . '" font-size="' . ($major ? 16 : 13) . '" font-weight="' . ($major ? 800 : 600) . '" fill="#1a1147">' . $n . '</text>';
    if ($slug) $svg[] = '<text x="' . $tx . '" y="' . ($ty + $kmDy) . '" text-anchor="' . $anc . '" font-size="13" font-weight="700" fill="#6D28D9">' . $km($slug) . '</text>';
}
// Legend
$legend = [
    [$C['trunk'], '', 'Delhi–Meerut and Ganga Expressways (shared start)'],
    [$C['gt'], '', 'NH-19 Grand Trunk Road: south Bihar'],
    [$C['gp'], '', 'Purvanchal Expressway via Buxar: Patna and the Ganga belt'],
    [$C['pb'], '', 'Via Ballia: Saran and Vaishali'],
    [$C['ew'], '', 'NH-27 East–West Corridor: north Bihar'],
    [$C['ew'], '8 7', 'Gorakhpur Link Expressway'],
    [$C['old'], '3 9', 'Older route via Agra'],
];
$lx = 40; $ly = 532;
foreach ($legend as $i => [$col, $dash, $txt]) {
    $cx = $lx + ($i % 2) * 450; $cy = $ly + intdiv($i, 2) * 26;
    $svg[] = '<line x1="' . $cx . '" y1="' . $cy . '" x2="' . ($cx + 34) . '" y2="' . $cy . '" stroke="' . $col . '" stroke-width="6" stroke-linecap="round"' . ($dash ? ' stroke-dasharray="' . $dash . '"' : '') . '/>';
    $svg[] = '<text x="' . ($cx + 46) . '" y="' . ($cy + 5) . '" font-size="14" fill="#3E3560">' . htmlspecialchars($txt) . '</text>';
}
$svg[] = '<text x="' . ($W - 24) . '" y="' . ($Hh - 14) . '" text-anchor="end" font-size="11" fill="#9CA3AF">Schematic. Road distances from AIIMS New Delhi, OpenStreetMap data, ' . date('M Y', strtotime(route_dest('bihar')['measured'])) . '</text>';
$svg[] = '</svg>';

$out = __DIR__ . '/../../assets/img/routes/delhi-to-bihar-road-corridors.svg';
if (!is_dir(dirname($out))) mkdir(dirname($out), 0777, true);
file_put_contents($out, implode("\n", $svg) . "\n");
echo 'wrote ' . realpath($out) . ' (' . filesize($out) . " bytes)\n";
