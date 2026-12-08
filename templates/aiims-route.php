<?php
/** District-to-Delhi route page: /ambulance/{state}/{city}-to-delhi-ambulance/ */
$city       = $R['city'];
$altName    = $R['alt_name'];
$fullCity   = $altName ? "$city ($altName)" : $city;
$st         = $S['name'];
$url        = $R['url'];
$seed       = 'delhi/' . $stateSlug . '/' . $R['d_slug'];
$wa         = "Hi, I need an ambulance from $fullCity, $st to Delhi hospital";
$meta       = aiims_data();
$nearby     = aiims_nearby_routes($stateSlug, $R['d_slug'], 8);
// District local copy belongs to the district page (/ambulance/{state}/{district}/); only UP route pages kept it.
$local      = $stateSlug === 'uttar-pradesh' ? ($R['district']['local'] ?? []) : [];
$localAreas = $local['areas'] ?? [];

$lead = loc_pick($seed, [
    "Book a 24/7 $city to Delhi ambulance with ICU, ventilator, oxygen, cardiac or ALS life support — for AIIMS Delhi, Safdarjung, RML, Ganga Ram, Apollo, Max, Fortis or Medanta.",
    "Need an intercity ambulance from $fullCity to a hospital in Delhi NCR? One call arranges bed-to-bed ICU, ventilator, oxygen or air ambulance transport to AIIMS and leading Delhi hospitals.",
    "Fast, well-equipped $city to Delhi patient transfer ambulance across $st — serving AIIMS New Delhi, Safdarjung, Dr. RML, Fortis, Max, Medanta Gurugram and any Delhi NCR hospital.",
]);

$body = loc_pick($seed . 'b', [
    "Patients travelling from $fullCity to Delhi for specialist treatment need uninterrupted oxygen, power backup and trained monitoring on the highway. Share the patient's condition and destination hospital on " . PHONE_DISPLAY . " and our dispatch desk will match the right ICU, ventilator, cardiac, ALS or BLS vehicle.",
    "Whether the patient is admitted in a local hospital in $city or moving from home in $st to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Max, Fortis or Medanta, we coordinate road transfers via {$R['corridor']} as well as bed-to-bed air ambulances.",
]);

$page_title    = "$city to Delhi Ambulance - " . PHONE_NUMBER;
$page_desc     = "24/7 $fullCity to Delhi Ambulance. Call or WhatsApp " . PHONE_DISPLAY . " for ICU, ventilator, oxygen & air ambulance to AIIMS, Safdarjung, RML, Medanta & Max.";
$page_tagline  = "$city → Delhi NCR";
$page_og_image = '/assets/img/icu-ambulance.webp';

$crumbs = p_crumbs([
    ['Home', '/'],
    ['Outstation to Delhi Ambulance', aiims_url_index()],
    [$st, aiims_url_state($stateSlug)],
    ["$city to Delhi Ambulance", $url],
], $schemaCrumbs);

$types = [
    ["$city to Delhi ICU Ambulance", '/assets/img/icu-ambulance.webp', 'Critical-care mobile ICU with multi-para monitor, ventilator, infusion pumps, suction and oxygen backup for unstable patients.'],
    ["$city to Delhi Ventilator Ambulance", '/assets/img/ventilator-ambulance.webp', 'Transport ventilator and respiratory support crew for intubated or critically breathless patients travelling to Delhi hospitals.'],
    ["$city to Delhi Oxygen & BLS Ambulance", '/assets/img/bls-ambulance.webp', 'Dual oxygen cylinders, stretcher and trained attendant for stable patients needing lying-down transport to Delhi.'],
    ["$city to Delhi Cardiac Ambulance", '/assets/img/cardiac-ambulance.webp', '12-lead ECG monitor, defibrillator and emergency cardiac support for heart patients referred to AIIMS CN Centre, Escorts or Medanta.'],
    ["$city to Delhi ALS Ambulance", '/assets/img/als-ambulance.webp', 'Advanced Life Support ambulance with cardiac monitor, defibrillator, airway kit and trained paramedic.'],
    ["$city to Delhi Patient Transfer Ambulance", '/assets/img/patient-transfer.webp', 'Scheduled hospital-to-hospital or home-to-Delhi NCR patient transport with upfront fare confirmation.'],
    ["$city to Delhi Air Ambulance", '/assets/img/air-ambulance.webp', 'Bed-to-bed medical charter flight via ' . ($R['airport'] ?: 'the nearest airport') . ' with ground ICU ambulances at both ends.'],
    ["$city to Delhi Emergency Ambulance", '/assets/img/emergency-ambulance.webp', '24/7 rapid dispatch helpline connecting families in ' . $city . ' with the nearest highway-ready ambulance.'],
];

