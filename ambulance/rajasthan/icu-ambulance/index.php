<?php
// @generated f2a5fc579af46338828a31f65c803537 by tools/location-pages/materialize.php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../inc/locations.php';
$static_page = true;
$page_title = 'ICU Ambulance in Rajasthan - ' . PHONE_NUMBER;
$page_desc = '24/7 ICU Ambulance in Rajasthan (all 41 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.';
$page_tagline = 'ICU Ambulance · Rajasthan';
$page_og_image = '/assets/img/icu-ambulance.webp';
$page_canonical = '/ambulance/rajasthan/icu-ambulance/';
// noindex until this page's release date (data/release-schedule.php)
$page_robots = loc_is_indexable('rajasthan', 'state-service', null, 'icu-ambulance') ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$page_schema = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#breadcrumb',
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
        'name' => 'Rajasthan',
        'item' => 'https://ncrambulance.in/ambulance/rajasthan/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'ICU Ambulance in Rajasthan',
        'item' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#service',
    'serviceType' => 'ICU Ambulance',
    'name' => 'ICU Ambulance in Rajasthan',
    'category' => 'Emergency Medical Transportation',
    'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/',
    'provider' => ['@id' => 'https://ncrambulance.in/#organization'],
    'areaServed' => [
      ['@type' => 'AdministrativeArea', 'name' => 'Rajasthan, India'],
      ['@type' => 'Place', 'name' => 'Ajmer, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Alwar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Balotra, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Banswara, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Baran, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Barmer, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Beawar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Bharatpur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Bhilwara, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Bikaner, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Bundi, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Chittorgarh, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Churu, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Dausa, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Deeg, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Dholpur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Didwana-Kuchaman, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Dungarpur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Hanumangarh, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jaipur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jaisalmer, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jalore, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jhalawar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jhunjhunu, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Jodhpur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Karauli, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Khairthal-Tijara, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Kota, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Kotputli-Behror, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Nagaur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Pali, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Phalodi, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Pratapgarh, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Rajsamand, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Salumbar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Sawai Madhopur, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Sikar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Sirohi, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Sri Ganganagar, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Tonk, Rajasthan'],
      ['@type' => 'Place', 'name' => 'Udaipur, Rajasthan'],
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
      'name' => 'Ambulance Services in Rajasthan',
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
      'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/',
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/',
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
      'name' => 'Book ICU Ambulance in Rajasthan',
      'target' => 'tel:' . PHONE_TEL,
    ],
    'description' => '24/7 ICU Ambulance in Rajasthan (all 41 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'HowTo',
    '@id' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#howto',
    'name' => 'How to book ICU Ambulance in Rajasthan',
    'description' => 'Step-by-step guide to booking a 24/7 ICU Ambulance in Rajasthan via NCR Ambulance (' . PHONE_DISPLAY . ').',
    'totalTime' => 'PT5M',
    'step' => [
      [
        '@type' => 'HowToStep',
        'position' => 1,
        'name' => 'Call or WhatsApp',
        'text' => 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.',
        'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 2,
        'name' => 'Share location & condition',
        'text' => 'Tell us the pickup point in Rajasthan, the patient\'s condition and the destination hospital.',
        'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 3,
        'name' => 'Ambulance confirmed',
        'text' => 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.',
        'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#book-steps',
      ],
      [
        '@type' => 'HowToStep',
        'position' => 4,
        'name' => 'Safe transfer',
        'text' => 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.',
        'url' => 'https://ncrambulance.in/ambulance/rajasthan/icu-ambulance/#book-steps',
      ],
    ],
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'Is a doctor available in the ICU ambulance from Rajasthan?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'A doctor or critical-care paramedic can be arranged on request, subject to availability. Tell our dispatch desk the patient\'s condition so we can match the right crew.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'Can an ICU ambulance be booked for an inter-city transfer?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. ICU ambulances are commonly booked from Rajasthan to larger cities for specialist treatment. Share the pickup and destination hospital and we will confirm the vehicle and crew.',
        ],
      ],
      [
        '@type' => 'Question',
        'name' => 'In which districts of Rajasthan is the ICU Ambulance available?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange the ICU Ambulance in all 41 districts of Rajasthan through partner operators. Pick your district from the list above or call ' . PHONE_DISPLAY . ' to check the nearest vehicle.',
        ],
      ],
    ],
  ],
];
$AREAS = ['ctx' => ['state' => 'rajasthan', 'district' => null, 'svc' => 'icu-ambulance']];
include __DIR__ . '/../../../header.php';
?><main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><a href="/ambulance/rajasthan/">Rajasthan</a></li><li><span aria-current="page">ICU Ambulance in Rajasthan</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>ICU Ambulance · Rajasthan</span>
        <h1 class="lp-h1">ICU Ambulance in Rajasthan</h1>
        <p class="lp-lead">Book an ICU Ambulance anywhere in Rajasthan through one 24/7 helpline.</p>
        <p class="lp-p">An ICU ambulance is a moving critical-care unit. It is used when a patient in Rajasthan needs continuous monitoring and life support during the journey — for example a transfer from a district hospital to a tertiary care centre.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20ICU%20Ambulance%20in%20Rajasthan" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 41 districts</span><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>Fare confirmed on call</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/icu-ambulance.webp" alt="ICU Ambulance in Rajasthan — ICU ambulance interior with stretcher and monitoring equipment" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">When to book an ICU Ambulance</h2>
      <ul class="lp-checks"><li>Shifting a critical patient from one ICU to another</li><li>Patients on oxygen or ventilator support</li><li>Unstable blood pressure, heart rhythm or breathing</li><li>Post-surgery transfers that need monitoring</li><li>Long-distance transfers to a bigger city hospital</li></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Typically on board</h3>
      <ul class="lp-checks"><li>Multi-para cardiac monitor</li><li>Transport ventilator</li><li>Defibrillator</li><li>Syringe / infusion pumps</li><li>Suction &amp; oxygen</li><li>Doctor or critical-care paramedic (on request)</li></ul>
      <p class="lp-note">Equipment varies by vehicle and operator — we confirm it on the call.</p>
    </div>
  </div>
