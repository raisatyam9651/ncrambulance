<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/routes.php';  // measured road distances, links to published route pages
$static_page = true;  // plain server HTML: one H1 in the source, no runtime to wait for
$page_title = 'Ambulance Service in Delhi | 24/7 ICU, BLS & Cardiac Ambulance – NCR Ambulance';
$page_desc = '24/7 ambulance service in Delhi: ICU, BLS and cardiac ambulances, and hospital-to-home transfers from Delhi to UP, Bihar and other states. Fare confirmed before dispatch. Call ' . PHONE_DISPLAY . '.';
$page_og_title = '24/7 Ambulance Service in Delhi – NCR Ambulance';
$page_og_desc = 'Ambulances across Delhi, day and night, and hospital-to-home transfers to UP, Bihar and other states. Fare confirmed before dispatch. Call ' . PHONE_DISPLAY . '.';
$page_keywords = 'ambulance service in Delhi, 24/7 ambulance service in Delhi, ICU ambulance in Delhi, emergency ambulance in Delhi, cardiac ambulance in Delhi, BLS ALS ambulance Delhi, ambulance near me Delhi';
$page_tagline = 'Ambulance Service · Delhi';
$page_canonical = '/ambulance/delhi/';
$mob_book_href = '#book';
$wa_text = 'I need an ambulance in Delhi.';
$wa_home = 'I need to take a patient home from a Delhi hospital. Hospital: / Going to (town, district): / Patient condition: ';

// Popular destinations: [place key, name shown, name of the drop location, route page slug]. Distances come from
// data/routes/destinations/ (road distance from AIIMS New Delhi). A route page is linked once it is published.
$home_dest = [
    'Uttar Pradesh' => ['uttar-pradesh', 'ambulance-service-delhi-to-uttar-pradesh', [
        ['kanpur-nagar', 'Kanpur', ''], ['lucknow', 'Lucknow', 'lucknow'], ['prayagraj', 'Prayagraj', 'prayagraj'], ['azamgarh', 'Azamgarh', 'azamgarh'],
        ['gorakhpur', 'Gorakhpur', 'gorakhpur'], ['varanasi', 'Varanasi', 'varanasi'], ['deoria', 'Deoria', 'deoria'], ['ballia', 'Ballia', 'ballia'],
    ]],
    'Bihar' => ['bihar', 'ambulance-service-delhi-to-bihar', [
        ['siwan', 'Siwan', 'siwan'], ['saran', 'Chhapra', 'chhapra'], ['patna', 'Patna', 'patna'], ['muzaffarpur', 'Muzaffarpur', 'muzaffarpur'],
        ['gaya', 'Gaya', 'gaya'], ['darbhanga', 'Darbhanga', 'darbhanga'], ['bhagalpur', 'Bhagalpur', 'bhagalpur'], ['purnia', 'Purnia', 'purnia'],
    ]],
];
$trip = function ($key) {  // "about 1,010 km, roughly 17–20 hours"
    $km = route_place($key)['km'];
    return 'about ' . ltrim(route_km($km), '~') . ', roughly ' . route_hours($km);
};

