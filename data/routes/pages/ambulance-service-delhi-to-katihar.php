<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-katihar/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM): expressways, NH-922
 * through Arrah to Patna, east to Mokama, across the Ganga (Aunta–Simaria, opened 22 Aug 2025), NH-31 through
 * Begusarai, Khagaria, Naugachhia and Kursela. Katihar Medical College is private. Purnia airport opened Sep 2025.
 * JLNMCH Bhagalpur distance not used: it crosses Vikramshila Setu (closed to vehicles) and could not be confirmed.
 * Subdivisions: Katihar Sadar, Manihari, Barsoi.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-katihar',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'katihar',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-26',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Katihar',
    'secondary' => ['Delhi to Katihar ambulance', 'Delhi to Barsoi ambulance', 'Delhi to Manihari ambulance', 'dead body ambulance Delhi to Katihar'],
    'title'     => 'Ambulance Service Delhi to Katihar | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Katihar ambulance, about 1,300 km via Patna and Naugachhia: patient transfer, ICU and dead body ambulances to Katihar and Barsoi. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Katihar',
    'crumb'     => 'Delhi to Katihar',
    'dest_name' => 'Katihar',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Katihar district',
        'lead'    => 'Katihar, about {km:katihar} from AIIMS New Delhi, is one of the farthest district headquarters in Bihar by road. The ambulance crosses the Ganga at Mokama and follows NH-31 east through Begusarai, Khagaria and Naugachhia. Plan for {hrs:katihar} with a patient on board.',
        'body'    => 'On a trip this long, the details matter: call or WhatsApp {phone} with the hospital and ward in Delhi, the address in Katihar district and the patient\'s current needs. A partner operator runs the ambulance, and the vehicle, crew and fare are agreed with you first.',
        'img'     => '/assets/img/routes/delhi-to-katihar-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Katihar through Lucknow, Patna and Begusarai',
        'chips'   => ['{km:katihar} from AIIMS Delhi', 'Plan for {hrs:katihar}', 'Katihar, Barsoi, Manihari', 'Road or air plus road', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Katihar',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Begusarai and Naugachhia'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Katihar']],
        'offers' => ['Patient transfer ambulance from Delhi to Katihar', 'ICU ambulance from Delhi to Katihar', 'Dead body ambulance from Delhi to Katihar'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'katihar',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Katihar by road',
            'facts_title' => 'Delhi to Katihar at a glance',
            'facts' => [
                ['Distance', '{km:katihar} from AIIMS New Delhi to Katihar town'],
                ['Plan for', '{hrs:katihar} with a patient on board (estimate)'],
                ['Route', 'Expressways across Uttar Pradesh, NH-922 from Buxar through Arrah to Patna, then east to Mokama'],
                ['Crosses the Ganga', 'At Mokama, on the Aunta–Simaria bridge'],
                ['Last stretch', 'NH-31 through Begusarai, Khagaria, Naugachhia and Kursela'],
            ],
            'paras' => [
                'Katihar is near the eastern end of Bihar, and the road there is the longest on the Ganga corridor. After the expressways across Uttar Pradesh and NH-922 from Buxar to Patna, the ambulance crosses the Ganga at Mokama and stays on the north bank, following NH-31 through Begusarai, Khagaria, Naugachhia and Kursela before turning towards Katihar.',
                'Only Kishanganj, further north-east, is a longer drive from Delhi among Bihar\'s district headquarters. For a patient who is not well enough for a whole day and a night on the road, the air-plus-road option below is worth discussing with the treating doctor.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'katihar',
            'eyebrow' => 'Within Katihar district',
            'h2' => 'Katihar town, Manihari and Barsoi',
            'intro' => 'Katihar district has three subdivisions: Katihar Sadar, Manihari towards the Ganga, and Barsoi in the north of the district.',
            'paras' => [
                'Manihari is about {townhq:katihar:Manihari} from Katihar town and Barsoi about {townhq:katihar:Barsoi}. For Barsoi and the villages around it, the ambulance carries on beyond Katihar town.',
                'Parts of the district flood in the monsoon. If the village road is under water, the family and the desk agree in advance on a meeting point the ambulance can reach.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Katihar',
            'h2' => 'Hospitals for patients going to Katihar',
            'paras' => [
                'The Sadar Hospital in Katihar is the district hospital, and Katihar Medical College, a private teaching hospital, is also in the town. The nearest government medical college is in Purnia.',
            ],
            'list' => [
                'Sadar Hospital, Katihar (district hospital)',
                'Katihar Medical College & Hospital (private)',
                'Government Medical College & Hospital, Purnia: about {care:katihar:gmch-purnia} from Katihar',
                'AIIMS Patna, Phulwari Sharif: about {care:katihar:aiims-patna} from Katihar',
            ],
            'note' => 'Our helpline has no link with these hospitals; they are named so you can plan. Confirm the admission yourself before the transfer is booked.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Katihar',
            'subs' => [
                ['h3' => 'More than a day on the road', 'paras' => [
                    'At {hrs:katihar}, the ambulance is on the road for a full night and most of the following day. Ask the desk how driver rest is handled on a journey this long, and plan food, medicines and a charged phone for the family member travelling.',
                ]],
                ['h3' => 'Fog, floods and Chhath', 'paras' => [
                    'Winter fog slows the expressways at night, and in the monsoon NH-31 can be slow where it runs close to the rivers. Chhath week brings heavy traffic near the ghats in the Bihar towns on the way.',
                ]],
                ['h3' => 'Air plus road', 'paras' => [
                    'Purnia airport, which opened in September 2025, is about {air:katihar:pxn} from Katihar by road, and Bagdogra about {air:katihar:ixb}. For a critical patient, a flight to Purnia with a road ambulance for the last stretch can replace most of the long drive.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Katihar',
            'paras' => [
                'Over {km:katihar}, oxygen, medicines and the patient\'s comfort have to be planned for more than a day. A stable patient usually travels in a patient transfer ambulance with enough oxygen for the whole trip and spare; a patient on monitoring or respiratory support needs an ALS, ICU or ventilator ambulance, and for some an air ambulance to Purnia is the safer choice. The treating doctor should decide.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Katihar',
            'paras' => [
                'Because the drive lasts about {hrs:katihar}, the body travels in a freezer-box ambulance and the desk plans the departure around the time of release from the hospital or mortuary. Tell the desk if relatives will be picked up on the way.',
                'Keep the papers listed under [[ambulance-service-delhi-to-bihar#mortuary|bringing a body home on the Delhi to Bihar page]] with you in the ambulance.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Katihar ambulance enquiry',
            'dest_default' => 'Katihar',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Katihar ambulance: questions families ask',
            'items' => [
                ['How long is the road from Delhi to Katihar?',
                 'About {km:katihar} from AIIMS New Delhi. From Medanta in Gurugram it is about {pick:katihar:medanta}, and from Noida Sector 18 about {pick:katihar:noida}.'],
                ['Does the route use Vikramshila Setu?',
                 'No. The ambulance crosses the Ganga at Mokama and stays on the north bank, so the closure of Vikramshila Setu at Bhagalpur does not affect the Delhi to Katihar route.'],
                ['Can the patient be taken to Barsoi or Manihari?',
                 'Yes. Barsoi is about {town:katihar:Barsoi} from AIIMS New Delhi and Manihari about {town:katihar:Manihari}.'],
                ['Is flying to Purnia an option?',
                 'For a critical patient, yes: an air ambulance to Purnia airport, about {air:katihar:pxn} from Katihar, with a road ambulance waiting. The treating doctor and the desk can help you compare it with the road trip.'],
                ['Can you bring a patient from Katihar to Delhi?',
                 'Yes; see the [[/ambulance/bihar/katihar-to-delhi-ambulance/|Katihar to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/katihar/', 'Ambulance service in Katihar district'],
                ['/ambulance/bihar/katihar-to-delhi-ambulance/', 'Katihar to Delhi ambulance'],
                ['ambulance-service-delhi-to-purnia', 'Delhi to Purnia ambulance'],
                ['ambulance-service-delhi-to-bhagalpur', 'Delhi to Bhagalpur ambulance'],
                ['ambulance-service-delhi-to-madhepura', 'Delhi to Madhepura ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning the long trip to Katihar?',
        'text' => 'Talk to the desk a day or two before discharge if you can; for a journey of this length, it helps to settle the vehicle, the oxygen and the departure time early.',
    ],
];
