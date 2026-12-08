<?php
/** Kerala: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'thiruvananthapuram' => 'Thiruvananthapuram: Government Medical College Hospital, Sree Chitra Tirunal Institute for Medical Sciences and Technology and Regional Cancer Centre',
        'kochi'              => 'Kochi: Government Medical College Ernakulam, Amrita Institute of Medical Sciences and Aster Medcity',
        'kottayam'           => 'Kottayam: Government Medical College Hospital, Caritas Hospital and Mar Sleeva Medicity, Palai',
        'thrissur'           => 'Thrissur: Government Medical College Thrissur, Jubilee Mission Medical College and Amala Institute of Medical Sciences',
        'kozhikode'          => 'Kozhikode: Government Medical College Hospital, Aster MIMS and Baby Memorial Hospital',
        'kannur'             => 'Kannur: Government Medical College Kannur (Pariyaram), District Hospital Kannur and Malabar Cancer Centre, Thalassery',
        'mangaluru'          => 'Mangaluru: Father Muller Medical College Hospital, KMC Hospital and Yenepoya Medical College Hospital',
    ],
    'group_label' => 'region',
    'groups' => [
        'South Kerala'                 => ['hubs' => ['thiruvananthapuram'], 'airport' => 'Thiruvananthapuram', 'districts' => ['thiruvananthapuram', 'kollam']],
        'Central Travancore and Idukki' => ['hubs' => ['kottayam', 'kochi', 'thiruvananthapuram'], 'airport' => 'Kochi or Thiruvananthapuram', 'districts' => ['pathanamthitta', 'alappuzha', 'kottayam', 'idukki']],
        'Central Kerala'               => ['hubs' => ['kochi', 'thrissur'], 'airport' => 'Kochi or Coimbatore', 'districts' => ['ernakulam', 'thrissur', 'palakkad']],
        'Malabar'                      => ['hubs' => ['kozhikode', 'thrissur'], 'airport' => 'Kozhikode (Karipur)', 'districts' => ['kozhikode', 'malappuram', 'wayanad']],
        'North Malabar'                => ['hubs' => ['kannur', 'mangaluru', 'kozhikode'], 'airport' => 'Kannur or Mangaluru', 'districts' => ['kannur', 'kasaragod']],
    ],
    'routes_to' => ['Vellore', 'Mangaluru', 'Coimbatore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Kerala',
        'paras' => [
            'Kerala is a long, narrow state, and most of its towns sit along NH-66, the coastal highway that runs from Kasaragod to Thiruvananthapuram. The road is crowded through towns, so a 100 km transfer can take longer than the distance suggests. From Thiruvananthapuram to Kasaragod the drive is more than 550 km, so a north to south transfer can take most of a day. Every major city has a government medical college, and private tertiary hospitals cluster in Kochi, Thiruvananthapuram, Kozhikode and Thrissur.',
            'The hill districts need extra care. Idukki and Wayanad are reached by steep ghat roads, including the Thamarassery churam to Wayanad with its nine hairpin bends, and the southwest monsoon from June to September regularly brings landslides and road closures. The 2024 landslides in Wayanad showed how quickly roads can be cut. For a critical patient in Munnar, Kattappana or Kalpetta, an ICU ambulance with spare oxygen and a clear route plan is safer than a basic vehicle.',
            'Kerala has four international airports, at Thiruvananthapuram, Kochi, Kozhikode and Kannur, so air ambulance transfers to Bengaluru, Chennai or Delhi are practical from most districts. Many families also need a ground ICU ambulance to meet a relative arriving from the Gulf on a stretcher booking or a medical flight. In the far north, Kasaragod residents often use Mangaluru hospitals, which are closer than Kozhikode.',
            'In an emergency, call 108 first. Kerala\'s free government ambulance network, Kaniv 108, covers the whole state. Our helpline arranges private ALS, ICU, ventilator and inter-state ambulances through partner operators when you need a planned transfer, a specialist crew or a long journey to Vellore, Bengaluru or Chennai.',
        ],
    ],
    'faqs' => [
        ['Is the 108 ambulance free in Kerala?', 'Yes. Kaniv 108 is the free government emergency ambulance service in Kerala, so call it first in an emergency. Our private helpline arranges ICU, ventilator, long-distance and planned transfers.'],
        ['Can you arrange an ambulance from Kasaragod to Mangaluru?', 'Yes. Mangaluru is about 50 km from Kasaragod town on NH-66, and many families choose hospitals there. We arrange BLS, ALS and ICU ambulances for this route and for the journey home.'],
        ['Can you meet a patient arriving at Kochi airport from the Gulf?', 'Yes. We arrange a ground ambulance at Kochi, Kozhikode, Kannur or Thiruvananthapuram airport to receive the patient and take them to the chosen hospital. Share the flight details and medical summary in advance.'],
    ],
];
