<?php
/** State hub: /ambulance/{state}/  — vars: $S, $stateSlug */
$st     = $S['name'];
$routes = aiims_routes_for_state($stateSlug);
$count  = count($routes);
$url    = aiims_url_state($stateSlug);
$wa     = "Hi, I need an ambulance from $st to Delhi hospital";
$meta   = aiims_data();

$page_title    = "$st to Delhi Ambulance - " . PHONE_NUMBER;
$page_desc     = "24/7 $st to Delhi Ambulance (all $count districts). Call or WhatsApp " . PHONE_DISPLAY . " for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.";
$page_tagline  = "$st → Delhi NCR";
$page_og_image = '/assets/img/icu-ambulance.webp';

$crumbs = p_crumbs([
    ['Home', '/'],
    ['Outstation to Delhi Ambulance', aiims_url_index()],
    ["$st to Delhi Ambulance", $url],
], $schemaCrumbs);

$featuredSlugs = aiims_featured_slugs($stateSlug);

$faqs = [
    ["How do I book an ambulance from $st to Delhi?", "Call " . PHONE_DISPLAY . " or message us on WhatsApp with your district, pickup hospital or home address, the patient's condition, and the destination hospital in Delhi NCR. Our dispatch desk matches the closest suitable ICU, ventilator, oxygen or BLS ambulance and confirms the fare upfront."],
    ["Which hospitals in Delhi NCR do you transfer $st patients to?", "We transfer patients directly to AIIMS New Delhi, Safdarjung Hospital, Dr. RML Hospital, Sir Ganga Ram Hospital, Indraprastha Apollo, Max / BLK-Max, Fortis Hospitals, Medanta Gurugram, and any other hospital or residence in Delhi NCR."],
    ["Which ambulance types are available from $st to Delhi?", "We arrange ICU ambulances, ventilator ambulances, oxygen-equipped BLS ambulances, ALS (Advanced Life Support) ambulances, cardiac ambulances, and bed-to-bed air ambulances from all $count districts of $st."],
    ["Is a doctor or paramedic provided for long-distance transfers from $st?", "Yes. Depending on the patient's stability, a trained critical-care paramedic, ICU nurse, or doctor can travel with the patient on request."],
];
// All-India roll-out: the same hub also links every district page and state service page.
$_local = loc_is_published($stateSlug);
if ($_local) foreach ($S['faqs'] ?? [] as $f) $faqs[] = $f;
$faqHtml = p_faq($faqs, $schemaFaq);

$routeNames = array_map(fn($r) => $r['city'], array_values($routes));
$page_schema = [$schemaCrumbs, p_service_schema("$st to Delhi Ambulance", $st, $url, $routeNames, $page_desc), $schemaFaq];
$AREAS = aiims_areas_context($stateSlug);
if ($_local) $AREAS['ctx'] = ['state' => $stateSlug, 'district' => null, 'svc' => null];  // footer: this hub's own service pages

include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero(
    $crumbs,
    "24×7 Dispatch · $st → Delhi NCR",
    "$st to Delhi Ambulance Service",
    "24/7 intercity ambulance booking from all $count districts of $st to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Max, Fortis and Medanta.",
    "Call " . PHONE_DISPLAY . " from anywhere in $st. Our team coordinates bed-to-bed hospital or home pickup, confirms oxygen and ventilator readiness, and shares the driver's details and fare upfront.",
    $wa,
    '/assets/img/icu-ambulance.webp',
    "$st to Delhi ICU ambulance",
    ["All $count districts", 'AIIMS, Safdarjung & RML', 'Medanta, Max, Fortis & Apollo', 'ICU & ventilator', 'Air ambulance']
) ?>

