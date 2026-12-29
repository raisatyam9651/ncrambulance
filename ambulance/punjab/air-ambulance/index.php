<?php
// @generated 5ca3f1a3c49b93d3adf8d2c0b9f96d46 by tools/location-pages/materialize.php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/locations.php';
$static_page = true;
$page_title = 'Air Ambulance in Punjab - ' . PHONE_NUMBER;
$page_desc = '24/7 Air Ambulance in Punjab (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.';
$page_tagline = 'Air Ambulance · Punjab';
$page_og_image = '/assets/img/air-ambulance.webp';
$page_canonical = '/ambulance/punjab/air-ambulance/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('punjab', 'state-service', null, 'air-ambulance') ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#breadcrumb',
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
        'name' => 'Punjab',
        'item' => 'https://ncrambulance.in/ambulance/punjab/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'Air Ambulance in Punjab',
        'item' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#service',
    'serviceType' => 'Air Ambulance',
    'name' => 'Air Ambulance in Punjab',
    'category' => 'Emergency Medical Transportation',
    'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'Punjab, India'],
      ['@type' => 'Place', 'name' => 'Amritsar, Punjab'],
      ['@type' => 'Place', 'name' => 'Barnala, Punjab'],
      ['@type' => 'Place', 'name' => 'Bathinda, Punjab'],
      ['@type' => 'Place', 'name' => 'Faridkot, Punjab'],
      ['@type' => 'Place', 'name' => 'Fatehgarh Sahib, Punjab'],
      ['@type' => 'Place', 'name' => 'Fazilka, Punjab'],
      ['@type' => 'Place', 'name' => 'Ferozepur, Punjab'],
      ['@type' => 'Place', 'name' => 'Gurdaspur, Punjab'],
      ['@type' => 'Place', 'name' => 'Hoshiarpur, Punjab'],
      ['@type' => 'Place', 'name' => 'Jalandhar, Punjab'],
      ['@type' => 'Place', 'name' => 'Kapurthala, Punjab'],
      ['@type' => 'Place', 'name' => 'Ludhiana, Punjab'],
      ['@type' => 'Place', 'name' => 'Malerkotla, Punjab'],
      ['@type' => 'Place', 'name' => 'Mansa, Punjab'],
      ['@type' => 'Place', 'name' => 'Moga, Punjab'],
      ['@type' => 'Place', 'name' => 'Pathankot, Punjab'],
      ['@type' => 'Place', 'name' => 'Patiala, Punjab'],
      ['@type' => 'Place', 'name' => 'Rupnagar, Punjab'],
      ['@type' => 'Place', 'name' => 'Sahibzada Ajit Singh Nagar, Punjab'],
      ['@type' => 'Place', 'name' => 'Sangrur, Punjab'],
      ['@type' => 'Place', 'name' => 'Shaheed Bhagat Singh Nagar, Punjab'],
      ['@type' => 'Place', 'name' => 'Sri Muktsar Sahib, Punjab'],
      ['@type' => 'Place', 'name' => 'Tarn Taran, Punjab'],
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
      'name' => 'Ambulance Services in Punjab',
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
      'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/',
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
      'name' => 'Book Air Ambulance in Punjab',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 Air Ambulance in Punjab (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#howto',
    'name' => 'How to book Air Ambulance in Punjab',
    'description' => 'Step-by-step guide to booking a 24/7 Air Ambulance in Punjab via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share location & condition',
        'text' => 'Tell us the pickup point in Punjab, the patient\'s condition and the destination hospital.',
        'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Ambulance confirmed',
        'text' => 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Safe transfer',
        'text' => 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.',
        'url' => 'https://ncrambulance.in/ambulance/punjab/air-ambulance/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'How quickly can an air ambulance be arranged from Punjab?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'It depends on aircraft availability, airport permissions and the patient\'s condition. Call us early with the medical summary and destination so we can share timelines and a quote.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Does the air ambulance include ground transport?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. We coordinate a ground ambulance from the hospital to the airport and from the destination airport to the receiving hospital.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'In which districts of Punjab is the Air Ambulance available?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange the Air Ambulance in all 23 districts of Punjab through partner operators. Pick your district from the list above or call ' . PHONE_DISPLAY . ' to check the nearest vehicle.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'punjab', 'district' => null, 'svc' => 'air-ambulance']];
