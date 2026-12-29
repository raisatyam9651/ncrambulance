<?php
/**
 * Unified Dead Body Ambulance fallback controller under /dead-body-ambulance/:
 *   /dead-body-ambulance/                     all-India hub
 *   /dead-body-ambulance/{state}/             state hub
 *   /dead-body-ambulance/{state}/{district}/  district page
 * Physical folders take priority directly on disk; this fallback handles ?preview=1, aliases, or missing slashes.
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

$path  = trim(substr($canonPath, strlen('/dead-body-ambulance')), '/');
$parts = $path === '' ? [] : explode('/', $path);

function db_404() {
    http_response_code(404);
    $static_page = true;
    $page_title  = 'Page not found | ' . BRAND;
    $page_desc   = 'This Dead Body Ambulance location page is not available yet.';
    $page_robots = 'noindex, follow';
    $page_schema = [];
    include __DIR__ . '/header.php';
    echo '<main class="lp-section"><div class="lp-wrap"><h1 class="lp-h1">Page not found</h1><p class="lp-p">We may not have a page for this location yet, but our 24/7 helpline can still help. Call <a href="tel:' . PHONE_TEL . '">' . e(PHONE_DISPLAY) . '</a> or <a href="/dead-body-ambulance/">browse all Dead Body Ambulance locations</a>.</p></div></main>';
    include __DIR__ . '/footer.php';
    exit;
}

$type = 'dead-body-india'; $S = $D = null;
if (count($parts) >= 1) {
    $S = loc_state($parts[0]);
    if (!$S) db_404();
    if (!loc_is_published($S['slug']) && !$preview) db_404();
    $type = 'dead-body-state';
}
// Renamed district slugs: 301 to the current URL.
if (count($parts) >= 2 && isset($S['aliases'][$parts[1]])) {
    $parts[1] = $S['aliases'][$parts[1]];
    header('Location: /dead-body-ambulance/' . implode('/', $parts) . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}
if (count($parts) === 2) {
    $D = $S['districts'][$parts[1]] ?? null;
    if (!$D) db_404();
    $type = 'dead-body-district';
}
if (count($parts) > 2) db_404();

// Single-district UTs (Chandigarh, Lakshadweep): the state hub is the district page.
if ($type === 'dead-body-district' && loc_single_district($S)) {
    header('Location: ' . url_dead_body_state($S), true, 301);
    exit;
}

$static_page = true;
$isIndexable = !$S || loc_is_indexable($S['slug'], $type === 'dead-body-state' ? 'state-service' : 'district-service', $D['slug'] ?? null, 'dead-body-ambulance');
$page_robots = ($S && !loc_is_published($S['slug'])) ? 'noindex, nofollow' : (!$isIndexable ? 'noindex, follow' : 'index, follow, max-image-preview:large');
$page_canonical = $canonPath;

if ($type === 'dead-body-india') {
    include __DIR__ . '/templates/loc-dead-body-ambulance.php';
} elseif ($type === 'dead-body-state') {
    $SVC = ['dead-body-ambulance' => loc_dead_body_service()] + loc_services();
    $svcSlug = 'dead-body-ambulance';
    include __DIR__ . '/templates/loc-state-service.php';
} else {
    $SVC = ['dead-body-ambulance' => loc_dead_body_service()] + loc_services();
    $svcSlug = 'dead-body-ambulance';
    include __DIR__ . '/templates/loc-district-service.php';
}
