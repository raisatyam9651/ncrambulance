<?php
/**
 * Location data helpers shared by location.php, footer.php and sitemap.php.
 */
require_once __DIR__ . '/../config.php';

function loc_slug($s) {
    $s = strtolower(trim($s));
    $s = str_replace(['&', '.'], ['and', ''], $s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

/** All states, normalised: districts keyed by slug, each with name / hq / division. */
function loc_states() {
    static $states = null;
    if ($states !== null) return $states;
    $raw = require __DIR__ . '/../data/india.php';
    $states = [];
    foreach ($raw as $sslug => $st) {
        $st['slug'] = $sslug;
        $st['override'] = $st['override'] ?? [];
        $st['aliases'] = $st['aliases'] ?? [];
        $st['hubs'] = $st['hubs'] ?? [];
        $st['group_label'] = isset($st['divisions']) ? 'division' : '';
        $groups = isset($st['divisions'])
            ? $st['divisions']
            : ['' => ['districts' => $st['districts']]];
        $districts = [];
        foreach ($groups as $div => $g) {
            foreach ($g['districts'] as $entry) {
                $parts = explode('|', $entry);
                $name = $parts[0];
                $slug = loc_slug($name);
                $districts[$slug] = [
                    'slug'     => $slug,
                    'name'     => $name,
                    'hq'       => $parts[1] ?? '',
                    'division' => $div,
                    'hubs'     => $g['hubs'] ?? [],
                    'airport'  => $g['airport'] ?? '',
                ];
            }
        }
        // Optional regional data for flat-list states: data/states/{state}.php
        // (referral hubs, district groups with hubs + airport, hub-page article, extra FAQs, inter-state routes).
        $regionFile = __DIR__ . '/../data/states/' . $sslug . '.php';
        if (is_file($regionFile)) {
            $R = require $regionFile;
            $st['hubs'] = ($R['hubs'] ?? []) + $st['hubs'];
            foreach (['article', 'faqs', 'routes_to', 'govt_number'] as $k) if (isset($R[$k])) $st[$k] = $R[$k];
            if (!isset($st['divisions']) && !empty($R['groups'])) {
                $st['group_label'] = $R['group_label'] ?? 'region';
                foreach ($R['groups'] as $gname => $g) {
                    foreach ($g['districts'] ?? [] as $ds) {
                        if (!isset($districts[$ds])) continue;
                        $districts[$ds]['division'] = $gname;
                        $districts[$ds]['hubs']     = $g['hubs'] ?? [];
                        $districts[$ds]['airport']  = $g['airport'] ?? '';
                    }
                }
            }
            // Per-district exceptions inside a group: 'district_overrides' => [slug => ['hubs' => [...], 'airport' => '...']]
            foreach ($R['district_overrides'] ?? [] as $ds => $ov) {
                if (!isset($districts[$ds])) continue;
                foreach (['hubs', 'airport'] as $k) if (isset($ov[$k])) $districts[$ds][$k] = $ov[$k];
            }
        }
        // Optional hand-written local content: data/local/{state}.php => [district-slug => [...]]
        $localFile = __DIR__ . '/../data/local/' . $sslug . '.php';
        $local = is_file($localFile) ? require $localFile : [];
        foreach ($districts as $k => $_) $districts[$k]['local'] = $local[$k] ?? [];
        uasort($districts, fn($a, $b) => strcmp($a['name'], $b['name']));
        $st['districts'] = $districts;
        $states[$sslug] = $st;
    }
    return $states;
}

function loc_state($slug) { $all = loc_states(); return $all[$slug] ?? null; }
function loc_is_published($slug) { return in_array($slug, PUBLISHED_STATES, true); }

// ------------------------------------------------------------------ Staged indexing (release schedule)
/** data/release-schedule.php: [state => ['hub' => N, 'services' => N, 'districts' => [slug => [N, N]]]] (batch numbers). */
function loc_release_schedule() {
    static $r = null;
    if ($r === null) {
        $f = __DIR__ . '/../data/release-schedule.php';
        $r = is_file($f) ? require $f : [];
    }
    return $r;
}
/** Batch number of a page: 0 = already indexed (legacy), N = released on batch N's date, null = not scheduled. */
function loc_release_batch($stateSlug, $type, $districtSlug = null) {
    $R = loc_release_schedule()[$stateSlug] ?? [];
    switch ($type) {
        case 'state':            $b = $R['hub'] ?? null; break;
        case 'state-service':    $b = $R['services'] ?? null; break;
        case 'district':         $b = $R['districts'][$districtSlug][0] ?? null; break;
        case 'district-service': $b = $R['districts'][$districtSlug][1] ?? null; break;
        default:                 $b = null;
    }
    if ($b === null && in_array($stateSlug, LEGACY_INDEXED_STATES, true)) return 0;
    return $b;
}
function loc_tz() { return new DateTimeZone('Asia/Kolkata'); }
/** Release date (Y-m-d) of batch N. */
function loc_batch_date($batch) {
    $d = new DateTime(RELEASE_START, loc_tz());
    if ($batch > 0) $d->modify('+' . ((int)$batch * RELEASE_EVERY_DAYS) . ' days');
    return $d->format('Y-m-d');
}
/** Today in India. CLI checks can simulate a date with LOC_TODAY=YYYY-MM-DD. */
function loc_today() {
    $sim = PHP_SAPI === 'cli' ? getenv('LOC_TODAY') : false;
    return $sim ?: (new DateTime('now', loc_tz()))->format('Y-m-d');
}
/** Y-m-d the page loses its noindex tag, or null (legacy page / staged indexing disabled). */
function loc_release_date($stateSlug, $type, $districtSlug = null) {
    if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) return null;
    $b = loc_release_batch($stateSlug, $type, $districtSlug);
    return $b ? loc_batch_date($b) : null;
}
function loc_is_released($stateSlug, $type, $districtSlug = null) {
    if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) return true;
    $b = loc_release_batch($stateSlug, $type, $districtSlug);
    if ($b === null) return false;
    if ($b > 0 && RELEASE_MAX_BATCH !== null && $b > RELEASE_MAX_BATCH) return false;
    return $b === 0 || loc_today() >= loc_batch_date($b);
}

