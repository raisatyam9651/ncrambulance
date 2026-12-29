<?php
// @generated 850244b49a0642d116737cb177134b11 by tools/location-pages/materialize.php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/locations.php';
$static_page = true;
$page_title = 'Ambulance Service in South Andaman (Port Blair) - ' . PHONE_NUMBER;
$page_desc = '24/7 Ambulance Service in South Andaman, Andaman and Nicobar Islands. Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, ALS, BLS, cardiac & ventilator ambulances. Areas: Aberdeen Bazaar, Junglighat.';
$page_tagline = '24/7 Ambulance · South Andaman';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_canonical = '/ambulance/andaman-and-nicobar-islands/south-andaman/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('andaman-and-nicobar-islands', 'district', 'south-andaman', null) ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#breadcrumb',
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
        'name' => 'Andaman and Nicobar Islands',
        'item' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'Ambulance Service in South Andaman',
        'item' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#service',
    'serviceType' => 'Ambulance service',
    'name' => 'Ambulance service in South Andaman, Andaman and Nicobar Islands',
    'category' => 'Emergency Medical Transportation',
    'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'South Andaman, Andaman and Nicobar Islands, India'],
      ['@type' => 'Place', 'name' => 'Aberdeen Bazaar, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Junglighat, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Haddo, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Delanipur, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Garacharma, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Dollygunj, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Prothrapur, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Bambooflat, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Wandoor, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Chidiyatapu, South Andaman, Andaman and Nicobar Islands'],
      ['@type' => 'Place', 'name' => 'Ferrargunj, South Andaman, Andaman and Nicobar Islands'],
      [
        '@type' => 'Place',
        'name' => 'Swaraj Dweep (Havelock), South Andaman, Andaman and Nicobar Islands',
      ],
      ['@type' => 'Place', 'name' => 'Shaheed Dweep (Neil), South Andaman, Andaman and Nicobar Islands'],
      [
        '@type' => 'Place',
        'name' => 'Hut Bay (Little Andaman), South Andaman, Andaman and Nicobar Islands',
      ],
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
      'name' => 'Ambulance Services in South Andaman, Andaman and Nicobar Islands',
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
      'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/',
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
      'name' => 'Book Ambulance service in South Andaman, Andaman and Nicobar Islands',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 Ambulance Service in South Andaman, Andaman and Nicobar Islands. Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, ALS, BLS, cardiac & ventilator ambulances. Areas: Aberdeen Bazaar, Junglighat.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#howto',
    'name' => 'How to book Ambulance Service in South Andaman',
    'description' => 'Step-by-step guide to booking a 24/7 Ambulance Service in South Andaman via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share location & condition',
        'text' => 'Tell us the pickup point in South Andaman, the patient\'s condition and the destination hospital.',
        'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Ambulance confirmed',
        'text' => 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Safe transfer',
        'text' => 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.',
        'url' => 'https://ncrambulance.in/ambulance/andaman-and-nicobar-islands/south-andaman/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'Is ambulance service available 24/7 in South Andaman?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. Our helpline ' . PHONE_DISPLAY . ' is answered round the clock, including nights, Sundays and holidays. We arrange the nearest available ambulance anywhere in South Andaman district, including Port Blair town.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'How much does an ambulance cost in South Andaman?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'The fare depends on the ambulance type (BLS, ALS, ICU, ventilator), the distance and any extra equipment or doctor. We tell you the full fare on the call before the ambulance is dispatched.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Can I get an ICU or ventilator ambulance in South Andaman?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. ICU and ventilator ambulances can be arranged for critical patients in South Andaman, including transfers to Chennai. Share the patient\'s condition so we can confirm the right vehicle and crew.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Do you arrange ambulances from South Andaman to Chennai?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. Inter-city transfers from South Andaman to Chennai, Kolkata and Sri Vijaya Puram are common. Tell us the destination hospital and we will plan the vehicle, oxygen and crew for the distance.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Which areas of South Andaman do you cover?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We cover all of South Andaman district — Port Blair town, surrounding tehsils and villages — and neighbouring districts such as North and Middle Andaman and Nicobar.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Is this the government 112 ambulance?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'No. We are a private 24/7 ambulance booking helpline. For the free government emergency ambulance in Andaman and Nicobar Islands, dial 112. We arrange private BLS, ALS, ICU, ventilator, cardiac and air ambulances and planned transfers.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'andaman-and-nicobar-islands', 'district' => 'south-andaman', 'svc' => null]];
