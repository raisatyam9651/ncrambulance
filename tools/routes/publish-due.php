<?php
/**
 * Publish the route pages whose date in data/routes/publish-schedule.php has come.
 * Run three times a day by .github/workflows/daily-route-pages.yml; safe to run by hand, and to run again.
 *
 *   php tools/routes/publish-due.php                  publish what is due today (IST)
 *   php tools/routes/publish-due.php --dry-run        show what would be published and test-render it; change nothing
 *   php tools/routes/publish-due.php --plan           list every scheduled page, its status and the day it should go live
 *   php tools/routes/publish-due.php --check          load and render every route page; exit 1 if any is broken
 *   php tools/routes/publish-due.php --reschedule-from=2026-12-24 [--per-day=3] [--dry-run]
 *        give the scheduled drafts new dates from that day, same order, N a day (--dry-run prints the result)
 *   --date=YYYY-MM-DD   act as if today (IST) were that date; a real run with another date also needs --force
 *   --github-output=F   append count / today / slugs / failed / broken for the workflow
 *
 * "Publishing" a page turns its line  'status' => 'draft',  into 'published' and adds the line
 * 'published_on' => 'YYYY-MM-DD' under it. At most per_day pages get the same published_on date, so running
 * this several times a day never publishes more than the limit. An edited page must load with nothing else
 * changed and must render without PHP errors; otherwise it is restored as a draft, reported ("failed=", which
 * fails the workflow run) and the next due page takes its place. A page file that does not load at all is
 * reported as "broken=" (the site skips such files, so fix them). A draft that still has a published_on line
 * was taken down by hand and is never published again automatically. A bad schedule or argument exits 1.
 *
 * Plain PHP 7.4+.
 */
error_reporting(E_ALL);
ini_set('display_errors', 'stderr');

$root      = dirname(__DIR__, 2);
$pagesDir  = $root . '/data/routes/pages';
$schedFile = $root . '/data/routes/publish-schedule.php';

// ---- arguments: strict, so a typo can never turn into a real publishing run
$known = ['dry-run' => false, 'plan' => false, 'check' => false, 'force' => false,
          'date' => true, 'reschedule-from' => true, 'per-day' => true, 'github-output' => true];
$opts = [];
foreach (array_slice($argv, 1) as $arg) {
    if (!preg_match('/^--([a-z-]+)(?:=(.*))?$/s', $arg, $m) || !array_key_exists($m[1], $known)) pd_fail("Unknown argument '$arg'. The options are listed at the top of tools/routes/publish-due.php.");
    if ($known[$m[1]] && (!isset($m[2]) || $m[2] === '')) pd_fail("--{$m[1]} needs a value: --{$m[1]}=...");
    if (!$known[$m[1]] && isset($m[2])) pd_fail("--{$m[1]} does not take a value.");
    $opts[$m[1]] = $known[$m[1]] ? $m[2] : true;
}
$realToday = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
$today     = $opts['date'] ?? $realToday;
if (!pd_valid_date($today)) pd_fail("Invalid --date '$today' (expected YYYY-MM-DD).");
$dry = isset($opts['dry-run']);
$publishing = !$dry && !isset($opts['plan']) && !isset($opts['check']) && !isset($opts['reschedule-from']);
if ($publishing && $today !== $realToday && !isset($opts['force']))
    pd_fail("--date=$today is not today in IST ($realToday). A real run would stamp pages with that date; use --dry-run or --plan, or add --force if you mean it.");

// ---- the schedule
if (!is_file($schedFile)) pd_fail('Schedule not found: data/routes/publish-schedule.php');
$dupes = pd_duplicate_date_keys(file_get_contents($schedFile));
if ($dupes) pd_fail('publish-schedule.php lists ' . implode(', ', $dupes) . ' more than once, and PHP keeps only the last list of a date. Put all the slugs of a date in one list.');
try { $sched = require $schedFile; } catch (\Throwable $e) { pd_fail('publish-schedule.php does not load: ' . $e->getMessage()); }
if (!is_array($sched) || !isset($sched['dates']) || !is_array($sched['dates'])) pd_fail("publish-schedule.php must return ['per_day' => N, 'dates' => [...]].");
$perDay = (int)($opts['per-day'] ?? ($sched['per_day'] ?? 3));
if ($perDay < 1) pd_fail('per_day must be at least 1.');

