<?php
// @generated e06de16e8da1b8b04761db0ff2e38c1e by tools/location-pages/materialize.php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/locations.php';
$static_page = true;
$page_title = 'Emergency Ambulance in Haryana - ' . PHONE_NUMBER;
$page_desc = '24/7 Emergency Ambulance in Haryana (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.';
$page_tagline = 'Emergency Ambulance · Haryana';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_canonical = '/ambulance/haryana/emergency-ambulance/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('haryana', 'state-service', null, 'emergency-ambulance') ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#breadcrumb',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://ncrambulance.in/'],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'Locations',
        'item' => 'https://ncrambulance.in/ambulance/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 3,
        'name' => 'Haryana',
        'item' => 'https://ncrambulance.in/ambulance/haryana/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'Emergency Ambulance in Haryana',
        'item' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#service',
    'serviceType' => 'Emergency Ambulance',
    'name' => 'Emergency Ambulance in Haryana',
    'category' => 'Emergency Medical Transportation',
    'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'Haryana, India'],
      ['@type' => 'Place', 'name' => 'Ambala, Haryana'],
      ['@type' => 'Place', 'name' => 'Bhiwani, Haryana'],
      ['@type' => 'Place', 'name' => 'Charkhi Dadri, Haryana'],
      ['@type' => 'Place', 'name' => 'Faridabad, Haryana'],
      ['@type' => 'Place', 'name' => 'Fatehabad, Haryana'],
      ['@type' => 'Place', 'name' => 'Gurugram, Haryana'],
      ['@type' => 'Place', 'name' => 'Hansi, Haryana'],
      ['@type' => 'Place', 'name' => 'Hisar, Haryana'],
      ['@type' => 'Place', 'name' => 'Jhajjar, Haryana'],
      ['@type' => 'Place', 'name' => 'Jind, Haryana'],
      ['@type' => 'Place', 'name' => 'Kaithal, Haryana'],
      ['@type' => 'Place', 'name' => 'Karnal, Haryana'],
      ['@type' => 'Place', 'name' => 'Kurukshetra, Haryana'],
      ['@type' => 'Place', 'name' => 'Mahendragarh, Haryana'],
      ['@type' => 'Place', 'name' => 'Nuh, Haryana'],
      ['@type' => 'Place', 'name' => 'Palwal, Haryana'],
      ['@type' => 'Place', 'name' => 'Panchkula, Haryana'],
      ['@type' => 'Place', 'name' => 'Panipat, Haryana'],
      ['@type' => 'Place', 'name' => 'Rewari, Haryana'],
      ['@type' => 'Place', 'name' => 'Rohtak, Haryana'],
      ['@type' => 'Place', 'name' => 'Sirsa, Haryana'],
      ['@type' => 'Place', 'name' => 'Sonipat, Haryana'],
      ['@type' => 'Place', 'name' => 'Yamunanagar, Haryana'],
    ],
    'hoursAvailable' => [
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
      'opens' => '00:00',
      'closes' => '23:59',
    ],
    'termsOfService' => 'https://ncrambulance.in/terms-and-conditions.php',
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in Haryana',
      'itemListElement' => [
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'ICU Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Ventilator Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'ALS Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'BLS / Oxygen Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Cardiac Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Neonatal Ambulance']],
        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Air Ambulance']],
        [
          '@type' => 'Offer',
          'itemOffered' => ['@type' => 'Service', 'name' => 'Patient Transfer Ambulance'],
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => ['@type' => 'Service', 'name' => 'Dead Body Ambulance (Mortuary Van / Shav Vahan)'],
        ],
      ],
    ],
    'offers' => [
      '@type' => 'Offer',
      'priceCurrency' => 'INR',
      'availability' => 'https://schema.org/InStock',
      'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/',
      'availableLanguage' => ['English', 'Hindi'],
      'servicePhone' => [
        '@type' => 'ContactPoint',
        'telephone' => PHONE_TEL,
        'contactType' => 'emergency',
        'areaServed' => 'IN',
        'availableLanguage' => ['English', 'Hindi'],
        'hoursAvailable' => [
          '@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
          'opens' => '00:00',
          'closes' => '23:59',
        ],
      ],
    ],
    'potentialAction' => [
      '@type' => 'ReserveAction',
      'name' => 'Book Emergency Ambulance in Haryana',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 Emergency Ambulance in Haryana (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#howto',
    'name' => 'How to book Emergency Ambulance in Haryana',
    'description' => 'Step-by-step guide to booking a 24/7 Emergency Ambulance in Haryana via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share location & condition',
        'text' => 'Tell us the pickup point in Haryana, the patient\'s condition and the destination hospital.',
        'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Ambulance confirmed',
        'text' => 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Safe transfer',
        'text' => 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.',
        'url' => 'https://ncrambulance.in/ambulance/haryana/emergency-ambulance/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'How do I book an emergency ambulance in Haryana?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Call ' . PHONE_DISPLAY . ' or message us on WhatsApp with the pickup location. Our dispatch desk confirms the nearest available ambulance and shares the driver\'s contact with you.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'What details should I keep ready?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'The exact pickup address or a landmark, the patient\'s condition, the hospital you prefer and a working mobile number. Sharing live location on WhatsApp helps the driver reach you faster.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'In which districts of Haryana is the Emergency Ambulance available?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange the Emergency Ambulance in all 23 districts of Haryana through partner operators. Pick your district from the list above or call ' . PHONE_DISPLAY . ' to check the nearest vehicle.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'haryana', 'district' => null, 'svc' => 'emergency-ambulance']];
