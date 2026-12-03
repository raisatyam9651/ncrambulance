<?php
/** Hub index: /ambulance/ — UP, Bihar & Jharkhand to Delhi & NCR Hospital Ambulance */
$url = aiims_url_index();

$page_title   = 'UP, Bihar, Jharkhand to Delhi Ambulance - ' . PHONE_NUMBER . ' | 24/7 ICU';
$page_desc    = '24/7 Ambulance from UP, Bihar & Jharkhand to Delhi NCR. Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.';
$page_tagline = '24/7 Outstation → Delhi NCR';
$wa           = 'Hi, I need an ambulance to Delhi NCR hospital';

$meta = aiims_data();
$listItems = [];
$pos = 1;
foreach (AIIMS_STATES as $stSlug) {
    $st = loc_state($stSlug);
    $listItems[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $st['name'] . ' to Delhi Ambulance', 'url' => abs_url(aiims_url_state($stSlug))];
}

$crumbs = p_crumbs([['Home', '/'], ['Outstation to Delhi Ambulance', $url]], $schemaCrumbs);
$page_schema = [
    schema_webpage($url, $page_title, $page_desc, 'CollectionPage', '/assets/img/icu-ambulance.webp', [
        'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $listItems],
    ]),
    $schemaCrumbs,
    p_service_schema('Outstation to Delhi Ambulance Service', 'Uttar Pradesh, Bihar & Jharkhand to Delhi NCR', $url, array_map(fn($h) => $h['name'] . ', Delhi NCR', $meta['delhi_hospitals']), $page_desc),
];
$AREAS = aiims_areas_context();
include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero(
    $crumbs,
    '24×7 Intercity Dispatch · UP, Bihar & Jharkhand → Delhi NCR',
    'UP, Bihar & Jharkhand to Delhi Ambulance Service',
    'One 24/7 helpline to arrange ICU, ventilator, oxygen, cardiac, ALS, BLS and air ambulances from any district of Uttar Pradesh, Bihar or Jharkhand to AIIMS Delhi, Safdarjung, RML, Ganga Ram, Apollo, Fortis, Max or Medanta.',
    'Whether a patient is referred to AIIMS New Delhi, Safdarjung, Dr. RML, Sir Ganga Ram, Apollo, Max, Fortis or Medanta Gurugram, call ' . PHONE_DISPLAY . ' or WhatsApp us. Our dispatch desk confirms the right ambulance, oxygen/ventilator backup, medical crew and upfront fare before dispatch.',
    $wa,
    '/assets/img/icu-ambulance.webp',
    'ICU ambulance ready for intercity patient transfer to Delhi NCR hospitals',
    ['All 75 UP districts', 'All 38 Bihar districts', 'All 24 Jharkhand districts', 'AIIMS & all Delhi hospitals', 'Bed-to-bed air ambulance']
) ?>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your state</span>
      <h2 class="lp-h2">State-wise ambulance routes to Delhi &amp; NCR hospitals</h2>
      <p class="lp-p">Select your state to browse every district route to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Fortis, Max and Medanta.</p>
    </div>
    <div class="lp-grid">
      <?php foreach (AIIMS_STATES as $stSlug): $st = loc_state($stSlug); $routes = aiims_routes_for_state($stSlug); ?>
        <a class="lp-card" href="<?= e(aiims_url_state($stSlug)) ?>">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="<?= e($st['name']) ?> to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3"><?= e($st['name']) ?> to Delhi Ambulance</h3>
            <p>All <?= count($routes) ?> districts covered 24/7 — road ICU, ventilator, oxygen, cardiac and air ambulance transfers to any Delhi NCR hospital.</p>
            <span class="lp-more">View <?= count($routes) ?> districts<?= ICON_ARROW ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach (AIIMS_STATES as $stSlug): $st = loc_state($stSlug); $routes = aiims_routes_for_state($stSlug); $featured = aiims_featured_slugs($stSlug); ?>
<section class="lp-section<?= $stSlug === 'bihar' ? ' alt' : '' ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow"><?= e($st['name']) ?></span>
      <h2 class="lp-h2">Popular <?= e($st['name']) ?> to Delhi ambulance routes</h2>
    </div>
    <ul class="lp-links">
      <?php foreach ($featured as $dSlug): if (!isset($routes[$dSlug])) continue; $r = $routes[$dSlug]; ?>
        <li><a href="<?= e($r['url']) ?>"><?= e($r['city']) ?> to Delhi ambulance</a></li>
      <?php endforeach; ?>
    </ul>
    <p class="lp-p"><a href="<?= e(aiims_url_state($stSlug)) ?>" style="color:var(--purple-700);font-weight:700">See all <?= count($routes) ?> <?= e($st['name']) ?> districts to Delhi &rarr;</a></p>
  </div>
</section>
<?php endforeach; ?>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Delhi NCR Hospitals</span>
      <h2 class="lp-h2">Major Delhi &amp; NCR hospitals we transfer patients to</h2>
      <p class="lp-p">Bed-to-bed patient drop-offs to government and private super-speciality hospitals across Delhi, Gurugram, Noida, Faridabad and Ghaziabad.</p>
    </div>
    <div class="lp-grid">
      <?php foreach ($meta['delhi_hospitals'] as $h): ?>
        <div class="lp-panel">
          <h3 class="lp-h3"><?= e($h['name']) ?></h3>
          <p class="lp-note" style="margin-top:6px;font-weight:700;color:var(--purple-700)"><?= e($h['area']) ?></p>
          <p class="lp-p" style="margin-top:10px;font-size:14.5px"><?= e($h['note']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= p_cta_band('your city to Delhi NCR', $wa) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
