<?php
/**
 * "{District} to Lucknow ambulance" page. The folder page sets $R (its own facts and copy) and includes this file.
 * $R: slug, aka (old name, optional), hindi, lead, body, route_h2, route [paras], local_h2, local [paras], faqs [[q, a]], near [slugs]
 * No prices (client decision, 27 Dec 2026).
 */
require_once __DIR__ . '/../inc/lucknow.php';
require_once __DIR__ . '/../inc/aiims.php';
$static_page = true;
$slug  = $R['slug'];
$D     = lko_data()['districts'][$slug];
$C     = $D['name'];
$hq    = $D['hq'];
$kgmu  = $D['km'][$hq]['kgmu'];
$sgpgi = $D['km'][$hq]['sgpgi'];
$km    = lko_dist($kgmu);
$kmTxt = ltrim($km, '~');
$hours = lko_time($kgmu);
$maxH  = max(1, (int)ceil(round($kgmu / 45 * 2) / 2));
$litres = fn($flow) => number_format((int)(ceil($maxH * 60 * $flow / 100) * 100));
$fill  = fn($s) => strtr($s, ['{km}' => $kmTxt, '{hours}' => $hours, '{sgpgi}' => ltrim(lko_dist($sgpgi), '~')]);
$local = '/ambulance/uttar-pradesh/' . $slug . '/';

$aka   = $R['aka'] ?? '';
$full  = $aka ? "$C ($aka)" : $C;
$page_title     = "$full to Lucknow Ambulance" . ($aka ? '' : ' Service') . ' | Call ' . PHONE_NUMBER;
$page_desc      = "Ambulance from $full to Lucknow for KGMU, SGPGI and other hospitals, about $kmTxt by road: oxygen, ICU and ventilator. Call " . PHONE_NUMBER . ', 24/7.';
$page_keywords  = "$C to Lucknow ambulance, ambulance from $C to Lucknow, $C to KGMU ambulance, $C to SGPGI ambulance, $C to Medanta Lucknow ambulance, ICU ambulance $C to Lucknow, ventilator ambulance $C to Lucknow, oxygen ambulance $C to Lucknow" . ($aka ? ", $aka to Lucknow ambulance, ambulance from $aka to Lucknow" : '');
$page_tagline   = "$C → Lucknow";
$page_og_image  = '/assets/img/icu-ambulance.webp';
$page_canonical = lko_url($slug);
$page_robots    = lko_is_indexable($slug) ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$mob_book_href  = '#book';
$wa_text = "Hi, I need an ambulance from $C to Lucknow. Pickup: / Lucknow hospital: / Patient condition: ";

$entry = lko_entry($slug);
$near1 = array_map(fn($h) => $h[0] . ' (' . $h[1] . ')', lko_hospitals()[$entry[0]][2]);
$firstText = count($near1) > 1 ? implode(', ', array_slice($near1, 0, -1)) . ' and ' . end($near1) : $near1[0];

$faqs = array_merge([
    ["Will I get an ambulance from $C to Lucknow right now?",
     'Call ' . PHONE_DISPLAY . ' and we check which partner ambulance is free near the patient. If none is free, we tell you straight away. In a life-threatening emergency, also dial 108 and use whichever reaches first.'],
    ["What is the rate for a $C to Lucknow ambulance?",
     'There is no single rate. The fare depends on the type of ambulance, the crew, the exact pickup and drop, and waiting time at the hospital. We tell you the fare on the call, before the ambulance is sent.'],
    ["How long does it take to reach Lucknow from $C?",
     "Plan for $hours to KGMU with a patient on board, about $kmTxt from $hq. Fog, traffic inside Lucknow and the patient's condition can add time."],
], array_map(fn($f) => [$f[0], $fill($f[1])], $R['faqs']), [
    ["Which Lucknow hospitals can the ambulance from $C go to?",
     'Any hospital that has agreed to see the patient: KGMU in Chowk, SGPGI on Raebareli Road, RML Institute and Max in Gomti Nagar, Medanta in Sushant Golf City, Apollomedics on Kanpur Road, the cancer institute in CG City, or another hospital or home.'],
    ['Will KGMU or SGPGI admit the patient on arrival?',
     'Arriving by ambulance does not guarantee a bed. Ask the referring doctor to call the hospital first, carry the referral letter, and decide on a second hospital in Lucknow before you leave.'],
    ['Can the ambulance go on to Delhi if Lucknow refers the patient?',
     'Yes. Call us with the new referral and we arrange the journey from Lucknow to Delhi. It may be a different vehicle if the patient now needs an ICU or ventilator ambulance.'],
]);

