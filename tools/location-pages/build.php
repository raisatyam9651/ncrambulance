<?php
/**
 * Builds the pending location-pages list.
 *
 *   php tools/location-pages/build.php
 *
 * Reads data/india.php (via inc/locations.php), the district corrections and roll-out plan in
 * tools/location-pages/plan.php, and the physical pages already in ambulance/. Writes:
 *   LOCATION-PAGES.md                  human-readable list, grouped by roll-out phase
 *   docs/location-pages-pending.csv    one row per pending page (import into Google Sheets to track)
 *
 * Re-run after every batch you publish: pages that now exist drop out of the list.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$root = dirname(__DIR__, 2);
require $root . '/config.php';
require $root . '/inc/locations.php';
$plan = require __DIR__ . '/plan.php';

$services = loc_services();
$states   = loc_states();
$today    = date('j M Y');

// ----------------------------------------------------------------------------- helpers
function page_exists($root, $url) {
    return is_file($root . rtrim($url, '/') . '/index.php') || engine_serves($url);
}
/** Pages rendered by the location engine (location.php) for a published state count as built. */
function engine_serves($url) {
    $p = array_values(array_filter(explode('/', trim($url, '/'))));
    if (($p[0] ?? '') !== 'ambulance' || count($p) < 2 || count($p) > 4) return false;
    $s = loc_state($p[1]);
    if (!$s || !loc_is_published($s['slug'])) return false;
    $svc = loc_services();
    if (count($p) === 2) return true;
    if (count($p) === 3) return isset($svc[$p[2]]) || isset($s['districts'][$p[2]]);
    return isset($s['districts'][$p[2]]) && isset($svc[$p[3]]);
}
function md_esc($s) { return str_replace('|', '\|', $s); }
function label_of($name, $hq) {
    return $hq !== '' && stripos($name, $hq) === false ? "$name ($hq)" : $name;
}
function svc_short_slug($slug) {
    return str_replace(['-ambulance', 'patient-transfer'], ['', 'transfer'], $slug);
}

// ----------------------------------------------------------------------------- district list per state (data + corrections)
$districtsByState = [];
foreach ($states as $sslug => $s) {
    $list = [];
    foreach ($s['districts'] as $d) {
        $list[$d['slug']] = ['slug' => $d['slug'], 'name' => $d['name'], 'hq' => $d['hq'], 'flag' => ''];
    }
    foreach ($plan['corrections'][$sslug]['add'] ?? [] as $entry) {
        [$name, $hq] = array_pad(explode('|', $entry['district']), 2, '');
        $slug = loc_slug($name);
        $list[$slug] = ['slug' => $slug, 'name' => $name, 'hq' => $hq, 'flag' => 'NEW: ' . $entry['note']];
    }
    foreach ($plan['corrections'][$sslug]['rename'] ?? [] as $old => $entry) {
        if (!isset($list[$old])) continue;
        [$name, $hq] = array_pad(explode('|', $entry['district']), 2, '');
        unset($list[$old]);
        $slug = loc_slug($name);
        $list[$slug] = ['slug' => $slug, 'name' => $name, 'hq' => $hq, 'flag' => 'RENAMED: ' . $entry['note']];
    }
    foreach ($plan['corrections'][$sslug]['remove'] ?? [] as $old => $note) {
        unset($list[$old]);
    }
    uasort($list, fn($a, $b) => strcmp($a['name'], $b['name']));
    $districtsByState[$sslug] = $list;
}

foreach ($plan['priority'] as $ss => $list) {
    foreach ($list as $slug) {
        if (!isset($districtsByState[$ss][$slug])) fwrite(STDERR, "WARNING: priority district '$slug' not found in $ss\n");
    }
}
$upgrade = $plan['upgrade'] ?? [];

// ----------------------------------------------------------------------------- page rows
$rows = [];      // every pending page (CSV)
$stats = [];     // per state counts
$stateOf = [];   // slug => phase
foreach ($plan['phases'] as $pn => $ph) foreach ($ph['states'] as $ss) $stateOf[$ss] = $pn;

