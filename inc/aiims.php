<?php
/**
 * Helpers for District-to-Delhi ambulance route pages under /ambulance/.
 */
require_once __DIR__ . '/locations.php';

const AIIMS_STATES = ['uttar-pradesh', 'bihar', 'jharkhand'];

function aiims_data() {
    static $d = null;
    if ($d === null) $d = require __DIR__ . '/../data/aiims_routes.php';
    return $d;
}

/**
 * All district-to-Delhi routes for a state, keyed by district slug in data/india.php.
 * Applies canonical city slugs (e.g. motihari for East Champaran, kanpur for Kanpur Nagar).
 */
function aiims_routes_for_state($stateSlug) {
    static $cache = [];
    if (isset($cache[$stateSlug])) return $cache[$stateSlug];
    $s = loc_state($stateSlug);
    if (!$s || !in_array($stateSlug, AIIMS_STATES, true)) return $cache[$stateSlug] = [];

    $meta = aiims_data();
    $overrides = $meta['city_slugs'][$stateSlug] ?? [];
    $out = [];

    foreach ($s['districts'] as $d) {
        $dSlug = $d['slug'];
        $ovr = $overrides[$dSlug] ?? null;
        $routeSlug = $ovr['slug'] ?? $dSlug;
        $cityName  = $ovr['name'] ?? $d['name'];
        $altName   = $ovr['alt']  ?? ($d['hq'] && stripos($d['name'], $d['hq']) === false ? $d['hq'] : '');

        $corridor  = '';
        $airport   = $d['airport'] ?? '';
        $hospitals = '';

        if ($stateSlug === 'uttar-pradesh') {
            $corridor  = $meta['up_corridors'][$d['division']] ?? 'Expressway & National Highway network toward Delhi NCR';
            $hospitals = implode('; ', loc_hubs($s, $d));
        } elseif ($stateSlug === 'bihar') {
            foreach ($meta['bihar_regions'] as $reg) {
                if (in_array($dSlug, $reg['districts'], true)) {
                    $corridor  = $reg['corridor'];
                    $airport   = $reg['airport'];
                    $hospitals = $reg['hospitals'];
                    break;
                }
            }
        } elseif ($stateSlug === 'jharkhand') {
            foreach ($meta['jharkhand_regions'] as $reg) {
                if (in_array($dSlug, $reg['districts'], true)) {
                    $corridor  = $reg['corridor'];
                    $airport   = $reg['airport'];
                    $hospitals = $reg['hospitals'];
                    break;
                }
            }
        }

        $out[$dSlug] = [
            'state_slug'  => $stateSlug,
            'state_name'  => $s['name'],
            'district'    => $d,
            'd_slug'      => $dSlug,
            'route_slug'  => $routeSlug,
            'city'        => $cityName,
            'alt_name'    => $altName,
            'url'         => '/ambulance/' . $stateSlug . '/' . $routeSlug . '-to-delhi-ambulance/',
            'corridor'    => $corridor,
            'airport'     => $airport,
            'hospitals'   => $hospitals,
        ];
    }

    uasort($out, fn($a, $b) => strcmp($a['city'], $b['city']));
    return $cache[$stateSlug] = $out;
}

function aiims_url_index() { return '/ambulance/'; }
function aiims_url_state($stateSlug) { return '/ambulance/' . $stateSlug . '/'; }

/** Lookup a route by URL token `<token>`. Returns [$route, $isAlias]. */
function aiims_find_route($stateSlug, $token) {
    $routes = aiims_routes_for_state($stateSlug);
    if (!$routes) return [null, false];

    foreach ($routes as $r) {
        if ($r['route_slug'] === $token) return [$r, false];
    }
    $meta = aiims_data();
    $aliases = $meta['aliases'][$stateSlug] ?? [];
    if (isset($aliases[$token]) && isset($routes[$aliases[$token]])) {
        return [$routes[$aliases[$token]], true];
    }
    if (isset($routes[$token])) {
        return [$routes[$token], $routes[$token]['route_slug'] !== $token];
    }
    return [null, false];
}

/** Nearby Delhi routes in the same state for internal linking. */
function aiims_nearby_routes($stateSlug, $currentDSlug, $limit = 8) {
    $s = loc_state($stateSlug);
    $routes = aiims_routes_for_state($stateSlug);
    if (!$s || !isset($s['districts'][$currentDSlug])) return [];
    $nearby = loc_nearby($s, $s['districts'][$currentDSlug], $limit);
    $out = [];
    foreach ($nearby as $dSlug => $_) {
        if (isset($routes[$dSlug])) $out[] = $routes[$dSlug];
    }
    if (count($out) < $limit) {
        foreach ($routes as $dSlug => $r) {
            if ($dSlug !== $currentDSlug && !isset($nearby[$dSlug])) {
                $out[] = $r;
                if (count($out) >= $limit) break;
            }
        }
    }
    return $out;
}

/** Footer "We are also serving in these areas" dropdown context for /ambulance/ pages. */
function aiims_areas_context($stateSlug = null, $currentRouteSlug = null) {
    if ($stateSlug && in_array($stateSlug, AIIMS_STATES, true)) {
        $s = loc_state($stateSlug);
        $routes = aiims_routes_for_state($stateSlug);
        $links = [];
        foreach ($routes as $r) {
            $links[] = [
                'href'    => $r['url'],
                'text'    => $r['city'] . ' to Delhi Ambulance',
                'current' => $currentRouteSlug === $r['route_slug'],
            ];
        }
        return [
            'title'       => 'All ' . $s['name'] . ' to Delhi ambulance routes',
            'parent_href' => aiims_url_state($stateSlug),
            'parent_text' => $s['name'] . ' to Delhi Ambulance (' . count($routes) . ' districts)',
            'links'       => $links,
        ];
    }

    $links = [];
    foreach (AIIMS_STATES as $stSlug) {
        foreach (aiims_routes_for_state($stSlug) as $r) {
            $links[] = [
                'href'    => $r['url'],
                'text'    => $r['city'] . ' to Delhi Ambulance',
                'current' => false,
            ];
        }
    }
    return [
        'title'       => 'All UP, Bihar & Jharkhand to Delhi routes',
        'parent_href' => aiims_url_index(),
        'parent_text' => 'All ' . count($links) . ' districts to Delhi & NCR hospitals',
        'links'       => $links,
    ];
}

/** Top priority districts featured first on state & index hub pages. */
function aiims_featured_slugs($stateSlug) {
    return match ($stateSlug) {
        'uttar-pradesh' => ['gorakhpur', 'lucknow', 'varanasi', 'deoria', 'kushinagar', 'basti', 'azamgarh', 'ghazipur', 'mau', 'jaunpur', 'ballia', 'gonda', 'ayodhya', 'prayagraj', 'kanpur-nagar', 'agra', 'bareilly', 'jhansi', 'moradabad', 'sultanpur'],
        'bihar'         => ['patna', 'gaya', 'muzaffarpur', 'darbhanga', 'siwan', 'gopalganj', 'saran', 'east-champaran', 'west-champaran', 'madhubani', 'samastipur', 'begusarai', 'bhagalpur', 'purnia', 'katihar', 'araria', 'sitamarhi', 'nalanda', 'bhojpur', 'rohtas'],
        'jharkhand'     => ['ranchi', 'dhanbad', 'bokaro', 'hazaribagh', 'deoghar', 'giridih', 'dumka', 'east-singhbhum', 'palamu', 'garhwa', 'ramgarh', 'koderma'],
        default         => [],
    };
}
