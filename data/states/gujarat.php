<?php
/** Gujarat: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'ahmedabad' => 'Ahmedabad: Civil Hospital Asarwa, U.N. Mehta Institute of Cardiology and Gujarat Cancer and Research Institute (GCRI)',
        'vadodara'  => 'Vadodara: SSG Hospital (Medical College Baroda), GMERS Medical College Hospital Gotri and Bhailal Amin General Hospital',
        'surat'     => 'Surat: New Civil Hospital, SMIMER Hospital and Kiran Multi Super Speciality Hospital',
        'rajkot'    => 'Rajkot: AIIMS Rajkot and PDU Government Medical College and Civil Hospital',
        'bhavnagar' => 'Bhavnagar: Sir Takhtsinhji General Hospital (Government Medical College) and HCG Hospitals Bhavnagar',
        'jamnagar'  => 'Jamnagar: GG Hospital (Shri M.P. Shah Government Medical College)',
        'bhuj'      => 'Bhuj: GK General Hospital (Gujarat Adani Institute of Medical Sciences)',
        'mumbai'    => 'Mumbai: Tata Memorial Hospital, KEM Hospital and other tertiary hospitals',
    ],
    'group_label' => 'region',
    'groups' => [
        'Saurashtra'      => ['hubs' => ['rajkot', 'ahmedabad', 'bhavnagar'], 'airport' => 'Rajkot (Hirasar), Jamnagar or Bhavnagar', 'districts' => ['rajkot', 'jamnagar', 'bhavnagar', 'junagadh', 'amreli', 'porbandar', 'gir-somnath', 'devbhumi-dwarka', 'morbi', 'botad', 'surendranagar']],
        'Kutch'           => ['hubs' => ['bhuj', 'ahmedabad'], 'airport' => 'Bhuj or Kandla', 'districts' => ['kutch']],
        'North Gujarat'   => ['hubs' => ['ahmedabad'], 'airport' => 'Ahmedabad', 'districts' => ['gandhinagar', 'mehsana', 'patan', 'banaskantha', 'vav-tharad', 'sabarkantha', 'aravalli']],
        'Central Gujarat' => ['hubs' => ['vadodara', 'ahmedabad'], 'airport' => 'Ahmedabad or Vadodara', 'districts' => ['ahmedabad', 'kheda', 'anand', 'vadodara', 'panchmahal', 'mahisagar', 'dahod', 'chhota-udaipur']],
        'South Gujarat'   => ['hubs' => ['surat', 'vadodara', 'mumbai'], 'airport' => 'Surat or Vadodara', 'districts' => ['surat', 'bharuch', 'narmada', 'tapi', 'navsari', 'valsad', 'dang']],
    ],
    'routes_to' => ['Mumbai'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Gujarat',
        'paras' => [
            'Advanced care in Gujarat is spread across four cities. Ahmedabad has the Civil Hospital campus at Asarwa, with the U.N. Mehta cardiac institute and the Gujarat Cancer and Research Institute. Vadodara has SSG Hospital, Surat has the New Civil Hospital and SMIMER, and Rajkot has AIIMS Rajkot and the PDU Civil Hospital for Saurashtra. Bhavnagar, Jamnagar and Bhuj have their own medical college hospitals for first-level referrals.',
            'Distances in the west are long. Kutch is the largest district in India by area, and Bhuj is more than 300 km from Ahmedabad, with the Rann and long dry stretches in between, and truck traffic from the Kandla and Mundra ports crowds the highways towards Ahmedabad. Coastal Saurashtra and Kutch also face cyclone warnings, as during Cyclone Biparjoy in 2023, when roads and power can fail for a day or more. For these journeys we suggest an ICU or ALS ambulance with enough oxygen for the full trip.',
            'The east and south are better connected. NH-48 runs from Shamlaji through Ahmedabad, Vadodara, Surat and Valsad towards Mumbai, and the Ahmedabad-Vadodara Expressway shortens the busiest stretch. In the monsoon, river floods in Vadodara and Surat and waterlogging in Ahmedabad can delay pickups, so share a clear landmark and a phone number that will stay reachable. Families in Valsad and Navsari often choose Mumbai for specialised care.',
            'The free government ambulance in Gujarat is 108. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner operators, for local admissions, inter-city transfers and medical flights from Ahmedabad, Surat, Vadodara, Rajkot or Bhuj. Tell us the pickup district and the receiving hospital, and we will suggest a suitable vehicle.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Bhuj or Rajkot to Ahmedabad?', 'Yes. These are long road transfers of several hours, so we suggest an ALS or ICU ambulance with enough oxygen for the full journey. Tell us the receiving hospital in Ahmedabad.'],
        ['Do you arrange ambulances from Surat or Valsad to Mumbai?', 'Yes. Surat to Mumbai is roughly 280 km on NH-48. We arrange BLS, ICU and ventilator ambulances for this route and can help plan the arrival with the Mumbai hospital.'],
        ['Is an air ambulance possible from Kutch or Saurashtra?', 'Yes, if the treating doctor approves. A ground ambulance takes the patient to Bhuj, Rajkot or another nearby airport, then a medical charter flies to the destination with a receiving ambulance waiting.'],
    ],
];
