<?php
// @generated b0634a721a2d3ec0cef984fe2c66a7ab by tools/location-pages/materialize.php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/locations.php';
$static_page = true;
$page_title = 'Emergency Ambulance in West Bengal - ' . PHONE_NUMBER;
$page_desc = '24/7 Emergency Ambulance in West Bengal (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.';
$page_tagline = 'Emergency Ambulance · West Bengal';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_canonical = '/ambulance/west-bengal/emergency-ambulance/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('west-bengal', 'state-service', null, 'emergency-ambulance') ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#breadcrumb',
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
        'name' => 'West Bengal',
        'item' => 'https://ncrambulance.in/ambulance/west-bengal/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'Emergency Ambulance in West Bengal',
        'item' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#service',
    'serviceType' => 'Emergency Ambulance',
    'name' => 'Emergency Ambulance in West Bengal',
    'category' => 'Emergency Medical Transportation',
    'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'West Bengal, India'],
      ['@type' => 'Place', 'name' => 'Alipurduar, West Bengal'],
      ['@type' => 'Place', 'name' => 'Bankura, West Bengal'],
      ['@type' => 'Place', 'name' => 'Birbhum, West Bengal'],
      ['@type' => 'Place', 'name' => 'Cooch Behar, West Bengal'],
      ['@type' => 'Place', 'name' => 'Dakshin Dinajpur, West Bengal'],
      ['@type' => 'Place', 'name' => 'Darjeeling, West Bengal'],
      ['@type' => 'Place', 'name' => 'Hooghly, West Bengal'],
      ['@type' => 'Place', 'name' => 'Howrah, West Bengal'],
      ['@type' => 'Place', 'name' => 'Jalpaiguri, West Bengal'],
      ['@type' => 'Place', 'name' => 'Jhargram, West Bengal'],
      ['@type' => 'Place', 'name' => 'Kalimpong, West Bengal'],
      ['@type' => 'Place', 'name' => 'Kolkata, West Bengal'],
      ['@type' => 'Place', 'name' => 'Malda, West Bengal'],
      ['@type' => 'Place', 'name' => 'Murshidabad, West Bengal'],
      ['@type' => 'Place', 'name' => 'Nadia, West Bengal'],
      ['@type' => 'Place', 'name' => 'North 24 Parganas, West Bengal'],
      ['@type' => 'Place', 'name' => 'Paschim Bardhaman, West Bengal'],
      ['@type' => 'Place', 'name' => 'Paschim Medinipur, West Bengal'],
      ['@type' => 'Place', 'name' => 'Purba Bardhaman, West Bengal'],
      ['@type' => 'Place', 'name' => 'Purba Medinipur, West Bengal'],
      ['@type' => 'Place', 'name' => 'Purulia, West Bengal'],
      ['@type' => 'Place', 'name' => 'South 24 Parganas, West Bengal'],
      ['@type' => 'Place', 'name' => 'Uttar Dinajpur, West Bengal'],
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
      'name' => 'Ambulance Services in West Bengal',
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
      'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/',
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
      'name' => 'Book Emergency Ambulance in West Bengal',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 Emergency Ambulance in West Bengal (all 23 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#howto',
    'name' => 'How to book Emergency Ambulance in West Bengal',
    'description' => 'Step-by-step guide to booking a 24/7 Emergency Ambulance in West Bengal via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share location & condition',
        'text' => 'Tell us the pickup point in West Bengal, the patient\'s condition and the destination hospital.',
        'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Ambulance confirmed',
        'text' => 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Safe transfer',
        'text' => 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.',
        'url' => 'https://ncrambulance.in/ambulance/west-bengal/emergency-ambulance/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'How do I book an emergency ambulance in West Bengal?',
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
        'name' => 'In which districts of West Bengal is the Emergency Ambulance available?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange the Emergency Ambulance in all 23 districts of West Bengal through partner operators. Pick your district from the list above or call ' . PHONE_DISPLAY . ' to check the nearest vehicle.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'west-bengal', 'district' => null, 'svc' => 'emergency-ambulance']];
include __DIR__ . '/../../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><a href="/ambulance/west-bengal/">West Bengal</a></li><li><span aria-current="page">Emergency Ambulance in West Bengal</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Emergency Ambulance · West Bengal</span>
        <h1 class="lp-h1">Emergency Ambulance in West Bengal</h1>
        <p class="lp-lead">Book an Emergency Ambulance anywhere in West Bengal through one 24/7 helpline.</p>
        <p class="lp-p">An emergency ambulance is the fastest way to move a patient who suddenly needs hospital care. One call to our helpline and we locate the nearest available ambulance in West Bengal, share the driver&#039;s number with you and stay on the line until the patient is on the way.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Emergency%20Ambulance%20in%20West%20Bengal" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 23 districts</span><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>Fare confirmed on call</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/emergency-ambulance.webp" alt="Emergency Ambulance in West Bengal — Emergency ambulance on the road" fetchpriority="high">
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
      <h2 class="lp-h2">Emergency Ambulance in every district of West Bengal</h2>
    </div>
          <div class="lp-division">
        <h3>Burdwan division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/west-bengal/birbhum/emergency-ambulance/">Emergency Ambulance in Birbhum</a></li><li><a href="/ambulance/west-bengal/hooghly/emergency-ambulance/">Emergency Ambulance in Hooghly</a></li><li><a href="/ambulance/west-bengal/paschim-bardhaman/emergency-ambulance/">Emergency Ambulance in Paschim Bardhaman</a></li><li><a href="/ambulance/west-bengal/purba-bardhaman/emergency-ambulance/">Emergency Ambulance in Purba Bardhaman</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Jalpaiguri division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/west-bengal/alipurduar/emergency-ambulance/">Emergency Ambulance in Alipurduar</a></li><li><a href="/ambulance/west-bengal/cooch-behar/emergency-ambulance/">Emergency Ambulance in Cooch Behar</a></li><li><a href="/ambulance/west-bengal/darjeeling/emergency-ambulance/">Emergency Ambulance in Darjeeling</a></li><li><a href="/ambulance/west-bengal/jalpaiguri/emergency-ambulance/">Emergency Ambulance in Jalpaiguri</a></li><li><a href="/ambulance/west-bengal/kalimpong/emergency-ambulance/">Emergency Ambulance in Kalimpong</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Malda division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/west-bengal/dakshin-dinajpur/emergency-ambulance/">Emergency Ambulance in Dakshin Dinajpur</a></li><li><a href="/ambulance/west-bengal/malda/emergency-ambulance/">Emergency Ambulance in Malda</a></li><li><a href="/ambulance/west-bengal/murshidabad/emergency-ambulance/">Emergency Ambulance in Murshidabad</a></li><li><a href="/ambulance/west-bengal/uttar-dinajpur/emergency-ambulance/">Emergency Ambulance in Uttar Dinajpur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Medinipur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/west-bengal/bankura/emergency-ambulance/">Emergency Ambulance in Bankura</a></li><li><a href="/ambulance/west-bengal/jhargram/emergency-ambulance/">Emergency Ambulance in Jhargram</a></li><li><a href="/ambulance/west-bengal/paschim-medinipur/emergency-ambulance/">Emergency Ambulance in Paschim Medinipur</a></li><li><a href="/ambulance/west-bengal/purba-medinipur/emergency-ambulance/">Emergency Ambulance in Purba Medinipur</a></li><li><a href="/ambulance/west-bengal/purulia/emergency-ambulance/">Emergency Ambulance in Purulia</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Presidency division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/west-bengal/howrah/emergency-ambulance/">Emergency Ambulance in Howrah</a></li><li><a href="/ambulance/west-bengal/kolkata/emergency-ambulance/">Emergency Ambulance in Kolkata</a></li><li><a href="/ambulance/west-bengal/nadia/emergency-ambulance/">Emergency Ambulance in Nadia</a></li><li><a href="/ambulance/west-bengal/north-24-parganas/emergency-ambulance/">Emergency Ambulance in North 24 Parganas</a></li><li><a href="/ambulance/west-bengal/south-24-parganas/emergency-ambulance/">Emergency Ambulance in South 24 Parganas</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Other services</span><h2 class="lp-h2">Other ambulance services in West Bengal</h2></div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/west-bengal/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in West Bengal</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in West Bengal</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in West Bengal</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in West Bengal</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in West Bengal</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in West Bengal</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/west-bengal/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in West Bengal</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Emergency Ambulance in West Bengal — FAQs</h2></div>
    <div class="lp-faq"><details><summary>How do I book an emergency ambulance in West Bengal?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Call <?= PHONE_DISPLAY ?> or message us on WhatsApp with the pickup location. Our dispatch desk confirms the nearest available ambulance and shares the driver&#039;s contact with you.</p></details><details><summary>What details should I keep ready?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>The exact pickup address or a landmark, the patient&#039;s condition, the hospital you prefer and a working mobile number. Sharing live location on WhatsApp helps the driver reach you faster.</p></details><details><summary>In which districts of West Bengal is the Emergency Ambulance available?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange the Emergency Ambulance in all 23 districts of West Bengal through partner operators. Pick your district from the list above or call <?= PHONE_DISPLAY ?> to check the nearest vehicle.</p></details></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 112. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in West Bengal right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20Emergency%20Ambulance%20in%20West%20Bengal" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../footer.php'; ?>
