<?php
/**
 * Site-wide configuration.
 * Change values here once; every page (legacy + generated location pages) reads from this file.
 */
if (defined('SITE_CONFIG_LOADED')) return;
define('SITE_CONFIG_LOADED', true);

// Live domain (no trailing slash). Used by the sitemap, canonical/OG tags and schema. Keep robots.txt in sync.
define('SITE_URL', 'https://ncrambulance.in');

define('BRAND', 'NCR Ambulance');
define('PHONE_NUMBER', '7317564794');
define('PHONE_DISPLAY', '+91 7317564794');
define('PHONE_TEL', '+917317564794');
define('WHATSAPP_DIGITS', '917317564794');
define('BUSINESS_ADDRESS', 'Ground Floor, SupremeWork Co-working Space, Plot No. 84, Institutional Area, Sector 32, Gurugram, Haryana 122001');

/**
 * Location roll-out control.
 * States listed here have live pages (200) and are linked from the India index, state hubs and footer.
 * A state missing from this list returns 404 (append ?preview=1 to review it with noindex).
 */
define('PUBLISHED_STATES', [
    'uttar-pradesh', 'haryana',
    // All-India roll-out (Dec 2026): pages are live but stay noindex until their release date below.
    'andhra-pradesh', 'arunachal-pradesh', 'assam', 'bihar', 'chhattisgarh', 'goa', 'gujarat', 'himachal-pradesh',
    'jharkhand', 'karnataka', 'kerala', 'madhya-pradesh', 'maharashtra', 'manipur', 'meghalaya', 'mizoram',
    'nagaland', 'odisha', 'punjab', 'rajasthan', 'sikkim', 'tamil-nadu', 'telangana', 'tripura', 'uttarakhand',
    'west-bengal', 'andaman-and-nicobar-islands', 'chandigarh', 'dadra-and-nagar-haveli-and-daman-and-diu',
    'delhi', 'jammu-and-kashmir', 'ladakh', 'lakshadweep', 'puducherry',
]);

/**
 * States whose pages were indexed before the all-India roll-out. Their existing pages stay
 * "index" with no release date; only pages added later (e.g. Haryana's Hansi district) follow
 * the release schedule.
 */
define('LEGACY_INDEXED_STATES', ['uttar-pradesh', 'haryana']);

/**
 * Staged indexing (see docs/seo/release-schedule.md and data/release-schedule.php).
 * Every new location page ships with "noindex, follow". Batch N loses its noindex tag and joins the
 * sitemap on RELEASE_START + N × RELEASE_EVERY_DAYS (Asia/Kolkata). No deploy is needed on release day.
 */
// Set true to release new all-India location batches gradually by RELEASE_START/RELEASE_EVERY_DAYS;
// false indexes every page in PUBLISHED_STATES immediately (no noindex on live location pages).
define('STAGED_INDEXING', false);
define('RELEASE_START', '2026-12-08');
define('RELEASE_EVERY_DAYS', 8);
// Emergency brake: set to a batch number to stop releasing later batches (they stay noindex). null = no limit.
define('RELEASE_MAX_BATCH', null);

// Path to the design-system stylesheet shared by every page.
define('DS_CSS', '/_ds/ethical-healthcare-community-design-syst-6ce9bd81-787b-44c9-bdfb-94df1770d8a1/colors_and_type.css');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function wa_href($text = '') {
    return 'https://wa.me/' . WHATSAPP_DIGITS . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}