$dates = $sched['dates'];
ksort($dates);
$queue = [];                       // slug => scheduled date, in release order
foreach ($dates as $d => $slugs) {
    if (!pd_valid_date((string)$d)) pd_fail("Bad date '$d' in publish-schedule.php.");
    if (!is_array($slugs)) pd_fail("The entry for $d must be a list of slugs.");
    foreach ($slugs as $slug) {
        if (!is_string($slug) || !preg_match('/^[a-z0-9-]+$/', $slug)) pd_fail("Bad slug under $d: " . var_export($slug, true));
        if (isset($queue[$slug])) pd_fail("$slug is scheduled twice ({$queue[$slug]} and $d).");
        if (!is_file("$pagesDir/$slug.php")) pd_fail("Scheduled page not found: data/routes/pages/$slug.php");
        $queue[$slug] = (string)$d;
    }
}

// ---- every page file, loaded the way the site loads it: slug => [status, published_on] or [error]
$state  = pd_load_pages($root, $pagesDir);
$broken = [];
foreach ($state as $slug => $st) if (isset($st['error'])) $broken[$slug] = $st['error'];

if (isset($opts['plan']))            { pd_plan($queue, $state, $today, $perDay); exit(0); }
if (isset($opts['reschedule-from'])) { pd_reschedule($schedFile, $queue, $state, (string)$opts['reschedule-from'], $perDay, $dry); exit(0); }
if (isset($opts['check']))           { exit(pd_check($root, $state)); }

// ---- publish what is due
$publishedToday = 0;
foreach ($state as $st) if (($st['status'] ?? null) === 'published' && ($st['published_on'] ?? null) === $today) $publishedToday++;
$room = max(0, $perDay - $publishedToday);

echo "Today (IST): $today. Limit $perDay a day; already published today: $publishedToday.\n";
foreach ($broken as $slug => $err) pd_error("data/routes/pages/$slug.php does not load ($err). The site skips it until it is fixed.");

$due = [];
foreach ($queue as $slug => $d) {
    $st = $state[$slug];
    if (isset($st['error'])) continue;                                   // reported above as broken
    if ($st['status'] === 'draft' && $st['published_on']) { echo "Skipping $slug: it has a published_on date, so it was taken down by hand.\n"; continue; }
    if ($st['status'] !== 'draft' && $st['status'] !== 'published') pd_warning("$slug has status " . var_export($st['status'], true) . ", so it is not published; use 'draft' or take it out of the schedule.");
    if ($d > $today || $st['status'] !== 'draft') continue;
    $due[] = $slug;
}
$unlisted = [];
foreach ($state as $slug => $st) if (($st['status'] ?? null) === 'draft' && !isset($queue[$slug])) $unlisted[] = $slug;
if ($unlisted) echo 'Drafts not in the schedule (never published automatically): ' . implode(', ', $unlisted) . "\n";

$done = []; $failed = [];
foreach ($due as $slug) {
    if (count($done) >= $room) break;
    if ($dry) {
        $err = pd_render_check($root, "/$slug/?preview=1");
        echo "[dry run] would publish $slug (scheduled {$queue[$slug]})" . ($err ? " but it would FAIL: $err" : '') . "\n";
        if ($err) $failed[] = $slug; else $done[] = $slug;
        continue;
    }
    $err = pd_publish("$pagesDir/$slug.php", $slug, $today, $root);
    if ($err !== null) {                                                 // left as a draft; the next due page takes its place
        $failed[] = $slug;
        pd_error("$slug was NOT published: $err");
        continue;
    }
    $done[] = $slug;
    echo "Published $slug (scheduled {$queue[$slug]})\n";
}
$waiting = count($due) - count($done) - count($failed);
if (!$done) echo "Nothing to publish.\n";
if ($waiting > 0) echo "$waiting more page(s) are due but over today's limit; they go out on the next run(s).\n";

