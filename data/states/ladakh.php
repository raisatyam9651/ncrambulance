<?php
/** Ladakh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'leh'        => 'Leh: Sonam Norboo Memorial (SNM) Hospital',
        'kargil'     => 'Kargil: District Hospital Kargil',
        'srinagar'   => 'Srinagar: SKIMS Soura and SMHS Hospital',
        'chandigarh' => 'Chandigarh: PGIMER Chandigarh',
        'delhi'      => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    // Ladakh is a single administrative division, so districts are grouped by the two original districts they were carved from.
    'group_label' => 'region',
    'groups' => [
        'Leh'    => ['hubs' => ['leh', 'delhi', 'chandigarh'], 'airport' => 'Leh', 'districts' => ['leh', 'nubra', 'changthang', 'sham']],
        'Kargil' => ['hubs' => ['kargil', 'srinagar', 'leh'], 'airport' => 'Leh or Srinagar', 'districts' => ['kargil', 'drass', 'sankoo', 'zanskar']],
    ],
    'routes_to' => ['Delhi', 'Chandigarh', 'Srinagar'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Ladakh',
        'paras' => [
            'Ladakh is a high-altitude cold desert. Leh sits at about 3,500 metres and Kargil at about 2,700 metres, and villages in Changthang and on the Khardung La road to Nubra are higher still. The main government hospitals are SNM Hospital in Leh and the District Hospital in Kargil. For advanced cardiac, neuro or trauma care, patients are usually flown or driven to Srinagar, Chandigarh or Delhi. The Union Territory now has eight districts: Leh, Kargil and the newer Nubra, Sham, Changthang, Zanskar, Drass and Sankoo.',
            'Roads into Ladakh close for months at a time. The Srinagar-Leh highway crosses Zojila, and the Manali-Leh road crosses Baralacha La and Tanglang La; both routes are usually shut by snow from late autumn into spring. Zanskar can be cut off whenever Pensi La is closed. In winter, Leh airport is often the only practical way out, and flights there mostly operate in the morning because of wind and weather.',
            'Altitude also affects how a patient should travel. Altitude sickness, breathlessness and chest problems are common among visitors, and a long road journey over high passes can make them worse. Ambulances on these routes need a generous oxygen supply with reserve, and for serious cases the treating doctor decides whether a road descent or a flight is the safer choice.',
            'The free 108 government ambulance service covers villages across Ladakh for emergencies. Our helpline arranges air ambulance flights from Leh, ground ICU ambulances to the airport, and long road transfers to Srinagar or Manali when the passes are open, all through partner ambulance operators.',
        ],
    ],
    'faqs' => [
        ['Can a patient be shifted from Leh to Delhi by road in winter?', 'Usually not, because Zojila and the Manali-Leh passes are generally closed by snow. In winter, a medical flight from Leh airport with ground ambulances at both ends is the realistic option.'],
        ['Do ambulances from Leh carry extra oxygen?', 'For high-altitude transfers we ask partner operators to plan oxygen for the full journey plus a reserve, because passes such as Khardung La and Tanglang La are well above 5,000 metres.'],
        ['How are patients from Kargil or Zanskar moved to a bigger hospital?', 'Most first reach the District Hospital in Kargil. Onward transfer goes to Srinagar over Zojila when it is open, or to Leh airport for a medical flight when the pass is closed.'],
    ],
];
