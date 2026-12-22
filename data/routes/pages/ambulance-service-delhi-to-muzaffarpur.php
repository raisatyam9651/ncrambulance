<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-muzaffarpur/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27 (signed NH 27; NH 28; AH 42); passes Gorakhpur, Kushinagar, Gopalganj and Mehsi.
 * Both subdivisions (East, West) are run from Muzaffarpur, so the town table shows block towns (Motipur dropped:
 * its geocode was doubtful). Homi Bhabha Cancer Hospital on the SKMCH campus, inaugurated Aug 2025.
 * Muzaffarpur airport: no scheduled flights (Dec 2026 research).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-muzaffarpur',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'muzaffarpur',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-22',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Muzaffarpur',
    'secondary' => ['Delhi to Muzaffarpur ambulance', 'ICU ambulance Delhi to Muzaffarpur', 'Delhi to SKMCH ambulance', 'dead body ambulance Delhi to Muzaffarpur'],
    'title'     => 'Ambulance Service Delhi to Muzaffarpur | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Muzaffarpur ambulance on NH-27 via Gorakhpur: patient transfer, ICU, ventilator and dead body ambulances to SKMCH, the city or home. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Muzaffarpur',
    'crumb'     => 'Delhi to Muzaffarpur',
    'dest_name' => 'Muzaffarpur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Muzaffarpur district',
        'lead'    => 'Muzaffarpur is {km:muzaffarpur} from AIIMS New Delhi, almost all of it on expressways and NH-27, the East–West Corridor, through Gorakhpur and Gopalganj. Plan for {hrs:muzaffarpur} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Muzaffarpur city, SKMCH and every block of the district.',
        'body'    => 'Phone or WhatsApp {phone} with where the patient is now, where in Muzaffarpur they are going and what care they need on the way. The vehicle, crew and fare from a partner operator are agreed with you before departure.',
        'img'     => '/assets/img/routes/delhi-to-muzaffarpur-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Muzaffarpur through Lucknow, Gorakhpur and Gopalganj',
        'chips'   => ['{km:muzaffarpur} from AIIMS Delhi', 'Plan for {hrs:muzaffarpur}', 'City, SKMCH and blocks', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Muzaffarpur',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Gopalganj'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Muzaffarpur']],
        'offers' => ['Patient transfer ambulance from Delhi to Muzaffarpur', 'ICU ambulance from Delhi to Muzaffarpur', 'Ventilator ambulance from Delhi to Muzaffarpur', 'Dead body ambulance from Delhi to Muzaffarpur'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'muzaffarpur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Muzaffarpur by road',
            'facts_title' => 'Delhi to Muzaffarpur at a glance',
            'facts' => [
                ['Distance', '{km:muzaffarpur} from AIIMS New Delhi to Muzaffarpur city'],
                ['Plan for', '{hrs:muzaffarpur} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Kushinagar and Gopalganj'],
                ['Enters Bihar', 'On NH-27 at Gopalganj, then across East Champaran'],
                ['Nearest airports', 'Darbhanga {air:muzaffarpur:dbr}, Patna {air:muzaffarpur:pat}'],
            ],
            'paras' => [
                'From Lucknow, NH-27 carries the ambulance through Ayodhya, Basti, Gorakhpur and Kushinagar, into Bihar at Gopalganj, across the Gandak and through the southern part of East Champaran before it reaches Muzaffarpur. It is one national highway for most of the trip.',
                'Muzaffarpur is where the East–West Corridor meets the roads to Patna, Darbhanga and Sitamarhi, so it is also the junction for many onward trips in north Bihar.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'muzaffarpur',
            'eyebrow' => 'Within Muzaffarpur district',
            'h2' => 'Muzaffarpur city and the block towns',
            'intro' => 'Muzaffarpur has two subdivisions, East and West, both run from Muzaffarpur city, so the table lists a few block towns instead, to show how the distance changes across the district.',
            'labels' => ['Kanti' => 'Kanti (block)', 'Saraiya' => 'Saraiya (block)', 'Sakra' => 'Sakra (block)'],
            'paras' => [
                'Kanti and Saraiya, on the Delhi side of the city, are reached a little before it; Sakra, {townhq:muzaffarpur:Sakra} to the south-east, is a little beyond.',
                'Low-lying areas along the Burhi Gandak and the Bagmati are prone to flooding in the monsoon; for villages there, check that the road is open before the ambulance leaves.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Muzaffarpur',
            'h2' => 'Hospitals for patients going to Muzaffarpur',
            'paras' => [
                'Sri Krishna Medical College and Hospital (SKMCH) is the main government hospital in Muzaffarpur, and the Homi Bhabha Cancer Hospital, opened in August 2025, is on the same campus. The Sadar Hospital is the district hospital.',
            ],
            'list' => [
                'SKMCH, Muzaffarpur, with the Homi Bhabha Cancer Hospital on its campus',
                'Sadar Hospital, Muzaffarpur (district hospital)',
                'DMCH, Darbhanga: {care:muzaffarpur:dmch} from Muzaffarpur',
                'PMCH, Patna: {care:muzaffarpur:pmch} from Muzaffarpur',
                'AIIMS Patna, Phulwari Sharif: {care:muzaffarpur:aiims-patna} from Muzaffarpur',
            ],
            'note' => 'Mentioned only to help you plan; we have no partnership with any hospital. Make sure the hospital has a bed or an appointment for the patient before you leave Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Muzaffarpur',
            'subs' => [
                ['h3' => 'When you will arrive', 'paras' => [
                    'Plan for {hrs:muzaffarpur}. An ambulance that leaves Delhi in the evening usually reaches Muzaffarpur around midday or in the early afternoon; if a doctor or a hospital is expecting the patient at a set time, tell the desk.',
                ]],
                ['h3' => 'Summer heat', 'paras' => [
                    'From April to June the plains of north Bihar get very hot. Ask the desk to confirm the vehicle\'s air-conditioning, and keep drinking water and any prescribed fluids for the patient on board.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Muzaffarpur\'s own airport has no scheduled flights. Darbhanga airport is {air:muzaffarpur:dbr} away but has fewer flights than before, so check the schedule; Patna airport is {air:muzaffarpur:pat}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Muzaffarpur',
            'paras' => [
                'A patient moving from a Delhi hospital into SKMCH or the cancer hospital is still under treatment, so ask the receiving doctors what support they expect on the way; it is often ALS or ICU level. A patient simply going home, stable and on room air or a little oxygen, can travel in a patient transfer ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Muzaffarpur',
            'paras' => [
                'A body in a freezer box reaches Muzaffarpur in about {hrs:muzaffarpur}. The driver can take it to the home, or straight to the cremation ghat the family has chosen.',
                'Keep the papers listed under [[ambulance-service-delhi-to-bihar#mortuary|dead body transport to Bihar]] with you on the journey.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Muzaffarpur ambulance enquiry',
            'dest_default' => 'Muzaffarpur',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Muzaffarpur ambulance: questions families ask',
            'items' => [
                ['How far is Muzaffarpur from Delhi by road?',
                 '{km:muzaffarpur} from AIIMS New Delhi. From IGI Airport it is {pick:muzaffarpur:igi}, and from Medanta in Gurugram {pick:muzaffarpur:medanta}.'],
                ['Can the ambulance go directly to SKMCH?',
                 'Yes. Give the ward or department when you book, and confirm the admission with the hospital beforehand.'],
                ['How long does the journey take?',
                 'Expect {hrs:muzaffarpur} with a patient and short stops; fog, festival traffic or a flooded approach road can slow it.'],
                ['Do you cover the blocks outside the city?',
                 'Yes, for example Kanti ({town:muzaffarpur:Kanti}) and Sakra ({town:muzaffarpur:Sakra}) from AIIMS New Delhi, and villages across the district.'],
                ['Is there a Muzaffarpur to Delhi ambulance?',
                 'Yes; see the [[/ambulance/bihar/muzaffarpur-to-delhi-ambulance/|Muzaffarpur to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/muzaffarpur/', 'Ambulance service in Muzaffarpur district'],
                ['/ambulance/bihar/muzaffarpur-to-delhi-ambulance/', 'Muzaffarpur to Delhi ambulance'],
                ['ambulance-service-delhi-to-vaishali', 'Delhi to Vaishali (Hajipur) ambulance'],
                ['ambulance-service-delhi-to-sitamarhi', 'Delhi to Sitamarhi ambulance'],
                ['ambulance-service-delhi-to-darbhanga', 'Delhi to Darbhanga ambulance'],
                ['ambulance-service-delhi-to-motihari', 'Delhi to Motihari (East Champaran) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Muzaffarpur?',
        'text' => 'Call with the discharge date and the drop point, whether home or SKMCH, and the desk will line up the right ambulance.',
    ],
];
