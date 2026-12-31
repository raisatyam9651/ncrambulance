<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-khagaria/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM): expressways, NH-922
 * through Arrah to Patna, east to Mokama, across the Ganga at Aunta–Simaria (opened 22 Aug 2025), NH-31 through
 * Begusarai to Khagaria. Two subdivisions: Khagaria Sadar and Gogri.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-khagaria',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'khagaria',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2027-01-01',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Khagaria',
    'secondary' => ['Delhi to Khagaria ambulance', 'Delhi to Gogri ambulance', 'dead body ambulance Delhi to Khagaria'],
    'title'     => 'Ambulance Service Delhi to Khagaria | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Khagaria ambulance on NH-31 through Patna and Begusarai: patient transfer, ICU and dead body ambulances to Khagaria town and Gogri. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Khagaria',
    'crumb'     => 'Delhi to Khagaria',
    'dest_name' => 'Khagaria',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Khagaria district',
        'lead'    => 'Khagaria is about {km:khagaria} from AIIMS New Delhi by road: across Uttar Pradesh on the expressways, through Patna, over the Ganga at Mokama and east along NH-31 past Begusarai. Plan for {hrs:khagaria} with a patient on board.',
        'body'    => 'To book, call or WhatsApp {phone} with three things: where the patient is in Delhi NCR, the village or town in Khagaria, and what support they need on the way. The ambulance is run by a partner operator; vehicle, crew and fare are fixed with you in advance.',
        'img'     => '/assets/img/routes/delhi-to-khagaria-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Khagaria through Lucknow, Patna and Begusarai',
        'chips'   => ['{km:khagaria} from AIIMS Delhi', 'Plan for {hrs:khagaria}', 'Khagaria and Gogri', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Khagaria',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Patna and Begusarai'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Khagaria']],
        'offers' => ['Patient transfer ambulance from Delhi to Khagaria', 'ICU ambulance from Delhi to Khagaria', 'Dead body ambulance from Delhi to Khagaria'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'khagaria',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Khagaria by road',
            'facts_title' => 'Delhi to Khagaria at a glance',
            'facts' => [
                ['Distance', '{km:khagaria} from AIIMS New Delhi to Khagaria town'],
                ['Plan for', '{hrs:khagaria} with a patient on board (estimate)'],
                ['Route', 'Expressways to Buxar, NH-922 to Patna, then east to Mokama'],
                ['Crosses the Ganga', 'At Mokama, on the Aunta–Simaria bridge'],
                ['Last stretch', 'NH-31 east through Begusarai to Khagaria'],
            ],
            'paras' => [
                'The road to Khagaria follows the Begusarai route and then keeps going. After the expressways across Uttar Pradesh and NH-922 from Buxar to Patna, the ambulance heads east to Mokama, crosses to the north bank of the Ganga and takes NH-31 through Begusarai. Khagaria town is a little over 40 km beyond Begusarai.',
                'Because the whole Bihar section runs through busy towns, the timing of the Patna and Begusarai stretches matters more than the speed on the expressways. The desk suggests a departure that avoids the worst of the town traffic.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'khagaria',
            'eyebrow' => 'Within Khagaria district',
            'h2' => 'Khagaria town and Gogri',
            'intro' => 'Khagaria has two subdivisions, Khagaria Sadar and Gogri. Rivers run through much of the district, so the village matters as much as the distance.',
            'paras' => [
                'Gogri is about {townhq:khagaria:Gogri} from Khagaria town. For villages across a river from the main road, ask a relative whether the crossing is usable for a vehicle before the ambulance is booked to the door.',
                'Parts of the district go under water in most monsoons. If the house cannot be reached by road, agree with the desk on the nearest point where the family can meet the ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Khagaria',
            'h2' => 'Hospitals for patients going to Khagaria',
            'paras' => [
                'The Sadar Hospital in Khagaria town is the district hospital. For a medical college, families in Khagaria look either east to Bhagalpur or Madhepura, or west to Patna; the road distances below help with that choice.',
            ],
            'list' => [
                'Sadar Hospital, Khagaria (district hospital)',
                'JLNMCH, Mayaganj, Bhagalpur: about {care:khagaria:jlnmch} from Khagaria',
                'Jannayak Karpoori Thakur Medical College, Madhepura: about {care:khagaria:jnktmch} from Khagaria',
                'AIIMS Patna, Phulwari Sharif: about {care:khagaria:aiims-patna} from Khagaria',
            ],
            'note' => 'Mentioned for orientation only; we do not work for or with these hospitals. A confirmed bed should be in place before the patient travels.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Khagaria',
            'subs' => [
                ['h3' => 'Monsoon months', 'paras' => [
                    'From July to September, check with someone at home before fixing the date. A road that was open at discharge time can be waterlogged a day later, and the crew needs to know where it can safely stop.',
                ]],
                ['h3' => 'Winter', 'paras' => [
                    'In late December and January, fog on the expressways and on NH-31 can slow the ambulance for hours. A careful driver will not push on through it at night with a patient on board, so keep the timing flexible.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'The nearest working airports are Purnia, about {air:khagaria:pxn} away, and Darbhanga, about {air:khagaria:dbr}. For a critical patient, a flight to either with a road ambulance waiting is the alternative to the long road trip.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Khagaria',
            'paras' => [
                'A patient who is stable and going home generally travels in a patient transfer ambulance with oxygen. Because the trip runs to {hrs:khagaria}, the desk asks how much oxygen the patient used in the last day of the hospital stay and plans the cylinders from that. Anyone still on a monitor or on support needs an ALS, ICU or ventilator ambulance, decided by the treating doctor.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Khagaria',
            'paras' => [
                'With the body in a freezer box, the drive to Khagaria takes about {hrs:khagaria}. If the cremation will be on a Ganga ghat rather than at the village, let the desk know before departure so the route ends in the right place.',
                'Have the papers ready that are listed in the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar dead body ambulance guide]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Khagaria ambulance enquiry',
            'dest_default' => 'Khagaria',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Khagaria ambulance: questions families ask',
            'items' => [
                ['How many kilometres is Khagaria from Delhi?',
                 'About {km:khagaria} by road from AIIMS New Delhi. From IGI Airport it is about {pick:khagaria:igi}; from Noida Sector 18, about {pick:khagaria:noida}.'],
                ['Does the ambulance pass through Begusarai?',
                 'Yes. After crossing the Ganga at Mokama it follows NH-31 through Begusarai, so a stop there on the way is easy to arrange.'],
                ['Can you go to Gogri?',
                 'Yes. Gogri is about {town:khagaria:Gogri} from AIIMS New Delhi. Tell the desk the village if it is outside the town.'],
                ['Which medical college is nearest to Khagaria?',
                 'By road, JLNMCH in Bhagalpur is about {care:khagaria:jlnmch} away and the Madhepura medical college about {care:khagaria:jnktmch}. Patna\'s hospitals are further, at about {care:khagaria:pmch} for PMCH.'],
                ['Is there a service from Khagaria to Delhi as well?',
                 'Yes; see [[/ambulance/bihar/khagaria-to-delhi-ambulance/|Khagaria to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/khagaria/', 'Ambulance service in Khagaria district'],
                ['/ambulance/bihar/khagaria-to-delhi-ambulance/', 'Khagaria to Delhi ambulance'],
                ['ambulance-service-delhi-to-begusarai', 'Delhi to Begusarai ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
                ['ambulance-service-delhi-to-saharsa', 'Delhi to Saharsa ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Need an ambulance to Khagaria?',
        'text' => 'Share the discharge date and the village; in the monsoon, the desk checks the last stretch with you before fixing the departure.',
    ],
];
