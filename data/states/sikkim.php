<?php
/** Sikkim: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'gangtok'  => 'Gangtok: New STNM Hospital (Sochakgang) and Central Referral Hospital (Tadong)',
        'namchi'   => 'Namchi: District Hospital Namchi',
        'siliguri' => 'Siliguri: North Bengal Medical College and Hospital and other large hospitals',
    ],
    // Sikkim has no official administrative divisions; grouped by the traditional four parts of the state.
    'group_label' => 'region',
    'groups' => [
        'East Sikkim'  => ['hubs' => ['gangtok', 'siliguri'], 'airport' => 'Bagdogra or Pakyong', 'districts' => ['gangtok', 'pakyong']],
        'North Sikkim' => ['hubs' => ['gangtok', 'siliguri'], 'airport' => 'Bagdogra', 'districts' => ['mangan']],
        'South Sikkim' => ['hubs' => ['namchi', 'gangtok', 'siliguri'], 'airport' => 'Bagdogra', 'districts' => ['namchi']],
        'West Sikkim'  => ['hubs' => ['gangtok', 'siliguri'], 'airport' => 'Bagdogra', 'districts' => ['gyalshing', 'soreng']],
    ],
    'routes_to' => ['Kolkata', 'Vellore', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Sikkim',
        'paras' => [
            'Sikkim is small, but almost all of it is mountain, and the Teesta valley shapes every road journey. The main hospitals are in Gangtok: New STNM Hospital at Sochakgang, the large government multispecialty hospital, and Central Referral Hospital at Tadong, the teaching hospital of Sikkim Manipal University. District hospitals at Namchi, Gyalshing, Mangan and Singtam handle nearer cases. For further specialist care, families usually travel to Siliguri in West Bengal or on to Kolkata.',
            'Almost all road traffic leaves the state on NH-10, which follows the Teesta through Rangpo and Melli to Sevoke and Siliguri. This highway is cut by landslides and river damage most monsoons, and the October 2023 Teesta flood washed away long stretches. When it is closed, vehicles detour through Kalimpong district, including the NH-717A route via Lava, which adds hours. For a transfer from Gangtok to Siliguri we arrange ALS or ICU ambulances with enough oxygen for a delay, not just the usual drive.',
            'North Sikkim, around Mangan, Chungthang, Lachen and Lachung, is the hardest to reach. Landslides close roads there in the rains, and snow affects higher areas in winter, so pickups depend on the road status that day. We confirm the route with the partner operator before dispatch.',
            'Bagdogra near Siliguri is the usual airport for air ambulance transfers, as flights at Pakyong have been irregular. The treating doctor can advise whether a patient is fit for the road journey or needs a flight. The free government 108 ambulance handles emergency pickups. Our helpline is for private BLS, ALS, ICU and ventilator ambulances for planned or long-distance transfers, arranged through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Gangtok to Siliguri?', 'Yes. We arrange ALS, ICU or ventilator ambulances from Gangtok to North Bengal Medical College or private hospitals in Siliguri. Share the patient\'s reports so oxygen and medicines are planned for possible road delays.'],
        ['What happens if NH-10 is closed during a transfer?', 'The partner operator uses an open alternate route, usually through Kalimpong district, which takes longer. We check the road status before dispatch and plan extra oxygen for the longer journey.'],
        ['Which airport is used for an air ambulance from Sikkim?', 'Usually Bagdogra near Siliguri, a few hours from Gangtok by road. We arrange the ground ICU ambulance to Bagdogra, the medical flight, and a receiving ambulance at the destination city.'],
    ],
];