// Visible FAQs and the FAQPage schema both come from this list, so they always match.
$faqs = [
    ['Can you take a patient home from a Delhi hospital to UP or Bihar?', 'Yes. The ambulance collects the patient from the hospital in Delhi and takes them to the door in any district, town or village of Uttar Pradesh or Bihar, and to other states too. Call ' . PHONE_DISPLAY . ' with the hospital, the destination and the patient\'s condition; the vehicle, crew and full fare are confirmed before it leaves.'],
    ['How long does the journey from Delhi take?', 'Plan by road distance from AIIMS New Delhi: Lucknow is ' . $trip('uttar-pradesh:lucknow') . '; Gorakhpur ' . $trip('uttar-pradesh:gorakhpur') . '; Patna ' . $trip('bihar:patna') . '; Purnia ' . $trip('bihar:purnia') . '. These are estimates with a patient on board, not guaranteed arrival times: fog, traffic and the patient\'s needs can add to them.'],
    ['When should we book: before or after discharge?', 'Call as soon as the doctor mentions a discharge date. That leaves time to arrange the right vehicle and enough oxygen, and to plan pickup for after the bill and discharge papers are done. If the patient is being discharged today, call straight away.'],
    ['Can a patient on oxygen or a ventilator go home by road?', 'Often yes, if the treating doctor agrees. Oxygen has to be planned for the whole distance, and a ventilator patient needs a ventilator ambulance with trained staff and the doctor\'s written clearance to travel. If a long road journey is too risky, ask us about an air ambulance.'],
    ['How many family members can travel with the patient?', 'Usually one or two, depending on the vehicle and the crew on board. Tell us when you book so that it is confirmed before departure.'],
    ['How much does an ambulance cost in Delhi?', 'Fare depends on the ambulance type (BLS, ALS, ICU/ventilator, cardiac or neonatal), distance, and the staff and equipment needed. Call ' . PHONE_DISPLAY . ' with the pickup location, drop hospital and patient\'s condition — dispatch quotes the exact fare on the call and confirms it before the ambulance moves. No hidden charges are added after the trip.'],
    ['Is ambulance service available 24/7 in Delhi?', 'Yes. Our helpline ' . PHONE_DISPLAY . ' is answered 24 hours a day, 7 days a week, including holidays, across Delhi and the NCR cities we serve.'],
    ['How quickly can an ambulance reach me in Delhi?', 'It depends on your exact location, traffic and the ambulance type required. The dispatcher gives you a realistic ETA for your exact location on the call and assigns the nearest suitable ambulance.'],
    ['Which ambulance do I need — BLS, ALS or ICU?', 'BLS suits stable patients who need oxygen, a stretcher and an attendant. ALS adds cardiac monitoring and emergency medicines. ICU adds a ventilator, infusion pump and critical care team for unstable patients. Tell us the patient\'s condition and we will recommend the right type.'],
    ['Do you provide ICU and ventilator ambulance service in Delhi?', 'Yes. ICU ambulances carry ventilator support, a cardiac monitor and an infusion pump with a critical care team on board. Please mention the patient\'s condition when you call so the right vehicle and staff are assigned.'],
    ['Do you provide cardiac ambulance service?', 'Yes — ECG monitoring and defibrillator support throughout the transfer, for heart attack and cardiac patients.'],
    ['Do you provide neonatal ambulance service?', 'Yes. Neonatal ambulances are equipped with an incubator, infant monitoring, oxygen support and temperature control, with trained neonatal support staff.'],
    ['Can I book an ambulance for a planned transfer or discharge?', 'Yes. Patient transfer ambulances handle hospital discharge, dialysis visits, diagnostic appointments and home-to-hospital shifts. Book in advance on call or WhatsApp.'],
    ['Do you transfer patients from Delhi to Gurgaon, Noida or other NCR cities?', 'Yes. We handle hospital-to-hospital, hospital-to-home and planned transfers between Delhi, Gurgaon, Noida, Greater Noida, Ghaziabad and Faridabad. The fare is quoted on the call, before dispatch.'],
    ['Do you provide mortuary / dead body ambulance service?', 'Yes. Freezer-box mortuary ambulances are available for respectful transport of the deceased within Delhi and to a home town or village in UP, Bihar and other states. Keep the hospital\'s death certificate or death summary and photo IDs ready. Fare is quoted on the call before dispatch.'],
    ['Can I book through WhatsApp?', 'Yes. Send pickup location, destination and the patient\'s condition on WhatsApp and our team will respond. For emergencies, please call ' . PHONE_DISPLAY . ' instead — calling is always faster.'],
    ['Is there a free government ambulance in Delhi?', 'Delhi\'s government CATS ambulance service (dial 102) is free, though availability and response time vary by area and demand. Families choose a private ambulance when they need a specific type (ICU, ventilator, neonatal), a confirmed arrival time, or a direct transfer to a chosen hospital.'],
];

