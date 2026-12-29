<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-madhepura/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: expressways to Lucknow,
 * NH-27 past Gorakhpur, Muzaffarpur and Darbhanga, then SH-56 to Saharsa and NH-231 to Madhepura. Jannayak Karpoori
 * Thakur Medical College & Hospital (government) is about 3 km from the town.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-madhepura',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'madhepura',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-30',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Madhepura',
    'secondary' => ['Delhi to Madhepura ambulance', 'Delhi to Udakishunganj ambulance', 'dead body ambulance Delhi to Madhepura'],
    'title'     => 'Ambulance Service Delhi to Madhepura | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Madhepura ambulance via Darbhanga and Saharsa: patient transfer, ICU and dead body ambulances to Madhepura, JNKTMCH and Udakishunganj. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Madhepura',
    'crumb'     => 'Delhi to Madhepura',
    'dest_name' => 'Madhepura',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Madhepura district',
        'lead'    => 'Madhepura is about {km:madhepura} from AIIMS New Delhi, reached through Darbhanga and Saharsa. Plan for {hrs:madhepura} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Madhepura town, the medical college, Udakishunganj and the villages of the district.',
        'body'    => 'Reach the desk on {phone}, by phone or WhatsApp, with the pickup in Delhi and the destination in Madhepura. Partner operators run the ambulances; you confirm the vehicle and fare before the journey begins.',
        'img'     => '/assets/img/routes/delhi-to-madhepura-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Madhepura through Lucknow, Ayodhya and Gorakhpur, then via Darbhanga and Saharsa',
        'chips'   => ['{km:madhepura} from AIIMS Delhi', 'Plan for {hrs:madhepura}', 'Medical college in town', 'Udakishunganj', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Madhepura',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Darbhanga and Saharsa'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Madhepura'], ['AdministrativeArea', 'Madhepura district']],
        'offers' => ['Patient transfer ambulance from Delhi to Madhepura', 'ICU ambulance from Delhi to Madhepura', 'Dead body ambulance from Delhi to Madhepura'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'madhepura',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Madhepura by road',
            'facts_title' => 'Delhi to Madhepura at a glance',
            'facts' => [
                ['Distance', '{km:madhepura} from AIIMS New Delhi to Madhepura town'],
                ['Plan for', '{hrs:madhepura} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur and Muzaffarpur to Darbhanga'],
                ['From Darbhanga', 'South-east on state highway SH-56 to Saharsa'],
                ['Last stretch', 'NH-231 from Saharsa to Madhepura'],
            ],
            'paras' => [
                'Unlike Supaul and Araria, Madhepura is not reached over the Kosi Mahasetu. On the fastest route the ambulance leaves NH-27 at Darbhanga, runs south-east on SH-56 to Saharsa and continues east on NH-231 to Madhepura.',
                'State highways are slower than the corridor, especially through towns, so the last stretch takes longer than its distance suggests. Give the desk the address and a nearby landmark in advance.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'madhepura',
            'eyebrow' => 'Within Madhepura district',
            'h2' => 'Madhepura town and Udakishunganj',
            'intro' => 'Madhepura district has two subdivisions, Madhepura and Udakishunganj. Parts of the district lie in the Kosi flood plain, and in a heavy monsoon some village roads are under water for days.',
            'paras' => [
                'Udakishunganj, in the south of the district, is about {townhq:madhepura:Udakishunganj} from Madhepura town, and about {town:madhepura:Udakishunganj} from AIIMS New Delhi.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Madhepura',
            'h2' => 'Hospitals for patients going to Madhepura',
            'paras' => [
                'Madhepura has its own government medical college: Jannayak Karpoori Thakur Medical College & Hospital, about {care:madhepura:jnktmch} from the town. The district hospital is the Sadar Hospital in Madhepura. Confirm the bed with the college before travelling.',
            ],
            'list' => [
                'Jannayak Karpoori Thakur Medical College & Hospital, Madhepura',
                'Sadar Hospital, Madhepura (district hospital)',
                'Government Medical College & Hospital, Purnia: about {care:madhepura:gmch-purnia} from Madhepura',
                'DMCH, Darbhanga: about {care:madhepura:dmch} from Madhepura',
            ],
            'note' => 'The names are given for planning; we hold no partnership with these hospitals. Admission is agreed with the hospital directly.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Madhepura',
            'subs' => [
                ['h3' => 'Two days, one journey', 'paras' => [
                    'With {hrs:madhepura} on the road, the ambulance is out for most of two calendar days. Leaving Delhi in the early afternoon usually brings it to Madhepura late the next morning or around midday.',
                ]],
                ['h3' => 'Kosi floods', 'paras' => [
                    'Between July and September, ask whether the road to the village is open before setting out. The operator checks the state highway stretch as well, since it carries local traffic and can be slow.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Purnia airport, opened in September 2025, is about {air:madhepura:pxn} from Madhepura and has flights to Delhi. Darbhanga airport is about {air:madhepura:dbr} away. For a patient who cannot manage a full day by road, ask the desk about combining a flight with a road ambulance.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Madhepura',
            'paras' => [
                'Many patients going to Madhepura are continuing treatment at the medical college rather than going home. For that kind of transfer, match the ambulance to what the receiving doctors expect: an ALS or ICU ambulance for someone still being monitored, a patient transfer ambulance with oxygen for a stable patient.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Madhepura',
            'paras' => [
                'Bringing a body to Madhepura takes about {hrs:madhepura} in a freezer-box ambulance. If the village is in the flood-prone south of the district, give the block name so the operator can check how close the vehicle can get.',
                'Before leaving Delhi, look over the [[ambulance-service-delhi-to-bihar#mortuary|documents listed on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Madhepura ambulance enquiry',
            'dest_default' => 'Madhepura',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Madhepura ambulance: questions families ask',
            'items' => [
                ['What is the distance from Delhi to Madhepura?',
                 'About {km:madhepura} by road from AIIMS New Delhi. From Anand Vihar it is about {pick:madhepura:anand-vihar}, and from IGI Airport about {pick:madhepura:igi}.'],
                ['How much time should we allow?',
                 'About {hrs:madhepura} with a patient on board and short stops. The state highway section and monsoon conditions are the main variables.'],
                ['Can the ambulance go directly to the medical college?',
                 'Yes. Jannayak Karpoori Thakur Medical College & Hospital is about {care:madhepura:jnktmch} from Madhepura town; give the ward or emergency department and confirm the admission first.'],
                ['Does the route use the Kosi Mahasetu?',
                 'Not on the fastest route. The ambulance goes through Darbhanga and Saharsa instead, reaching the east of the Kosi on state roads.'],
                ['Is there an ambulance service from Madhepura to Delhi?',
                 'Yes; see the [[/ambulance/bihar/madhepura-to-delhi-ambulance/|Madhepura to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/madhepura/', 'Ambulance service in Madhepura district'],
                ['/ambulance/bihar/madhepura-to-delhi-ambulance/', 'Madhepura to Delhi ambulance'],
                ['ambulance-service-delhi-to-saharsa', 'Delhi to Saharsa ambulance'],
                ['ambulance-service-delhi-to-purnia', 'Delhi to Purnia ambulance'],
                ['ambulance-service-delhi-to-supaul', 'Delhi to Supaul ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Moving a patient to Madhepura?',
        'text' => 'Whether it is home or the medical college, call with the date and the address; the desk sets up the ambulance and a departure time to match.',
    ],
];
