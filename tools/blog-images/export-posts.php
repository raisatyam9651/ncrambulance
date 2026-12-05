<?php
// Prints every blog post's metadata as JSON (used by generate.mjs).
// Pass --include-queue to also export queued posts from blog/_queue/YYYY-MM-DD__<slug>.php.
require __DIR__ . '/../../blog/_inc/blog.php';
$includeQueue = in_array('--include-queue', $argv ?? [], true);
$out = [];
foreach (all_posts() as $slug => $p) {
  $p['category_name'] = BLOG_CATEGORIES[$p['category']]['name'] ?? '';
  $p['color'] = BLOG_CATEGORIES[$p['category']]['color'] ?? '#DC2626';
  $out[] = $p;
}
if ($includeQueue) {
  $queueFiles = glob(blog_dir() . '/_queue/*.php') ?: [];
  sort($queueFiles);
  $loadQueueMeta = static function ($file) {
    $BLOG_META_ONLY = true;
    return include $file;
  };
  foreach ($queueFiles as $file) {
    $base = basename($file, '.php');
    $slug = preg_replace('/^\d{4}-\d{2}-\d{2}__/', '', $base);
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) continue;
    $p = $loadQueueMeta($file);
    if (!is_array($p)) continue;
    $p['slug'] = $slug;
    $p['category_name'] = BLOG_CATEGORIES[$p['category']]['name'] ?? '';
    $p['color'] = BLOG_CATEGORIES[$p['category']]['color'] ?? '#DC2626';
    $out[] = $p;
  }
}
echo json_encode(['phone' => BLOG_PHONE, 'brand' => BRAND, 'posts' => $out], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
