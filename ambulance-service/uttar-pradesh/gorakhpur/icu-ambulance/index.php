<?php
require_once __DIR__ . '/../../../../config.php';
require_once __DIR__ . '/../../../../inc/locations.php';
$static_page   = true;
$page_title    = 'ICU Ambulance in Gorakhpur - ' . PHONE_NUMBER;
$page_desc     = '24/7 ICU Ambulance in Gorakhpur, Uttar Pradesh. Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call. Areas: Golghar, Gorakhnath.';
$page_tagline  = 'ICU Ambulance · Gorakhpur';
$page_canonical = '/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/';
$page_og_image = '/assets/img/icu-ambulance.webp';
$page_robots   = 'index, follow, max-image-preview:large';
$page_schema   = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/#breadcrumb',
    'itemListElement' => [
      [
        '@type' => 'ListItem',
        'position' => 1,
        'name' => 'Home',
        'item' => 'https://ncrambulance.in/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'Locations',
        'item' => 'https://ncrambulance.in/ambulance-service/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 3,
        'name' => 'Uttar Pradesh',
        'item' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => 'Gorakhpur',
        'item' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 5,
        'name' => 'ICU Ambulance in Gorakhpur',
        'item' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/'
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/#service',
    'serviceType' => 'ICU Ambulance',
    'name' => 'ICU Ambulance in Gorakhpur, Uttar Pradesh',
    'url' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/',
    'provider' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'areaServed' => [
      [
        '@type' => 'AdministrativeArea',
        'name' => 'Gorakhpur, Uttar Pradesh, India'
      ],
      [
        '@type' => 'Place',
        'name' => 'Golghar, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gorakhnath, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Medical College Road, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Rapti Nagar, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Shahpur, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Taramandal, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Betiahata, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mohaddipur, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kunraghat, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Rustampur, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sahjanwa, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Chauri Chaura, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Campierganj, Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bansgaon, Gorakhpur, Uttar Pradesh'
      ]
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in Gorakhpur, Uttar Pradesh',
      'itemListElement' => [
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Emergency Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'ICU Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Ventilator Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'ALS Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'BLS / Oxygen Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Cardiac Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Neonatal Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Air Ambulance'
          ]
        ],
        [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Patient Transfer Ambulance'
          ]
        ]
      ]
    ],
    'availableChannel' => [
      '@type' => 'ServiceChannel',
      'serviceUrl' => 'https://ncrambulance.in/ambulance-service/uttar-pradesh/gorakhpur/icu-ambulance/',
      'availableLanguage' => [
        'English',
        'Hindi'
      ],
      'servicePhone' => [
        '@type' => 'ContactPoint',
        'telephone' => '+91' . PHONE_NUMBER,
        'contactType' => 'emergency',
        'areaServed' => 'IN',
        'availableLanguage' => [
          'English',
          'Hindi'
        ],
        'hoursAvailable' => [
          '@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday'
          ],
          'opens' => '00:00',
          'closes' => '23:59'
        ]
      ]
    ],
    'description' => '24/7 ICU Ambulance in Gorakhpur, Uttar Pradesh. Call or WhatsApp ' . PHONE_DISPLAY . ' for fast dispatch, trained crew & fare confirmed on call. Areas: Golghar, Gorakhnath.'
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'Is a doctor available in the ICU ambulance from Gorakhpur?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'A doctor or critical-care paramedic can be arranged on request, subject to availability. Tell our dispatch desk the patient\'s condition so we can match the right crew.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Can an ICU ambulance be booked for an inter-city transfer?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. ICU ambulances are commonly booked from Gorakhpur to larger cities for specialist treatment. Share the pickup and destination hospital and we will confirm the vehicle and crew.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'What is the ICU Ambulance fare in Gorakhpur?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'The fare depends on the distance, the equipment needed and whether a doctor travels with the patient. We share the complete fare on the call before dispatch — there is nothing to pay for asking.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Is ICU Ambulance booking available 24/7 in Gorakhpur?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes, the helpline ' . PHONE_DISPLAY . ' works 24 hours a day, every day. Availability of a specific vehicle depends on partner operators near your pickup point in Gorakhpur; we confirm it before sending the ambulance.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Can an ICU Ambulance take the patient from Gorakhpur to Lucknow?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. Transfers from Gorakhpur to Lucknow and Delhi can be arranged. Share the destination hospital and the patient\'s condition so we can plan oxygen, equipment and crew for the journey.'
        ]
      ]
    ]
  ]
];
$AREAS         = loc_areas_for_state('uttar-pradesh', 'icu-ambulance', 'gorakhpur');
include __DIR__ . '/../../../../header.php';
?>
<main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance-service/">Locations</a></li><li><a href="/ambulance-service/uttar-pradesh/">Uttar Pradesh</a></li><li><a href="/ambulance-service/uttar-pradesh/gorakhpur/">Gorakhpur</a></li><li><span aria-current="page">ICU Ambulance in Gorakhpur</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>ICU Ambulance · Gorakhpur</span>
        <h1 class="lp-h1">ICU Ambulance in Gorakhpur</h1>
        <p class="lp-lead">ICU Ambulance for Gorakhpur and nearby districts — one call, the right equipment and a trained crew.</p>
        <p class="lp-p">An ICU ambulance is a moving critical-care unit. It is used when a patient in Gorakhpur needs continuous monitoring and life support during the journey — for example a transfer from a district hospital to a tertiary care centre.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ICU Ambulance in Gorakhpur, Uttar Pradesh')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>24/7 booking</span><span class="lp-chip"><b></b>Fare confirmed on call</span><span class="lp-chip"><b></b>Trained crew</span><span class="lp-chip"><b></b>Inter-city transfers</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/icu-ambulance.webp" alt="ICU Ambulance in Gorakhpur — ICU ambulance interior with stretcher and monitoring equipment" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">When it is needed</span>
      <h2 class="lp-h2">When to book an ICU Ambulance in Gorakhpur</h2>
      <p class="lp-p">Typical situations where families in Gorakhpur ask for this ambulance:</p>
      <ul class="lp-checks"><li>Shifting a critical patient from one ICU to another</li><li>Patients on oxygen or ventilator support</li><li>Unstable blood pressure, heart rhythm or breathing</li><li>Post-surgery transfers that need monitoring</li><li>Long-distance transfers to a bigger city hospital</li></ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Typically on board</h3>
      <ul class="lp-checks"><li>Multi-para cardiac monitor</li><li>Transport ventilator</li><li>Defibrillator</li><li>Syringe / infusion pumps</li><li>Suction &amp; oxygen</li><li>Doctor or critical-care paramedic (on request)</li></ul>
      <p class="lp-note">Equipment varies by vehicle and operator. Tell us the patient's condition and we will confirm exactly what will be on board.</p>
    </div>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/dispatch-desk.webp" alt="Dispatch desk arranging an ICU Ambulance in Gorakhpur" loading="lazy"></div>
    <div>
      <span class="lp-eyebrow">Coverage</span>
      <h2 class="lp-h2">ICU Ambulance coverage in Gorakhpur</h2>
      <ul class="lp-facts">
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#047857" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/></svg><span><strong>Pickup anywhere in Gorakhpur district</strong> — Gorakhpur town, hospitals, homes and highways (Gorakhpur division, Uttar Pradesh).</span></li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><span><strong>Local areas &amp; towns covered:</strong> Golghar, Gorakhnath, Medical College Road, Rapti Nagar, Shahpur, Taramandal, Betiahata, Mohaddipur, Kunraghat, Rustampur, Sahjanwa, Chauri Chaura, Campierganj, Bansgaon.</span></li>        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></svg><span><strong>Common destinations:</strong> Gorakhpur — AIIMS Gorakhpur and BRD Medical College and Lucknow — KGMU, SGPGIMS and Dr. RML Institute of Medical Sciences.</span></li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg><span><strong>Nearest airport:</strong> Gorakhpur or Kushinagar.</span></li>        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><span><strong>ICU Ambulance in nearby districts:</strong> <a href="/ambulance-service/uttar-pradesh/deoria/icu-ambulance/" class="lp-link--med">Deoria</a>, <a href="/ambulance-service/uttar-pradesh/kushinagar/icu-ambulance/" class="lp-link--med">Kushinagar</a>, <a href="/ambulance-service/uttar-pradesh/maharajganj/icu-ambulance/" class="lp-link--med">Maharajganj</a>.</span></li>
      </ul>
      <p class="lp-p">Also see: <a href="/ambulance-service/uttar-pradesh/gorakhpur/" class="lp-link">all ambulance services in Gorakhpur</a> · <a href="/ambulance-service/uttar-pradesh/icu-ambulance/" class="lp-link">ICU Ambulance in Uttar Pradesh</a></p>
      <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Other services</span>
      <h2 class="lp-h2">Other ambulance services in Gorakhpur</h2>
    </div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in Gorakhpur</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Gorakhpur</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Gorakhpur</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Gorakhpur</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Gorakhpur</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in Gorakhpur</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance-service/uttar-pradesh/gorakhpur/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Gorakhpur</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">How it works</span>
      <h2 class="lp-h2">How to book an ICU Ambulance in Gorakhpur</h2>
    </div>
    <div class="lp-steps"><div class="lp-step"><h3 class="lp-h3">Call or WhatsApp</h3><p>Call <?= e(PHONE_DISPLAY) ?> or send a WhatsApp message. The helpline is answered 24 hours a day.</p></div><div class="lp-step"><h3 class="lp-h3">Share location &amp; condition</h3><p>Tell us the pickup point in Gorakhpur, the patient&#039;s condition and the destination hospital.</p></div><div class="lp-step"><h3 class="lp-h3">Ambulance confirmed</h3><p>We confirm the nearest suitable ambulance, the fare and the driver&#039;s contact number before dispatch.</p></div><div class="lp-step"><h3 class="lp-h3">Safe transfer</h3><p>The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.</p></div></div>  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">FAQs</span>
      <h2 class="lp-h2">ICU Ambulance in Gorakhpur — FAQs</h2>
    </div>
    <div class="lp-faq"><details><summary>Is a doctor available in the ICU ambulance from Gorakhpur?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>A doctor or critical-care paramedic can be arranged on request, subject to availability. Tell our dispatch desk the patient&#039;s condition so we can match the right crew.</p></details><details><summary>Can an ICU ambulance be booked for an inter-city transfer?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. ICU ambulances are commonly booked from Gorakhpur to larger cities for specialist treatment. Share the pickup and destination hospital and we will confirm the vehicle and crew.</p></details><details><summary>What is the ICU Ambulance fare in Gorakhpur?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>The fare depends on the distance, the equipment needed and whether a doctor travels with the patient. We share the complete fare on the call before dispatch — there is nothing to pay for asking.</p></details><details><summary>Is ICU Ambulance booking available 24/7 in Gorakhpur?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes, the helpline <?= e(PHONE_DISPLAY) ?> works 24 hours a day, every day. Availability of a specific vehicle depends on partner operators near your pickup point in Gorakhpur; we confirm it before sending the ambulance.</p></details><details><summary>Can an ICU Ambulance take the patient from Gorakhpur to Lucknow?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. Transfers from Gorakhpur to Lucknow and Delhi can be arranged. Share the destination hospital and the patient&#039;s condition so we can plan oxygen, equipment and crew for the journey.</p></details></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Gorakhpur right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ICU Ambulance in Gorakhpur, Uttar Pradesh')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../../../footer.php'; ?>
