<?php
/** Telangana: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'hyderabad'    => 'Hyderabad: NIMS Punjagutta, Osmania General Hospital, Gandhi Hospital and large private hospitals in Banjara Hills, Jubilee Hills and Gachibowli',
        'bibinagar'    => 'Bibinagar: AIIMS Bibinagar on the Hyderabad-Warangal highway',
        'warangal'     => 'Warangal: MGM Hospital (Kakatiya Medical College) and private multispeciality hospitals in Hanamkonda',
        'karimnagar'   => 'Karimnagar: Government General Hospital Karimnagar, Prathima Institute of Medical Sciences and Chalmeda Anand Rao Institute of Medical Sciences',
        'nizamabad'    => 'Nizamabad: Government General Hospital (Government Medical College) Nizamabad',
        'adilabad'     => 'Adilabad: Rajiv Gandhi Institute of Medical Sciences (RIMS) Adilabad',
        'khammam'      => 'Khammam: Government General Hospital (Government Medical College) Khammam and Mamata General Hospital',
        'mahabubnagar' => 'Mahabubnagar: Government General Hospital (Government Medical College) Mahabubnagar and SVS Medical College Hospital',
    ],
    'group_label' => 'region',
    'groups' => [
        'Hyderabad Metro'  => ['hubs' => ['hyderabad', 'bibinagar'], 'airport' => 'Hyderabad (Shamshabad)', 'districts' => ['hyderabad', 'medchal-malkajgiri', 'ranga-reddy', 'sangareddy', 'vikarabad']],
        'North Telangana'  => ['hubs' => ['adilabad', 'nizamabad', 'hyderabad'], 'airport' => 'Hyderabad or Nagpur', 'districts' => ['adilabad', 'komaram-bheem-asifabad', 'mancherial', 'nirmal', 'nizamabad', 'kamareddy']],
        'Karimnagar-Medak' => ['hubs' => ['karimnagar', 'hyderabad'], 'airport' => 'Hyderabad (Shamshabad)', 'districts' => ['karimnagar', 'jagtial', 'peddapalli', 'rajanna-sircilla', 'siddipet', 'medak']],
        'Warangal-Khammam' => ['hubs' => ['warangal', 'khammam', 'hyderabad'], 'airport' => 'Hyderabad or Vijayawada', 'districts' => ['hanumakonda', 'warangal', 'jangaon', 'mahabubabad', 'mulugu', 'jayashankar-bhupalpally', 'khammam', 'bhadradri-kothagudem']],
        'Nalgonda'         => ['hubs' => ['bibinagar', 'hyderabad'], 'airport' => 'Hyderabad (Shamshabad)', 'districts' => ['nalgonda', 'suryapet', 'yadadri-bhuvanagiri']],
        'Palamuru'         => ['hubs' => ['mahabubnagar', 'hyderabad'], 'airport' => 'Hyderabad (Shamshabad)', 'districts' => ['mahabubnagar', 'nagarkurnool', 'wanaparthy', 'jogulamba-gadwal', 'narayanpet']],
    ],
    'routes_to' => ['Vellore', 'Mumbai'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Telangana',
        'paras' => [
            'Tertiary care in Telangana is concentrated in Hyderabad. NIMS at Punjagutta, Osmania General Hospital, Gandhi Hospital and the MNJ Institute of Oncology take the most serious government referrals, while large private hospitals cluster in Banjara Hills, Jubilee Hills, Secunderabad and Gachibowli. AIIMS Bibinagar sits about 40 km east of the city on the Warangal highway. Most district transfers therefore run into Hyderabad on radial roads: NH-44 from Adilabad and Nizamabad, NH-163 from Warangal, NH-65 from Suryapet and the Rajiv Rahadari from Karimnagar and Ramagundam.',
            'Regional teaching hospitals handle a lot before that. MGM Hospital in Warangal serves the eastern districts, the Government General Hospitals at Karimnagar, Nizamabad, Khammam and Mahabubnagar serve their own belts, and RIMS Adilabad covers the far north. Complex cardiac, neuro, transplant and cancer cases usually still move on to Hyderabad. From Adilabad or Asifabad that is a run of about 300 km, and for some families near the Maharashtra border, Nagpur is closer.',
            'Terrain changes the plan. The Godavari belt of Mulugu, Bhupalpally, Bhadradri Kothagudem and Asifabad is forested tribal country, where monsoon floods around Bhadrachalam and low causeways can cut roads for days. Summer heat in the interior often crosses 44 degrees, which matters for elderly and cardiac patients on long rides. On these routes an ALS or ICU ambulance with spare oxygen is a safer choice than a basic van.',
            'Our helpline arranges BLS, ALS, ICU, ventilator and cardiac ambulances through partner operators across all 33 districts, and air ambulances from Rajiv Gandhi International Airport at Shamshabad. In an emergency, call the free government 108 service first. Families mostly use us for planned hospital-to-hospital transfers, discharges home and long-distance moves to CMC Vellore or Mumbai.',
        ],
    ],
    'faqs' => [
        ['Can I book an ICU ambulance from Adilabad or Nizamabad to Hyderabad?', 'Yes. We arrange ICU and ventilator ambulances on NH-44 from Adilabad, Nirmal, Nizamabad and Kamareddy to NIMS, Osmania, Gandhi or any private hospital in Hyderabad, with oxygen planned for the full journey.'],
        ['Can you arrange a transfer to AIIMS Bibinagar?', 'Yes. AIIMS Bibinagar is in Yadadri Bhuvanagiri district, about 40 km east of Hyderabad on the Warangal highway. We arrange transfers there from Hyderabad, Warangal, Nalgonda and nearby districts.'],
        ['Is an air ambulance possible from Telangana?', 'Yes. Air ambulance flights operate from Rajiv Gandhi International Airport, Shamshabad. We coordinate the ground ICU ambulance from your district to the aircraft and from the destination airport to the receiving hospital.'],
    ],
];
