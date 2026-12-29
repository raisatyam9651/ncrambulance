<?php
/**
 * The list of indexable URLs: fills $urls as [path => [lastmod, priority, image]].
 * Shared by the XML sitemap (sitemap.php) and the HTML sitemap (html-sitemap.php), so the two always
 * list the same pages. Pages still held back by staged indexing join both on their release date.
 */
$root = dirname(__DIR__);
require_once $root . '/inc/locations.php';
require_once $root . '/inc/aiims.php';

$urls = [];
$add = function ($path, $lastmod, $priority, $image = null) use (&$urls) {
    if (!isset($urls[$path])) {
        $urls[$path] = [$lastmod, $priority, $image];
    }
};

$maxMtime = function (array $files) use ($root) {
    $ts = 0;
    foreach ($files as $f) {
        $p = $root . '/' . $f;
        if (is_file($p)) $ts = max($ts, filemtime($p));
    }
    return date('Y-m-d', $ts ?: time());
};

$sharedDate = $maxMtime(['config.php', 'header.php', 'footer.php', 'inc/schema.php', 'inc/partials.php']);
$pageDate   = fn($f) => max($sharedDate, $maxMtime([$f]));

// 1. Static & legacy NCR pages (moved under /ambulance/)
$add('/', $pageDate('index.php'), '1.0', '/assets/img/emergency-ambulance.webp');
foreach (['delhi', 'gurgaon', 'noida', 'ghaziabad', 'faridabad', 'greater-noida', 'delhi/dwarka'] as $p) {
    $add("/ambulance/$p/", $pageDate("ambulance/$p/index.php"), '0.9', '/assets/img/emergency-ambulance.webp');
}
$add('/contact', $pageDate('contact.php'), '0.6');
$add('/work-with-us', $pageDate('work-with-us.php'), '0.5');
$add('/html-sitemap', $pageDate('html-sitemap.php'), '0.4');
foreach (['privacy-policy', 'terms-and-conditions', 'disclaimer'] as $p) {
    $add("/$p.php", $pageDate("$p.php"), '0.3');
}

// 2. Location pages (/ambulance/...) — prefer physical folder index.php mtime when present
// Only pages whose release date has passed are listed (data/release-schedule.php); their lastmod is
// never earlier than the day their noindex tag came off, so Google re-crawls each batch promptly.
$locMod = max($sharedDate, $maxMtime(array_merge([
    'data/india.php', 'data/services.php', 'data/release-schedule.php',
    'inc/locations.php', 'templates/loc-india.php', 'templates/loc-state.php',
    'templates/loc-state-service.php', 'templates/loc-district.php', 'templates/loc-district-service.php',
], array_map(fn($f) => substr($f, strlen($root) + 1), array_merge(glob($root . '/data/local/*.php') ?: [], glob($root . '/data/states/*.php') ?: [])))));
$folderDate = fn($urlPath, $fallback) => max($sharedDate, is_file($root . $urlPath . 'index.php') ? date('Y-m-d', filemtime($root . $urlPath . 'index.php')) : $fallback);
$relDate = fn($u, $st, $type, $ds = null) => max($folderDate($u, $locMod), (string)loc_release_date($st, $type, $ds));
$svcs = loc_services();
$add(url_india(), $folderDate(url_india(), $locMod), '0.9', '/assets/img/emergency-ambulance.webp');
$add(url_dead_body_india(), $folderDate(url_dead_body_india(), $locMod), '0.9', '/assets/img/patient-transfer.webp');
foreach (loc_published_states() as $s) {
    if (loc_is_indexable($s['slug'], 'state')) {
        $prio = $s['slug'] === 'uttar-pradesh' ? '0.9' : '0.8';
        $add(url_state($s), $relDate(url_state($s), $s['slug'], 'state'), $prio, '/assets/img/emergency-ambulance.webp');
    }
    foreach ($svcs as $slug => $sv) {
        if (loc_is_indexable($s['slug'], 'state-service', null, $slug)) {
            $u = url_state_service($s, $slug);
            $add($u, $relDate($u, $s['slug'], 'state-service'), '0.6', $sv['image'] ?? null);
        }
    }
    if (loc_is_indexable($s['slug'], 'state-service', null, 'dead-body-ambulance')) {
        $u = url_dead_body_state($s);
        $add($u, $relDate($u, $s['slug'], 'state-service'), '0.7', '/assets/img/patient-transfer.webp');
    }
    if (loc_single_district($s)) continue;   // district URLs redirect to the hub
    foreach ($s['districts'] as $d) {
        if (loc_is_indexable($s['slug'], 'district', $d['slug'])) {
            $u = url_district($s, $d);
            $add($u, $relDate($u, $s['slug'], 'district', $d['slug']), '0.7', '/assets/img/emergency-ambulance.webp');
        }
        foreach ($svcs as $slug => $sv) {
            if (loc_is_indexable($s['slug'], 'district-service', $d['slug'], $slug)) {
                $u = url_district_service($s, $d, $slug);
                $add($u, $relDate($u, $s['slug'], 'district-service', $d['slug']), '0.5', $sv['image'] ?? null);
            }
        }
        if (loc_is_indexable($s['slug'], 'district-service', $d['slug'], 'dead-body-ambulance')) {
            $u = url_dead_body_district($s, $d);
            $add($u, $relDate($u, $s['slug'], 'district-service', $d['slug']), '0.6', '/assets/img/patient-transfer.webp');
        }
    }
}

