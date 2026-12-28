<?php
/**
 * Bing / IndexNow integration for ncrambulance.in.
 *
 * Provides reusable functions to validate, deduplicate, batch, and submit URLs
 * to the IndexNow API with timeout, retry, and private logging support.
 *
 * This file must never be exposed directly to web visitors.
 */

if (PHP_SAPI !== 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    exit;
}

if (defined('INDEXNOW_LOADED')) {
    return;
}
define('INDEXNOW_LOADED', true);

define('INDEXNOW_HOST', 'ncrambulance.in');
define('INDEXNOW_SCHEME', 'https');
define('INDEXNOW_BASE_URL', INDEXNOW_SCHEME . '://' . INDEXNOW_HOST);
define('INDEXNOW_KEY', '05ee193ca82241fb86445af66bbafdaf');
define('INDEXNOW_KEY_LOCATION', INDEXNOW_BASE_URL . '/' . INDEXNOW_KEY . '.txt');
define('INDEXNOW_ENDPOINT', 'https://api.indexnow.org/indexnow');
define('INDEXNOW_MAX_BATCH_SIZE', 10000);

/**
 * Resolve the private log file path.
 * Prefers INDEXNOW_LOG_PATH env var or a sibling ../logs/ directory outside web root
 * if it exists and is writable; otherwise falls back to <project_root>/logs/indexnow.log.
 */
function indexnow_log_path(): string
{
    $envPath = getenv('INDEXNOW_LOG_PATH');
    if (is_string($envPath) && trim($envPath) !== '') {
        return trim($envPath);
    }

    $root = dirname(__DIR__);
    $outsideDir = dirname($root) . DIRECTORY_SEPARATOR . 'logs';
    if (is_dir($outsideDir) && is_writable($outsideDir)) {
        return $outsideDir . DIRECTORY_SEPARATOR . 'indexnow.log';
    }

    return $root . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'indexnow.log';
}

/**
 * Append a structured entry to the private IndexNow log file.
 * Never throws or prints errors to web output.
 */
function indexnow_log(string $level, string $message, array $context = []): void
{
    $path = indexnow_log_path();
    $dir  = dirname($path);

    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }

    try {
        $dt = new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata'));
        $timestamp = $dt->format('Y-m-d H:i:s P');
    } catch (Throwable $e) {
        $timestamp = gmdate('Y-m-d H:i:s') . ' UTC';
    }

    $line = sprintf('[%s] [%s] %s', $timestamp, strtoupper($level), $message);
    if (!empty($context)) {
        $json = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json !== false) {
            $line .= ' ' . $json;
        }
    }
    $line .= PHP_EOL;

    @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);
}

/**
 * Validate that a URL belongs to https://ncrambulance.in (or http/https on exact host).
 * Normalizes scheme to https://ncrambulance.in and strips fragments.
 */
function indexnow_normalize_url(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }

    // Allow relative paths starting with '/' to be converted to full canonical URLs.
    if ($url[0] === '/') {
        $url = INDEXNOW_BASE_URL . $url;
    }

    $parts = @parse_url($url);
    if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
        return null;
    }

    $scheme = strtolower($parts['scheme']);
    $host   = strtolower($parts['host']);

    if (!in_array($scheme, ['http', 'https'], true)) {
        return null;
    }

    if ($host !== INDEXNOW_HOST) {
        return null;
    }

    $path = $parts['path'] ?? '/';
    if ($path === '') {
        $path = '/';
    }

    $normalized = INDEXNOW_BASE_URL . $path;
    if (isset($parts['query']) && $parts['query'] !== '') {
        $normalized .= '?' . $parts['query'];
    }

    return $normalized;
}

/**
 * Filter, validate, and deduplicate an input URL or list of URLs.
 *
 * @param string|array $urls
 * @return array{valid: string[], invalid: string[]}
 */
function indexnow_prepare_urls($urls): array
{
    if (is_string($urls)) {
        $urls = [$urls];
    } elseif (!is_array($urls)) {
        return ['valid' => [], 'invalid' => []];
    }

    $valid   = [];
    $invalid = [];
    $seen    = [];

    foreach ($urls as $raw) {
        if (!is_string($raw)) {
            continue;
        }
        $norm = indexnow_normalize_url($raw);
        if ($norm === null) {
            if (trim($raw) !== '') {
                $invalid[] = trim($raw);
            }
            continue;
        }
        if (!isset($seen[$norm])) {
            $seen[$norm] = true;
            $valid[]     = $norm;
        }
    }

    return ['valid' => $valid, 'invalid' => $invalid];
}

/**
 * Determine whether an IndexNow response should be retried.
 * Retries transport errors (HTTP 0), rate limits (429), and 5xx server errors.
 * Does NOT retry 4xx client/validation errors (400, 403, 422, etc.).
 */
