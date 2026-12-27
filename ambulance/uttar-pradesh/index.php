<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/locations.php';
$static_page   = true;
$page_title    = 'Ambulance Service in Uttar Pradesh - ' . PHONE_NUMBER;
$page_desc     = '24/7 Ambulance Service in Uttar Pradesh (all 75 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances.';
$page_tagline  = '24/7 Ambulance · Uttar Pradesh';
$page_canonical = '/ambulance/uttar-pradesh/';
$page_og_image = '/assets/img/emergency-ambulance.webp';
$page_robots   = 'index, follow, max-image-preview:large';
$page_schema   = [
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => 'https://ncrambulance.in/ambulance/uttar-pradesh/#breadcrumb',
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
      ],
      [
        '@type' => 'ListItem',
        'position' => 3,
        'name' => 'Ambulance Service in Uttar Pradesh',
        'item' => 'https://ncrambulance.in/ambulance/uttar-pradesh/'
      ]
    ]
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => 'https://ncrambulance.in/ambulance/uttar-pradesh/#service',
    'serviceType' => 'Ambulance service',
    'name' => 'Ambulance service in Uttar Pradesh',
    'url' => 'https://ncrambulance.in/ambulance/uttar-pradesh/',
    'provider' => [
      '@id' => 'https://ncrambulance.in/#organization'
    ],
    'areaServed' => [
      [
        '@type' => 'AdministrativeArea',
        'name' => 'Uttar Pradesh, India'
      ],
      [
        '@type' => 'Place',
        'name' => 'Agra, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Aligarh, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ambedkar Nagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Amethi, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Amroha, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Auraiya, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ayodhya, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Azamgarh, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Baghpat, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bahraich, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ballia, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Balrampur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Banda, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Barabanki, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bareilly, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Basti, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bhadohi, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bijnor, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Budaun, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Bulandshahr, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Chandauli, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Chitrakoot, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Deoria, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Etah, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Etawah, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Farrukhabad, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Fatehpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Firozabad, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gautam Buddh Nagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ghaziabad, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Ghazipur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gonda, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Gorakhpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Hamirpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Hapur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Hardoi, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Hathras, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Jalaun, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Jaunpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Jhansi, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kannauj, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kanpur Dehat, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kanpur Nagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kasganj, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kaushambi, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Kushinagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Lakhimpur Kheri, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Lalitpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Lucknow, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Maharajganj, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mahoba, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mainpuri, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mathura, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mau, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Meerut, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Mirzapur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Moradabad, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Muzaffarnagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Pilibhit, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Pratapgarh, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Prayagraj, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Raebareli, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Rampur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Saharanpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sambhal, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sant Kabir Nagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Shahjahanpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Shamli, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Shravasti, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Siddharthnagar, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sitapur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sonbhadra, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Sultanpur, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Unnao, Uttar Pradesh'
      ],
      [
        '@type' => 'Place',
        'name' => 'Varanasi, Uttar Pradesh'
      ]
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ambulance Services in Uttar Pradesh',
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
      'serviceUrl' => 'https://ncrambulance.in/ambulance/uttar-pradesh/',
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
    'description' => '24/7 Ambulance Service in Uttar Pradesh (all 75 districts). Call or WhatsApp ' . PHONE_DISPLAY . ' for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances.'
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
      [
        '@type' => 'Question',
        'name' => 'Do you provide ambulance service in every district of Uttar Pradesh?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. Our 24/7 helpline arranges ambulances in all 75 districts of Uttar Pradesh through partner ambulance operators. Choose your district above for local details, or simply call ' . PHONE_DISPLAY . '.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Can I book an ICU or ventilator ambulance in Uttar Pradesh?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. ICU and ventilator ambulances can be arranged for critical patients, including transfers from district hospitals to Lucknow and other cities with tertiary hospitals.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Do you arrange inter-state ambulance transfers from Uttar Pradesh?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'Yes. We arrange road ambulances and air ambulances from Uttar Pradesh to Delhi and other states. Share the destination hospital and patient condition for a quote.'
        ]
      ],
      [
        '@type' => 'Question',
        'name' => 'Is this the government 108 ambulance service?',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => 'No. We are a private ambulance booking helpline. For the free government emergency ambulance in Uttar Pradesh, dial 108. We arrange private BLS, ALS, ICU, ventilator, cardiac and air ambulances and planned transfers.'
        ]
      ]
    ]
  ]
];
$AREAS         = loc_areas_for_state('uttar-pradesh');
include __DIR__ . '/../../header.php';
?>
<main>
<section class="lp-hero">
  <div class="lp-wrap">
    <nav aria-label="Breadcrumb"><ol class="lp-crumbs"><li><a href="/">Home</a></li><li><a href="/ambulance/">Locations</a></li><li><span aria-current="page">Ambulance Service in Uttar Pradesh</span></li></ol></nav>    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i>Helpline open 24×7 · Uttar Pradesh</span>
        <h1 class="lp-h1">Ambulance Service in Uttar Pradesh</h1>
        <p class="lp-lead">24/7 ambulance booking across all 75 districts of Uttar Pradesh — from a basic patient shift to an ICU, ventilator or air ambulance transfer.</p>
        <p class="lp-p">Call one number from anywhere in Uttar Pradesh. Our dispatch desk finds the nearest suitable ambulance, confirms the fare and shares the driver&#039;s details before the ambulance leaves.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance in Uttar Pradesh')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>        <div class="lp-chips"><span class="lp-chip"><b></b>All 75 districts</span><span class="lp-chip"><b></b>ICU &amp; ventilator</span><span class="lp-chip"><b></b>Air ambulance</span><span class="lp-chip"><b></b>Inter-state transfers</span></div>
      </div>
      <div class="lp-hero-img">
        <img src="/assets/img/emergency-ambulance.webp" alt="Ambulance service in Uttar Pradesh" fetchpriority="high">
        <span class="lp-hero-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg> 24/7 dispatch desk</span>
      </div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">Ambulance service in all 75 districts of Uttar Pradesh</h2>
      <p class="lp-p">Select a district to see local coverage, referral hospitals and the ambulance services available there.</p>
    </div>
          <div class="lp-division">
        <h3>Agra division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/agra/">Ambulance Service in Agra</a></li><li><a href="/ambulance/uttar-pradesh/firozabad/">Ambulance Service in Firozabad</a></li><li><a href="/ambulance/uttar-pradesh/mainpuri/">Ambulance Service in Mainpuri</a></li><li><a href="/ambulance/uttar-pradesh/mathura/">Ambulance Service in Mathura</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Aligarh division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/aligarh/">Ambulance Service in Aligarh</a></li><li><a href="/ambulance/uttar-pradesh/etah/">Ambulance Service in Etah</a></li><li><a href="/ambulance/uttar-pradesh/hathras/">Ambulance Service in Hathras</a></li><li><a href="/ambulance/uttar-pradesh/kasganj/">Ambulance Service in Kasganj</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Ayodhya division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/ambedkar-nagar/">Ambulance Service in Ambedkar Nagar</a> <small>(Akbarpur)</small></li><li><a href="/ambulance/uttar-pradesh/amethi/">Ambulance Service in Amethi</a> <small>(Gauriganj)</small></li><li><a href="/ambulance/uttar-pradesh/ayodhya/">Ambulance Service in Ayodhya</a></li><li><a href="/ambulance/uttar-pradesh/barabanki/">Ambulance Service in Barabanki</a></li><li><a href="/ambulance/uttar-pradesh/sultanpur/">Ambulance Service in Sultanpur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Azamgarh division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/azamgarh/">Ambulance Service in Azamgarh</a></li><li><a href="/ambulance/uttar-pradesh/ballia/">Ambulance Service in Ballia</a></li><li><a href="/ambulance/uttar-pradesh/mau/">Ambulance Service in Mau</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Bareilly division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/bareilly/">Ambulance Service in Bareilly</a></li><li><a href="/ambulance/uttar-pradesh/budaun/">Ambulance Service in Budaun</a></li><li><a href="/ambulance/uttar-pradesh/pilibhit/">Ambulance Service in Pilibhit</a></li><li><a href="/ambulance/uttar-pradesh/shahjahanpur/">Ambulance Service in Shahjahanpur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Basti division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/basti/">Ambulance Service in Basti</a></li><li><a href="/ambulance/uttar-pradesh/sant-kabir-nagar/">Ambulance Service in Sant Kabir Nagar</a> <small>(Khalilabad)</small></li><li><a href="/ambulance/uttar-pradesh/siddharthnagar/">Ambulance Service in Siddharthnagar</a> <small>(Naugarh)</small></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Chitrakoot division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/banda/">Ambulance Service in Banda</a></li><li><a href="/ambulance/uttar-pradesh/chitrakoot/">Ambulance Service in Chitrakoot</a> <small>(Karwi)</small></li><li><a href="/ambulance/uttar-pradesh/hamirpur/">Ambulance Service in Hamirpur</a></li><li><a href="/ambulance/uttar-pradesh/mahoba/">Ambulance Service in Mahoba</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Devipatan division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/bahraich/">Ambulance Service in Bahraich</a></li><li><a href="/ambulance/uttar-pradesh/balrampur/">Ambulance Service in Balrampur</a></li><li><a href="/ambulance/uttar-pradesh/gonda/">Ambulance Service in Gonda</a></li><li><a href="/ambulance/uttar-pradesh/shravasti/">Ambulance Service in Shravasti</a> <small>(Bhinga)</small></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Gorakhpur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/deoria/">Ambulance Service in Deoria</a></li><li><a href="/ambulance/uttar-pradesh/gorakhpur/">Ambulance Service in Gorakhpur</a></li><li><a href="/ambulance/uttar-pradesh/kushinagar/">Ambulance Service in Kushinagar</a> <small>(Padrauna)</small></li><li><a href="/ambulance/uttar-pradesh/maharajganj/">Ambulance Service in Maharajganj</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Jhansi division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/jalaun/">Ambulance Service in Jalaun</a> <small>(Orai)</small></li><li><a href="/ambulance/uttar-pradesh/jhansi/">Ambulance Service in Jhansi</a></li><li><a href="/ambulance/uttar-pradesh/lalitpur/">Ambulance Service in Lalitpur</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Kanpur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/auraiya/">Ambulance Service in Auraiya</a></li><li><a href="/ambulance/uttar-pradesh/etawah/">Ambulance Service in Etawah</a></li><li><a href="/ambulance/uttar-pradesh/farrukhabad/">Ambulance Service in Farrukhabad</a> <small>(Fatehgarh)</small></li><li><a href="/ambulance/uttar-pradesh/kannauj/">Ambulance Service in Kannauj</a></li><li><a href="/ambulance/uttar-pradesh/kanpur-dehat/">Ambulance Service in Kanpur Dehat</a> <small>(Akbarpur)</small></li><li><a href="/ambulance/uttar-pradesh/kanpur-nagar/">Ambulance Service in Kanpur Nagar</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Lucknow division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/hardoi/">Ambulance Service in Hardoi</a></li><li><a href="/ambulance/uttar-pradesh/lakhimpur-kheri/">Ambulance Service in Lakhimpur Kheri</a></li><li><a href="/ambulance/uttar-pradesh/lucknow/">Ambulance Service in Lucknow</a></li><li><a href="/ambulance/uttar-pradesh/raebareli/">Ambulance Service in Raebareli</a></li><li><a href="/ambulance/uttar-pradesh/sitapur/">Ambulance Service in Sitapur</a></li><li><a href="/ambulance/uttar-pradesh/unnao/">Ambulance Service in Unnao</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Meerut division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/baghpat/">Ambulance Service in Baghpat</a></li><li><a href="/ambulance/uttar-pradesh/bulandshahr/">Ambulance Service in Bulandshahr</a></li><li><a href="/ambulance/noida/">Ambulance Service in Gautam Buddh Nagar</a> <small>(Noida)</small></li><li><a href="/ambulance/ghaziabad/">Ambulance Service in Ghaziabad</a></li><li><a href="/ambulance/uttar-pradesh/hapur/">Ambulance Service in Hapur</a></li><li><a href="/ambulance/uttar-pradesh/meerut/">Ambulance Service in Meerut</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Mirzapur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/bhadohi/">Ambulance Service in Bhadohi</a> <small>(Gyanpur)</small></li><li><a href="/ambulance/uttar-pradesh/mirzapur/">Ambulance Service in Mirzapur</a></li><li><a href="/ambulance/uttar-pradesh/sonbhadra/">Ambulance Service in Sonbhadra</a> <small>(Robertsganj)</small></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Moradabad division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/amroha/">Ambulance Service in Amroha</a></li><li><a href="/ambulance/uttar-pradesh/bijnor/">Ambulance Service in Bijnor</a></li><li><a href="/ambulance/uttar-pradesh/moradabad/">Ambulance Service in Moradabad</a></li><li><a href="/ambulance/uttar-pradesh/rampur/">Ambulance Service in Rampur</a></li><li><a href="/ambulance/uttar-pradesh/sambhal/">Ambulance Service in Sambhal</a> <small>(Bahjoi)</small></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Prayagraj division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/fatehpur/">Ambulance Service in Fatehpur</a></li><li><a href="/ambulance/uttar-pradesh/kaushambi/">Ambulance Service in Kaushambi</a> <small>(Manjhanpur)</small></li><li><a href="/ambulance/uttar-pradesh/pratapgarh/">Ambulance Service in Pratapgarh</a></li><li><a href="/ambulance/uttar-pradesh/prayagraj/">Ambulance Service in Prayagraj</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Saharanpur division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/muzaffarnagar/">Ambulance Service in Muzaffarnagar</a></li><li><a href="/ambulance/uttar-pradesh/saharanpur/">Ambulance Service in Saharanpur</a></li><li><a href="/ambulance/uttar-pradesh/shamli/">Ambulance Service in Shamli</a></li>        </ul>
      </div>
          <div class="lp-division">
        <h3>Varanasi division</h3>        <ul class="lp-dlist">
          <li><a href="/ambulance/uttar-pradesh/chandauli/">Ambulance Service in Chandauli</a></li><li><a href="/ambulance/uttar-pradesh/ghazipur/">Ambulance Service in Ghazipur</a></li><li><a href="/ambulance/uttar-pradesh/jaunpur/">Ambulance Service in Jaunpur</a></li><li><a href="/ambulance/uttar-pradesh/varanasi/">Ambulance Service in Varanasi</a></li>        </ul>
      </div>
      </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Services in Uttar Pradesh</span>
      <h2 class="lp-h2">Ambulance services across Uttar Pradesh</h2>
    </div>
    <div class="lp-grid"><a class="lp-card" href="/ambulance/uttar-pradesh/emergency-ambulance/"><div class="lp-card-img"><img src="/assets/img/emergency-ambulance.webp" alt="Emergency ambulance on the road" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Emergency Ambulance in Uttar Pradesh</h3><p>Rapid dispatch for accidents, breathing difficulty, chest pain, stroke signs and sudden collapse.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/icu-ambulance/"><div class="lp-card-img"><img src="/assets/img/icu-ambulance.webp" alt="ICU ambulance interior with stretcher and monitoring equipment" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ICU Ambulance in Uttar Pradesh</h3><p>Mobile ICU set-up with cardiac monitor, ventilator support and a critical-care team for unstable patients.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/als-ambulance/"><div class="lp-card-img"><img src="/assets/img/als-ambulance.webp" alt="Paramedics loading a patient into an advanced life support ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">ALS Ambulance in Uttar Pradesh</h3><p>Advanced Life Support with monitor, defibrillator and emergency medicines for serious cases.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/bls-ambulance/"><div class="lp-card-img"><img src="/assets/img/bls-ambulance.webp" alt="Basic life support ambulance with stretcher" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">BLS Ambulance in Uttar Pradesh</h3><p>Basic Life Support for stable patients — stretcher, oxygen and a trained attendant.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/cardiac-ambulance/"><div class="lp-card-img"><img src="/assets/img/cardiac-ambulance.webp" alt="ECG monitor showing heart rhythm in a cardiac ambulance" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Cardiac Ambulance in Uttar Pradesh</h3><p>Cardiac monitor, ECG and defibrillator for heart-attack and heart-rhythm emergencies.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/ventilator-ambulance/"><div class="lp-card-img"><img src="/assets/img/ventilator-ambulance.webp" alt="Patient on ventilator support attended by a doctor" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Ventilator Ambulance in Uttar Pradesh</h3><p>Transport ventilator and critical-care crew for patients who need breathing support.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/air-ambulance/"><div class="lp-card-img"><img src="/assets/img/air-ambulance.webp" alt="Air ambulance helicopter on a helipad at sunset" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Air Ambulance in Uttar Pradesh</h3><p>Charter aircraft with medical team for long-distance critical transfers, bed-to-bed.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a><a class="lp-card" href="/ambulance/uttar-pradesh/patient-transfer-ambulance/"><div class="lp-card-img"><img src="/assets/img/patient-transfer.webp" alt="Hospital stretcher in a corridor ready for patient transfer" loading="lazy"></div><div class="lp-card-body"><h3 class="lp-h3">Patient Transfer Ambulance in Uttar Pradesh</h3><p>Planned hospital-to-hospital, home-to-hospital and inter-city patient transport.</p><span class="lp-more">View details<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span></div></a></div>          <p class="lp-p lp-mt-24">Need an intercity patient transfer from UP to AIIMS, Safdarjung, RML, Medanta or other Delhi NCR hospitals? <a href="#delhi-routes" class="lp-link">Browse all 75 Uttar Pradesh to Delhi ambulance routes &darr;</a></p>
      </div>
