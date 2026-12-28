<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-araria/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route: expressways to Lucknow,
 * NH-27 past Gorakhpur, Muzaffarpur and Darbhanga, over the Kosi (Kosi Mahasetu, 2012), past Forbesganj to Araria.
 * Jogbani (border town opposite Biratnagar, Nepal) is an extra town, not a subdivision.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-araria',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'araria',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-28',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Araria',
    'secondary' => ['Delhi to Araria ambulance', 'Delhi to Forbesganj ambulance', 'Delhi to Jogbani ambulance', 'dead body ambulance Delhi to Araria'],
    'title'     => 'Ambulance Service Delhi to Araria | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Araria ambulance on NH-27 across the Kosi: patient transfer, ICU and dead body ambulances to Araria, Forbesganj and Jogbani. Call ' . PHONE_NUMBER . ' to book.',
    'h1'        => 'Ambulance Service from Delhi to Araria',
    'crumb'     => 'Delhi to Araria',
    'dest_name' => 'Araria',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Araria and Forbesganj',
        'lead'    => 'Araria is about {km:araria} from AIIMS New Delhi on NH-27, the East–West Corridor, which crosses the Kosi and passes Forbesganj on the way. Plan for {hrs:araria} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Araria, Forbesganj, Jogbani and the villages of the district.',
        'body'    => 'Contact {phone} by call or WhatsApp with the patient\'s location in Delhi and the drop-off in Araria district. A partner operator runs the ambulance; the vehicle, crew and fare are agreed before departure.',
        'img'     => '/assets/img/routes/delhi-to-araria-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Araria through Lucknow, Ayodhya, Gorakhpur and Muzaffarpur, then NH-27 via Darbhanga and Forbesganj',
        'chips'   => ['{km:araria} from AIIMS Delhi', 'Plan for {hrs:araria}', 'Forbesganj and Jogbani', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Araria',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Darbhanga and Forbesganj'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Araria'], ['City', 'Forbesganj']],
        'offers' => ['Patient transfer ambulance from Delhi to Araria', 'ICU ambulance from Delhi to Araria', 'Dead body ambulance from Delhi to Araria'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'araria',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Araria by road',
            'facts_title' => 'Delhi to Araria at a glance',
            'facts' => [
                ['Distance', '{km:araria} from AIIMS New Delhi to Araria town'],
                ['Plan for', '{hrs:araria} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 the whole way through Gorakhpur, Muzaffarpur and Darbhanga'],
                ['Kosi crossing', 'Kosi Mahasetu on NH-27, open since 2012'],
                ['Before Araria', 'Forbesganj, about 25 km earlier on the same road'],
            ],
            'paras' => [
                'The ambulance reaches Araria without leaving NH-27. After Darbhanga the highway runs through Jhanjharpur, crosses the Kosi on the Kosi Mahasetu and continues east past Forbesganj to Araria.',
                'The whole Bihar section is on one national highway, so the last hours are not on state roads as they are for Saharsa or Purnia. Fog in Uttar Pradesh in winter is the bigger variable on this trip.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'araria',
            'eyebrow' => 'Within Araria district',
            'h2' => 'Araria, Forbesganj and Jogbani',
            'intro' => 'Araria district has two subdivisions, Araria and Forbesganj. Jogbani, on the Nepal border opposite Biratnagar, is listed in the table as well.',
            'labels' => ['Jogbani' => 'Jogbani (Forbesganj subdivision)'],
            'paras' => [
                'Forbesganj is about {townhq:araria:Forbesganj} from Araria town and comes before it on the way from Delhi. Jogbani is about {townhq:araria:Jogbani} from Araria, north of Forbesganj.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Araria',
            'h2' => 'Hospitals for patients going to Araria',
            'paras' => [
                'The district hospital is the Sadar Hospital in Araria. The nearest government medical college is GMCH Purnia, to the south, and North Bengal Medical College in Siliguri, West Bengal, is the other large hospital in reach, about {care:araria:nbmch} away.',
            ],
            'list' => [
                'Sadar Hospital, Araria (district hospital)',
                'Government Medical College & Hospital, Purnia: about {care:araria:gmch-purnia} from Araria',
                'North Bengal Medical College & Hospital, Siliguri: about {care:araria:nbmch} from Araria',
                'Jannayak Karpoori Thakur Medical College & Hospital, Madhepura: about {care:araria:jnktmch} from Araria',
            ],
            'note' => 'These are reference points, not partners; we are not tied to any hospital. Ask the hospital to confirm admission before you travel.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Araria',
            'subs' => [
                ['h3' => 'Over a day on the road', 'paras' => [
                    'At {hrs:araria}, an ambulance that leaves Delhi in the morning arrives the next morning or later. Ask the operator whether two drivers will share the trip, and keep the patient\'s medicines, water and a charged phone with the attendant.',
                ]],
                ['h3' => 'Rain in Seemanchal', 'paras' => [
                    'Rivers coming down from Nepal cross Araria district, and between July and September some village roads flood. The highway usually stays open; the last kilometres to the house are what need checking.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Purnia airport is about {air:araria:pxn} from Araria and Bagdogra airport about {air:araria:ixb}. Both can be combined with a road ambulance for a patient who should not spend a full day on the road.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Araria',
            'paras' => [
                'An elderly patient going home after a long admission often tires more from the length of the trip than from the illness. Ask for an attendant who will reposition the patient and help with toileting on the way. For anyone still on monitors in the ward, the treating doctor should choose between an ALS and an ICU ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Araria',
            'paras' => [
                'Allow about {hrs:araria} for the body to reach Araria in a freezer-box ambulance. If the burial or cremation is to be in Forbesganj or a village near it, say so, since that comes earlier on the road.',
                'The [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance notes on the Delhi to Bihar page]] list the papers to carry.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Araria ambulance enquiry',
            'dest_default' => 'Araria',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Araria ambulance: questions families ask',
            'items' => [
                ['How far is Araria from Delhi?',
                 'About {km:araria} by road from AIIMS New Delhi. From Noida Sector 18 it is about {pick:araria:noida}, and from Medanta in Gurugram about {pick:araria:medanta}.'],
                ['How long does it take by ambulance?',
                 'Expect {hrs:araria} with a patient, short stops included. Winter fog is the most common reason for a longer trip.'],
                ['Can the ambulance stop at Forbesganj?',
                 'Yes. Forbesganj is about {town:araria:Forbesganj} from AIIMS New Delhi, on NH-27 before Araria.'],
                ['Do you go to Jogbani on the Nepal border?',
                 'Yes, to the Indian side. Jogbani is about {town:araria:Jogbani} from AIIMS New Delhi. For travel beyond the border, ask the desk before booking.'],
                ['Is there a service from Araria to Delhi?',
                 'Yes; see the [[/ambulance/bihar/araria-to-delhi-ambulance/|Araria to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/araria/', 'Ambulance service in Araria district'],
                ['/ambulance/bihar/araria-to-delhi-ambulance/', 'Araria to Delhi ambulance'],
                ['ambulance-service-delhi-to-purnia', 'Delhi to Purnia ambulance'],
                ['ambulance-service-delhi-to-kishanganj', 'Delhi to Kishanganj ambulance'],
                ['ambulance-service-delhi-to-supaul', 'Delhi to Supaul ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Araria?',
        'text' => 'Call as soon as the discharge is planned; for a trip of more than a day the desk needs time to line up the right crew.',
    ],
];
