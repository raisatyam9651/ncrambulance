<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-siwan/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27, NH727A; passes Ayodhya, Basti, Gorakhpur, Deoria and Salempur.
 * Siwan government medical college is under construction (Aug 2026 state list): not named as a destination.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-siwan',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'siwan',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-26',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Siwan',
    'secondary' => ['Delhi to Siwan ambulance', 'Delhi to Maharajganj Siwan ambulance', 'dead body ambulance Delhi to Siwan'],
    'title'     => 'Ambulance Service Delhi to Siwan | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Siwan ambulance, about 890 km via Gorakhpur and Deoria: patient transfer, ICU and dead body ambulances to Siwan and Maharajganj. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Siwan',
    'crumb'     => 'Delhi to Siwan',
    'dest_name' => 'Siwan',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Siwan district',
        'lead'    => 'Siwan is among the nearest Bihar districts to Delhi by road: {km:siwan} from AIIMS New Delhi, on a route that leaves NH-27 at Gorakhpur and runs through Deoria. Plan for {hrs:siwan} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Siwan town, Maharajganj and the villages of the district.',
        'body'    => 'A call or WhatsApp to {phone} with the ward, the Siwan address and the patient\'s needs is enough to start. Partner operators provide the vehicles, and the desk agrees the type, crew and fare with you before departure.',
        'img'     => '/assets/img/routes/delhi-to-siwan-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Siwan through Lucknow, Gorakhpur and Deoria',
        'chips'   => ['{km:siwan} from AIIMS Delhi', 'Plan for {hrs:siwan}', 'Siwan and Maharajganj', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Siwan',
    ],
    'map' => ['road' => 'NH-727A', 'via' => 'via Gorakhpur, Deoria and Salempur'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Siwan']],
        'offers' => ['Patient transfer ambulance from Delhi to Siwan', 'ICU ambulance from Delhi to Siwan', 'Dead body ambulance from Delhi to Siwan'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'siwan',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Siwan by road',
            'facts_title' => 'Delhi to Siwan at a glance',
            'facts' => [
                ['Distance', '{km:siwan} from AIIMS New Delhi to Siwan town'],
                ['Plan for', '{hrs:siwan} with a patient on board (estimate)'],
                ['Route', 'Ganga and Agra–Lucknow Expressways to Lucknow, NH-27 to Gorakhpur, then NH-727A'],
                ['Last stretch', 'Through Deoria and Salempur into Siwan'],
                ['Nearest airport', 'Gorakhpur, {air:siwan:gop} from Siwan'],
            ],
            'paras' => [
                'From Lucknow the ambulance follows NH-27, the East–West Corridor, past Ayodhya and Basti to Gorakhpur. There it turns south-east on NH-727A through Deoria and Salempur and crosses into Bihar in the last part of the journey. The whole trip stays north of the Ghaghra and well away from Patna.',
                'The Gorakhpur Link Expressway, open since June 2025, joins the Purvanchal Expressway to Gorakhpur and gives the driver a second way to reach Gorakhpur when NH-27 is congested.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'siwan',
            'eyebrow' => 'Within Siwan district',
            'h2' => 'Siwan town, Maharajganj and the blocks',
            'intro' => 'Siwan district has two subdivisions, Siwan Sadar and Maharajganj. With the village name, share the panchayat or the nearest market so the driver can find the turning.',
            'paras' => [
                'Maharajganj is {townhq:siwan:Maharajganj} east of Siwan, which puts it {town:siwan:Maharajganj} from AIIMS New Delhi.',
                'Villages along the Ghaghra in the south of the district, such as those in Darauli block, can be cut off when the river is high after heavy rain. Check with the family before the ambulance sets out.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Siwan',
            'h2' => 'Hospitals for patients going to Siwan',
            'paras' => [
                'Siwan\'s Sadar Hospital is the district hospital. A government medical college for Siwan is under construction and not yet taking patients, so families who need specialist care usually look to Bettiah or Patna.',
            ],
            'list' => [
                'Sadar Hospital, Siwan (district hospital)',
                'Government Medical College & Hospital, Bettiah: {care:siwan:gmc-bettiah} from Siwan',
                'AIIMS Patna, Phulwari Sharif: {care:siwan:aiims-patna} from Siwan',
                'PMCH, Patna: {care:siwan:pmch} from Siwan',
            ],
            'note' => 'We do not work with any of these hospitals; they are listed to help you plan. Speak to the hospital about a bed before the ambulance sets out.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Siwan',
            'subs' => [
                ['h3' => 'One of the shorter Bihar runs', 'paras' => [
                    'At {hrs:siwan}, Siwan sits at the short end of the Bihar journeys. Leaving Delhi in the evening, the ambulance usually reaches Siwan by late morning or around noon.',
                ]],
                ['h3' => 'Around Gorakhpur', 'paras' => [
                    'Gorakhpur is the busiest town on the way, and the driver plans fuel and rest stops so the patient is not held up in city traffic. In dense winter fog, from late December into February, the night-time stretch on NH-27 is slower.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gorakhpur airport, {air:siwan:gop} from Siwan, and Patna airport, {air:siwan:pat}, both have scheduled flights. A critical patient can fly to either and continue by road ambulance.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Siwan',
            'paras' => [
                'For a patient going home after dialysis, chemotherapy or a long stay in intensive care, an ALS ambulance may be the better choice than a basic one, because its crew can monitor and respond on the way. A stable patient who only needs a stretcher and oxygen travels comfortably in a patient transfer ambulance. Send the discharge summary and the treating doctor\'s advice when you book.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Siwan',
            'paras' => [
                'The body reaches Siwan in about {hrs:siwan} in a freezer-box ambulance. If the family plans the cremation on the Ghaghra, or at a ghat outside the district, say so when booking so the route is planned to it.',
                'A list of papers to keep with the body is on the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar ambulance page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Siwan ambulance enquiry',
            'dest_default' => 'Siwan',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Siwan ambulance: questions families ask',
            'items' => [
                ['What is the distance from Delhi to Siwan by road?',
                 '{km:siwan} from AIIMS New Delhi. From Noida Sector 18 it is {pick:siwan:noida}, and from Anand Vihar {pick:siwan:anand-vihar}.'],
                ['Which way does the ambulance go?',
                 'Expressways to Lucknow, NH-27 to Gorakhpur, then NH-727A through Deoria into Siwan. It does not pass through Patna.'],
                ['How long will it take?',
                 'Plan on {hrs:siwan}, rest breaks included. Fog between December and February can slow the night-time part of the drive.'],
                ['Can we go straight to Maharajganj?',
                 'Yes. Maharajganj is {town:siwan:Maharajganj} from AIIMS New Delhi, and the ambulance can go directly to the village.'],
                ['Can a patient be brought from Siwan to Delhi?',
                 'Yes; the [[/ambulance/bihar/siwan-to-delhi-ambulance/|Siwan to Delhi ambulance]] page covers that direction.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/siwan/', 'Ambulance service in Siwan district'],
                ['/ambulance/bihar/siwan-to-delhi-ambulance/', 'Siwan to Delhi ambulance'],
                ['ambulance-service-delhi-to-gopalganj', 'Delhi to Gopalganj ambulance'],
                ['ambulance-service-delhi-to-chhapra', 'Delhi to Chhapra (Saran) ambulance'],
                ['ambulance-service-delhi-to-bettiah', 'Delhi to Bettiah (West Champaran) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Arranging a trip home to Siwan?',
        'text' => 'Ring the desk once the hospital gives a discharge date, and it will plan the ambulance and crew around the patient\'s needs.',
    ],
];
