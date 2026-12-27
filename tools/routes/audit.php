<?php
/**
 * Pre-publish audit for Delhi-to-destination route pages (data/routes/pages/*.php).
 *
 *   php tools/routes/audit.php                 checks every page (drafts are rendered in preview mode)
 *   php tools/routes/audit.php <slug> [...]    checks only these pages (similarity still compares against all)
 *   php tools/routes/audit.php --inventory     URL inventory as a Markdown table
 *   php tools/routes/audit.php --csv=FILE      URL inventory as CSV
 *
 * Fails (exit 1) on: bad or colliding URL, missing field, duplicate title / meta / H1, not exactly one H1,
 * image without alt, broken internal link, or main-content similarity above 0.35 with another page.
 * Warns on: title over 60 or meta outside 120–160 characters, similarity above 0.20, thin content (< 700 words).
 */
require_once __DIR__ . '/../../inc/routes.php';

$root  = realpath(__DIR__ . '/../..');
$args  = array_slice($argv, 1);
$only  = array_values(array_filter($args, fn($a) => $a[0] !== '-'));
$csv   = null; foreach ($args as $a) if (strpos($a, '--csv=') === 0) $csv = substr($a, 6);
$pages = route_pages();
$fail = []; $warn = [];
$F = function ($slug, $msg) use (&$fail) { $fail[] = "[$slug] $msg"; };
$Wn = function ($slug, $msg) use (&$warn) { $warn[] = "[$slug] $msg"; };

// ---------------------------------------------------------------- inventory
$inventory = function () use ($pages) {
    $rows = [];
    foreach ($pages as $slug => $p) {
        $status = $p['status'] ?? 'draft';
        $robots = $status !== 'published' ? 'noindex, nofollow (404 to visitors)' : (route_is_indexable($slug) ? 'index, follow' : 'noindex, follow');
        $rows[] = [route_url($slug), $p['type'] ?? '', $status, $robots, $p['keyword'] ?? '', $p['title'] ?? '', $p['meta'] ?? '', SITE_URL . route_url($slug)];
    }
    return $rows;
};
if (in_array('--inventory', $args, true) || $csv) {
    $head = ['URL', 'Type', 'Status', 'Robots', 'Target keyword', 'SEO title', 'Meta description', 'Canonical'];
    if ($csv) {
        $fh = fopen($csv, 'w'); fputcsv($fh, $head);
        foreach ($inventory() as $r) fputcsv($fh, $r);
        fclose($fh); echo "wrote $csv\n";
    } else {
        echo '| ' . implode(' | ', $head) . " |\n|" . str_repeat('---|', count($head)) . "\n";
        foreach ($inventory() as $r) echo '| ' . implode(' | ', array_map(fn($c) => str_replace('|', '\\|', $c), $r)) . " |\n";
    }
    exit(0);
}

// ---------------------------------------------------------------- render helpers
$render = function ($path) use ($root) {
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/tools/routes/render.php') . ' ' . escapeshellarg($path);
    $p = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $root);
    $html = stream_get_contents($pipes[1]); $err = stream_get_contents($pipes[2]);
    proc_close($p);
    preg_match('/STATUS (\d+)/', $err, $m);
    return [(int)($m[1] ?? 0), $html];
};
$dom = function ($html) {
    libxml_use_internal_errors(true);
    $d = new DOMDocument(); $d->loadHTML('<?xml encoding="utf-8"?>' . $html);
    libxml_clear_errors();
    return [$d, new DOMXPath($d)];
};
$mainText = function (DOMXPath $x) {
    $main = $x->query('//main')->item(0);
    if (!$main) return '';
    foreach ($x->query('.//script|.//style|.//form', $main) as $n) $n->parentNode->removeChild($n);
    return strtolower(preg_replace('/\s+/u', ' ', $main->textContent));
};
$shingles = function ($text, $k = 5) {
    $w = preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    $s = [];
    for ($i = 0; $i + $k <= count($w); $i++) $s[implode(' ', array_slice($w, $i, $k))] = true;
    return $s;
};
$jaccard = function ($a, $b) { $i = count(array_intersect_key($a, $b)); $u = count($a) + count($b) - $i; return $u ? $i / $u : 0; };

