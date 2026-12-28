<?php
/**
 * CLI tool for IndexNow deployment notifications and bulk submission.
 *
 * Usage:
 *   php scripts/indexnow-deploy.php --from=<commit> --to=<commit> [--test-mode]
 *   php scripts/indexnow-deploy.php --bulk [--test-mode]
 *   php scripts/indexnow-deploy.php --url=https://ncrambulance.in/ [--test-mode]
 *   php scripts/indexnow-deploy.php --check-key
 *   php scripts/indexnow-deploy.php --test-mode --simulate-failure --url=https://ncrambulance.in/
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    exit;
}

$root = dirname(__DIR__);
require_once $root . '/config.php';
require_once $root . '/includes/indexnow.php';
require_once $root . '/inc/routes.php';

/**
 * Print CLI usage help.
 */
function indexnow_cli_help(): void
{
    $help = <<<TXT
NCR Ambulance - IndexNow CLI Tool

Usage:
  php scripts/indexnow-deploy.php --from=<sha> --to=<sha> [options]
  php scripts/indexnow-deploy.php <prev_sha> <curr_sha> [options]
  php scripts/indexnow-deploy.php --bulk [options]
  php scripts/indexnow-deploy.php --url=<url> [--url=<url> ...] [options]
  php scripts/indexnow-deploy.php --check-key

Options:
  --from=<sha>          Previous deployed Git commit hash
  --to=<sha>            Current deployed Git commit hash (default: HEAD)
  --bulk                Submit all currently public, indexable URLs (one-time)
  --url=<url>           Submit specific URL(s) (repeatable, or comma-separated via --urls=)
  --urls=<u1,u2>        Comma-separated list of URLs to submit
  --check-key           Verify https://ncrambulance.in/05ee193ca82241fb86445af66bbafdaf.txt
  --test-mode           Dry run: validate, apply SEO safeguards, and log without sending
  --dry-run             Alias for --test-mode
  --simulate-failure    With --test-mode, simulate a 503 failure to verify retry & error logging
  --help                Show this help message

TXT;
    fwrite(STDOUT, $help);
}

/**
 * Load all currently indexable paths from inc/sitemap-urls.php as a lookup map [path => true].
 *
 * @return array<string, bool>
 */
function indexnow_load_sitemap_indexable_map(string $root): array
{
    static $map = null;
    if ($map !== null) {
        return $map;
    }

    $urls = [];
    $sitemapFile = $root . '/inc/sitemap-urls.php';
    if (is_file($sitemapFile)) {
        (function () use ($sitemapFile, &$urls) {
            require $sitemapFile;
        })();
    }

    $map = [];
    foreach ($urls as $path => $_meta) {
        $map[(string)$path] = true;
    }
    return $map;
}

/**
 * Check if a repo-relative file path is in a private, non-public, or excluded location.
 */
function indexnow_is_excluded_path(string $relPath): bool
{
    $relPath = ltrim(str_replace('\\', '/', $relPath), '/');
    if ($relPath === '' || substr($relPath, -4) !== '.php') {
        return true;
    }

    // Never submit IndexNow integration files themselves or root controllers/helpers.
    $excludedExact = [
        'config.php',
        'header.php',
        'footer.php',
        'ambulance.php',
        'location.php',
        'route.php',
        'sitemap.php',
        'rss.php',
    ];
    if (in_array($relPath, $excludedExact, true)) {
        return true;
    }

    // Route data files under data/routes/pages/*.php map to public /{slug}/ URLs.
    if (preg_match('#^data/routes/pages/([^/]+)\.php$#', $relPath)) {
        return false;
    }

    $excludedPrefixes = [
        'inc/',
        'includes/',
        'templates/',
        'scripts/',
        'tools/',
        'logs/',
        'vendor/',
        'private/',
        'dispatch/',
        'data/',
        'reports/',
        'research_notes/',
        'docs/',
        'assets/',
        'node_modules/',
        '_ds/',
        '.git/',
        '.github/',
        'blog/_inc/',
        'blog/_queue/',
    ];

    foreach ($excludedPrefixes as $prefix) {
        if (strpos($relPath, $prefix) === 0) {
            return true;
        }
    }

    // Exclude any underscore-prefixed or dot-prefixed PHP file anywhere.
    $segments = explode('/', $relPath);
    foreach ($segments as $seg) {
        if ($seg !== '' && ($seg[0] === '_' || $seg[0] === '.')) {
            return true;
        }
    }

    return false;
}

