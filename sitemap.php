<?php
/**
 * Dynamic XML sitemap, served at /sitemap.xml (see .htaccess).
 * Covers all indexable URLs: static & NCR pages, published /ambulance-service/ pages,
 * all UP/Bihar/Jharkhand /ambulance/ routes, and the first-aid blog, with image tags.
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/xml; charset=utf-8');

require __DIR__ . '/inc/sitemap-urls.php';   // fills $urls

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($urls as $path => [$lastmod, $priority, $image]) {
    echo '  <url>'
        . '<loc>' . htmlspecialchars(SITE_URL . $path, ENT_XML1) . '</loc>'
        . '<lastmod>' . $lastmod . '</lastmod>'
        . '<priority>' . $priority . '</priority>';
    if ($image) {
        echo '<image:image><image:loc>' . htmlspecialchars(SITE_URL . $image, ENT_XML1) . '</image:loc></image:image>';
    }
    echo "</url>\n";
}
echo "</urlset>\n";
