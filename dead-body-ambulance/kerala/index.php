<?php
// @generated 004a616e0f7760be054a702ea2d9720f by tools/location-pages/materialize.php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/locations.php';
$static_page = true;
$page_title = 'Dead Body Ambulance in Kerala - ' . PHONE_NUMBER;
$page_desc = '24/7 Dead Body Ambulance & Mortuary Van (Shav Vahan) in Kerala (all 14 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for AC mortuary van, freezer box & inter-state transport.';
$page_tagline = 'Dead Body Ambulance · Kerala';
$page_og_image = '/assets/img/patient-transfer.webp';
$page_canonical = '/dead-body-ambulance/kerala/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('kerala', 'state-service', null, 'dead-body-ambulance') ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#breadcrumb',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://ncrambulance.in/'],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'Dead Body Ambulance',
        'item' => 'https://ncrambulance.in/dead-body-ambulance/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 3,
        'name' => 'Kerala',
        'item' => 'https://ncrambulance.in/dead-body-ambulance/kerala/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#service',
    'serviceType' => 'Dead Body Ambulance (Mortuary Van / Shav Vahan)',
    'name' => 'Dead Body Ambulance (Mortuary Van / Shav Vahan) in Kerala',
    'category' => 'Dead Body Transport & Mortuary Van Service',
    'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'Kerala, India'],
      ['@type' => 'Place', 'name' => 'Alappuzha, Kerala'],
      ['@type' => 'Place', 'name' => 'Ernakulam, Kerala'],
      ['@type' => 'Place', 'name' => 'Idukki, Kerala'],
      ['@type' => 'Place', 'name' => 'Kannur, Kerala'],
      ['@type' => 'Place', 'name' => 'Kasaragod, Kerala'],
      ['@type' => 'Place', 'name' => 'Kollam, Kerala'],
      ['@type' => 'Place', 'name' => 'Kottayam, Kerala'],
      ['@type' => 'Place', 'name' => 'Kozhikode, Kerala'],
      ['@type' => 'Place', 'name' => 'Malappuram, Kerala'],
      ['@type' => 'Place', 'name' => 'Palakkad, Kerala'],
      ['@type' => 'Place', 'name' => 'Pathanamthitta, Kerala'],
      ['@type' => 'Place', 'name' => 'Thiruvananthapuram, Kerala'],
      ['@type' => 'Place', 'name' => 'Thrissur, Kerala'],
      ['@type' => 'Place', 'name' => 'Wayanad, Kerala'],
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
      'name' => 'Ambulance Services in Kerala',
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
      'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/dead-body-ambulance/kerala/',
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
      'name' => 'Book Dead Body Ambulance (Mortuary Van / Shav Vahan) in Kerala',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 Dead Body Ambulance & Mortuary Van (Shav Vahan) in Kerala (all 14 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for AC mortuary van, freezer box & inter-state transport.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#howto',
    'name' => 'How to book Dead Body Ambulance in Kerala',
    'description' => 'Step-by-step guide to booking a 24/7 Dead Body Ambulance in Kerala via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. Our Dead Body Ambulance helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share pickup & destination',
        'text' => 'Tell us the pickup location in Kerala, whether a freezer box or AC mortuary van is needed, and the destination.',
        'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Vehicle & fare confirmed',
        'text' => 'We confirm the nearest available Dead Body Ambulance, transparent fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Respectful transport',
        'text' => 'The vehicle arrives with trained staff to transport the mortal remains safely and respectfully to the destination.',
        'url' => 'https://ncrambulance.in/dead-body-ambulance/kerala/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'How do I book a Dead Body Ambulance in Kerala?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Call ' . PHONE_DISPLAY . ' or message us on WhatsApp with the pickup address (hospital or home) and the destination. Our 24/7 desk confirms the nearest AC mortuary van or freezer-box dead body ambulance and shares the driver\'s number.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Is a dead body freezer box available in Kerala?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. A portable freezer box (ice box / chiller) or AC mortuary van can be arranged for overnight preservation or long-distance transfers. Mention this on the call so we confirm availability.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Can a Dead Body Ambulance be booked for inter-state transport from Kerala?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. We arrange inter-city and inter-state dead body ambulance transfers across India, and can also coordinate transport to or from the nearest airport for air cargo repatriation.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'In which districts of Kerala is the Dead Body Ambulance available?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange the Dead Body Ambulance in all 14 districts of Kerala through partner operators. Pick your district from the list above or call ' . PHONE_DISPLAY . ' to check the nearest vehicle.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'kerala', 'district' => null, 'svc' => null]];
