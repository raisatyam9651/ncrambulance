<?php
/**
 * HTML sitemap, served at /html-sitemap: every page of the XML sitemap as a readable, grouped list of links.
 * The pages come from inc/sitemap-urls.php, so new pages appear here on their own.
 */
require_once __DIR__ . '/inc/partials.php';
require __DIR__ . '/inc/sitemap-urls.php';   // fills $urls

$left = $urls;   // pages not printed yet; anything still here at the end goes under "Other pages"
/** [path, label] pairs → list of links, keeping only paths that are in the sitemap. */
$links = function (array $items) use ($urls, &$left) {
    $html = '';
    foreach ($items as [$path, $label]) {
        if (!isset($urls[$path])) continue;
        unset($left[$path]);
        $html .= '<li><a href="' . e($path) . '">' . e($label) . '</a></li>';
    }
    return $html === '' ? '' : '<ul class="sm-list">' . $html . '</ul>';
};

$sections = [];   // id => [heading, html]
$sections['main'] = ['Main pages', $links([
    ['/', 'Home'], ['/ambulance/', 'Ambulance locations in India'], ['/blog/', 'First aid blog'], ['/contact', 'Contact us'],
    ['/work-with-us', 'Register your ambulance'], ['/privacy-policy.php', 'Privacy policy'],
    ['/terms-and-conditions.php', 'Terms and conditions'], ['/disclaimer.php', 'Disclaimer'], ['/html-sitemap', 'Sitemap'],
])];
$sections['delhi-ncr'] = ['Delhi NCR', $links([
    ['/ambulance/delhi/', 'Ambulance Service in Delhi'], ['/ambulance/delhi/dwarka/', 'Ambulance Service in Dwarka'],
    ['/ambulance/gurgaon/', 'Ambulance Service in Gurgaon'], ['/ambulance/noida/', 'Ambulance Service in Noida'],
    ['/ambulance/greater-noida/', 'Ambulance Service in Greater Noida'], ['/ambulance/ghaziabad/', 'Ambulance Service in Ghaziabad'],
    ['/ambulance/faridabad/', 'Ambulance Service in Faridabad'],
])];

// Noida sectors
$sectors = [];
foreach (array_keys($urls) as $u) if (preg_match('#^/ambulance/noida/sector-([^/]+)/$#', $u, $m)) $sectors[$u] = 'Ambulance in Noida Sector ' . strtoupper($m[1]);
asort($sectors, SORT_NATURAL);
$sections['noida-sectors'] = ['Noida sectors', $links(array_merge(
    [['/ambulance/noida/sectors/', 'All Noida sectors and nearest hospitals']],
    array_map(null, array_keys($sectors), array_values($sectors))
))];

// Delhi-to-destination pages, the state hub first
$out = [];
foreach (route_pages() as $slug => $p) $out[] = [route_url($slug), ($p['crumb'] ?? $p['h1']) . ' Ambulance', ($p['type'] ?? '') === 'hub' ? 0 : 1];
usort($out, fn($a, $b) => [$a[2], $a[1]] <=> [$b[2], $b[1]]);
$sections['from-delhi'] = ['Ambulance from Delhi', $links($out)];

// States: hub, services, districts, district services, routes to Delhi
$states = loc_published_states();
uasort($states, fn($a, $b) => strcmp($a['name'], $b['name']));
$svcs = loc_services();
$html = '';
foreach ($states as $s) {
    $before = count($left);
    $block = $links(array_merge(
        [[url_state($s), 'Ambulance Service in ' . $s['name']]],
        array_map(fn($k) => [url_state_service($s, $k), $svcs[$k]['name'] . ' in ' . $s['name']], array_keys($svcs))
    ));
    if (!loc_single_district($s)) {
        $list = $links(array_map(fn($d) => [url_district($s, $d), 'Ambulance Service in ' . $d['name']], array_values($s['districts'])));
        if ($list) $block .= '<h4>Districts</h4>' . $list;
        $bySvc = '';
        foreach ($s['districts'] as $d) {
            $list = $links(array_map(fn($k) => [url_district_service($s, $d, $k), $svcs[$k]['name'] . ' in ' . $d['name']], array_keys($svcs)));
            if ($list) $bySvc .= '<details class="sm-sub"><summary>Services in ' . e($d['name']) . '</summary>' . $list . '</details>';
        }
        if ($bySvc) $block .= '<h4>Services by district</h4>' . $bySvc;
    }
    $list = $links(array_map(fn($r) => [$r['url'], $r['city'] . ' to Delhi Ambulance'], array_values(aiims_routes_for_state($s['slug']))));
    if ($list) $block .= '<h4>' . e($s['name']) . ' to Delhi</h4>' . $list;
    if ($s['slug'] === 'uttar-pradesh') {
        $list = $links(array_merge([[lko_hub_url(), 'Ambulance to Lucknow: all districts']], array_map(fn($x) => [lko_url($x), lko_name($x) . ' to Lucknow Ambulance'], lko_slugs())));
        if ($list) $block .= '<h4>Uttar Pradesh to Lucknow</h4>' . $list;
    }
    $n = substr_count($block, '<li>');
    if ($n) $html .= '<details class="sm-state"><summary><h3>' . e($s['name']) . '</h3> <span>' . $n . ' page' . ($n === 1 ? '' : 's') . '</span></summary>' . $block . '</details>';
}
$sections['states'] = ['States and districts', $html];

// Blog, by category
$posts = [];
foreach (all_posts() as $slug => $p) $posts[$p['category']][] = [post_url($slug), $p['title']];
$html = '';
foreach (BLOG_CATEGORIES as $k => $c) if (!empty($posts[$k]) && ($list = $links($posts[$k]))) $html .= '<h3>' . e($c['name']) . '</h3>' . $list;
$sections['first-aid'] = ['First aid guides', $html];

if ($left) $sections['other'] = ['Other pages', $links(array_map(fn($u) => [$u, ucwords(str_replace(['-', '/'], ' ', trim(preg_replace('/\.php$/', '', $u), '/')))], array_keys($left)))];
$sections = array_filter($sections, fn($x) => $x[1] !== '');

$static_page    = true;
$page_title     = 'Sitemap: All Ambulance Service Pages - ' . PHONE_NUMBER;
$page_desc      = 'Find any page on ' . BRAND . ': Delhi NCR, states and districts, routes from Delhi, Noida sectors and first aid guides. Call ' . PHONE_DISPLAY . ' 24/7.';
$page_canonical = '/html-sitemap';
$crumbs = p_crumbs([['Home', '/'], ['Sitemap', $page_canonical]], $schemaCrumbs);
$page_schema = [schema_webpage($page_canonical, $page_title, $page_desc, 'CollectionPage'), $schemaCrumbs];
include __DIR__ . '/header.php';
?>
<main class="ns ns--wide">
<section class="ns-hero"><div class="lp-wrap">
  <?= $crumbs ?>
  <h1 class="lp-h1">Sitemap</h1>
  <p class="lp-lead"><?= number_format(count($urls)) ?> pages, grouped by place and topic. Open a state to see its services and districts.</p>
  <nav class="sm-jump" aria-label="Sections of this sitemap"><?php foreach ($sections as $id => [$h]): ?><a href="#<?= $id ?>"><?= e($h) ?></a><?php endforeach; ?></nav>
</div></section>
<section class="ns-sec"><div class="lp-wrap">
<?php foreach ($sections as $id => [$h, $body]): ?>
  <div class="sm-sec" id="<?= $id ?>"><h2 class="ns-h2"><?= e($h) ?></h2><?= $body ?></div>
<?php endforeach; ?>
</div></section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
