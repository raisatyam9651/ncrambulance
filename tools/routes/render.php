<?php
/**
 * Render one site URL from the command line (no web server needed).
 *   php tools/routes/render.php "/ambulance-service-delhi-to-bihar/?preview=1" > page.html
 * Prints the HTML on stdout and "STATUS <http code>" on stderr.
 */
$path = $argv[1] ?? '/';
$root = realpath(__DIR__ . '/../..');
chdir($root);
$_SERVER['REQUEST_URI']  = $path;
$_SERVER['QUERY_STRING'] = (string)parse_url($path, PHP_URL_QUERY);
$_SERVER['HTTP_HOST']    = 'localhost';
parse_str($_SERVER['QUERY_STRING'], $_GET);
register_shutdown_function(function () { fwrite(STDERR, 'STATUS ' . (http_response_code() ?: 200) . "\n"); });

$u = (string)parse_url($path, PHP_URL_PATH);
if (preg_match('#^/ambulance-service-[a-z0-9-]+-to-[a-z0-9-]+/?$#i', $u)) {
    require $root . '/route.php';
} elseif (preg_match('#^/ambulance(/|$)#', $u)) {
    $f = $root . rtrim($u, '/') . '/index.php';
    require is_file($f) ? $f : $root . '/ambulance.php';
} elseif (preg_match('#^/blog/([a-z0-9-]+)$#', $u, $m) && is_file("$root/blog/{$m[1]}.php")) {
    require "$root/blog/{$m[1]}.php";
} elseif ($u === '/' || $u === '/blog/') {
    require $root . ($u === '/' ? '/index.php' : '/blog/index.php');
} elseif (is_file($root . $u . '.php')) {
    require $root . $u . '.php';
} else {
    http_response_code(404);
}