$P  = PHONE_NUMBER;
$PD = PHONE_DISPLAY;

foreach ($districtsByState as $sslug => $dlist) {
    $s     = $states[$sslug];
    $sname = $s['name'];
    $n     = count($dlist);
    $phase = $stateOf[$sslug] ?? 0;
    $prio  = $plan['priority'][$sslug] ?? [];
    $st = ['total' => 0, 'live' => 0, 'pending' => 0, 'districts' => $n, 'pending_districts' => 0, 'upgrade' => []];

    $add = function ($type, $url, $district, $service, $title, $h1, $desc, $priority, $note = '')
        use (&$rows, &$st, $root, $sslug, $sname, $phase, $upgrade) {
        $st['total']++;
        if (page_exists($root, $url)) {
            $st['live']++;
            if (!empty($upgrade[$url])) $st['upgrade'][] = [$url, $upgrade[$url]];
            return;
        }
        $st['pending']++;
        $rows[] = [
            'phase' => $phase, 'state' => $sname, 'state_slug' => $sslug, 'type' => $type,
            'district' => $district, 'service' => $service, 'url' => $url,
            'title' => $title, 'title_len' => mb_strlen($title), 'h1' => $h1, 'meta_description' => $desc,
            'priority' => $priority, 'note' => $note, 'status' => 'Pending',
        ];
    };

    // Delhi's state page is the hand-built /ambulance/delhi/ — it exists, so it counts as live.
    $stateUrl = '/ambulance/' . $sslug . '/';
    $add('State hub', $stateUrl, '', '', "Ambulance Service in $sname - $P", "Ambulance Service in $sname",
        "24/7 Ambulance Service in $sname (all $n districts). Call or WhatsApp $PD for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances.",
        'A');

    foreach ($services as $svSlug => $sv) {
        $add('State × service', "/ambulance/$sslug/$svSlug/", '', $sv['name'], "{$sv['name']} in $sname - $P", "{$sv['name']} in $sname",
            "24/7 {$sv['name']} in $sname (all $n districts). Call or WhatsApp $PD for fast dispatch, trained crew & fare confirmed on call.", 'A');
    }

    // Single-district UTs (Chandigarh, Lakshadweep): the district page would duplicate the state hub, so skip it.
    $skipDistricts = in_array($sslug, $plan['single_district_skip'] ?? [], true);
    foreach ($skipDistricts ? [] : $dlist as $d) {
        $label = label_of($d['name'], $d['hq']);
        // Override = the district's main page lives at a city URL (e.g. Gurugram → /ambulance/gurgaon/).
        $override = $plan['overrides'][$sslug][$d['slug']] ?? $s['override'][$d['slug']] ?? null;
        $dUrl = $override ?? "/ambulance/$sslug/{$d['slug']}/";
        $dp = in_array($d['slug'], $prio, true) ? 'A' : 'B';
        $before = $st['pending'];
        $add('District', $dUrl, $d['name'], '', "Ambulance Service in $label - $P", "Ambulance Service in $label",
            "24/7 Ambulance Service in {$d['name']}, $sname. Call or WhatsApp $PD for emergency, ICU, ALS, BLS, cardiac & ventilator ambulances.",
            $dp, $d['flag'] . ($override && !page_exists($root, $override) ? ($d['flag'] ? ' · ' : '') . "Build at the city URL $override" : ''));
        foreach ($services as $svSlug => $sv) {
            $add('District × service', "/ambulance/$sslug/{$d['slug']}/$svSlug/", $d['name'], $sv['name'],
                "{$sv['name']} in $label - $P", "{$sv['name']} in $label",
                "24/7 {$sv['name']} in {$d['name']}, $sname. Call or WhatsApp $PD for fast dispatch, trained crew & fare confirmed on call.",
                $dp, $d['flag']);
        }
        if ($st['pending'] > $before) $st['pending_districts']++;
    }

    // Optional District-to-Delhi route pages (high-ticket long-distance transfers).
    if (in_array($sslug, $plan['route_states'], true)) {
        foreach ($dlist as $d) {
            $city  = $plan['route_city'][$sslug][$d['slug']] ?? $d['name'];
            $label = label_of($d['name'], $d['hq']);
            $rslug = loc_slug($city) . '-to-delhi-ambulance';
            $rUrl  = "/ambulance/$sslug/$rslug/";
            if (page_exists($root, $rUrl)) continue;
            $rows[] = [
                'phase' => $phase, 'state' => $sname, 'state_slug' => $sslug, 'type' => 'Route to Delhi',
                'district' => $d['name'], 'service' => '', 'url' => $rUrl,
                'title' => "$city to Delhi Ambulance - $P", 'title_len' => mb_strlen("$city to Delhi Ambulance - $P"),
                'h1' => ($city === $d['name'] ? $label : "$city ({$d['name']})") . ' to Delhi Ambulance Service',
                'meta_description' => "24/7 $city to Delhi Ambulance. Call or WhatsApp $PD for ICU, ventilator, oxygen & air ambulance to AIIMS, Safdarjung, RML, Medanta & Max.",
                'priority' => in_array($d['slug'], $prio, true) ? 'A' : 'B', 'note' => 'Optional route page', 'status' => 'Pending',
            ];
            $st['routes'] = ($st['routes'] ?? 0) + 1;
        }
    }
    $stats[$sslug] = $st;
}