include __DIR__ . '/../../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><a href="/ambulance/andaman-and-nicobar-islands/">Andaman and Nicobar Islands</a></li><li><span aria-current="page">Ambulance Service in South Andaman</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Helpline open 24×7 · South Andaman</span>
        <h1 class="lp-h1">Ambulance Service in South Andaman (Port Blair)</h1>
        <p class="lp-lead">Emergency, ICU, cardiac, ventilator and air ambulances for South Andaman and nearby areas — booked through a single 24/7 helpline.</p>
        <p class="lp-p">Whether the patient is at home in Port Blair or admitted to a hospital anywhere in South Andaman district, we help you book the right ambulance quickly — and plan long-distance transfers to Chennai or beyond.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20ambulance%20in%20South%20Andaman%2C%20Andaman%20and%20Nicobar%20Islands" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>24/7 helpline</span><span class="lp-chip"><b></b>ICU &amp; ventilator</span><span class="lp-chip"><b></b>Cardiac ambulance</span><span class="lp-chip"><b></b>Air ambulance</span><span class="lp-chip"><b></b>Inter-city transfers</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/emergency-ambulance.webp" alt="Ambulance service in South Andaman, Andaman and Nicobar Islands" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Services in South Andaman</span>
      <h2 class="lp-h2">Ambulance services available in South Andaman</h2>
      <p class="lp-p">Pick the ambulance that matches the patient's condition. Not sure? Call us — the dispatch desk will advise you.</p>
    </div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in South Andaman</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in South Andaman</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in South Andaman</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in South Andaman</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in South Andaman</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in South Andaman</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in South Andaman</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/andaman-and-nicobar-islands/south-andaman/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in South Andaman</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/dispatch-desk.webp" alt="Ambulance dispatch desk handling calls for South Andaman" loading="lazy"></div>
    <div>
      <span class="lp-eyebrow">Local coverage</span>
      <h2 class="lp-h2">Ambulance booking in South Andaman, Andaman and Nicobar Islands</h2>
      <p class="lp-p">When you call from South Andaman, our dispatch desk checks which partner ambulances are closest to your pickup point and which type the patient needs. You get the driver&#039;s number, the fare and an estimated arrival before the ambulance leaves.</p>
      <ul class="lp-facts">
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#047857" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/></svg><span><strong>South Andaman district</strong> is in the South Andaman region of Andaman and Nicobar Islands; district headquarters: Port Blair.</span></li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></svg><span><strong>Referral centres for specialist care:</strong> Sri Vijaya Puram (Port Blair): G.B. Pant Hospital, the teaching hospital of ANIIMS, Chennai: Rajiv Gandhi Government General Hospital, Apollo Hospitals and other tertiary hospitals and Kolkata: SSKM Hospital (IPGME&amp;R), Tata Medical Center and other tertiary hospitals.</span></li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg><span><strong>Air ambulance:</strong> ground ambulance from South Andaman to the nearest airport (Sri Vijaya Puram (Veer Savarkar International Airport)), then a medical flight to the destination city.</span></li>        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><span><strong>Nearby districts we also cover:</strong> <a href="/ambulance/andaman-and-nicobar-islands/north-and-middle-andaman/" class="lp-link--med">North and Middle Andaman</a>, <a href="/ambulance/andaman-and-nicobar-islands/nicobar/" class="lp-link--med">Nicobar</a>.</span></li>
              </ul>
      <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 112. In a life-threatening emergency, also contact the nearest hospital.</p>    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">Local guide</span>
      <h2 class="lp-h2">Areas we cover in South Andaman</h2>
      <p class="lp-p">South Andaman district includes Sri Vijaya Puram, the capital, along with Ferrargunj, Little Andaman and popular islands such as Swaraj Dweep (Havelock) and Shaheed Dweep (Neil). G.B. Pant Hospital, attached to ANIIMS, is the main referral hospital for the whole territory, while the Community Health Centre at Bambooflat and primary health centres on the smaller islands handle first-line care.</p><p class="lp-p">Patients on Swaraj Dweep, Shaheed Dweep or Little Andaman must first reach Sri Vijaya Puram by ferry or, in some cases, by government helicopter, which we cannot book. From there, we help coordinate the ground transfer to Veer Savarkar International Airport and the onward flight to Chennai or Kolkata, with a receiving ambulance waiting.</p>      <ul class="lp-links lp-links--spaced"><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Aberdeen Bazaar">Ambulance in Aberdeen Bazaar</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Junglighat">Ambulance in Junglighat</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Haddo">Ambulance in Haddo</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Delanipur">Ambulance in Delanipur</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Garacharma">Ambulance in Garacharma</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Dollygunj">Ambulance in Dollygunj</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Prothrapur">Ambulance in Prothrapur</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Bambooflat">Ambulance in Bambooflat</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Wandoor">Ambulance in Wandoor</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Chidiyatapu">Ambulance in Chidiyatapu</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Ferrargunj">Ambulance in Ferrargunj</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Swaraj Dweep (Havelock)">Ambulance in Swaraj Dweep (Havelock)</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Shaheed Dweep (Neil)">Ambulance in Shaheed Dweep (Neil)</a></li><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in Hut Bay (Little Andaman)">Ambulance in Hut Bay (Little Andaman)</a></li></ul>    </div>
        <div class="lp-panel">
      <h3 class="lp-h3">Hospitals we commonly transfer patients to</h3>
      <ul class="lp-checks"><li>G.B. Pant Hospital (ANIIMS), Sri Vijaya Puram</li><li>Community Health Centre, Bambooflat</li><li>Primary Health Centre, Swaraj Dweep</li><li>Primary Health Centre, Hut Bay</li></ul>
      <p class="lp-note">Listed for convenience only; we are not affiliated with these hospitals. Tell us your preferred hospital when you call.</p>
    </div>
      </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Which ambulance does the patient need?</h2>
      <p class="lp-p">A quick guide for families in South Andaman. The dispatch desk confirms the final choice with you on the call.</p>
    </div>
    <div class="lp-table-wrap"><table class="lp-table"><thead><tr><th>Ambulance</th><th>Best for</th><th>Typically on board</th></tr></thead><tbody><tr><td>BLS Ambulance</td><td>Stable patients, admissions, discharges, check-ups</td><td>Stretcher, oxygen, first-aid, trained attendant</td></tr><tr><td>ALS Ambulance</td><td>Serious emergencies, patients who may deteriorate</td><td>Cardiac monitor, defibrillator, airway kit, paramedic</td></tr><tr><td>Cardiac Ambulance</td><td>Suspected heart attack, rhythm problems</td><td>ECG / monitor, defibrillator, cardiac medicines</td></tr><tr><td>ICU Ambulance</td><td>Critical patients, ICU-to-ICU transfers</td><td>Monitor, ventilator, infusion pumps, critical-care crew</td></tr><tr><td>Ventilator Ambulance</td><td>Patients who need breathing support</td><td>Transport ventilator, monitor, suction, oxygen backup</td></tr><tr><td>Air Ambulance</td><td>Long-distance critical transfers</td><td>Aircraft with ICU set-up, doctor, ground ambulances both ends</td></tr><tr><td>Patient Transfer</td><td>Planned hospital-to-hospital or inter-city moves</td><td>Vehicle type matched to the patient</td></tr></tbody></table></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Inter-city transfers</span>
      <h2 class="lp-h2">Common ambulance trips from South Andaman</h2>
      <p class="lp-p">Patients from South Andaman are often shifted to larger hospitals for specialist treatment. We plan these trips with the right vehicle, oxygen backup and crew for the distance.</p>
    </div>
    <ul class="lp-links">
      <li><a href="tel:<?= PHONE_TEL ?>">South Andaman → Chennai ambulance</a></li><li><a href="tel:<?= PHONE_TEL ?>">South Andaman → Kolkata ambulance</a></li><li><a href="tel:<?= PHONE_TEL ?>">South Andaman → Sri Vijaya Puram ambulance</a></li><li><a href="tel:<?= PHONE_TEL ?>">South Andaman → Vellore ambulance</a></li>    </ul>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">How it works</span>
      <h2 class="lp-h2">How to book an ambulance in South Andaman</h2>
    </div>
    <div class="lp-steps" id="book-steps"><div class="lp-step"><h3 class="lp-h3">Call or WhatsApp</h3><p>Call <?= PHONE_DISPLAY ?> or send a WhatsApp message. The helpline is answered 24 hours a day.</p></div><div class="lp-step"><h3 class="lp-h3">Share location &amp; condition</h3><p>Tell us the pickup point in South Andaman, the patient&#039;s condition and the destination hospital.</p></div><div class="lp-step"><h3 class="lp-h3">Ambulance confirmed</h3><p>We confirm the nearest suitable ambulance, the fare and the driver&#039;s contact number before dispatch.</p></div><div class="lp-step"><h3 class="lp-h3">Safe transfer</h3><p>The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.</p></div></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">FAQs</span>
      <h2 class="lp-h2">Ambulance service in South Andaman — questions answered</h2>
    </div>
    <div class="lp-faq"><details><summary>Is ambulance service available 24/7 in South Andaman?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. Our helpline <?= PHONE_DISPLAY ?> is answered round the clock, including nights, Sundays and holidays. We arrange the nearest available ambulance anywhere in South Andaman district, including Port Blair town.</p></details><details><summary>How much does an ambulance cost in South Andaman?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>The fare depends on the ambulance type (BLS, ALS, ICU, ventilator), the distance and any extra equipment or doctor. We tell you the full fare on the call before the ambulance is dispatched.</p></details><details><summary>Can I get an ICU or ventilator ambulance in South Andaman?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. ICU and ventilator ambulances can be arranged for critical patients in South Andaman, including transfers to Chennai. Share the patient&#039;s condition so we can confirm the right vehicle and crew.</p></details><details><summary>Do you arrange ambulances from South Andaman to Chennai?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. Inter-city transfers from South Andaman to Chennai, Kolkata and Sri Vijaya Puram are common. Tell us the destination hospital and we will plan the vehicle, oxygen and crew for the distance.</p></details><details><summary>Which areas of South Andaman do you cover?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We cover all of South Andaman district — Port Blair town, surrounding tehsils and villages — and neighbouring districts such as North and Middle Andaman and Nicobar.</p></details><details><summary>Is this the government 112 ambulance?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>No. We are a private 24/7 ambulance booking helpline. For the free government emergency ambulance in Andaman and Nicobar Islands, dial 112. We arrange private BLS, ALS, ICU, ventilator, cardiac and air ambulances and planned transfers.</p></details></div>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in South Andaman right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20ambulance%20in%20South%20Andaman%2C%20Andaman%20and%20Nicobar%20Islands" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../footer.php'; ?>
