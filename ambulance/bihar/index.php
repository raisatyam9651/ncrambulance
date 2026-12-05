<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/aiims.php';
$static_page   = true;
$page_title    = 'Bihar to Delhi Ambulance - ' . PHONE_NUMBER;
$page_desc     = '24/7 Bihar to Delhi Ambulance (all 38 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.';
$page_tagline  = 'Bihar → Delhi NCR';
$page_canonical = '/ambulance/bihar/';
$page_og_image = '/assets/img/icu-ambulance.webp';
$page_robots   = 'index, follow, max-image-preview:large';
$page_schema   = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/bihar/#breadcrumb',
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
        'name' => 'Outstation to Delhi Ambulance',
        'item' => 'https://ncrambulance.in/ambulance/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 3,
        'name' => 'Bihar to Delhi Ambulance',
        'item' => 'https://ncrambulance.in/ambulance/bihar/'
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/bihar/#service',
    'serviceType' => 'Bihar to Delhi Ambulance',
    'name' => 'Bihar to Delhi Ambulance in Bihar',
    'url' => 'https://ncrambulance.in/ambulance/bihar/',
    'provider' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'areaServed' => [
      [
        '@type' => 'AdministrativeArea',
        'name' => 'Bihar, India'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ara, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Araria, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Arwal, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Aurangabad, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Banka, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Begusarai, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bettiah, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bhagalpur, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Buxar, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Chhapra, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Darbhanga, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gaya, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gopalganj, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Jamui, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Jehanabad, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kaimur, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Katihar, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Khagaria, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kishanganj, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Lakhisarai, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Madhepura, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Madhubani, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Motihari, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Munger, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Muzaffarpur, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Nalanda, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Nawada, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Patna, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Purnia, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Saharsa, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Samastipur, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sasaram, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sheikhpura, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sheohar, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sitamarhi, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Siwan, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Supaul, Bihar'
      ],
      [
        '@type' => 'Place',
        'name' => 'Vaishali, Bihar'
      ]
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in Bihar',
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
      'serviceUrl' => 'https://ncrambulance.in/ambulance/bihar/',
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
    'description' => '24/7 Bihar to Delhi Ambulance (all 38 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.'
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'How do I book an ambulance from Bihar to Delhi?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Call ' . PHONE_DISPLAY . ' or message us on WhatsApp with your district, pickup hospital or home address, the patient\'s condition, and the destination hospital in Delhi NCR. Our dispatch desk matches the closest suitable ICU, ventilator, oxygen or BLS ambulance and confirms the fare upfront.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Which hospitals in Delhi NCR do you transfer Bihar patients to?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We transfer patients directly to AIIMS New Delhi, Safdarjung Hospital, Dr. RML Hospital, Sir Ganga Ram Hospital, Indraprastha Apollo, Max / BLK-Max, Fortis Hospitals, Medanta Gurugram, and any other hospital or residence in Delhi NCR.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Which ambulance types are available from Bihar to Delhi?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'We arrange ICU ambulances, ventilator ambulances, oxygen-equipped BLS ambulances, ALS (Advanced Life Support) ambulances, cardiac ambulances, and bed-to-bed air ambulances from all 38 districts of Bihar.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Is a doctor or paramedic provided for long-distance transfers from Bihar?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. Depending on the patient\'s stability, a trained critical-care paramedic, ICU nurse, or doctor can travel with the patient on request.'
        ]
      ]
    ]
  ]
];
$AREAS         = aiims_areas_context('bihar');
include __DIR__ . '/../../header.php';
?>
<main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Outstation to Delhi Ambulance</a></li><li><span aria-current="page">Bihar to Delhi Ambulance</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>24×7 Dispatch · Bihar → Delhi NCR</span>
        <h1 class="lp-h1">Bihar to Delhi Ambulance Service</h1>
        <p class="lp-lead">24/7 intercity ambulance booking from all 38 districts of Bihar to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Max, Fortis and Medanta.</p>
        <p class="lp-p">Call <?= e(PHONE_DISPLAY) ?> from anywhere in Bihar. Our team coordinates bed-to-bed hospital or home pickup, confirms oxygen and ventilator readiness, and shares the driver&#039;s details and fare upfront.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance from Bihar to Delhi hospital')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 38 districts</span><span class="lp-chip"><b></b>AIIMS, Safdarjung &amp; RML</span><span class="lp-chip"><b></b>Medanta, Max, Fortis &amp; Apollo</span><span class="lp-chip"><b></b>ICU &amp; ventilator</span><span class="lp-chip"><b></b>Air ambulance</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/icu-ambulance.webp" alt="Bihar to Delhi ICU ambulance" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="priority-routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">High-demand corridors</span>
      <h2 class="lp-h2">Major Bihar to Delhi ambulance routes</h2>
      <p class="lp-p">Select your city or district for corridor, equipment, airport and Delhi hospital transfer details.</p>
    </div>
    <ul class="lp-links">
              <li><a href="/ambulance/bihar/patna-to-delhi-ambulance/">Patna to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/gaya-to-delhi-ambulance/">Gaya to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/muzaffarpur-to-delhi-ambulance/">Muzaffarpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/darbhanga-to-delhi-ambulance/">Darbhanga to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/siwan-to-delhi-ambulance/">Siwan to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/gopalganj-to-delhi-ambulance/">Gopalganj to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/chhapra-to-delhi-ambulance/">Chhapra to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/motihari-to-delhi-ambulance/">Motihari to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/bettiah-to-delhi-ambulance/">Bettiah to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/madhubani-to-delhi-ambulance/">Madhubani to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/samastipur-to-delhi-ambulance/">Samastipur to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/begusarai-to-delhi-ambulance/">Begusarai to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/bhagalpur-to-delhi-ambulance/">Bhagalpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/purnia-to-delhi-ambulance/">Purnia to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/katihar-to-delhi-ambulance/">Katihar to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/araria-to-delhi-ambulance/">Araria to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/sitamarhi-to-delhi-ambulance/">Sitamarhi to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/nalanda-to-delhi-ambulance/">Nalanda to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/ara-to-delhi-ambulance/">Ara to Delhi ambulance</a></li>
              <li><a href="/ambulance/bihar/sasaram-to-delhi-ambulance/">Sasaram to Delhi ambulance</a></li>
          </ul>
  </div>