if (!empty($opts['github-output'])) {
    $short = function ($list) { return implode(', ', array_map(function ($s) { return preg_replace('/^ambulance-service-/', '', $s); }, $list)); };
    file_put_contents((string)$opts['github-output'],
        'count=' . count($done) . "\ntoday=$today\nslugs=" . $short($done) . "\nfailed=" . $short($failed) . "\nbroken=" . $short(array_keys($broken)) . "\n", FILE_APPEND);
}
// Failed and broken pages are reported (stderr, and "failed"/"broken" for the workflow, which fails the
// run after pushing the good pages) but do not stop the others. Exit 1 is kept for a bad schedule or argument.
exit(0);

// =====================================================================================================

function pd_valid_date($d) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return false;
    [$y, $m, $day] = array_map('intval', explode('-', $d));
    return checkdate($m, $day, $y);
}

function pd_fail($msg) {
    pd_error($msg);
    exit(1);
}

function pd_error($msg) {
    fwrite(STDERR, "ERROR: $msg\n");
    if (getenv('GITHUB_ACTIONS')) echo '::error::' . str_replace(["\r", "\n"], ' ', $msg) . "\n";
}

function pd_warning($msg) {
    fwrite(STDERR, "WARNING: $msg\n");
    if (getenv('GITHUB_ACTIONS')) echo '::warning::' . str_replace(["\r", "\n"], ' ', $msg) . "\n";
}

/** Date keys written more than once in the schedule's source (PHP would silently keep only the last one). */
function pd_duplicate_date_keys($src) {
    $toks = [];
    foreach (token_get_all($src) as $t) if (!is_array($t) || !in_array($t[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) $toks[] = $t;
    $keys = [];
    foreach ($toks as $i => $t) {
        if (!is_array($t) || $t[0] !== T_CONSTANT_ENCAPSED_STRING) continue;
        $next = $toks[$i + 1] ?? null;
        if (!is_array($next) || $next[0] !== T_DOUBLE_ARROW) continue;
        $k = substr($t[1], 1, -1);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $k)) $keys[] = $k;
    }
    return array_keys(array_filter(array_count_values($keys), function ($n) { return $n > 1; }));
}

/** Run a command without a shell (no quoting differences between Windows and Linux); returns the exit code. */
function pd_run(array $cmd, &$output) {
    $proc = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes);
    if (!is_resource($proc)) { $output = 'could not start ' . $cmd[0]; return 1; }
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    return proc_close($proc);
}

/** Run a small PHP program in a fresh process; returns the exit code, its stdout in $output. */
function pd_php($code, array $args, &$output) {
    $tmp = tempnam(sys_get_temp_dir(), 'pd');
    file_put_contents($tmp, $code);
    $rc = pd_run(array_merge([PHP_BINARY, '-d', 'display_errors=stderr', $tmp], $args), $output);
    @unlink($tmp);
    return $rc;
}

/**
 * Load every page file in a separate process, as the site does (config.php first), and return
 * slug => ['status' => ..., 'published_on' => ...], or slug => ['error' => ...] for a file that does not load.
 */
function pd_load_pages($root, $pagesDir) {
    $code = '<?php
ob_start();
require ' . var_export($root . '/config.php', true) . ';
$out = [];
foreach (glob(' . var_export($pagesDir, true) . ' . "/*.php") ?: [] as $f) {
    $slug = basename($f, ".php");
    try { $p = (function ($f) { return require $f; })($f); }
    catch (\Throwable $e) { $out[$slug] = ["error" => get_class($e) . ": " . $e->getMessage() . " (line " . $e->getLine() . ")"]; continue; }
    if (!is_array($p)) { $out[$slug] = ["error" => "the file does not return an array"]; continue; }
    $s = $p["status"] ?? null; $o = $p["published_on"] ?? null;
    $out[$slug] = ["status" => is_string($s) ? $s : null, "published_on" => is_string($o) ? $o : null];
}
ob_end_clean();
echo "\n@@PD@@", json_encode($out);';
    $rc  = pd_php($code, [], $out);
    $pos = strrpos((string)$out, "\n@@PD@@");
    $data = $pos === false ? null : json_decode(substr($out, $pos + 7), true);
    if ($rc !== 0 || !is_array($data)) pd_fail('Could not load the page files: ' . trim((string)$out));
    return $data;
}