include __DIR__ . '/../../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><a href="/ambulance/haryana/">Haryana</a></li><li><span aria-current="page">Emergency Ambulance in Haryana</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Emergency Ambulance · Haryana</span>
        <h1 class="lp-h1">Emergency Ambulance in Haryana</h1>
        <p class="lp-lead">Book an Emergency Ambulance anywhere in Haryana through one 24/7 helpline.</p>
        <p class="lp-p">An emergency ambulance is the fastest way to move a patient who suddenly needs hospital care. One call to our helpline and we locate the nearest available ambulance in Haryana, share the driver&#039;s number with you and stay on the line until the patient is on the way.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Emergency%20Ambulance%20in%20Haryana" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 23 districts</span><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>Fare confirmed on call</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/emergency-ambulance.webp" alt="Emergency Ambulance in Haryana — Emergency ambulance on the road" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">When to book an Emergency Ambulance</h2>
      <ul class="lp-checks"><li>Road accidents and serious injuries</li><li>Chest pain, breathlessness or suspected heart attack</li><li>Signs of stroke — face drooping, arm weakness, slurred speech</li><li>Unconsciousness, seizures or sudden collapse</li><li>Pregnancy emergencies and heavy bleeding</li></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Typically on board</h3>
      <ul class="lp-checks"><li>Stretcher &amp; scoop</li><li>Oxygen cylinder</li><li>First-aid &amp; trauma kit</li><li>Suction unit</li><li>Trained driver &amp; attendant</li></ul>
      <p class="lp-note">Equipment varies by vehicle and operator — we confirm it on the call.</p>
    </div>
  </div>
</section>

<section class="lp-section" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">Emergency Ambulance in every district of Haryana</h2>
    </div>
          <div class="lp-division">
        <h3>Ambala division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/ambala/emergency-ambulance/">Emergency Ambulance in Ambala</a></li><li><a href="/ambulance/haryana/kurukshetra/emergency-ambulance/">Emergency Ambulance in Kurukshetra</a></li><li><a href="/ambulance/haryana/panchkula/emergency-ambulance/">Emergency Ambulance in Panchkula</a></li><li><a href="/ambulance/haryana/yamunanagar/emergency-ambulance/">Emergency Ambulance in Yamunanagar</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Faridabad division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/faridabad/emergency-ambulance/">Emergency Ambulance in Faridabad</a></li><li><a href="/ambulance/haryana/nuh/emergency-ambulance/">Emergency Ambulance in Nuh</a></li><li><a href="/ambulance/haryana/palwal/emergency-ambulance/">Emergency Ambulance in Palwal</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Gurugram division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/gurugram/emergency-ambulance/">Emergency Ambulance in Gurugram</a></li><li><a href="/ambulance/haryana/mahendragarh/emergency-ambulance/">Emergency Ambulance in Mahendragarh</a></li><li><a href="/ambulance/haryana/rewari/emergency-ambulance/">Emergency Ambulance in Rewari</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Hisar division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/fatehabad/emergency-ambulance/">Emergency Ambulance in Fatehabad</a></li><li><a href="/ambulance/haryana/hansi/emergency-ambulance/">Emergency Ambulance in Hansi</a></li><li><a href="/ambulance/haryana/hisar/emergency-ambulance/">Emergency Ambulance in Hisar</a></li><li><a href="/ambulance/haryana/jind/emergency-ambulance/">Emergency Ambulance in Jind</a></li><li><a href="/ambulance/haryana/sirsa/emergency-ambulance/">Emergency Ambulance in Sirsa</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Karnal division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/kaithal/emergency-ambulance/">Emergency Ambulance in Kaithal</a></li><li><a href="/ambulance/haryana/karnal/emergency-ambulance/">Emergency Ambulance in Karnal</a></li><li><a href="/ambulance/haryana/panipat/emergency-ambulance/">Emergency Ambulance in Panipat</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Rohtak division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/haryana/bhiwani/emergency-ambulance/">Emergency Ambulance in Bhiwani</a></li><li><a href="/ambulance/haryana/charkhi-dadri/emergency-ambulance/">Emergency Ambulance in Charkhi Dadri</a></li><li><a href="/ambulance/haryana/jhajjar/emergency-ambulance/">Emergency Ambulance in Jhajjar</a></li><li><a href="/ambulance/haryana/rohtak/emergency-ambulance/">Emergency Ambulance in Rohtak</a></li><li><a href="/ambulance/haryana/sonipat/emergency-ambulance/">Emergency Ambulance in Sonipat</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Other services</span><h2 class="lp-h2">Other ambulance services in Haryana</h2></div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/haryana/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in Haryana</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Haryana</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Haryana</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Haryana</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Haryana</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in Haryana</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/haryana/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Haryana</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Emergency Ambulance in Haryana — FAQs</h2></div>
    <div class="lp-faq"><details><summary>How do I book an emergency ambulance in Haryana?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Call <?= PHONE_DISPLAY ?> or message us on WhatsApp with the pickup location. Our dispatch desk confirms the nearest available ambulance and shares the driver&#039;s contact with you.</p></details><details><summary>What details should I keep ready?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>The exact pickup address or a landmark, the patient&#039;s condition, the hospital you prefer and a working mobile number. Sharing live location on WhatsApp helps the driver reach you faster.</p></details><details><summary>In which districts of Haryana is the Emergency Ambulance available?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange the Emergency Ambulance in all 23 districts of Haryana through partner operators. Pick your district from the list above or call <?= PHONE_DISPLAY ?> to check the nearest vehicle.</p></details></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Haryana right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Emergency%20Ambulance%20in%20Haryana" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../footer.php'; ?>
