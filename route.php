<?php
/**
 * Front controller for Delhi-to-destination ambulance pages (see .htaccess):
 *   /ambulance-service-delhi-to-{destination}/        state hub, district and city pages
 *   /ambulance-service-{pickup}-to-{destination}/     Delhi pickup pages
 * Pages come from data/routes/pages/{slug}.php. Unknown slugs and drafts return 404;
 * append ?preview=1 to review a draft (served with noindex, nofollow).
 */
require_once __DIR__ . '/inc/routes.php';

$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$query   = $_SERVER['QUERY_STRING'] ?? '';

// One canonical form: lowercase, trailing slash.
$canonPath = '/' . strtolower(trim($reqPath, '/')) . '/';
if ($reqPath !== $canonPath) {
    $q = trim(preg_replace('/(^|&)path=[^&]*/', '', $query), '&');
    header('Location: ' . $canonPath . ($q !== '' ? '?' . $q : ''), true, 301);
    exit;
}

$slug    = trim($canonPath, '/');

// Alternative names (e.g. district name for a page named after its headquarters town) redirect permanently.
if (!route_page($slug) && ($target = route_alias_target($slug))) {
    header('Location: ' . route_url($target) . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}
$P       = route_page($slug);
$preview = isset($_GET['preview']);
$isLive  = $P && ($P['status'] ?? 'draft') === 'published';

if (!$P || (!$isLive && !$preview)) {
    http_response_code(404);
    $static_page = true;
    $page_title  = 'Page not found | ' . BRAND;
    $page_desc   = 'This ambulance route page is not available.';
    $page_robots = 'noindex, follow';
    $page_schema = [];
    include __DIR__ . '/header.php';
    echo '<main class="lp-section"><div class="lp-wrap"><h1 class="lp-h1">Page not found</h1><p class="lp-p">We do not have a page for this route yet, but the helpline can still arrange the ambulance. Call <a href="tel:' . PHONE_TEL . '">' . e(PHONE_DISPLAY) . '</a> or <a href="/ambulance/">browse all locations</a>.</p></div></main>';
    include __DIR__ . '/footer.php';
    exit;
}

$GLOBALS['ROUTE_PREVIEW'] = $preview;
$static_page    = true;
$page_canonical = $canonPath;
$page_robots    = !$isLive ? 'noindex, nofollow'
    : (route_is_indexable($slug) ? 'index, follow, max-image-preview:large' : 'noindex, follow');

include __DIR__ . '/templates/route-page.php';