$faqs = [
    ["How can I book a $city to Delhi ambulance right now?", "Call " . PHONE_DISPLAY . " or WhatsApp us 24/7. Share your exact pickup location in $fullCity, whether the patient needs ICU, ventilator, oxygen or BLS support, and your destination hospital in Delhi NCR (such as AIIMS, Safdarjung, RML, Ganga Ram, Apollo, Max, Fortis or Medanta). We confirm vehicle availability, crew and fare before dispatch."],
    ["Which Delhi & NCR hospitals do you transfer patients to from $city?", "We provide direct bed-to-bed $city to Delhi ambulance drops to AIIMS New Delhi, Safdarjung Hospital, Dr. RML Hospital, Sir Ganga Ram Hospital, Indraprastha Apollo, Max / BLK-Max, Fortis Hospitals, Medanta Gurugram, and any private or government hospital or home in Delhi NCR."],
    ["What types of ambulances are available from $city to Delhi?", "We arrange $city to Delhi ICU ambulances, ventilator ambulances, oxygen ambulances (BLS), cardiac ambulances, Advanced Life Support (ALS) ambulances, patient transfer vehicles and bed-to-bed air ambulances."],
    ["How is long-distance oxygen and ventilator backup managed from $city to Delhi?", "Every intercity ICU and ventilator ambulance dispatched from $fullCity carries jumbo oxygen cylinders, inverter/battery backup for the transport ventilator and cardiac monitor, and extra reserves planned for highway travel time."],
    ["Can I book an air ambulance from $city to Delhi NCR?", "Yes. For time-critical patients where road travel is risky, we coordinate a ground ICU ambulance from $city to " . ($R['airport'] ?: 'the nearest airport') . ", a medical charter flight with doctor and ICU setup, and a receiving ambulance to any hospital in Delhi or Gurugram."],
    ["Is this the government 108 ambulance service?", "No. We are a private 24/7 ambulance booking and dispatch helpline working with partner operators. For the free government emergency ambulance in $st, dial 108."],
];
$faqHtml = p_faq($faqs, $schemaFaq);

$areaList = array_merge(
    $localAreas ?: [$city, $st],
    array_map(fn($h) => $h['name'] . ', Delhi NCR', $meta['delhi_hospitals'])
);
$offerList = array_map(fn($t) => $t[0], $types);
$page_schema = [
    $schemaCrumbs,
    p_service_schema("$city to Delhi Ambulance", "$fullCity, $st to Delhi NCR", $url, $areaList, $page_desc, $offerList),
    $schemaFaq,
];
$AREAS = aiims_areas_context($stateSlug, $R['route_slug']);

include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero(
    $crumbs,
    "24×7 Intercity Dispatch · $city → Delhi NCR",
    "$fullCity to Delhi Ambulance Service",
    $lead,
    $body,
    $wa,
    '/assets/img/icu-ambulance.webp',
    "$city to Delhi ICU and ventilator ambulance",
    ['24/7 dispatch', 'AIIMS, Safdarjung & RML', 'Medanta, Max, Fortis & Apollo', 'ICU & ventilator', 'Air ambulance']
) ?>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance options</span>
      <h2 class="lp-h2"><?= e($city) ?> to Delhi ambulance services</h2>
      <p class="lp-p">Choose the life-support level that matches the patient's medical summary. Not sure which to book? Call <?= e(PHONE_DISPLAY) ?> and our dispatch desk will guide you.</p>
    </div>
    <div class="lp-grid">
      <?php foreach ($types as [$tTitle, $tImg, $tDesc]): ?>
        <div class="lp-card">
          <div class="lp-card-img"><img src="<?= e($tImg) ?>" alt="<?= e($tTitle) ?>" loading="lazy"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3"><?= e($tTitle) ?></h3>
            <p><?= e($tDesc) ?></p>
            <a class="lp-more lp-more--plain" href="tel:<?= PHONE_TEL ?>">Call <?= e(PHONE_NUMBER) ?> to book<?= ICON_ARROW ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/dispatch-desk.webp" alt="24/7 dispatch desk arranging <?= e($city) ?> to Delhi ambulance" loading="lazy"></div>
    <div>
      <span class="lp-eyebrow">Route &amp; transfer details</span>
      <h2 class="lp-h2">Intercity ambulance from <?= e($city) ?> to Delhi NCR</h2>
      <p class="lp-p">Long-distance transfers from <?= e($fullCity) ?> to AIIMS Delhi and private or government hospitals across Delhi NCR require careful planning of oxygen reserves, route stops and receiving hospital coordination.</p>
      <ul class="lp-facts">
        <li><?= ICON_MAP ?><span><strong>Pickup zone:</strong> Anywhere in <?= e($fullCity) ?>, <?= e($st) ?> — hospital ICUs, nursing homes, homes and nearby tehsils.</span></li>
        <li><?= ICON_HOSP ?><span><strong>Local referral centres served:</strong> <?= e($R['hospitals']) ?>.</span></li>
        <li><?= ICON_PIN ?><span><strong>Primary road corridor to Delhi:</strong> <?= e($R['corridor']) ?>.</span></li>
        <?php if ($stateSlug !== 'uttar-pradesh' && loc_is_published($stateSlug) && !empty($R['district']['slug'])): $_S = loc_state($stateSlug); ?>
        <li><?= ICON_MAP ?><span><strong>Ambulance within <?= e($R['district']['name']) ?>:</strong> <a href="<?= e(url_district($_S, $R['district'])) ?>" class="lp-link">Ambulance Service in <?= e(loc_label($R['district'])) ?></a> for local emergencies and transfers to <?= e($_S['capital']) ?>.</span></li>
        <?php endif; ?>
        <?php if ($R['airport']): ?><li><?= ICON_PLANE ?><span><strong>Nearest airport for <?= e($city) ?> to Delhi Air Ambulance:</strong> <?= e($R['airport']) ?> — bed-to-bed ground ICU transfer at both ends.</span></li><?php endif; ?>
        <?php if ($stateSlug === 'uttar-pradesh'): ?><li><?= ICON_PIN ?><span><strong>Local district ambulance page:</strong> <a href="<?= e(url_district($S, $R['district'])) ?>" class="lp-link">Ambulance Service in <?= e($R['district']['name']) ?></a>.</span></li><?php endif; ?>
      </ul>
      <?= p_disclaimer() ?>
    </div>
  </div>