function loc_is_indexable($stateSlug, $type, $districtSlug = null, $svcSlug = null) {
    if (!loc_is_published($stateSlug)) return false;
    if (!loc_is_released($stateSlug, $type, $districtSlug)) return false;
    if (!defined('LIVE_DISTRICTS') || !isset(LIVE_DISTRICTS[$stateSlug])) return true;
    if ($type === 'state') return true;
    if ($type === 'state-service') return defined('LIVE_STATE_SERVICES') && in_array($svcSlug, LIVE_STATE_SERVICES, true);
    return in_array($districtSlug, LIVE_DISTRICTS[$stateSlug], true);
}
// ------------------------------------------------------------------ SEO split tests (data/seo-tests.php)
function loc_seo_tests() {
    static $t = null;
    if ($t === null) { $f = __DIR__ . '/../data/seo-tests.php'; $t = is_file($f) ? require $f : []; }
    return $t;
}
/** Bucket ('A'/'B') of a URL in a test, or null when the page is not part of it. */
function loc_ab_bucket($testId, $type, $stateSlug, $path) {
    $t = loc_seo_tests()[$testId] ?? null;
    if (!$t || $t['type'] !== $type || in_array($stateSlug, LEGACY_INDEXED_STATES, true)) return null;
    if (!empty($t['winner'])) return $t['winner'];
    $keys = array_keys($t['variants']);
    return $keys[abs(crc32($testId . '|' . $path)) % count($keys)];
}
/** Title for a page under test; $default when no running test covers it. */
function loc_ab_title($type, $stateSlug, $path, $default, array $vars) {
    foreach (loc_seo_tests() as $id => $t) {
        $b = loc_ab_bucket($id, $type, $stateSlug, $path);
        if ($b === null) continue;
        $vars += ['phone' => PHONE_NUMBER];
        $repl = [];
        foreach ($vars as $k => $v) $repl['{' . $k . '}'] = $v;
        return strtr($t['variants'][$b], $repl);
    }
    return $default;
}

/** Regions of India used to group states on the home page and the /ambulance/ index. */
function loc_regions() {
    return [
        'North India'       => ['delhi', 'haryana', 'uttar-pradesh', 'punjab', 'chandigarh', 'rajasthan', 'uttarakhand', 'himachal-pradesh', 'jammu-and-kashmir', 'ladakh'],
        'East India'        => ['bihar', 'jharkhand', 'west-bengal', 'odisha'],
        'Central India'     => ['madhya-pradesh', 'chhattisgarh'],
        'West India'        => ['maharashtra', 'gujarat', 'goa', 'dadra-and-nagar-haveli-and-daman-and-diu'],
        'South India'       => ['karnataka', 'tamil-nadu', 'telangana', 'andhra-pradesh', 'kerala', 'puducherry'],
        'North-East India'  => ['assam', 'arunachal-pradesh', 'manipur', 'meghalaya', 'mizoram', 'nagaland', 'sikkim', 'tripura'],
        'Island territories' => ['andaman-and-nicobar-islands', 'lakshadweep'],
    ];
}
/** [region => [state, ...]] for published states only. */
function loc_published_by_region() {
    $out = [];
    foreach (loc_regions() as $region => $slugs) {
        foreach ($slugs as $sl) if (loc_is_published($sl) && ($s = loc_state($sl))) $out[$region][] = $s;
    }
    return $out;
}
function loc_published_states() {
    return array_filter(loc_states(), fn($s) => loc_is_published($s['slug']));
}