/**
 * Map a repo-relative public PHP file path to its canonical URL path (starting with '/'),
 * or null if it does not correspond to a public page.
 */
function indexnow_map_file_to_path(string $relPath): ?string
{
    $relPath = ltrim(str_replace('\\', '/', $relPath), '/');
    if (indexnow_is_excluded_path($relPath)) {
        return null;
    }

    // 1. Delhi-to-destination route pages: data/routes/pages/{slug}.php -> /{slug}/
    if (preg_match('#^data/routes/pages/([a-z0-9-]+)\.php$#i', $relPath, $m)) {
        return '/' . strtolower($m[1]) . '/';
    }

    // 2. Root static pages
    if (strpos($relPath, '/') === false) {
        if ($relPath === 'index.php') {
            return '/';
        }
        $extensionless = ['contact.php', 'work-with-us.php', 'html-sitemap.php'];
        if (in_array($relPath, $extensionless, true)) {
            return '/' . substr($relPath, 0, -4);
        }
        $keepExt = ['privacy-policy.php', 'terms-and-conditions.php', 'disclaimer.php'];
        if (in_array($relPath, $keepExt, true)) {
            return '/' . $relPath;
        }
        return null;
    }

    // 3. Blog pages
    if ($relPath === 'blog/index.php') {
        return '/blog/';
    }
    if (preg_match('#^blog/([a-z0-9-]+)\.php$#i', $relPath, $m)) {
        return '/blog/' . $m[1];
    }

    // 4. Physical /ambulance/ location pages (must be index.php inside a folder)
    if ($relPath === 'ambulance/index.php') {
        return '/ambulance/';
    }
    if (preg_match('#^ambulance/(.+)/index\.php$#i', $relPath, $m)) {
        return '/ambulance/' . strtolower(trim($m[1], '/')) . '/';
    }

    return null;
}

/**
 * Inspect file contents or route metadata to ensure a live/changed file is indexable
 * (not draft, not noindex, not 404).
 */
function indexnow_is_public_and_indexable(string $root, string $relPath, string $urlPath): bool
{
    $relPath = ltrim(str_replace('\\', '/', $relPath), '/');
    $absPath = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);

    if (!is_file($absPath)) {
        return false;
    }

    // Route pages: check published status & staged indexing rules.
    if (preg_match('#^data/routes/pages/([a-z0-9-]+)\.php$#i', $relPath, $m)) {
        $slug = strtolower($m[1]);
        return route_is_indexable($slug);
    }

    // Quick check for explicit noindex or 404 response in static/blog PHP files.
    $head = @file_get_contents($absPath, false, null, 0, 8192);
    if (is_string($head)) {
        if (preg_match('/\$page_robots\s*=\s*[\'"]noindex/i', $head)) {
            return false;
        }
        if (preg_match('/http_response_code\s*\(\s*404\s*\)/i', $head)) {
            return false;
        }
    }

    // For /ambulance/ pages, also verify against sitemap-urls.php (respects STAGED_INDEXING).
    if (strpos($urlPath, '/ambulance/') === 0) {
        $sitemapMap = indexnow_load_sitemap_indexable_map($root);
        return isset($sitemapMap[$urlPath]);
    }

    return true;
}

/**
 * For a deleted route page, check whether it was previously published in Git.
 * Never notify IndexNow if a never-published draft was deleted.
 */
