<?php
/**
 * Corridor, airport, local hospital and alias data for District-to-Delhi
 * ambulance route pages across Uttar Pradesh (75), Bihar (38) and Jharkhand (24).
 */
return [
    // Canonical URL slug overrides so high-volume city names are the canonical URL
    // (e.g. motihari-to-delhi-ambulance instead of east-champaran-...).
    // Alternate district slugs automatically 301-redirect here.
    'city_slugs' => [
        'uttar-pradesh' => [
            'kanpur-nagar'       => ['slug' => 'kanpur', 'name' => 'Kanpur', 'alt' => 'Kanpur Nagar'],
            'gautam-buddh-nagar' => ['slug' => 'gautam-buddh-nagar', 'name' => 'Noida (Gautam Buddh Nagar)', 'alt' => 'Gautam Buddh Nagar'],
        ],
        'bihar' => [
            'east-champaran' => ['slug' => 'motihari', 'name' => 'Motihari', 'alt' => 'East Champaran'],
            'west-champaran' => ['slug' => 'bettiah', 'name' => 'Bettiah', 'alt' => 'West Champaran'],
            'saran'          => ['slug' => 'chhapra', 'name' => 'Chhapra', 'alt' => 'Saran'],
            'bhojpur'        => ['slug' => 'ara', 'name' => 'Ara', 'alt' => 'Bhojpur'],
            'rohtas'         => ['slug' => 'sasaram', 'name' => 'Sasaram', 'alt' => 'Rohtas'],
            'nalanda'        => ['slug' => 'nalanda', 'name' => 'Nalanda', 'alt' => 'Bihar Sharif'],
            'vaishali'       => ['slug' => 'vaishali', 'name' => 'Vaishali', 'alt' => 'Hajipur'],
            'kaimur'         => ['slug' => 'kaimur', 'name' => 'Kaimur', 'alt' => 'Bhabua'],
        ],
        'jharkhand' => [
            'east-singhbhum' => ['slug' => 'jamshedpur', 'name' => 'Jamshedpur', 'alt' => 'East Singhbhum'],
            'palamu'         => ['slug' => 'medininagar', 'name' => 'Medininagar', 'alt' => 'Palamu'],
        ],
    ],

    // Additional alternate slugs that 301-redirect to the district's canonical route URL.
    'aliases' => [
        'uttar-pradesh' => [
            'kanpur-nagar' => 'kanpur-nagar',
            'noida'        => 'gautam-buddh-nagar',
        ],
        'bihar' => [
            'east-champaran' => 'east-champaran',
            'west-champaran' => 'west-champaran',
            'saran'          => 'saran',
            'bhojpur'        => 'bhojpur',
            'arrah'          => 'bhojpur',
            'rohtas'         => 'rohtas',
            'bihar-sharif'   => 'nalanda',
            'hajipur'        => 'vaishali',
            'bhabua'         => 'kaimur',
        ],
        'jharkhand' => [
            'east-singhbhum' => 'east-singhbhum',
            'palamu'         => 'palamu',
        ],
    ],

    // Major Delhi NCR destination hospitals served on outstation transfers.
    'delhi_hospitals' => [
        [
            'name' => 'AIIMS New Delhi',
            'area' => 'Ansari Nagar, Ring Road, South Delhi',
            'note' => 'Direct drops at JPNATC Trauma Centre, CN Centre (Cardio-Neuro), BRAIRCH Cancer Centre and Main Hospital.',
        ],
        [
            'name' => 'Safdarjung Hospital',
            'area' => 'Ansari Nagar West, Ring Road (Opposite AIIMS)',
            'note' => '24/7 emergency, burns, trauma, orthopaedics and ICU patient transfers right across from AIIMS.',
        ],
        [
            'name' => 'Dr. RML Hospital',
            'area' => 'Baba Kharak Singh Marg, Connaught Place, New Delhi',
            'note' => 'Critical-care, neuro, cardiology and emergency admissions at Ram Manohar Lohia Hospital.',
        ],
        [
            'name' => 'Sir Ganga Ram Hospital',
            'area' => 'Old Rajinder Nagar, Central Delhi',
            'note' => 'Long-distance ICU, ventilator, liver/kidney transplant and multi-speciality referrals to SGRH.',
        ],
        [
            'name' => 'Indraprastha Apollo Hospital',
            'area' => 'Sarita Vihar, Mathura Road, South Delhi',
            'note' => 'Cardiac, oncology, neuro and transplant bed-to-bed ICU transfers to Apollo New Delhi.',
        ],
        [
            'name' => 'Max Super Speciality Hospital',
            'area' => 'Saket, BLK-Max Pusa Road, Patparganj & Vaishali',
            'note' => 'Planned and emergency ICU, cardiac and surgical patient transfers to Max & BLK-Max hospitals.',
        ],
        [
            'name' => 'Fortis Hospital Delhi NCR',
            'area' => 'Escorts Okhla, Vasant Kunj, Shalimar Bagh, Noida & Gurugram',
            'note' => 'Cardiac and critical-care intercity ambulance transfers to Fortis centres across Delhi NCR.',
        ],
        [
            'name' => 'Medanta – The Medicity',
            'area' => 'Sector 38, Gurugram, Delhi NCR',
            'note' => 'Direct intercity ICU, ventilator and organ-transplant transfers to Medanta Gurugram.',
        ],
    ],

    // Uttar Pradesh division corridors to Delhi NCR (matches divisions in data/india.php).
    'up_corridors' => [
        'Gorakhpur'  => 'Purvanchal Expressway / NH-27 via Ayodhya, Lucknow and Agra–Lucknow Expressway',
        'Basti'      => 'NH-27 via Ayodhya, Lucknow and the Agra–Lucknow / Yamuna Expressway',
        'Devipatan'  => 'NH-927 / NH-27 via Barabanki, Lucknow and Agra–Lucknow Expressway',
        'Ayodhya'    => 'Purvanchal Expressway / Lucknow–Agra Expressway and Yamuna Expressway',
        'Azamgarh'   => 'Purvanchal Expressway via Sultanpur, Lucknow and Agra–Lucknow Expressway',
        'Varanasi'   => 'Purvanchal Expressway / NH-19 via Prayagraj, Kanpur, Agra and Yamuna Expressway',
        'Mirzapur'   => 'NH-19 / NH-35 via Prayagraj, Kanpur, Agra–Lucknow and Yamuna Expressway',
        'Prayagraj'  => 'NH-19 via Kanpur and the Agra–Lucknow / Yamuna Expressway',
        'Chitrakoot' => 'Bundelkhand Expressway joining Agra–Lucknow Expressway and Yamuna Expressway',
        'Jhansi'     => 'NH-44 via Gwalior, Agra and Yamuna Expressway to Delhi NCR',
        'Kanpur'     => 'Agra–Lucknow Expressway and Yamuna Expressway directly to Delhi NCR',
        'Lucknow'    => 'Agra–Lucknow Expressway and Yamuna Expressway directly to Delhi NCR',
        'Bareilly'   => 'NH-9 / NH-530 via Moradabad, Hapur and Delhi–Meerut Expressway',
        'Moradabad'  => 'NH-9 via Hapur, Ghaziabad and Ring Road into Delhi NCR',
        'Agra'       => 'Yamuna Expressway via Noida and DND Flyway directly into Delhi NCR',
        'Aligarh'    => 'Yamuna Expressway / NH-34 via Greater Noida and DND Flyway into Delhi',
        'Meerut'     => 'Delhi–Meerut Expressway (NE-3) and Ring Road into Delhi NCR',
        'Saharanpur' => 'NH-709B / Eastern Peripheral Expressway / Delhi–Saharanpur Highway into Delhi',
    ],

    // Bihar regional corridors, airports and referral hospitals (all 38 districts covered).
    'bihar_regions' => [
        'patna_central' => [
            'districts' => ['patna', 'nalanda', 'bhojpur', 'buxar', 'jehanabad', 'arwal'],
            'corridor'  => 'Purvanchal Expressway (via Buxar/Ghazipur) connecting to Lucknow–Agra and Yamuna Expressway',
            'airport'   => 'Patna Airport (Jay Prakash Narayan International Airport)',
            'hospitals' => 'AIIMS Patna, PMCH Patna, IGIMS Patna and district hospitals',
        ],
        'magadh_south' => [
            'districts' => ['gaya', 'aurangabad', 'nawada', 'rohtas', 'kaimur'],
            'corridor'  => 'NH-19 (Grand Trunk Road) via Varanasi, Prayagraj, Kanpur, Agra and Yamuna Expressway',
            'airport'   => 'Gaya Airport or Varanasi / Patna Airport',
            'hospitals' => 'ANMMCH Gaya, Narayan Medical College (Sasaram) and Sadar Hospitals',
        ],
        'saran_champaran' => [
            'districts' => ['saran', 'siwan', 'gopalganj', 'east-champaran', 'west-champaran'],
            'corridor'  => 'NH-27 (East-West Corridor) via Gopalganj, Gorakhpur, Ayodhya, Lucknow and Agra–Lucknow Expressway',
            'airport'   => 'Gorakhpur Airport or Patna / Darbhanga Airport',
            'hospitals' => 'Sadar Hospitals, Government Medical College Bettiah and Gorakhpur / Patna referral centres',
        ],
        'tirhut_mithila' => [
            'districts' => ['muzaffarpur', 'vaishali', 'sitamarhi', 'sheohar', 'darbhanga', 'madhubani', 'samastipur'],
            'corridor'  => 'NH-27 via Muzaffarpur, Gopalganj, Gorakhpur, Lucknow and Agra–Lucknow Expressway',
            'airport'   => 'Darbhanga Airport or Patna Airport',
            'hospitals' => 'SKMCH Muzaffarpur, DMCH Darbhanga, AIIMS Patna and regional hospitals',
        ],
        'kosi_eastern' => [
            'districts' => ['begusarai', 'khagaria', 'saharsa', 'supaul', 'madhepura', 'bhagalpur', 'banka', 'munger', 'lakhisarai', 'jamui', 'sheikhpura'],
            'corridor'  => 'NH-31 / NH-27 / Purvanchal Expressway via Patna or Buxar toward Lucknow, Agra and Delhi',
            'airport'   => 'Patna, Darbhanga or Deoghar Airport (recommended for Air Ambulance)',
            'hospitals' => 'JLNMCH Bhagalpur, AIIMS Deoghar, AIIMS Patna and Begusarai / Munger hospitals',
        ],
        'seemanchal' => [
            'districts' => ['purnia', 'katihar', 'araria', 'kishanganj'],
            'corridor'  => 'NH-27 (East-West Corridor) via Darbhanga, Muzaffarpur, Gorakhpur, Lucknow and Yamuna Expressway',
            'airport'   => 'Bagdogra, Purnia / Darbhanga or Patna Airport (Air Ambulance available)',
            'hospitals' => 'GMC Purnia, Katihar Medical College and Siliguri / Patna referral centres',
        ],
    ],

    // Jharkhand regional corridors, airports and referral hospitals (all 24 districts covered).
    'jharkhand_regions' => [
        'ranchi_south' => [
            'districts' => ['ranchi', 'khunti', 'gumla', 'simdega', 'lohardaga'],
            'corridor'  => 'NH-33 / NH-19 (GT Road) via Hazaribagh, Varanasi, Prayagraj, Kanpur, Agra and Yamuna Expressway',
            'airport'   => 'Birsa Munda Airport, Ranchi (direct medical flights to Delhi IGI)',
            'hospitals' => 'RIMS Ranchi, Rajendra Institute, Medica / Bhagwan Mahavir Medica and Sadar Hospitals',
        ],
        'kolhan' => [
            'districts' => ['east-singhbhum', 'west-singhbhum', 'seraikela-kharsawan'],
            'corridor'  => 'NH-18 / NH-19 (GT Road) via Ranchi/Dhanbad, Varanasi, Prayagraj, Agra and Yamuna Expressway',
            'airport'   => 'Birsa Munda Airport, Ranchi (or Sonari / Kolkata for Air Ambulance)',
            'hospitals' => 'Tata Main Hospital (TMH), MGM Medical College Jamshedpur and RIMS Ranchi',
        ],
        'coal_belt' => [
            'districts' => ['dhanbad', 'bokaro', 'hazaribagh', 'ramgarh', 'giridih', 'koderma', 'chatra'],
            'corridor'  => 'NH-19 (Grand Trunk Road) via Barhi/Dobhi, Varanasi, Prayagraj, Kanpur and Yamuna Expressway',
            'airport'   => 'Ranchi Airport, Deoghar Airport or Gaya Airport',
            'hospitals' => 'SNMMCH Dhanbad, Bokaro General Hospital, Sheikh Bhikhari Medical College Hazaribagh and RIMS Ranchi',
        ],
        'santhal_pargana' => [
            'districts' => ['deoghar', 'dumka', 'jamtara', 'godda', 'sahibganj', 'pakur'],
            'corridor'  => 'NH-114A / NH-19 via Deoghar, Gaya, Varanasi, Prayagraj, Agra and Yamuna Expressway',
            'airport'   => 'Deoghar Airport (direct flights to Delhi IGI for Air Ambulance)',
            'hospitals' => 'AIIMS Deoghar, Phulo Jhano Medical College Dumka and SNMMCH Dhanbad',
        ],
        'palamu' => [
            'districts' => ['palamu', 'garhwa', 'latehar'],
            'corridor'  => 'NH-39 / NH-19 via Renukoot/Aurangabad, Varanasi, Prayagraj, Kanpur, Agra and Delhi',
            'airport'   => 'Birsa Munda Airport Ranchi, Gaya Airport or Varanasi Airport',
            'hospitals' => 'Medinirai Medical College (Medininagar), Garhwa Sadar Hospital and BHU / RIMS referral centres',
        ],
    ],
];
