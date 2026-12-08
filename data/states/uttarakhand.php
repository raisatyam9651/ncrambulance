<?php
/** Uttarakhand: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'rishikesh' => 'Rishikesh: AIIMS Rishikesh',
        'dehradun'  => 'Dehradun: Government Doon Medical College Hospital, Himalayan Hospital Jolly Grant and Shri Mahant Indiresh Hospital',
        'srinagar'  => 'Srinagar (Garhwal): Veer Chandra Singh Garhwali Government Medical College and Base Hospital Srikot',
        'haldwani'  => 'Haldwani: Government Medical College and Dr. Susheela Tiwari Government Hospital',
        'delhi'     => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    'group_label' => 'division',
    'groups' => [
        'Garhwal' => ['hubs' => ['rishikesh', 'dehradun', 'srinagar'], 'airport' => 'Dehradun (Jolly Grant)', 'districts' => ['dehradun', 'haridwar', 'tehri-garhwal', 'uttarkashi', 'chamoli', 'rudraprayag', 'pauri-garhwal']],
        'Kumaon'  => ['hubs' => ['haldwani', 'rishikesh', 'delhi'], 'airport' => 'Pantnagar', 'districts' => ['nainital', 'udham-singh-nagar', 'almora', 'bageshwar', 'pithoragarh', 'champawat']],
    ],
    'routes_to' => ['Delhi', 'Chandigarh'],
    'article' => [
        'h2'    => 'Hill roads, yatra season and referrals: booking an ambulance in Uttarakhand',
        'paras' => [
            'Uttarakhand has two very different kinds of terrain. Dehradun, Haridwar and Udham Singh Nagar lie in the Doon valley and the plains, with fast roads to Delhi. The rest of the state is mountain country, where a 100 km trip on a hill road can take several hours and a transfer from Chamoli, Uttarkashi or Pithoragarh to a large hospital can take most of a day.',
            'Tertiary care is concentrated at the foot of the hills. In Garhwal, most serious cases go to AIIMS Rishikesh, Himalayan Hospital at Jolly Grant or the Dehradun hospitals, with Base Hospital Srikot at Srinagar serving the middle hills. In Kumaon, the Government Medical College at Haldwani is the main referral centre: patients from Almora and Bageshwar come down through Bhowali, and those from Pithoragarh and Champawat usually take the Tanakpur road. Beyond that, families head to Delhi or Chandigarh, and people in Haridwar and Udham Singh Nagar also use hospitals across the border in Meerut and Bareilly.',
            'Season matters. From late April to November the Char Dham yatra fills the roads from Rishikesh towards Badrinath, Kedarnath, Gangotri and Yamunotri. Monsoon landslides between July and September can block routes for hours or days, and winter snow closes higher roads. For long hill transfers we ask partner operators to carry oxygen for the whole trip plus a reserve, and to bring ventilator support when the patient needs it.',
            'Air ambulances fly from Jolly Grant near Dehradun and from Pantnagar. The free government ambulance in Uttarakhand is 108; our private helpline arranges ICU, ventilator and long-distance ambulances through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Dehradun or Rishikesh to Delhi?', 'Yes. Dehradun to Delhi is a regular transfer of around 250 km through the plains. We arrange ICU, ventilator and cardiac ambulances once you confirm the receiving hospital.'],
        ['What happens if a landslide blocks the road during a hill transfer?', 'The crew checks road status before leaving and carries extra oxygen. If a road is shut, the driver may wait, take a diversion or go to the nearest open hospital.'],
        ['Do you arrange ambulances during the Char Dham yatra?', 'Yes. We arrange ambulances for pilgrims who fall ill on the yatra routes, usually to Srinagar, Rishikesh or Dehradun. Yatra traffic is heavy, so share the exact location and the patient\'s condition.'],
    ],
];
