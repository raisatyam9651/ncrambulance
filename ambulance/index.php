<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/locations.php';
$static_page   = true;
$page_title    = 'Ambulance Service in India - ' . PHONE_NUMBER;
$page_desc     = '24/7 Ambulance Service across Delhi NCR, Uttar Pradesh, Haryana, Bihar & Jharkhand to Delhi. Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, cardiac & air ambulance.';
$page_tagline  = '24/7 Ambulance · Locations';
$page_canonical = '/ambulance/';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_robots   = 'index, follow, max-image-preview:large';
$page_schema   = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    '@id' => 'https://ncrambulance.in/ambulance/#webpage',
    'url' => 'https://ncrambulance.in/ambulance/',
    'name' => 'Ambulance Service in India - ' . PHONE_NUMBER,
    'description' => '24/7 Ambulance Service across Delhi NCR, Uttar Pradesh, Haryana, Bihar & Jharkhand to Delhi. Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, cardiac & air ambulance.',
    'inLanguage' => 'en-IN',
    'isPartOf' => [
      '@id' => 'https://ncrambulance.in/#website'
    ],
    'about' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'author' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'publisher' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'primaryImageOfPage' => [
      '@type' => 'ImageObject',
      'url' => 'https://ncrambulance.in/assets/img/emergency-ambulance.webp'
    ],
    'mainEntity' => [
      '@type' => 'ItemList',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Ambulance Service in Uttar Pradesh',
          'url' => 'https://ncrambulance.in/ambulance/uttar-pradesh/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'Ambulance Service in Haryana',
          'url' => 'https://ncrambulance.in/ambulance/haryana/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'Bihar to Delhi Ambulance',
          'url' => 'https://ncrambulance.in/ambulance/bihar/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 4,
          'name' => 'Jharkhand to Delhi Ambulance',
          'url' => 'https://ncrambulance.in/ambulance/jharkhand/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 5,
          'name' => 'Ambulance Service in Delhi',
          'url' => 'https://ncrambulance.in/ambulance/delhi/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 6,
          'name' => 'Ambulance Service in Dwarka, Delhi',
          'url' => 'https://ncrambulance.in/ambulance/delhi/dwarka/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 7,
          'name' => 'Ambulance Service in Noida',
          'url' => 'https://ncrambulance.in/ambulance/noida/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 8,
          'name' => 'Ambulance Service in Greater Noida',
          'url' => 'https://ncrambulance.in/ambulance/greater-noida/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 9,
          'name' => 'Ambulance Service in Ghaziabad',
          'url' => 'https://ncrambulance.in/ambulance/ghaziabad/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 10,
          'name' => 'Ambulance Service in Gurgaon',
          'url' => 'https://ncrambulance.in/ambulance/gurgaon/'
        ],
        [
          '@type' => 'ListItem',
          'position' => 11,
          'name' => 'Ambulance Service in Faridabad',
          'url' => 'https://ncrambulance.in/ambulance/faridabad/'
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
        'name' => 'Locations',
        'item' => 'https://ncrambulance.in/ambulance/'
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/#service',
    'serviceType' => 'Ambulance Service',
    'name' => 'Ambulance Service in India & Delhi NCR',
    'url' => 'https://ncrambulance.in/ambulance/',
    'provider' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'areaServed' => [
      [
        '@type' => 'AdministrativeArea',
        'name' => 'India & Delhi NCR, India'
      ],
      [
        '@type' => 'Place',
        'name' => 'Uttar Pradesh, India & Delhi NCR'
      ],
      [
        '@type' => 'Place',
        'name' => 'Haryana, India & Delhi NCR'
      ]
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in India & Delhi NCR',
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
    'description' => '24/7 Ambulance Service across Delhi NCR, Uttar Pradesh, Haryana, Bihar & Jharkhand to Delhi. Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, cardiac & air ambulance.'
  ]
];
$AREAS         = loc_areas_default();
include __DIR__ . '/../header.php';
?>
<main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><span aria-current="page">Locations</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Helpline open 24×7</span>
        <h1 class="lp-h1">Ambulance Service Locations &amp; Intercity Routes</h1>
        <p class="lp-lead">One 24/7 helpline for emergency, ICU, ventilator, cardiac and air ambulances across Delhi NCR, Uttar Pradesh, Haryana, Bihar &amp; Jharkhand.</p>
        <p class="lp-p">Choose your state, district or city below for local coverage details — or call us directly from anywhere and our dispatch desk will arrange the nearest suitable ambulance.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>24/7 helpline</span><span class="lp-chip"><b></b>Fare confirmed on call</span><span class="lp-chip"><b></b>Inter-city transfers</span><span class="lp-chip"><b></b>AIIMS &amp; Delhi hospitals</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/emergency-ambulance.webp" alt="Ambulance on a city road" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">Delhi NCR</span><h2 class="lp-h2">Ambulance service in Delhi NCR</h2></div>
    <ul class="lp-links"><li><a href="/ambulance/delhi/">Ambulance Service in Delhi</a></li><li><a href="/ambulance/delhi/dwarka/">Ambulance Service in Dwarka, Delhi</a></li><li><a href="/ambulance/noida/">Ambulance Service in Noida</a></li><li><a href="/ambulance/greater-noida/">Ambulance Service in Greater Noida</a></li><li><a href="/ambulance/ghaziabad/">Ambulance Service in Ghaziabad</a></li><li><a href="/ambulance/gurgaon/">Ambulance Service in Gurgaon</a></li><li><a href="/ambulance/faridabad/">Ambulance Service in Faridabad</a></li></ul>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">States &amp; Districts</span><h2 class="lp-h2">Ambulance service by state</h2></div>
    <div class="lp-grid">
              <a class="lp-card" href="/ambulance/uttar-pradesh/">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Ambulance service in Uttar Pradesh" loading="lazy"></div>
          <div class="lp-card-body"><h3 class="lp-h3">Ambulance Service in Uttar Pradesh</h3><p>All 75 districts · emergency, ICU, ALS, BLS, cardiac, ventilator & air ambulance.</p><span class="lp-more">View districts<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div>
        </a>
              <a class="lp-card" href="/ambulance/haryana/">
          <div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Ambulance service in Haryana" loading="lazy"></div>
          <div class="lp-card-body"><h3 class="lp-h3">Ambulance Service in Haryana</h3><p>All 22 districts · emergency, ICU, ALS, BLS, cardiac, ventilator & air ambulance.</p><span class="lp-more">View districts<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div>
        </a>
                    <a class="lp-card" href="/ambulance/bihar/">
          <div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="Bihar to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body"><h3 class="lp-h3">Bihar to Delhi Ambulance</h3><p>All 38 districts to AIIMS Delhi, Safdarjung, RML, Ganga Ram, Apollo, Max &amp; Medanta.</p><span class="lp-more">View routes<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div>
        </a>
              <a class="lp-card" href="/ambulance/jharkhand/">
          <div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="Jharkhand to Delhi ambulance service" loading="lazy"></div>
          <div class="lp-card-body"><h3 class="lp-h3">Jharkhand to Delhi Ambulance</h3><p>All 24 districts to AIIMS Delhi, Safdarjung, RML, Ganga Ram, Apollo, Max &amp; Medanta.</p><span class="lp-more">View routes<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div>
        </a>
          </div>
  </div>
</section>

<section class="lp-section alt" id="outstation-uttar-pradesh">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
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
          </ul>
    <p class="lp-p lp-mt-24"><a href="/ambulance/uttar-pradesh/" class="lp-link">See all 75 Uttar Pradesh routes &rarr;</a></p>
  </div>
</section>
<section class="lp-section alt" id="outstation-bihar">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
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
          </ul>
    <p class="lp-p lp-mt-24"><a href="/ambulance/bihar/" class="lp-link">See all 38 Bihar routes &rarr;</a></p>
  </div>
</section>
<section class="lp-section alt" id="outstation-jharkhand">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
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
    <p class="lp-p lp-mt-24"><a href="/ambulance/jharkhand/" class="lp-link">See all 24 Jharkhand routes &rarr;</a></p>
  </div>
</section>

<section class="lp-section">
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
    <p class="lp-note">If your city is not listed, call <?= e(PHONE_DISPLAY) ?> — the 24/7 helpline can still arrange an ambulance from anywhere in India.</p>
  </div>
</section>

<section class="lp-section lp-section--tight">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in your city right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
