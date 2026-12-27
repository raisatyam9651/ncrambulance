<?php
/**
 * Front controller for District-to-Delhi ambulance route pages (see .htaccess):
 *   /ambulance/                                         hub index
 *   /ambulance/{state}/                                 state hub (UP, Bihar, Jharkhand)
 *   /ambulance/{state}/{city}-to-delhi-ambulance/       district-to-Delhi hospitals page
 */
require_once __DIR__ . '/inc/partials.php';
require_once __DIR__ . '/inc/aiims.php';

$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$query   = $_SERVER['QUERY_STRING'] ?? '';

if (preg_match('/\{\{|\}\}|%7[bd]%7[bd]/i', (string)($_SERVER['REQUEST_URI'] ?? ''))) {
    http_response_code(410);
    header('X-Robots-Tag: noindex, nofollow');
    exit;
}

// Canonical form: lowercase + trailing slash.
$canonPath = strtolower(rtrim($reqPath, '/')) . '/';
if ($reqPath !== $canonPath) {
    $q = preg_replace('/(^|&)path=[^&]*/', '', $query);
    header('Location: ' . $canonPath . (trim($q, '&') !== '' ? '?' . trim($q, '&') : ''), true, 301);
    exit;
}

$path  = trim(substr($canonPath, strlen('/ambulance')), '/');
$parts = $path === '' ? [] : explode('/', $path);

function aiims_404() {
    http_response_code(404);
    $static_page = true;
    $page_title  = 'Page not found | ' . BRAND;
    $page_desc   = 'This ambulance route page is not available.';
    $page_robots = 'noindex, follow';
    $page_schema = [];
    include __DIR__ . '/header.php';
    echo '<main class="lp-section"><div class="lp-wrap"><h1 class="lp-h1">Page not found</h1><p class="lp-p">We may not have a dedicated page for this route yet, but our 24/7 helpline can arrange an ambulance from anywhere to Delhi NCR hospitals. Call <a href="tel:' . PHONE_TEL . '">' . e(PHONE_DISPLAY) . '</a> or <a href="/ambulance/">browse all Delhi routes</a>.</p></div></main>';
    include __DIR__ . '/footer.php';
    exit;
}

if (count($parts) === 0) {
    include __DIR__ . '/location.php';
    exit;
}

$stateSlug = $parts[0];
if (count($parts) === 1) {
    if (in_array($stateSlug, ['bihar', 'jharkhand'], true)) {
        $S = loc_state($stateSlug);
        $static_page    = true;
        $page_canonical = $canonPath;
        include __DIR__ . '/templates/aiims-state.php';
        exit;
    }
    include __DIR__ . '/location.php';
    exit;
}

if (count($parts) === 2) {
    $slugPart = $parts[1];
    $token    = $slugPart;
    foreach (['-to-delhi-ambulance', '-to-delhi-aiims-ambulance'] as $suffix) {
        if (substr($slugPart, -strlen($suffix)) === $suffix) {
            $token = substr($slugPart, 0, -strlen($suffix));
            break;
        }
    }

    // A bare district slug of a published state is the district page (/ambulance/bihar/patna/), not a route alias.
    $isBareDistrict = $token === $slugPart && loc_is_published($stateSlug)
        && ($st = loc_state($stateSlug)) && (isset($st['districts'][$token]) || isset(loc_services()[$token]));
    [$R, $isAlias] = $isBareDistrict ? [null, false] : aiims_find_route($stateSlug, $token);
    if ($R) {
        if ($isAlias || $slugPart !== $R['route_slug'] . '-to-delhi-ambulance') {
            header('Location: ' . $R['url'], true, 301);
            exit;
        }

        $S              = loc_state($stateSlug);
        $static_page    = true;
        $page_canonical = $canonPath;
        include __DIR__ . '/templates/aiims-route.php';
        exit;
    }
}

// Fall through to location.php for state/district/service previews or 404 handling under /ambulance/
include __DIR__ . '/location.php';
