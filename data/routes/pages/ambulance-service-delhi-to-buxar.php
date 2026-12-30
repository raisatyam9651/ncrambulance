<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-buxar/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Buxar's government medical college is
 * under construction at Dumraon (Aug 2026 state list): not named as a destination.
 * Fastest route refs (OSRM): NE3, NH9, Ganga Expressway, Agra–Lucknow Expressway, Purvanchal Expressway.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-buxar',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'buxar',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-31',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Buxar',
    'secondary' => ['Delhi to Buxar ambulance', 'Delhi to Dumraon ambulance', 'dead body ambulance Delhi to Buxar'],
    'title'     => 'Ambulance Service Delhi to Buxar | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Buxar ambulance, first Bihar stop on the Purvanchal Expressway: patient transfer, ICU and dead body ambulances to Buxar and Dumraon. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Buxar',
    'crumb'     => 'Delhi to Buxar',
    'dest_name' => 'Buxar',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Buxar district',
        'lead'    => 'Buxar is where the expressway route from Delhi crosses the Ganga into Bihar, about {km:buxar} from AIIMS New Delhi. Plan for {hrs:buxar} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Buxar town, Dumraon and every block of the district.',
        'body'    => 'Ring or WhatsApp {phone} and say where the patient is now, which village or ward in Buxar they are going to, and how they are today. A partner operator\'s ambulance does the trip once you have agreed the vehicle and fare.',
        'img'     => '/assets/img/routes/delhi-to-buxar-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Buxar through Lucknow and Ghazipur',
        'chips'   => ['{km:buxar} from AIIMS Delhi', 'Plan for {hrs:buxar}', 'Buxar and Dumraon', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Buxar',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'via Lucknow and Ghazipur'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Buxar']],
        'offers' => ['Patient transfer ambulance from Delhi to Buxar', 'ICU ambulance from Delhi to Buxar', 'Dead body ambulance from Delhi to Buxar'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'buxar',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Buxar by road',
            'facts_title' => 'Delhi to Buxar at a glance',
            'facts' => [
                ['Distance', '{km:buxar} from AIIMS New Delhi to Buxar town'],
                ['Plan for', '{hrs:buxar} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut Expressway, Ganga Expressway, a short stretch of the Agra–Lucknow Expressway into Lucknow, then the full Purvanchal Expressway'],
                ['Enters Bihar', 'Over the Ganga bridge at Buxar itself'],
                ['Last stretch', 'From the end of the Purvanchal Expressway near Ghazipur to the Ganga crossing'],
            ],
            'paras' => [
                'Of all the trips on the Purvanchal Expressway corridor, Buxar is the shortest, because the town stands right where the road from Uttar Pradesh reaches the Ganga and crosses into Bihar. Nearly the whole distance is expressway: Delhi–Meerut, then the Ganga Expressway, a short stretch of the Agra–Lucknow Expressway into Lucknow, and the Purvanchal Expressway to its eastern end near Ghazipur.',
                'Villages in the south of the district, in blocks such as Rajpur and Itarhi, may be better reached by a different last stretch than the one into Buxar town. Name the block when you book so the driver can plan it before leaving Delhi.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'buxar',
            'eyebrow' => 'Within Buxar district',
            'h2' => 'Buxar town, Dumraon and the villages',
            'intro' => 'Buxar district is split into two subdivisions, Buxar Sadar and Dumraon. Drop-offs at homes in the villages are routine; a landmark such as a school, temple or petrol pump helps the driver find the lane.',
            'paras' => [
                'Dumraon lies east of Buxar on NH-922, about {townhq:buxar:Dumraon} from the town, so a patient going there is dropped on the road towards Ara.',
                'Villages on the Ganga Diara can be cut off in the monsoon; ask someone at home whether the road is open before the ambulance sets out.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Buxar',
            'h2' => 'Hospitals for patients going to Buxar',
            'paras' => [
                'Buxar\'s Sadar Hospital, in the town, is the district hospital. A government medical college for the district is being built at Dumraon but is not yet open, so families who need specialist care often look to Varanasi, which is closer than Patna, or to Patna itself.',
            ],
            'list' => [
                'Sadar Hospital, Buxar (district hospital)',
                'IMS-BHU (Sir Sunderlal Hospital), Varanasi: about {care:buxar:ims-bhu} from Buxar',
                'AIIMS Patna, Phulwari Sharif: about {care:buxar:aiims-patna} from Buxar',
            ],
            'note' => 'Listed so you can plan, not because of any tie-up: we have none. Fix the admission with the hospital before departure.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Buxar',
            'subs' => [
                ['h3' => 'A shorter trip than most of Bihar', 'paras' => [
                    'At {hrs:buxar}, Buxar is one of the quicker Bihar destinations from Delhi. An evening departure usually brings the ambulance to Buxar by late morning or midday, which leaves daylight for reaching villages beyond the town.',
                ]],
                ['h3' => 'Fog on the expressways', 'paras' => [
                    'Expressways are fast in clear weather, but in dense winter fog, from late December to early February, speeds on them drop sharply. The driver may wait for visibility to improve rather than push on at night.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'The district has no airport. Varanasi airport is about {air:buxar:vns} from Buxar and Patna airport about {air:buxar:pat}, so a critical patient can fly to either and finish the trip by road.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Buxar',
            'paras' => [
                'Because Buxar is one of the shorter Bihar runs, a stable patient going home after surgery or a stroke often travels in a patient transfer ambulance with oxygen. Someone still on cardiac monitoring or on a high oxygen flow needs an ALS or ICU ambulance, and the treating doctor decides which.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Buxar',
            'paras' => [
                'With a freezer box on board, the body reaches Buxar in about {hrs:buxar}. Many families hold the cremation on the Ganga at Buxar itself, so tell the driver whether to go to the house or straight to the ghat.',
                'The papers the family should carry are listed in the [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance section]] of the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Buxar ambulance enquiry',
            'dest_default' => 'Buxar',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Buxar ambulance: questions families ask',
            'items' => [
                ['What is the road distance from Delhi to Buxar?',
                 'About {km:buxar} from AIIMS New Delhi. From IGI Airport it is about {pick:buxar:igi}, and from Noida Sector 18 about {pick:buxar:noida}.'],
                ['How many hours should we plan for?',
                 'About {hrs:buxar} with a patient, counting short halts. Winter fog or a patient who needs frequent stops can stretch that.'],
                ['Can the ambulance go to Dumraon?',
                 'Yes. Dumraon is about {town:buxar:Dumraon} from AIIMS New Delhi, a short way past Buxar on NH-922.'],
                ['Is Varanasi or Patna better for further treatment?',
                 'That depends on where the patient\'s doctors are. By road, Varanasi\'s IMS-BHU is about {care:buxar:ims-bhu} from Buxar and AIIMS Patna about {care:buxar:aiims-patna}. The ambulance can go to either.'],
                ['Do you also arrange ambulances from Buxar to Delhi?',
                 'Yes; see the [[/ambulance/bihar/buxar-to-delhi-ambulance/|Buxar to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/buxar/', 'Ambulance service in Buxar district'],
                ['/ambulance/bihar/buxar-to-delhi-ambulance/', 'Buxar to Delhi ambulance'],
                ['ambulance-service-delhi-to-ara', 'Delhi to Ara (Bhojpur) ambulance'],
                ['ambulance-service-delhi-to-kaimur', 'Delhi to Kaimur (Bhabua) ambulance'],
                ['ambulance-service-delhi-to-sasaram', 'Delhi to Sasaram (Rohtas) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning a patient\'s return to Buxar?',
        'text' => 'Call when the discharge date is known; the desk will match the ambulance and crew to the patient and suggest when to leave Delhi.',
    ],
];
