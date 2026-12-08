<?php
/** Manipur: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'imphal'       => 'Imphal: Regional Institute of Medical Sciences (RIMS), Jawaharlal Nehru Institute of Medical Sciences (JNIMS) and Shija Hospitals',
        'churachandpur' => 'Churachandpur: Churachandpur Medical College and District Hospital',
        'aizawl'       => 'Aizawl: Zoram Medical College and Hospital and Civil Hospital Aizawl',
        'silchar'      => 'Silchar: Silchar Medical College and Hospital (SMCH)',
        'guwahati'     => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
    ],
    // Manipur has no official administrative divisions; these are geographic regions.
    'group_label' => 'region',
    'groups' => [
        'Imphal Valley'            => ['hubs' => ['imphal', 'guwahati'], 'airport' => 'Imphal', 'districts' => ['imphal-west', 'imphal-east', 'thoubal', 'bishnupur', 'kakching']],
        'Northern Hills'           => ['hubs' => ['imphal', 'guwahati'], 'airport' => 'Imphal or Dimapur', 'districts' => ['senapati', 'kangpokpi', 'ukhrul', 'kamjong']],
        'Southern Hills'           => ['hubs' => ['churachandpur', 'imphal', 'aizawl'], 'airport' => 'Imphal or Aizawl (Lengpui)', 'districts' => ['churachandpur', 'pherzawl']],
        'South-Eastern Hills'      => ['hubs' => ['imphal'], 'airport' => 'Imphal', 'districts' => ['chandel', 'tengnoupal']],
        'Western Hills and Jiribam' => ['hubs' => ['imphal', 'silchar'], 'airport' => 'Imphal or Silchar', 'districts' => ['tamenglong', 'noney', 'jiribam']],
    ],
    'routes_to' => ['Guwahati', 'Delhi', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Manipur',
        'paras' => [
            'Manipur is an oval valley ringed by hills, and almost all specialist care is in the valley. In Imphal, RIMS at Lamphelpat and JNIMS at Porompat are the two government teaching hospitals, and Shija Hospitals at Langol is the main private tertiary hospital. Churachandpur Medical College, opened in 2022 by upgrading the district hospital, is the first medical college in the hill districts. Elsewhere in the hills, district hospitals give first care and send serious cases onward.',
            'Three national highways link the state with the rest of India. NH-2 runs north through Senapati to Kohima and Dimapur, NH-37 runs west through Noney to Jiribam and Silchar, and NH-102 runs south-east to Moreh on the Myanmar border. A road transfer from Imphal to Guwahati via Dimapur takes a long day, so for ventilator or cardiac patients we arrange an ICU ambulance with oxygen for the whole trip plus a reserve.',
            'Monsoon rain from about May to September brings landslides on NH-37 and on the hill sections of NH-2. Since 2023, road movement between the valley and some hill districts has also been affected at times by the local situation. Before any long transfer we check current road conditions with the partner operator and agree the route and the receiving hospital with the family.',
            'For treatment outside the state, many families fly from Imphal airport to Guwahati, Kolkata, Delhi, or Chennai for Vellore. We arrange the ground ambulance to the airport and, for critical patients, an air ambulance with a medical crew. The free government 108 ambulance covers emergency pickups. Our helpline is for private BLS, ALS, ICU and ventilator ambulances arranged through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Imphal to Guwahati by road?', 'Yes. We arrange ALS, ICU or ventilator ambulances from Imphal to Guwahati via Dimapur. It is a long day\'s drive, so share the discharge summary and we will plan oxygen and stops.'],
        ['Can a patient fly from Imphal for treatment in Delhi or Vellore?', 'Yes. We arrange a ground ambulance to Imphal airport and, when needed, an air ambulance with a medical crew. Stable patients may fly on a commercial stretcher, subject to airline approval.'],
        ['Do you arrange ambulances in Churachandpur and other hill districts?', 'Yes, through partner operators wherever roads are open. Because conditions on some hill routes can change, we confirm the route and the receiving hospital with the family before the ambulance leaves.'],
    ],
];