</section>

<section class="lp-section" id="lucknow-routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2 class="lp-h2">Ambulance to Lucknow from UP districts</h2>
      <p class="lp-p">Going to KGMU, SGPGI or a private hospital in Lucknow? <a class="lp-link" href="/ambulance/uttar-pradesh/ambulance-to-lucknow/">See every route with road distances</a>.</p>
    </div>
    <ul class="lp-links">
      <li><a href="/ambulance/uttar-pradesh/gorakhpur-to-lucknow-ambulance/">Gorakhpur to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/varanasi-to-lucknow-ambulance/">Varanasi to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/prayagraj-to-lucknow-ambulance/">Prayagraj to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/kanpur-to-lucknow-ambulance/">Kanpur to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/ayodhya-to-lucknow-ambulance/">Ayodhya to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/azamgarh-to-lucknow-ambulance/">Azamgarh to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/basti-to-lucknow-ambulance/">Basti to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/gonda-to-lucknow-ambulance/">Gonda to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/bahraich-to-lucknow-ambulance/">Bahraich to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/sitapur-to-lucknow-ambulance/">Sitapur to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/lakhimpur-kheri-to-lucknow-ambulance/">Lakhimpur Kheri to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/sultanpur-to-lucknow-ambulance/">Sultanpur to Lucknow ambulance</a></li>
      <li><a href="/ambulance/uttar-pradesh/raebareli-to-lucknow-ambulance/">Raebareli to Lucknow ambulance</a></li>
    </ul>
  </div>
