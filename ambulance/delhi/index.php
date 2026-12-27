<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/partials.php';
$static_page = true;  // plain server HTML: one H1 in the source, no runtime to wait for
$page_title = 'Ambulance Service in Delhi | 24/7 ICU, BLS & Cardiac Ambulance – NCR Ambulance';
$page_desc = '24/7 ambulance service in Delhi — ICU, ALS, BLS, cardiac and neonatal ambulances with trained paramedics, GPS-tracked dispatch and fare quoted on call, confirmed before dispatch. Call ' . PHONE_DISPLAY . '.';
$page_og_title = '24/7 Ambulance Service in Delhi – NCR Ambulance';
$page_og_desc = 'ICU, ALS, BLS, cardiac and neonatal ambulances across Delhi, day and night. Fare quoted on call, confirmed before dispatch. Call ' . PHONE_DISPLAY . '.';
$page_keywords = 'ambulance service in Delhi, 24/7 ambulance service in Delhi, ICU ambulance in Delhi, emergency ambulance in Delhi, cardiac ambulance in Delhi, BLS ALS ambulance Delhi, ambulance near me Delhi';
$page_tagline = 'Ambulance Service · Delhi';
$page_canonical = '/ambulance/delhi/';
$mob_book_href = '#book';
$wa_text = 'I need an ambulance in Delhi.';

// Visible FAQs and the FAQPage schema both come from this list, so they always match.
$faqs = [
    ['How much does an ambulance cost in Delhi?', 'Fare depends on the ambulance type (BLS, ALS, ICU/ventilator, cardiac or neonatal), distance, and the staff and equipment needed. Call ' . PHONE_DISPLAY . ' with the pickup location, drop hospital and patient\'s condition — dispatch quotes the exact fare on the call and confirms it before the ambulance moves. No hidden charges are added after the trip.'],
    ['Is ambulance service available 24/7 in Delhi?', 'Yes. Our helpline ' . PHONE_DISPLAY . ' is answered 24 hours a day, 7 days a week, including holidays, across Delhi and the NCR cities we serve.'],
    ['How quickly can an ambulance reach me in Delhi?', 'It depends on your exact location, traffic and the ambulance type required. The dispatcher gives you a realistic ETA for your exact location on the call and assigns the nearest suitable ambulance.'],
    ['Which ambulance do I need — BLS, ALS or ICU?', 'BLS suits stable patients who need oxygen, a stretcher and an attendant. ALS adds cardiac monitoring and emergency medicines. ICU adds a ventilator, infusion pump and critical care team for unstable patients. Tell us the patient\'s condition and we will recommend the right type.'],
    ['Do you provide ICU and ventilator ambulance service in Delhi?', 'Yes. ICU ambulances carry ventilator support, a cardiac monitor and an infusion pump with a critical care team on board. Please mention the patient\'s condition when you call so the right vehicle and staff are assigned.'],
    ['Do you provide cardiac ambulance service?', 'Yes — ECG monitoring and defibrillator support throughout the transfer, for heart attack and cardiac patients.'],
    ['Do you provide neonatal ambulance service?', 'Yes. Neonatal ambulances are equipped with an incubator, infant monitoring, oxygen support and temperature control, with trained neonatal support staff.'],
    ['Can I book an ambulance for a planned transfer or discharge?', 'Yes. Patient transfer ambulances handle hospital discharge, dialysis visits, diagnostic appointments and home-to-hospital shifts. Book in advance on call or WhatsApp.'],
    ['Do you transfer patients from Delhi to Gurgaon, Noida or other cities?', 'Yes. We handle hospital-to-hospital and intercity transfers across Delhi NCR and long-distance routes beyond it, with a medical escort where required. Intercity fare is quoted in full on the call, before dispatch, based on distance and ambulance type.'],
    ['Do you provide mortuary / dead body ambulance service?', 'Yes. Freezer-box mortuary ambulances are available for respectful transport of the deceased within Delhi and to other cities. Fare is quoted on the call before dispatch.'],
    ['Can I book through WhatsApp?', 'Yes. Send pickup location, destination and the patient\'s condition on WhatsApp and our team will respond. For emergencies, please call ' . PHONE_DISPLAY . ' instead — calling is always faster.'],
    ['Is there a free government ambulance in Delhi?', 'Delhi\'s government CATS ambulance service (dial 102) is free, though availability and response time vary by area and demand. Families choose a private ambulance when they need a specific type (ICU, ventilator, neonatal), a confirmed arrival time, or a direct transfer to a chosen hospital.'],
];