function loc_services() {
    static $svc = null;
    if ($svc === null) $svc = require __DIR__ . '/../data/services.php';
    return $svc;
}

function loc_dead_body_service() {
    static $db = null;
    if ($db === null) $db = require __DIR__ . '/../data/dead-body-ambulance.php';
    return $db;
}

/** "Sant Kabir Nagar (Khalilabad)" — used in H1/titles so both names rank. */
function loc_label($d) {
    return $d['hq'] && stripos($d['name'], $d['hq']) === false ? $d['name'] . ' (' . $d['hq'] . ')' : $d['name'];
}

// ------------------------------------------------------------------ URLs (always with trailing slash)
function url_india() { return '/ambulance/'; }
function url_state($s) {
    return $s['state_override'] ?? '/ambulance/' . $s['slug'] . '/';
}
/** Single-district UTs (Chandigarh, Lakshadweep): the state hub IS the district page. */
function loc_single_district($s) { return count($s['districts']) === 1; }
function url_district($s, $d) {
    if (loc_single_district($s)) return url_state($s);
    return $s['override'][$d['slug']] ?? '/ambulance/' . $s['slug'] . '/' . $d['slug'] . '/';
}
function url_state_service($s, $svcSlug) {
    if ($svcSlug === 'dead-body-ambulance') return url_dead_body_state($s);
    return '/ambulance/' . $s['slug'] . '/' . $svcSlug . '/';
}
function url_district_service($s, $d, $svcSlug) {
    if ($svcSlug === 'dead-body-ambulance') return url_dead_body_district($s, $d);
    if (loc_single_district($s)) return url_state_service($s, $svcSlug);
    return '/ambulance/' . $s['slug'] . '/' . $d['slug'] . '/' . $svcSlug . '/';
}
function url_dead_body_india() { return '/dead-body-ambulance/'; }
function url_dead_body_state($s) { return '/dead-body-ambulance/' . $s['slug'] . '/'; }
function url_dead_body_district($s, $d) {
    if (loc_single_district($s)) return url_dead_body_state($s);
    return '/dead-body-ambulance/' . $s['slug'] . '/' . $d['slug'] . '/';
}
/** Free government ambulance number of a state (data/states 'govt_number'; 108 in most states, 102 in Delhi). */
function loc_govt_number($s) { return $s['govt_number'] ?? '108'; }
/** "division" / "region" wording for district groups. */
function loc_group_label($s) { return $s['group_label'] ?: 'division'; }
function abs_url($path) { return SITE_URL . $path; }

/** Deterministic variant picker so each page gets stable (not random-per-load) copy. */
function loc_pick($seed, array $options) {
    return $options[abs(crc32($seed)) % count($options)];
}

/** Districts in the same division; for flat states, alphabetical neighbours. Excludes the district itself. */
function loc_nearby($s, $d, $limit = 8) {
    $all = $s['districts'];
    if ($d['division'] !== '') {
        $same = array_filter($all, fn($x) => $x['division'] === $d['division'] && $x['slug'] !== $d['slug']);
        if (count($same) >= 2) return array_slice($same, 0, $limit, true);
    }
    $keys = array_keys($all);
    $i = array_search($d['slug'], $keys, true);
    $out = [];
    for ($k = 1; count($out) < $limit && ($i - $k >= 0 || $i + $k < count($keys)); $k++) {
        foreach ([$i - $k, $i + $k] as $j) {
            if ($j >= 0 && $j < count($keys) && count($out) < $limit) $out[$keys[$j]] = $all[$keys[$j]];
        }
    }
    return $out;
}

