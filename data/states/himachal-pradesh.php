<?php
/** Himachal Pradesh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'shimla'     => 'Shimla: Indira Gandhi Medical College (IGMC) and Atal Institute of Medical Super Specialities, Chamiyana',
        'tanda'      => 'Tanda: Dr. Rajendra Prasad Government Medical College (RPGMC), Kangra at Tanda',
        'mandi'      => 'Mandi: Shri Lal Bahadur Shastri Government Medical College, Ner Chowk',
        'bilaspur'   => 'Bilaspur: AIIMS Bilaspur, Kothipura',
        'chandigarh' => 'Chandigarh: PGIMER and GMCH Sector 32',
        'delhi'      => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    'group_label' => 'division',
    'groups' => [
        'Shimla' => ['hubs' => ['shimla', 'chandigarh'], 'airport' => 'Chandigarh or Shimla (Jubbarhatti)', 'districts' => ['shimla', 'solan', 'sirmaur', 'kinnaur']],
        'Kangra' => ['hubs' => ['tanda', 'chandigarh'], 'airport' => 'Kangra (Gaggal) or Chandigarh', 'districts' => ['kangra', 'chamba', 'una']],
        'Mandi'  => ['hubs' => ['mandi', 'bilaspur', 'chandigarh'], 'airport' => 'Kullu (Bhuntar) or Chandigarh', 'districts' => ['mandi', 'kullu', 'bilaspur', 'hamirpur', 'lahaul-and-spiti']],
    ],
    'routes_to' => ['Chandigarh', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Himachal Pradesh',
        'paras' => [
            'Almost every ambulance trip in Himachal is a hill journey. Roads follow river valleys and ridges, with sharp bends, single-lane stretches and steep climbs, so a transfer takes far longer than the distance suggests. The main arteries are the Kalka to Shimla highway (NH-5), which continues into Kinnaur, the Chandigarh to Manali highway through Bilaspur, Mandi and Kullu, and the Pathankot to Mandi road through the Kangra valley.',
            'Tertiary care is spread across a few centres. IGMC and the super speciality hospital at Chamiyana serve Shimla and the upper areas, Dr. Rajendra Prasad Government Medical College at Tanda serves Kangra, Chamba and Una, and AIIMS Bilaspur and the Ner Chowk medical college cover the central districts. PGIMER Chandigarh takes many of the most complex cases from the whole state.',
            'Weather drives planning. Monsoon cloudbursts and landslides between July and September regularly shut highways, and in winter snow can close roads in Lahaul and Spiti, Kinnaur, upper Shimla and Chamba. Tourist peaks add their own delays: in summer and around New Year, traffic queues on the roads to Shimla, Manali and Dharamshala can hold up any vehicle for a long time. For long transfers we ask partner operators to carry oxygen for the full trip plus a reserve and, when needed, a ventilator and a driver experienced on hill roads.',
            'Air ambulances can use Kangra (Gaggal), Kullu (Bhuntar) and Shimla (Jubbarhatti), though many flights are routed through Chandigarh. The free government ambulance in Himachal is 108; our private helpline arranges ICU, ventilator and inter-state ambulances through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Shimla to PGIMER Chandigarh?', 'Yes. Shimla to PGIMER is a common transfer of about 115 km on NH-5. We arrange ICU, cardiac and ventilator ambulances, with oxygen planned for slow hill traffic.'],
        ['Can an ambulance reach Lahaul, Spiti or Kinnaur in winter?', 'It depends on snow and road status, and some high routes close for weeks. We check with local operators before confirming, and in some cases air evacuation may be the only practical option.'],
        ['Is the 108 ambulance free in Himachal Pradesh?', 'Yes, 108 is the free government emergency ambulance in Himachal. Call our helpline when you need a specific ambulance type, a planned inter-city transfer or a trip outside the state.'],
    ],
];
