<?php
/** Delhi: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    // Free government ambulance number used on this state's pages (default 108).
    'govt_number' => '102',
    'hubs' => [
        'aiims'    => 'Ansari Nagar: AIIMS New Delhi, Safdarjung Hospital and the JPN Apex Trauma Centre',
        'rml'      => 'Connaught Place: Dr. Ram Manohar Lohia Hospital and Lady Hardinge Medical College hospitals',
        'lnjp'     => 'Delhi Gate: Lok Nayak Hospital (LNJP), GB Pant Hospital (GIPMER) and Maulana Azad Medical College',
        'gangaram' => 'Rajinder Nagar: Sir Ganga Ram Hospital and BLK-Max Super Speciality Hospital',
        'gtb'      => 'Dilshad Garden: Guru Teg Bahadur Hospital, Rajiv Gandhi Super Speciality Hospital and Delhi State Cancer Institute',
        'rohini'   => 'Rohini: Dr. Baba Saheb Ambedkar Hospital and Rajiv Gandhi Cancer Institute',
        'dwarka'   => 'Dwarka: Indira Gandhi Hospital, Manipal Hospital and Aakash Healthcare',
        'south'    => 'Saket and Sarita Vihar: Max Super Speciality Hospital Saket and Indraprastha Apollo Hospitals',
    ],
    'group_label' => 'region',
    'groups' => [
        'Central Delhi' => ['hubs' => ['rml', 'lnjp', 'gangaram'], 'airport' => 'Delhi (IGI)', 'districts' => ['central-delhi', 'new-delhi', 'old-delhi']],
        'North Delhi'   => ['hubs' => ['rohini', 'lnjp', 'gangaram'], 'airport' => 'Delhi (IGI)', 'districts' => ['north-delhi', 'central-north-delhi', 'north-west-delhi', 'outer-north-delhi']],
        'East Delhi'    => ['hubs' => ['gtb', 'lnjp', 'aiims'], 'airport' => 'Delhi (IGI)', 'districts' => ['east-delhi', 'north-east-delhi']],
        'South Delhi'   => ['hubs' => ['aiims', 'south'], 'airport' => 'Delhi (IGI)', 'districts' => ['south-delhi', 'south-east-delhi']],
        'West Delhi'    => ['hubs' => ['gangaram', 'dwarka', 'aiims'], 'airport' => 'Delhi (IGI)', 'districts' => ['west-delhi', 'south-west-delhi']],
    ],
    'routes_to' => ['Gurugram', 'Noida'],
    'article' => [
        'h2'    => 'Booking an ambulance in Delhi: hospitals, traffic and the 13 districts',
        'paras' => [
            'Delhi has more tertiary hospitals than most states. AIIMS, Safdarjung and the JPN Apex Trauma Centre sit together at Ansari Nagar, Lok Nayak and GB Pant Hospital stand side by side near Delhi Gate, and RML and Lady Hardinge are close to Connaught Place. Large private hospitals are spread across the city, from Sir Ganga Ram in Rajinder Nagar to Apollo at Sarita Vihar and Max at Saket and Shalimar Bagh.',
            'In Delhi, distance is measured in traffic rather than kilometres. The Ring Road, the Outer Ring Road and the Yamuna bridges slow every vehicle at peak hours, and monsoon waterlogging and winter fog add more delay. That is why we try to assign the nearest available partner ambulance to the pickup point, and why we ask families to check the receiving hospital\'s emergency or bed position before the patient leaves home. Tell us too whether the building has a working lift or the patient must be carried down stairs, so the crew brings the right stretcher or carry chair.',
            'Since December 2025 Delhi has 13 revenue districts, including the new Old Delhi, Central North and Outer North districts, while Shahdara district was merged into its neighbours. For a pickup, the neighbourhood is what matters, so just tell us the locality, the nearest landmark and the floor.',
            'Delhi also receives patients from across north India. We arrange transfers from IGI Airport to any hospital, shifts between hospitals, and long-distance ICU ambulances to and from Haryana, Uttar Pradesh, Punjab, Bihar and beyond. The free government CATS ambulance answers on 102, and 112 also connects emergencies; our private helpline arranges vehicles through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from IGI Airport to AIIMS or another Delhi hospital?', 'Yes. Share the flight details and the receiving hospital. We arrange a BLS, ALS or ICU ambulance to meet the patient at the airport and take them straight to the hospital.'],
        ['Which free ambulance should I call in Delhi?', 'Delhi\'s government CATS ambulance is free and answers on 102, and 112 also connects emergencies. Call our helpline when you need a specific ambulance type, a doctor on board or a planned transfer.'],
        ['Do you cover the new Old Delhi, Central North and Outer North districts?', 'Yes. We arrange ambulances across all 13 Delhi districts, including the narrow lanes of Old Delhi, where the patient may need to be carried by stretcher to the nearest main road.'],
    ],
];
