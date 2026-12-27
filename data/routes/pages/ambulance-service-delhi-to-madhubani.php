<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-madhubani/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: expressways to Lucknow,
 * NH-27 past Gorakhpur, Muzaffarpur and Darbhanga, then NH-527B north. Madhubani Medical College is private; the
 * district's government medical college is under construction (Dec 2026).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-madhubani',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'madhubani',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-24',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Madhubani',
    'secondary' => ['Delhi to Madhubani ambulance', 'Delhi to Jainagar ambulance', 'Delhi to Jhanjharpur ambulance', 'dead body ambulance Delhi to Madhubani'],
    'title'     => 'Ambulance Service Delhi to Madhubani | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Madhubani ambulance via Darbhanga: patient transfer, ICU and dead body ambulances to Madhubani, Jhanjharpur, Benipatti and Jainagar. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Madhubani',
    'crumb'     => 'Delhi to Madhubani',
    'dest_name' => 'Madhubani',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Madhubani district',
        'lead'    => 'Madhubani is about {km:madhubani} from AIIMS New Delhi: the East–West Corridor as far as Darbhanga, then north on NH-527B. Plan for {hrs:madhubani} with a patient. We arrange ambulances from Delhi NCR to Madhubani town, Jhanjharpur, Benipatti, Phulparas, Jainagar and the villages between them.',
        'body'    => 'Message or call {phone} with the patient\'s ward in Delhi and the village in Madhubani district. A partner operator\'s ambulance makes the journey; vehicle, crew and fare are agreed before it starts.',
        'img'     => '/assets/img/routes/delhi-to-madhubani-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Madhubani through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Darbhanga',
        'chips'   => ['{km:madhubani} from AIIMS Delhi', 'Plan for {hrs:madhubani}', 'Five subdivisions', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Madhubani',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Darbhanga'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Madhubani'], ['AdministrativeArea', 'Madhubani district']],
        'offers' => ['Patient transfer ambulance from Delhi to Madhubani', 'ICU ambulance from Delhi to Madhubani', 'Dead body ambulance from Delhi to Madhubani'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'madhubani',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Madhubani by road',
            'facts_title' => 'Delhi to Madhubani at a glance',
            'facts' => [
                ['Distance', '{km:madhubani} from AIIMS New Delhi to Madhubani town'],
                ['Plan for', '{hrs:madhubani} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Muzaffarpur and Darbhanga'],
                ['Last stretch', 'North from Darbhanga on NH-527B'],
                ['Compared with Darbhanga', 'Madhubani town is roughly 30 km further on'],
            ],
            'paras' => [
                'The ambulance follows the same road as for Darbhanga, the Ganga and Agra–Lucknow Expressways to Lucknow and NH-27 across north Bihar, and then turns north on NH-527B for the district headquarters.',
                'Jhanjharpur and Phulparas in the east of the district lie on NH-27 itself, beyond Darbhanga, so a patient going there does not need the detour north to Madhubani town. Say which subdivision the address is in when you book.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'madhubani',
            'eyebrow' => 'Within Madhubani district',
            'h2' => 'Madhubani town and the four other subdivisions',
            'intro' => 'Madhubani district has five subdivisions: Madhubani Sadar, Benipatti, Jainagar, Jhanjharpur and Phulparas. Many of its villages are reached by link roads off the highway, and the house number matters less to the driver than a well-known shop or temple nearby.',
            'paras' => [
                'Jainagar, a border town facing Nepal, is about {townhq:madhubani:Jainagar} north of Madhubani town; Benipatti is about {townhq:madhubani:Benipatti} to the north-west.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Madhubani',
            'h2' => 'Hospitals for patients going to Madhubani',
            'paras' => [
                'The district hospital is the Sadar Hospital in Madhubani town, and Madhubani Medical College & Hospital is a private teaching hospital. A government medical college for the district is still being built. For specialist care, most families look to DMCH in Darbhanga, the nearest large government hospital.',
            ],
            'list' => [
                'Sadar Hospital, Madhubani (district hospital)',
                'Madhubani Medical College & Hospital (private)',
                'DMCH, Darbhanga: about {care:madhubani:dmch} from Madhubani',
                'SKMCH, Muzaffarpur: about {care:madhubani:skmch} from Madhubani',
            ],
            'note' => 'This is a planning list, not a partner list. Speak to the hospital about a bed before the ambulance sets out.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Madhubani',
            'subs' => [
                ['h3' => 'Timing the arrival', 'paras' => [
                    'Allowing {hrs:madhubani}, an afternoon departure from Delhi usually means arriving between the next morning and midday. If the destination is a village in Jainagar or Phulparas, an earlier start leaves daylight for the link roads.',
                ]],
                ['h3' => 'After heavy rain', 'paras' => [
                    'Rivers from Nepal cross Madhubani district, and in a heavy monsoon some village roads flood for days. The highway usually stays open; the last few kilometres are what the operator checks before departure.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is about {air:madhubani:dbr} from Madhubani town; check current flights, which are fewer than before. Patna airport is about {air:madhubani:pat} away.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Madhubani',
            'paras' => [
                'For a patient with a fracture, a spinal problem or a fresh surgical wound, a well-padded stretcher and a gentle last stretch on the link roads matter more than speed; mention it when booking. A patient on oxygen at discharge needs cylinders planned for the full {hrs:madhubani}, and anyone still on cardiac monitoring should travel in an ALS or ICU ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Madhubani',
            'paras' => [
                'For a body going home to Madhubani district, the freezer-box ambulance needs about {hrs:madhubani}. Give the desk the time the hospital or mortuary will release the body, so the departure can be set to reach the village in time for the rites.',
                'Which documents to keep with the body is explained in the [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance part of the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Madhubani ambulance enquiry',
            'dest_default' => 'Madhubani',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Madhubani ambulance: questions families ask',
            'items' => [
                ['What is the road distance from Delhi to Madhubani?',
                 'About {km:madhubani} from AIIMS New Delhi. From IGI Airport it is about {pick:madhubani:igi}, and from Noida Sector 18 about {pick:madhubani:noida}.'],
                ['How many hours does the trip take?',
                 'Plan for {hrs:madhubani} with a patient, short stops included. Fog in the winter months and flooded link roads in the monsoon are the usual causes of delay.'],
                ['Can you go to Jainagar near the Nepal border?',
                 'Yes. Jainagar is about {town:madhubani:Jainagar} from AIIMS New Delhi. Give the mohalla or village and a phone number of someone who will meet the ambulance.'],
                ['Where is the nearest large government hospital?',
                 'DMCH in Darbhanga, about {care:madhubani:dmch} from Madhubani town. The ambulance can drop the patient there instead of at home if the doctors advise it.'],
                ['Can I book an ambulance from Madhubani to Delhi too?',
                 'Yes; see the [[/ambulance/bihar/madhubani-to-delhi-ambulance/|Madhubani to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/madhubani/', 'Ambulance service in Madhubani district'],
                ['/ambulance/bihar/madhubani-to-delhi-ambulance/', 'Madhubani to Delhi ambulance'],
                ['ambulance-service-delhi-to-darbhanga', 'Delhi to Darbhanga ambulance'],
                ['ambulance-service-delhi-to-supaul', 'Delhi to Supaul ambulance'],
                ['ambulance-service-delhi-to-sitamarhi', 'Delhi to Sitamarhi ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient back to Madhubani?',
        'text' => 'Tell the desk the subdivision and the discharge date; it plans the vehicle, the oxygen and a departure that reaches the village in daylight.',
    ],
];
