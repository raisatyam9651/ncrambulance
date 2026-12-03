<?php
/** State hub: /ambulance/{state}/  — vars: $S, $stateSlug */
$st     = $S['name'];
$routes = aiims_routes_for_state($stateSlug);
$count  = count($routes);
$url    = aiims_url_state($stateSlug);
$wa     = "Hi, I need an ambulance from $st to Delhi hospital";
$meta   = aiims_data();

$page_title    = "$st to Delhi Ambulance - " . PHONE_NUMBER . " | AIIMS & ICU";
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
$faqHtml = p_faq($faqs, $schemaFaq);

$routeNames = array_map(fn($r) => $r['city'], array_values($routes));
$page_schema = [$schemaCrumbs, p_service_schema("$st to Delhi Ambulance", $st, $url, $routeNames, $page_desc), $schemaFaq];
$AREAS = aiims_areas_context($stateSlug);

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

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Choosing the right ambulance from <?= e($st) ?> to Delhi</h2>
    </div>
    <?= p_types_table() ?>
    <?= p_disclaimer() ?>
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
          <p class="lp-note" style="margin-top:6px;font-weight:700;color:var(--purple-700)"><?= e($h['area']) ?></p>
          <p class="lp-p" style="margin-top:10px;font-size:14.5px"><?= e($h['note']) ?></p>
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
