<?php
/**
 * Unified location fallback controller under /ambulance/:
 *   /ambulance/                               india + outstation index
 *   /ambulance/{state}/                       state hub
 *   /ambulance/{state}/{service}/             service across a state
 *   /ambulance/{state}/{district}/            district page
 *   /ambulance/{state}/{district}/{service}/  service in a district
 * Physical folders take priority directly on disk; this fallback handles ?preview=1 or missing slashes.
 */
require_once __DIR__ . '/inc/partials.php';

$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$query   = $_SERVER['QUERY_STRING'] ?? '';
$preview = isset($_GET['preview']);

if (preg_match('/\{\{|\}\}|%7[bd]%7[bd]/i', (string)($_SERVER['REQUEST_URI'] ?? ''))) {
    http_response_code(410);
    header('X-Robots-Tag: noindex, nofollow');
    exit;
}

// One canonical form: lowercase + trailing slash.
$canonPath = strtolower(rtrim($reqPath, '/')) . '/';
if ($reqPath !== $canonPath) {
    $q = preg_replace('/(^|&)path=[^&]*/', '', $query);
    header('Location: ' . $canonPath . (trim($q, '&') !== '' ? '?' . trim($q, '&') : ''), true, 301);
    exit;
}

$path  = trim(substr($canonPath, strlen('/ambulance')), '/');
$parts = $path === '' ? [] : explode('/', $path);
$SVC   = loc_services();

function loc_404() {
    http_response_code(404);
    // header.php / footer.php read these from the including scope.
    $static_page = true;
    $page_title  = 'Page not found | ' . BRAND;
    $page_desc   = 'This location page is not available yet.';
    $page_robots = 'noindex, follow';
    $page_schema = [];
    include __DIR__ . '/header.php';
    echo '<main class="lp-section"><div class="lp-wrap"><h1 class="lp-h1">Page not found</h1><p class="lp-p">We may not have a page for this location yet, but our helpline can still help. Call <a href="tel:' . PHONE_TEL . '">' . e(PHONE_DISPLAY) . '</a> or <a href="/ambulance/">browse all locations</a>.</p></div></main>';
    include __DIR__ . '/footer.php';
    exit;
}

$type = 'india'; $S = $D = null; $svcSlug = null;
if (count($parts) >= 1) {
    $S = loc_state($parts[0]);
    if (!$S) loc_404();
    if (!loc_is_published($S['slug']) && !$preview) loc_404();
    $type = 'state';
}
// Renamed district slugs (e.g. Ramanagara -> Bengaluru South): 301 to the current URL.
if (count($parts) >= 2 && isset($S['aliases'][$parts[1]])) {
    $parts[1] = $S['aliases'][$parts[1]];
    header('Location: /ambulance/' . implode('/', $parts) . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}
if (count($parts) >= 2) {
    if (isset($SVC[$parts[1]]) && count($parts) === 2) {
        $type = 'state-service'; $svcSlug = $parts[1];
    } else {
        $D = $S['districts'][$parts[1]] ?? null;
        if (!$D) loc_404();
        $type = 'district';
    }
}
if (count($parts) === 3) {
    if (!isset($SVC[$parts[2]])) loc_404();
    $type = 'district-service'; $svcSlug = $parts[2];
}
if (count($parts) > 3) loc_404();

// A district that already has a hand-built page: send visitors (and link equity) there.
if ($type === 'district' && isset($S['override'][$D['slug']])) {
    header('Location: ' . $S['override'][$D['slug']], true, 301);
    exit;
}
// Single-district UTs (Chandigarh, Lakshadweep): the state hub is the district page.
if (($type === 'district' || $type === 'district-service') && loc_single_district($S)) {
    header('Location: ' . ($type === 'district' ? url_state($S) : url_state_service($S, $svcSlug)), true, 301);
    exit;
}

// Shared page settings. New pages carry "noindex, follow" until their release date (data/release-schedule.php).
$static_page = true;
$isIndexable = !$S || loc_is_indexable($S['slug'], $type, $D['slug'] ?? null, $svcSlug);
$page_robots = ($S && !loc_is_published($S['slug'])) ? 'noindex, nofollow' : (!$isIndexable ? 'noindex, follow' : 'index, follow, max-image-preview:large');
$page_canonical = $canonPath;

include __DIR__ . '/templates/loc-' . $type . '.php';
