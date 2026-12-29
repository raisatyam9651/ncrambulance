<?php
/** Unified Locations & Routes Index: /ambulance/ */
require_once __DIR__ . '/../inc/aiims.php';
$live = loc_published_states();
$wa   = 'Hi, I need an ambulance';
$url  = url_india();
$meta = aiims_data();

$byRegion = loc_published_by_region();
$nDistricts = array_sum(array_map(fn($s) => count($s['districts']), $live));
// The home page owns "Ambulance Service in India"; this hub targets locations / state-wise searches.
$page_title   = 'Ambulance Service Locations in India by State - ' . PHONE_NUMBER;
$page_desc    = 'Ambulance service in all ' . count($live) . ' states & UTs and ' . $nDistricts . ' districts of India. Pick your state for local pages, or call ' . PHONE_DISPLAY . ' 24/7.';
$page_tagline = '24/7 Ambulance · All India locations';

$ncr = [
    ['/ambulance/delhi/', 'Delhi'], ['/ambulance/delhi/dwarka/', 'Dwarka, Delhi'], ['/ambulance/noida/', 'Noida'],
    ['/ambulance/greater-noida/', 'Greater Noida'], ['/ambulance/ghaziabad/', 'Ghaziabad'],
    ['/ambulance/gurgaon/', 'Gurgaon'], ['/ambulance/faridabad/', 'Faridabad'],
];

$listItems = [];
$pos = 1;
foreach ($live as $s) {
    $listItems[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => 'Ambulance Service in ' . $s['name'], 'url' => abs_url(url_state($s))];
}
foreach (['bihar', 'jharkhand'] as $aiStSlug) {
    $aiSt = loc_state($aiStSlug);
    if ($aiSt && !isset($live[$aiStSlug])) {
        $listItems[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $aiSt['name'] . ' to Delhi Ambulance', 'url' => abs_url(aiims_url_state($aiStSlug))];
    }
}
foreach ($ncr as [$h, $t]) {
    $listItems[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => 'Ambulance Service in ' . $t, 'url' => abs_url($h)];
}

$crumbs = p_crumbs([['Home', '/'], ['Locations', $url]], $schemaCrumbs);
$page_schema = [
    schema_webpage($url, $page_title, $page_desc, 'CollectionPage', '/assets/img/emergency-ambulance.webp', [
        'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $listItems],
    ]),
    $schemaCrumbs,
    p_service_schema('Ambulance Service', 'India & Delhi NCR', $url, array_map(fn($s) => $s['name'], array_values($live)), $page_desc),
];

include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero($crumbs, 'Helpline open 24×7', 'Ambulance Service Locations Across India', 'One 24/7 helpline for emergency, ICU, ventilator, cardiac and air ambulances in all ' . count($live) . ' states and union territories of India, ' . $nDistricts . ' districts in total.', 'Choose your state below for district pages, referral hospitals and the services available there. Or call us from anywhere and our dispatch desk will arrange the nearest suitable ambulance through a partner operator.', $wa, '/assets/img/emergency-ambulance.webp', 'Ambulance on a city road', ['All ' . count($live) . ' states & UTs', $nDistricts . ' districts', 'Fare confirmed on call', 'Inter-city transfers']) ?>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Delhi NCR &amp; Special Services</span><h2 class="lp-h2">Ambulance service in Delhi NCR &amp; Dead Body Ambulance</h2></div>
    <ul class="lp-links"><?php foreach ($ncr as [$h, $t]): ?><li><a href="<?= e($h) ?>">Ambulance Service in <?= e($t) ?></a></li><?php endforeach; ?><li><a href="/dead-body-ambulance/">Dead Body Ambulance Service in India</a></li></ul>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">States &amp; Districts</span><h2 class="lp-h2">Ambulance service by state and union territory</h2>
      <p class="lp-p">Every state page lists all of its districts, the referral hospitals patients are usually shifted to, and the nearest airports for air ambulance transfers.</p></div>
    <?php foreach ($byRegion as $region => $states): ?>
      <div class="lp-division">
        <h3><?= e($region) ?></h3>
        <ul class="lp-dlist">
          <?php foreach ($states as $s): ?><li><a href="<?= e(url_state($s)) ?>">Ambulance Service in <?= e($s['name']) ?></a> <small>(<?= count($s['districts']) ?> <?= count($s['districts']) === 1 ? 'district' : 'districts' ?>)</small></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php foreach (AIIMS_STATES as $stSlug): $st = loc_state($stSlug); $routes = aiims_routes_for_state($stSlug); $featured = array_slice(aiims_featured_slugs($stSlug), 0, 12); ?>
<section class="lp-section alt" id="outstation-<?= e($stSlug) ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
      <h2 class="lp-h2">Popular <?= e($st['name']) ?> to Delhi ambulance routes</h2>
    </div>
    <ul class="lp-links">
      <?php foreach ($featured as $dSlug): if (!isset($routes[$dSlug])) continue; $r = $routes[$dSlug]; ?>
        <li><a href="<?= e($r['url']) ?>"><?= e($r['city']) ?> to Delhi ambulance</a></li>
      <?php endforeach; ?>
    </ul>
    <p class="lp-p lp-mt-24"><a href="<?= e(aiims_url_state($stSlug)) ?>" class="lp-link">See all <?= count($routes) ?> <?= e($st['name']) ?> routes &rarr;</a></p>
  </div>
</section>
<?php endforeach; ?>

<section class="lp-section">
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
          <p class="lp-note lp-hosp-area"><?= e($h['area']) ?></p>
          <p class="lp-p lp-hosp-note"><?= e($h['note']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="lp-note">If your city is not listed, call <?= e(PHONE_DISPLAY) ?> — the 24/7 helpline can still arrange an ambulance from anywhere in India.</p>
  </div>
</section>

<?= p_cta_band('your city', $wa) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
