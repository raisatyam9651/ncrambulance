<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-jaunpur/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Ganga Expressway exit in Pratapgarh district, NH-31 through Pratapgarh and Machhlishahr. Via Purvanchal
 * Expressway and Sultanpur 777 km. Uma Nath Singh Autonomous State Medical College, Jaunpur.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-jaunpur',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'jaunpur',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Jaunpur',
    'secondary' => ['Delhi to Jaunpur ambulance', 'ambulance Delhi to Shahganj', 'dead body ambulance Delhi to Jaunpur'],
    'title'     => 'Ambulance Service Delhi to Jaunpur | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Jaunpur ambulance by the Ganga Expressway and Pratapgarh: Shahganj, Machhlishahr, Mariahu, Kerakat. Stretcher, ICU, mortuary van. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Jaunpur',
    'crumb'     => 'Delhi to Jaunpur',
    'dest_name' => 'Jaunpur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Jaunpur district',
        'lead' => 'For Jaunpur the ambulance leaves the Ganga Expressway before Prayagraj and cuts across through Pratapgarh. The total is {km:jaunpur} from AIIMS New Delhi, or {hrs:jaunpur} at the steady pace a patient needs.',
        'body' => 'Dial {phone} and explain the case in your own words, in Hindi or English. The desk works out the vehicle, asks partner operators who can take the Jaunpur trip, and lets you compare what is offered.',
        'img' => '/assets/img/routes/delhi-to-jaunpur-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Jaunpur, Uttar Pradesh, by NH-31 via Pratapgarh',
        'chips' => ['{km:jaunpur} by road', 'Via Pratapgarh', 'Shahganj and Mariahu', 'Hindi-speaking desk'],
        'wa' => 'Hi, I need an ambulance from Delhi to Jaunpur, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Pratapgarh'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Jaunpur']],
        'offers' => ['Patient transfer ambulance from Delhi to Jaunpur', 'ICU ambulance from Delhi to Jaunpur', 'Dead body ambulance from Delhi to Jaunpur'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'jaunpur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Jaunpur through Pratapgarh',
            'facts_title' => 'Delhi to Jaunpur at a glance',
            'facts' => [
                ['Distance', '{km:jaunpur} from AIIMS New Delhi to Jaunpur city'],
                ['Plan for', '{hrs:jaunpur} with a patient on board (estimate)'],
                ['Road', 'Ganga Expressway for about 520 km, then NH-31'],
                ['Other road', 'Purvanchal Expressway to Sultanpur, then NH-731; about 780 km'],
                ['Airport', 'Varanasi (Babatpur), {air:jaunpur:vns} from Jaunpur'],
            ],
            'paras' => [
                'The Ganga Expressway brings the ambulance into Pratapgarh district. From that exit it takes a short district road and then NH-31 by way of Pratapgarh and Machhlishahr, something over 110 km of ordinary highway with towns every so often.',
                'Coming by Lucknow and Sultanpur adds around 40 km. It is the better road for Shahganj and Badlapur in the north, and the one to use if there is a hold-up around Pratapgarh.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'jaunpur',
            'eyebrow' => 'Within Jaunpur district',
            'h2' => 'Shahganj, Machhlishahr, Mariahu, Kerakat and Badlapur',
            'intro' => 'Jaunpur has six tehsils: Sadar and the five towns named above. They sit in a ring around the city, so the best road into the district depends on which one you want.',
            'paras' => [
                'Machhlishahr is on the way and is reached {townhq:jaunpur:Machhlishahr} before the city. Mariahu is to the south on the Mirzapur road. Kerakat, down the Gomti towards Varanasi and Ghazipur, is the only one clearly farther from Delhi, at {town:jaunpur:Kerakat}.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Jaunpur',
            'h2' => 'Care in Jaunpur and in Varanasi',
            'paras' => [
                'Families in Jaunpur often divide care between two cities: routine visits at home and specialist visits in Varanasi. It helps to have both sets of phone numbers before the patient leaves Delhi.',
            ],
            'list' => [
                'Uma Nath Singh Autonomous State Medical College, Jaunpur',
                'Amar Shaheed Uma Nath Singh District Hospital, Jaunpur',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:jaunpur:ims-bhu} from Jaunpur',
                'Government Medical College, Chakrapanpur, Azamgarh: {care:jaunpur:gmc-azamgarh} from Jaunpur',
            ],
            'note' => 'These are public listings, and we act for none of them. Hospitals change departments and timings, so telephone before travelling.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'How to prepare for the road to Jaunpur',
            'subs' => [
                [
                    'h3' => 'Working out the timing',
                    'paras' => [
                        'With {hrs:jaunpur} on the road, leaving at 8 in the evening puts the patient in Jaunpur towards mid-morning. The NH-31 part then falls in daylight, which matters because it has unlit stretches and crossings.',
                    ],
                ],
                [
                    'h3' => 'Food, water and halts',
                    'paras' => [
                        'The expressway takes about eight hours with a patient and has few places to eat. Give the patient a light meal before leaving, ask the ward about fluids, and agree on one halt before the expressway ends.',
                    ],
                ],
                [
                    'h3' => 'Phone contact on the way',
                    'paras' => [
                        'Share one relative\'s number in Delhi and one in Jaunpur. If the person travelling with the patient falls asleep or loses signal, the driver still has someone to ring for directions.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'What kind of ambulance goes to Jaunpur?',
            'paras' => [
                'After joint replacement, spinal surgery or a stroke, a stretcher ambulance with straps and good suspension matters more than extra machines. When a patient is on a drip, or the pulse and pressure must be recorded all night, request ALS with a paramedic.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body from Delhi to Jaunpur',
            'paras' => [
                'Decide first where the rites will be: in the village, on the Gomti at Jaunpur, or at Varanasi, which is less than two hours further. Changing the destination halfway usually changes the fare.',
                'Collect the hospital papers listed under [[ambulance-service-delhi-to-uttar-pradesh#mortuary|dead body ambulance for Uttar Pradesh]] in two sets, one for the driver and one for the family.',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Jaunpur ambulance enquiry', 'dest_default' => 'Jaunpur'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'What people ask about Delhi to Jaunpur',
            'items' => [
                ['What is the road distance to Jaunpur?', 'From AIIMS New Delhi, {km:jaunpur}. From Anand Vihar it is {pick:jaunpur:anand-vihar}.'],
                ['How many hours does it take?', 'About {hrs:jaunpur} with a patient, going by Pratapgarh.'],
                [
                    'Is Varanasi airport useful for Jaunpur?',
                    'Yes. Babatpur is on the Jaunpur side of Varanasi, {air:jaunpur:vns} away, so it suits both relatives flying in and an air ambulance.',
                ],
                ['Do you serve Shahganj?', 'Yes. It is {town:jaunpur:Shahganj} from AIIMS New Delhi, and the driver will normally come through Sultanpur.'],
                [
                    'Can we book the reverse trip later?',
                    'Yes, for a follow-up in Delhi see [[/ambulance/uttar-pradesh/jaunpur-to-delhi-ambulance/|Jaunpur to Delhi ambulance]].',
                ],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/jaunpur/', 'Ambulance service in Jaunpur district'],
                ['/ambulance/uttar-pradesh/jaunpur-to-delhi-ambulance/', 'Jaunpur to Delhi ambulance'],
                ['ambulance-service-delhi-to-varanasi', 'Delhi to Varanasi ambulance'],
                ['ambulance-service-delhi-to-azamgarh', 'Delhi to Azamgarh ambulance'],
                ['ambulance-service-delhi-to-ghazipur', 'Delhi to Ghazipur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Have a discharge date for Jaunpur?',
        'text' => 'Even a tentative one is useful. We can check vehicles in advance and confirm when the ward signs the papers.',
    ],
];