// ----------------------------------------------------------------------------- sector pages
$sectorRows = [];
$seq = 0;
// New city pages that are not districts (parents for sector pages, or big cities inside a district).
foreach ($plan['city_pages'] ?? [] as $cp) {
    if (page_exists($root, $cp['url'])) continue;
    $title = "Ambulance Service in {$cp['name']} - $P";
    $sectorRows[] = [
        'phase' => $cp['phase'], 'state' => $cp['state'], 'state_slug' => $cp['state_slug'], 'type' => 'City page',
        'district' => $cp['name'], 'service' => '', 'url' => $cp['url'], 'seq' => $seq++,
        'title' => $title, 'title_len' => mb_strlen($title), 'h1' => "Ambulance Service in {$cp['name']}",
        'meta_description' => "24/7 Ambulance Service in {$cp['name']}. Call or WhatsApp $PD for emergency, ICU, ALS, BLS, cardiac & ventilator ambulances.",
        'priority' => 'A', 'note' => $cp['note'], 'status' => 'Pending',
    ];
}
foreach ($plan['sector_cities'] as $cslug => $c) {
    foreach ($c['sectors'] as $sec) {
        $sec      = (string)$sec;
        // '62' / '15A' / '13 (Manimajra)' → "Sector …"; names such as 'Phase 8' or 'Vashi' are used as they are.
        $secLabel = preg_match('/^\d+[A-Z]?( \(.+\))?$/', $sec) ? "Sector $sec" : $sec;
        $slug = loc_slug(preg_replace('/\s*\(.*\)$/', '', $secLabel));
        $url  = $c['base'] . $slug . '/';
        if (page_exists($root, $url)) continue;
        $title = "Ambulance Service in $secLabel, {$c['name']} - $P";
        $sectorRows[] = [
            'phase' => $c['phase'], 'state' => $c['state'], 'state_slug' => $c['state_slug'], 'type' => 'Sector / locality',
            'district' => $c['name'], 'service' => '', 'url' => $url, 'seq' => $seq++, 'label' => $secLabel,
            'title' => $title, 'title_len' => mb_strlen($title), 'h1' => "Ambulance Service in $secLabel, {$c['name']}",
            'meta_description' => "24/7 ambulance in $secLabel, {$c['name']}. Call or WhatsApp $PD for emergency, ICU, cardiac & ventilator ambulances. Driver number shared on call.",
            'priority' => in_array($sec, array_map('strval', $c['priority'] ?? []), true) ? 'A' : 'B', 'note' => $c['hospitals'][$sec] ?? '', 'status' => 'Pending',
        ];
    }
}
$allRows = array_merge($rows, $sectorRows);
$typeOrder = ['State hub' => 0, 'State × service' => 1, 'District' => 2, 'District × service' => 3, 'Route to Delhi' => 4, 'City page' => 5, 'Sector / locality' => 6];
$svcOrder  = array_flip(array_column($services, 'name'));
$sortKey   = fn($r) => [$r['phase'] ?: 9, $r['state'], $typeOrder[$r['type']] >= 4 ? $typeOrder[$r['type']] : 0,
                        in_array($r['type'], ['District', 'District × service'], true) ? $r['district'] : '', $typeOrder[$r['type']],
                        $svcOrder[$r['service']] ?? -1, $r['seq'] ?? 0, $r['url']];
