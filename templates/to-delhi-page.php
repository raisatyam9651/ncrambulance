<?php
/**
 * "{City} to Delhi ambulance" page body, for the hand-written city pages in ambulance/uttar-pradesh/{city}-to-delhi-ambulance/.
 * Each page sets $R (its own facts and copy) and includes this file. Shared here: ambulance types, booking form,
 * Delhi hospitals, checklists and the common questions. Distances: data/routes/destinations/*-measured.php (OSRM), rounded.
 * No prices (client decision, 27 Dec 2026).
 *
 * $R: city, place (key in uttar-pradesh.php), district (location page slug), canonical, hindi, lead, body, leave_by,
 *     route_h2, route [paras], towns [measured town names], refer_h2, refer [paras], refer_list, air [paras], faqs [[q, a]], near [[slug, name]]
 */
require_once __DIR__ . '/../inc/partials.php';
require_once __DIR__ . '/../inc/routes.php';
$static_page = true;
$C     = $R['city'];
$P     = route_place('uttar-pradesh:' . $R['place']);
$km    = route_km($P['km']);
$kmTxt = ltrim($km, '~');
$hours = route_hours($P['km']);
$maxH  = (int)round($P['km'] / 50);
$litres = fn($flow) => number_format((int)(ceil($maxH * 60 * $flow / 100) * 100));
$fill  = fn($s) => strtr($s, ['{km}' => $kmTxt, '{hours}' => $hours]);
$S     = loc_state('uttar-pradesh');
$local = '/ambulance/uttar-pradesh/' . $R['district'] . '/';

$page_title     = "$C to Delhi Ambulance Service | Call " . PHONE_NUMBER;
$page_desc      = "Ambulance from $C to Delhi, about $kmTxt by road, for AIIMS and other NCR hospitals: ICU, ventilator, oxygen, train and air. Call " . PHONE_NUMBER . ', 24/7.';
$page_keywords  = "$C to Delhi ambulance, ambulance from $C to Delhi, ambulance service $C to Delhi, $C to AIIMS Delhi ambulance, ICU ambulance $C to Delhi, ventilator ambulance $C to Delhi, train ambulance $C to Delhi, air ambulance $C to Delhi, UP to Delhi ambulance";
$page_tagline   = "$C → Delhi NCR";
$page_og_image  = '/assets/img/icu-ambulance.webp';
$page_canonical = $R['canonical'];
$mob_book_href  = '#book';
$wa_text = "Hi, I need an ambulance from $C to Delhi. Pickup: / Delhi hospital: / Patient condition: ";

$faqs = array_merge([
    ["Will I get an ambulance from $C to Delhi today?",
     'Call ' . PHONE_DISPLAY . " and we check which partner ambulance is free near the patient. A basic or oxygen ambulance is usually easier to find at short notice than a ventilator ambulance, so call as soon as the doctor mentions Delhi. We tell you plainly if none is free."],
    ["What is the rate for a $C to Delhi ambulance?",
     "There is no single rate. The fare depends on the type of ambulance, the crew, the exact pickup and drop, and waiting time. We tell you the fare on the call, before the ambulance is sent. Ask whether tolls, oxygen and the vehicle's return are included."],
    ["How long does an ambulance take from $C to Delhi?",
     "Plan for $hours for the $kmTxt to AIIMS New Delhi, with a patient on board and short stops. Fog, traffic and the patient's condition can add time."],
], array_map(fn($f) => [$f[0], $fill($f[1])], $R['faqs']), [
    ['Will AIIMS Delhi admit the patient on arrival?',
     'Arriving by ambulance does not guarantee a bed. Admission depends on the case and the beds free that day. Ask the referring doctor to speak to the Delhi hospital first, and keep a second hospital in mind.'],
    ['Do you bring patients back after treatment?',
     "Yes. The same helpline arranges the journey from any Delhi NCR hospital back to $C. Call when the discharge date is known."],
    ['Is this the government 108 ambulance?',
     'No. We are a private booking and dispatch helpline, and partner operators provide the ambulances. For the free government emergency ambulance in Uttar Pradesh, dial 108.'],
]);

$crumbs  = p_crumbs([['Home', '/'], ['Locations', '/ambulance/'], ['Uttar Pradesh', '/ambulance/uttar-pradesh/'], ["$C to Delhi Ambulance", $page_canonical]], $schemaCrumbs);
$faqHtml = p_faq($faqs, $schemaFaq);
$service = p_service_schema("$C to Delhi Ambulance Service", "$C, Uttar Pradesh", $page_canonical, [], $page_desc,
    array_map(fn($t) => "$t ambulance from $C to Delhi", ['ICU', 'Ventilator', 'Cardiac', 'Patient transfer', 'Train', 'Air']));
