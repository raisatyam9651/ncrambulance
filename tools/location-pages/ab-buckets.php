<?php
/**
 * Export SEO split-test buckets for Search Console analysis.
 *   php tools/location-pages/ab-buckets.php > docs/seo/ab-district-title-buckets.csv
 * Columns: url, state, district, bucket, release_date, title
 * In Search Console > Performance > Pages, filter by these URLs (or a regex built from them) per bucket,
 * and compare CTR / clicks / average position between buckets within the same release batch.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../../inc/locations.php';
$out = fopen('php://output', 'w');
fputcsv($out, ['url', 'state', 'district', 'bucket', 'release_date', 'title'], ',', '"', '');
foreach (loc_seo_tests() as $id => $t) {
    if ($t['type'] !== 'district') continue;
    foreach (loc_published_states() as $s) {
        if (loc_single_district($s)) continue;
        foreach ($s['districts'] as $d) {
            if (isset($s['override'][$d['slug']])) continue;
            $u = url_district($s, $d);
            $b = loc_ab_bucket($id, 'district', $s['slug'], $u);
            if ($b === null) continue;
            $label = loc_label($d);
            $title = loc_ab_title('district', $s['slug'], $u, '', ['label' => $label, 'name' => $d['name'], 'state' => $s['name']]);
            fputcsv($out, [SITE_URL . $u, $s['name'], $d['name'], $b, loc_release_date($s['slug'], 'district', $d['slug']), $title], ',', '"', '');
        }
    }
}