function indexnow_was_route_published_at(string $root, string $commit, string $relPath): bool
{
    if (!preg_match('#^data/routes/pages/([a-z0-9-]+)\.php$#i', $relPath)) {
        return true;
    }

    $cmd = sprintf(
        'git -C %s show %s:%s 2>&1',
        escapeshellarg($root),
        escapeshellarg($commit),
        escapeshellarg($relPath)
    );
    $out = [];
    $rc  = 0;
    @exec($cmd, $out, $rc);
    if ($rc !== 0) {
        return true;
    }
    $content = implode("\n", $out);
    if (preg_match("/'status'\s*=>\s*'draft'/", $content)) {
        return false;
    }
    return true;
}

/**
 * Collect changed URLs between two Git commits.
 *
 * @return array{urls: string[], details: array<string, string[]>, error: string|null}
 */
function indexnow_collect_git_changes(string $root, string $fromCommit, string $toCommit): array
{
    $cmd = sprintf(
        'git -C %s diff --name-status -M %s %s 2>&1',
        escapeshellarg($root),
        escapeshellarg($fromCommit),
        escapeshellarg($toCommit)
    );
    $lines = [];
    $rc    = 0;
    @exec($cmd, $lines, $rc);

    if ($rc !== 0) {
        return [
            'urls'    => [],
            'details' => [],
            'error'   => 'git diff failed: ' . implode(' | ', $lines),
        ];
    }

    $urls    = [];
    $details = [
        'added'    => [],
        'modified' => [],
        'renamed'  => [],
        'deleted'  => [],
        'skipped'  => [],
    ];

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts  = preg_split("/\t+/", $line);
        $status = $parts[0] ?? '';

        if ($status === 'A' || $status === 'M') {
            $file = $parts[1] ?? '';
            $path = indexnow_map_file_to_path($file);
            if ($path === null || !indexnow_is_public_and_indexable($root, $file, $path)) {
                $details['skipped'][] = $file;
                continue;
            }
            $full = INDEXNOW_BASE_URL . $path;
            $urls[] = $full;
            $details[$status === 'A' ? 'added' : 'modified'][] = $full;
        } elseif (strpos($status, 'R') === 0) {
            $oldFile = $parts[1] ?? '';
            $newFile = $parts[2] ?? '';

            $oldPath = indexnow_map_file_to_path($oldFile);
            if ($oldPath !== null && indexnow_was_route_published_at($root, $fromCommit, $oldFile)) {
                $oldFull = INDEXNOW_BASE_URL . $oldPath;
                $urls[] = $oldFull;
                $details['renamed'][] = 'OLD: ' . $oldFull;
            } else {
                $details['skipped'][] = $oldFile;
            }

            $newPath = indexnow_map_file_to_path($newFile);
            if ($newPath !== null && indexnow_is_public_and_indexable($root, $newFile, $newPath)) {
                $newFull = INDEXNOW_BASE_URL . $newPath;
                $urls[] = $newFull;
                $details['renamed'][] = 'NEW: ' . $newFull;
            } else {
                $details['skipped'][] = $newFile;
            }
        } elseif ($status === 'D') {
            $file = $parts[1] ?? '';
            $path = indexnow_map_file_to_path($file);
            if ($path === null || !indexnow_was_route_published_at($root, $fromCommit, $file)) {
                $details['skipped'][] = $file;
                continue;
            }
            $full = INDEXNOW_BASE_URL . $path;
            $urls[] = $full;
            $details['deleted'][] = $full;
        }
    }

    return [
        'urls'    => array_values(array_unique($urls)),
        'details' => $details,
        'error'   => null,
    ];
}

// --- Parse CLI arguments ---
$fromCommit      = null;
$toCommit        = 'HEAD';
$bulk            = false;
$checkKey        = false;
$testMode        = false;
$simulateFailure = false;
$explicitUrls    = [];
$positional      = [];

