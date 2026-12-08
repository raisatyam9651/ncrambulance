<?php
/** Jharkhand: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'ranchi'     => 'Ranchi: Rajendra Institute of Medical Sciences (RIMS) and Medanta Ranchi',
        'jamshedpur' => 'Jamshedpur: Tata Main Hospital and MGM Medical College & Hospital',
        'dhanbad'    => 'Dhanbad: Shaheed Nirmal Mahto Medical College & Hospital (SNMMCH) and Central Hospital (BCCL)',
        'hazaribagh' => 'Hazaribagh: Sheikh Bhikhari Medical College & Hospital',
        'deoghar'    => 'Deoghar: AIIMS Deoghar',
        'kolkata'    => 'Kolkata: SSKM Hospital, Tata Medical Center and other tertiary hospitals',
        'varanasi'   => 'Varanasi: IMS-BHU (Sir Sunderlal Hospital)',
    ],
    'group_label' => 'division',
    'groups' => [
        'South Chotanagpur' => ['hubs' => ['ranchi'], 'airport' => 'Ranchi', 'districts' => ['ranchi', 'khunti', 'gumla', 'simdega', 'lohardaga']],
        'North Chotanagpur' => ['hubs' => ['ranchi', 'dhanbad', 'hazaribagh'], 'airport' => 'Ranchi or Deoghar', 'districts' => ['hazaribagh', 'chatra', 'koderma', 'giridih', 'ramgarh', 'bokaro', 'dhanbad']],
        'Kolhan'            => ['hubs' => ['jamshedpur', 'ranchi', 'kolkata'], 'airport' => 'Ranchi or Kolkata', 'districts' => ['east-singhbhum', 'west-singhbhum', 'seraikela-kharsawan']],
        'Santhal Pargana'   => ['hubs' => ['deoghar', 'dhanbad', 'kolkata'], 'airport' => 'Deoghar', 'districts' => ['dumka', 'jamtara', 'deoghar', 'godda', 'sahibganj', 'pakur']],
        'Palamu'            => ['hubs' => ['ranchi', 'varanasi'], 'airport' => 'Ranchi', 'districts' => ['palamu', 'garhwa', 'latehar']],
    ],
    'routes_to' => ['Delhi', 'Kolkata'],
    'article' => [
        'h2'    => 'Booking an ambulance in Jharkhand: terrain, hospitals and routes',
        'paras' => [
            'Jharkhand sits on the Chotanagpur plateau, and much of the state is forest, hills and mining country. Distances between district towns and Ranchi are long, roads through Latehar, Gumla, Simdega and the Santhal Pargana hills are narrow in places, and night driving on forest stretches is slow. In the coal and steel belt of Dhanbad, Bokaro and Jamshedpur, mining and industrial injuries add to the emergency load.',
            'Most critical referrals end up at RIMS in Ranchi, the state\'s largest government hospital, or at the large private hospitals in the capital. Kolhan patients use Tata Main Hospital and MGM Medical College in Jamshedpur, the coal belt relies on SNMMCH and Central Hospital in Dhanbad, and AIIMS Deoghar now serves Santhal Pargana. Families in Palamu and Garhwa often travel to IMS-BHU in Varanasi, and many from the east go on to Kolkata. Ranchi is also home to two large mental health institutions at Kanke, the Central Institute of Psychiatry and RINPAS, and we arrange planned transfers there with a trained attendant.',
            'The main corridors are the Grand Trunk Road (NH-19) through Hazaribagh, Giridih and Dhanbad districts, and the Ranchi to Jamshedpur highway. During the Shravani Mela in July and August, roads around Deoghar and Basukinath carry very heavy pilgrim traffic. For ICU or ventilator transfers to Kolkata or Delhi we plan oxygen for the full distance plus a margin, and air ambulances usually fly from Ranchi, Deoghar or Kolkata.',
            'The free government ambulance in Jharkhand is 108. Our private helpline arranges vehicles through partner operators when you need a specific ambulance type, a doctor on board or a planned inter-city transfer.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Ranchi or Jamshedpur to Kolkata?', 'Yes. These are long road transfers, so we arrange ICU or ventilator ambulances with enough oxygen and a trained crew. For very unstable patients, an air ambulance from Ranchi may be discussed.'],
        ['Do you arrange transfers to AIIMS Deoghar?', 'Yes. We arrange ambulances from Dumka, Godda, Jamtara, Pakur, Sahibganj and nearby districts to AIIMS Deoghar. Please confirm the department and admission with the hospital before the trip.'],
        ['What is the free ambulance number in Jharkhand?', 'Dial 108 for the free government emergency ambulance. Call our helpline when you need a particular ambulance type, a doctor on board or a planned transfer to another city.'],
    ],
];