function indexnow_is_retryable(int $httpCode, string $curlError): bool
{
    if ($httpCode === 0 || $curlError !== '') {
        return true;
    }
    if ($httpCode === 429) {
        return true;
    }
    if ($httpCode >= 500 && $httpCode <= 599) {
        return true;
    }
    return false;
}

/**
 * Execute a single HTTP POST request to the IndexNow endpoint via PHP cURL.
 *
 * @return array{http_code: int, response: string, curl_error: string, curl_errno: int}
 */
function indexnow_post_batch(array $urlBatch, array $options = []): array
{
    $endpoint       = $options['endpoint'] ?? INDEXNOW_ENDPOINT;
    $connectTimeout = max(1, (int)($options['connect_timeout'] ?? 10));
    $timeout        = max(1, (int)($options['timeout'] ?? 20));

    if (!function_exists('curl_init')) {
        return [
            'http_code'  => 0,
            'response'   => '',
            'curl_error' => 'PHP cURL extension is not available.',
            'curl_errno' => -1,
        ];
    }

    $payload = json_encode([
        'host'        => INDEXNOW_HOST,
        'key'         => INDEXNOW_KEY,
        'keyLocation' => INDEXNOW_KEY_LOCATION,
        'urlList'     => array_values($urlBatch),
    ], JSON_UNESCAPED_SLASHES);

    if ($payload === false) {
        return [
            'http_code'  => 0,
            'response'   => '',
            'curl_error' => 'Failed to encode JSON payload.',
            'curl_errno' => -2,
        ];
    }

    $ch = curl_init($endpoint);
    if ($ch === false) {
        return [
            'http_code'  => 0,
            'response'   => '',
            'curl_error' => 'Failed to initialize cURL handle.',
            'curl_errno' => -3,
        ];
    }

    $curlOpts = [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json; charset=utf-8',
            'Accept: application/json, text/plain;q=0.8',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => $connectTimeout,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_USERAGENT      => 'NCRAmbulance-IndexNow/1.0 (+https://ncrambulance.in)',
    ];

    // Allow custom CA bundle via env if needed on Windows/restricted hosts.
    $caInfo = getenv('INDEXNOW_CAINFO');
    if (is_string($caInfo) && $caInfo !== '' && is_file($caInfo)) {
        $curlOpts[CURLOPT_CAINFO] = $caInfo;
    }

    curl_setopt_array($ch, $curlOpts);

    $response = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    $curlNo   = curl_errno($ch);

    if (PHP_VERSION_ID < 80000) {
        curl_close($ch);
    }

    return [
        'http_code'  => $httpCode,
        'response'   => is_string($response) ? $response : '',
        'curl_error' => $curlErr,
        'curl_errno' => $curlNo,
    ];
}

/**
 * Submit one or more URLs to IndexNow.
 *
 * Accepted options:
 *   - test_mode (bool): Validate, deduplicate, batch, and log without sending HTTP requests.
 *   - max_retries (int): Max retry attempts on temporary failures (default 2).
 *   - retry_delay_ms (int): Base delay between retries in ms (default 1000, doubles per attempt).
 *   - connect_timeout (int): cURL connect timeout in seconds (default 10).
 *   - timeout (int): cURL execution timeout in seconds (default 20).
 *   - endpoint (string): Override endpoint (for testing).
 *   - simulate_failure (bool): In test_mode, simulate a failed submission & retry logging.
 *
 * @param string|array $urls
 * @param array $options
 * @return array{
 *   success: bool,
 *   test_mode: bool,
 *   submitted_count: int,
 *   invalid_urls: string[],
 *   batches: array<int, array<string, mixed>>
 * }
 */
