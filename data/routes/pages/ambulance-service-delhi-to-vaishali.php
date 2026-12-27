<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-vaishali/  (Vaishali district, HQ Hajipur)
 * "hajipur" redirects here. Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs:
 * NE3, NH9, Ganga Exp., Agra–Lucknow Exp., Purvanchal Exp., NH128B, NH31; passes Ballia, Chhapra, Dighwara and Sonepur.
 * Mahua government medical college under construction (Aug 2026 list). Kacchi Dargah–Bidupur bridge fully opened
 * 21 Nov 2026; the new bridge parallel to Gandhi Setu is not open.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-vaishali',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'vaishali',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-hajipur'],
    'status'    => 'published',
    'published_on' => '2026-12-25',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Vaishali',
    'secondary' => ['Delhi to Hajipur ambulance', 'Delhi to Vaishali ambulance', 'Delhi to Mahua ambulance', 'dead body ambulance Delhi to Hajipur'],
    'title'     => 'Ambulance Service Delhi to Vaishali | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Vaishali ambulance to Hajipur, Mahua and Mahnar, reached via Ballia and Chhapra: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Vaishali (Hajipur)',
    'crumb'     => 'Delhi to Vaishali',
    'dest_name' => 'Hajipur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Hajipur and Vaishali district',
        'lead'    => 'Hajipur, the headquarters of Vaishali district, is {km:vaishali} from AIIMS New Delhi on a route that crosses into Bihar from Ballia and runs through Chhapra and Sonepur. Plan for {hrs:vaishali} with a patient on board. We arrange ambulances from Delhi NCR to Hajipur, Mahua, Mahnar and villages across Vaishali.',
        'body'    => 'Send the pickup, the drop in Vaishali and a note on the patient to {phone}. The desk books a partner operator\'s ambulance and confirms the vehicle, crew and fare with you before it moves.',
        'img'     => '/assets/img/routes/delhi-to-vaishali-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Hajipur in Vaishali district through Lucknow, Ballia and Chhapra',
        'chips'   => ['{km:vaishali} from AIIMS Delhi', 'Plan for {hrs:vaishali}', 'Hajipur, Mahua, Mahnar', 'Close to Patna hospitals', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Hajipur (Vaishali)',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Ballia, Chhapra and Sonepur'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Hajipur'], ['AdministrativeArea', 'Vaishali district']],
        'offers' => ['Patient transfer ambulance from Delhi to Hajipur', 'ICU ambulance from Delhi to Hajipur', 'Dead body ambulance from Delhi to Hajipur'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'vaishali',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Hajipur by road',
            'facts_title' => 'Delhi to Hajipur at a glance',
            'facts' => [
                ['Distance', '{km:vaishali} from AIIMS New Delhi to Hajipur'],
                ['Plan for', '{hrs:vaishali} with a patient on board (estimate)'],
                ['Route', 'Expressways as far as the Purvanchal Expressway, then NH-128B and NH-31 through Ballia and Chhapra'],
                ['Enters Bihar', 'From Ballia into Saran district'],
                ['Last stretch', 'Through Sonepur and across the Gandak into Hajipur'],
            ],
            'paras' => [
                'Hajipur is just across the Ganga from Patna, but the measured route from Delhi does not go through Patna at all. It stays north of the Ganga: off the Purvanchal Expressway towards Ballia, into Bihar in Saran district, through Chhapra and Sonepur, and over the Gandak into Hajipur.',
                'Mahua and Mahnar lie beyond Hajipur, to the north-east and east, and are reached on district roads from there.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'vaishali',
            'eyebrow' => 'Within Vaishali district',
            'h2' => 'Hajipur, Mahua, Mahnar and the Vaishali villages',
            'intro' => 'Vaishali has three subdivisions: Hajipur, Mahua and Mahnar. Give the block and a well-known spot nearby, such as a school or a bank branch, so the crew can find the house.',
            'paras' => [
                'Mahua is {townhq:vaishali:Mahua} from Hajipur and Mahnar {townhq:vaishali:Mahnar}.',
                'Low-lying villages near the Ganga and the Gandak, especially in the Diara, can become hard to reach at the height of the monsoon; check with the family before the ambulance leaves.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Vaishali',
            'h2' => 'Hospitals for patients going to Hajipur',
            'paras' => [
                'Hajipur has the district\'s Sadar Hospital, and Patna\'s large hospitals are a short drive across the Ganga, which makes further treatment there easy to plan. A government medical college is being built at Mahua but is not yet open.',
            ],
            'list' => [
                'Sadar Hospital, Hajipur (district hospital)',
                'PMCH, Patna: {care:vaishali:pmch} from Hajipur',
                'IGIMS, Patna: {care:vaishali:igims} from Hajipur',
                'AIIMS Patna, Phulwari Sharif: {care:vaishali:aiims-patna} from Hajipur',
                'SKMCH, Muzaffarpur: {care:vaishali:skmch} from Hajipur',
            ],
            'note' => 'We are not tied to any of these hospitals. Please check bed availability yourself before the patient travels.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Hajipur',
            'subs' => [
                ['h3' => 'Arrival', 'paras' => [
                    '{hrs:vaishali} is the estimate for Hajipur. Leaving Delhi in the evening, the ambulance usually arrives around midday or in the early afternoon.',
                ]],
                ['h3' => 'Crossing to Patna', 'paras' => [
                    'If the patient goes on to a Patna hospital, the ambulance crosses the Ganga on Mahatma Gandhi Setu, or on the new Kacchi Dargah–Bidupur bridge, fully opened in November 2026. The second bridge being built alongside Gandhi Setu is not yet open, and traffic on the crossings can be slow at peak hours.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport is only {air:vaishali:pat} from Hajipur, so for a critical patient an air ambulance to Patna followed by a short road transfer is a practical option.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Hajipur',
            'paras' => [
                'With Patna\'s hospitals close by, follow-up visits are easy to arrange once the patient is home in Vaishali, so a stable patient usually travels in a patient transfer ambulance with oxygen. A patient going straight into PMCH, IGIMS or AIIMS Patna for continued care may need ALS or ICU support on the way; the treating doctor decides.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Vaishali',
            'paras' => [
                'In a freezer-box ambulance the body reaches Hajipur in about {hrs:vaishali}. If the cremation will be at a ghat on the Gandak or the Ganga, tell the driver, who can go there directly instead of to the house.',
                'Documents: see the [[ambulance-service-delhi-to-bihar#mortuary|list for a body travelling to Bihar]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Hajipur ambulance enquiry',
            'dest_default' => 'Hajipur (Vaishali)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Vaishali ambulance: questions families ask',
            'items' => [
                ['Is Vaishali the same as Hajipur?',
                 'Hajipur is the headquarters of Vaishali district; the ancient site of Vaishali is a separate place in the same district. The ambulance can go to either.'],
                ['How far is Hajipur from Delhi by road?',
                 '{km:vaishali} from AIIMS New Delhi; from Noida Sector 18 it is {pick:vaishali:noida}.'],
                ['Does the ambulance cross Patna?',
                 'No. It stays north of the Ganga, through Ballia, Chhapra and Sonepur, and reaches Hajipur over the Gandak.'],
                ['How many hours does it take?',
                 'Allow {hrs:vaishali} with a patient on board, rest stops included.'],
                ['Do you run Vaishali to Delhi ambulances?',
                 'The [[/ambulance/bihar/vaishali-to-delhi-ambulance/|Vaishali to Delhi ambulance]] page has the details for that direction.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/vaishali/', 'Ambulance service in Vaishali district'],
                ['/ambulance/bihar/vaishali-to-delhi-ambulance/', 'Vaishali to Delhi ambulance'],
                ['ambulance-service-delhi-to-patna', 'Delhi to Patna ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
                ['ambulance-service-delhi-to-chhapra', 'Delhi to Chhapra (Saran) ambulance'],
                ['ambulance-service-delhi-to-samastipur', 'Delhi to Samastipur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing someone home to Vaishali?',
        'text' => 'Tell the desk the discharge date and whether the patient is going home or to a Patna hospital, and it will plan the trip around that.',
    ],
];