for ($i = 1; $i < $argc; $i++) {
    $arg = $argv[$i];
    if ($arg === '--help' || $arg === '-h') {
        indexnow_cli_help();
        exit(0);
    } elseif (strpos($arg, '--from=') === 0) {
        $fromCommit = substr($arg, 7);
    } elseif (strpos($arg, '--to=') === 0) {
        $toCommit = substr($arg, 5);
    } elseif ($arg === '--bulk') {
        $bulk = true;
    } elseif ($arg === '--check-key') {
        $checkKey = true;
    } elseif ($arg === '--test-mode' || $arg === '--dry-run') {
        $testMode = true;
    } elseif ($arg === '--simulate-failure') {
        $simulateFailure = true;
    } elseif (strpos($arg, '--url=') === 0) {
        $explicitUrls[] = substr($arg, 6);
    } elseif (strpos($arg, '--urls=') === 0) {
        foreach (explode(',', substr($arg, 7)) as $u) {
            if (trim($u) !== '') {
                $explicitUrls[] = trim($u);
            }
        }
    } elseif ($arg[0] !== '-') {
        $positional[] = $arg;
    } else {
        fwrite(STDERR, "Unknown option: {$arg}\n");
        exit(2);
    }
}

if ($fromCommit === null && count($positional) >= 1) {
    $fromCommit = $positional[0];
    if (isset($positional[1])) {
        $toCommit = $positional[1];
    }
}

if ($checkKey) {
    $res = indexnow_check_key_accessibility();
    echo "Key URL: " . INDEXNOW_KEY_LOCATION . "\n";
    echo "HTTP Status: " . $res['http_code'] . "\n";
    echo "Valid Match: " . ($res['ok'] ? 'YES' : 'NO') . "\n";
    if ($res['curl_error'] !== '') {
        echo "cURL Error: " . $res['curl_error'] . "\n";
    }
    exit($res['ok'] ? 0 : 1);
}

$targetUrls = [];

if (!empty($explicitUrls)) {
    $targetUrls = $explicitUrls;
} elseif ($bulk) {
    $sitemapMap = indexnow_load_sitemap_indexable_map($root);
    foreach (array_keys($sitemapMap) as $path) {
        $targetUrls[] = INDEXNOW_BASE_URL . $path;
    }
    echo "Bulk mode: discovered " . count($targetUrls) . " indexable public URL(s).\n";
} elseif ($fromCommit !== null && $fromCommit !== '') {
    $diff = indexnow_collect_git_changes($root, $fromCommit, $toCommit);
    if ($diff['error'] !== null) {
        indexnow_log('ERROR', 'Git diff failed in indexnow-deploy.php', [
            'from'  => $fromCommit,
            'to'    => $toCommit,
            'error' => $diff['error'],
        ]);
        fwrite(STDERR, $diff['error'] . "\n");
        exit(1);
    }
    $targetUrls = $diff['urls'];
    echo sprintf(
        "Git diff (%s..%s): added=%d, modified=%d, renamed=%d, deleted=%d, skipped=%d\n",
        $fromCommit,
        $toCommit,
        count($diff['details']['added']),
        count($diff['details']['modified']),
        count($diff['details']['renamed']),
        count($diff['details']['deleted']),
        count($diff['details']['skipped'])
    );
} else {
    indexnow_cli_help();
    exit(1);
}

if (empty($targetUrls)) {
    echo "No public indexable URLs to submit.\n";
    exit(0);
}

$result = indexnow_submit($targetUrls, [
    'test_mode'        => $testMode,
    'simulate_failure' => $simulateFailure,
    'retry_delay_ms'   => $simulateFailure ? 100 : 1000,
]);

echo "Mode: " . ($result['test_mode'] ? 'TEST MODE (no live HTTP POST)' : 'LIVE') . "\n";
echo "Valid URLs: " . $result['submitted_count'] . "\n";
if (!empty($result['invalid_urls'])) {
    echo "Rejected URLs: " . implode(', ', $result['invalid_urls']) . "\n";
}

foreach ($result['batches'] as $b) {
    echo sprintf(
        "Batch #%d: count=%d, http=%d, attempts=%d, status=%s\n",
        $b['batch'],
        $b['count'],
        $b['http_code'],
        $b['attempts'],
        $b['success'] ? 'OK' : 'FAILED'
    );
    if (!empty($b['curl_error'])) {
        echo "  cURL Error: " . $b['curl_error'] . "\n";
    }
}

exit($result['success'] ? 0 : 1);
