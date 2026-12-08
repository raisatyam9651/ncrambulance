<?php
/** Chandigarh: referral hubs, district group and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'chandigarh' => 'Chandigarh: PGIMER, GMCH Sector 32 and GMSH Sector 16',
        'mohali'     => 'Mohali: Fortis Hospital, Max Super Speciality Hospital and Homi Bhabha Cancer Hospital (New Chandigarh)',
        'panchkula'  => 'Panchkula: Civil Hospital Sector 6, Paras Hospital and Alchemist Hospital',
        'delhi'      => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    'group_label' => 'region',
    'groups' => [
        'Chandigarh Tricity' => ['hubs' => ['chandigarh', 'mohali', 'panchkula'], 'airport' => 'Chandigarh', 'districts' => ['chandigarh']],
    ],
    'routes_to' => ['Delhi'],
    'article' => [
        'h2'    => 'Booking an ambulance in Chandigarh and the Tricity',
        'paras' => [
            'Chandigarh is a small, planned city, but it is the referral centre for a very large region. PGIMER in Sector 12 receives serious cases from Punjab, Haryana, Himachal Pradesh and Jammu and Kashmir, and GMCH Sector 32 and GMSH Sector 16 handle heavy emergency loads of their own. Mohali and Panchkula, which form the Tricity with Chandigarh, add large private hospitals and the Homi Bhabha Cancer Hospital at New Chandigarh.',
            'The sector grid makes most pickups easy to find, but the entry roads can be slow. Zirakpur and the Delhi highway (NH-44), the Kalka and Shimla road through Panchkula, and the Kharar side of Mohali carry heavy traffic at peak hours. Give us the sector, house number and a landmark, and tell us which hospital and block the patient is going to, because PGIMER has separate emergency, trauma and cardiac blocks.',
            'Many trips start or end outside the city: hill transfers from Shimla, Solan or Kullu, long-distance ICU moves to Delhi and Gurugram, and discharge journeys home to towns and villages in Punjab and Haryana. We plan oxygen, crew and vehicle type for the distance. In winter, dense fog on NH-44 and the Punjab highways can slow night transfers, so many families prefer to travel by day when the patient\'s condition allows. Air ambulances use Chandigarh International Airport, on the Mohali side of the city.',
            'The free government ambulance in Chandigarh is 108, run by the UT health department with the police. Our private helpline arranges BLS, ALS, ICU, ventilator and cardiac ambulances through partner operators across the Tricity.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Chandigarh to Delhi?', 'Yes. Chandigarh to Delhi is about 250 km on NH-44. We arrange ICU, ventilator and cardiac ambulances and can plan the trip around the discharge time and the receiving hospital.'],
        ['Do you cover Mohali, Panchkula and Zirakpur?', 'Yes. We arrange ambulances across Chandigarh, Mohali, Panchkula, Zirakpur and nearby towns, including transfers between Tricity hospitals and to PGIMER, GMCH Sector 32 and GMSH Sector 16.'],
    ],
];