usort($allRows, fn($a, $b) => $sortKey($a) <=> $sortKey($b));

// ----------------------------------------------------------------------------- CSV
$csvPath = $root . '/docs/location-pages-pending.csv';
$fh = fopen($csvPath, 'w');
fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₹/– correctly
fputcsv($fh, ['phase', 'state', 'page_type', 'district_or_city', 'service', 'url', 'title', 'title_length', 'h1', 'meta_description', 'priority', 'note', 'status'], ',', '"', '');
foreach ($allRows as $r) {
    fputcsv($fh, [$r['phase'] ?: '-', $r['state'], $r['type'], $r['district'], $r['service'], $r['url'], $r['title'], $r['title_len'],
        $r['h1'], $r['meta_description'], $r['priority'], $r['note'], $r['status']], ',', '"', '');
}
fclose($fh);

// ----------------------------------------------------------------------------- Markdown
$typeCount = [];
foreach ($allRows as $r) $typeCount[$r['type']] = ($typeCount[$r['type']] ?? 0) + 1;
$coreRows = array_filter($allRows, fn($r) => !in_array($r['type'], ['Route to Delhi', 'Sector / locality', 'City page'], true));

$o = [];
$o[] = '# All-India Location Pages: Pending List & Roll-out Plan';
$o[] = '';
$o[] = "**Status as of $today.** Generated by `php tools/location-pages/build.php` from `data/india.php`, the district corrections in "
     . '`tools/location-pages/plan.php` and the pages that already exist in `ambulance/`. Re-run it after each batch: published pages drop out.';
$o[] = '';
$o[] = '**Every pending page, one row each, with URL, title, H1 and meta description:** `docs/location-pages-pending.csv` '
     . '(import it into Google Sheets and track Pending → Content → Published → Indexed there; re-running the script rewrites the CSV).';
