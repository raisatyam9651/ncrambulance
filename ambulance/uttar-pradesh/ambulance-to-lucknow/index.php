<?php
/** Hub: ambulance to Lucknow from Uttar Pradesh districts, with a guide to the Lucknow hospitals. Hand-written page. */
require_once __DIR__ . '/../../../inc/lucknow.php';
$static_page = true;
$slugs = lko_slugs();
$n = count($slugs);
$page_title     = 'Ambulance to Lucknow from UP Districts | Call ' . PHONE_NUMBER;
$page_desc      = "Take a patient to KGMU, SGPGI or another Lucknow hospital by oxygen, ICU or ventilator ambulance. Road distance and time from $n UP districts. Call " . PHONE_NUMBER . '.';
$page_keywords  = 'ambulance to Lucknow, ambulance for KGMU, ambulance for SGPGI, ICU ambulance to Lucknow, ventilator ambulance Lucknow, patient transfer to Lucknow';
$page_tagline   = 'Ambulance to Lucknow';
$page_og_image  = '/assets/img/icu-ambulance.webp';
$page_canonical = lko_hub_url();
$page_robots    = 'index, follow, max-image-preview:large';
$mob_book_href  = '#book';
$wa_text = 'Hi, I need an ambulance to Lucknow. Pickup: / Lucknow hospital: / Patient condition: ';
$faqs = [
    ['Will I get an ambulance to Lucknow right now?', 'Call ' . PHONE_DISPLAY . ' and we check which partner ambulance is free near the patient. If none is free, we tell you straight away. In a life-threatening emergency, also dial 108 and use whichever reaches first.'],
    ['What is the rate for an ambulance to Lucknow?', 'There is no single rate. The fare depends on the distance, the type of ambulance, the crew and waiting time at the hospital. We tell you the fare on the call, before the ambulance is sent.'],
    ['Should we go to KGMU or SGPGI?', 'Your doctor should decide. KGMU has a Trauma Centre that takes emergencies. SGPGI is a super-speciality institute, where patients usually go with a referral to a particular department. Ask the referring doctor to call the hospital before you leave.'],
    ['Do you book the hospital bed?', 'No. We arrange the ambulance. The bed is given by the hospital, so confirm it directly and keep a second hospital in mind.'],
    ['Can you take the patient home from Lucknow after discharge?', 'Yes. Share the ward, the discharge time and the home address, and tell us if the patient needs oxygen or a stretcher at home.'],
];
$crumbs  = p_crumbs([['Home', '/'], ['Uttar Pradesh', '/ambulance/uttar-pradesh/'], ['Ambulance to Lucknow', $page_canonical]], $schemaCrumbs);
$faqHtml = p_faq($faqs, $schemaFaq);
$service = p_service_schema('Ambulance to Lucknow', 'Uttar Pradesh', $page_canonical, [], $page_desc, ['Oxygen and patient transfer to Lucknow', 'Cardiac ambulance to Lucknow', 'ICU ambulance to Lucknow', 'Ventilator ambulance to Lucknow']);
$service['name'] = 'Ambulance to Lucknow';
$page_schema = [$schemaCrumbs, $service, $schemaFaq];
$groups = ['Within 100 km' => [0, 100], '100 to 200 km' => [100, 200], 'More than 200 km' => [200, 9999]];
include __DIR__ . '/../../../header.php';
?>
<main>
<?= p_hero($crumbs, '24×7 helpline · Uttar Pradesh to Lucknow', 'Ambulance to Lucknow for KGMU, SGPGI and other hospitals',
    'Referred to Lucknow? Tell us where the patient is and which hospital has agreed to see them.',
    'We find a partner ambulance with the right equipment: oxygen, cardiac monitor, ICU or ventilator. You agree the vehicle, crew and fare before it leaves. We are a booking and dispatch helpline; a partner operator provides the ambulance.',
    $wa_text, '/assets/img/icu-ambulance.webp', 'Ambulance for a patient transfer to Lucknow',
    ["$n districts", 'KGMU, SGPGI, RML, Medanta', 'Oxygen, ICU, ventilator', 'Fare told before dispatch']) ?>

<section class="lp-section alt" id="routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Find your district</h2>
      <p class="lp-p">Distances are by road from the district headquarters to KGMU. Open a district for its route, towns and the distance to SGPGI.</p>
    </div>
    <div class="dh-lists">
