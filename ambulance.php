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
    $static_page    = true;
    $page_canonical = $canonPath;
    include __DIR__ . '/templates/aiims-index.php';
    exit;
}

$stateSlug = $parts[0];
if (!in_array($stateSlug, AIIMS_STATES, true)) aiims_404();
$S = loc_state($stateSlug);
if (!$S) aiims_404();

if (count($parts) === 1) {
    $static_page    = true;
    $page_canonical = $canonPath;
    include __DIR__ . '/templates/aiims-state.php';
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

    [$R, $isAlias] = aiims_find_route($stateSlug, $token);
    if (!$R) aiims_404();

    if ($isAlias || $slugPart !== $R['route_slug'] . '-to-delhi-ambulance') {
        header('Location: ' . $R['url'], true, 301);
        exit;
    }

    $static_page    = true;
    $page_canonical = $canonPath;
    include __DIR__ . '/templates/aiims-route.php';
    exit;
}

aiims_404();