$o[] = '';
$o[] = '**Brand/phone in titles:** ' . BRAND . ' · ' . PHONE_NUMBER . ' (from `config.php`).';
$o[] = '';
$o[] = '---';
$o[] = '';
$o[] = '## 1. Summary';
$o[] = '';
$o[] = '| | Pages |';
$o[] = '|---|---:|';
$liveTotal = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/ambulance', FilesystemIterator::SKIP_DOTS)) as $f) {
    if ($f->getFilename() === 'index.php') $liveTotal++;
}
$o[] = '| Pages already live in `ambulance/` (all types: hubs, districts, services, to-Delhi routes, NCR city pages) | ' . number_format($liveTotal) . ' |';
$engine = 0; $svcN = count(loc_services());
foreach (loc_release_schedule() as $rs) {
    $engine += (!empty($rs['hub']) ? 1 : 0) + (!empty($rs['services']) ? $svcN : 0);
    foreach ($rs['districts'] ?? [] as $pair) $engine += (!empty($pair[0]) ? 1 : 0) + (!empty($pair[1]) ? $svcN : 0);
}
$o[] = '| Pages built by the location engine for the all-India roll-out (live and linked; **noindex until their release date**, 8-day batches, see `docs/seo/release-schedule.md`) | ' . number_format($engine) . ' |';
$o[] = '| **Core pages pending** (state hubs, state × service, district, district × service) | **' . number_format(count($coreRows)) . '** |';
$o[] = '| New city pages pending (cities that are not districts, e.g. Rohini, Navi Mumbai) | ' . number_format($typeCount['City page'] ?? 0) . ' |';
$o[] = '| Sector / locality pages pending | ' . number_format($typeCount['Sector / locality'] ?? 0) . ' |';
$o[] = '| District-to-Delhi route pages pending (optional) | ' . number_format($typeCount['Route to Delhi'] ?? 0) . ' |';
$o[] = '| **Total pending** | **' . number_format(count($allRows)) . '** |';
$o[] = '';
$o[] = '### By state';
$o[] = '';
$o[] = '| Phase | State / UT | Districts | Live pages | Pending core pages | Pending districts | Route pages (optional) | Notes |';
$o[] = '|:-:|---|--:|--:|--:|--:|--:|---|';
$order = [];
foreach ($plan['phases'] as $pn => $ph) foreach ($ph['states'] as $ss) $order[] = $ss;
foreach (array_keys($stats) as $ss) if (!in_array($ss, $order, true)) $order[] = $ss;
foreach ($order as $ss) {
    $st = $stats[$ss];
    $notes = $plan['state_notes'][$ss] ?? '';
    $liveRoutes = count(glob($root . '/ambulance/' . $ss . '/*-to-delhi-ambulance', GLOB_ONLYDIR) ?: []);
    $o[] = '| ' . ($stateOf[$ss] ?? 'Live') . ' | ' . $states[$ss]['name'] . ' | ' . $st['districts'] . ' | ' . number_format($st['live'] + $liveRoutes) . ' | '
         . number_format($st['pending']) . ' | ' . $st['pending_districts'] . ' | ' . ($st['routes'] ?? 0) . ' | ' . md_esc($notes) . ' |';
}
$o[] = '';
$o[] = '---';
$o[] = '';
$o[] = '## 2. Page formats (match the live UP / Haryana pages)';
$o[] = '';
$o[] = 'Every page is a physical folder `…/index.php` (same as `ambulance/haryana/ambala/`). "Label" = `District (HQ town)` when the HQ name differs, e.g. *Mahendragarh (Narnaul)*.';
$o[] = '';
$o[] = '| Page type | URL | Title | H1 | Meta description |';
$o[] = '|---|---|---|---|---|';
$o[] = "| State hub | `/ambulance/{state}/` | `Ambulance Service in {State} - $P` | Ambulance Service in {State} | 24/7 Ambulance Service in {State} (all {N} districts). Call or WhatsApp $PD for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances. |";
$o[] = "| State × service | `/ambulance/{state}/{service}/` | `{Service} in {State} - $P` | {Service} in {State} | 24/7 {Service} in {State} (all {N} districts). Call or WhatsApp $PD for fast dispatch, trained crew & fare confirmed on call. |";
$o[] = "| District | `/ambulance/{state}/{district}/` | `Ambulance Service in {Label} - $P` | Ambulance Service in {Label} | 24/7 Ambulance Service in {District}, {State}. Call or WhatsApp $PD for emergency, ICU, ALS, BLS, cardiac & ventilator ambulances. Areas: {3–5 towns}. |";
$o[] = "| District × service | `/ambulance/{state}/{district}/{service}/` | `{Service} in {Label} - $P` | {Service} in {Label} | 24/7 {Service} in {District}, {State}. Call or WhatsApp $PD for fast dispatch, trained crew & fare confirmed on call. |";
$o[] = "| Sector / locality | `/ambulance/{city}/sector-{n}/` | `Ambulance Service in Sector {n}, {City} - $P` | Ambulance Service in Sector {n}, {City} | 24/7 ambulance in Sector {n}, {City}. Call or WhatsApp $PD for emergency, ICU, cardiac & ventilator ambulances. Driver number shared on call. |";
$o[] = "| Route to Delhi | `/ambulance/{state}/{city}-to-delhi-ambulance/` | `{City} to Delhi Ambulance - $P` | {City} ({District}) to Delhi Ambulance Service | 24/7 {City} to Delhi Ambulance. Call or WhatsApp $PD for ICU, ventilator, oxygen & air ambulance to AIIMS, Safdarjung, RML, Medanta & Max. |";
$o[] = '';
$o[] = '**The 8 service slugs** (same in every state and district): ' . implode(' · ', array_map(fn($k, $v) => "`$k` ({$v['name']})", array_keys($services), $services)) . '.';
$o[] = '';
$o[] = 'Titles over 60 characters get cut off in Google. The CSV has a `title_length` column: for long district names, drop the HQ bracket or shorten the service name (e.g. "Patient Transfer Ambulance" → "Patient Transfer").';
$o[] = '';
$o[] = '---';
$o[] = '';
$o[] = '## 3. Roll-out plan';
$o[] = '';
foreach ($plan['plan_md'] as $line) $o[] = $line;
$o[] = '';
$o[] = '---';
$o[] = '';
$o[] = '## 4. District corrections found in the December 2026 check';
$o[] = '';
$o[] = 'Already applied in this list and the CSV. **Not yet applied to `data/india.php`** (the page engine): update it before generating these states.';
$o[] = '';
foreach ($plan['corrections_md'] as $line) $o[] = $line;
$o[] = '';
$o[] = '---';
$o[] = '';
$o[] = '## 5. Pending pages, state by state';
$o[] = '';
$o[] = 'Columns: **P** = priority (A = enrich with local content first and publish in the first batch; B = second batch). '
     . '**Service pages** = the 8 district × service pages for that district (`/ambulance/{state}/{district}/{service}/`).';