p_crumbs([['Home', '/'], ['Locations', '/ambulance/'], ['Delhi', $page_canonical]], $_crumbs);
$page_schema = [
    $_crumbs,
    p_service_schema('Ambulance Service', 'Delhi', $page_canonical, ['South Delhi', 'Central Delhi', 'North Delhi', 'East Delhi', 'West Delhi', 'New Delhi'], $page_desc, [
        'Hospital-to-Home Ambulance from Delhi to Other States', 'Emergency Ambulance', 'ICU Ambulance', 'ALS Ambulance', 'BLS Ambulance', 'Cardiac Ambulance', 'Ventilator Ambulance',
        'Neonatal Ambulance', 'Patient Transfer Ambulance', 'Mortuary Ambulance', 'Hospital-to-Hospital Transfer',
        'Airport & Railway Station Ambulance Transfer', 'Intercity & Air Ambulance',
    ]),
    schema_faq_items($faqs),
];
include __DIR__ . '/../../header.php';
?>
<main class="hp-main">

  <section class="hp-hero dh-hero">
    <div aria-hidden="true" class="hp-hero-bg">
      <div class="hp-glow-1"></div>
      <div class="hp-glow-2"></div>
      <div class="hp-hero-gridbg"></div>
    </div>

    <div class="hp-hero-inner">
      <div>
        <span class="hp-live">
          <span class="hp-live-dot"></span>
          Ambulances available now · 24×7 dispatch
        </span>

        <h1 class="hp-h1">
          24/7 Ambulance Service in <span class="hp-underline-wrap">Delhi<img src="/assets/scribble-underline.svg" alt="" aria-hidden="true" class="hp-underline-img"></span>
        </h1>

        <p class="hp-lead">
          Taking a patient home from a Delhi hospital to UP, Bihar or another state? Or need an ambulance in the city right now?
        </p>
        <p class="hp-sub">
          One call arranges either: the right ambulance, trained staff and oxygen for the whole way, with the fare confirmed before dispatch.
        </p>
        <p class="dh-hindi" lang="hi">दिल्ली के अस्पताल से मरीज़ को घर ले जाना है? हमें कॉल करें, 24 घंटे।</p>

        <div class="hp-hero-ctas">
          <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-call-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
            <span>Call Ambulance Now: <span style="white-space:nowrap"><?= e(PHONE_DISPLAY) ?></span></span>
          </a>
          <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener" class="hp-btn-wa-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path><path d="M8.8 8.6c.3-.7 1.4-.6 1.7 0l.5 1.1-.7.9c.5 1 1.2 1.7 2.2 2.2l.9-.7 1.1.5c.6.3.7 1.4 0 1.7-1.4.6-3.4-.3-4.6-1.5S8.2 10 8.8 8.6Z"></path></svg>
            WhatsApp Us
          </a>
          <a href="#book" class="hp-btn-link">
            Book an Ambulance
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg>
          </a>
        </div>

        <div class="dh-paths">
          <a href="#home" class="dh-path">
            <strong>Delhi hospital to home</strong>
            <span>UP, Bihar and other states: distance, time and how it works</span>
          </a>
          <a href="#city" class="dh-path">
            <strong>Ambulance within Delhi</strong>
            <span>Emergency, admission or transfer between hospitals</span>
          </a>
        </div>

        <div class="hp-trust">
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg>ETA confirmed on the call</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6"></path></svg>Trained paramedics</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>Fare quoted on call, confirmed before dispatch</span>
        </div>
      </div>

      <div class="hp-pos-rel">
        <div class="hp-hero-photo">
          <img id="hero-ambulance" src="/assets/img/emergency-ambulance.webp" alt="Force Traveller ambulance van driving on a city road" width="867" height="1300" fetchpriority="high">
        </div>
        <span class="hp-hero-status">
          <span class="hp-hero-status-dot"></span>Dispatch desk online
        </span>
        <div class="hp-hero-card">
          <p class="hp-hero-card-eyebrow">Need an ambulance now?</p>
          <p class="hp-hero-card-sub">Call our emergency helpline</p>
          <p class="hp-hero-card-num"><?= e(PHONE_DISPLAY) ?></p>
          <a href="tel:<?= PHONE_TEL ?>" class="hp-hero-card-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
            Call Now
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="home" class="hp-sec-alt">
    <div class="hp-wrap">
      <div class="hp-head-60">
        <span class="hp-eyebrow">Delhi hospital to home</span>
        <h2 class="hp-h2">Taking a patient home from a Delhi hospital</h2>
        <p class="hp-sec-desc">Treatment in Delhi is over, or can continue nearer home, but the patient cannot sit through a train or bus journey. We arrange an ambulance from the hospital bed to your own door, in a city, a town or a village.</p>
      </div>

      <div class="hp-steps-grid">
        <div class="hp-step-card">
          <h3>Discharged, but cannot sit up</h3>
          <p>After surgery, a fracture, a stroke or weeks in bed, the patient travels lying down, with oxygen and an attendant.</p>
        </div>
        <div class="hp-step-card">
          <h3>Moving to a hospital near home</h3>
          <p>A bed-to-bed transfer from Delhi to a hospital in your own district. Confirm the bed there before the ambulance leaves.</p>
        </div>
        <div class="hp-step-card">
          <h3>The family wants the patient at home</h3>
          <p>In serious illness, being at home can matter most. Ask the doctor for a written plan for pain, oxygen and feeding on the way.</p>
        </div>
        <div class="hp-step-card">
          <h3>Someone has passed away in Delhi</h3>
          <p>A mortuary ambulance with a freezer box takes the body to the home town or village, handled with dignity.</p>
        </div>
      </div>

      <h3 class="dh-h3">How far is home, and how long will it take?</h3>
      <p class="dh-p">Choose your city to fill it into the booking form. If it is not listed, tell us the village and district: we cover every district of both states.</p>
      <div class="dh-dest">
<?php foreach ($home_dest as $state => [$st, $hub, $places]): ?>
        <div class="dh-dest-card">
          <h4>Delhi to <?= e($state) ?></h4>
          <table class="dh-table">
            <thead><tr><th scope="col">Going to</th><th scope="col">By road</th><th scope="col">Plan for</th><th scope="col"><span class="dh-sr">Book</span></th></tr></thead>
            <tbody>