</section>

<?php if (!empty($local['about']) || !empty($local['areas']) || !empty($local['hospitals'])): ?>
<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">Local pickup coverage</span>
      <h2 class="lp-h2">Pickup areas in <?= e($city) ?> for Delhi transfers</h2>
      <?php foreach ((array)($local['about'] ?? []) as $para): ?><p class="lp-p"><?= e($para) ?></p><?php endforeach; ?>
      <?php if (!empty($local['areas'])): ?><ul class="lp-links lp-links--spaced"><?php foreach ($local['areas'] as $a): ?><li><a href="tel:<?= PHONE_TEL ?>"><?= e($a) ?> to Delhi ambulance</a></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <?php if (!empty($local['hospitals'])): ?>
    <div class="lp-panel">
      <h3 class="lp-h3">Hospitals in <?= e($city) ?> we shift patients from</h3>
      <ul class="lp-checks"><?php foreach ($local['hospitals'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
      <p class="lp-note">Listed for convenience only; we are not affiliated with these hospitals.</p>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-section<?= empty($local['about']) && empty($local['areas']) && empty($local['hospitals']) ? ' alt' : '' ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Equipment comparison</span>
      <h2 class="lp-h2">Which <?= e($city) ?> to Delhi ambulance does the patient need?</h2>
      <p class="lp-p">Compare BLS, ALS, cardiac, ICU, ventilator and air ambulance configurations before you call.</p>
    </div>
    <?= p_types_table() ?>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Delhi NCR destinations</span>
      <h2 class="lp-h2">Delhi &amp; NCR hospitals we transfer <?= e($city) ?> patients to</h2>
      <p class="lp-p">Our <?= e($city) ?> to Delhi ambulance service provides direct bed-to-bed transfers to AIIMS New Delhi as well as any government, trust or private hospital across Delhi, Gurugram, Noida, Faridabad and Ghaziabad:</p>
    </div>
    <div class="lp-grid">
      <?php foreach ($meta['delhi_hospitals'] as $h): ?>
        <div class="lp-panel">
          <h3 class="lp-h3"><?= e($city) ?> to <?= e($h['name']) ?> ambulance</h3>
          <p class="lp-note lp-hosp-area"><?= e($h['area']) ?></p>
          <p class="lp-p lp-hosp-note"><?= e($h['note']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">How it works</span>
      <h2 class="lp-h2">How to book <?= e($city) ?> to Delhi patient transport</h2>
    </div>
    <?= p_steps($fullCity) ?>
  </div>
</section>

<?php if ($nearby): ?>
<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Nearby <?= e($st) ?> routes</span>
      <h2 class="lp-h2">Nearby districts to Delhi ambulance routes</h2>
    </div>
    <ul class="lp-links">
      <?php foreach ($nearby as $nr): ?>
        <li><a href="<?= e($nr['url']) ?>"><?= e($nr['city']) ?> to Delhi ambulance</a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="lp-section<?= $nearby ? '' : ' alt' ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">FAQs</span>
      <h2 class="lp-h2"><?= e($city) ?> to Delhi ambulance — questions answered</h2>
    </div>
    <?= $faqHtml ?>
  </div>
</section>

<?= p_cta_band("$city to Delhi", $wa) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