p_crumbs([['Home', '/'], ['Locations', '/ambulance/'], ['Delhi', $page_canonical]], $_crumbs);
$page_schema = [
    $_crumbs,
    p_service_schema('Ambulance Service', 'Delhi', $page_canonical, ['South Delhi', 'Central Delhi', 'North Delhi', 'East Delhi', 'West Delhi', 'New Delhi'], $page_desc, [
        'Emergency Ambulance', 'ICU Ambulance', 'ALS Ambulance', 'BLS Ambulance', 'Cardiac Ambulance', 'Ventilator Ambulance',
        'Neonatal Ambulance', 'Patient Transfer Ambulance', 'Mortuary Ambulance', 'Hospital-to-Hospital Transfer',
        'Airport & Railway Station Ambulance Transfer', 'Intercity & Air Ambulance',
    ]),
    schema_faq_items($faqs),
];
include __DIR__ . '/../../header.php';
?>
<main class="hp-main">

  <section class="hp-hero">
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
          Fast, well-equipped ambulances across Delhi — ICU, ALS, BLS, cardiac and neonatal — with trained paramedics on board and fare quoted on call, confirmed before dispatch.
        </p>
        <p class="hp-sub">
          Emergency transfer, hospital admission, discharge or planned patient transport: one call to our dispatch desk and the nearest suitable ambulance is assigned to your case.
        </p>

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

        <div class="hp-trust">
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>24/7 available</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg>ETA confirmed on the call</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6"></path></svg>Trained paramedics</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path></svg>GPS-enabled ambulances</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>Fare quoted on call, confirmed before dispatch</span>
        </div>
      </div>

      <div class="hp-pos-rel">
        <div class="hp-hero-photo">
          <img id="hero-ambulance" src="/assets/img/hero_ambulance.webp" alt="Ambulance with emergency lights on, on a city road" width="1376" height="768" fetchpriority="high">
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

  <section id="book" class="hp-book">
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
                <span class="hp-label">Pickup Location</span>
                <input name="pickup" type="text" required placeholder="Address, area or hospital" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Drop Location / Hospital</span>
                <input name="drop" type="text" required placeholder="Hospital or destination" class="hp-input">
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
              <div class="hp-field">
                <span class="hp-label">Emergency or planned?</span>
                <div data-seg class="hp-seg">
                  <label class="hp-seg-opt">
                    <input type="radio" name="urgency" value="Emergency" checked>
                    <span class="hp-seg-lbl"><span class="hp-dot-red"></span>Emergency</span>
                  </label>
                  <label class="hp-seg-opt">
                    <input type="radio" name="urgency" value="Planned">
                    <span class="hp-seg-lbl"><span class="hp-dot-green"></span>Planned</span>
                  </label>
                </div>
              </div>
              <label class="hp-field-wide">
                <span class="hp-label">Additional Requirements <span class="hp-label-opt">(optional)</span></span>
                <textarea name="notes" rows="2" placeholder="Oxygen, ventilator, stretcher, floor number, attendant travelling…" class="hp-input hp-input-area"></textarea>
              </label>
            </div>

            <p class="rt-error" role="alert" hidden>Please fill in the patient name, mobile number, pickup and drop location.</p>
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

  <section id="fare" class="hp-sec-warm">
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
          <p>Keep ready: pickup location, drop hospital, and the patient's condition. Call <a href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a> or <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener">WhatsApp the details</a> and dispatch will confirm the ambulance type, fare and realistic arrival time together.</p>
        </div>
        <div class="hp-step-card">
          <h3>Not sure which ambulance you need?</h3>
          <p>Tell us the patient's condition and we will recommend the right type — you will not be sold a bigger ambulance than the patient needs.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="services" class="hp-sec-alt">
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
          <a href="#transfer">How hospital transfers work<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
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

  <section id="types" class="hp-sec">
    <div class="hp-wrap">
      <div class="hp-head-60">
        <span class="hp-eyebrow">Ambulance Types</span>
        <h2 class="hp-h2">Choose the right ambulance for your patient</h2>
        <p class="hp-sec-desc">Not sure? Tell us the patient's condition on the call and our team will advise you.</p>
      </div>

      <div class="hp-types-grid">
        <div class="hp-type-card">
          <div class="type-photo"><img src="/assets/img/bls-ambulance.webp" alt="BLS ambulance with stretcher and oxygen" loading="lazy"></div>
          <div class="hp-type-head">
            <h3>BLS Ambulance</h3>
            <span class="hp-badge hp-badge--green">Stable</span>
          </div>
          <p class="hp-type-desc">For stable patients and basic medical transportation.</p>
          <ul class="hp-type-list">
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Basic life support</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Stretcher</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Oxygen</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>First-aid equipment</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Trained attendant</li>
          </ul>
        </div>
        <div class="hp-type-card">
          <div class="type-photo"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an ALS ambulance" loading="lazy"></div>
          <div class="hp-type-head">
            <h3>ALS Ambulance</h3>
            <span class="hp-badge hp-badge--purple">Advanced</span>
          </div>
          <p class="hp-type-desc">For patients who need close monitoring.</p>
          <ul class="hp-type-list">
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Advanced life support</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Cardiac monitoring</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Oxygen support</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Emergency medicines</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Trained medical staff</li>
          </ul>
        </div>
        <div class="hp-type-card is-featured">
          <span class="hp-type-pop">Most requested</span>
          <div class="type-photo"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with monitoring equipment" loading="lazy"></div>
          <div class="hp-type-head">
            <h3>ICU Ambulance</h3>
            <span class="hp-badge hp-badge--red">Critical</span>
          </div>
          <p class="hp-type-desc">For critically ill patients needing continuous monitoring.</p>
          <ul class="hp-type-list">
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>ICU-level equipment</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Ventilator support</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Cardiac monitor</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Infusion pump</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Critical care medical team</li>
          </ul>
        </div>
        <div class="hp-type-card">
          <div class="type-photo"><img src="/assets/img/neonatal-ambulance.webp" alt="Newborn baby in a neonatal incubator" loading="lazy"></div>
          <div class="hp-type-head">
            <h3>Neonatal Ambulance</h3>
            <span class="hp-badge hp-badge--coral">Newborn</span>
          </div>
          <p class="hp-type-desc">For newborn and infant transportation.</p>
          <ul class="hp-type-list">
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Neonatal incubator</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Infant monitoring</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Oxygen support</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Temperature control</li>
            <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Trained neonatal support</li>
          </ul>
        </div>
      </div>

      <div class="hp-types-cta">
        <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-purple-lg">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg>
          Find My Ambulance
        </a>
        <span class="hp-types-note">Our team will recommend the right type based on the patient's condition.</span>
      </div>
    </div>
  </section>

  <section id="about" class="hp-sec-alt">
    <div class="hp-wrap hp-split">
      <div class="hp-pos-rel">
        <div class="hp-about-img">
          <img src="/assets/img/why_choose_ambulance.webp" alt="Ambulance crew with a stretcher and medical equipment beside an open ambulance" loading="lazy">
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

  <section id="areas" class="hp-sec">
    <div class="hp-wrap">
      <div class="hp-head-58">
        <span class="hp-eyebrow">Areas We Serve</span>
        <h2 class="hp-h2">Ambulance service across Delhi — areas we cover</h2>
        <p class="hp-sec-desc">Our dispatch network covers all major Delhi zones. Ambulances are assigned by pickup location, so the nearest suitable vehicle is sent — not the next in a central queue.</p>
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

  <section class="hp-sec-warm">
    <div class="hp-wrap">
      <div class="hp-head-52-lg">
        <span class="hp-eyebrow">Booking Steps</span>
        <h2 class="hp-h2-ink">How it works — four steps from your call to the hospital</h2>
      </div>

      <div class="hp-steps-grid">
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--red">01</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Call or WhatsApp</h3>
          <p>Contact our emergency team on the 24×7 helpline: <a href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a>.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--purple">02</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Share location and condition</h3>
          <p>Pickup point, destination hospital, and the patient's condition, so we send the right ambulance type.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--purple">03</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Ambulance dispatched</h3>
          <p>The nearest suitable ambulance is assigned; fare and realistic ETA are confirmed on the call.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--green">04</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>
          </div>
          <h3>Patient transport</h3>
          <p>The patient is transported safely, with equipment and staff matched to their condition, and handover coordinated with the receiving hospital.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="transfer" class="hp-sec-alt">
    <div class="hp-wrap hp-split">
      <div>
        <span class="hp-eyebrow">Hospital Transfer Services</span>
        <h2 class="hp-h2-ink">Hospital transfer &amp; medical transportation</h2>
        <p class="hp-xfer-p">We coordinate with the family and the hospital team so the patient moves once, safely, with the right equipment on board:</p>
        <ul class="hp-xfer-list">
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Hospital admission support</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Hospital-to-hospital transfer, including ICU and emergency department transfers</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Diagnostic centre transportation</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Airport and railway station medical transfer</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Long-distance and intercity patient transportation with medical escort</li>
        </ul>
        <div class="hp-xfer-actions">
          <a href="#book" class="hp-btn-purple">Book a Transfer</a>
          <a href="tel:<?= PHONE_TEL ?>" class="hp-btn-line">Discuss the case</a>
        </div>
      </div>
      <div class="hp-xfer-img">
        <img src="/assets/img/hospital_transfer.webp" alt="Hospital Transfer &amp; Medical Transportation" loading="lazy">
      </div>
    </div>
  </section>

  <section class="hp-sec">
    <div class="hp-wrap">
      <div class="hp-head-54">
        <span class="hp-eyebrow">Ambulance Equipment</span>
        <h2 class="hp-h2-ink">What our ambulances carry</h2>
        <p class="hp-equip-desc">Equipment varies by ambulance type — tell us the patient's condition and we will confirm exactly what will be on board.</p>
      </div>
      <div class="hp-equip-banner"><img src="/assets/img/defibrillator.webp" alt="Paramedic holding defibrillator paddles, carried in ALS and cardiac ambulances" loading="lazy"></div>
      <div class="hp-equip-grid">
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h9a3 3 0 1 0-3-3"></path><path d="M4 12h13a3 3 0 1 1-3 3"></path><path d="M4 16h6"></path></svg><span>Ventilator</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="6" width="8" height="15" rx="4"></rect><path d="M10 6V4h4v2"></path><path d="M12 11v4M10 13h4"></path></svg><span>Oxygen cylinder</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path><path d="M9 21h6M12 17v4"></path></svg><span>Cardiac monitor</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"></path></svg><span>Defibrillator</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="3" width="9" height="11" rx="2"></rect><path d="M10.5 14v7M8 21h5"></path><path d="M9 7h3M10.5 5.5v3"></path></svg><span>Infusion pump</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="9" width="12" height="11" rx="3"></rect><path d="M16 13h2.5a2 2 0 0 1 0 4H16"></path><path d="M8 9V6a2 2 0 0 1 4 0"></path></svg><span>Suction machine</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18V7"></path><path d="M3 12h11a5 5 0 0 1 5 5v1"></path><circle cx="8" cy="9" r="1.6"></circle></svg><span>Stretcher</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="18" r="3.5"></circle><path d="M14 7h-3v5h5l2.2 6"></path><circle cx="13" cy="3.6" r="1.6"></circle></svg><span>Wheelchair</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="9" width="19" height="6" rx="3" transform="rotate(-45 12 12)"></rect><path d="m9 9 6 6"></path></svg><span>Emergency medicines</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="3"></rect><path d="M9 7V5h6v2"></path><path d="M12 11v5M9.5 13.5h5"></path></svg><span>First-aid equipment</span></div>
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
        <p class="hp-contact-p">Our emergency team is available 24/7 to arrange the right ambulance for your patient's needs — fare confirmed before dispatch.</p>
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