</section>

<section class="lp-section alt" id="delhi-routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
      <h2 class="lp-h2">Uttar Pradesh to Delhi &amp; AIIMS Ambulance Routes (75 districts)</h2>
      <p class="lp-p">Direct bed-to-bed ICU, ventilator, oxygen and air ambulance transfers from every UP district to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Max, Fortis and Medanta.</p>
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
    <div class="lp-division">
      <h3>All 75 UP districts to Delhi hospitals</h3>
      <ul class="lp-dlist">
                  <li><a href="/ambulance/uttar-pradesh/agra-to-delhi-ambulance/">Agra to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/aligarh-to-delhi-ambulance/">Aligarh to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/ambedkar-nagar-to-delhi-ambulance/">Ambedkar Nagar to Delhi ambulance</a> <small>(Akbarpur)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/amethi-to-delhi-ambulance/">Amethi to Delhi ambulance</a> <small>(Gauriganj)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/amroha-to-delhi-ambulance/">Amroha to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/auraiya-to-delhi-ambulance/">Auraiya to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/ayodhya-to-delhi-ambulance/">Ayodhya to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/azamgarh-to-delhi-ambulance/">Azamgarh to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/baghpat-to-delhi-ambulance/">Baghpat to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/bahraich-to-delhi-ambulance/">Bahraich to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/ballia-to-delhi-ambulance/">Ballia to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/balrampur-to-delhi-ambulance/">Balrampur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/banda-to-delhi-ambulance/">Banda to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/barabanki-to-delhi-ambulance/">Barabanki to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/bareilly-to-delhi-ambulance/">Bareilly to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/basti-to-delhi-ambulance/">Basti to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/bhadohi-to-delhi-ambulance/">Bhadohi to Delhi ambulance</a> <small>(Gyanpur)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/bijnor-to-delhi-ambulance/">Bijnor to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/budaun-to-delhi-ambulance/">Budaun to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/bulandshahr-to-delhi-ambulance/">Bulandshahr to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/chandauli-to-delhi-ambulance/">Chandauli to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/chitrakoot-to-delhi-ambulance/">Chitrakoot to Delhi ambulance</a> <small>(Karwi)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/deoria-to-delhi-ambulance/">Deoria to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/etah-to-delhi-ambulance/">Etah to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/etawah-to-delhi-ambulance/">Etawah to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/farrukhabad-to-delhi-ambulance/">Farrukhabad to Delhi ambulance</a> <small>(Fatehgarh)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/fatehpur-to-delhi-ambulance/">Fatehpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/firozabad-to-delhi-ambulance/">Firozabad to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/ghaziabad-to-delhi-ambulance/">Ghaziabad to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/ghazipur-to-delhi-ambulance/">Ghazipur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/gonda-to-delhi-ambulance/">Gonda to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/">Gorakhpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/hamirpur-to-delhi-ambulance/">Hamirpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/hapur-to-delhi-ambulance/">Hapur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/hardoi-to-delhi-ambulance/">Hardoi to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/hathras-to-delhi-ambulance/">Hathras to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/jalaun-to-delhi-ambulance/">Jalaun to Delhi ambulance</a> <small>(Orai)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/jaunpur-to-delhi-ambulance/">Jaunpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/jhansi-to-delhi-ambulance/">Jhansi to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/kannauj-to-delhi-ambulance/">Kannauj to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/kanpur-to-delhi-ambulance/">Kanpur to Delhi ambulance</a> <small>(Kanpur Nagar)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/kanpur-dehat-to-delhi-ambulance/">Kanpur Dehat to Delhi ambulance</a> <small>(Akbarpur)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/kasganj-to-delhi-ambulance/">Kasganj to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/kaushambi-to-delhi-ambulance/">Kaushambi to Delhi ambulance</a> <small>(Manjhanpur)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/kushinagar-to-delhi-ambulance/">Kushinagar to Delhi ambulance</a> <small>(Padrauna)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/lakhimpur-kheri-to-delhi-ambulance/">Lakhimpur Kheri to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/lalitpur-to-delhi-ambulance/">Lalitpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/">Lucknow to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/maharajganj-to-delhi-ambulance/">Maharajganj to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/mahoba-to-delhi-ambulance/">Mahoba to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/mainpuri-to-delhi-ambulance/">Mainpuri to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/mathura-to-delhi-ambulance/">Mathura to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/mau-to-delhi-ambulance/">Mau to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/meerut-to-delhi-ambulance/">Meerut to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/mirzapur-to-delhi-ambulance/">Mirzapur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/moradabad-to-delhi-ambulance/">Moradabad to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/muzaffarnagar-to-delhi-ambulance/">Muzaffarnagar to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/gautam-buddh-nagar-to-delhi-ambulance/">Noida (Gautam Buddh Nagar) to Delhi ambulance</a> <small>(Gautam Buddh Nagar)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/pilibhit-to-delhi-ambulance/">Pilibhit to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/pratapgarh-to-delhi-ambulance/">Pratapgarh to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/prayagraj-to-delhi-ambulance/">Prayagraj to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/raebareli-to-delhi-ambulance/">Raebareli to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/rampur-to-delhi-ambulance/">Rampur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/saharanpur-to-delhi-ambulance/">Saharanpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/sambhal-to-delhi-ambulance/">Sambhal to Delhi ambulance</a> <small>(Bahjoi)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/sant-kabir-nagar-to-delhi-ambulance/">Sant Kabir Nagar to Delhi ambulance</a> <small>(Khalilabad)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/shahjahanpur-to-delhi-ambulance/">Shahjahanpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/shamli-to-delhi-ambulance/">Shamli to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/shravasti-to-delhi-ambulance/">Shravasti to Delhi ambulance</a> <small>(Bhinga)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/siddharthnagar-to-delhi-ambulance/">Siddharthnagar to Delhi ambulance</a> <small>(Naugarh)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/sitapur-to-delhi-ambulance/">Sitapur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/sonbhadra-to-delhi-ambulance/">Sonbhadra to Delhi ambulance</a> <small>(Robertsganj)</small></li>
                  <li><a href="/ambulance/uttar-pradesh/sultanpur-to-delhi-ambulance/">Sultanpur to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/unnao-to-delhi-ambulance/">Unnao to Delhi ambulance</a></li>
                  <li><a href="/ambulance/uttar-pradesh/varanasi-to-delhi-ambulance/">Varanasi to Delhi ambulance</a></li>
              </ul>
    </div>
  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/icu-monitor.webp" alt="ICU patient monitor used during critical transfers in Uttar Pradesh" loading="lazy"></div>
    <div>
      <span class="lp-eyebrow">Referral transfers</span>
      <h2 class="lp-h2">Transfers to major hospitals in Uttar Pradesh</h2>
      <p class="lp-p">Patients from district hospitals are often shifted to these referral centres. We arrange BLS, ALS, ICU and ventilator ambulances for these trips:</p>
      <ul class="lp-checks"><li>Lucknow — KGMU, SGPGIMS and Dr. RML Institute of Medical Sciences</li><li>Varanasi — IMS-BHU (Sir Sunderlal Hospital)</li><li>Gorakhpur — AIIMS Gorakhpur and BRD Medical College</li><li>Prayagraj — SRN Hospital (MLN Medical College)</li><li>Kanpur — GSVM Medical College (LLR Hospital)</li><li>Agra — S.N. Medical College</li><li>Aligarh — J.N. Medical College, AMU</li><li>Meerut — LLRM Medical College</li><li>Jhansi — MLB Medical College</li><li>Delhi — AIIMS New Delhi, Safdarjung and other tertiary hospitals</li><li>Rishikesh — AIIMS Rishikesh</li></ul>
      <p class="lp-note">We are a 24/7 ambulance booking and dispatch helpline. Ambulances are operated by independent partner providers; vehicle type, crew and fare are confirmed on the call before dispatch. For the free government ambulance, dial 108. In a life-threatening emergency, also contact the nearest hospital.</p>    </div>
  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Which ambulance does the patient need?</h2>
    </div>
    <div class="lp-table-wrap"><table class="lp-table"><thead><tr><th>Ambulance</th><th>Best for</th><th>Typically on board</th></tr></thead><tbody><tr><td>BLS Ambulance</td><td>Stable patients, admissions, discharges, check-ups</td><td>Stretcher, oxygen, first-aid, trained attendant</td></tr><tr><td>ALS Ambulance</td><td>Serious emergencies, patients who may deteriorate</td><td>Cardiac monitor, defibrillator, airway kit, paramedic</td></tr><tr><td>Cardiac Ambulance</td><td>Suspected heart attack, rhythm problems</td><td>ECG / monitor, defibrillator, cardiac medicines</td></tr><tr><td>ICU Ambulance</td><td>Critical patients, ICU-to-ICU transfers</td><td>Monitor, ventilator, infusion pumps, critical-care crew</td></tr><tr><td>Ventilator Ambulance</td><td>Patients who need breathing support</td><td>Transport ventilator, monitor, suction, oxygen backup</td></tr><tr><td>Air Ambulance</td><td>Long-distance critical transfers</td><td>Aircraft with ICU set-up, doctor, ground ambulances both ends</td></tr><tr><td>Patient Transfer</td><td>Planned hospital-to-hospital or inter-city moves</td><td>Vehicle type matched to the patient</td></tr></tbody></table></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">How it works</span><h2 class="lp-h2">How to book an ambulance in Uttar Pradesh</h2></div>
    <div class="lp-steps"><div class="lp-step"><h3 class="lp-h3">Call or WhatsApp</h3><p>Call <?= e(PHONE_DISPLAY) ?> or send a WhatsApp message. The helpline is answered 24 hours a day.</p></div><div class="lp-step"><h3 class="lp-h3">Share location &amp; condition</h3><p>Tell us the pickup point in Uttar Pradesh, the patient&#039;s condition and the destination hospital.</p></div><div class="lp-step"><h3 class="lp-h3">Ambulance confirmed</h3><p>We confirm the nearest suitable ambulance, the fare and the driver&#039;s contact number before dispatch.</p></div><div class="lp-step"><h3 class="lp-h3">Safe transfer</h3><p>The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.</p></div></div>  </div>
