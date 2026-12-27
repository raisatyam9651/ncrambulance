<?php
/**
 * Noida sector pages: /ambulance/noida/sector-{n}/ and the directory /ambulance/noida/sectors/.
 * Copy lives in ambulance/noida/sector-{n}/index.php (one hand-written text per page).
 * Distances live in data/noida/measured.json (tools/noida/README.md says how they were measured).
 */
require_once __DIR__ . '/partials.php';

function noida_data() {
    static $d = null;
    return $d ??= json_decode(file_get_contents(__DIR__ . '/../data/noida/measured.json'), true);
}
function noida_release() { static $r = null; return $r ??= require __DIR__ . '/../data/noida/release.php'; }
function noida_url($sector) { return '/ambulance/noida/sector-' . strtolower($sector) . '/'; }
function noida_has_page($sector) { return is_file(__DIR__ . '/../ambulance/noida/sector-' . strtolower($sector) . '/index.php'); }
/** Date the page loses its noindex tag; null = not scheduled / staged indexing disabled. */
function noida_release_date($sector) {
    if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) return null;
    foreach (noida_release() as $date => $list) if (in_array((string)$sector, array_map('strval', $list), true)) return $date;
    return null;
}
function noida_is_indexable($sector) {
    if (!noida_has_page($sector)) return false;
    if (!defined('STAGED_INDEXING') || !STAGED_INDEXING) return true;
    $d = noida_release_date($sector);
    return $d !== null && loc_today() >= $d;
}

/** What a caller should know before choosing the hospital. Source of each claim: tools/noida/README.md */
function noida_hospital_note($key) {
    return [
        'fortis' => '24-hour emergency', 'kailash27' => '24-hour emergency', 'kailash71' => '24-hour emergency',
        'apollo' => '24-hour emergency', 'medanta' => '24-hour emergency', 'felix' => '24-hour emergency',
        'district' => 'Government', 'childpgi' => 'Government, children only', 'esic' => 'For ESI-insured families',
    ][$key] ?? 'Phone ahead';
}
/** Hospitals nearest by road: [key, name, sector, km, inSector]. */
function noida_nearest($sector, $n = 5) {
    $D = noida_data(); $rows = [];
    foreach ($D['sectors'][$sector]['km'] as $k => $km) {
        if (isset($D['hospitals'][$k])) {
            $h = $D['hospitals'][$k]; $in = $h['sector'] === (string)$sector;
            $rows[] = [$k, $h['name'], 'Sector ' . $h['sector'], $in ? 0 : $km, $in];
        } elseif ($k === 'sharda') $rows[] = [$k, 'Sharda Hospital', 'Greater Noida', $km, false];
    }
    usort($rows, fn($a, $b) => $a[3] <=> $b[3]);
    return array_slice($rows, 0, $n);
}
function noida_km($km) { return $km >= 10 ? round($km) . ' km' : rtrim(rtrim(number_format($km, 1), '0'), '.') . ' km'; }

/** Escapes text and fills {hospital-key} with the measured distance, [text](/path) with a link and **bold**. */
function noida_text($s, $sector, $html = true) {
    $D = noida_data();
    $s = preg_replace_callback('/\{([a-z0-9]+)\}/', function ($m) use ($D, $sector) {
        $km = $D['sectors'][$sector]['km'][$m[1]] ?? null;
        if ($km === null) throw new RuntimeException("Unknown distance token {$m[0]} on sector $sector");
        return noida_km($km);
    }, $s);
    if (!$html) return preg_replace(['/\[([^\]]+)\]\([^)]+\)/', '/\*\*/'], ['$1', ''], $s);
    $s = e($s);
    $s = preg_replace('/\[([^\]]+)\]\((\/[^)]+)\)/', '<a class="lp-link" href="$2">$1</a>', $s);
    return preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
}

/**
 * Parses the page text:
 *   KEY: value            header lines (title, meta, h1, eyebrow, lead, hero, wa)
 *   ## Heading            prose section; "- " list, "1. " steps, "> " highlighted note, blank line = new paragraph
 *   ## Heading {steps}    options: steps, panel, cards (each "### " is a card), hosp-table, hosp-bars, hosp-cards, map, faq
 */
function noida_parse($txt) {
    $P = ['blocks' => []]; $b = null;
    foreach (preg_split('/\R/', trim($txt)) as $l) {
        $l = rtrim($l);
        if ($b === null && preg_match('/^([a-z0-9]+): (.+)$/', $l, $m)) { $P[$m[1]] = $m[2]; continue; }
        if (preg_match('/^## (.+?)(?: \{([a-z-]+)\})?$/', $l, $m)) {
            if ($b) $P['blocks'][] = $b;
            $b = ['h2' => $m[1], 'type' => $m[2] ?? 'prose', 'items' => []]; continue;
        }
        if ($b === null) continue;
        if ($l === '') { $b['items'][] = ['br']; continue; }
        if (preg_match('/^### (.+)$/', $l, $m)) $b['items'][] = ['h3', $m[1]];
        elseif (preg_match('/^- (.+)$/', $l, $m)) $b['items'][] = ['li', $m[1]];
        elseif (preg_match('/^> (.+)$/', $l, $m)) $b['items'][] = ['note', $m[1]];
        else $b['items'][] = ['p', $l];
    }
    if ($b) $P['blocks'][] = $b;
    return $P;
}
