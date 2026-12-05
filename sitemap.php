<?php
/**
 * Dynamic XML sitemap, served at /sitemap.xml (see .htaccess).
 * Covers all indexable URLs: static & NCR pages, published /ambulance-service/ pages,
 * all UP/Bihar/Jharkhand /ambulance/ routes, and the first-aid blog, with image tags.
 */
require_once __DIR__ . '/inc/locations.php';
require_once __DIR__ . '/inc/aiims.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [];
$add = function ($path, $lastmod, $priority, $image = null) use (&$urls) {
    if (!isset($urls[$path])) {
        $urls[$path] = [$lastmod, $priority, $image];
    }
};

$maxMtime = function (array $files) {
    $ts = 0;
    foreach ($files as $f) {
        $p = __DIR__ . '/' . $f;
        if (is_file($p)) $ts = max($ts, filemtime($p));
    }
    return date('Y-m-d', $ts ?: time());
};

$sharedDate = $maxMtime(['config.php', 'header.php', 'footer.php', 'inc/schema.php', 'inc/partials.php']);
$pageDate   = fn($f) => max($sharedDate, $maxMtime([$f]));

// 1. Static & legacy NCR pages
$add('/', $pageDate('index.php'), '1.0', '/assets/img/emergency-ambulance.webp');
foreach (['delhi', 'gurgaon', 'noida', 'ghaziabad', 'faridabad', 'greater-noida', 'delhi/dwarka'] as $p) {
    $add("/ambulance-service/$p/", $pageDate("ambulance-service/$p/index.php"), '0.9', '/assets/img/emergency-ambulance.webp');
}
$add('/contact', $pageDate('contact.php'), '0.6');
foreach (['privacy-policy', 'terms-and-conditions', 'disclaimer'] as $p) {
    $add("/$p.php", $pageDate("$p.php"), '0.3');
}

// 2. Location pages (/ambulance-service/...) — prefer physical folder index.php mtime when present
$locMod = max($sharedDate, $maxMtime([
    'data/india.php', 'data/services.php', 'data/local/uttar-pradesh.php', 'data/local/haryana.php',
    'inc/locations.php', 'templates/loc-india.php', 'templates/loc-state.php',
    'templates/loc-state-service.php', 'templates/loc-district.php', 'templates/loc-district-service.php',
]));
$folderDate = fn($urlPath, $fallback) => max($sharedDate, is_file(__DIR__ . $urlPath . 'index.php') ? date('Y-m-d', filemtime(__DIR__ . $urlPath . 'index.php')) : $fallback);
$svcs = loc_services();
$add(url_india(), $folderDate(url_india(), $locMod), '0.8', '/assets/img/emergency-ambulance.webp');
foreach (loc_published_states() as $s) {
    if (loc_is_indexable($s['slug'], 'state')) {
        $add(url_state($s), $folderDate(url_state($s), $locMod), '0.8', '/assets/img/emergency-ambulance.webp');
    }
    foreach ($svcs as $slug => $sv) {
        if (loc_is_indexable($s['slug'], 'state-service', null, $slug)) {
            $u = url_state_service($s, $slug);
            $add($u, $folderDate($u, $locMod), '0.6', $sv['image'] ?? null);
        }
    }
    foreach ($s['districts'] as $d) {
        if (loc_is_indexable($s['slug'], 'district', $d['slug'])) {
            $u = url_district($s, $d);
            $add($u, $folderDate($u, $locMod), '0.7', '/assets/img/emergency-ambulance.webp');
        }
        foreach ($svcs as $slug => $sv) {
            if (loc_is_indexable($s['slug'], 'district-service', $d['slug'], $slug)) {
                $u = url_district_service($s, $d, $slug);
                $add($u, $folderDate($u, $locMod), '0.5', $sv['image'] ?? null);
            }
        }
    }
}

// 3. District-to-Delhi routes (/ambulance/ — UP, Bihar, Jharkhand)
$aiimsMod = max($sharedDate, $maxMtime([
    'data/india.php', 'data/aiims_routes.php', 'inc/aiims.php',
    'templates/aiims-index.php', 'templates/aiims-state.php', 'templates/aiims-route.php',
]));
$add(aiims_url_index(), $folderDate(aiims_url_index(), $aiimsMod), '0.9', '/assets/img/icu-ambulance.webp');
foreach (AIIMS_STATES as $stSlug) {
    $su = aiims_url_state($stSlug);
    $add($su, $folderDate($su, $aiimsMod), '0.9', '/assets/img/icu-ambulance.webp');
    foreach (aiims_routes_for_state($stSlug) as $r) {
        $add($r['url'], $folderDate($r['url'], $aiimsMod), '0.8', '/assets/img/icu-ambulance.webp');
    }
}

// 4. First-Aid Blog (/blog/ & articles)
$blogMod = max($sharedDate, $maxMtime(['blog/_inc/blog.php', 'blog/_inc/post-top.php', 'blog/_inc/post-bottom.php', 'blog/index.php']));
$add('/blog/', $blogMod, '0.7', '/assets/blog/blog-cover.jpg');
if (is_file(__DIR__ . '/blog/_inc/blog.php')) {
    require_once __DIR__ . '/blog/_inc/blog.php';
    if (function_exists('all_posts') && function_exists('post_url')) {
        foreach (all_posts() as $slug => $p) {
            $pMod = max($blogMod, $p['updated'] ?? $mtime = $maxMtime(["blog/$slug.php"]));
            $img = function_exists('post_image') ? post_image($slug, '', 'jpg') : null;
            $add(post_url($slug), $pMod, '0.6', $img);
        }
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($urls as $path => [$lastmod, $priority, $image]) {
    echo '  <url>'
        . '<loc>' . htmlspecialchars(SITE_URL . $path, ENT_XML1) . '</loc>'
        . '<lastmod>' . $lastmod . '</lastmod>'
        . '<priority>' . $priority . '</priority>';
    if ($image) {
        echo '<image:image><image:loc>' . htmlspecialchars(SITE_URL . $image, ENT_XML1) . '</image:loc></image:image>';
    }
    echo "</url>\n";
}
echo "</urlset>\n";
