<?php
/**
 * "{District} to Lucknow ambulance" route pages: ambulance/uttar-pradesh/{slug}-to-lucknow-ambulance/index.php, and the
 * hub ambulance/uttar-pradesh/ambulance-to-lucknow/. Page copy is in each folder; layout in templates/to-lucknow-page.php.
 * Distances: data/routes/destinations/to-lucknow-measured.php (OSRM; made by tools/routes/measure/measure-lucknow.py).
 * Release dates: data/routes/to-lucknow-release.php (a page is noindex and out of both sitemaps before its date).
 */
require_once __DIR__ . '/partials.php';

function lko_data() { static $d = null; return $d ??= require __DIR__ . '/../data/routes/destinations/to-lucknow-measured.php'; }
function lko_release() { static $r = null; return $r ??= require __DIR__ . '/../data/routes/to-lucknow-release.php'; }
function lko_url($slug) { return '/ambulance/uttar-pradesh/' . lko_data()['districts'][$slug]['path'] . '-to-lucknow-ambulance/'; }
function lko_hub_url() { return '/ambulance/uttar-pradesh/ambulance-to-lucknow/'; }
function lko_file($slug) { return __DIR__ . '/..' . lko_url($slug) . 'index.php'; }
/** District slugs that have a page, nearest to KGMU first. */
function lko_slugs() {
    $s = array_filter(array_keys(lko_data()['districts']), fn($x) => is_file(lko_file($x)));
    usort($s, fn($a, $b) => lko_km($a) <=> lko_km($b));
    return $s;
}
function lko_name($slug) { return lko_data()['districts'][$slug]['name']; }
function lko_km($slug, $to = 'kgmu') { $d = lko_data()['districts'][$slug]; return $d['km'][$d['hq']][$to]; }
function lko_release_date($slug) { foreach (lko_release() as $date => $list) if (in_array($slug, $list, true)) return $date; return null; }
function lko_is_indexable($slug) {
    if (!is_file(lko_file($slug))) return false;
    if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) return true;
    $d = lko_release_date($slug);
    return $d !== null && loc_today() >= $d;
}
/** "~270 km", or to the nearest 5 km under 100 km. */
function lko_dist($km) { return '~' . ($km < 100 ? max(5, (int)(round($km / 5) * 5)) : (int)(round($km / 10) * 10)) . ' km'; }
/** Planning estimate with a patient on board, 45-55 km/h on average, in half hours: "5–6 hours". */
function lko_time($km) {
    $h = function ($x) { $w = (int)floor($x); $half = $x - $w >= 0.5; return ($w ?: '') . ($half ? '½' : ''); };
    $lo = max(0.5, round($km / 55 * 2) / 2); $hi = max($lo + 0.5, round($km / 45 * 2) / 2);
    return $h($lo) . '–' . $h($hi) . ($hi <= 1 ? ' hour' : ' hours');
}

/** Large Lucknow hospitals by side of the city: side => [heading, road text, [[hospital, area, govt], ...]]. Addresses checked 27 Dec 2026. */
function lko_hospitals() {
    return [
        'east' => ['East Lucknow: Gomti Nagar and Ayodhya Road', 'from the east, on the Ayodhya (Faizabad) Road', [
            ['Dr Ram Manohar Lohia Institute (RMLIMS)', 'Vibhuti Khand, Gomti Nagar', 1],
            ['Max Super Speciality Hospital (formerly Sahara Hospital)', 'Viraj Khand, Gomti Nagar', 0],
            ['Chandan Hospital', 'Vijayant Khand, Gomti Nagar, near Chinhat flyover', 0]]],
        'southeast' => ['South-east Lucknow: Sultanpur Road and Shaheed Path', 'from the south-east, on Sultanpur Road', [
            ['Kalyan Singh Super Speciality Cancer Institute', 'CG City, Sultanpur Road', 1],
            ['Medanta Hospital', 'Sushant Golf City, Amar Shaheed Path', 0]]],
        'south' => ['South Lucknow: Raebareli Road', 'from the south, on Raebareli Road', [
            ['SGPGI', 'Raebareli Road', 1],
            ['SGPGI Apex Trauma Centre', 'Sector 16, Vrindavan Yojana, Raebareli Road', 1]]],
        'southwest' => ['South-west Lucknow: Kanpur Road and Alambagh', 'from the south-west, on the Kanpur Road side', [
            ['Apollomedics Super Speciality Hospital', 'LDA Colony, Kanpur Road', 0],
            ['Lokbandhu Hospital', 'LDA Colony, Kanpur Road', 1],
            ['Ajanta Hospital', 'Alambagh, Kanpur Road', 0]]],
        'west' => ['West and old Lucknow: Chowk and Hardoi Road', 'from the west', [
            ['KGMU and its Trauma Centre', 'Chowk', 1],
            ["Era's Medical College and Hospital", 'Sarfarazganj, Hardoi Road', 0]]],
        'central' => ['Central Lucknow: Hazratganj, Kaiserbagh and Nirala Nagar', '', [
            ['Balrampur Hospital', 'Golaganj, Kaiserbagh', 1],
            ['Civil Hospital (Dr Shyama Prasad Mukherjee)', 'Park Road, Hazratganj', 1],
            ['Vivekananda Polyclinic', 'Vivekanandapuri, Nirala Nagar', 0]]],
    ];
}
/** [side of the hospitals reached first, the way into Lucknow] for a district's usual road. */
function lko_entry($slug) {
    static $by = [
        'east' => ['gorakhpur', 'ayodhya', 'basti', 'bahraich', 'gonda', 'barabanki', 'balrampur', 'shravasti', 'siddharthnagar', 'sant-kabir-nagar', 'maharajganj', 'deoria'],
        'southeast' => ['varanasi', 'azamgarh', 'sultanpur', 'jaunpur', 'ambedkar-nagar', 'mau', 'amethi', 'chandauli'],
        'south' => ['prayagraj', 'raebareli', 'fatehpur', 'pratapgarh', 'banda', 'mirzapur', 'kaushambi', 'chitrakoot', 'bhadohi'],
        'southwest' => ['kanpur-nagar', 'unnao', 'jalaun', 'kanpur-dehat', 'hamirpur', 'mahoba', 'jhansi', 'auraiya'],
    ];
    if (in_array($slug, ['sitapur', 'lakhimpur-kheri'], true)) return ['central', 'from the north, on Sitapur Road'];
    foreach ($by as $side => $list) if (in_array($slug, $list, true)) return [$side, lko_hospitals()[$side][1]];
    return ['west', lko_hospitals()['west'][1]];
}
/** Hospital panels, the given side first. */
function lko_hospital_panels($first = null) {
    $h = lko_hospitals();
    if ($first) $h = [$first => $h[$first]] + $h;
    $out = '<div class="dh-lists">';
    foreach ($h as [$title, , $list]) {
        $out .= '<div class="lp-panel"><h3 class="lp-h3">' . e($title) . '</h3><ul class="lp-checks">';
        foreach ($list as [$n, $area, $govt]) $out .= '<li><span><strong>' . e($n) . '</strong><br>' . e($area) . ($govt ? ' · Government' : '') . '</span></li>';
        $out .= '</ul></div>';
    }
    return $out . '</div>';
}