$o[] = '';
$svcKeys = array_keys($services);
foreach ($plan['phases'] as $pn => $ph) {
    $o[] = "### Phase $pn: {$ph['title']}";
    $o[] = '';
    foreach ($ph['states'] as $ss) {
        $st = $stats[$ss];
        $s  = $states[$ss];
        $o[] = "#### {$s['name']}: {$st['districts']} district" . ($st['districts'] === 1 ? '' : 's') . ' · ' . number_format($st['pending']) . ' core pages pending';
        $o[] = '';
        if (!empty($plan['state_notes'][$ss])) { $o[] = '> ' . $plan['state_notes'][$ss]; $o[] = ''; }
        foreach ($st['upgrade'] as [$u, $note]) { $o[] = "- **Upgrade (already live):** `$u`: $note"; }
        $stateLevel = array_values(array_filter($rows, fn($r) => $r['state_slug'] === $ss && in_array($r['type'], ['State hub', 'State × service'], true)));
        if ($stateLevel) {
            $o[] = '- **State-level pages (' . count($stateLevel) . '):** ' . implode(' · ', array_map(fn($r) => '`' . $r['url'] . '`', $stateLevel));
        }
        $o[] = '';
        $hasDistrictRows = (bool)array_filter($rows, fn($r) => $r['state_slug'] === $ss && in_array($r['type'], ['District', 'District × service'], true));
        if ($hasDistrictRows) {
            $o[] = '| # | District (HQ) | P | District page | Title | Service pages |';
            $o[] = '|--:|---|:-:|---|---|---|';
        }
        $i = 0;
        foreach ($districtsByState[$ss] as $d) {
            $dRows = array_filter($rows, fn($r) => $r['state_slug'] === $ss && $r['district'] === $d['name'] && in_array($r['type'], ['District', 'District × service'], true));
            if (!$dRows) continue;
            $i++;
            $dRow = array_values(array_filter($dRows, fn($r) => $r['type'] === 'District'))[0] ?? null;
            $svcRows = array_filter($dRows, fn($r) => $r['type'] === 'District × service');
            $label = label_of($d['name'], $d['hq']) . ($d['flag'] !== '' ? ' ⚠️' : '');
            $p = $dRow['priority'] ?? (reset($svcRows)['priority'] ?? 'B');
            $dUrl = $dRow ? '`' . $dRow['url'] . '`' : '(hand-built page)';
            $title = $dRow ? md_esc($dRow['title']) : '';
            $svcLinks = implode(' · ', array_map(fn($r) => '[' . svc_short_slug(basename($r['url'])) . '](' . $r['url'] . ')', $svcRows));
            $o[] = "| $i | " . md_esc($label) . " | $p | $dUrl | $title | $svcLinks |";
        }
        $flagged = array_filter($districtsByState[$ss], fn($d) => $d['flag'] !== '');
        if ($flagged) {
            $o[] = '';
            foreach ($flagged as $d) $o[] = "⚠️ **{$d['name']}**: " . md_esc($d['flag']);
        }
        $o[] = '';
    }
}