$service['name'] = "$C to Delhi Ambulance Service";
$service['areaServed'] = [['@type' => 'City', 'name' => $C], ['@type' => 'City', 'name' => 'Delhi']];
$page_schema = [$schemaCrumbs, $service, $schemaFaq];

// Distance table: towns of the district when they are measured, otherwise drop points in Delhi NCR
if ($R['towns']) {
    $tblHead = ['Road distance to AIIMS New Delhi', 'Pickup'];
    $rows = [["$C city", $P['km']]];
    foreach ($R['towns'] as $t) $rows[] = [$t, $P['m']['towns'][$t]['km']];
    usort($rows, fn($a, $b) => $a[1] <=> $b[1]);
} else {
    $tblHead = ["Road distance from $C", 'Drop'];
    $rows = [['Noida Sector 18', $P['m']['pickups']['noida']], ['Anand Vihar, East Delhi', $P['m']['pickups']['anand-vihar']], ['AIIMS New Delhi', $P['km']], ['IGI Airport', $P['m']['pickups']['igi']]];
}
$svc = fn($slug, $text) => '<a class="lp-link" href="' . e($local . $slug . '/') . '">' . e($text) . '</a>';
include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero($crumbs, "24×7 helpline · $C to Delhi NCR", "$C to Delhi Ambulance Service", $fill($R['lead']),
    $fill($R['body']) . ' We are a booking and dispatch helpline: a partner operator provides the ambulance, and you agree the vehicle, crew and fare before it leaves.',
    $wa_text, '/assets/img/icu-ambulance.webp', "ICU ambulance for a patient transfer from $C to Delhi",
    ["$km to AIIMS Delhi", "Plan for $hours", 'ICU and ventilator', 'Oxygen on board', 'Train and air on request']) ?>

<section class="lp-section alt" id="types">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Which ambulance should you ask for?</h2>
      <p class="lp-p">Go by how the patient is today. If you are unsure, read the doctor's summary to our desk and we will suggest the right level.</p>
    </div>
    <table class="dh-types">
      <thead><tr><th scope="col">The patient is</th><th scope="col">Ambulance</th><th scope="col">On board</th></tr></thead>
      <tbody>
        <tr><th scope="row">Stable, but must travel lying down</th><td><?= $svc('patient-transfer-ambulance', 'Patient transfer') ?> or <?= $svc('bls-ambulance', 'BLS ambulance') ?></td><td>Stretcher, oxygen and a trained attendant</td></tr>
        <tr><th scope="row">A heart patient, or could get worse on the way</th><td><?= $svc('cardiac-ambulance', 'Cardiac') ?> or <?= $svc('als-ambulance', 'ALS ambulance') ?></td><td>Cardiac monitor, defibrillator, emergency medicines and a paramedic</td></tr>
        <tr><th scope="row">In an ICU now and moving to an ICU in Delhi</th><td><?= $svc('icu-ambulance', 'ICU ambulance') ?></td><td>Monitor, ventilator, infusion pumps and a critical-care crew</td></tr>
        <tr><th scope="row">Unable to breathe without support</th><td><?= $svc('ventilator-ambulance', 'Ventilator ambulance') ?></td><td>Transport ventilator, suction, and oxygen for the route with a reserve</td></tr>
        <tr><th scope="row">Too critical for the road journey</th><td><?= $svc('air-ambulance', 'Air ambulance') ?></td><td>Medical flight, with a road ambulance at both ends</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="lp-section" id="route">
  <div class="lp-wrap lp-split">
    <div>
      <h2 class="lp-h2"><?= e($R['route_h2']) ?></h2>
<?php foreach ($R['route'] as $p): ?>
      <p class="lp-p"><?= e($fill($p)) ?></p>
<?php endforeach; ?>
    </div>
    <div class="dh-dest-card">
      <h3 class="lp-h3"><?= e($tblHead[0]) ?></h3>
      <table class="dh-table">
        <thead><tr><th scope="col"><?= e($tblHead[1]) ?></th><th scope="col">Distance</th><th scope="col">Plan for</th></tr></thead>
        <tbody>