$crumbs  = p_crumbs([['Home', '/'], ['Uttar Pradesh', '/ambulance/uttar-pradesh/'], ['Ambulance to Lucknow', lko_hub_url()], ["$C to Lucknow", $page_canonical]], $schemaCrumbs);
$faqHtml = p_faq($faqs, $schemaFaq);
$service = p_service_schema("$C to Lucknow Ambulance Service", "$C, Uttar Pradesh", $page_canonical, [], $page_desc,
    array_map(fn($t) => "$t ambulance from $C to Lucknow", ['Oxygen and patient transfer', 'Cardiac', 'ICU', 'Ventilator']));
$service['name'] = "$C to Lucknow Ambulance Service";
$service['areaServed'] = [['@type' => 'AdministrativeArea', 'name' => "$C, Uttar Pradesh"], ['@type' => 'City', 'name' => 'Lucknow']];
$page_schema = [$schemaCrumbs, $service, $schemaFaq];
$rows = $D['km'];
uasort($rows, fn($a, $b) => $a['kgmu'] <=> $b['kgmu']);
$svc = fn($s, $text) => loc_is_indexable('uttar-pradesh', 'district-service', $slug, $s) ? '<a class="lp-link" href="' . e($local . $s . '/') . '">' . e($text) . '</a>' : e($text);
include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero($crumbs, "24×7 helpline · $C to Lucknow", "$full to Lucknow Ambulance Service", $fill($R['lead']),
    $fill($R['body']) . ' We are a booking and dispatch helpline: a partner operator provides the ambulance, and you agree the vehicle, crew and fare before it leaves.',
    $wa_text, '/assets/img/icu-ambulance.webp', "Ambulance for a patient transfer from $C to Lucknow",
    ["$km to KGMU", "Plan for $hours", 'KGMU, SGPGI, RML, Medanta', 'Oxygen, ICU, ventilator']) ?>

<section class="lp-section alt" id="route">
  <div class="lp-wrap lp-split">
    <div>
      <h2 class="lp-h2"><?= e($fill($R['route_h2'])) ?></h2>
<?php foreach ($R['route'] as $p): ?>
      <p class="lp-p"><?= e($fill($p)) ?></p>
<?php endforeach; ?>
    </div>
    <div class="dh-dest-card">
      <h3 class="lp-h3">Road distance to Lucknow hospitals</h3>
      <table class="dh-table">
        <thead><tr><th scope="col">From</th><th scope="col">KGMU</th><th scope="col">SGPGI</th><th scope="col">Plan for</th></tr></thead>
        <tbody>
<?php foreach ($rows as $name => $x): ?>
          <tr><th scope="row"><?= e($name) ?></th><td><?= e(lko_dist($x['kgmu'])) ?></td><td><?= e(lko_dist($x['sgpgi'])) ?></td><td><?= e(preg_replace('/ hours?$/', ' hrs', lko_time($x['kgmu']))) ?></td></tr>
<?php endforeach; ?>
        </tbody>
      </table>
      <p class="lp-note">Distances are rounded. Times are planning estimates to KGMU, not promised arrival times.</p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/lucknow-form.php'; ?>

<section class="lp-section" id="local">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2"><?= e($fill($R['local_h2'])) ?></h2>
<?php foreach ($R['local'] as $p): ?>
      <p class="lp-p"><?= e($fill($p)) ?></p>