<section class="lp-section alt" id="priority-routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">High-demand corridors</span>
      <h2 class="lp-h2">Major <?= e($st) ?> to Delhi ambulance routes</h2>
      <p class="lp-p">Select your city or district for corridor, equipment, airport and Delhi hospital transfer details.</p>
    </div>
    <ul class="lp-links">
      <?php foreach ($featuredSlugs as $dSlug): if (!isset($routes[$dSlug])) continue; $r = $routes[$dSlug]; ?>
        <li><a href="<?= e($r['url']) ?>"><?= e($r['city']) ?> to Delhi ambulance</a></li>
      <?php endforeach; ?>
    </ul>
    <?php // Link to the Delhi-to-state route hub (data/routes/pages), only once it is published
      $_rtHub = 'ambulance-service-delhi-to-' . $S['slug'];
      if (is_file(__DIR__ . '/../data/routes/pages/' . $_rtHub . '.php')) require_once __DIR__ . '/../inc/routes.php';
      if (function_exists('route_is_published') && route_is_published($_rtHub)): ?>
      <p class="lp-p lp-mt-24">Taking a patient the other way, from a Delhi NCR hospital home to <?= e($st) ?>? See the <a class="lp-link" href="<?= e(route_url($_rtHub)) ?>">Delhi to <?= e($st) ?> ambulance</a> page for routes, distances and planning by district.</p>
    <?php endif; ?>
  </div>
</section>

<section class="lp-section" id="all-districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">All <?= $count ?> districts</span>
      <h2 class="lp-h2">Every district in <?= e($st) ?> to Delhi NCR hospitals</h2>
      <p class="lp-p">Choose any district below for 24/7 ICU, ventilator, oxygen, cardiac and air ambulance booking to AIIMS and other Delhi hospitals.</p>
    </div>
    <ul class="lp-dlist">
      <?php foreach ($routes as $r): ?>
        <li>
          <a href="<?= e($r['url']) ?>"><?= e($r['city']) ?> to Delhi ambulance</a><?php if ($r['alt_name']): ?> <small>(<?= e($r['alt_name']) ?>)</small><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php if ($_local):
    $_groups = [];
    foreach ($S['districts'] as $_d) $_groups[$_d['division']][] = $_d;
    ksort($_groups);
    $_cards = [];
    foreach (loc_services() as $_slug => $_sv) $_cards[] = [url_state_service($S, $_slug), $_slug, $_sv['name'] . ' in ' . $st];
?>
<section class="lp-section alt" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Within <?= e($st) ?></span>
      <h2 class="lp-h2">Ambulance service in all <?= count($S['districts']) ?> districts of <?= e($st) ?></h2>
      <p class="lp-p">Need an ambulance inside <?= e($st) ?>, for an emergency, a hospital admission or a transfer to <?= e($S['capital']) ?>? Choose your district for local coverage, referral hospitals and the services available there.</p>
    </div>
    <?php foreach ($_groups as $_div => $_ds): ?>
      <div class="lp-division">
        <?php if ($_div !== ''): ?><h3><?= e(loc_group_label($S) === 'division' ? "$_div division" : $_div) ?></h3><?php endif; ?>
        <ul class="lp-dlist">
          <?php foreach ($_ds as $_d): ?><li><a href="<?= e(url_district($S, $_d)) ?>">Ambulance Service in <?= e($_d['name']) ?></a><?php if ($_d['hq'] && stripos($_d['name'], $_d['hq']) === false): ?> <small>(<?= e($_d['hq']) ?>)</small><?php endif; ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <?php if (!empty($S['article']['paras'])): ?>
    <div class="lp-prose">
      <div class="lp-head">
        <span class="lp-eyebrow">Local guide · <?= e($st) ?></span>
        <h2 class="lp-h2"><?= e($S['article']['h2'] ?? "Booking an ambulance in $st") ?></h2>
      </div>
      <?php foreach ($S['article']['paras'] as $_p): ?><p class="lp-p"><?= e($_p) ?></p><?php endforeach; ?>
      <?php if ($S['hubs']): ?><ul class="lp-checks lp-mt-24"><?php foreach ($S['hubs'] as $_h): ?><li><?= e($_h) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="lp-head lp-mt-24">
      <span class="lp-eyebrow">Services in <?= e($st) ?></span>
      <h2 class="lp-h2">Ambulance services across <?= e($st) ?></h2>
    </div>
    <?= p_service_cards($_cards) ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Choosing the right ambulance from <?= e($st) ?> to Delhi</h2>
    </div>
    <?= p_types_table() ?>
    <?= p_disclaimer(loc_govt_number($S)) ?>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Delhi NCR Hospitals</span>
      <h2 class="lp-h2">Delhi &amp; NCR hospitals we transfer <?= e($st) ?> patients to</h2>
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
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2"><?= e($st) ?> to Delhi ambulance — FAQs</h2></div>
    <?= $faqHtml ?>
  </div>
</section>

<?= p_cta_band("$st to Delhi", $wa) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