<?php foreach ($rows as [$name, $rkm]): ?>
          <tr><th scope="row"><?= e($name) ?></th><td><?= e(route_km($rkm)) ?></td><td><?= e(str_replace(' hours', ' hrs', route_hours($rkm))) ?></td></tr>
<?php endforeach; ?>
        </tbody>
      </table>
      <p class="lp-p"><strong>To reach Delhi by 8 am,</strong> leave <?= e($C) ?> by about <?= e($R['leave_by']) ?>.</p>
      <p class="lp-note">Distances are rounded. Times are planning estimates with short stops, not promised arrival times.</p>
    </div>
  </div>
</section>

<section id="book" class="hp-book dh-book">
    <div class="hp-wrap">
      <div class="hp-book-box">
        <div class="hp-book-head">
          <div>
            <span class="hp-eyebrow">Booking Request</span>
            <h2 class="hp-book-h2">Book an ambulance from <?= e($C) ?> to Delhi</h2>
            <p class="hp-book-sub">Share a few details and our dispatch desk will call you back. In an emergency, please call directly: it is always the fastest way.</p>
            <p class="dh-hindi" lang="hi"><?= e($R['hindi']) ?></p>
          </div>
          <span class="hp-book-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
            Requests answered 24×7
          </span>
        </div>
          <form class="hp-form" data-wa="<?= WHATSAPP_DIGITS ?>" method="post" action="<?= e(wa_href($wa_text)) ?>">
            <fieldset class="dh-trip">
              <legend class="hp-label">When is the ambulance needed?</legend>
              <div data-seg class="hp-seg">
                <label class="hp-seg-opt"><input type="radio" name="urgency" value="Emergency, as soon as possible" required><span class="hp-seg-lbl"><span class="hp-dot-red"></span>As soon as possible</span></label>
                <label class="hp-seg-opt"><input type="radio" name="urgency" value="Planned transfer"><span class="hp-seg-lbl">Planned transfer</span></label>
              </div>
            </fieldset>
            <div class="hp-form-row">
              <label class="hp-field">
                <span class="hp-label">Patient Name</span>
                <input name="name" type="text" required placeholder="Full name" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Mobile Number</span>
                <input name="mobile" type="tel" required placeholder="10-digit mobile number" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Where is the patient now?</span>
                <input name="pickup" type="text" required placeholder="Hospital and ward, or address in <?= e($C) ?>" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Where are they going?</span>
                <input name="drop" type="text" required placeholder="AIIMS, another hospital or an address" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Ambulance Type</span>
                <select name="type" class="hp-input hp-input-select">
                  <option>Not sure — advise me</option>
                  <option>BLS Ambulance</option>
                  <option>ALS Ambulance</option>
                  <option>ICU Ambulance</option>
                  <option>Ventilator Ambulance</option>
                  <option>Cardiac Ambulance</option>
                  <option>Neonatal Ambulance</option>
                  <option>Patient Transfer</option>
                  <option>Air Ambulance</option>
                  <option>Train Ambulance</option>
                  <option>Mortuary Ambulance</option>
                </select>
              </label>
              <label class="hp-field">
                <span class="hp-label">Date &amp; Time</span>
                <input name="when" type="datetime-local" class="hp-input hp-input-date">
              </label>
            </div>

            <div class="hp-form-row-align">
              <label class="hp-field-wide">
                <span class="hp-label">Additional Requirements <span class="hp-label-opt">(optional)</span></span>
                <textarea name="notes" rows="2" placeholder="Diagnosis, oxygen or ventilator, bed confirmed or not, family members travelling…" class="hp-input hp-input-area"></textarea>
              </label>
            </div>

            <p class="rt-error" role="alert" hidden>Please fill in the patient name, mobile number, where the patient is and where they are going.</p>
            <div class="hp-form-actions">
              <button type="submit" class="hp-submit">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>
                Send Request on WhatsApp
              </button>
              <a href="tel:<?= PHONE_TEL ?>" class="hp-form-call">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
                Call Now
              </a>
              <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener" class="hp-form-wa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
                WhatsApp Us
              </a>
            </div>
            <p class="hp-form-note">WhatsApp opens with your details filled in. Press send there to reach our dispatch desk. Your details are used only to arrange this ambulance request.</p>
          </form>
      </div>
    </div>
  </section>

<section class="lp-section alt" id="hospitals">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2"><?= e($R['refer_h2']) ?></h2>
<?php foreach ($R['refer'] as $p): ?>
      <p class="lp-p"><?= e($fill($p)) ?></p>