</section>

<section class="lp-section" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">ICU Ambulance in every district of Rajasthan</h2>
    </div>
          <div class="lp-division">
        <h3>Ajmer division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/ajmer/icu-ambulance/">ICU Ambulance in Ajmer</a></li><li><a href="/ambulance/rajasthan/beawar/icu-ambulance/">ICU Ambulance in Beawar</a></li><li><a href="/ambulance/rajasthan/bhilwara/icu-ambulance/">ICU Ambulance in Bhilwara</a></li><li><a href="/ambulance/rajasthan/didwana-kuchaman/icu-ambulance/">ICU Ambulance in Didwana-Kuchaman</a></li><li><a href="/ambulance/rajasthan/nagaur/icu-ambulance/">ICU Ambulance in Nagaur</a></li><li><a href="/ambulance/rajasthan/tonk/icu-ambulance/">ICU Ambulance in Tonk</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Bharatpur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/bharatpur/icu-ambulance/">ICU Ambulance in Bharatpur</a></li><li><a href="/ambulance/rajasthan/deeg/icu-ambulance/">ICU Ambulance in Deeg</a></li><li><a href="/ambulance/rajasthan/dholpur/icu-ambulance/">ICU Ambulance in Dholpur</a></li><li><a href="/ambulance/rajasthan/karauli/icu-ambulance/">ICU Ambulance in Karauli</a></li><li><a href="/ambulance/rajasthan/sawai-madhopur/icu-ambulance/">ICU Ambulance in Sawai Madhopur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Bikaner division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/bikaner/icu-ambulance/">ICU Ambulance in Bikaner</a></li><li><a href="/ambulance/rajasthan/churu/icu-ambulance/">ICU Ambulance in Churu</a></li><li><a href="/ambulance/rajasthan/hanumangarh/icu-ambulance/">ICU Ambulance in Hanumangarh</a></li><li><a href="/ambulance/rajasthan/sri-ganganagar/icu-ambulance/">ICU Ambulance in Sri Ganganagar</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Jaipur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/alwar/icu-ambulance/">ICU Ambulance in Alwar</a></li><li><a href="/ambulance/rajasthan/dausa/icu-ambulance/">ICU Ambulance in Dausa</a></li><li><a href="/ambulance/rajasthan/jaipur/icu-ambulance/">ICU Ambulance in Jaipur</a></li><li><a href="/ambulance/rajasthan/jhunjhunu/icu-ambulance/">ICU Ambulance in Jhunjhunu</a></li><li><a href="/ambulance/rajasthan/khairthal-tijara/icu-ambulance/">ICU Ambulance in Khairthal-Tijara</a></li><li><a href="/ambulance/rajasthan/kotputli-behror/icu-ambulance/">ICU Ambulance in Kotputli-Behror</a></li><li><a href="/ambulance/rajasthan/sikar/icu-ambulance/">ICU Ambulance in Sikar</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Jodhpur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/balotra/icu-ambulance/">ICU Ambulance in Balotra</a></li><li><a href="/ambulance/rajasthan/barmer/icu-ambulance/">ICU Ambulance in Barmer</a></li><li><a href="/ambulance/rajasthan/jaisalmer/icu-ambulance/">ICU Ambulance in Jaisalmer</a></li><li><a href="/ambulance/rajasthan/jalore/icu-ambulance/">ICU Ambulance in Jalore</a></li><li><a href="/ambulance/rajasthan/jodhpur/icu-ambulance/">ICU Ambulance in Jodhpur</a></li><li><a href="/ambulance/rajasthan/pali/icu-ambulance/">ICU Ambulance in Pali</a></li><li><a href="/ambulance/rajasthan/phalodi/icu-ambulance/">ICU Ambulance in Phalodi</a></li><li><a href="/ambulance/rajasthan/sirohi/icu-ambulance/">ICU Ambulance in Sirohi</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Kota division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/baran/icu-ambulance/">ICU Ambulance in Baran</a></li><li><a href="/ambulance/rajasthan/bundi/icu-ambulance/">ICU Ambulance in Bundi</a></li><li><a href="/ambulance/rajasthan/jhalawar/icu-ambulance/">ICU Ambulance in Jhalawar</a></li><li><a href="/ambulance/rajasthan/kota/icu-ambulance/">ICU Ambulance in Kota</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Udaipur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/rajasthan/banswara/icu-ambulance/">ICU Ambulance in Banswara</a></li><li><a href="/ambulance/rajasthan/chittorgarh/icu-ambulance/">ICU Ambulance in Chittorgarh</a></li><li><a href="/ambulance/rajasthan/dungarpur/icu-ambulance/">ICU Ambulance in Dungarpur</a></li><li><a href="/ambulance/rajasthan/pratapgarh/icu-ambulance/">ICU Ambulance in Pratapgarh</a></li><li><a href="/ambulance/rajasthan/rajsamand/icu-ambulance/">ICU Ambulance in Rajsamand</a></li><li><a href="/ambulance/rajasthan/salumbar/icu-ambulance/">ICU Ambulance in Salumbar</a></li><li><a href="/ambulance/rajasthan/udaipur/icu-ambulance/">ICU Ambulance in Udaipur</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Other services</span><h2 class="lp-h2">Other ambulance services in Rajasthan</h2></div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/rajasthan/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in Rajasthan</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Rajasthan</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Rajasthan</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Rajasthan</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Rajasthan</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in Rajasthan</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/rajasthan/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Rajasthan</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">ICU Ambulance in Rajasthan — FAQs</h2></div>
    <div class="lp-faq"><details><summary>Is a doctor available in the ICU ambulance from Rajasthan?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>A doctor or critical-care paramedic can be arranged on request, subject to availability. Tell our dispatch desk the patient&#039;s condition so we can match the right crew.</p></details><details><summary>Can an ICU ambulance be booked for an inter-city transfer?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. ICU ambulances are commonly booked from Rajasthan to larger cities for specialist treatment. Share the pickup and destination hospital and we will confirm the vehicle and crew.</p></details><details><summary>In which districts of Rajasthan is the ICU Ambulance available?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange the ICU Ambulance in all 41 districts of Rajasthan through partner operators. Pick your district from the list above or call <?= PHONE_DISPLAY ?> to check the nearest vehicle.</p></details></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Rajasthan right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= PHONE_DISPLAY ?></a><a class="btn btn-wa" href="https://wa.me/<?= WHATSAPP_DIGITS ?>?text=Hi%2C%20I%20need%20an%20ICU%20Ambulance%20in%20Rajasthan" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../footer.php'; ?>
