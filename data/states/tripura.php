<?php
/** Tripura: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'agartala'    => 'Agartala: AGMC and GB Pant Hospital, Tripura Medical College (Dr BRAM Teaching Hospital), IGM Hospital and ILS Hospitals',
        'udaipur'     => 'Udaipur: Gomati District Hospital (Tepania) and Tripura Sundari Sub-Divisional Hospital',
        'dharmanagar' => 'Dharmanagar: North Tripura District Hospital',
        'silchar'     => 'Silchar: Silchar Medical College and Hospital (SMCH)',
        'guwahati'    => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
    ],
    // Tripura has no official administrative divisions; these are geographic regions.
    'group_label' => 'region',
    'groups' => [
        'Western Tripura'  => ['hubs' => ['agartala'], 'airport' => 'Agartala', 'districts' => ['west-tripura', 'sepahijala', 'khowai']],
        'Southern Tripura' => ['hubs' => ['udaipur', 'agartala'], 'airport' => 'Agartala', 'districts' => ['gomati', 'south-tripura']],
        'Central Tripura'  => ['hubs' => ['agartala'], 'airport' => 'Agartala', 'districts' => ['dhalai']],
        'Northern Tripura' => ['hubs' => ['dharmanagar', 'agartala', 'silchar'], 'airport' => 'Agartala or Silchar', 'districts' => ['north-tripura', 'unakoti']],
    ],
    'routes_to' => ['Kolkata', 'Guwahati', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Tripura',
        'paras' => [
            'Tripura is bordered by Bangladesh on three sides, and its only road links to the rest of India run through Assam and Mizoram. Specialist care is concentrated in Agartala, at Agartala Government Medical College with GB Pant Hospital, Tripura Medical College with Dr BR Ambedkar Memorial Teaching Hospital, IGM Hospital and the private ILS Hospitals. District hospitals such as Gomati District Hospital in Udaipur and North Tripura District Hospital in Dharmanagar handle nearer cases and refer serious ones to the capital.',
            'NH-8 is the state\'s lifeline. It enters from Assam in the north, runs through Kumarghat, Ambassa and Teliamura to Agartala, and continues south through Udaipur to Sabroom. The hilly Atharamura stretch between Ambassa and Teliamura is prone to landslides in the monsoon, which can hold up both ambulances and supply trucks. For patients in the north, Silchar Medical College in Assam is often nearer than Agartala.',
            'Going further for treatment is a big decision here. Guwahati is a long road journey through the Barak valley and the hills beyond, and Kolkata is far longer by road, so most families heading to Kolkata, Guwahati or Chennai for Vellore fly from Agartala\'s Maharaja Bir Bikram Airport. We arrange the ground ambulance to the airport, and an air ambulance with an ICU setup when the patient is critical. For long road transfers we send ALS or ICU ambulances with oxygen for the full trip plus a reserve.',
            'The free government 108 ambulance handles emergency pickups across Tripura. Our helpline is for families who need a private BLS, ALS, ICU or ventilator ambulance for a planned or long-distance transfer, which we arrange through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Agartala to Guwahati or Silchar by road?', 'Yes. We arrange ALS, ICU or ventilator ambulances along NH-8 to Silchar and onward to Guwahati. It is a long journey, so share the discharge summary and we will plan oxygen and stops.'],
        ['How do patients from Tripura reach Kolkata for treatment?', 'Most fly from Agartala, because the road route through Assam is very long. We arrange a ground ambulance to Agartala airport and, for critical patients, an air ambulance with an ICU setup and medical crew.'],
        ['Do you arrange ambulances in Dharmanagar and Kailashahar?', 'Yes. Our helpline arranges ambulances through partner operators across North Tripura and Unakoti, for local admissions and for transfers to Agartala or to Silchar Medical College in Assam.'],
    ],
];