include __DIR__ . '/../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/dead-body-ambulance/">Dead Body Ambulance</a></li><li><span aria-current="page">Kerala</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Dead Body Ambulance · Kerala</span>
        <h1 class="lp-h1">Dead Body Ambulance in Kerala</h1>
        <p class="lp-lead">Book a respectful Dead Body Ambulance (mortuary van / Shav Vahan) anywhere in Kerala through our 24/7 helpline.</p>
        <p class="lp-p">A Dead Body Ambulance (mortuary van / Shav Vahan) provides dignified, timely transport for mortal remains from hospital to home, home to cremation or burial ground, or across cities and states. Call our 24/7 helpline in Kerala and our dispatch desk will arrange a clean AC mortuary van or freezer-box vehicle and confirm the fare upfront.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20a%20Dead%20Body%20Ambulance%20in%20Kerala" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 14 districts</span><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>AC &amp; freezer box</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/patient-transfer.webp" alt="Dead Body Ambulance in Kerala — Dead body ambulance and mortuary van" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">When to book a Dead Body Ambulance</h2>
      <ul class="lp-checks"><li>Hospital-to-home transport after passing away</li><li>Home to cremation ground or burial site (Antim Yatra)</li><li>Long-distance and inter-state dead body transportation</li><li>Airport cargo / embalming coordination for outstation transfers</li><li>Overnight preservation with portable dead body freezer box</li></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Typically on board</h3>
      <ul class="lp-checks"><li>AC mortuary van / hearse vehicle</li><li>Dead body freezer box (0°C to -5°C, on request)</li><li>Stretcher &amp; clean body cover</li><li>Seating for family members</li><li>Trained, respectful driver &amp; helper</li></ul>
      <p class="lp-note">Equipment varies by vehicle and operator — we confirm it on the call.</p>
    </div>
  </div>
</section>

<section class="lp-section" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">Dead Body Ambulance in every district of Kerala</h2>
    </div>
          <div class="lp-division">
        <h3>Central Kerala</h3>        <ul class="lp-dlist">
          <li><a href="/dead-body-ambulance/kerala/ernakulam/">Dead Body Ambulance in Ernakulam</a></li><li><a href="/dead-body-ambulance/kerala/palakkad/">Dead Body Ambulance in Palakkad</a></li><li><a href="/dead-body-ambulance/kerala/thrissur/">Dead Body Ambulance in Thrissur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Central Travancore and Idukki</h3>        <ul class="lp-dlist">
          <li><a href="/dead-body-ambulance/kerala/alappuzha/">Dead Body Ambulance in Alappuzha</a></li><li><a href="/dead-body-ambulance/kerala/idukki/">Dead Body Ambulance in Idukki</a></li><li><a href="/dead-body-ambulance/kerala/kottayam/">Dead Body Ambulance in Kottayam</a></li><li><a href="/dead-body-ambulance/kerala/pathanamthitta/">Dead Body Ambulance in Pathanamthitta</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Malabar</h3>        <ul class="lp-dlist">
          <li><a href="/dead-body-ambulance/kerala/kozhikode/">Dead Body Ambulance in Kozhikode</a></li><li><a href="/dead-body-ambulance/kerala/malappuram/">Dead Body Ambulance in Malappuram</a></li><li><a href="/dead-body-ambulance/kerala/wayanad/">Dead Body Ambulance in Wayanad</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>North Malabar</h3>        <ul class="lp-dlist">
          <li><a href="/dead-body-ambulance/kerala/kannur/">Dead Body Ambulance in Kannur</a></li><li><a href="/dead-body-ambulance/kerala/kasaragod/">Dead Body Ambulance in Kasaragod</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>South Kerala</h3>        <ul class="lp-dlist">
          <li><a href="/dead-body-ambulance/kerala/kollam/">Dead Body Ambulance in Kollam</a></li><li><a href="/dead-body-ambulance/kerala/thiruvananthapuram/">Dead Body Ambulance in Thiruvananthapuram</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Other services</span><h2 class="lp-h2">Other ambulance services in Kerala</h2></div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/kerala/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in Kerala</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in Kerala</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Kerala</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Kerala</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Kerala</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Kerala</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in Kerala</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/kerala/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Kerala</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Dead Body Ambulance in Kerala — FAQs</h2></div>
    <div class="lp-faq"><details><summary>How do I book a Dead Body Ambulance in Kerala?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Call <?= PHONE_DISPLAY ?> or message us on WhatsApp with the pickup address (hospital or home) and the destination. Our 24/7 desk confirms the nearest AC mortuary van or freezer-box dead body ambulance and shares the driver&#039;s number.</p></details><details><summary>Is a dead body freezer box available in Kerala?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. A portable freezer box (ice box / chiller) or AC mortuary van can be arranged for overnight preservation or long-distance transfers. Mention this on the call so we confirm availability.</p></details><details><summary>Can a Dead Body Ambulance be booked for inter-state transport from Kerala?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. We arrange inter-city and inter-state dead body ambulance transfers across India, and can also coordinate transport to or from the nearest airport for air cargo repatriation.</p></details><details><summary>In which districts of Kerala is the Dead Body Ambulance available?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange the Dead Body Ambulance in all 14 districts of Kerala through partner operators. Pick your district from the list above or call <?= PHONE_DISPLAY ?> to check the nearest vehicle.</p></details></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Kerala right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20a%20Dead%20Body%20Ambulance%20in%20Kerala" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../footer.php'; ?>