// 3. District-to-Delhi routes (/ambulance/ — UP, Bihar, Jharkhand)
$aiimsMod = max($sharedDate, $maxMtime([
    'data/india.php', 'data/aiims_routes.php', 'inc/aiims.php',
    'templates/aiims-index.php', 'templates/aiims-state.php', 'templates/aiims-route.php',
]));
foreach (AIIMS_STATES as $stSlug) {
    $su = aiims_url_state($stSlug);
    $add($su, $folderDate($su, $aiimsMod), '0.9', '/assets/img/icu-ambulance.webp');
    foreach (aiims_routes_for_state($stSlug) as $r) {
        $add($r['url'], $folderDate($r['url'], $aiimsMod), '0.8', '/assets/img/icu-ambulance.webp');
    }
}

// 3a. District-to-Lucknow routes: the hub, plus each route page from its release date (data/routes/to-lucknow-release.php).
require_once $root . '/inc/lucknow.php';
$lkoMod = $maxMtime(['templates/to-lucknow-page.php', 'templates/lucknow-form.php', 'inc/lucknow.php', 'data/routes/destinations/to-lucknow-measured.php']);
$add(lko_hub_url(), max($sharedDate, $lkoMod, $maxMtime([ltrim(lko_hub_url(), '/') . 'index.php'])), '0.8', '/assets/img/icu-ambulance.webp');
foreach (lko_slugs() as $ls) {
    if (!lko_is_indexable($ls)) continue;
    $relStamp = (!defined('STAGED_INDEXING') || !STAGED_INDEXING) ? '' : lko_release_date($ls);
    $add(lko_url($ls), max($sharedDate, $lkoMod, $relStamp, $maxMtime([ltrim(lko_url($ls), '/') . 'index.php'])), '0.7', '/assets/img/icu-ambulance.webp');
}

// 2b. Noida sector pages: the directory, plus each sector page from its release date (data/noida/release.php).
require_once $root . '/inc/noida.php';
$nsMod = $maxMtime(['templates/noida-sector.php', 'inc/noida.php', 'data/noida/measured.json']);
$add('/ambulance/noida/sectors/', max($sharedDate, $nsMod, $maxMtime(['ambulance/noida/sectors/index.php'])), '0.8');
foreach (noida_release() as $relOn => $list) foreach ($list as $sn) {
    if (noida_is_indexable($sn)) {
        $relStamp = (!defined('STAGED_INDEXING') || !STAGED_INDEXING) ? '' : $relOn;
        $add(noida_url($sn), max($sharedDate, $nsMod, $relStamp, $maxMtime(['ambulance/noida/sector-' . strtolower($sn) . '/index.php'])), '0.6', '/assets/img/noida/sector-' . strtolower($sn) . '.svg');
    }
}
if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) {
    foreach (glob($root . '/ambulance/noida/sector-*/index.php') ?: [] as $nf) {
        $sn = substr(basename(dirname($nf)), strlen('sector-'));
        if (noida_is_indexable($sn)) $add(noida_url($sn), max($sharedDate, $nsMod, date('Y-m-d', filemtime($nf))), '0.6', '/assets/img/noida/sector-' . strtolower($sn) . '.svg');
    }
}

// 3b. Delhi-to-destination route pages (data/routes/pages): only published pages that are not held back with 'index' => false.
require_once $root . '/inc/routes.php';
$childLive = [];   // a hub's list of links changes when one of its pages goes live (daily release): count that as a change of the hub
foreach (route_pages() as $cSlug => $cp) {
    if (!route_is_published($cSlug) || empty($cp['published_on'])) continue;
    foreach (($cp['parents'] ?? []) as $par) $childLive[$par] = max($childLive[$par] ?? '', $cp['published_on']);
}
foreach (route_pages() as $slug => $rp) {
    if (!route_is_indexable($slug)) continue;
    $rMod = max($sharedDate, $rp['updated'] ?? '', $rp['published_on'] ?? '', $childLive[$slug] ?? '', date('Y-m-d', filemtime($rp['_file'])), $maxMtime(['templates/route-page.php', 'inc/routes.php']));
    $add(route_url($slug), $rMod, ($rp['type'] ?? '') === 'hub' ? '0.9' : '0.8', $rp['hero']['img'] ?? null);
}

// 4. First-Aid Blog (/blog/ & articles)
$blogMod = max($sharedDate, $maxMtime(['blog/_inc/blog.php', 'blog/_inc/post-top.php', 'blog/_inc/post-bottom.php', 'blog/index.php']));
$add('/blog/', $blogMod, '0.7', '/assets/blog/blog-cover.jpg');
if (is_file($root . '/blog/_inc/blog.php')) {
    require_once $root . '/blog/_inc/blog.php';
    if (function_exists('all_posts') && function_exists('post_url')) {
        foreach (all_posts() as $slug => $p) {
            $pMod = max($blogMod, $p['updated'] ?? $mtime = $maxMtime(["blog/$slug.php"]));
            $img = function_exists('post_image') ? post_image($slug, '', 'jpg') : null;
            $add(post_url($slug), $pMod, '0.6', $img);
        }
    }
}