<?php foreach ($places as [$key, $name, $slug]): $km = route_place("$st:$key")['km']; ?>
              <tr>
                <th scope="row"><?= $slug !== '' ? route_link('ambulance-service-delhi-to-' . $slug, $name) : e($name) ?></th>
                <td><?= e(route_km($km)) ?></td>
                <td><?= e(str_replace('hours', 'hrs', route_hours($km))) ?></td>
                <td><a href="#book" class="dh-pick" data-trip="home" data-drop="<?= e("$name, $state") ?>" aria-label="Book an ambulance from Delhi to <?= e($name) ?>">Book</a></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
<?php if (route_is_published($hub)): ?>
          <a class="dh-more" href="<?= e(route_url($hub)) ?>">Ambulance service from Delhi to <?= e($state) ?>: all districts and routes<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
<?php endif; ?>
        </div>
<?php endforeach; ?>
      </div>
      <p class="hp-form-note">Road distance from AIIMS New Delhi to the district headquarters. Times are planning estimates at 50 to 60 km/h with short stops, not arrival guarantees; fog, traffic and the patient's condition can add to them.</p>

      <div class="dh-other">
        <h3>Going to another state?</h3>
        <p>We also arrange ambulances from Delhi to
          <a href="/ambulance/haryana/">Haryana</a>, <a href="/ambulance/punjab/">Punjab</a>, <a href="/ambulance/rajasthan/">Rajasthan</a>, <a href="/ambulance/uttarakhand/">Uttarakhand</a>, <a href="/ambulance/himachal-pradesh/">Himachal Pradesh</a>, <a href="/ambulance/madhya-pradesh/">Madhya Pradesh</a>, <a href="/ambulance/jharkhand/">Jharkhand</a> and beyond. Call for the route, the time and the fare.</p>
        <div class="hp-xfer-actions">
          <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-red-lg">Call <?= e(PHONE_DISPLAY) ?></a>
          <a href="<?= e(wa_href($wa_home)) ?>" target="_blank" rel="noopener" class="hp-btn-line">WhatsApp the discharge summary</a>
        </div>
      </div>
    </div>
  </section>

  <section id="how" class="hp-sec-warm">
    <div class="hp-wrap">
      <div class="hp-head-60">
        <span class="hp-eyebrow">How it works</span>
        <h2 class="hp-h2-ink">From the hospital bed in Delhi to your home</h2>
        <p class="hp-sec-desc">In an emergency within Delhi, skip all this and call <a class="lp-link" href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a>. Give the pickup point and the patient's condition, and the nearest suitable ambulance is assigned.</p>
      </div>
      <div class="hp-steps-grid">
        <div class="hp-step-card">
          <div class="hp-step-top"><span class="hp-step-num hp-step-num--red">01</span><span class="hp-step-line"></span></div>
          <h3>Call when discharge is mentioned</h3>
          <p>Tell us the hospital and ward, your home town and how the patient is today. A photo of the discharge summary on WhatsApp helps.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top"><span class="hp-step-num hp-step-num--purple">02</span><span class="hp-step-line"></span></div>
          <h3>Agree the ambulance and the fare</h3>
          <p>We suggest the right ambulance and crew for the distance and quote the full fare. Nothing is dispatched until you say yes.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top"><span class="hp-step-num hp-step-num--purple">03</span><span class="hp-step-line"></span></div>
          <h3>Finish the hospital papers</h3>
          <p>Clear the bill and collect the discharge summary and medicines. Pickup is planned around this, so nobody waits at the gate.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top"><span class="hp-step-num hp-step-num--green">04</span></div>
          <h3>Ward to doorstep</h3>
          <p>The crew moves the patient by stretcher from the ward or your lodging, with short stops on the way. Our desk stays reachable until the trip is complete.</p>
        </div>
      </div>

      <div class="dh-lists">
        <div class="lp-panel">
          <h3 class="lp-h3">Papers to carry</h3>
          <ul class="lp-checks">
            <li>Discharge summary, prescriptions and recent reports</li>
            <li>For ICU or ventilator patients, the doctor's note that the patient can travel by road</li>
            <li>Photo ID of the patient and everyone travelling</li>
            <li>If going to a hospital, the doctor's name and confirmation of the bed</li>
          </ul>
        </div>
        <div class="lp-panel">
          <h3 class="lp-h3">For the journey</h3>
          <ul class="lp-checks">
            <li>Medicines for the whole trip and one extra day</li>
            <li>Feeding and fluids plan from the ward, above all for tube-fed patients</li>
            <li>The oxygen flow rate the doctor has prescribed, so enough cylinders are loaded</li>
            <li>Adult diapers, clean sheets, water and a phone power bank</li>
          </ul>
        </div>
        <div class="lp-panel">
          <h3 class="lp-h3">Get ready at home</h3>
          <ul class="lp-checks">
            <li>If oxygen or a hospital bed is needed, have it in place before the patient arrives</li>
            <li>Tell us about stairs, a narrow lane or a road a large van cannot enter</li>
            <li>Ask two or three people to be there to help on arrival</li>
            <li>Keep the number of a local doctor and the follow-up date to hand</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section id="book" class="hp-book dh-book">
    <div class="hp-wrap">
      <div class="hp-book-box">
        <div class="hp-book-head">
          <div>
            <span class="hp-eyebrow">Booking Request</span>
            <h2 class="hp-book-h2">Book an Ambulance</h2>
            <p class="hp-book-sub">Share a few details and our dispatch team will call you back. In an emergency, please call directly — it is always the fastest route.</p>
          </div>
          <span class="hp-book-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
            Requests answered 24×7
          </span>
        </div>
          <form class="hp-form" data-wa="<?= WHATSAPP_DIGITS ?>" method="post" action="<?= e(wa_href($wa_text)) ?>">
            <fieldset class="dh-trip">
              <legend class="hp-label">What do you need?</legend>
              <div data-seg class="hp-seg">
                <label class="hp-seg-opt"><input type="radio" name="trip" value="Taking the patient home or to another city" data-trip-id="home" required><span class="hp-seg-lbl">Take patient home / another city</span></label>
                <label class="hp-seg-opt"><input type="radio" name="trip" value="Emergency in Delhi" data-trip-id="emergency"><span class="hp-seg-lbl"><span class="hp-dot-red"></span>Emergency in Delhi</span></label>
                <label class="hp-seg-opt"><input type="radio" name="trip" value="Planned, within Delhi NCR" data-trip-id="planned"><span class="hp-seg-lbl">Planned, within Delhi NCR</span></label>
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
                <input name="pickup" type="text" required placeholder="Hospital and ward, or address" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Where are they going?</span>
                <input name="drop" type="text" required placeholder="Town and district, or hospital" class="hp-input">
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
                <textarea name="notes" rows="2" placeholder="Discharge date, oxygen needed, floor and stairs, family members travelling…" class="hp-input hp-input-area"></textarea>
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
            <p class="hp-form-note">WhatsApp opens with your details filled in — press send there to reach our dispatch desk. Your details are used only to arrange this ambulance request.</p>
          </form>
      </div>
    </div>
  </section>

  <section id="types" class="hp-sec">
    <div class="hp-wrap">
      <div class="hp-head-60">
        <span class="hp-eyebrow">Which ambulance</span>
        <h2 class="hp-h2">Choose the right ambulance for your patient</h2>
        <p class="hp-sec-desc">Start from how the patient is today. On a long journey, someone who is stable but could get worse may need one level more than for a short trip in the city. The treating doctor has the final word.</p>
      </div>
      <table class="dh-types">
        <thead><tr><th scope="col">The patient is</th><th scope="col">Ambulance</th><th scope="col">On board</th></tr></thead>
        <tbody>
          <tr><th scope="row">Stable, but cannot sit: after surgery, a fracture or a stroke</th><td><a class="lp-link" href="/ambulance/delhi/patient-transfer-ambulance/">Patient transfer / BLS ambulance</a></td><td>Stretcher, oxygen and a trained attendant</td></tr>
          <tr><th scope="row">Heart patient, or recently out of the ICU</th><td><a class="lp-link" href="/ambulance/delhi/als-ambulance/">ALS or cardiac ambulance</a></td><td>Cardiac monitor, defibrillator, emergency medicines and trained medical staff</td></tr>
          <tr><th scope="row">On infusions, or moving from one ICU to another</th><td><a class="lp-link" href="/ambulance/delhi/icu-ambulance/">ICU ambulance</a></td><td>Cardiac monitor, infusion pump, ventilator support and a critical care team</td></tr>
          <tr><th scope="row">Cannot breathe without support</th><td><a class="lp-link" href="/ambulance/delhi/ventilator-ambulance/">Ventilator ambulance</a></td><td>Transport ventilator with trained staff, and oxygen for the whole route</td></tr>
          <tr><th scope="row">Too critical for a long road journey</th><td><a class="lp-link" href="/ambulance/delhi/air-ambulance/">Air ambulance</a></td><td>Medical flight with a ground ambulance at both ends</td></tr>
          <tr><th scope="row">Newborn or infant</th><td><strong>Neonatal ambulance</strong></td><td>Incubator, infant monitoring and temperature control</td></tr>
        </tbody>
      </table>
      <div class="hp-types-cta">
        <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-purple-lg">Not sure? Ask on the call</a>
        <span class="hp-types-note">You will not be sold a bigger ambulance than the patient needs.</span>
      </div>
    </div>
  </section>

  <section id="fare" class="hp-sec-alt">
    <div class="hp-wrap">
      <div class="hp-head-60">
        <span class="hp-eyebrow">Ambulance Fare</span>
        <h2 class="hp-h2">Ambulance fare in Delhi — quoted on call, confirmed before dispatch</h2>
        <p class="hp-sec-desc">Ambulance fare in Delhi depends on three things: the ambulance type the patient needs (BLS, ALS, ICU/ventilator, cardiac or neonatal), the distance between pickup and drop, and the medical staff and equipment required on board. That is why we do not publish a one-size price — a short BLS discharge shift and a ventilator ICU transfer across the city are not the same service.</p>
      </div>
      <div class="hp-steps-grid">
        <div class="hp-step-card">
          <h3>What we promise</h3>
          <p>The exact fare is quoted on the call and confirmed before the ambulance is dispatched. No hidden charges are added after the trip.</p>
        </div>
        <div class="hp-step-card">
          <h3>Get your fare in one call</h3>
          <p>Keep ready: pickup location, drop location, and the patient's condition. Call <a href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a> or <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener">WhatsApp the details</a> and dispatch will confirm the ambulance type, fare and realistic arrival time together.</p>
        </div>
        <div class="hp-step-card">
          <h3>Going out of Delhi? Ask us this</h3>
          <p>Are tolls, oxygen and medical staff included in the figure? Is there a charge for waiting at the hospital or for the vehicle's return? How many family members can travel? Get each answer before you agree.</p>
        </div>
      </div>
    </div>
  </section>

  <div id="city"></div>
  <section id="services" class="hp-sec-warm">
    <div class="hp-wrap">
      <div class="hp-svc-head">
        <div class="hp-head-56">
          <span class="hp-eyebrow">Ambulance Services</span>
          <h2 class="hp-h2">Complete ambulance services across Delhi</h2>
          <p class="hp-sec-desc">From a basic patient shift to a ventilator-equipped critical care transfer — one helpline, the right ambulance dispatched for the patient's condition.</p>
        </div>
        <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-talk">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
          Talk to dispatch
        </a>
      </div>

      <div class="hp-svc-grid">
        <div class="hp-svc-card hover-red">
          <span class="hp-svc-ico hp-svc-ico--red"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg></span>
          <h3>Emergency Ambulance in Delhi</h3>
          <p>Rapid dispatch for accidents, cardiac events, stroke symptoms and sudden medical emergencies, day or night.</p>
          <a href="/ambulance/delhi/emergency-ambulance/">Emergency ambulance details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path><path d="M9 21h6M12 17v4"></path></svg></span>
          <h3>ICU Ambulance in Delhi</h3>
          <p>ICU-level equipment — ventilator, cardiac monitor, infusion pump — with a critical care team for unstable patients and ICU-to-ICU transfers.</p>
          <a href="/ambulance/delhi/icu-ambulance/">ICU ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-6 4 12 2-6h6"></path></svg></span>
          <h3>ALS Ambulance in Delhi</h3>
          <p>Advanced life support with cardiac monitoring, oxygen, emergency medicines and trained medical staff.</p>
          <a href="/ambulance/delhi/als-ambulance/">ALS ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6l-7-3Z"></path><path d="M12 9v6M9 12h6"></path></svg></span>
          <h3>BLS Ambulance in Delhi</h3>
          <p>Basic life support with oxygen, stretcher, first-aid equipment and a trained attendant — for stable patients, discharges and dialysis visits.</p>
          <a href="/ambulance/delhi/bls-ambulance/">BLS ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card hover-red">
          <span class="hp-svc-ico hp-svc-ico--red"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 8.5a4.6 4.6 0 0 0-8.5-2.4 4.6 4.6 0 0 0-8.5 2.4c0 4.6 8.5 10 8.5 10s8.5-5.4 8.5-10Z"></path><path d="M3.6 12h3.2l1.4-2.6 2 4.6 1.3-2.4h3"></path></svg></span>
          <h3>Cardiac Ambulance in Delhi</h3>
          <p>ECG monitoring and defibrillator support throughout the transfer for heart patients.</p>
          <a href="/ambulance/delhi/cardiac-ambulance/">Cardiac ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h9a3 3 0 1 0-3-3"></path><path d="M4 12h13a3 3 0 1 1-3 3"></path><path d="M4 16h6"></path></svg></span>
          <h3>Ventilator Ambulance in Delhi</h3>
          <p>Ventilator-equipped transport with trained staff for patients who need assisted breathing.</p>
          <a href="/ambulance/delhi/ventilator-ambulance/">Ventilator ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--coral"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="12" rx="4"></rect><path d="M8 7V5h8v2"></path><path d="M12 11v4M10 13h4"></path></svg></span>
          <h3>Neonatal Ambulance in Delhi</h3>
          <p>Incubator-equipped transport with infant monitoring and temperature control for newborns.</p>
          <a href="#book">Request a neonatal ambulance<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18V7"></path><path d="M3 12h11a5 5 0 0 1 5 5v1"></path><circle cx="8" cy="9" r="1.6"></circle></svg></span>
          <h3>Patient Transfer Ambulance</h3>
          <p>Comfortable, planned transport for stable and recovering patients — home to hospital, hospital to home, diagnostic visits.</p>
          <a href="/ambulance/delhi/patient-transfer-ambulance/">Patient transfer ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--ink"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="11" rx="3"></rect><path d="M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"></path><path d="M12 11.5v4"></path></svg></span>
          <h3>Mortuary Ambulance in Delhi</h3>
          <p>Respectful freezer-box transport of the deceased, handled with dignity and care.</p>
          <a href="#book">Request a mortuary ambulance<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V8l8-4 8 4v13"></path><path d="M9 21v-5h6v5"></path><path d="M12 8v4M10 10h4"></path></svg></span>
          <h3>Hospital-to-Hospital Transfer</h3>
          <p>Planned and emergency shifting between hospitals anywhere across Delhi, coordinated with both hospital teams.</p>
          <a href="#book" data-trip="planned">Request a hospital transfer<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12 3 20l4-8-4-8 18 8Z"></path></svg></span>
          <h3>Airport &amp; Railway Station Ambulance Transfer</h3>
          <p>Coordinated pickup and drop for air-ambulance connections, flights and trains, timed to the patient's schedule.</p>
          <a href="#book">Request an airport or station transfer<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card hover-gold">
          <span class="hp-svc-ico hp-svc-ico--amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"></path></svg></span>
          <h3>Intercity &amp; Air Ambulance</h3>
          <p>Long-distance road transfers beyond NCR with medical escort, and bed-to-bed air ambulance coordination with ground ambulances at both ends.</p>
          <a href="/ambulance/delhi/air-ambulance/">Air ambulance in Delhi<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
      </div>
    </div>
  </section>

  <section id="areas" class="hp-sec">
    <div class="hp-wrap">
      <div class="hp-head-58">
        <span class="hp-eyebrow">Areas We Serve</span>
        <h2 class="hp-h2">Ambulance service across Delhi — areas we cover</h2>
        <p class="hp-sec-desc">Our dispatch network covers all major Delhi zones. Ambulances are assigned by pickup location, so the nearest suitable vehicle is sent — not the next in a central queue. Pickup can be from any hospital, government or private, from a home, or from a dharamshala or rented room near the hospital.</p>
      </div>

      <div class="hp-cities-grid">
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/south-delhi/">Ambulance in South Delhi</a></h3>
          <div class="hp-chips">
            <span>Saket</span><span>Hauz Khas</span><span>Greater Kailash</span><span>Lajpat Nagar</span><span>Defence Colony</span><span>Kalkaji</span><span>Malviya Nagar</span><span>Vasant Kunj</span><span>Mehrauli</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/central-delhi/">Ambulance in Central Delhi</a></h3>
          <div class="hp-chips">
            <span>Connaught Place</span><span>Karol Bagh</span><span>Paharganj</span><span>Daryaganj</span><span>Rajendra Place</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/north-delhi/">Ambulance in North Delhi</a></h3>
          <div class="hp-chips">
            <span>Rohini</span><span>Pitampura</span><span>Model Town</span><span>Civil Lines</span><span>Kashmere Gate</span><span>Burari</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/east-delhi/">Ambulance in East Delhi</a></h3>
          <div class="hp-chips">
            <span>Preet Vihar</span><span>Mayur Vihar</span><span>Laxmi Nagar</span><span>Anand Vihar</span><span>Shahdara</span><span>Vivek Vihar</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/west-delhi/">Ambulance in West Delhi</a></h3>
          <div class="hp-chips">
            <span>Janakpuri</span><a href="/ambulance/delhi/dwarka/"><span>Dwarka</span></a><span>Tilak Nagar</span><span>Rajouri Garden</span><span>Punjabi Bagh</span><span>Paschim Vihar</span><span>Uttam Nagar</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/new-delhi/">Ambulance in New Delhi</a></h3>
          <div class="hp-chips">
            <span>AIIMS / Ansari Nagar</span><span>Chanakyapuri</span><span>Sarojini Nagar</span><span>INA</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3>All 13 districts of Delhi</h3>
          <div class="hp-chips">
            <a href="/ambulance/delhi/central-delhi/"><span>Central Delhi</span></a><a href="/ambulance/delhi/central-north-delhi/"><span>Central North Delhi</span></a><a href="/ambulance/delhi/east-delhi/"><span>East Delhi</span></a><a href="/ambulance/delhi/new-delhi/"><span>New Delhi</span></a><a href="/ambulance/delhi/north-delhi/"><span>North Delhi</span></a><a href="/ambulance/delhi/north-east-delhi/"><span>North East Delhi</span></a><a href="/ambulance/delhi/north-west-delhi/"><span>North West Delhi</span></a><a href="/ambulance/delhi/old-delhi/"><span>Old Delhi</span></a><a href="/ambulance/delhi/outer-north-delhi/"><span>Outer North Delhi</span></a><a href="/ambulance/delhi/south-delhi/"><span>South Delhi</span></a><a href="/ambulance/delhi/south-east-delhi/"><span>South East Delhi</span></a><a href="/ambulance/delhi/south-west-delhi/"><span>South West Delhi</span></a><a href="/ambulance/delhi/west-delhi/"><span>West Delhi</span></a>
          </div>
        </div>
        <div class="hp-city-card">
          <h3>Also serving Delhi NCR</h3>
          <div class="hp-chips">
            <a href="/ambulance/gurgaon/"><span>Gurgaon / Gurugram</span></a><a href="/ambulance/noida/"><span>Noida</span></a><a href="/ambulance/greater-noida/"><span>Greater Noida</span></a><a href="/ambulance/ghaziabad/"><span>Ghaziabad</span></a><a href="/ambulance/faridabad/"><span>Faridabad</span></a>
          </div>
        </div>
      </div>

      <div class="hp-areas-cta">
        <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-red-lg">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          Find an ambulance near me
        </a>
      </div>
    </div>
  </section>

  <section id="about" class="hp-sec-alt">
    <div class="hp-wrap hp-split">
      <div class="hp-pos-rel">
        <div class="hp-about-img">
          <img src="/assets/img/icu-ambulance.webp" alt="Inside an ambulance: stretcher, oxygen cylinders and seats for the crew" width="867" height="1300" loading="lazy">
        </div>
        <div class="hp-safety-card">
          <span class="hp-safety-ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6l-7-3Z"></path><path d="m9 12 2 2 4-4"></path></svg></span>
          <span class="hp-safety-txt">
            <span>Patient safety first</span>
            <span>Every transfer, every time</span>
          </span>
        </div>
      </div>

      <div>
        <span class="hp-eyebrow">Why Choose Us</span>
        <h2 class="hp-h2">Why families in Delhi choose NCR Ambulance</h2>
        <p class="hp-about-p">When a family is under stress, the details matter — a clean vehicle, working equipment, a trained attendant, and someone who picks up the phone.</p>

        <div class="hp-about-grid">
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg><span><strong>24/7 emergency availability</strong> — helpline answered day and night, including holidays</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg><span><strong>Fast response across Delhi</strong> — the nearest suitable ambulance is assigned, with a realistic ETA on the call</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#B45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"></path><path d="M17 7H9.5a2.5 2.5 0 0 0 0 5h5a2.5 2.5 0 0 1 0 5H7"></path></svg><span><strong>Fare quoted on call, confirmed before dispatch</strong> — no surprise charges after the trip</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6"></path></svg><span><strong>Trained medical staff</strong> — paramedics and attendants matched to the patient's condition</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path></svg><span><strong>Advanced medical equipment</strong> — ventilators, cardiac monitors, defibrillators, infusion pumps, oxygen</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path></svg><span><strong>GPS-enabled ambulances</strong> — dispatch assigns the nearest suitable vehicle</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V8l8-4 8 4v13"></path><path d="M12 8v4M10 10h4"></path></svg><span><strong>Hospital transfer support</strong> — coordination with the family and both hospital teams</span></div>
        </div>
      </div>
    </div>
  </section>

  <section id="faqs" class="hp-sec-alt">
    <div class="hp-wrap">
      <div class="hp-head-52">
        <span class="hp-eyebrow">FAQs</span>
        <h2 class="hp-h2">FAQs — ambulance service in Delhi</h2>
      </div>
      <div class="hp-faq-grid">
<?php foreach ($faqs as [$q, $a]): ?>
        <details data-faq>
          <summary><?= e($q) ?><svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p><?= e($a) ?></p>
        </details>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="contact" class="hp-sec-contact">
    <div class="hp-wrap">
      <div class="hp-contact-box">
        <h2 class="hp-contact-h2">Need an ambulance right now?</h2>
        <p class="hp-contact-p">Going home from a Delhi hospital, or an emergency in the city: our team is available 24/7 to arrange the right ambulance — fare confirmed before dispatch.</p>
        <div class="hp-contact-btns">
          <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-call-xl">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
            Call <?= e(PHONE_DISPLAY) ?>
          </a>
          <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener" class="hp-btn-wa-xl">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
            WhatsApp Us
          </a>
        </div>
        <p class="hp-contact-hours">Available 24 hours · 7 days a week</p>
        <p class="hp-form-note"><?= e(BRAND) ?>, <?= e(BUSINESS_ADDRESS) ?> · <?= e(PHONE_DISPLAY) ?> · Open 24 hours</p>
      </div>
    </div>
  </section>
</main>

<?php $AREAS = loc_areas_for_state('delhi');  // footer: link the Delhi service pages this hub links to ?>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/../../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../../footer.php'; ?>