// ---------------------------------------------------------------- per-page checks
$seen = ['title' => [], 'meta' => [], 'h1' => []];
$texts = [];
$linkCache = [];
foreach ($pages as $slug => $p) {
    // URL & record
    if (!preg_match('/^ambulance-service-[a-z0-9]+(?:-[a-z0-9]+)*-to-[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) $F($slug, 'slug does not match ambulance-service-{from}-to-{destination}');
    if (basename($p['_file'], '.php') !== $slug) $F($slug, 'file name differs from slug');
    if (is_dir("$root/$slug") || is_file("$root/$slug.php")) $F($slug, 'a physical file or folder already uses this URL');
    foreach (['type', 'state', 'status', 'keyword', 'title', 'meta', 'h1', 'crumb', 'hero', 'blocks', 'cta'] as $k) if (empty($p[$k])) $F($slug, "missing field '$k'");
    if (!in_array($p['status'] ?? '', ['draft', 'published'], true)) $F($slug, "status must be draft or published");
    foreach ($p['parents'] ?? [] as $par) if (!isset($pages[$par])) $F($slug, "parent '$par' does not exist");

    // SEO fields
    $tl = mb_strlen($p['title'] ?? ''); $ml = mb_strlen($p['meta'] ?? '');
    if ($tl > 60) $Wn($slug, "title is $tl characters (over 60 may be cut)");
    if ($ml < 120 || $ml > 160) $Wn($slug, "meta description is $ml characters (aim for 145–160)");
    if (strpos($p['title'] ?? '', PHONE_NUMBER) === false && strpos($p['meta'] ?? '', PHONE_NUMBER) === false) $Wn($slug, 'phone number in neither title nor meta');
    foreach (['title', 'meta', 'h1'] as $k) {
        $v = strtolower(trim($p[$k] ?? ''));
        if ($v !== '' && isset($seen[$k][$v])) $F($slug, "duplicate $k with {$seen[$k][$v]}");
        $seen[$k][$v] = $slug;
    }
}
foreach ($pages as $slug => $p) {
    // Rendered checks
    [$code, $html] = $render(route_url($slug) . '?preview=1');
    if ($code !== 200) { $F($slug, "preview render returned HTTP $code"); continue; }
    if (preg_match('/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/', $html, $m)) $F($slug, "PHP {$m[1]} in output");
    [$d, $x] = $dom($html);
    $h1 = $x->query('//h1')->length;
    if ($h1 !== 1) $F($slug, "$h1 H1 headings (need exactly 1)");
    $alts = [];
    foreach ($x->query('//main//img') as $img) {
        $alt = trim($img->getAttribute('alt')); $src = $img->getAttribute('src');
        if ($alt === '') $F($slug, "image without alt: $src");
        elseif (isset($alts[$alt])) $Wn($slug, "same alt text twice: \"$alt\"");
        $alts[$alt] = true;
        if (!$img->getAttribute('width')) $Wn($slug, "image without width/height: $src");
        if (!is_file($root . parse_url($src, PHP_URL_PATH))) $F($slug, "image file missing: $src");
    }
    foreach ($x->query('//main//a[@href]') as $a) {
        $href = $a->getAttribute('href');
        if ($href === '' || $href[0] !== '/' ) continue;                         // tel:, wa.me, #anchors, external
        $path = strtok($href, '#');
        if (strpos($a->getAttribute('class'), 'rt-draft-link') !== false) continue; // preview-only link to a draft
        if (!isset($linkCache[$path])) $linkCache[$path] = $render($path)[0];
        if (!in_array($linkCache[$path], [200], true)) $F($slug, "internal link $path returns HTTP {$linkCache[$path]}");
    }
    $text = $mainText($x);
    $words = str_word_count($text);
    if ($words < 700) $Wn($slug, "only $words words of main content");
    $texts[$slug] = $shingles($text);
    echo sprintf("checked %-55s %5d words  status=%s\n", route_url($slug), $words, $p['status']);
}

// ---------------------------------------------------------------- similarity
$refs = ['/ambulance/bihar/', '/ambulance/bihar/patna-to-delhi-ambulance/', '/ambulance/bihar/muzaffarpur-to-delhi-ambulance/',
    '/ambulance/uttar-pradesh/', '/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/', '/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/'];
foreach ($refs as $r) { [$c, $h] = $render($r); if ($c === 200) { [, $x] = $dom($h); $texts["(existing) $r"] = $shingles($mainText($x)); } }
$keys = array_keys($texts);
echo "\nMain-content similarity (5-word shingles, Jaccard):\n";
foreach ($keys as $i => $a) {
    if (strpos($a, '(existing)') === 0) continue;
    if ($only && !in_array($a, $only, true)) continue;
    $best = [0, '-'];
    foreach ($keys as $j => $b) {
        if ($a === $b) continue;
        $s = $jaccard($texts[$a], $texts[$b]);
        if ($s > $best[0]) $best = [$s, $b];
        if ($s > 0.35) $F($a, sprintf('main content %.2f similar to %s', $s, $b));
        elseif ($s > 0.20) $Wn($a, sprintf('main content %.2f similar to %s', $s, $b));
    }
    printf("  %-45s max %.3f  (%s)\n", $a, $best[0], $best[1]);
}

echo "\n" . (count($fail) ? 'FAIL' : 'PASS') . ': ' . count($pages) . ' page(s), ' . count($fail) . ' error(s), ' . count($warn) . " warning(s)\n";
foreach ($fail as $m) echo "  ERROR $m\n";
foreach ($warn as $m) echo "  warn  $m\n";
exit(count($fail) ? 1 : 0);
