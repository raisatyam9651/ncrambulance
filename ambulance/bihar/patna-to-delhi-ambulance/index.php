<?php
/**
 * Patna to Delhi ambulance: hand-built (no "@generated" line), so materialize.php leaves it alone.
 * Distances: data/routes/destinations/bihar*.php (OSRM, measured between Delhi and Patna), shown rounded.
 * The opposite direction has its own page: /ambulance-service-delhi-to-patna/.
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/partials.php';
require_once __DIR__ . '/../../../inc/routes.php';
$static_page    = true;
$page_title     = 'Patna to Delhi Ambulance Service | Call ' . PHONE_NUMBER;
$page_desc      = 'Ambulance from Patna to Delhi for AIIMS and other NCR hospitals: ICU, ventilator, train and air ambulance. Fare confirmed first. Call ' . PHONE_NUMBER . ', 24/7.';
$page_keywords  = 'Patna to Delhi ambulance, ambulance from Patna to Delhi, ambulance service Patna to Delhi, Patna to AIIMS Delhi ambulance, ICU ambulance Patna to Delhi, ventilator ambulance Patna to Delhi, air ambulance Patna to Delhi, train ambulance Patna to Delhi, Bihar to Delhi ambulance';
$page_tagline   = 'Patna → Delhi NCR';
$page_og_image  = '/assets/img/icu-ambulance.webp';
$page_canonical = '/ambulance/bihar/patna-to-delhi-ambulance/';
$mob_book_href  = '#book';
$wa_text = 'Hi, I need an ambulance from Patna to Delhi. Pickup: / Delhi hospital: / Patient condition: ';

$patna = route_place('bihar:patna');
$km    = route_km($patna['km']);
$hours = route_hours($patna['km']);
$towns = [['Bihta', 'Bihta'], ['Danapur', 'Danapur'], ['Patna', 'Patna city'], ['Masaurhi', 'Masaurhi'], ['Paliganj', 'Paliganj'], ['Barh', 'Barh'], ['Mokama', 'Mokama']];

$faqs = [
    ['How far is Delhi from Patna by ambulance, and how long does it take?',
     "Central Patna to AIIMS New Delhi is about " . ltrim($km, '~') . " by road. Plan for $hours with a patient on board, including short stops. This is an estimate: fog, traffic and the patient's condition can add time."],
    ['How do I book an ambulance from Patna to Delhi?',
     'Call or WhatsApp ' . PHONE_DISPLAY . ' at any hour. Tell us where the patient is, which Delhi hospital they are going to and whether they need oxygen, a ventilator or infusions. We confirm the vehicle, crew and fare with you before the ambulance leaves.'],
    ['How much does a Patna to Delhi ambulance cost?',
     'It depends on the type of ambulance, the crew the patient needs, the exact pickup and drop, and any waiting time. The desk tells you the fare on the call. Ask what it covers, such as tolls, oxygen and the return trip, before you say yes.'],
    ['Can a patient on a ventilator travel from Patna to Delhi by road?',
     'Some can, but only the treating doctor can decide. The ambulance needs a transport ventilator, trained staff and enough oxygen for the whole journey plus a reserve. If the doctor does not advise a road journey this long, ask us about an air ambulance.'],
    ['Will AIIMS Delhi admit the patient on arrival?',
     'Arriving by ambulance does not guarantee a bed. AIIMS and other busy hospitals admit according to the case and the beds free that day. Before leaving Patna, have the referring doctor speak to the Delhi hospital, and keep a second hospital in mind.'],
    ['Is there an air ambulance from Patna to Delhi?',
     'Yes, on request. A road ambulance takes the patient to Patna airport, a medical flight goes to Delhi, and another ambulance waits there. It depends on aircraft availability and medical clearance, and costs far more than going by road.'],
    ['Do you arrange a train ambulance from Patna to Delhi?',
     'Yes, for patients the doctor says are stable enough. We need the travel date early, because it depends on confirmed berths. Tell us about oxygen or other equipment when you call, so we can check whether the train is suitable or a road ambulance is better.'],
    ['Can family members travel in the ambulance?',
     'Usually one or two can, depending on the vehicle and the medical crew on board. Tell us how many want to travel when you book, so there are no surprises at pickup.'],
    ['Do you pick up from other parts of Bihar?',
     'Yes. We arrange ambulances from every district of Bihar to Delhi NCR, including Gaya, Muzaffarpur, Darbhanga, Bhagalpur and Purnia.'],
    ['Can you bring the patient back to Patna after treatment?',
     'Yes. The same helpline arranges the return journey from any Delhi NCR hospital to Patna. Call when the discharge date is known.'],
    ['Is this the government 108 ambulance?',
     'No. We are a private booking and dispatch helpline, and partner operators provide the ambulances. For the free government emergency ambulance in Bihar, dial 108.'],
];

$crumbs = p_crumbs([['Home', '/'], ['Locations', '/ambulance/'], ['Bihar', '/ambulance/bihar/'], ['Patna to Delhi Ambulance', $page_canonical]], $schemaCrumbs);
$faqHtml = p_faq($faqs, $schemaFaq);
$service = p_service_schema('Patna to Delhi Ambulance Service', 'Patna, Bihar', $page_canonical, [], $page_desc, [
    'ICU ambulance from Patna to Delhi', 'Ventilator ambulance from Patna to Delhi', 'Cardiac ambulance from Patna to Delhi',
    'Oxygen and patient transfer ambulance from Patna to Delhi', 'Air ambulance from Patna to Delhi', 'Train ambulance from Patna to Delhi',
]);
$service['name'] = 'Patna to Delhi Ambulance Service';
$service['areaServed'] = [['@type' => 'City', 'name' => 'Patna'], ['@type' => 'City', 'name' => 'Delhi']];
$page_schema = [$schemaCrumbs, $service, $schemaFaq];
include __DIR__ . '/../../../header.php';
?>
<main>
<?= p_hero($crumbs, '24×7 helpline · Patna to Delhi NCR', 'Patna to Delhi Ambulance Service',
    "Taking a patient from Patna to AIIMS or another Delhi hospital? One call arranges the ambulance, from the hospital bed in Patna to the hospital in Delhi.",
    "The road journey is about " . ltrim($km, '~') . ", so plan for $hours with a patient on board. We are a booking and dispatch helpline: a partner operator provides the ambulance, and you agree the vehicle, crew and fare before it leaves.",
    $wa_text, '/assets/img/icu-ambulance.webp', 'ICU ambulance for a patient transfer from Patna to Delhi',
    ["$km to AIIMS Delhi", "Plan for $hours", 'ICU and ventilator', 'Oxygen on board', 'Train and air ambulance on request']) ?>

<section class="lp-section alt" id="types">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Which ambulance does the patient need for Delhi?</h2>
      <p class="lp-p">Go by the patient's condition today, not the diagnosis alone. If you are unsure, read the doctor's summary to our desk and we will suggest the right level.</p>
    </div>
    <table class="dh-types">
      <thead><tr><th scope="col">The patient is</th><th scope="col">Ambulance</th><th scope="col">On board</th></tr></thead>
      <tbody>
        <tr><th scope="row">Stable, but must travel lying down</th><td><a class="lp-link" href="/ambulance/bihar/patient-transfer-ambulance/">Patient transfer</a> or <a class="lp-link" href="/ambulance/bihar/bls-ambulance/">BLS ambulance</a></td><td>Stretcher, oxygen and a trained attendant</td></tr>
        <tr><th scope="row">A heart patient, or could get worse on the way</th><td><a class="lp-link" href="/ambulance/bihar/cardiac-ambulance/">Cardiac</a> or <a class="lp-link" href="/ambulance/bihar/als-ambulance/">ALS ambulance</a></td><td>Cardiac monitor, defibrillator, emergency medicines and a paramedic</td></tr>
        <tr><th scope="row">In an ICU in Patna and moving to an ICU in Delhi</th><td><a class="lp-link" href="/ambulance/bihar/icu-ambulance/">ICU ambulance</a></td><td>Monitor, ventilator, infusion pumps and a critical-care crew</td></tr>
        <tr><th scope="row">Unable to breathe without support</th><td><a class="lp-link" href="/ambulance/bihar/ventilator-ambulance/">Ventilator ambulance</a></td><td>Transport ventilator, suction, and oxygen for the route with a reserve</td></tr>
        <tr><th scope="row">Too critical for a day on the road</th><td><a class="lp-link" href="/ambulance/bihar/air-ambulance/">Air ambulance</a></td><td>Medical flight, with a road ambulance at both ends</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="lp-section" id="route">
  <div class="lp-wrap lp-split">
    <div>
      <h2 class="lp-h2">Patna to Delhi by road: route, distance and time</h2>
      <p class="lp-p">Most of the way is expressway. The ambulance leaves Patna on NH-922 through Bihta and Arrah and crosses into Uttar Pradesh at Buxar. From near Ghazipur it follows the Purvanchal Expressway to Lucknow, then a short stretch of the Agra–Lucknow Expressway, the Ganga Expressway and the Delhi–Meerut Expressway.</p>
      <p class="lp-p">If fog or an accident closes that road, the driver can go through Mohania and Varanasi on NH-19, which takes longer.</p>
      <p class="lp-p">An ambulance that leaves Patna in the evening usually reaches Delhi the next afternoon. If the hospital wants the patient at a set time, tell us and we will work the departure back from it.</p>
      <p class="lp-p">Between late December and early February, fog around Buxar and on the expressways slows night driving. Allow extra time.</p>
    </div>
    <div class="dh-dest-card">
      <h3 class="lp-h3">Road distance to AIIMS New Delhi</h3>
      <table class="dh-table">
        <thead><tr><th scope="col">Pickup</th><th scope="col">Distance</th><th scope="col">Plan for</th></tr></thead>
        <tbody>
<?php foreach ($towns as [$key, $name]): $tkm = $key === 'Patna' ? $patna['km'] : $patna['m']['towns'][$key]['km']; ?>
          <tr><th scope="row"><?= e($name) ?></th><td><?= e(route_km($tkm)) ?></td><td><?= e(str_replace(' hours', ' hrs', route_hours($tkm))) ?></td></tr>
<?php endforeach; ?>
        </tbody>
      </table>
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
            <h2 class="hp-book-h2">Book an ambulance from Patna to Delhi</h2>
            <p class="hp-book-sub">Share a few details and our dispatch desk will call you back. In an emergency, please call directly: it is always the fastest way.</p>
            <p class="dh-hindi" lang="hi">पटना से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।</p>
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
                <input name="pickup" type="text" required placeholder="Hospital and ward, or address in Patna" class="hp-input">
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
      <h2 class="lp-h2">Patna to AIIMS Delhi and other NCR hospitals</h2>
      <p class="lp-p">Many families travel after a referral from PMCH, IGIMS, NMCH, AIIMS Patna or a private hospital. The ambulance can go to any hospital or home in Delhi, Gurugram, Noida, Ghaziabad or Faridabad. These are common destinations.</p>
    </div>
    <table class="dh-types">
      <thead><tr><th scope="col">Hospital</th><th scope="col">Where it is</th></tr></thead>
      <tbody>
        <tr><th scope="row">AIIMS New Delhi</th><td>Ansari Nagar, South Delhi. The trauma centre, the cardio-neuro centre and the cancer centre have separate entrances, so ask the hospital which one to go to.</td></tr>
        <tr><th scope="row">Safdarjung Hospital</th><td>Ring Road, opposite AIIMS</td></tr>
        <tr><th scope="row">Dr. Ram Manohar Lohia (RML) Hospital</th><td>Baba Kharak Singh Marg, near Connaught Place</td></tr>
        <tr><th scope="row">Sir Ganga Ram Hospital</th><td>Old Rajinder Nagar, Central Delhi</td></tr>
        <tr><th scope="row">Indraprastha Apollo Hospital</th><td>Sarita Vihar, Mathura Road</td></tr>
        <tr><th scope="row">Max hospitals</th><td>Saket, Patparganj, Vaishali and BLK-Max on Pusa Road</td></tr>
        <tr><th scope="row">Fortis hospitals</th><td>Escorts (Okhla), Vasant Kunj, Shalimar Bagh, Noida and Gurugram</td></tr>
        <tr><th scope="row">Medanta – The Medicity</th><td>Sector 38, Gurugram</td></tr>
      </tbody>
    </table>
    <p class="lp-note">Listed to help you plan. We are not affiliated with these hospitals, so please confirm the bed or appointment with the hospital directly.</p>
  </div>
</section>

<section class="lp-section" id="prepare">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Before the patient leaves Patna</h2>
      <p class="lp-p">A few calls the day before can save hours at the hospital gate in Delhi.</p>
    </div>
    <div class="dh-lists">
      <div class="lp-panel">
        <h3 class="lp-h3">Ask the doctor in Patna</h3>
        <ul class="lp-checks">
          <li>Is the patient fit for a road journey of <?= e($hours) ?>?</li>
          <li>What oxygen flow, medicines and monitoring are needed on the way?</li>
          <li>Can you speak to the receiving doctor in Delhi before we leave?</li>
        </ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Papers to carry</h3>
        <ul class="lp-checks">
          <li>Referral letter and the discharge or case summary</li>
          <li>Recent reports, with the CT, MRI or X-ray films or CD</li>
          <li>List of current medicines and doses</li>
          <li>Photo ID of the patient and everyone travelling, and any health scheme or insurance card</li>
        </ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3">Tell our desk</h3>
        <ul class="lp-checks">
          <li>Hospital, ward and floor in Patna, and whether the lift takes a stretcher</li>
          <li>Hospital in Delhi, and whether a bed is confirmed</li>
          <li>Oxygen, ventilator, infusions or a tracheostomy</li>
          <li>How many family members will travel</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="air">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance for a critical patient flying from Patna to Delhi" loading="lazy"></div>
    <div>
      <h2 class="lp-h2">Road, train or air ambulance from Patna to Delhi?</h2>
      <p class="lp-p">Road suits most stable patients, and many ICU patients the doctor has cleared for a long journey. It costs much less, and the crew and equipment stay with the patient from bed to bed.</p>
      <p class="lp-p">A train ambulance can suit a stable patient who would find a long road journey tiring. The patient travels lying down on reserved berths with an escort, and a road ambulance covers the hospital-to-station part in both cities. It depends on confirmed berths and the train timetable, so it is for planned transfers, not emergencies.</p>
      <p class="lp-p">An air ambulance is worth asking about when every hour matters or the doctor rules out a day on the road. Patna airport is about <?= (int)$patna['m']['air']['pat'] ?> km from the city centre, and a road ambulance covers both ends of the flight.</p>
      <p class="lp-p">Flights depend on aircraft availability, weather and medical clearance. For train or air, call as early as you can.</p>
      <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><?= ICON_PHONE ?>Call <?= e(PHONE_DISPLAY) ?></a></div>
    </div>
  </div>
</section>

<section class="lp-section" id="faqs">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Patna to Delhi ambulance: common questions</h2></div>
    <?= $faqHtml ?>
    <?= p_disclaimer('108') ?>
  </div>
</section>

<section class="lp-section alt" id="related">
  <div class="lp-wrap">
    <div class="lp-head"><h2 class="lp-h2">Other Bihar to Delhi ambulance routes</h2></div>
    <ul class="lp-links">
<?php foreach ([
    ['/ambulance-service-delhi-to-patna/', 'Delhi to Patna ambulance (return journey)'],
    ['/ambulance/bihar/patna/', 'Ambulance service in Patna'],
    ['/ambulance/bihar/', 'Ambulance service in Bihar'],
    ['/ambulance/bihar/ara-to-delhi-ambulance/', 'Ara to Delhi ambulance'],
    ['/ambulance/bihar/buxar-to-delhi-ambulance/', 'Buxar to Delhi ambulance'],
    ['/ambulance/bihar/nalanda-to-delhi-ambulance/', 'Nalanda to Delhi ambulance'],
    ['/ambulance/bihar/gaya-to-delhi-ambulance/', 'Gaya to Delhi ambulance'],
    ['/ambulance/bihar/muzaffarpur-to-delhi-ambulance/', 'Muzaffarpur to Delhi ambulance'],
    ['/ambulance/bihar/darbhanga-to-delhi-ambulance/', 'Darbhanga to Delhi ambulance'],
    ['/ambulance/bihar/bhagalpur-to-delhi-ambulance/', 'Bhagalpur to Delhi ambulance'],
] as [$h, $t]): ?>
      <li><a href="<?= e($h) ?>"><?= e($t) ?></a></li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
</main>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/../../../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../../../footer.php'; ?>