<?php foreach ($groups as $h => [$lo, $hi]): $in = array_filter($slugs, fn($s) => lko_km($s) >= $lo && lko_km($s) < $hi); if (!$in) continue; ?>
      <div class="lp-panel">
        <h3 class="lp-h3"><?= e($h) ?></h3>
        <table class="dh-table">
          <thead><tr><th scope="col">Route</th><th scope="col">KGMU</th><th scope="col">Plan for</th></tr></thead>
          <tbody>
<?php foreach ($in as $s): ?>
            <tr><th scope="row"><a class="lp-link" href="<?= e(lko_url($s)) ?>"><?= e(lko_name($s)) ?> to Lucknow</a></th><td><?= e(lko_dist(lko_km($s))) ?></td><td><?= e(preg_replace('/ hours?$/', ' hrs', lko_time(lko_km($s)))) ?></td></tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endforeach; ?>
    </div>
    <p class="lp-note">Distances are rounded. Times are planning estimates with a patient on board, not promised arrival times.</p>
  </div>
</section>

<?php $C = 'your district'; $R = ['hindi' => 'अपने जिले से लखनऊ के KGMU, SGPGI या किसी भी अस्पताल तक एम्बुलेंस के लिए कॉल करें।'];
include __DIR__ . '/../../../templates/lucknow-form.php'; ?>

<section class="lp-section" id="hospitals">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Lucknow hospital guide for referred patients</h2>
      <p class="lp-p">The hospitals are spread across the city. The wrong gate can cost a long drive through traffic, so give the driver the hospital, department and campus.</p>
    </div>
    <div class="dh-lists">
      <div class="lp-panel"><h3 class="lp-h3">KGMU, Chowk</h3><p class="lp-p">King George's Medical University is in the old city. Its Trauma Centre handles accidents and emergencies, and takes emergency admissions after OPD hours. For a planned visit, go to the OPD instead.</p></div>
      <div class="lp-panel"><h3 class="lp-h3">SGPGI, Raebareli Road</h3><p class="lp-p">Sanjay Gandhi Postgraduate Institute is on the southern side of Lucknow. It is a super-speciality institute, so have the referral and the department's reply ready. Its Apex Trauma Centre is a separate building: ask which one is meant.</p></div>
      <div class="lp-panel"><h3 class="lp-h3">Dr Ram Manohar Lohia Institute, Gomti Nagar</h3><p class="lp-p">In the east of the city. Families often shorten the name to "Lohia" or "RML". Say "Lucknow" too, because Delhi also has an RML Hospital.</p></div>
      <div class="lp-panel"><h3 class="lp-h3">Kalyan Singh Super Speciality Cancer Institute</h3><p class="lp-p">A government cancer institute on the Sultanpur Road side. For radiotherapy or chemotherapy visits, tell us if the ambulance should wait and take the patient back.</p></div>
      <div class="lp-panel"><h3 class="lp-h3">Balrampur and Civil Hospital</h3><p class="lp-p">Large government hospitals in the centre of Lucknow. They may be your second option if the first hospital has no bed.</p></div>
      <div class="lp-panel"><h3 class="lp-h3">Private hospitals</h3><p class="lp-p">Call the emergency desk before leaving. Ask about the bed, the deposit, and whether they accept your insurance or Ayushman card.</p></div>
    </div>
    <div class="lp-head lp-mt-24"><h3 class="lp-h3">Big hospitals in Lucknow by area</h3></div>
    <?= lko_hospital_panels() ?>
    <p class="lp-note">We are not affiliated with these hospitals. Departments and timings change, so confirm with the hospital directly.</p>
  </div>
</section>

<section class="lp-section alt" id="faqs">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Ambulance to Lucknow: questions families ask</h2></div>
    <?= $faqHtml ?>
    <?= p_disclaimer('108') ?>
  </div>
</section>

<section class="lp-section" id="related">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Related pages</h2></div>
    <ul class="lp-links">
      <li><a href="/ambulance/uttar-pradesh/lucknow/">Ambulance service in Lucknow</a></li>
      <li><a href="/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/">Lucknow to Delhi ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/">Ambulance service in Uttar Pradesh</a></li>
    </ul>
  </div>
</section>
</main>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/../../../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../../../footer.php'; ?>