<?php endforeach; ?>
    </div>
    <table class="dh-types">
      <thead><tr><th scope="col">The patient is</th><th scope="col">Ambulance</th><th scope="col">On board</th></tr></thead>
      <tbody>
        <tr><th scope="row">Stable, but must travel lying down</th><td><?= $svc('patient-transfer-ambulance', 'Patient transfer') ?> or <?= $svc('bls-ambulance', 'BLS ambulance') ?></td><td>Stretcher, oxygen and a trained attendant</td></tr>
        <tr><th scope="row">A heart or stroke patient, or could get worse on the way</th><td><?= $svc('cardiac-ambulance', 'Cardiac') ?> or <?= $svc('als-ambulance', 'ALS ambulance') ?></td><td>Cardiac monitor, defibrillator, emergency medicines and a paramedic</td></tr>
        <tr><th scope="row">In an ICU, or on infusions</th><td><?= $svc('icu-ambulance', 'ICU ambulance') ?></td><td>Monitor, ventilator, infusion pumps and a critical-care crew</td></tr>
        <tr><th scope="row">Unable to breathe without support</th><td><?= $svc('ventilator-ambulance', 'Ventilator ambulance') ?></td><td>Transport ventilator, suction and oxygen with a reserve</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="lp-section alt" id="hospitals">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Hospitals in Lucknow and their areas</h2>
      <p class="lp-p">Coming from <?= e($C) ?>, the usual road enters Lucknow <?= e($entry[1]) ?>. The hospitals on or near that side are <?= e($firstText) ?>. Tell us the hospital, department and gate, because KGMU and SGPGI both have a separate trauma centre.</p>
      <p class="lp-p"><a class="lp-link" href="<?= lko_hub_url() ?>#hospitals">Read the Lucknow hospital guide</a> for which gate to use and what to carry.</p>
    </div>
    <?= lko_hospital_panels($entry[0]) ?>
    <p class="lp-note">Listed to help you plan. We are not affiliated with these hospitals, so please confirm the bed or appointment with the hospital directly.</p>
  </div>
</section>

<section class="lp-section" id="prepare">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Before the ambulance leaves <?= e($C) ?></h2></div>
    <div class="dh-lists">
      <div class="lp-panel">
        <h3 class="lp-h3">Keep ready</h3>
        <ul class="lp-checks">
          <li>Referral letter with the hospital and department named</li>
          <li>Reports, with CT, MRI or X-ray films or CD</li>
          <li>Current medicines and doses</li>
          <li>Aadhaar or other photo ID, and any Ayushman or insurance card</li>
        </ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Oxygen for this distance</h3>
        <p class="lp-p">Over <?= $maxH ?> <?= $maxH === 1 ? 'hour' : 'hours' ?>, a patient on 2 litres a minute uses about <?= $litres(2) ?> litres, and on 5 litres a minute about <?= $litres(5) ?> litres. Tell us the flow rate on the ward chart, so the crew can load enough with a reserve.</p>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="faqs">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2"><?= e($C) ?> to Lucknow ambulance: rate, time and other questions</h2></div>
    <?= $faqHtml ?>
    <?= p_disclaimer('108') ?>
  </div>
</section>

<section class="lp-section" id="related">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Related ambulance routes</h2></div>
    <ul class="lp-links">
      <li><a href="<?= lko_hub_url() ?>">All routes to Lucknow</a></li>
      <li><a href="<?= e($local) ?>">Ambulance service in <?= e($C) ?></a></li>
      <li><a href="/ambulance/uttar-pradesh/lucknow/">Ambulance service in Lucknow</a></li>
<?php $toDelhi = aiims_routes_for_state('uttar-pradesh')[$slug] ?? null; if ($toDelhi): ?>
      <li><a href="<?= e($toDelhi['url']) ?>"><?= e($C) ?> to Delhi ambulance</a></li>
<?php endif; ?>
<?php foreach ($R['near'] as $n): ?>
      <li><a href="<?= e(lko_url($n)) ?>"><?= e(lko_name($n)) ?> to Lucknow ambulance</a></li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
</main>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../footer.php'; ?>
