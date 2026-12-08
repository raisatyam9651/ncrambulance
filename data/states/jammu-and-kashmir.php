<?php
/** Jammu and Kashmir: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'srinagar'   => 'Srinagar: SKIMS Soura, SMHS Hospital (GMC Srinagar) and Bone & Joint Hospital Barzulla',
        'jammu'      => 'Jammu: GMC Jammu, Super Speciality Hospital Jammu and AIIMS Jammu at Vijaypur',
        'chandigarh' => 'Chandigarh: PGIMER Chandigarh',
        'delhi'      => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    'group_label' => 'division',
    'groups' => [
        'Jammu'   => ['hubs' => ['jammu', 'chandigarh', 'delhi'], 'airport' => 'Jammu', 'districts' => ['jammu', 'samba', 'kathua', 'udhampur', 'reasi', 'doda', 'kishtwar', 'ramban', 'rajouri', 'poonch']],
        'Kashmir' => ['hubs' => ['srinagar', 'chandigarh', 'delhi'], 'airport' => 'Srinagar', 'districts' => ['srinagar', 'budgam', 'ganderbal', 'anantnag', 'kulgam', 'pulwama', 'shopian', 'baramulla', 'bandipora', 'kupwara']],
    ],
    'routes_to' => ['Chandigarh', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Jammu and Kashmir',
        'paras' => [
            'Jammu and Kashmir has two very different halves. The Kashmir division is a high valley ringed by mountains, with tertiary care centred in Srinagar at SKIMS Soura and the GMC Srinagar hospitals. The Jammu division runs from the Punjab plains at Kathua and Samba up into the Chenab and Pir Panjal hills, with GMC Jammu and AIIMS Jammu at Vijaypur as its main referral centres. Newer government medical colleges at Anantnag, Baramulla, Rajouri, Doda and Kathua now handle many district referrals.',
            'The Jammu-Srinagar highway (NH-44) is the lifeline between the two divisions. It passes Udhampur, the Chenani-Nashri tunnel, Ramban and Banihal before entering the valley through the tunnel near Qazigund. Landslides around Ramban and snow near Banihal can close it at short notice, and the Mughal Road from Poonch and Rajouri to Shopian usually stays shut through winter. Before any long road transfer, we check the current traffic advisory.',
            'Winter changes the plan. Heavy snow can isolate Gurez, Keran and Machil in the north and Paddar and Warwan in Kishtwar, and for critical patients bound for Chandigarh or Delhi, a medical flight from Srinagar or Jammu is often safer than the road. For these trips we arrange the ground ICU ambulance to the airport, the flight and a receiving ambulance.',
            'The free 108 government ambulance service runs across the Union Territory for emergency pickups. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner ambulance operators, including long transfers to PGIMER Chandigarh and Delhi hospitals. Pilgrim seasons, such as the Amarnath Yatra and the Vaishno Devi route through Katra in Reasi, also bring many visitors who may need an ambulance far from home.',
        ],
    ],
    'faqs' => [
        ['Can an ambulance go from Srinagar to Jammu when the highway is closed?', 'Not until NH-44 reopens. When the Jammu-Srinagar highway is shut, we check advisories and can arrange an air ambulance from Srinagar instead, with ground ambulances at both airports.'],
        ['Can I book an ambulance from Jammu to PGIMER Chandigarh or Delhi?', 'Yes. We arrange ALS and ICU ambulances from Jammu, Samba and Kathua to PGIMER Chandigarh, AIIMS New Delhi and other hospitals via Pathankot, with oxygen and crew planned for the full trip.'],
        ['Is the Mughal Road open for ambulances in winter?', 'Usually not. The Mughal Road between Poonch and Shopian is normally closed by snow in winter, so patients from Rajouri and Poonch are taken to Jammu by road and onward if needed.'],
    ],
];
