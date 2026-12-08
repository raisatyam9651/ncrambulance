<?php
/** Maharashtra: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'mumbai'        => 'Mumbai: KEM Hospital, Tata Memorial Hospital, Sir JJ Hospital and LTMG (Sion) Hospital',
        'pune'          => 'Pune: Sassoon General Hospital, KEM Hospital Pune and Ruby Hall Clinic',
        'nagpur'        => 'Nagpur: AIIMS Nagpur, Government Medical College and Hospital and Indira Gandhi Government Medical College (Mayo Hospital)',
        'sambhajinagar' => 'Chhatrapati Sambhajinagar: Government Medical College and Hospital (Ghati) and MGM Medical College Hospital',
        'nashik'        => 'Nashik: District Civil Hospital and Dr. Vasantrao Pawar Medical College Hospital',
        'kolhapur'      => 'Kolhapur: CPR Hospital (Rajarshee Chhatrapati Shahu Maharaj Government Medical College)',
        'miraj'         => 'Miraj: Government Medical College and Hospital, Miraj',
        'goa'           => 'Goa: Goa Medical College and Hospital, Bambolim',
    ],
    'group_label' => 'division',
    'groups' => [
        'Konkan'                    => ['hubs' => ['mumbai', 'pune'], 'airport' => 'Mumbai', 'districts' => ['mumbai-city', 'mumbai-suburban', 'thane', 'palghar', 'raigad', 'ratnagiri', 'sindhudurg']],
        'Pune'                      => ['hubs' => ['pune', 'kolhapur', 'miraj'], 'airport' => 'Pune or Kolhapur', 'districts' => ['pune', 'satara', 'sangli', 'solapur', 'kolhapur']],
        'Nashik'                    => ['hubs' => ['nashik', 'mumbai', 'pune'], 'airport' => 'Nashik (Ozar) or Mumbai', 'districts' => ['nashik', 'dhule', 'nandurbar', 'jalgaon', 'ahilyanagar']],
        'Chhatrapati Sambhajinagar' => ['hubs' => ['sambhajinagar', 'pune', 'mumbai'], 'airport' => 'Chhatrapati Sambhajinagar or Nanded', 'districts' => ['chhatrapati-sambhajinagar', 'jalna', 'beed', 'dharashiv', 'latur', 'nanded', 'parbhani', 'hingoli']],
        'Amravati'                  => ['hubs' => ['nagpur', 'sambhajinagar'], 'airport' => 'Nagpur', 'districts' => ['amravati', 'akola', 'washim', 'buldhana', 'yavatmal']],
        'Nagpur'                    => ['hubs' => ['nagpur'], 'airport' => 'Nagpur', 'districts' => ['nagpur', 'wardha', 'bhandara', 'gondia', 'chandrapur', 'gadchiroli']],
    ],
    // South Konkan looks to Kolhapur and Goa rather than Mumbai.
    'district_overrides' => [
        'ratnagiri'  => ['hubs' => ['kolhapur', 'mumbai', 'goa'], 'airport' => 'Kolhapur or Mumbai'],
        'sindhudurg' => ['hubs' => ['goa', 'kolhapur', 'mumbai'], 'airport' => 'Mopa (Goa) or Kolhapur'],
    ],
    'routes_to' => ['Hyderabad', 'Bengaluru', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Maharashtra',
        'paras' => [
            'Advanced care in Maharashtra is concentrated in a few cities. Mumbai has KEM, Tata Memorial, Sir JJ and Sion hospitals, Pune has Sassoon and large private centres, and Nagpur has AIIMS Nagpur and two government medical colleges serving Vidarbha. Chhatrapati Sambhajinagar plays the same role for Marathwada. Most long transfers in the state run towards one of these cities, so the right ambulance depends on how far the patient is from them.',
            'The Western Ghats shape travel on the western side. The Mumbai-Pune Expressway, Kasara ghat on the Nashik road and the ghat roads from Ratnagiri and Sindhudurg up to Kolhapur all slow down in heavy monsoon rain, and landslides can close roads for hours. Along the Konkan coast NH-66 is the main road, and families in Sindhudurg often find Goa Medical College closer than Mumbai. On these routes an ICU ambulance with extra oxygen is safer than a basic van.',
            'In the east, distances are long rather than steep. Patients from Gadchiroli, Gondia and Chandrapur may travel several hours to Nagpur, and Vidarbha summers are very hot, so working air conditioning matters. The Samruddhi Mahamarg now links Nagpur with the Mumbai region through Chhatrapati Sambhajinagar and Nashik districts, which can shorten long inter-city transfers. Many families in Marathwada and southern Maharashtra also travel to Hyderabad or Bengaluru for treatment.',
            'For the free government ambulance, dial 108. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner operators across all 36 districts, and can plan bed-to-bed transfers through Mumbai, Pune, Nagpur or Chhatrapati Sambhajinagar airports when the road journey is too long.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Pune or Nashik to a Mumbai hospital?', 'Yes. We arrange BLS, ICU and ventilator ambulances to Mumbai hospitals such as KEM and Tata Memorial. Share the hospital name and admission details so the crew can plan the route.'],
        ['Where are serious cases from Gadchiroli or Chandrapur usually referred?', 'Most serious cases from eastern Vidarbha go to AIIMS Nagpur or the Government Medical College, Nagpur. For long forest-road journeys, choose an ambulance with oxygen backup and a trained attendant.'],
        ['How do monsoon ghat roads affect an ambulance transfer?', 'Heavy rain and landslides can slow ghat roads such as Kasara and Amba for hours. For critical patients we suggest an ICU ambulance with extra oxygen and a start time planned around conditions.'],
    ],
];
