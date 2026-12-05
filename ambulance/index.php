<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/aiims.php';
$static_page   = true;
$page_title    = 'UP, Bihar, Jharkhand to Delhi Ambulance - ' . PHONE_NUMBER;
$page_desc     = '24/7 Ambulance from UP, Bihar & Jharkhand to Delhi NCR. Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.';
$page_tagline  = '24/7 Outstation → Delhi NCR';
$page_canonical = '/ambulance/';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_robots   = 'index, follow, max-image-preview:large';
$page_schema   = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    '@id' => 'https://ncrambulance.in/ambulance/#webpage',
    'url' => 'https://ncrambulance.in/ambulance/',
    'name' => 'UP, Bihar, Jharkhand to Delhi Ambulance - ' . PHONE_NUMBER,
    'description' => '24/7 Ambulance from UP, Bihar & Jharkhand to Delhi NCR. Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.',
    'inLanguage' => 'en-IN',
    'isPartOf' => [
      '@id' => 'https://ncrambulance.in/#website'
    ],
    'about' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'primaryImageOfPage' => [
      '@type' => 'ImageObject',
      'url' => 'https://ncrambulance.in/assets/img/icu-ambulance.webp'
    ],
    'mainEntity' => [
      '@type' => 'ItemList',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Uttar Pradesh to Delhi Ambulance',
          'url' => 'https://ncrambulance.in/ambulance/uttar-pradesh/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'Bihar to Delhi Ambulance',
          'url' => 'https://ncrambulance.in/ambulance/bihar/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'Jharkhand to Delhi Ambulance',
          'url' => 'https://ncrambulance.in/ambulance/jharkhand/'
        ]
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/#breadcrumb',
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
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/#service',
    'serviceType' => 'Outstation to Delhi Ambulance Service',
    'name' => 'Outstation to Delhi Ambulance Service in Uttar Pradesh, Bihar & Jharkhand to Delhi NCR',
    'url' => 'https://ncrambulance.in/ambulance/',
    'provider' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'areaServed' => [
      [
        '@type' => 'AdministrativeArea',
        'name' => 'Uttar Pradesh, Bihar & Jharkhand to Delhi NCR, India'
      ],
      [
        '@type' => 'Place',
        'name' => 'AIIMS New Delhi, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Safdarjung Hospital, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Dr. RML Hospital, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sir Ganga Ram Hospital, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Indraprastha Apollo Hospital, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Max Super Speciality Hospital, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Fortis Hospital Delhi NCR, Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Medanta – The Medicity, Delhi NCR'
      ]
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in Uttar Pradesh, Bihar & Jharkhand to Delhi NCR',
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
      'serviceUrl' => 'https://ncrambulance.in/ambulance/',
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
    'description' => '24/7 Ambulance from UP, Bihar & Jharkhand to Delhi NCR. Call or WhatsApp ' . PHONE_DISPLAY . ' for ICU, ventilator & air ambulance to AIIMS, Safdarjung, RML & Medanta.'
  ]
];
$AREAS         = aiims_areas_context();
include __DIR__ . '/../header.php';
?>
<main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><span aria-current="page">Outstation to Delhi Ambulance</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>24×7 Intercity Dispatch · UP, Bihar &amp; Jharkhand → Delhi NCR</span>
        <h1 class="lp-h1">UP, Bihar &amp; Jharkhand to Delhi Ambulance Service</h1>
        <p class="lp-lead">One 24/7 helpline to arrange ICU, ventilator, oxygen, cardiac, ALS, BLS and air ambulances from any district of Uttar Pradesh, Bihar or Jharkhand to AIIMS Delhi, Safdarjung, RML, Ganga Ram, Apollo, Fortis, Max or Medanta.</p>
        <p class="lp-p">Whether a patient is referred to AIIMS New Delhi, Safdarjung, Dr. RML, Sir Ganga Ram, Apollo, Max, Fortis or Medanta Gurugram, call <?= e(PHONE_DISPLAY) ?> or WhatsApp us. Our dispatch desk confirms the right ambulance, oxygen/ventilator backup, medical crew and upfront fare before dispatch.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance to Delhi NCR hospital')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 75 UP districts</span><span class="lp-chip"><b></b>All 38 Bihar districts</span><span class="lp-chip"><b></b>All 24 Jharkhand districts</span><span class="lp-chip"><b></b>AIIMS &amp; all Delhi hospitals</span><span class="lp-chip"><b></b>Bed-to-bed air ambulance</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance ready for intercity patient transfer to Delhi NCR hospitals" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your state</span>
      <h2 class="lp-h2">State-wise ambulance routes to Delhi &amp; NCR hospitals</h2>
      <p class="lp-p">Select your state to browse every district route to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Fortis, Max and Medanta.</p>
    </div>
    <div class="lp-grid">
              <a class="lp-card" href="/ambulance/uttar-pradesh/">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Uttar Pradesh to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3">Uttar Pradesh to Delhi Ambulance</h3>
            <p>All 75 districts covered 24/7 — road ICU, ventilator, oxygen, cardiac and air ambulance transfers to any Delhi NCR hospital.</p>
            <span class="lp-more">View 75 districts<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
          </div>
        </a>
              <a class="lp-card" href="/ambulance/bihar/">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Bihar to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3">Bihar to Delhi Ambulance</h3>
            <p>All 38 districts covered 24/7 — road ICU, ventilator, oxygen, cardiac and air ambulance transfers to any Delhi NCR hospital.</p>
            <span class="lp-more">View 38 districts<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
          </div>
        </a>
              <a class="lp-card" href="/ambulance/jharkhand/">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Jharkhand to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3">Jharkhand to Delhi Ambulance</h3>
            <p>All 24 districts covered 24/7 — road ICU, ventilator, oxygen, cardiac and air ambulance transfers to any Delhi NCR hospital.</p>
            <span class="lp-more">View 24 districts<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
          </div>
        </a>
          </div>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Uttar Pradesh</span>
      <h2 class="lp-h2">Popular Uttar Pradesh to Delhi ambulance routes</h2>
    </div>
    <ul class="lp-links">
              <li><a href="/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/">Gorakhpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/">Lucknow to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/varanasi-to-delhi-ambulance/">Varanasi to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/deoria-to-delhi-ambulance/">Deoria to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/kushinagar-to-delhi-ambulance/">Kushinagar to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/basti-to-delhi-ambulance/">Basti to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/azamgarh-to-delhi-ambulance/">Azamgarh to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/ghazipur-to-delhi-ambulance/">Ghazipur to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/mau-to-delhi-ambulance/">Mau to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/jaunpur-to-delhi-ambulance/">Jaunpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/ballia-to-delhi-ambulance/">Ballia to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/gonda-to-delhi-ambulance/">Gonda to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/ayodhya-to-delhi-ambulance/">Ayodhya to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/prayagraj-to-delhi-ambulance/">Prayagraj to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/kanpur-to-delhi-ambulance/">Kanpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/agra-to-delhi-ambulance/">Agra to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/bareilly-to-delhi-ambulance/">Bareilly to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/jhansi-to-delhi-ambulance/">Jhansi to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/moradabad-to-delhi-ambulance/">Moradabad to Delhi ambulance</a></li>
              <li><a href="/ambulance/uttar-pradesh/sultanpur-to-delhi-ambulance/">Sultanpur to Delhi ambulance</a></li>
          </ul>
    <p class="lp-p"><a href="/ambulance/uttar-pradesh/" class="lp-link">See all 75 Uttar Pradesh districts to Delhi &rarr;</a></p>
  </div>
