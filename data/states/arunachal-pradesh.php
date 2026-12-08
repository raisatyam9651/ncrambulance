<?php
/** Arunachal Pradesh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'itanagar'  => 'Itanagar: Tomo Riba Institute of Health and Medical Sciences (TRIHMS), Naharlagun and Ramakrishna Mission Hospital',
        'pasighat'  => 'Pasighat: Bakin Pertin General Hospital',
        'dibrugarh' => 'Dibrugarh: Assam Medical College and Hospital (AMCH)',
        'tezpur'    => 'Tezpur: Tezpur Medical College and Hospital',
        'lakhimpur' => 'North Lakhimpur: Lakhimpur Medical College and Hospital',
        'guwahati'  => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
    ],
    // Arunachal has no official administrative divisions in use; these are geographic regions.
    'group_label' => 'region',
    'groups' => [
        'Capital Complex and Papum Pare' => ['hubs' => ['itanagar', 'guwahati'], 'airport' => 'Itanagar (Donyi Polo Airport, Hollongi)', 'districts' => ['itanagar-capital-complex', 'papum-pare']],
        'Subansiri'                      => ['hubs' => ['itanagar', 'lakhimpur'], 'airport' => 'Itanagar (Hollongi) or Lilabari (North Lakhimpur)', 'districts' => ['lower-subansiri', 'keyi-panyor', 'kamle', 'kra-daadi', 'kurung-kumey', 'upper-subansiri']],
        'Kameng and Tawang'              => ['hubs' => ['tezpur', 'guwahati'], 'airport' => 'Tezpur or Guwahati', 'districts' => ['tawang', 'west-kameng', 'east-kameng', 'pakke-kessang', 'bichom']],
        'Siang'                          => ['hubs' => ['pasighat', 'dibrugarh', 'itanagar'], 'airport' => 'Dibrugarh (Mohanbari) or Pasighat', 'districts' => ['east-siang', 'siang', 'upper-siang', 'west-siang', 'lower-siang', 'leparada', 'shi-yomi']],
        'Lohit and Dibang'               => ['hubs' => ['dibrugarh'], 'airport' => 'Dibrugarh (Mohanbari)', 'districts' => ['lohit', 'namsai', 'anjaw', 'lower-dibang-valley', 'dibang-valley']],
        'Tirap, Changlang and Longding'  => ['hubs' => ['dibrugarh'], 'airport' => 'Dibrugarh (Mohanbari)', 'districts' => ['tirap', 'changlang', 'longding']],
    ],
    'routes_to' => ['Guwahati', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Arunachal Pradesh',
        'paras' => [
            'Arunachal Pradesh is the largest state in the North East, and most of it is steep, forested mountain country with long gaps between hospitals. Specialist care inside the state is concentrated in the capital, at TRIHMS in Naharlagun and the Ramakrishna Mission Hospital in Itanagar, while Bakin Pertin General Hospital in Pasighat serves as a referral point for the east. For many districts the nearest large hospital is across the border in Assam: Assam Medical College in Dibrugarh, Tezpur Medical College, Lakhimpur Medical College in North Lakhimpur, or the big hospitals of Guwahati.',
            'Road time, not distance, decides the ambulance. A transfer from Tawang to Tezpur runs through the Sela Tunnel, opened in 2024, and down via Bomdila, and it takes most of a day. Patients from Pasighat reach Dibrugarh over the Bogibeel bridge, and those from Tezu and Namsai use the Dhola-Sadiya bridge into Upper Assam. On journeys this long we arrange ALS or ICU ambulances carrying oxygen for the full trip plus a reserve, with a crew used to hairpin bends and cold.',
            'Weather is the other big risk. Monsoon rain, roughly May to September, brings landslides that can block the Trans-Arunachal Highway and district roads for hours or days, and winter snow affects the high passes of Tawang, West Kameng and Anjaw. We check the route with the partner operator before dispatch and suggest an early start when a road is known to be fragile. Relatives travelling in from outside the state may need an Inner Line Permit.',
            'Air ambulance flights can use Donyi Polo Airport at Hollongi near Itanagar, or Dibrugarh, Tezpur and Guwahati in Assam, depending on where the patient is. The free government 108 ambulance handles emergency pickups. Our helpline is for families who need a private BLS, ALS, ICU or ventilator ambulance for a planned or long-distance transfer, which we arrange through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Itanagar to Guwahati?', 'Yes. We arrange ALS, ICU or ventilator ambulances from Itanagar and Naharlagun to AIIMS Guwahati, GMCH or private hospitals in Guwahati. Share the discharge summary so oxygen and medicines can be planned.'],
        ['How are patients from Tawang moved to Tezpur or Guwahati?', 'By road through the Sela Tunnel and Bomdila, usually a full day\'s drive. We arrange an ALS or ICU ambulance with extra oxygen and suggest an early start, because mountain weather can change quickly.'],
        ['Can a patient from Pasighat or Tezu go to Dibrugarh by ambulance?', 'Yes. Pasighat patients usually cross the Bogibeel bridge, and Tezu or Namsai patients use the Dhola-Sadiya bridge, to reach Assam Medical College in Dibrugarh. Tell us the patient\'s condition when booking.'],
    ],
];