/**
 * Rewrite one page file to published, then check it: it must load, only status and published_on may have
 * changed, and the page must render without PHP errors. Returns null on success; on failure restores the
 * file and returns the reason.
 */
function pd_publish($file, $slug, $date, $root) {
    $orig = file_get_contents($file);
    $eol  = strpos($orig, "\r\n") !== false ? "\r\n" : "\n";
    $n    = 0;
    $new  = preg_replace_callback("/^([ \t]*)'status'([ \t]*)=>([ \t]*)'draft'([ \t]*,[ \t]*(?:\/\/[^\r\n]*)?)(?=\r?$)/m", function ($m) use ($date, $eol) {
        return $m[1] . "'status'" . $m[2] . '=>' . $m[3] . "'published'" . $m[4] . $eol
             . $m[1] . "'published_on' => '" . $date . "',  // set by tools/routes/publish-due.php";
    }, $orig, -1, $n);
    if ($n !== 1) return "expected exactly one line reading 'status' => 'draft', (single quotes; nothing after the comma except a // comment), found $n. The file was not changed.";

    $before = $file . '.before';                       // same folder, so __DIR__ in the file means the same
    file_put_contents($before, $orig);
    file_put_contents($file, $new);
    $err = null;
    if (pd_run([PHP_BINARY, '-l', $file], $out) !== 0) $err = 'it no longer passes php -l: ' . trim($out);
    if (!$err) {
        $code = '<?php
ob_start();
require ' . var_export($root . '/config.php', true) . ';
$load = function ($f) { return require $f; };
try { $a = $load($argv[1]); $b = $load($argv[2]); } catch (\Throwable $e) { ob_end_clean(); echo "it does not load: ", $e->getMessage(); exit(1); }
ob_end_clean();
if (!is_array($a) || !is_array($b)) { echo "it does not return an array"; exit(1); }
if (($b["status"] ?? null) !== "published" || ($b["published_on"] ?? null) !== $argv[3]) { echo "status/published_on did not come out as expected"; exit(1); }
unset($a["status"], $a["published_on"], $b["status"], $b["published_on"]);
if ($a !== $b) { echo "other values in the file changed as well"; exit(1); }';
        if (pd_php($code, [$before, $file, $date], $out) !== 0) $err = trim($out);
    }
    @unlink($before);
    if (!$err) $err = pd_render_check($root, "/$slug/");
    if ($err) {
        file_put_contents($file, $orig);
        return "$err. It was restored as a draft.";
    }
    return null;
}

/** Render a URL with tools/routes/render.php in a fresh process. Returns null if it is a clean 200 page, else the reason. */
function pd_render_check($root, $url) {
    $rc = pd_run([PHP_BINARY, '-d', 'display_errors=1', '-d', 'html_errors=0', '-d', 'error_reporting=-1', $root . '/tools/routes/render.php', $url], $out);
    // PHP's own error lines end in "... in <file> on line N" (an uncaught exception: "thrown in <file> on line N").
    // Deprecation notices are left out: they do not break a page and differ between PHP versions.
    if (preg_match('/\b(Fatal error|Parse error|Warning|Notice):\s.{0,6000}?\son line \d+/s', $out, $m)) return 'rendering ' . $url . ' gives a PHP ' . preg_replace('/\s+/', ' ', substr($m[0], 0, 300));
    if ($rc !== 0) return "rendering $url exits with code $rc";
    if (!preg_match('/STATUS 200\b/', $out)) return "rendering $url does not give HTTP 200";
    if (stripos($out, '</html>') === false) return "rendering $url stops before </html>";
    return null;
}

