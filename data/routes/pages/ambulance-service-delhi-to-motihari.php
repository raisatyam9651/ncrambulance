<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-motihari/  (East Champaran district, HQ Motihari)
 * Named Motihari, as on the existing /ambulance/bihar/motihari-to-delhi-ambulance/ page; "east-champaran" redirects here.
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27; passes Gorakhpur, Kushinagar and Gopalganj, then crosses the Gandak.
 * Six subdivisions; Sikrahna's HQ is Dhaka. Raxaul airport: no scheduled flights (Dec 2026 research).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-motihari',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'east-champaran',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-east-champaran'],
    'status'    => 'published',
    'published_on' => '2026-12-24',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Motihari',
    'secondary' => ['Delhi to Motihari ambulance', 'Delhi to East Champaran ambulance', 'Delhi to Raxaul ambulance', 'dead body ambulance Delhi to Motihari'],
    'title'     => 'Ambulance Service Delhi to Motihari | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Motihari ambulance for East Champaran on NH-27: patient transfer, ICU and dead body ambulances to Motihari, Raxaul, Chakia and Dhaka. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Motihari (East Champaran)',
    'crumb'     => 'Delhi to Motihari',
    'dest_name' => 'Motihari',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Motihari and East Champaran',
        'lead'    => 'Motihari is {km:east-champaran} from AIIMS New Delhi on NH-27, the East–West Corridor, which crosses the Gandak from Gopalganj into East Champaran. Plan for {hrs:east-champaran} with a patient on board. Ambulances go from any Delhi NCR hospital or home to Motihari, Raxaul, Chakia, Areraj, Dhaka and the villages in between.',
        'body'    => 'Start with a call or WhatsApp to {phone}: where the patient is in Delhi, the address in East Champaran and how they are now. A partner operator\'s ambulance makes the trip once the vehicle, crew and fare are agreed.',
        'img'     => '/assets/img/routes/delhi-to-motihari-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Motihari in East Champaran through Lucknow, Gorakhpur and Gopalganj',
        'chips'   => ['{km:east-champaran} from AIIMS Delhi', 'Plan for {hrs:east-champaran}', 'All six subdivisions', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Motihari (East Champaran)',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Gopalganj'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Motihari'], ['AdministrativeArea', 'East Champaran district']],
        'offers' => ['Patient transfer ambulance from Delhi to Motihari', 'ICU ambulance from Delhi to Motihari', 'Ventilator ambulance from Delhi to Motihari', 'Dead body ambulance from Delhi to Motihari'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'east-champaran',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Motihari by road',
            'facts_title' => 'Delhi to Motihari at a glance',
            'facts' => [
                ['Distance', '{km:east-champaran} from AIIMS New Delhi to Motihari'],
                ['Plan for', '{hrs:east-champaran} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Kushinagar and Gopalganj'],
                ['Into the district', 'Across the Gandak from Gopalganj'],
                ['Subdivisions', 'Motihari, Raxaul, Areraj, Pakaridayal, Chakia and Sikrahna (Dhaka)'],
            ],
            'paras' => [
                'The ambulance stays on NH-27 from Lucknow: past Ayodhya, Basti and Gorakhpur, through Kushinagar into Bihar at Gopalganj, then over the Gandak into East Champaran. Motihari is a short drive north of the highway.',
                'Because the district is large and spread out, the route to the outer subdivisions differs from the route to Motihari. Name the subdivision and block when you book, and the driver plans the last stretch from the start.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'east-champaran',
            'eyebrow' => 'Within East Champaran',
            'h2' => 'Raxaul, Chakia, Dhaka and the rest of East Champaran',
            'intro' => 'East Champaran has six subdivisions, more than most Bihar districts, and some of them are closer to Delhi by road than Motihari itself.',
            'labels' => ['Dhaka' => 'Dhaka (Sikrahna subdivision)'],
            'paras' => [
                'Areraj and Raxaul are slightly nearer Delhi by road than Motihari, so the ambulance does not go through Motihari to reach them. Raxaul, on the Nepal border, is {townhq:east-champaran:Raxaul} from Motihari; Dhaka, the headquarters of Sikrahna subdivision, is {townhq:east-champaran:Dhaka} to the east.',
                'For Chakia, Pakaridayal and the villages, mention the nearest chowk or market so the crew can find the lane.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in East Champaran',
            'h2' => 'Hospitals for patients going to Motihari',
            'paras' => [
                'Motihari\'s Sadar Hospital is the district hospital. For referral care, the nearest government medical college is in Bettiah, and SKMCH in Muzaffarpur is the next step up; Patna is further.',
            ],
            'list' => [
                'Sadar Hospital, Motihari (district hospital)',
                'Government Medical College & Hospital, Bettiah: {care:east-champaran:gmc-bettiah} from Motihari',
                'SKMCH, Muzaffarpur: {care:east-champaran:skmch} from Motihari',
                'PMCH, Patna: {care:east-champaran:pmch} from Motihari',
            ],
            'note' => 'A list to help you plan, nothing more: we have no arrangements with these hospitals. Ask the hospital to confirm a bed first.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Motihari',
            'subs' => [
                ['h3' => 'Arrival time', 'paras' => [
                    'With {hrs:east-champaran} on the road, an evening departure from Delhi usually gets the patient to Motihari around midday or in the early afternoon. Villages in the outer subdivisions add their own stretch.',
                ]],
                ['h3' => 'Rivers in the monsoon', 'paras' => [
                    'The Gandak forms the district\'s western edge and the Burhi Gandak flows through it. In a heavy monsoon some village roads go under water; ask the family at home whether the last few kilometres are passable.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is {air:east-champaran:dbr} from Motihari and Patna airport {air:east-champaran:pat}. Darbhanga has fewer flights than before, so check the schedule. Raxaul\'s airport has no scheduled flights.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Motihari',
            'paras' => [
                'When a patient goes home to East Champaran after a long hospital stay, the care on the road should match the last few days in the ward. Someone who sits up and needs only oxygen can travel in a patient transfer ambulance; a patient who is drowsy, on monitoring or recently off a ventilator should travel with ALS or ICU support, as the treating doctor advises.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to East Champaran',
            'paras' => [
                'Allow {hrs:east-champaran} for a body to reach Motihari in a freezer-box ambulance, and more for villages in the outer subdivisions. The driver goes to the family home or straight to the cremation ground, as the family decides.',
                'Paperwork for the journey is covered in the [[ambulance-service-delhi-to-bihar#mortuary|documents list on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Motihari ambulance enquiry',
            'dest_default' => 'Motihari (East Champaran)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Motihari ambulance: questions families ask',
            'items' => [
                ['How far is Motihari from Delhi by road?',
                 '{km:east-champaran} from AIIMS New Delhi. From Medanta in Gurugram it is {pick:east-champaran:medanta}.'],
                ['Can the ambulance go to Raxaul?',
                 'Yes. Raxaul is {town:east-champaran:Raxaul} from AIIMS New Delhi, slightly nearer than Motihari by road.'],
                ['What about Chakia, Areraj and Dhaka?',
                 'All are covered: Chakia is {town:east-champaran:Chakia}, Areraj {town:east-champaran:Areraj} and Dhaka {town:east-champaran:Dhaka} from AIIMS New Delhi.'],
                ['How long does it take?',
                 '{hrs:east-champaran} is a fair estimate with a patient and short halts; fog, floods or traffic near Gorakhpur can stretch it.'],
                ['Do you also arrange Motihari to Delhi ambulances?',
                 'Yes, on the [[/ambulance/bihar/motihari-to-delhi-ambulance/|Motihari to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/east-champaran/', 'Ambulance service in East Champaran'],
                ['/ambulance/bihar/motihari-to-delhi-ambulance/', 'Motihari to Delhi ambulance'],
                ['ambulance-service-delhi-to-bettiah', 'Delhi to Bettiah (West Champaran) ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
                ['ambulance-service-delhi-to-sheohar', 'Delhi to Sheohar ambulance'],
                ['ambulance-service-delhi-to-gopalganj', 'Delhi to Gopalganj ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning a return to East Champaran?',
        'text' => 'Tell the desk the discharge date and the subdivision, and it will plan the ambulance and the time to leave Delhi.',
    ],
];
