<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-sheohar/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27; geometry passes Gorakhpur, Kushinagar, Gopalganj and Mehsi (not Muzaffarpur).
 * Single subdivision, so no town table: the within-district section is prose. No medical college in the district.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-sheohar',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'sheohar',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Sheohar',
    'secondary' => ['Delhi to Sheohar ambulance', 'dead body ambulance Delhi to Sheohar', 'patient transfer Delhi to Sheohar'],
    'title'     => 'Ambulance Service Delhi to Sheohar | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Sheohar ambulance, about 1,000 km on NH-27 through Gorakhpur and Gopalganj: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Sheohar',
    'crumb'     => 'Delhi to Sheohar',
    'dest_name' => 'Sheohar',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Sheohar district',
        'lead'    => 'Sheohar, Bihar\'s smallest district by area, is {km:sheohar} from AIIMS New Delhi. The ambulance takes NH-27 through Gorakhpur and Gopalganj into East Champaran and leaves it around Mehsi for the last stretch north-east. Plan for {hrs:sheohar} with a patient on board.',
        'body'    => 'We arrange ambulances from hospitals and homes across Delhi NCR to Sheohar town and every block of the district. Call or WhatsApp {phone} with the details; a partner operator\'s ambulance goes once the vehicle and the fare are agreed.',
        'img'     => '/assets/img/routes/delhi-to-sheohar-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Sheohar through Lucknow, Gorakhpur and Gopalganj',
        'chips'   => ['{km:sheohar} from AIIMS Delhi', 'Plan for {hrs:sheohar}', 'Sheohar and all blocks', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Sheohar',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Gopalganj'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Sheohar']],
        'offers' => ['Patient transfer ambulance from Delhi to Sheohar', 'ICU ambulance from Delhi to Sheohar', 'Dead body ambulance from Delhi to Sheohar'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'sheohar',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Sheohar by road',
            'facts_title' => 'Delhi to Sheohar at a glance',
            'facts' => [
                ['Distance', '{km:sheohar} from AIIMS New Delhi to Sheohar town'],
                ['Plan for', '{hrs:sheohar} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Kushinagar and Gopalganj'],
                ['Leaves NH-27', 'Around Mehsi in East Champaran'],
                ['District', 'One subdivision, run from Sheohar town'],
            ],
            'paras' => [
                'Sheohar is reached the same way as much of north Bihar: NH-27 from Lucknow, through Ayodhya and Gorakhpur, into Bihar at Gopalganj and across the Gandak. Near Mehsi the ambulance turns off the corridor and runs north-east to Sheohar, without going into Muzaffarpur.',
                'The district lies between East Champaran and Sitamarhi, and the fastest road to Sitamarhi passes through it.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'towns',
            'eyebrow' => 'Within Sheohar district',
            'h2' => 'Sheohar town and the blocks',
            'paras' => [
                'Sheohar has a single subdivision, so Sheohar town is the centre for the whole district. Villages in blocks such as Piprahi, Purnahiya and Tariyani are reached on district roads from the town; tell us the block and something near the house that a stranger could find.',
                'The Bagmati runs through the district, and in the monsoon it can flood villages close to the river. Ask someone at home whether the road is open before the ambulance leaves Delhi.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Sheohar',
            'h2' => 'Hospitals for patients going to Sheohar',
            'paras' => [
                'Sheohar\'s Sadar Hospital is the district hospital. There is no medical college in the district, so for specialist care families usually go to SKMCH in Muzaffarpur, or to Bettiah or Darbhanga.',
            ],
            'list' => [
                'Sadar Hospital, Sheohar (district hospital)',
                'SKMCH, Muzaffarpur: {care:sheohar:skmch} from Sheohar',
                'Government Medical College & Hospital, Bettiah: {care:sheohar:gmc-bettiah} from Sheohar',
                'DMCH, Darbhanga: {care:sheohar:dmch} from Sheohar',
                'PMCH, Patna: {care:sheohar:pmch} from Sheohar',
            ],
            'note' => 'Shown for planning only: we are not linked with any of these hospitals. Get the admission confirmed before the patient sets off.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Sheohar',
            'subs' => [
                ['h3' => 'Arrival', 'paras' => [
                    'Plan for {hrs:sheohar}. An evening start from Delhi usually gets the patient to Sheohar around midday or in the early afternoon of the next day.',
                ]],
                ['h3' => 'Night fog on NH-27', 'paras' => [
                    'Between late December and February, fog on NH-27 slows night driving, and the driver may stop and wait for it to lift rather than risk the road with a patient on board.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'There is no airport with regular flights in or near Sheohar. Darbhanga airport is {air:sheohar:dbr} away (check the current schedule) and Patna airport {air:sheohar:pat}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Sheohar',
            'paras' => [
                'Specialist care is some distance from Sheohar, so think about what the patient will need after arriving, not only on the road. A patient going home on oxygen should have a concentrator or cylinders arranged at the house before the ambulance leaves Delhi. If the patient still needs monitoring, ask for an ALS or ICU ambulance, as the treating doctor recommends.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Sheohar',
            'paras' => [
                'A freezer-box ambulance takes about {hrs:sheohar} to Sheohar. Let the desk know whether the cremation will be on the Bagmati or in the village, so the driver can plan the final stretch.',
                'Documents to carry: see the [[ambulance-service-delhi-to-bihar#mortuary|Bihar dead body ambulance checklist]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Sheohar ambulance enquiry',
            'dest_default' => 'Sheohar',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Sheohar ambulance: questions families ask',
            'items' => [
                ['What is the road distance from Delhi to Sheohar?',
                 '{km:sheohar} from AIIMS New Delhi. For a pickup at Anand Vihar it is {pick:sheohar:anand-vihar}.'],
                ['Which route does the ambulance take?',
                 'Expressways to Lucknow, then NH-27 through Gorakhpur and Gopalganj into East Champaran, and from around Mehsi north-east to Sheohar.'],
                ['How long is the trip?',
                 '{hrs:sheohar} with a patient on board, counting short stops.'],
                ['Is Sitamarhi on the same road?',
                 'Yes, the fastest road to Sitamarhi passes through Sheohar; see the [[ambulance-service-delhi-to-sitamarhi|Delhi to Sitamarhi ambulance]] page.'],
                ['Can you also bring a patient from Sheohar to Delhi?',
                 'Yes; the [[/ambulance/bihar/sheohar-to-delhi-ambulance/|Sheohar to Delhi ambulance]] page explains that trip.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/sheohar/', 'Ambulance service in Sheohar district'],
                ['/ambulance/bihar/sheohar-to-delhi-ambulance/', 'Sheohar to Delhi ambulance'],
                ['ambulance-service-delhi-to-sitamarhi', 'Delhi to Sitamarhi ambulance'],
                ['ambulance-service-delhi-to-motihari', 'Delhi to Motihari (East Champaran) ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Arranging a return to Sheohar?',
        'text' => 'Let the desk know the discharge date and the block, and it will match the ambulance to the patient and plan the departure.',
    ],
];