</section>
<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Bihar</span>
      <h2 class="lp-h2">Popular Bihar to Delhi ambulance routes</h2>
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
    <p class="lp-p"><a href="/ambulance/bihar/" class="lp-link">See all 38 Bihar districts to Delhi &rarr;</a></p>
  </div>
</section>
<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Jharkhand</span>
      <h2 class="lp-h2">Popular Jharkhand to Delhi ambulance routes</h2>
    </div>
    <ul class="lp-links">
              <li><a href="/ambulance/jharkhand/ranchi-to-delhi-ambulance/">Ranchi to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/dhanbad-to-delhi-ambulance/">Dhanbad to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/bokaro-to-delhi-ambulance/">Bokaro to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/hazaribagh-to-delhi-ambulance/">Hazaribagh to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/deoghar-to-delhi-ambulance/">Deoghar to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/giridih-to-delhi-ambulance/">Giridih to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/dumka-to-delhi-ambulance/">Dumka to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/jamshedpur-to-delhi-ambulance/">Jamshedpur to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/medininagar-to-delhi-ambulance/">Medininagar to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/garhwa-to-delhi-ambulance/">Garhwa to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/ramgarh-to-delhi-ambulance/">Ramgarh to Delhi ambulance</a></li>
              <li><a href="/ambulance/jharkhand/koderma-to-delhi-ambulance/">Koderma to Delhi ambulance</a></li>
          </ul>
    <p class="lp-p"><a href="/ambulance/jharkhand/" class="lp-link">See all 24 Jharkhand districts to Delhi &rarr;</a></p>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Delhi NCR Hospitals</span>
      <h2 class="lp-h2">Major Delhi &amp; NCR hospitals we transfer patients to</h2>
      <p class="lp-p">Bed-to-bed patient drop-offs to government and private super-speciality hospitals across Delhi, Gurugram, Noida, Faridabad and Ghaziabad.</p>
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

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in your city to Delhi NCR right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance to Delhi NCR hospital')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
