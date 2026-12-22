<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';
require_once __DIR__ . '/inc/locations.php';
// Home page targets "Ambulance Service in India" + "Private Ambulance Service in India" (all-India roll-out, Dec 2026).
$page_title = '24/7 Private Ambulance Service in India | Call 7317564794';
$page_desc = 'Need a private ambulance in India? Call or WhatsApp 7317564794, 24/7, to book an emergency, ICU, ventilator, cardiac or air ambulance in your state or district.';
$page_canonical = '/';
$page_tagline = 'Ambulance Service · All India';
$page_keywords = 'Ambulance Service in India, Private Ambulance Service in India, 24/7 Ambulance India, ICU Ambulance India, Air Ambulance India, Ambulance Number ' . PHONE_NUMBER;
$_byRegion = loc_published_by_region();
$page_schema = array_values(array_filter([
    p_service_schema('Private Ambulance Service', 'India', '/', array_map(fn($s) => $s['name'], array_merge(...array_values($_byRegion))), $page_desc),
    schema_faq_items(schema_extract_faqs_from_file(__FILE__)),
]));
include __DIR__ . '/header.php';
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
          Helpline open now · 24×7
        </span>

        <h1 class="hp-h1">
          24/7 Private Ambulance Service in <span class="hp-underline-wrap">India<img src="/assets/scribble-underline.svg" alt="" aria-hidden="true" class="hp-underline-img"></span>
        </h1>

        <p class="hp-lead">
          One helpline to book emergency, ICU, ventilator, cardiac and air ambulances in every state of India, from Delhi NCR to Kerala and Assam.
        </p>
        <p class="hp-sub">
          Get immediate ambulance assistance for emergency transfers, hospital admissions, patient transportation and critical care support — available 24 hours a day, 7 days a week.
        </p>

        <div class="hp-hero-ctas">
          <a href="{{ telHref }}" class="hp-btn-call-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
            Call Ambulance Now
          </a>
          <a href="{{ waHref }}" target="_blank" rel="noopener" class="hp-btn-wa-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path><path d="M8.8 8.6c.3-.7 1.4-.6 1.7 0l.5 1.1-.7.9c.5 1 1.2 1.7 2.2 2.2l.9-.7 1.1.5c.6.3.7 1.4 0 1.7-1.4.6-3.4-.3-4.6-1.5S8.2 10 8.8 8.6Z"></path></svg>
            WhatsApp Us
          </a>
          <a href="/#book" class="hp-btn-link">
            Book an Ambulance
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg>
          </a>
        </div>

        <div class="hp-trust">
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>24/7 Available</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg>Quick Response</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6"></path></svg>Trained Staff</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path></svg>GPS-Enabled</span>
          <span class="hp-trust-pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>Multiple Ambulance Types</span>
        </div>
      </div>

      <div class="hp-pos-rel">
        <div class="hp-hero-photo">
          <img id="hero-ambulance" src="/assets/img/hero_ambulance.webp" alt="Private ambulance service in India">
        </div>
        <span class="hp-hero-status">
          <span class="hp-hero-status-dot"></span>Dispatch desk online
        </span>
        <div class="hp-hero-card">
          <p class="hp-hero-card-eyebrow">Need an ambulance now?</p>
          <p class="hp-hero-card-sub">Call our emergency helpline</p>
          <p class="hp-hero-card-num">{{ phone }}</p>
          <a href="{{ telHref }}" class="hp-hero-card-btn">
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
            <p class="hp-book-sub">Share a few details and our team will call you back. In an emergency, please call directly — it is always the fastest route.</p>
          </div>
          <span class="hp-book-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
            Requests answered 24×7
          </span>
        </div>

        <sc-if value="{{ notSent }}" hint-placeholder-val="{{ true }}">
          <form onSubmit="{{ submitBooking }}" class="hp-form">
            <div class="hp-form-row">
              <label class="hp-field">
                <span class="hp-label">Patient Name</span>
                <input name="name" type="text" required placeholder="Full name" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Mobile Number</span>
                <input name="mobile" type="tel" required placeholder="+91 7317564794" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Pickup Location</span>
                <input name="pickup" type="text" required placeholder="Address, area or hospital" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Drop Location</span>
                <input name="drop" type="text" placeholder="Hospital or destination" class="hp-input">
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
                  <option>Patient Transfer Ambulance</option>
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
                    <input type="radio" name="urgency" value="Non-emergency">
                    <span class="hp-seg-lbl"><span class="hp-dot-green"></span>Non-emergency</span>
                  </label>
                </div>
              </div>
              <label class="hp-field-wide">
                <span class="hp-label">Additional Requirements <span class="hp-label-opt">(optional)</span></span>
                <textarea name="notes" rows="2" placeholder="Oxygen, ventilator, stretcher, floor number, attendant travelling…" class="hp-input hp-input-area"></textarea>
              </label>
            </div>

            <div class="hp-form-actions">
              <button type="submit" class="hp-submit">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>
                Request Ambulance
              </button>
              <a href="{{ telHref }}" class="hp-form-call">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
                Call Now
              </a>
              <a href="{{ waHref }}" target="_blank" rel="noopener" class="hp-form-wa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
                WhatsApp Booking
              </a>
            </div>
            <p class="hp-form-note">Your details are used only to arrange this ambulance request. <span>[Demo form — connect to your CRM or WhatsApp API]</span></p>
          </form>
        </sc-if>

        <sc-if value="{{ sent }}" hint-placeholder-val="{{ false }}">
          <div class="hp-sent">
            <span class="hp-sent-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>
            </span>
            <div class="hp-sent-body">
              <h3>Request received</h3>
              <p>Our dispatch team will call you back on the number you shared. If this is an emergency, please call the helpline now — it is always faster.</p>
            </div>
            <div class="hp-sent-actions">
              <a href="{{ telHref }}" class="hp-sent-call">Call {{ phone }}</a>
              <button type="button" onClick="{{ resetBooking }}" class="hp-sent-reset">New request</button>
            </div>
          </div>
        </sc-if>
      </div>
    </div>
  </section>

  <section class="hp-sec-strip">
    <div class="hp-wrap">
      <div data-reveal class="hp-strip-grid">
        <div class="hp-strip-card is-emergency">
          <span class="hp-strip-ico hp-strip-ico--red"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-6 4 12 2-6h6"></path></svg></span>
          <h3>Emergency Ambulance</h3>
          <p>Immediate ambulance assistance for urgent medical situations.</p>
          <a href="{{ telHref }}" class="hp-strip-btn-red">Call Now</a>
        </div>
        <div class="hp-strip-card">
          <span class="hp-strip-ico hp-strip-ico--purple"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V8l8-4 8 4v13"></path><path d="M9 21v-5h6v5"></path><path d="M12 8v4M10 10h4"></path></svg></span>
          <h3>Hospital Transfer</h3>
          <p>Safe patient transportation between hospitals.</p>
          <a href="/#book" class="hp-strip-btn-line">Book Transfer</a>
        </div>
        <div class="hp-strip-card">
          <span class="hp-strip-ico hp-strip-ico--green"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18V7"></path><path d="M3 12h11a5 5 0 0 1 5 5v1"></path><circle cx="8" cy="9" r="1.6"></circle></svg></span>
          <h3>Patient Transportation</h3>
          <p>Comfortable transportation for non-emergency patients.</p>
          <a href="/#book" class="hp-strip-btn-line">Book Ambulance</a>
        </div>
        <div class="hp-strip-card">
          <span class="hp-strip-ico hp-strip-ico--gold"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path><path d="M9 21h6M12 17v4"></path></svg></span>
          <h3>ICU / Critical Care</h3>
          <p>Advanced life-support ambulance for critical patients.</p>
          <a href="/#book" class="hp-strip-btn-line">Request ICU Ambulance</a>
        </div>
      </div>
    </div>
  </section>

  <section id="services" class="hp-sec-alt">
    <div class="hp-wrap">
      <div data-reveal class="hp-svc-head">
        <div class="hp-head-56">
          <span class="hp-eyebrow">Ambulance Services</span>
          <h2 class="hp-h2">Complete Ambulance Services Across India</h2>
          <p class="hp-sec-desc">From a basic patient shift to a ventilator-equipped critical care transfer — one helpline, the right ambulance dispatched for the patient's condition.</p>
        </div>
        <a href="{{ telHref }}" class="hp-btn-talk">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
          Talk to dispatch
        </a>
      </div>

      <div data-reveal class="hp-svc-grid">
        <div class="hp-svc-card hover-red">
          <span class="hp-svc-ico hp-svc-ico--red"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg></span>
          <h3>Emergency Ambulance</h3>
          <p>Rapid dispatch for accidents, cardiac events and sudden medical emergencies.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path><path d="M9 21h6M12 17v4"></path></svg></span>
          <h3>ICU Ambulance</h3>
          <p>ICU-level equipment and a critical care team for unstable patients.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-6 4 12 2-6h6"></path></svg></span>
          <h3>ALS Ambulance</h3>
          <p>Advanced life support with cardiac monitoring and emergency medicines.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6l-7-3Z"></path><path d="M12 9v6M9 12h6"></path></svg></span>
          <h3>BLS Ambulance</h3>
          <p>Basic life support with oxygen, stretcher and a trained attendant.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card hover-red">
          <span class="hp-svc-ico hp-svc-ico--red"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 8.5a4.6 4.6 0 0 0-8.5-2.4 4.6 4.6 0 0 0-8.5 2.4c0 4.6 8.5 10 8.5 10s8.5-5.4 8.5-10Z"></path><path d="M3.6 12h3.2l1.4-2.6 2 4.6 1.3-2.4h3"></path></svg></span>
          <h3>Cardiac Ambulance</h3>
          <p>Cardiac monitoring and defibrillator support throughout the transfer.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h9a3 3 0 1 0-3-3"></path><path d="M4 12h13a3 3 0 1 1-3 3"></path><path d="M4 16h6"></path></svg></span>
          <h3>Ventilator Ambulance</h3>
          <p>Ventilator-equipped transport with trained medical staff on board.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--coral"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="12" rx="4"></rect><path d="M8 7V5h8v2"></path><path d="M12 11v4M10 13h4"></path></svg></span>
          <h3>Neonatal Ambulance</h3>
          <p>Incubator-equipped transport for newborns and infants.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18V7"></path><path d="M3 12h11a5 5 0 0 1 5 5v1"></path><circle cx="8" cy="9" r="1.6"></circle></svg></span>
          <h3>Patient Transfer Ambulance</h3>
          <p>Comfortable, planned transport for stable and recovering patients.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--ink"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="11" rx="3"></rect><path d="M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"></path><path d="M12 11.5v4"></path></svg></span>
          <h3>Mortuary Ambulance</h3>
          <p>Respectful freezer-box transport, handled with dignity and care.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12 3 20l4-8-4-8 18 8Z"></path></svg></span>
          <h3>Airport Ambulance Transfer</h3>
          <p>Coordinated pickup and drop for air-ambulance and flight connections.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--gold"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path></svg></span>
          <h3>Intercity Ambulance</h3>
          <p>Long-distance transfers beyond NCR with a medical escort on board.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V8l8-4 8 4v13"></path><path d="M9 21v-5h6v5"></path><path d="M12 8v4M10 10h4"></path></svg></span>
          <h3>Hospital-to-Hospital Transfer</h3>
          <p>Planned shifting between hospitals anywhere across Delhi NCR.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--ink"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="13" rx="3"></rect><path d="M5 10h14"></path><circle cx="9" cy="13" r="1"></circle><circle cx="15" cy="13" r="1"></circle><path d="m7 20 2-3M17 20l-2-3"></path></svg></span>
          <h3>Railway Station Ambulance</h3>
          <p>Platform pickup and drop coordinated with the patient's train timing.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card">
          <span class="hp-svc-ico hp-svc-ico--green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6M17.5 19a6 6 0 0 0-2-4.4"></path></svg></span>
          <h3>Medical Escort Services</h3>
          <p>Trained medical staff accompanying the patient throughout the journey.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
        <div class="hp-svc-card hover-gold">
          <span class="hp-svc-ico hp-svc-ico--amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"></path></svg></span>
          <h3>Air Ambulance</h3>
          <p>Bed-to-bed medical flights for long-distance critical transfers, with ground ambulances at both ends.</p>
          <a href="/#book">Book Now<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"></path></svg></a>
        </div>
      </div>
    </div>
  </section>

  <section id="types" class="hp-sec">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-60">
        <span class="hp-eyebrow">Ambulance Types</span>
        <h2 class="hp-h2">Choose the Right Ambulance for Your Patient</h2>
        <p class="hp-sec-desc">Not sure which one you need? Tell us the patient's condition on the call and our team will advise you.</p>
      </div>

      <div data-reveal class="hp-types-grid">
        <div class="hp-type-card">
          <div class="type-photo"><img src="/assets/img/bls-ambulance.webp" alt="BLS ambulance with stretcher and oxygen" loading="lazy"></div>
          <div class="hp-type-head">
            <h3>BLS Ambulance</h3>
            <span class="hp-badge hp-badge--green">Stable</span>
          </div>
          <p class="hp-type-desc">Suitable for stable patients and basic medical transportation.</p>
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
          <p class="hp-type-desc">For patients requiring advanced medical support.</p>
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

      <div data-reveal class="hp-types-cta">
        <a href="{{ telHref }}" class="hp-btn-purple-lg">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg>
          Find My Ambulance
        </a>
        <span class="hp-types-note">Our team will recommend the right type based on the patient's condition.</span>
      </div>
    </div>
  </section>
  <section id="about" class="hp-sec-alt">
    <div class="hp-wrap hp-split">
      <div data-reveal class="hp-pos-rel">
        <div class="hp-about-img">
          <img src="/assets/img/why_choose_ambulance.webp" alt="Why Choose Our Ambulance Service" loading="lazy">
        </div>
        <div class="hp-safety-card">
          <span class="hp-safety-ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6l-7-3Z"></path><path d="m9 12 2 2 4-4"></path></svg></span>
          <span class="hp-safety-txt">
            <span>Patient safety first</span>
            <span>Every transfer, every time</span>
          </span>
        </div>
      </div>

      <div data-reveal>
        <span class="hp-eyebrow">Why Choose Us</span>
        <h2 class="hp-h2">Why Choose Our Ambulance Service?</h2>
        <p class="hp-about-p">When a family is under stress, the details matter — a clean vehicle, working equipment, a trained attendant, and someone who picks up the phone.</p>

        <div class="hp-about-grid">
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg><span>24/7 emergency availability</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17a8 8 0 1 1 16 0"></path><path d="m12 15 4-4"></path></svg><span>Fast response across Delhi NCR</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg><span>Well-maintained ambulances</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"></circle><path d="M3 19a6 6 0 0 1 12 0"></path><path d="M16 6a3 3 0 0 1 0 6"></path></svg><span>Trained medical staff</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path></svg><span>Advanced medical equipment</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path></svg><span>GPS-enabled ambulances</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#B45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"></path><path d="M17 7H9.5a2.5 2.5 0 0 0 0 5h5a2.5 2.5 0 0 1 0 5H7"></path></svg><span>Transparent pricing</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V8l8-4 8 4v13"></path><path d="M12 8v4M10 10h4"></path></svg><span>Hospital transfer support</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6l-7-3Z"></path><path d="m9 12 2 2 4-4"></path></svg><span>Patient safety focused</span></div>
          <div class="hp-about-pill"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15v-3a8 8 0 0 1 16 0v3"></path><rect x="2.5" y="14" width="4" height="6" rx="2"></rect><rect x="17.5" y="14" width="4" height="6" rx="2"></rect></svg><span>Experienced emergency team</span></div>
        </div>
      </div>
    </div>
  </section>

  <section id="areas" class="hp-sec">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-58">
        <span class="hp-eyebrow">Areas We Serve</span>
        <h2 class="hp-h2">Ambulance Service Across Delhi NCR</h2>
        <p class="hp-sec-desc">Delhi, Gurgaon, Noida, Ghaziabad, Faridabad and Greater Noida — one number for the whole region.</p>
      </div>

      <div data-reveal class="hp-map">
        <div class="hp-map-grid"></div>
        <div class="hp-map-glow"></div>
        <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" class="hp-map-svg">
          <line x1="48" y1="42" x2="26" y2="70" stroke="#DDD6FE" stroke-width="0.5" stroke-dasharray="2 2"></line>
          <line x1="48" y1="42" x2="70" y2="62" stroke="#DDD6FE" stroke-width="0.5" stroke-dasharray="2 2"></line>
          <line x1="48" y1="42" x2="72" y2="24" stroke="#DDD6FE" stroke-width="0.5" stroke-dasharray="2 2"></line>
          <line x1="48" y1="42" x2="50" y2="82" stroke="#DDD6FE" stroke-width="0.5" stroke-dasharray="2 2"></line>
          <line x1="70" y1="62" x2="84" y2="76" stroke="#DDD6FE" stroke-width="0.5" stroke-dasharray="2 2"></line>
        </svg>
        <span class="hp-pin-hub"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>Delhi</span>
        <span class="hp-pin is-ggn">Gurgaon</span>
        <span class="hp-pin is-noida">Noida</span>
        <span class="hp-pin is-gzb">Ghaziabad</span>
        <span class="hp-pin is-fbd">Faridabad</span>
        <span class="hp-pin is-gn">Greater Noida</span>
        <span class="hp-map-note">Stylised coverage map — not to scale</span>
      </div>

      <div data-reveal class="hp-cities-grid">
        <div class="hp-city-card">
          <h3><a href="/ambulance/delhi/">Delhi</a></h3>
          <div class="hp-chips">
            <span>South Delhi</span><span>North Delhi</span><span>East Delhi</span><span>West Delhi</span><span>Central Delhi</span><a href="/ambulance/delhi/dwarka/"><span>Dwarka</span></a><span>Rohini</span><span>Saket</span><span>Vasant Kunj</span><span>Janakpuri</span><span>Lajpat Nagar</span><span>Karol Bagh</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/gurgaon/">Gurgaon / Gurugram</a></h3>
          <div class="hp-chips">
            <span>DLF</span><span>Cyber City</span><span>Golf Course Road</span><span>Sohna Road</span><span>Manesar</span><span>Sector 14</span><span>Sector 29</span><span>Sector 56</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/noida/">Noida</a></h3>
          <div class="hp-chips">
            <span>Sector 18</span><span>Sector 62</span><span>Sector 15</span><span>Sector 16</span><span>Sector 27</span><a href="/ambulance/greater-noida/"><span>Greater Noida</span></a>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/ghaziabad/">Ghaziabad</a></h3>
          <div class="hp-chips">
            <span>Indirapuram</span><span>Vaishali</span><span>Vasundhara</span><span>Crossings Republik</span><span>Raj Nagar</span>
          </div>
        </div>
        <div class="hp-city-card">
          <h3><a href="/ambulance/faridabad/">Faridabad</a></h3>
          <div class="hp-chips">
            <span>Sector 15</span><span>Sector 16</span><span>NIT</span><span>Greater Faridabad</span>
          </div>
        </div>
      </div>

      <div data-reveal class="hp-areas-cta">
        <a href="{{ telHref }}" class="hp-btn-red-lg">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          Find Ambulance Near Me
        </a>
      </div>
    </div>
  </section>

  <section id="india" class="hp-sec-alt">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-58">
        <span class="hp-eyebrow">All India</span>
        <h2 class="hp-h2">Ambulance Service in India: every state and district</h2>
        <p class="hp-sec-desc">Choose your state to find district pages, referral hospitals and the ambulance types available there. Every state hub lists all of its districts.</p>
      </div>
      <div data-reveal class="hp-cities-grid">