</section>

<section class="lp-section alt">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Ambulance service in Uttar Pradesh — FAQs</h2></div>
    <div class="lp-faq"><details><summary>Do you provide ambulance service in every district of Uttar Pradesh?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. Our 24/7 helpline arranges ambulances in all 75 districts of Uttar Pradesh through partner ambulance operators. Choose your district above for local details, or simply call <?= e(PHONE_DISPLAY) ?>.</p></details><details><summary>Can I book an ICU or ventilator ambulance in Uttar Pradesh?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. ICU and ventilator ambulances can be arranged for critical patients, including transfers from district hospitals to Lucknow and other cities with tertiary hospitals.</p></details><details><summary>Do you arrange inter-state ambulance transfers from Uttar Pradesh?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>Yes. We arrange road ambulances and air ambulances from Uttar Pradesh to Delhi and other states. Share the destination hospital and patient condition for a quote.</p></details><details><summary>Is this the government 108 ambulance service?<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></summary><p>No. We are a private ambulance booking helpline. For the free government emergency ambulance in Uttar Pradesh, dial 108. We arrange private BLS, ALS, ICU, ventilator, cardiac and air ambulances and planned transfers.</p></details></div>  </div>
</section>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Emergency desk</span>
        <h2 class="lp-band-h2">Need an ambulance in Uttar Pradesh right now?</h2>
        <p>Call the 24/7 helpline. We will confirm the nearest suitable ambulance and share the driver's details with you.</p>
        <div class="lp-ctas"><a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"/></svg>Call <?= e(PHONE_DISPLAY) ?></a><a class="btn btn-wa" href="<?= e(wa_href('Hi, I need an ambulance in Uttar Pradesh')) ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/></svg>WhatsApp us</a></div>      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with emergency lights on at night" loading="lazy"></div>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../footer.php'; ?>
