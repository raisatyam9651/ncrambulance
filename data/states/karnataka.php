<?php
/** Karnataka: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'bengaluru'  => 'Bengaluru: NIMHANS, Sri Jayadeva Institute of Cardiovascular Sciences and Research, Kidwai Memorial Institute of Oncology and Victoria Hospital (BMCRI)',
        'mysuru'     => 'Mysuru: K.R. Hospital (Mysore Medical College), JSS Hospital and Sri Jayadeva Institute, Mysuru',
        'mangaluru'  => 'Mangaluru and Manipal: Government Wenlock Hospital, Father Muller Medical College Hospital, KMC Hospital Mangaluru and Kasturba Hospital, Manipal',
        'hubballi'   => 'Hubballi-Dharwad: Karnataka Institute of Medical Sciences (KIMS), Hubballi and SDM College of Medical Sciences and Hospital, Dharwad',
        'belagavi'   => 'Belagavi: BIMS District Hospital and KLE Dr. Prabhakar Kore Hospital',
        'kalaburagi' => 'Kalaburagi: GIMS District Hospital, ESIC Medical College Hospital and Sri Jayadeva Institute, Kalaburagi',
        'ballari'    => 'Ballari: Ballari Medical College and Research Centre (formerly VIMS) and its Super Speciality Trauma Centre',
        'davanagere' => 'Davanagere: Chigateri District Hospital, Bapuji Hospital and SS Institute of Medical Sciences',
    ],
    'group_label' => 'division',
    'groups' => [
        'Bengaluru'  => ['hubs' => ['bengaluru', 'davanagere'], 'airport' => 'Bengaluru (Kempegowda International) or Shivamogga', 'districts' => ['bengaluru-urban', 'bengaluru-rural', 'bengaluru-south', 'chikkaballapur', 'kolar', 'tumakuru', 'chitradurga', 'davanagere', 'shivamogga']],
        'Mysuru'     => ['hubs' => ['mysuru', 'mangaluru', 'bengaluru'], 'airport' => 'Mangaluru, Mysuru or Bengaluru', 'districts' => ['mysuru', 'mandya', 'chamarajanagar', 'hassan', 'kodagu', 'chikkamagaluru', 'dakshina-kannada', 'udupi']],
        'Belagavi'   => ['hubs' => ['hubballi', 'belagavi'], 'airport' => 'Hubballi or Belagavi', 'districts' => ['belagavi', 'bagalkot', 'vijayapura', 'dharwad', 'gadag', 'haveri', 'uttara-kannada']],
        'Kalaburagi' => ['hubs' => ['kalaburagi', 'ballari', 'bengaluru'], 'airport' => 'Kalaburagi, Hubballi or Hyderabad', 'districts' => ['kalaburagi', 'bidar', 'yadgir', 'raichur', 'koppal', 'ballari', 'vijayanagara']],
    ],
    'routes_to' => ['Vellore', 'Hyderabad', 'Mumbai'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Karnataka',
        'paras' => [
            'Karnataka\'s specialist care is heavily concentrated in Bengaluru. NIMHANS for brain and spine injuries, Jayadeva for heart emergencies and Kidwai for cancer draw patients from every district, often from 400 to 700 km away. The main feeder roads are NH-48 through Tumakuru, Chitradurga, Davanagere, Hubballi and Belagavi, NH-44 from the Andhra Pradesh border through Chikkaballapur, and the Bengaluru to Mysuru expressway on NH-275. Jayadeva also runs branches in Mysuru and Kalaburagi, which shortens some cardiac transfers.',
            'The coast and the Western Ghats need more planning. Mangaluru and Manipal are the referral centres for Dakshina Kannada, Udupi, Kodagu and much of Chikkamagaluru, and for many families from Kasaragod in Kerala. Roads from the coast to Bengaluru climb through Shiradi, Charmadi or Sampaje ghat, and heavy rain between June and September can bring landslides and closures. For a ventilator patient on a long ghat transfer, ask for an ICU ambulance with spare oxygen cylinders and backup power.',
            'North Karnataka is different again. KIMS in Hubballi, BIMS and KLE in Belagavi, and the medical colleges in Kalaburagi and Ballari are the regional centres, and summer temperatures there often cross 40 degrees Celsius, so air conditioning and fluids matter on long rides. Families in Bidar and Kalaburagi often find Hyderabad closer than Bengaluru, while parts of Belagavi and Vijayapura look towards Miraj, Kolhapur or Pune. Air ambulance flights can start from Bengaluru, Mangaluru, Hubballi, Belagavi or Kalaburagi airports.',
            'In any emergency, call 108 first. It is Karnataka\'s free government ambulance service, known as Arogya Kavacha. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner operators when you need a planned transfer, a specialist crew or a long inter-state journey to Vellore, Hyderabad or Mumbai.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Bengaluru to CMC Vellore?', 'Yes. Vellore is about 210 km from Bengaluru on NH-48 via Hosur and Krishnagiri. We arrange ALS and ICU ambulances on this route, with a paramedic or doctor on board when the patient needs one.'],
        ['Which road do ambulances use from Mangaluru to Bengaluru in the monsoon?', 'Usually NH-75 through Shiradi Ghat. When that road is closed for landslides or repairs, operators switch to Charmadi or Sampaje ghat, which adds travel time, so plan extra oxygen for critical patients.'],
        ['Is the 108 ambulance free in Karnataka?', 'Yes. 108 Arogya Kavacha is the free government emergency ambulance in Karnataka, so call it first in an emergency. Our private helpline is for ICU, ventilator, long-distance and planned transfers.'],
    ],
];