</section>

<section class="lp-section" id="all-districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">All 38 districts</span>
      <h2 class="lp-h2">Every district in Bihar to Delhi NCR hospitals</h2>
      <p class="lp-p">Choose any district below for 24/7 ICU, ventilator, oxygen, cardiac and air ambulance booking to AIIMS and other Delhi hospitals.</p>
    </div>
    <ul class="lp-dlist">
              <li>
          <a href="/ambulance/bihar/ara-to-delhi-ambulance/">Ara to Delhi ambulance</a> <small>(Bhojpur)</small>        </li>
              <li>
          <a href="/ambulance/bihar/araria-to-delhi-ambulance/">Araria to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/arwal-to-delhi-ambulance/">Arwal to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/aurangabad-to-delhi-ambulance/">Aurangabad to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/banka-to-delhi-ambulance/">Banka to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/begusarai-to-delhi-ambulance/">Begusarai to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/bettiah-to-delhi-ambulance/">Bettiah to Delhi ambulance</a> <small>(West Champaran)</small>        </li>
              <li>
          <a href="/ambulance/bihar/bhagalpur-to-delhi-ambulance/">Bhagalpur to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/buxar-to-delhi-ambulance/">Buxar to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/chhapra-to-delhi-ambulance/">Chhapra to Delhi ambulance</a> <small>(Saran)</small>        </li>
              <li>
          <a href="/ambulance/bihar/darbhanga-to-delhi-ambulance/">Darbhanga to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/gaya-to-delhi-ambulance/">Gaya to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/gopalganj-to-delhi-ambulance/">Gopalganj to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/jamui-to-delhi-ambulance/">Jamui to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/jehanabad-to-delhi-ambulance/">Jehanabad to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/kaimur-to-delhi-ambulance/">Kaimur to Delhi ambulance</a> <small>(Bhabua)</small>        </li>
              <li>
          <a href="/ambulance/bihar/katihar-to-delhi-ambulance/">Katihar to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/khagaria-to-delhi-ambulance/">Khagaria to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/kishanganj-to-delhi-ambulance/">Kishanganj to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/lakhisarai-to-delhi-ambulance/">Lakhisarai to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/madhepura-to-delhi-ambulance/">Madhepura to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/madhubani-to-delhi-ambulance/">Madhubani to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/motihari-to-delhi-ambulance/">Motihari to Delhi ambulance</a> <small>(East Champaran)</small>        </li>
              <li>
          <a href="/ambulance/bihar/munger-to-delhi-ambulance/">Munger to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/muzaffarpur-to-delhi-ambulance/">Muzaffarpur to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/nalanda-to-delhi-ambulance/">Nalanda to Delhi ambulance</a> <small>(Bihar Sharif)</small>        </li>
              <li>
          <a href="/ambulance/bihar/nawada-to-delhi-ambulance/">Nawada to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/patna-to-delhi-ambulance/">Patna to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/purnia-to-delhi-ambulance/">Purnia to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/saharsa-to-delhi-ambulance/">Saharsa to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/samastipur-to-delhi-ambulance/">Samastipur to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/sasaram-to-delhi-ambulance/">Sasaram to Delhi ambulance</a> <small>(Rohtas)</small>        </li>
              <li>
          <a href="/ambulance/bihar/sheikhpura-to-delhi-ambulance/">Sheikhpura to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/sheohar-to-delhi-ambulance/">Sheohar to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/sitamarhi-to-delhi-ambulance/">Sitamarhi to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/siwan-to-delhi-ambulance/">Siwan to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/supaul-to-delhi-ambulance/">Supaul to Delhi ambulance</a>        </li>
              <li>
          <a href="/ambulance/bihar/vaishali-to-delhi-ambulance/">Vaishali to Delhi ambulance</a> <small>(Hajipur)</small>        </li>
          </ul>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Choosing the right ambulance from Bihar to Delhi</h2>
    </div>
    <div class="lp-table-wrap"><table class="lp-table"><thead><tr><th>Ambulance</th><th>Best for</th><th>Typically on board</th></tr></thead><tbody><tr><td>BLS Ambulance</td><td>Stable patients, admissions, discharges, check-ups</td><td>Stretcher, oxygen, first-aid, trained attendant</td></tr><tr><td>ALS Ambulance</td><td>Serious emergencies, patients who may deteriorate</td><td>Cardiac monitor, defibrillator, airway kit, paramedic</td></tr><tr><td>Cardiac Ambulance</td><td>Suspected heart attack, rhythm problems</td><td>ECG / monitor, defibrillator, cardiac medicines</td></tr><tr><td>ICU Ambulance</td><td>Critical patients, ICU-to-ICU transfers</td><td>Monitor, ventilator, infusion pumps, critical-care crew</td></tr><tr><td>Ventilator Ambulance</td><td>Patients who need breathing support</td><td>Transport ventilator, monitor, suction, oxygen backup</td></tr><tr><td>Air Ambulance</td><td>Long-distance critical transfers</td><td>Aircraft with ICU set-up, doctor, ground ambulances both ends</td></tr><tr><td>Patient Transfer</td><td>Planned hospital-to-hospital or inter-city moves</td><td>Vehicle type matched to the patient</td></tr></tbody></table></div>    <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Delhi NCR Hospitals</span>
      <h2 class="lp-h2">Delhi &amp; NCR hospitals we transfer Bihar patients to</h2>
    </div>
    <div class="lp-grid">
              <div class="lp-panel">
          <h3 class="lp-h3">AIIMS New Delhi</h3>
          <p class="lp-note lp-hosp-area">Ansari Nagar, Ring Road, South Delhi</p>
          <p class="lp-p lp-hosp-note">Direct drops at JPNATC Trauma Centre, CN Centre (Cardio-Neuro), BRAIRCH Cancer Centre and Main Hospital.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Safdarjung Hospital</h3>
          <p class="lp-note lp-hosp-area">Ansari Nagar West, Ring Road (Opposite AIIMS)</p>
          <p class="lp-p lp-hosp-note">24/7 emergency, burns, trauma, orthopaedics and ICU patient transfers right across from AIIMS.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Dr. RML Hospital</h3>
          <p class="lp-note lp-hosp-area">Baba Kharak Singh Marg, Connaught Place, New Delhi</p>
          <p class="lp-p lp-hosp-note">Critical-care, neuro, cardiology and emergency admissions at Ram Manohar Lohia Hospital.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Sir Ganga Ram Hospital</h3>
          <p class="lp-note lp-hosp-area">Old Rajinder Nagar, Central Delhi</p>
          <p class="lp-p lp-hosp-note">Long-distance ICU, ventilator, liver/kidney transplant and multi-speciality referrals to SGRH.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Indraprastha Apollo Hospital</h3>
          <p class="lp-note lp-hosp-area">Sarita Vihar, Mathura Road, South Delhi</p>
          <p class="lp-p lp-hosp-note">Cardiac, oncology, neuro and transplant bed-to-bed ICU transfers to Apollo New Delhi.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Max Super Speciality Hospital</h3>
          <p class="lp-note lp-hosp-area">Saket, BLK-Max Pusa Road, Patparganj &amp; Vaishali</p>
          <p class="lp-p lp-hosp-note">Planned and emergency ICU, cardiac and surgical patient transfers to Max &amp; BLK-Max hospitals.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Fortis Hospital Delhi NCR</h3>
          <p class="lp-note lp-hosp-area">Escorts Okhla, Vasant Kunj, Shalimar Bagh, Noida &amp; Gurugram</p>
          <p class="lp-p lp-hosp-note">Cardiac and critical-care intercity ambulance transfers to Fortis centres across Delhi NCR.</p>
        </div>
              <div class="lp-panel">
          <h3 class="lp-h3">Medanta – The Medicity</h3>
          <p class="lp-note lp-hosp-area">Sector 38, Gurugram, Delhi NCR</p>
          <p class="lp-p lp-hosp-note">Direct intercity ICU, ventilator and organ-transplant transfers to Medanta Gurugram.</p>
        </div>
          </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Bihar to Delhi ambulance — FAQs</h2></div>
    <div class="lp-faq"><details><summary>How do I book an ambulance from Bihar to Delhi?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Call <?= e(PHONE_DISPLAY) ?> or message us on WhatsApp with your district, pickup hospital or home address, the patient&#039;s condition, and the destination hospital in Delhi NCR. Our dispatch desk matches the closest suitable ICU, ventilator, oxygen or BLS ambulance and confirms the fare upfront.</p></details><details><summary>Which hospitals in Delhi NCR do you transfer Bihar patients to?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We transfer patients directly to AIIMS New Delhi, Safdarjung Hospital, Dr. RML Hospital, Sir Ganga Ram Hospital, Indraprastha Apollo, Max / BLK-Max, Fortis Hospitals, Medanta Gurugram, and any other hospital or residence in Delhi NCR.</p></details><details><summary>Which ambulance types are available from Bihar to Delhi?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>We arrange ICU ambulances, ventilator ambulances, oxygen-equipped BLS ambulances, ALS (Advanced Life Support) ambulances, cardiac ambulances, and bed-to-bed air ambulances from all 38 districts of Bihar.</p></details><details><summary>Is a doctor or paramedic provided for long-distance transfers from Bihar?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. Depending on the patient&#039;s stability, a trained critical-care paramedic, ICU nurse, or doctor can travel with the patient on request.</p></details></div>  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Bihar to Delhi right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance from Bihar to Delhi hospital')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../footer.php'; ?>