function indexnow_submit($urls, array $options = []): array
{
    $testMode        = !empty($options['test_mode']);
    $simulateFailure = !empty($options['simulate_failure']);
    $maxRetries      = max(0, (int)($options['max_retries'] ?? 2));
    $retryDelayMs    = max(0, (int)($options['retry_delay_ms'] ?? 1000));

    $prepared = indexnow_prepare_urls($urls);
    $valid    = $prepared['valid'];
    $invalid  = $prepared['invalid'];

    if (!empty($invalid)) {
        indexnow_log('WARNING', 'Rejected invalid/off-domain URLs', [
            'invalid_urls' => $invalid,
        ]);
    }

    if (empty($valid)) {
        indexnow_log('INFO', 'No valid URLs to submit.', [
            'test_mode' => $testMode,
        ]);
        return [
            'success'         => empty($invalid),
            'test_mode'       => $testMode,
            'submitted_count' => 0,
            'invalid_urls'    => $invalid,
            'batches'         => [],
        ];
    }

    $batches    = array_chunk($valid, INDEXNOW_MAX_BATCH_SIZE);
    $allSuccess = true;
    $results    = [];

    foreach ($batches as $batchIdx => $batch) {
        $batchNum = $batchIdx + 1;

        if ($testMode && !$simulateFailure) {
            indexnow_log('INFO', '[TEST MODE] Prepared IndexNow batch (not sent)', [
                'batch' => $batchNum,
                'count' => count($batch),
                'urls'  => $batch,
            ]);
            $results[] = [
                'batch'     => $batchNum,
                'count'     => count($batch),
                'urls'      => $batch,
                'http_code' => 0,
                'response'  => 'TEST_MODE_SKIPPED',
                'attempts'  => 0,
                'success'   => true,
            ];
            continue;
        }

        $attempt   = 0;
        $succeeded = false;
        $lastRes   = null;

        while ($attempt <= $maxRetries) {
            $attempt++;

            if ($testMode && $simulateFailure) {
                $lastRes = [
                    'http_code'  => 503,
                    'response'   => 'Simulated temporary service unavailable',
                    'curl_error' => '',
                    'curl_errno' => 0,
                ];
            } else {
                $lastRes = indexnow_post_batch($batch, $options);
            }

            $httpCode = $lastRes['http_code'];
            if (in_array($httpCode, [200, 202], true)) {
                $succeeded = true;
                indexnow_log('INFO', 'IndexNow submission succeeded', [
                    'batch'     => $batchNum,
                    'attempt'   => $attempt,
                    'http_code' => $httpCode,
                    'response'  => $lastRes['response'],
                    'count'     => count($batch),
                    'urls'      => $batch,
                ]);
                break;
            }

            $retryable = indexnow_is_retryable($httpCode, $lastRes['curl_error']);
            if ($retryable && $attempt <= $maxRetries) {
                $delayMs = $retryDelayMs * (2 ** ($attempt - 1));
                indexnow_log('WARNING', 'IndexNow temporary failure; retrying', [
                    'batch'      => $batchNum,
                    'attempt'    => $attempt,
                    'next_delay' => $delayMs . 'ms',
                    'http_code'  => $httpCode,
                    'curl_error' => $lastRes['curl_error'],
                    'response'   => $lastRes['response'],
                    'count'      => count($batch),
                ]);
                if ($delayMs > 0) {
                    usleep($delayMs * 1000);
                }
                continue;
            }

            indexnow_log('ERROR', 'IndexNow submission failed', [
                'batch'      => $batchNum,
                'attempt'    => $attempt,
                'retryable'  => $retryable,
                'http_code'  => $httpCode,
                'curl_error' => $lastRes['curl_error'],
                'response'   => $lastRes['response'],
                'count'      => count($batch),
                'urls'       => $batch,
            ]);
            break;
        }

        if (!$succeeded) {
            $allSuccess = false;
        }

        $results[] = [
            'batch'      => $batchNum,
            'count'      => count($batch),
            'urls'       => $batch,
            'http_code'  => $lastRes['http_code'] ?? 0,
            'response'   => $lastRes['response'] ?? '',
            'curl_error' => $lastRes['curl_error'] ?? '',
            'attempts'   => $attempt,
            'success'    => $succeeded,
        ];
    }

    return [
        'success'         => $allSuccess,
        'test_mode'       => $testMode,
        'submitted_count' => count($valid),
        'invalid_urls'    => $invalid,
        'batches'         => $results,
    ];
}

/**
 * Verify that the IndexNow key file is publicly accessible and matches INDEXNOW_KEY.
 *
 * @return array{ok: bool, http_code: int, body: string, curl_error: string}
 */
function indexnow_check_key_accessibility(int $timeout = 10): array
{
    if (!function_exists('curl_init')) {
        return [
            'ok'         => false,
            'http_code'  => 0,
            'body'       => '',
            'curl_error' => 'PHP cURL extension is not available.',
        ];
    }

    $ch = curl_init(INDEXNOW_KEY_LOCATION);
    if ($ch === false) {
        return [
            'ok'         => false,
            'http_code'  => 0,
            'body'       => '',
            'curl_error' => 'Failed to initialize cURL handle.',
        ];
    }

    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_USERAGENT      => 'NCRAmbulance-IndexNow/1.0 (+https://ncrambulance.in)',
    ];
    $caInfo = getenv('INDEXNOW_CAINFO');
    if (is_string($caInfo) && $caInfo !== '' && is_file($caInfo)) {
        $opts[CURLOPT_CAINFO] = $caInfo;
    }

    curl_setopt_array($ch, $opts);
    $body     = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);

    if (PHP_VERSION_ID < 80000) {
        curl_close($ch);
    }

    $bodyStr = is_string($body) ? trim($body) : '';
    $ok      = ($httpCode === 200 && $bodyStr === INDEXNOW_KEY);

    return [
        'ok'         => $ok,
        'http_code'  => $httpCode,
        'body'       => $bodyStr,
        'curl_error' => $curlErr,
    ];
}
