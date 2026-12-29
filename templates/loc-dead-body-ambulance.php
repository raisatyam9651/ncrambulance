<?php
/** All-India Dead Body Ambulance Hub: /dead-body-ambulance/ */
$live       = loc_published_states();
$byRegion   = loc_published_by_region();
$nDistricts = array_sum(array_map(fn($s) => count($s['districts']), $live));
$sv         = loc_dead_body_service();
$url        = url_dead_body_india();
$wa         = 'Hi, I need a Dead Body Ambulance (mortuary van)';

$page_title    = 'Dead Body Ambulance Service in India - ' . PHONE_NUMBER;
$page_desc     = '24/7 Dead Body Ambulance & Mortuary Van (Shav Vahan) across all ' . count($live) . ' states and ' . $nDistricts . ' districts of India. Call or WhatsApp ' . PHONE_DISPLAY . ' for AC mortuary van, freezer box & inter-state transport.';
$page_tagline  = '24/7 Dead Body Ambulance · All India';
$page_og_image = $sv['image'];
$page_keywords = 'Dead Body Ambulance India, Mortuary Van India, Shav Vahan India, Freezer Box Ambulance, Antim Yatra Van, Dead Body Ambulance Number ' . PHONE_NUMBER;

$listItems = [];
$pos = 1;
foreach ($live as $s) {
    $listItems[] = [
        '@type'    => 'ListItem',
        'position' => $pos++,
        'name'     => 'Dead Body Ambulance in ' . $s['name'],
        'url'      => abs_url(url_state_service($s, 'dead-body-ambulance')),
    ];
}

$crumbs = p_crumbs([['Home', '/'], ['Dead Body Ambulance in India', $url]], $schemaCrumbs);

$faqs = [];
foreach ($sv['faqs'] as [$q, $a]) $faqs[] = [loc_fill($q, 'India'), loc_fill($a, 'India')];
$faqs[] = ['What is the Dead Body Ambulance fare in India?', 'The fare depends on the distance, vehicle type (standard hearse, AC mortuary van or freezer-box ambulance) and local or inter-state route. We share the complete fare on the call before dispatch.'];
$faqs[] = ['How quickly can a Dead Body Ambulance arrive?', 'Our 24/7 dispatch desk locates the nearest available partner mortuary van to your hospital or home and shares the driver\'s contact number and estimated arrival time on the call.'];
$faqHtml = p_faq($faqs, $schemaFaq);

$page_schema = [
    schema_webpage($url, $page_title, $page_desc, 'CollectionPage', $page_og_image, [
        'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $listItems],
    ]),
    $schemaCrumbs,
    p_service_schema('Dead Body Ambulance (Mortuary Van / Shav Vahan)', 'India', $url, array_map(fn($s) => $s['name'], array_values($live)), $page_desc, ['Dead Body Ambulance', 'AC Mortuary Van', 'Freezer Box Ambulance', 'Shav Vahan', 'Inter-State Dead Body Transport']),
    schema_howto_booking('India', 'Dead Body Ambulance', $url, true),
    $schemaFaq,
];
$AREAS = loc_areas_default();

include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero($crumbs, '24×7 Dead Body Ambulance Helpline · India', 'Dead Body Ambulance Service in India', 'Respectful 24/7 dead body transport, AC mortuary vans, Shav Vahan and freezer-box ambulances across all ' . count($live) . ' states and ' . $nDistricts . ' districts of India.', $sv['intro'] ? loc_fill($sv['intro'], 'India') : '', $wa, $sv['image'], 'Dead body ambulance and mortuary van service in India', ['All ' . count($live) . ' states & UTs', $nDistricts . ' districts', 'AC mortuary van', 'Freezer box available', 'Inter-state transfers']) ?>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">Dead body ambulance &amp; mortuary van services</h2>
      <p class="lp-p">We help families arrange dignified transport for mortal remains with transparent pricing confirmed before dispatch:</p>
      <ul class="lp-checks"><?php foreach ($sv['when'] as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Available in Dead Body Ambulance</h3>
      <ul class="lp-checks"><?php foreach ($sv['equip'] as $q): ?><li><?= e($q) ?></li><?php endforeach; ?></ul>
      <p class="lp-note">Vehicle configuration varies by city and operator. Tell our dispatch desk if you need a freezer box or extra family seating.</p>
    </div>
  </div>
</section>

<section class="lp-section" id="states">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">All India Coverage</span>
      <h2 class="lp-h2">Dead Body Ambulance by state and union territory</h2>
      <p class="lp-p">Select your state below to view all district-level Dead Body Ambulance pages and local helpline details.</p>
    </div>
    <?php foreach ($byRegion as $region => $states): ?>
      <div class="lp-division">
        <h3><?= e($region) ?></h3>
        <ul class="lp-dlist">
          <?php foreach ($states as $s): ?><li><a href="<?= e(url_state_service($s, 'dead-body-ambulance')) ?>">Dead Body Ambulance in <?= e($s['name']) ?></a> <small>(<?= count($s['districts']) ?> <?= count($s['districts']) === 1 ? 'district' : 'districts' ?>)</small></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">How it works</span>
      <h2 class="lp-h2">How to book a Dead Body Ambulance in India</h2>
    </div>
    <?= p_steps('India', true) ?>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">FAQs</span>
      <h2 class="lp-h2">Dead Body Ambulance Service in India — FAQs</h2>
    </div>
    <?= $faqHtml ?>
    <p class="lp-note">We are a 24/7 private ambulance and dead body mortuary van booking helpline. Vehicles are operated by independent partner providers; vehicle type and fare are confirmed on the call before dispatch.</p>
  </div>
</section>

<?= p_cta_band('India', $wa) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