<?php foreach ($_byRegion as $_region => $_states): ?>
        <div class="hp-city-card">
          <h3><?= e($_region) ?></h3>
          <div class="hp-chips">
            <?php foreach ($_states as $_s): ?><a href="<?= e(url_state($_s)) ?>"><span><?= e($_s['name']) ?></span></a><?php endforeach; ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
      <p class="hp-sec-desc"><a href="/ambulance/" class="hp-btn-link">See all ambulance service locations in India</a></p>
    </div>
  </section>

  <section class="hp-sec-warm">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-52-lg">
        <span class="hp-eyebrow">How It Works</span>
        <h2 class="hp-h2-ink">Four steps from your call to the hospital</h2>
        <p class="hp-sec-desc">No forms to fight with, no waiting for a callback to begin. One call starts the dispatch.</p>
      </div>

      <div data-reveal class="hp-steps-grid">
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--red">01</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Call or WhatsApp</h3>
          <p>Contact our emergency team on the 24×7 helpline.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--purple">02</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Share Location</h3>
          <p>Tell us your pickup point and the destination hospital.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--purple">03</span>
            <span class="hp-step-line"></span>
          </div>
          <h3>Ambulance Dispatched</h3>
          <p>The nearest suitable ambulance is assigned to your case.</p>
        </div>
        <div class="hp-step-card">
          <div class="hp-step-top">
            <span class="hp-step-num hp-step-num--green">04</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>
          </div>
          <h3>Patient Transport</h3>
          <p>The patient is transported safely to the destination.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="hp-sec-band">
    <div class="hp-wrap">
      <div data-reveal class="hp-band">
        <div aria-hidden="true" class="hp-band-glow-1"></div>
        <div aria-hidden="true" class="hp-band-glow-2"></div>
        <div class="hp-band-grid">
          <div>
            <span class="hp-band-live">
              <span class="hp-band-live-dot"></span>Emergency desk
            </span>
            <h2>Need an Ambulance Right Now?</h2>
            <p class="hp-band-desc">Our emergency team is available 24/7 to help arrange the right ambulance for your patient's needs.</p>
            <p class="hp-band-tag">Available 24 hours · 7 days a week</p>
          </div>
          <div class="hp-band-ctas">
            <a href="{{ telHref }}" class="hp-band-call">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
              Call Ambulance Now
            </a>
            <a href="{{ waHref }}" target="_blank" rel="noopener" class="hp-band-wa">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
              WhatsApp Us
            </a>
            <p class="hp-band-num">{{ phone }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="hp-sec-alt">
    <div class="hp-wrap hp-split">
      <div data-reveal>
        <span class="hp-eyebrow">Hospital Transfer Services</span>
        <h2 class="hp-h2-ink">Hospital Transfer &amp; Medical Transportation</h2>
        <p class="hp-xfer-p">We coordinate with the family and the hospital team so the patient moves once, safely, with the right equipment on board.</p>
        <ul class="hp-xfer-list">
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Hospital admission support</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Hospital-to-hospital transfer</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>ICU transfer with critical care support</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Emergency department transfer</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Diagnostic centre transportation</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Airport medical transfer</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4 10-10"></path></svg>Long-distance patient transportation</li>
        </ul>
        <div class="hp-xfer-actions">
          <a href="/#book" class="hp-btn-purple">Book a Transfer</a>
          <a href="{{ telHref }}" class="hp-btn-line">Discuss the case</a>
        </div>
      </div>
      <div data-reveal class="hp-xfer-img">
        <img src="/assets/img/hospital_transfer.webp" alt="Hospital Transfer &amp; Medical Transportation" loading="lazy">
      </div>
    </div>
  </section>

  <section class="hp-sec">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-54">
        <span class="hp-eyebrow">Ambulance Equipment</span>
        <h2 class="hp-h2-ink">What a well-equipped ambulance carries</h2>
        <p class="hp-equip-desc">Equipment varies by ambulance type — tell us the patient's condition and we will confirm exactly what will be on board.</p>
      </div>
      <div data-reveal class="hp-equip-banner"><img src="/assets/img/defibrillator.webp" alt="Paramedic holding defibrillator paddles, carried in ALS and cardiac ambulances" loading="lazy"></div>
      <div data-reveal class="hp-equip-grid">
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h9a3 3 0 1 0-3-3"></path><path d="M4 12h13a3 3 0 1 1-3 3"></path><path d="M4 16h6"></path></svg><span>Ventilator</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="6" width="8" height="15" rx="4"></rect><path d="M10 6V4h4v2"></path><path d="M12 11v4M10 13h4"></path></svg><span>Oxygen Cylinder</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="3"></rect><path d="M6 11h2.5l1.5-3 2 6 1.5-3H18"></path><path d="M9 21h6M12 17v4"></path></svg><span>Cardiac Monitor</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"></path></svg><span>Defibrillator</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="3" width="9" height="11" rx="2"></rect><path d="M10.5 14v7M8 21h5"></path><path d="M9 7h3M10.5 5.5v3"></path></svg><span>Infusion Pump</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="9" width="12" height="11" rx="3"></rect><path d="M16 13h2.5a2 2 0 0 1 0 4H16"></path><path d="M8 9V6a2 2 0 0 1 4 0"></path></svg><span>Suction Machine</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18V7"></path><path d="M3 12h11a5 5 0 0 1 5 5v1"></path><circle cx="8" cy="9" r="1.6"></circle></svg><span>Stretcher</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="18" r="3.5"></circle><path d="M14 7h-3v5h5l2.2 6"></path><circle cx="13" cy="3.6" r="1.6"></circle></svg><span>Wheelchair</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="9" width="19" height="6" rx="3" transform="rotate(-45 12 12)"></rect><path d="m9 9 6 6"></path></svg><span>Emergency Medicines</span></div>
        <div class="hp-equip-card"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="3"></rect><path d="M9 7V5h6v2"></path><path d="M12 11v5M9.5 13.5h5"></path></svg><span>First Aid Equipment</span></div>
      </div>
    </div>
  </section>

  <sc-if value="{{ showTestimonials }}" hint-placeholder-val="{{ true }}">
  <section class="hp-sec-alt">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-52">
        <span class="hp-eyebrow">Testimonials</span>
        <h2 class="hp-h2-ink">What Our Patients &amp; Families Say</h2>
        <p class="hp-testi-note">[PLACEHOLDER — replace with real, verifiable reviews before publishing. Toggle this section off in Tweaks until then.]</p>
      </div>
      <div data-reveal class="hp-testi-grid">
        <figure class="hp-testi-card">
          <div aria-label="5 out of 5" class="hp-stars"><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg></div>
          <blockquote>"Very quick response and the ambulance was properly equipped. The team was professional and helpful throughout the hospital transfer."</blockquote>
          <figcaption>— Patient family member <span class="hp-label-opt">· Saket, Delhi</span></figcaption>
        </figure>
        <figure class="hp-testi-card">
          <div aria-label="5 out of 5" class="hp-stars"><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg></div>
          <blockquote>"We needed an ICU ambulance late at night from Noida to Delhi. The coordinator explained everything clearly and stayed on the call until pickup."</blockquote>
          <figcaption>— Patient family member <span class="hp-label-opt">· Noida</span></figcaption>
        </figure>
        <figure class="hp-testi-card">
          <div aria-label="5 out of 5" class="hp-stars"><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg></div>
          <blockquote>"Booked a planned transfer for my father from Gurgaon. Ambulance arrived on time, the attendant was patient with him, and the vehicle was clean."</blockquote>
          <figcaption>— Patient family member <span class="hp-label-opt">· Gurgaon</span></figcaption>
        </figure>
        <figure class="hp-testi-card">
          <div aria-label="5 out of 5" class="hp-stars"><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg><svg width="17" height="17" viewBox="0 0 24 24" fill="#fbbf24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.2-5.4-2.9-5.4 2.9 1-6.2L3.2 9.5l6.1-.9Z"></path></svg></div>
          <blockquote>"Called at 2 am and someone picked up immediately. They asked the right questions and sent the ambulance type they said they would."</blockquote>
          <figcaption>— Patient family member <span class="hp-label-opt">· Ghaziabad</span></figcaption>
        </figure>
      </div>
    </div>
  </section>
  </sc-if>

  <section class="hp-sec-stats">
    <div class="hp-wrap">
      <div data-reveal class="hp-stats-grid">
        <div class="hp-stat">
          <p class="hp-stat-val">24/7</p>
          <p class="hp-stat-lbl">Emergency availability</p>
        </div>
        <div class="hp-stat">
          <p class="hp-stat-val">All India</p>
          <p class="hp-stat-lbl">36 states &amp; UTs covered</p>
        </div>
        <div class="hp-stat">
          <p class="hp-stat-val">Multiple</p>
          <p class="hp-stat-lbl">Ambulance types</p>
        </div>
        <div class="hp-stat">
          <p class="hp-stat-val">Fast</p>
          <p class="hp-stat-lbl">Response support</p>
        </div>
      </div>
    </div>
  </section>

  <section id="faqs" class="hp-sec-alt">
    <div class="hp-wrap">
      <div data-reveal class="hp-head-52">
        <span class="hp-eyebrow">FAQs</span>
        <h2 class="hp-h2">Ambulance service questions, answered</h2>
      </div>
      <div data-reveal class="hp-faq-grid">
        <details data-faq>
          <summary>Is ambulance service available 24/7 across India?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Our helpline is answered 24 hours a day, 7 days a week, including holidays. We arrange ambulances in every state and district of India, with dense coverage across Delhi NCR.</p>
        </details>
        <details data-faq>
          <summary>Is this a private ambulance service or the government 108 service?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>We are a private ambulance booking helpline. We arrange BLS, ALS, ICU, ventilator, cardiac and air ambulances through partner operators. For the free government ambulance, dial 108.</p>
        </details>
        <details data-faq>
          <summary>Can you arrange an ambulance from another state to Delhi or a big city hospital?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. We plan long-distance road and air ambulance transfers from any district in India to Delhi, Mumbai, Chennai, Bengaluru, Vellore or your chosen hospital, with the fare confirmed on the call.</p>
        </details>
        <details data-faq>
          <summary>How can I book an ambulance in Delhi?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Call the helpline for anything urgent — it is the fastest route. For planned transfers you can also use the booking form on this page or message us on WhatsApp.</p>
        </details>
        <details data-faq>
          <summary>Do you provide ICU ambulance service?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. ICU ambulances carry ICU-level equipment including ventilator support, a cardiac monitor and an infusion pump, with a critical care team on board.</p>
        </details>
        <details data-faq>
          <summary>Do you provide ventilator ambulance service?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Ventilator-equipped ambulances are available on request. Please mention the patient's condition on the call so the right vehicle and staff are assigned.</p>
        </details>
        <details data-faq>
          <summary>Can I book an ambulance from Gurgaon to Delhi?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Transfers between any two points in Delhi NCR are supported, including Gurgaon to Delhi hospital admissions and returns.</p>
        </details>
        <details data-faq>
          <summary>Do you provide ambulance service in Noida?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes — Noida and Greater Noida are covered, including Sector 18, 62, 15, 16 and 27 and the surrounding hospitals.</p>
        </details>
        <details data-faq>
          <summary>Do you provide hospital-to-hospital transfers?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. We coordinate planned and emergency shifting between hospitals, including ICU and emergency department transfers.</p>
        </details>
        <details data-faq>
          <summary>Can I book an ambulance for long-distance transportation?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Intercity and long-distance transfers are arranged with a medical escort where required. Share the route and the patient's condition when you call.</p>
        </details>
        <details data-faq>
          <summary>What is the difference between BLS and ALS ambulance?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>A BLS ambulance carries basic life support — stretcher, oxygen, first-aid equipment and a trained attendant. An ALS ambulance adds advanced life support such as cardiac monitoring, emergency medicines and trained medical staff.</p>
        </details>
        <details data-faq>
          <summary>Do you provide neonatal ambulance service?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Neonatal ambulances are equipped with an incubator, infant monitoring, oxygen support and temperature control, with trained neonatal support staff.</p>
        </details>
        <details data-faq>
          <summary>Can I book an ambulance through WhatsApp?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>Yes. Send your pickup location, destination and the patient's condition on WhatsApp and our team will respond. For emergencies, please call instead.</p>
        </details>
        <details data-faq>
          <summary>How quickly can an ambulance reach my location?<svg data-chev width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-600)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <p>It depends on your exact location, traffic and the ambulance type required. Our dispatch team will give you a realistic time estimate on the call and assign the nearest suitable ambulance.</p>
        </details>
      </div>
    </div>
  </section>

  <section id="contact" class="hp-sec-contact">
    <div class="hp-wrap">
      <div data-reveal class="hp-contact-box">
        <h2 class="hp-contact-h2">Need Safe &amp; Reliable Ambulance Service Anywhere in India?</h2>
        <p class="hp-contact-p">Call our emergency helpline or WhatsApp us to arrange the right ambulance for your patient.</p>
        <div class="hp-contact-btns">
          <a href="{{ telHref }}" class="hp-btn-call-xl">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
            Call Ambulance Now
          </a>
          <a href="{{ waHref }}" target="_blank" rel="noopener" class="hp-btn-wa-xl">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
            WhatsApp Us
          </a>
        </div>
        <p class="hp-contact-phone">{{ phone }}</p>
        <p class="hp-contact-hours">Available 24 hours · 7 days a week</p>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
