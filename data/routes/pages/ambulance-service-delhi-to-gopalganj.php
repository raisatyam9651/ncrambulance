<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-gopalganj/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27; passes Ayodhya, Basti, Gorakhpur, Kushinagar and Tamkuhi before entering Bihar.
 * Kushinagar airport: no scheduled flights (Dec 2026 research). No medical college in the district.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-gopalganj',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'gopalganj',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-28',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Gopalganj',
    'secondary' => ['Delhi to Gopalganj ambulance', 'Delhi to Hathua ambulance', 'dead body ambulance Delhi to Gopalganj'],
    'title'     => 'Ambulance Service Delhi to Gopalganj | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Gopalganj ambulance, first Bihar district on NH-27: patient transfer, ICU and dead body ambulances to Gopalganj, Hathua and villages. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Gopalganj',
    'crumb'     => 'Delhi to Gopalganj',
    'dest_name' => 'Gopalganj',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Gopalganj district',
        'lead'    => 'NH-27 crosses from Kushinagar into Bihar in Gopalganj district, {km:gopalganj} from AIIMS New Delhi. Plan for {hrs:gopalganj} with a patient on board. We organise ambulances from hospitals and homes across Delhi NCR to Gopalganj town, Hathua and the villages along the Gandak.',
        'body'    => 'Message or call {phone} with the patient\'s ward or address in Delhi NCR and the destination in Gopalganj. The operator\'s vehicle and crew, and the fare, are agreed on that call.',
        'img'     => '/assets/img/routes/delhi-to-gopalganj-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Gopalganj through Lucknow, Gorakhpur and Kushinagar',
        'chips'   => ['{km:gopalganj} from AIIMS Delhi', 'Plan for {hrs:gopalganj}', 'Gopalganj and Hathua', 'On NH-27', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Gopalganj',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Kushinagar'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Gopalganj']],
        'offers' => ['Patient transfer ambulance from Delhi to Gopalganj', 'ICU ambulance from Delhi to Gopalganj', 'Dead body ambulance from Delhi to Gopalganj'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'gopalganj',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Gopalganj by road',
            'facts_title' => 'Delhi to Gopalganj at a glance',
            'facts' => [
                ['Distance', '{km:gopalganj} from AIIMS New Delhi to Gopalganj town'],
                ['Plan for', '{hrs:gopalganj} with a patient on board (estimate)'],
                ['Route', 'Ganga and Agra–Lucknow Expressways to Lucknow, then NH-27 the rest of the way'],
                ['Enters Bihar', 'On NH-27, after Kushinagar in Uttar Pradesh'],
                ['Nearest airport', 'Gorakhpur, {air:gopalganj:gop} away'],
            ],
            'paras' => [
                'Once past Lucknow, Gopalganj is reached on a single highway. NH-27, the East–West Corridor, runs through Ayodhya, Basti, Gorakhpur and Kushinagar and enters Bihar in Gopalganj district, so the driver stays on one national highway from Lucknow to the district.',
                'If NH-27 around Gorakhpur is slow, the Gorakhpur Link Expressway from the Purvanchal Expressway, open since June 2025, is a second way in.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'gopalganj',
            'eyebrow' => 'Within Gopalganj district',
            'h2' => 'Gopalganj, Hathua and the Gandak villages',
            'intro' => 'The district has two subdivisions, Gopalganj Sadar and Hathua. The block name, such as Kuchaikote or Thawe, and a landmark near the house are the most useful details to share.',
            'paras' => [
                'Hathua lies {townhq:gopalganj:Hathua} south-west of Gopalganj, and at {town:gopalganj:Hathua} from AIIMS New Delhi it is no farther than the district town itself.',
                'Blocks on the Gandak in the east of the district, such as Baikunthpur and Barauli, see the river spread in a strong monsoon; check the road to the house before the ambulance leaves Delhi.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Gopalganj',
            'h2' => 'Hospitals for patients going to Gopalganj',
            'paras' => [
                'The Sadar Hospital in Gopalganj town is the district hospital. The nearest government medical college is in Bettiah, across the Gandak, and SKMCH in Muzaffarpur is the next large referral centre.',
            ],
            'list' => [
                'Sadar Hospital, Gopalganj (district hospital)',
                'Government Medical College & Hospital, Bettiah: {care:gopalganj:gmc-bettiah} from Gopalganj',
                'SKMCH, Muzaffarpur: {care:gopalganj:skmch} from Gopalganj',
                'AIIMS Patna, Phulwari Sharif: {care:gopalganj:aiims-patna} from Gopalganj',
            ],
            'note' => 'No hospital here has an arrangement with us. Use the list to plan, and get the admission confirmed in advance.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Gopalganj',
            'subs' => [
                ['h3' => 'Timing the trip', 'paras' => [
                    'At {hrs:gopalganj}, Gopalganj is one of the shorter Bihar trips. A late-evening start from Delhi usually brings the ambulance in around midday, with daylight left for the village roads.',
                ]],
                ['h3' => 'Fog and festival traffic', 'paras' => [
                    'NH-27 sees dense fog from late December into February, and heavy traffic around Chhath in October or November, when many families travel home to Bihar. Booking early in those weeks helps the desk find a suitable vehicle.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gorakhpur airport is {air:gopalganj:gop} from Gopalganj and has scheduled flights; Patna is {air:gopalganj:pat}. Kushinagar airport, nearer on the map, has no scheduled flights. For a patient who should not spend {hrs:gopalganj} on the road, an air ambulance to Gorakhpur and a road transfer is worth discussing with the doctor.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Gopalganj',
            'paras' => [
                'Most of this trip is steady highway driving, which suits a patient who has to lie flat after orthopaedic or spinal treatment. If the patient needs suction, continuous monitoring or a doctor on board, ask for an ALS or ICU ambulance; the treating team\'s advice decides it.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Gopalganj',
            'paras' => [
                'Carried in a freezer box, a body reaches Gopalganj in about {hrs:gopalganj}. Tell the desk whether to take it to the family home or directly to the cremation ground, and whether relatives will travel in the ambulance.',
                'The documents to have ready are set out in the [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance section for Bihar]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Gopalganj ambulance enquiry',
            'dest_default' => 'Gopalganj',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Gopalganj ambulance: questions families ask',
            'items' => [
                ['How far is Gopalganj from Delhi?',
                 '{km:gopalganj} by road from AIIMS New Delhi; from IGI Airport it is {pick:gopalganj:igi}.'],
                ['Is Gopalganj the first Bihar district on NH-27?',
                 'Yes. Coming from Kushinagar, NH-27 enters Bihar in Gopalganj district, so it is reached before Motihari or Muzaffarpur.'],
                ['How long is the journey?',
                 'Usually {hrs:gopalganj} with a patient, including short stops; fog or festival traffic can add to it.'],
                ['Can the ambulance go to Hathua?',
                 'Yes. Hathua is {town:gopalganj:Hathua} from AIIMS New Delhi.'],
                ['Do you arrange Gopalganj to Delhi ambulances too?',
                 'Yes; see the [[/ambulance/bihar/gopalganj-to-delhi-ambulance/|Gopalganj to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/gopalganj/', 'Ambulance service in Gopalganj district'],
                ['/ambulance/bihar/gopalganj-to-delhi-ambulance/', 'Gopalganj to Delhi ambulance'],
                ['ambulance-service-delhi-to-siwan', 'Delhi to Siwan ambulance'],
                ['ambulance-service-delhi-to-bettiah', 'Delhi to Bettiah (West Champaran) ambulance'],
                ['ambulance-service-delhi-to-motihari', 'Delhi to Motihari (East Champaran) ambulance'],
                ['ambulance-service-delhi-to-chhapra', 'Delhi to Chhapra (Saran) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Gopalganj?',
        'text' => 'Call when the discharge is confirmed; the desk will plan the vehicle, the crew and the departure around the patient\'s condition.',
    ],
];