// Sector pages
$o[] = '---';
$o[] = '';
$o[] = '## 6. Sector & locality pages';
$o[] = '';
foreach ($plan['sector_md'] as $line) $o[] = $line;
$o[] = '';
$cityRows = array_values(array_filter($sectorRows, fn($r) => $r['type'] === 'City page'));
if ($cityRows) {
    $o[] = '### New city pages (' . count($cityRows) . ')';
    $o[] = '';
    $o[] = '| # | City | State | Phase | URL | Title | Why |';
    $o[] = '|--:|---|---|:-:|---|---|---|';
    foreach ($cityRows as $k => $r) {
        $o[] = '| ' . ($k + 1) . " | {$r['district']} | {$r['state']} | {$r['phase']} | `{$r['url']}` | " . md_esc($r['title']) . ' | ' . md_esc($r['note']) . ' |';
    }
    $o[] = '';
}
foreach ($plan['sector_cities'] as $cslug => $c) {
    $cRows = array_values(array_filter($sectorRows, fn($r) => $r['type'] === 'Sector / locality' && $r['district'] === $c['name']));
    if (!$cRows) continue;
    $aCount = count(array_filter($cRows, fn($r) => $r['priority'] === 'A'));
    $o[] = "### {$c['name']} ({$c['state']}): " . count($cRows) . " pages ($aCount priority A) · Phase {$c['phase']}";
    $o[] = '';
    $o[] = "Parent page: `{$c['parent']}` · URL pattern: `{$c['base']}" . ($c['pattern'] ?? 'sector-{n}/') . '`';
    $o[] = '';
    if (!empty($c['skip'])) { $o[] = '> **Skipped / to verify:** ' . $c['skip']; $o[] = ''; }
    $o[] = '| # | Sector / locality | P | URL | Nearby hospital / landmark |';
    $o[] = '|--:|---|:-:|---|---|';
    foreach ($cRows as $k => $r) {
        $o[] = '| ' . ($k + 1) . ' | ' . md_esc($r['label']) . ' | ' . $r['priority'] . ' | `' . $r['url'] . '` | ' . md_esc($r['note']) . ' |';
    }
    $o[] = '';
}

// Route pages
$routeRows = array_values(array_filter($rows, fn($r) => $r['type'] === 'Route to Delhi'));
if ($routeRows) {
    $o[] = '---';
    $o[] = '';
    $o[] = '## 7. District-to-Delhi route pages (optional, high-ticket)';
    $o[] = '';
    foreach ($plan['route_md'] as $line) $o[] = $line;
    $o[] = '';
    $byState = [];
    foreach ($routeRows as $r) $byState[$r['state']][] = $r;
    foreach ($byState as $sn => $list) {
        $o[] = "**$sn (" . count($list) . '):** ' . implode(' · ', array_map(fn($r) => '`' . $r['url'] . '`', $list));
        $o[] = '';
    }
}

$o[] = '---';
$o[] = '';
$o[] = '## 8. Checklist before publishing a state';
$o[] = '';
foreach ($plan['checklist_md'] as $line) $o[] = $line;
$o[] = '';

file_put_contents($root . '/LOCATION-PAGES.md', implode("\n", $o));

printf("Core pending: %d | sector: %d | routes: %d | total: %d | live: %d\n",
    count($coreRows), $typeCount['Sector / locality'] ?? 0, $typeCount['Route to Delhi'] ?? 0, count($allRows), $liveTotal);
