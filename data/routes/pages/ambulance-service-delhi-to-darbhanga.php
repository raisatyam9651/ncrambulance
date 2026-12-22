<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-darbhanga/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp,
 * Agra–Lucknow Exp, NH-27 (East–West Corridor) past Gorakhpur and Muzaffarpur. AIIMS Darbhanga is not operational
 * (Dec 2026): named only as not open. DMCH is at Laheriasarai.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-darbhanga',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'darbhanga',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-23',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Darbhanga',
    'secondary' => ['Delhi to Darbhanga ambulance', 'Delhi to DMCH ambulance', 'dead body ambulance Delhi to Darbhanga'],
    'title'     => 'Ambulance Service Delhi to Darbhanga | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Darbhanga ambulance, about 1,060 km on NH-27: patient transfer, ICU and dead body ambulances to DMCH, Benipur and Biraul villages. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Darbhanga',
    'crumb'     => 'Delhi to Darbhanga',
    'dest_name' => 'Darbhanga',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Darbhanga and Mithila',
        'lead'    => 'Darbhanga, the largest city of Mithila, is about {km:darbhanga} from AIIMS New Delhi along the East–West Corridor. Plan for {hrs:darbhanga} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Darbhanga city, DMCH, Benipur, Biraul and the villages in between.',
        'body'    => 'On {phone}, by call or WhatsApp, tell the desk the ward or address in Delhi, the mohalla or village in Darbhanga, and what support the patient needs on the road. A partner operator provides the ambulance once you have agreed the vehicle and fare.',
        'img'     => '/assets/img/routes/delhi-to-darbhanga-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Darbhanga through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Muzaffarpur',
        'chips'   => ['{km:darbhanga} from AIIMS Delhi', 'Plan for {hrs:darbhanga}', 'DMCH drop-offs', 'Benipur and Biraul', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Darbhanga',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Muzaffarpur'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Darbhanga']],
        'offers' => ['Patient transfer ambulance from Delhi to Darbhanga', 'ICU ambulance from Delhi to Darbhanga', 'Dead body ambulance from Delhi to Darbhanga'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'darbhanga',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Darbhanga by road',
            'facts_title' => 'Delhi to Darbhanga at a glance',
            'facts' => [
                ['Distance', '{km:darbhanga} from AIIMS New Delhi to Darbhanga city'],
                ['Plan for', '{hrs:darbhanga} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and the Agra–Lucknow Expressway to Lucknow, then NH-27 through Gorakhpur'],
                ['Enters Bihar', 'In Gopalganj district, coming from Kushinagar'],
                ['In Bihar', 'NH-27 past Muzaffarpur, then east into Mithila'],
            ],
            'paras' => [
                'Darbhanga lies on NH-27, the East–West Corridor, so once the ambulance has reached Lucknow on the expressways it stays on one national highway all the way: past Gorakhpur, into Bihar through Gopalganj district, past Muzaffarpur and then east to the city.',
                'Inside Darbhanga, the roads around Laheriasarai, where DMCH stands, are busy in the daytime. For a hospital drop the driver aims to reach the gate the patient\'s family names, so give the department or emergency entrance when you book.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'darbhanga',
            'eyebrow' => 'Within Darbhanga district',
            'h2' => 'Darbhanga city, Benipur, Biraul and the villages',
            'intro' => 'Darbhanga district has three subdivisions: Darbhanga Sadar, Benipur and Biraul. The south of the district, towards Biraul and Kusheshwar Asthan, is low-lying and some of its roads go under water in a heavy monsoon.',
            'paras' => [
                'Benipur is about {townhq:darbhanga:Benipur} south-east of the city. For a village beyond it, ask someone at home whether the road is open before the ambulance sets out, especially between July and September.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Darbhanga',
            'h2' => 'Hospitals for patients going to Darbhanga',
            'paras' => [
                'Darbhanga Medical College & Hospital (DMCH) at Laheriasarai is the main referral hospital for Mithila, about {care:darbhanga:dmch} from the centre of the city. An AIIMS has been announced for Darbhanga but is not treating patients yet, so do not plan an admission there.',
            ],
            'list' => [
                'Darbhanga Medical College & Hospital (DMCH), Laheriasarai',
                'Sadar Hospital, Darbhanga (district hospital)',
                'SKMCH, Muzaffarpur: about {care:darbhanga:skmch} from Darbhanga',
                'AIIMS Patna, Phulwari Sharif: about {care:darbhanga:aiims-patna} from Darbhanga',
            ],
            'note' => 'We name hospitals only to help you plan and have no tie-up with any of them. Settle the admission with the hospital itself.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Darbhanga',
            'subs' => [
                ['h3' => 'A day on the road', 'paras' => [
                    'At {hrs:darbhanga}, most families leave Delhi in the afternoon or evening and reach Darbhanga the following day. Fixing the departure around the hospital\'s discharge time avoids a late-night arrival in the village.',
                ]],
                ['h3' => 'Monsoon in Mithila', 'paras' => [
                    'Between July and September, river floods can cut village roads in Darbhanga district even while NH-27 stays open. The desk asks the operator to check the last stretch before confirming the departure.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is about {air:darbhanga:dbr} from the city, but it has fewer flights than before, so check current schedules. Patna airport is about {air:darbhanga:pat} away. Either can be combined with a road ambulance for a patient too unwell for a full day by road.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Darbhanga',
            'paras' => [
                'A patient moving from a Delhi hospital to DMCH for continued treatment usually needs the same level of care on the road as in the ward, so the transfer summary decides between an ALS and an ICU ambulance. A stable patient going home to a village usually travels in a patient transfer ambulance with oxygen.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Darbhanga',
            'paras' => [
                'A freezer-box ambulance needs about {hrs:darbhanga} to bring the body to Darbhanga. Tell the driver whether the family will receive it at the house or go straight to the cremation ground, so the last stretch is planned before leaving Delhi.',
                'Papers needed on the way: see the [[ambulance-service-delhi-to-bihar#mortuary|list on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Darbhanga ambulance enquiry',
            'dest_default' => 'Darbhanga',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Darbhanga ambulance: questions families ask',
            'items' => [
                ['How far is Darbhanga from Delhi?',
                 'About {km:darbhanga} by road from AIIMS New Delhi. Starting from Medanta in Gurugram it is about {pick:darbhanga:medanta}, and from Anand Vihar about {pick:darbhanga:anand-vihar}.'],
                ['How long does a Delhi to Darbhanga ambulance take?',
                 'Allow {hrs:darbhanga} with a patient on board. That includes short stops; winter fog in Uttar Pradesh and monsoon detours in Bihar can add to it.'],
                ['Can the ambulance take the patient straight to DMCH?',
                 'Yes. Give the department and ward, and confirm the admission with DMCH before the ambulance leaves Delhi.'],
                ['Is AIIMS Darbhanga open for patients?',
                 'Not yet. Until it opens, DMCH is the main hospital in the city, and AIIMS Patna is about {care:darbhanga:aiims-patna} away by road.'],
                ['Do you run ambulances from Darbhanga to Delhi as well?',
                 'Yes, the [[/ambulance/bihar/darbhanga-to-delhi-ambulance/|Darbhanga to Delhi ambulance]] page covers that direction.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/darbhanga/', 'Ambulance service in Darbhanga district'],
                ['/ambulance/bihar/darbhanga-to-delhi-ambulance/', 'Darbhanga to Delhi ambulance'],
                ['ambulance-service-delhi-to-madhubani', 'Delhi to Madhubani ambulance'],
                ['ambulance-service-delhi-to-samastipur', 'Delhi to Samastipur ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Mithila?',
        'text' => 'Share the discharge date and the village address; the desk plans the ambulance, the crew and the departure time around them.',
    ],
];