/** --check: every route page must load and render (published pages as visitors see them, the rest in preview). */
function pd_check($root, array $state) {
    $bad = 0;
    foreach ($state as $slug => $st) {
        if (isset($st['error'])) { pd_error("data/routes/pages/$slug.php does not load: {$st['error']}"); $bad++; continue; }
        $url = "/$slug/" . ($st['status'] === 'published' ? '' : '?preview=1');
        $err = pd_render_check($root, $url);
        if ($err) { pd_error("$slug: $err"); $bad++; }
    }
    echo "Checked " . count($state) . " route page(s): " . ($bad ? "$bad problem(s)." : 'all load and render.') . "\n";
    return $bad ? 1 : 0;
}

/** Print every scheduled page with its status and the day it is expected to go live. */
function pd_plan(array $queue, array $state, $today, $perDay) {
    $used = 0;
    foreach ($state as $st) if (($st['status'] ?? null) === 'published' && ($st['published_on'] ?? null) === $today) $used++;
    $day = $today; $rows = [];
    foreach ($queue as $slug => $d) {
        $st = $state[$slug];
        if (isset($st['error']))                    { $rows[] = [$d, 'BROKEN: does not load, skipped', $slug]; continue; }
        if ($st['status'] === 'published')          { $rows[] = [$d, 'live since ' . ($st['published_on'] ?: '?'), $slug]; continue; }
        if ($st['status'] !== 'draft')              { $rows[] = [$d, 'status ' . var_export($st['status'], true) . ', skipped', $slug]; continue; }
        if ($st['published_on'])                    { $rows[] = [$d, 'taken down by hand, skipped', $slug]; continue; }
        if ($d > $day) { $day = $d; $used = 0; }
        if ($used >= $perDay) { $day = pd_next_day($day); $used = 0; }
        $used++;
        $rows[] = [$d, 'draft, goes live ' . $day . ($day !== $d ? ' (moved)' : ''), $slug];
    }
    echo "Today (IST): $today, $perDay a day. Scheduled pages: " . count($queue) . "\n";
    foreach ($rows as [$d, $s, $slug]) printf("  %s  %-40s %s\n", $d, $s, $slug);
    $unlisted = [];
    foreach ($state as $slug => $st) if (($st['status'] ?? null) === 'draft' && !isset($queue[$slug])) $unlisted[] = $slug;
    if ($unlisted) echo "Drafts not in the schedule (never published automatically): " . implode(', ', $unlisted) . "\n";
}

/** New dates for the scheduled drafts from $start, $perDay a day, same order; other pages keep their dates. */
function pd_reschedule($file, array $queue, array $state, $start, $perDay, $dry) {
    if (!pd_valid_date($start)) pd_fail("Invalid --reschedule-from '$start'.");
    $used = 0;                                         // pages already published on the start day use up its slots
    foreach ($state as $st) if (($st['status'] ?? null) === 'published' && ($st['published_on'] ?? null) === $start) $used++;
    $dates = []; $day = $start;
    foreach ($queue as $slug => $d) {
        $st = $state[$slug];
        if (isset($st['error']) || $st['status'] !== 'draft' || $st['published_on']) { $dates[$d][] = $slug; continue; }
        if ($used >= $perDay) { $day = pd_next_day($day); $used = 0; }
        $dates[$day][] = $slug; $used++;
    }
    ksort($dates);
    $src = file_get_contents($file);
    $at  = strpos($src, 'return [');
    if ($at === false) pd_fail("Cannot find 'return [' in publish-schedule.php; not rewriting it.");
    $eol  = strpos($src, "\r\n") !== false ? "\r\n" : "\n";
    $body = "return [\n    'per_day' => $perDay,\n    'dates'   => [\n";
    foreach ($dates as $d => $slugs) $body .= "        '$d' => ['" . implode("', '", $slugs) . "'],\n";
    $body .= "    ],\n];\n";
    $out = substr($src, 0, $at) . str_replace("\n", $eol, $body);
    if ($dry) { echo "[dry run] publish-schedule.php would become:\n" . $body; return; }
    file_put_contents($file, $out);
    echo "Rescheduled the drafts in data/routes/publish-schedule.php from $start, $perDay a day.\n";
}

function pd_next_day($d) { return (new DateTime($d))->modify('+1 day')->format('Y-m-d'); }