/** Human-readable referral hubs for a district (falls back to the state capital). */
function loc_hubs($s, $d) {
    $out = [];
    foreach ($d['hubs'] as $h) if (isset($s['hubs'][$h])) $out[] = $s['hubs'][$h];
    if (!$out) $out[] = $s['capital'] . ' (state capital) and other major cities with tertiary hospitals';
    return $out;
}

/** Typical inter-city referral destinations for a district: hub cities + state capital + Delhi, minus itself. */
function loc_routes($s, $d) {
    $capital = preg_replace('/\s*\(.*$/', '', $s['capital']);
    $cities = [];
    foreach ($d['hubs'] as $h) if (isset($s['hubs'][$h])) $cities[] = loc_hub_city($s['hubs'][$h]);
    $cities = array_values(array_unique(array_merge($cities, [$capital], $s['routes_to'] ?? ['Delhi'])));
    $hq = $d['hq'] ?: $d['name'];
    return array_values(array_filter($cities, fn($c) =>
        stripos($c, $d['name']) === false && stripos($c, $hq) === false && stripos($d['name'], $c) === false));
}

/** City part of a hub line: "Lucknow — KGMU, ..." or "Patna: AIIMS Patna, ..." -> "Lucknow" / "Patna". */
function loc_hub_city($hub) {
    return trim(preg_split('/\s+\x{2014}\s+|:\s/u', $hub, 2)[0]);
}

/** Indefinite article for a service name: "an ICU Ambulance", "a BLS Ambulance". */
function loc_an($phrase) { return preg_match('/^[AEIOU]/i', $phrase) ? 'an' : 'a'; }

/** Natural-language list: "A, B and C". */
function loc_join(array $items) {
    $items = array_values($items);
    if (count($items) <= 1) return $items[0] ?? '';
    $last = array_pop($items);
    return implode(', ', $items) . ' and ' . $last;
}

/** Replace {place} / {phone} tokens in service copy. */
function loc_fill($text, $place) {
    return strtr($text, ['{place}' => $place, '{phone}' => PHONE_DISPLAY]);
}

/**
 * Footer "We are also serving in these areas" context.
 * Pages set $GLOBALS['AREAS'] = loc_areas_for_state(...) before including footer.php.
 */
function loc_areas_for_state($stateSlug, $svcSlug = null, $currentDistrict = null) {
    $s = loc_state($stateSlug);
    if (!$s || !loc_is_published($stateSlug)) return null;  // never link to unpublished (404) pages
    $svc = $svcSlug ? (loc_services()[$svcSlug] ?? null) : null;
    $links = [];
    foreach ($s['districts'] as $d) {
        $links[] = [
            'href'    => $svc ? url_district_service($s, $d, $svcSlug) : url_district($s, $d),
            'text'    => ($svc ? $svc['name'] : 'Ambulance Service') . ' in ' . loc_label($d),
            'current' => $currentDistrict === $d['slug'],
        ];
    }
    return [
        'title'       => $svc ? $svc['name'] . ' — all districts of ' . $s['name'] : 'We are also serving in these areas of ' . $s['name'],
        'parent_href' => $svc ? url_state_service($s, $svcSlug) : url_state($s),
        'parent_text' => ($svc ? $svc['name'] : 'Ambulance Service') . ' in ' . $s['name'] . ' (' . count($s['districts']) . ' districts)',
        'links'       => $links,
        // Read by footer.php: its ambulance-type links point to this place's service pages.
        'ctx'         => ['state' => $stateSlug, 'district' => $currentDistrict, 'svc' => $svc ? $svcSlug : null],
    ];
}

/** Default footer context (home / legal / contact pages): every published state + NCR city pages. */
function loc_areas_default() {
    $links = [];
    foreach (loc_published_states() as $s) {
        $links[] = ['href' => url_state($s), 'text' => 'Ambulance Service in ' . $s['name'], 'current' => false];
    }
    foreach ([
        ['/ambulance/delhi/', 'Delhi'], ['/ambulance/noida/', 'Noida'], ['/ambulance/greater-noida/', 'Greater Noida'],
        ['/ambulance/ghaziabad/', 'Ghaziabad'], ['/ambulance/gurgaon/', 'Gurgaon'], ['/ambulance/faridabad/', 'Faridabad'],
        ['/ambulance/delhi/dwarka/', 'Dwarka'],
    ] as [$h, $t]) {
        $links[] = ['href' => $h, 'text' => 'Ambulance Service in ' . $t, 'current' => false];
    }
    return [
        'title'       => 'We are also serving in these areas',
        'parent_href' => url_india(),
        'parent_text' => 'All locations across India',
        'links'       => $links,
    ];
}
