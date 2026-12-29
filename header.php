<?php
/**
 * Shared header.
 * Optional variables a page can set BEFORE including this file:
 *   $page_title, $page_desc, $page_canonical (path, e.g. '/contact'), $page_robots,
 *   $page_schema (array of JSON-LD objects), $page_og_image (path),
 *   $page_og_title, $page_og_desc (default: title and description),
 *   $page_tagline (small line under the logo),
 *   $static_page = true  -> server-rendered page without the design-component runtime (fast, used by location pages).
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/schema.php';

$static_page    = !empty($static_page);
$page_title     = $page_title ?? 'Ambulance Service in Delhi NCR - 7317564794';
$page_desc      = $page_desc ?? '24/7 Ambulance Service in Delhi NCR. Call or WhatsApp +91 7317564794 for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances.';
$page_canonical = $page_canonical ?? strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$page_tagline   = $page_tagline ?? 'Ambulance Service · Delhi NCR';
$page_og_image  = $page_og_image ?? '/assets/img/emergency-ambulance.webp';
$page_robots    = $page_robots ?? 'index, follow, max-image-preview:large';
$page_author    = $page_author ?? BRAND;
$page_publisher = $page_publisher ?? BRAND;
if (empty($page_keywords)) {
    $_core = trim((string)preg_replace('/\s*[-|]\s*' . preg_quote(PHONE_NUMBER, '/') . '\s*$/', '', $page_title));
    $_kwCore = str_replace(',', '', $_core);
    if (preg_match('/^(.+?)\s+to\s+Delhi\s+Ambulance$/i', $_core, $_km)) {
        $_place = trim(str_replace(',', '', $_km[1]));
        $page_keywords = "$_kwCore, $_place to Delhi AIIMS Ambulance, ICU Ambulance $_place to Delhi, Ventilator Ambulance $_place, 24/7 Ambulance " . PHONE_NUMBER;
    } elseif (preg_match('/^(.+?)\s+in\s+(.+)$/i', $_core, $_km)) {
        $_svc = trim($_km[1]);
        $_place = trim(str_replace(',', '', $_km[2]));
        if (stripos($_svc, 'Dead Body') !== false || stripos($_svc, 'Shav Vahan') !== false) {
            $page_keywords = "$_kwCore, Dead Body Ambulance $_place, Mortuary Van $_place, Shav Vahan $_place, Freezer Box Ambulance $_place, Dead Body Ambulance Number " . PHONE_NUMBER;
        } elseif (stripos($_svc, 'Ambulance Service') !== false) {
            $page_keywords = "$_kwCore, $_place Ambulance Number " . PHONE_NUMBER . ", 24/7 Emergency Ambulance $_place, ICU Ambulance $_place, Ventilator Ambulance $_place, Cardiac Ambulance $_place";
        } else {
            $page_keywords = "$_kwCore, $_svc $_place Number " . PHONE_NUMBER . ", 24/7 Emergency Ambulance $_place, Ambulance Service $_place";
        }
    } else {
        $page_keywords = "$_kwCore, " . BRAND . ", 24/7 Ambulance Helpline " . PHONE_NUMBER . ", Emergency Ambulance Delhi NCR";
    }
}
if (!isset($page_schema)) {
    $page_schema = [];
}
if (strpos((string)$page_robots, 'noindex') === false) {
    $hasOrg = false; $hasSite = false; $hasPage = false;
    $crumbId = null; $serviceId = null;
    foreach ($page_schema as $_scCheck) {
        $_tCheck = (array)($_scCheck['@type'] ?? []);
        if (in_array('BreadcrumbList', $_tCheck, true) && !empty($_scCheck['@id'])) $crumbId = $_scCheck['@id'];
        if (in_array('Service', $_tCheck, true) && !empty($_scCheck['@id'])) $serviceId = $_scCheck['@id'];
    }
    foreach ($page_schema as &$_sc) {
        $_types = (array)($_sc['@type'] ?? []);
        if (array_intersect($_types, ['MedicalBusiness', 'EmergencyService', 'Organization'])) $hasOrg = true;
        if (in_array('WebSite', $_types, true)) $hasSite = true;
        if (array_intersect($_types, ['WebPage', 'CollectionPage', 'ContactPage', 'MedicalWebPage'])) {
            $hasPage = true;
            if (empty($_sc['author']))     $_sc['author']     = ['@id' => SITE_URL . '/#organization'];
            if (empty($_sc['publisher']))  $_sc['publisher']  = ['@id' => SITE_URL . '/#organization'];
            if (empty($_sc['breadcrumb']) && $crumbId) $_sc['breadcrumb'] = ['@id' => $crumbId];
            if (empty($_sc['mainEntity']) && $serviceId) $_sc['mainEntity'] = ['@id' => $serviceId];
        }
    }
    unset($_sc);
    $baseSchemas = [];
    if (!$hasOrg)  $baseSchemas[] = schema_organization();
    if (!$hasSite) $baseSchemas[] = schema_website();
    if (!$hasPage) {
        $_wpExtra = [];
        if ($crumbId) $_wpExtra['breadcrumb'] = ['@id' => $crumbId];
        if ($serviceId) $_wpExtra['mainEntity'] = ['@id' => $serviceId];
        $baseSchemas[] = schema_webpage($page_canonical, $page_title, $page_desc, 'WebPage', $page_og_image, $_wpExtra);
    }
    $page_schema = array_merge($baseSchemas, $page_schema);
}
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-T584C9LC"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1944461281103212"
     crossorigin="anonymous"></script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="keywords" content="<?= e($page_keywords) ?>">
<meta name="author" content="<?= e($page_author) ?>">
<meta name="publisher" content="<?= e($page_publisher) ?>">
<link rel="canonical" href="<?= e(SITE_URL . $page_canonical) ?>">
<link rel="alternate" type="application/rss+xml" title="<?= e(BRAND) ?> — First Aid Blog" href="<?= e(SITE_URL . '/rss.xml') ?>">
<?php if (!empty($page_robots)): ?><meta name="robots" content="<?= e($page_robots) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="<?= e(BRAND) ?>">
<meta property="og:title" content="<?= e($page_og_title ?? $page_title) ?>">
<meta property="og:description" content="<?= e($page_og_desc ?? $page_desc) ?>">
<meta property="og:url" content="<?= e(SITE_URL . $page_canonical) ?>">
<meta property="og:image" content="<?= e(SITE_URL . $page_og_image) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page_og_title ?? $page_title) ?>">
<meta name="twitter:description" content="<?= e($page_og_desc ?? $page_desc) ?>">
<meta name="twitter:image" content="<?= e(SITE_URL . $page_og_image) ?>">
<meta name="theme-color" content="#1a1147">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48x48.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= DS_CSS ?>">
<link rel="stylesheet" href="/assets/css/site.css?v=<?= filemtime(__DIR__ . '/assets/css/site.css') ?>">
<script src="/assets/js/site-nav.js?v=<?= filemtime(__DIR__ . '/assets/js/site-nav.js') ?>" defer></script>
<?php foreach ($page_schema as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
<?php if (!$static_page): ?><script src="/support.js"></script>
<?php endif; ?>
</head>
<body>
<?php if (!$static_page): ?>
<x-dc>
<helmet>
<link rel="stylesheet" href="<?= DS_CSS ?>">
<script src="/_ds/ethical-healthcare-community-design-syst-6ce9bd81-787b-44c9-bdfb-94df1770d8a1/_ds_bundle.js"></script>
<script src="/image-slot.js"></script>
</helmet>
<?php endif; ?>

<header id="top" class="hdr">
  <div class="hdr-inner">
    <a href="/" class="hdr-brand">
      <span class="hdr-mark">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg>
      </span>
      <span class="hdr-brand-text">
        <span class="hdr-brand-name"><?= e(BRAND) ?></span>
        <span class="hdr-brand-tag"><?= e($page_tagline) ?></span>
      </span>
    </a>

    <nav data-nav-desktop class="hdr-nav">
      <a href="/" class="nav-link">Home</a>
      <a href="/#about" class="nav-link">About Us</a>
      <a href="/ambulance/" class="nav-link">Locations</a>
      <a href="/dead-body-ambulance/" class="nav-link">Dead Body Ambulance</a>
      <a href="/blog/" class="nav-link">Blog</a>
      <a href="/work-with-us" class="nav-link">Partner</a>
      <a href="/contact" class="nav-link">Contact</a>
    </nav>

    <div class="hdr-actions">
      <span id="header-phone-text" class="hdr-phone">
        <span class="hdr-phone-label">24/7 Helpline</span>
        <span class="hdr-phone-num"><?= e(PHONE_DISPLAY) ?></span>
      </span>
      <a id="header-call-btn" class="hdr-call" href="tel:<?= PHONE_TEL ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
        Call Emergency
      </a>
      <a id="header-wa-btn" class="hdr-wa" href="<?= wa_href() ?>" target="_blank" rel="noopener" title="WhatsApp Us">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/><path d="M8.8 8.6c.3-.7 1.4-.6 1.7 0l.5 1.1-.7.9c.5 1 1.2 1.7 2.2 2.2l.9-.7 1.1.5c.6.3.7 1.4 0 1.7-1.4.6-3.4-.3-4.6-1.5S8.2 10 8.8 8.6Z"/></svg>
        <span>WhatsApp</span>
      </a>
      <?php /* Opened by assets/js/site-nav.js. No inline onclick: the React runtime pages drop it. */ ?>
      <button data-nav-toggle class="hdr-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
        <svg class="hdr-toggle-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
        <svg class="hdr-toggle-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"></path></svg>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="hdr-mob-menu">
    <nav class="hdr-mob-panel" aria-label="Menu">
      <a href="/" class="hdr-mob-link">Home</a>
      <a href="/#about" class="hdr-mob-link">About Us</a>
      <a href="/ambulance/" class="hdr-mob-link">Locations</a>
      <a href="/dead-body-ambulance/" class="hdr-mob-link">Dead Body Ambulance</a>
      <a href="/blog/" class="hdr-mob-link">Blog</a>
      <a href="/work-with-us" class="hdr-mob-link">Work With Us</a>
      <a href="/contact" class="hdr-mob-link">Contact</a>
      <a href="<?= wa_href() ?>" target="_blank" rel="noopener" class="hdr-mob-wa">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/><path d="M8.8 8.6c.3-.7 1.4-.6 1.7 0l.5 1.1-.7.9c.5 1 1.2 1.7 2.2 2.2l.9-.7 1.1.5c.6.3.7 1.4 0 1.7-1.4.6-3.4-.3-4.6-1.5S8.2 10 8.8 8.6Z"/></svg>
        WhatsApp Us (24/7)
      </a>
    </nav>
  </div>
</header>
