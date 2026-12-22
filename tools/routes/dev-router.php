<?php
/**
 * Local preview without Apache (mirrors the .htaccess rules that matter for route and location pages):
 *   php -S localhost:8085 tools/routes/dev-router.php
 * then open http://localhost:8085/ambulance-service-delhi-to-bihar/?preview=1
 */
$root = realpath(__DIR__ . '/../..');
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
chdir($root);

if (preg_match('#^/ambulance-service-[a-z0-9-]+-to-[a-z0-9-]+/?$#i', $uri)) { require $root . '/route.php'; return true; }
if ($uri === '/sitemap.xml') { require $root . '/sitemap.php'; return true; }
if (preg_match('#^/(data|inc|templates|dispatch/data)/|^/dispatch/_#', $uri)) { http_response_code(403); return true; }

$file = $root . $uri;
if (is_file($file) && substr($file, -4) !== '.php') return false;                      // static asset
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) { require rtrim($file, '/') . '/index.php'; return true; }
if (preg_match('#^/ambulance(/.*)?$#', $uri)) { require $root . '/ambulance.php'; return true; }
if (is_file($root . $uri . '.php')) { require $root . $uri . '.php'; return true; }     // /contact -> contact.php
return false;