<?php endforeach; ?>
    </div>
    <div class="dh-lists">
      <div class="lp-panel">
        <h3 class="lp-h3">Pickup from <?= e($C) ?></h3>
        <ul class="lp-checks"><?php foreach ($R['refer_list'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?><li>Any other hospital, nursing home or house</li></ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Drop in Delhi NCR</h3>
        <ul class="lp-checks">
          <li>AIIMS, Ansari Nagar, and Safdarjung Hospital opposite it</li>
          <li>RML Hospital, near Connaught Place</li>
          <li>Sir Ganga Ram Hospital, Old Rajinder Nagar</li>
          <li>Indraprastha Apollo, Sarita Vihar</li>
          <li>Max, Fortis and Medanta hospitals across NCR</li>
          <li>Any other hospital or home</li>
        </ul>
      </div>
    </div>
    <p class="lp-note">Listed to help you plan. We are not affiliated with these hospitals, so please confirm the bed or appointment with the hospital directly.</p>
  </div>
</section>

<section class="lp-section" id="prepare">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Before the ambulance leaves <?= e($C) ?></h2></div>
    <div class="dh-lists">
      <div class="lp-panel">
        <h3 class="lp-h3">Ask the doctor</h3>
        <ul class="lp-checks">
          <li>Is the patient fit for <?= e($hours) ?> on the road?</li>
          <li>What oxygen flow and medicines are needed on the way?</li>
          <li>Will you speak to the receiving doctor in Delhi?</li>
        </ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Papers to carry</h3>
        <ul class="lp-checks">
          <li>Referral letter and case or discharge summary</li>
          <li>Reports, with CT, MRI or X-ray films or CD</li>
          <li>Current medicines and doses</li>
          <li>Photo ID, and any health scheme or insurance card</li>
        </ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Oxygen for this distance</h3>
        <p class="lp-p">Over <?= $maxH ?> hours, a patient on 2 litres a minute uses about <?= $litres(2) ?> litres, and on 5 litres a minute about <?= $litres(5) ?> litres. Tell us the flow rate on the ward chart, so the crew can load enough with a reserve.</p>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="air">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance for a critical patient going from <?= e($C) ?> to Delhi" loading="lazy"></div>
    <div>
      <h2 class="lp-h2">Road, train or air ambulance to Delhi?</h2>
<?php foreach ($R['air'] as $p): ?>
      <p class="lp-p"><?= e($fill($p)) ?></p>
<?php endforeach; ?>
      <p class="lp-p">A train ambulance is for planned transfers of stable patients. It depends on confirmed berths, and a road ambulance covers the station at both ends. For train or air, call as early as you can.</p>
      <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><?= ICON_PHONE ?>Call <?= e(PHONE_DISPLAY) ?></a></div>
    </div>
  </div>
</section>

<section class="lp-section" id="faqs">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2"><?= e($C) ?> to Delhi ambulance: rate, time and other questions</h2></div>
    <?= $faqHtml ?>
    <?= p_disclaimer('108') ?>
  </div>
</section>

<section class="lp-section alt" id="related">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Nearby UP to Delhi ambulance routes</h2></div>
    <ul class="lp-links">
<?php $back = 'ambulance-service-delhi-to-' . $R['place'];
if (route_is_published($back)): ?>
      <li><a href="<?= e(route_url($back)) ?>">Delhi to <?= e($C) ?> ambulance (return journey)</a></li>
<?php endif; ?>
      <li><a href="<?= e($local) ?>">Ambulance service in <?= e($C) ?></a></li>
      <li><a href="/ambulance/uttar-pradesh/">Ambulance service in Uttar Pradesh</a></li>
<?php require_once __DIR__ . '/../inc/lucknow.php';
if (isset(lko_data()['districts'][$R['district']])): ?>
      <li><a href="<?= e(lko_url($R['district'])) ?>"><?= e($C) ?> to Lucknow ambulance</a></li>
<?php else: ?>
      <li><a href="<?= e(lko_hub_url()) ?>">Ambulance to Lucknow from UP districts</a></li>
<?php endif; ?>
<?php foreach ($R['near'] as [$slug, $name]): ?>
      <li><a href="/ambulance/uttar-pradesh/<?= e($slug) ?>-to-delhi-ambulance/"><?= e($name) ?> to Delhi ambulance</a></li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
</main>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../footer.php'; ?>
