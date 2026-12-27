<?php
/**
 * Dynamic RSS 2.0 feed for the first-aid blog, served at /rss.xml and /blog/rss.xml (see .htaccess).
 * Updates automatically whenever a scheduled or new post is added to blog/.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/blog/_inc/blog.php';

date_default_timezone_set('Asia/Kolkata');

header('Content-Type: application/rss+xml; charset=utf-8');
header('X-Robots-Tag: noindex, follow');

$xmlEsc = static fn($v): string => htmlspecialchars((string)$v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

$posts = array_values(all_posts());
usort($posts, static function ($a, $b) {
    $da = strtotime((string)($a['date'] ?? '1970-01-01')) ?: 0;
    $db = strtotime((string)($b['date'] ?? '1970-01-01')) ?: 0;
    return ($db <=> $da) ?: (($b['order'] ?? 0) <=> ($a['order'] ?? 0));
});

$reqPath = strtok((string)($_SERVER['REQUEST_URI'] ?? '/rss.xml'), '?');
$selfUrl = SITE_URL . ($reqPath === '/blog/rss.xml' ? '/blog/rss.xml' : '/rss.xml');

$latestTs = time();
if (!empty($posts[0])) {
    $firstDate = (string)($posts[0]['date'] ?? '');
    $t = strtotime($firstDate . ' 07:00:00 +0530');
    if ($t) $latestTs = $t;
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
  <channel>
    <title><?= $xmlEsc(BRAND . ' — First Aid & Emergency Blog') ?></title>
    <link><?= $xmlEsc(SITE_URL . '/blog/') ?></link>
    <description><?= $xmlEsc('Emergency first aid guides, CPR instructions, trauma care, and ICU ambulance transfer advice across Delhi NCR.') ?></description>
    <language>en-in</language>
    <lastBuildDate><?= date(DATE_RSS, $latestTs) ?></lastBuildDate>
    <ttl>60</ttl>
    <atom:link href="<?= $xmlEsc($selfUrl) ?>" rel="self" type="application/rss+xml" />
    <image>
      <url><?= $xmlEsc(SITE_URL . '/assets/blog/blog-cover.jpg') ?></url>
      <title><?= $xmlEsc(BRAND . ' — First Aid & Emergency Blog') ?></title>
      <link><?= $xmlEsc(SITE_URL . '/blog/') ?></link>
    </image>
<?php foreach ($posts as $p):
    $slug    = (string)$p['slug'];
    $link    = SITE_URL . post_url($slug);
    $pubRaw  = (string)($p['date'] ?? '');
    $pubTs   = strtotime($pubRaw . ' 07:00:00 +0530') ?: (@filemtime(__DIR__ . '/blog/' . $slug . '.php') ?: time());
    $catName = BLOG_CATEGORIES[$p['category'] ?? '']['name'] ?? 'First Aid';
    $desc    = trim((string)($p['description'] ?? $p['excerpt'] ?? ''));
    $imgRel  = post_image($slug, '', 'jpg');
    $imgAbs  = __DIR__ . $imgRel;
    $imgSize = is_file($imgAbs) ? (int)@filesize($imgAbs) : 0;
?>
    <item>
      <title><?= $xmlEsc($p['title'] ?? $slug) ?></title>
      <link><?= $xmlEsc($link) ?></link>
      <guid isPermaLink="true"><?= $xmlEsc($link) ?></guid>
      <pubDate><?= date(DATE_RSS, $pubTs) ?></pubDate>
      <dc:creator><?= $xmlEsc(BRAND) ?></dc:creator>
      <category><?= $xmlEsc($catName) ?></category>
      <description><?= $xmlEsc($desc) ?></description>
<?php if ($imgSize > 0): ?>
      <enclosure url="<?= $xmlEsc(SITE_URL . $imgRel) ?>" length="<?= $imgSize ?>" type="image/jpeg" />
<?php endif; ?>
    </item>
<?php endforeach; ?>
  </channel>
</rss>