include __DIR__ . '/../../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><a href="/ambulance/punjab/">Punjab</a></li><li><span aria-current="page">Air Ambulance in Punjab</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Air Ambulance · Punjab</span>
        <h1 class="lp-h1">Air Ambulance in Punjab</h1>
        <p class="lp-lead">Book an Air Ambulance anywhere in Punjab through one 24/7 helpline.</p>
        <p class="lp-p">An air ambulance moves a patient over long distances in hours instead of a full day by road. For patients in Punjab, we coordinate a ground ambulance to the nearest airport, the medical flight and a ground ambulance at the destination — a bed-to-bed transfer.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Air%20Ambulance%20in%20Punjab" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 23 districts</span><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>Fare confirmed on call</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/air-ambulance.webp" alt="Air Ambulance in Punjab — Air ambulance helicopter on a helipad at sunset" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">When to book an Air Ambulance</h2>
      <ul class="lp-checks"><li>Critical patients who must reach a distant specialist hospital</li><li>Organ transplant or specialised surgery referrals</li><li>Long distances where road travel is unsafe for the patient</li><li>Repatriation of patients to their home city</li></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Typically on board</h3>
      <ul class="lp-checks"><li>Charter aircraft or helicopter</li><li>ICU-grade monitor &amp; ventilator</li><li>Doctor &amp; flight paramedic</li><li>Ground ambulances at both ends</li></ul>
      <p class="lp-note">Equipment varies by vehicle and operator — we confirm it on the call.</p>
    </div>
  </div>
</section>

<section class="lp-section" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">Air Ambulance in every district of Punjab</h2>
    </div>
          <div class="lp-division">
        <h3>Faridkot division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/punjab/bathinda/air-ambulance/">Air Ambulance in Bathinda</a></li><li><a href="/ambulance/punjab/faridkot/air-ambulance/">Air Ambulance in Faridkot</a></li><li><a href="/ambulance/punjab/mansa/air-ambulance/">Air Ambulance in Mansa</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Ferozepur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/punjab/fazilka/air-ambulance/">Air Ambulance in Fazilka</a></li><li><a href="/ambulance/punjab/ferozepur/air-ambulance/">Air Ambulance in Ferozepur</a></li><li><a href="/ambulance/punjab/moga/air-ambulance/">Air Ambulance in Moga</a></li><li><a href="/ambulance/punjab/sri-muktsar-sahib/air-ambulance/">Air Ambulance in Sri Muktsar Sahib</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Jalandhar division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/punjab/amritsar/air-ambulance/">Air Ambulance in Amritsar</a></li><li><a href="/ambulance/punjab/gurdaspur/air-ambulance/">Air Ambulance in Gurdaspur</a></li><li><a href="/ambulance/punjab/hoshiarpur/air-ambulance/">Air Ambulance in Hoshiarpur</a></li><li><a href="/ambulance/punjab/jalandhar/air-ambulance/">Air Ambulance in Jalandhar</a></li><li><a href="/ambulance/punjab/kapurthala/air-ambulance/">Air Ambulance in Kapurthala</a></li><li><a href="/ambulance/punjab/pathankot/air-ambulance/">Air Ambulance in Pathankot</a></li><li><a href="/ambulance/punjab/tarn-taran/air-ambulance/">Air Ambulance in Tarn Taran</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Patiala division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/punjab/barnala/air-ambulance/">Air Ambulance in Barnala</a></li><li><a href="/ambulance/punjab/fatehgarh-sahib/air-ambulance/">Air Ambulance in Fatehgarh Sahib</a></li><li><a href="/ambulance/punjab/ludhiana/air-ambulance/">Air Ambulance in Ludhiana</a></li><li><a href="/ambulance/punjab/malerkotla/air-ambulance/">Air Ambulance in Malerkotla</a></li><li><a href="/ambulance/punjab/patiala/air-ambulance/">Air Ambulance in Patiala</a></li><li><a href="/ambulance/punjab/sangrur/air-ambulance/">Air Ambulance in Sangrur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Rupnagar division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/punjab/rupnagar/air-ambulance/">Air Ambulance in Rupnagar</a></li><li><a href="/ambulance/punjab/sahibzada-ajit-singh-nagar/air-ambulance/">Air Ambulance in Sahibzada Ajit Singh Nagar</a></li><li><a href="/ambulance/punjab/shaheed-bhagat-singh-nagar/air-ambulance/">Air Ambulance in Shaheed Bhagat Singh Nagar</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Other services</span><h2 class="lp-h2">Other ambulance services in Punjab</h2></div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/punjab/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in Punjab</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in Punjab</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Punjab</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Punjab</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Punjab</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Punjab</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/punjab/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Punjab</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Air Ambulance in Punjab — FAQs</h2></div>
    <div class="lp-faq"><details><summary>How quickly can an air ambulance be arranged from Punjab?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>It depends on aircraft availability, airport permissions and the patient&#039;s condition. Call us early with the medical summary and destination so we can share timelines and a quote.</p></details><details><summary>Does the air ambulance include ground transport?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. We coordinate a ground ambulance from the hospital to the airport and from the destination airport to the receiving hospital.</p></details><details><summary>In which districts of Punjab is the Air Ambulance available?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange the Air Ambulance in all 23 districts of Punjab through partner operators. Pick your district from the list above or call <?= PHONE_DISPLAY ?> to check the nearest vehicle.</p></details></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Punjab right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Air%20Ambulance%20in%20Punjab" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../footer.php'; ?>
