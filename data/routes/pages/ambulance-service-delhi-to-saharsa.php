<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-saharsa/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: expressways to Lucknow,
 * NH-27 past Gorakhpur and Muzaffarpur to Darbhanga, then SH-56 south-east to Saharsa. Lord Buddha Koshi Medical
 * College is private.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-saharsa',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'saharsa',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-30',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Saharsa',
    'secondary' => ['Delhi to Saharsa ambulance', 'Delhi to Simri Bakhtiyarpur ambulance', 'dead body ambulance Delhi to Saharsa'],
    'title'     => 'Ambulance Service Delhi to Saharsa | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Saharsa ambulance, about 1,150 km via Darbhanga: patient transfer, ICU and dead body ambulances to Saharsa and Simri Bakhtiyarpur. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Saharsa',
    'crumb'     => 'Delhi to Saharsa',
    'dest_name' => 'Saharsa',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Saharsa district',
        'lead'    => 'Saharsa, headquarters of the Kosi division, is about {km:saharsa} from AIIMS New Delhi by way of NH-27 and Darbhanga. Plan for {hrs:saharsa} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Saharsa town, Simri Bakhtiyarpur and the villages of the district.',
        'img'     => '/assets/img/routes/delhi-to-saharsa-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Saharsa through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Darbhanga',
        'chips'   => ['{km:saharsa} from AIIMS Delhi', 'Plan for {hrs:saharsa}', 'Saharsa and Simri Bakhtiyarpur', 'ICU ambulance', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Saharsa',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Darbhanga'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Saharsa']],
        'offers' => ['Patient transfer ambulance from Delhi to Saharsa', 'ICU ambulance from Delhi to Saharsa', 'Dead body ambulance from Delhi to Saharsa'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'saharsa',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Saharsa by road',
            'facts_title' => 'Delhi to Saharsa at a glance',
            'facts' => [
                ['Distance', '{km:saharsa} from AIIMS New Delhi to Saharsa town'],
                ['Plan for', '{hrs:saharsa} with a patient on board (estimate)'],
                ['Route', 'Ganga and Agra–Lucknow Expressways to Lucknow, then NH-27 via Gorakhpur and Muzaffarpur'],
                ['Turn-off', 'At Darbhanga, south-east on state highway SH-56'],
                ['Compared with Darbhanga', 'Saharsa is roughly 90 km further on'],
            ],
            'paras' => [
                'The trip follows the East–West Corridor across eastern Uttar Pradesh and north Bihar as far as Darbhanga. There the ambulance leaves NH-27 and takes SH-56 south-east to Saharsa, a slower road through smaller towns.',
                'Saharsa is the gateway town for this part of the Kosi region, and the same road continues east to Madhepura and Purnia.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'saharsa',
            'eyebrow' => 'Within Saharsa district',
            'h2' => 'Saharsa town and Simri Bakhtiyarpur',
            'intro' => 'Saharsa district has two subdivisions: Saharsa Sadar and Simri Bakhtiyarpur. Villages towards the Kosi, on the west of the district, are the ones most often cut off by water in the rains.',
            'paras' => [
                'Simri Bakhtiyarpur is about {townhq:saharsa:Simri Bakhtiyarpur} south of Saharsa town and about {town:saharsa:Simri Bakhtiyarpur} from AIIMS New Delhi.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Saharsa',
            'h2' => 'Hospitals for patients going to Saharsa',
            'paras' => [
                'In the town, the Sadar Hospital is the district hospital and Lord Buddha Koshi Medical College & Hospital is a private teaching hospital. The nearest government medical college is in Madhepura, a short drive east.',
            ],
            'list' => [
                'Sadar Hospital, Saharsa (district hospital)',
                'Lord Buddha Koshi Medical College & Hospital (private)',
                'Jannayak Karpoori Thakur Medical College & Hospital, Madhepura: about {care:saharsa:jnktmch} from Saharsa',
                'DMCH, Darbhanga: about {care:saharsa:dmch} from Saharsa',
            ],
            'note' => 'We list hospitals to help families plan; we do not have tie-ups with them. Please book the bed or admission yourself.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Saharsa',
            'subs' => [
                ['h3' => 'Setting the departure', 'paras' => [
                    'At {hrs:saharsa}, leaving Delhi around midday normally means reaching Saharsa the next morning. The desk may suggest a slightly earlier start so the state highway is driven after dawn.',
                ]],
                ['h3' => 'Water on village roads', 'paras' => [
                    'In the monsoon the Kosi rises and some villages in the west of the district become hard to reach. Before leaving Delhi, confirm with someone at home how far a vehicle can get.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is about {air:saharsa:dbr} from Saharsa and Purnia airport about {air:saharsa:pxn}. Purnia has flights to Delhi; Darbhanga\'s schedule is thinner than before, so check it.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Saharsa',
            'paras' => [
                'A patient who has just come out of the ICU in Delhi may look settled in the ward, but nearly a day on the road is a different matter. If the treating doctor has any doubt, choose an ALS ambulance with a paramedic rather than a basic one. Patients well enough to sit up for parts of the trip usually manage in a patient transfer ambulance with oxygen.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Saharsa',
            'paras' => [
                'The journey with the body to Saharsa takes about {hrs:saharsa} in a freezer-box ambulance. One or two family members can usually travel with it; tell the desk how many.',
                'The papers to keep at hand are in the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar dead body ambulance section]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Saharsa ambulance enquiry',
            'dest_default' => 'Saharsa',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Saharsa ambulance: questions families ask',
            'items' => [
                ['How far is Saharsa from Delhi by road?',
                 'About {km:saharsa} from AIIMS New Delhi. From Noida Sector 18 it is about {pick:saharsa:noida}, and from Medanta in Gurugram about {pick:saharsa:medanta}.'],
                ['How long will the ambulance take?',
                 'Count on {hrs:saharsa} with a patient on board, which includes short stops. The state highway after Darbhanga is the slowest part.'],
                ['Which way does the ambulance go?',
                 'Expressways to Lucknow, NH-27 through Gorakhpur and Muzaffarpur to Darbhanga, then SH-56 to Saharsa.'],
                ['Where is the nearest government medical college?',
                 'In Madhepura: Jannayak Karpoori Thakur Medical College & Hospital, about {care:saharsa:jnktmch} from Saharsa. DMCH in Darbhanga is about {care:saharsa:dmch} away.'],
                ['Can you also bring a patient from Saharsa to Delhi?',
                 'Yes; see the [[/ambulance/bihar/saharsa-to-delhi-ambulance/|Saharsa to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/saharsa/', 'Ambulance service in Saharsa district'],
                ['/ambulance/bihar/saharsa-to-delhi-ambulance/', 'Saharsa to Delhi ambulance'],
                ['ambulance-service-delhi-to-madhepura', 'Delhi to Madhepura ambulance'],
                ['ambulance-service-delhi-to-supaul', 'Delhi to Supaul ambulance'],
                ['ambulance-service-delhi-to-khagaria', 'Delhi to Khagaria ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Saharsa?',
        'text' => 'Give the desk the discharge date and the address; it will line up the right ambulance and a start time from Delhi.',
    ],
];
