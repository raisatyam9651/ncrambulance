<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-sitamarhi/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27, NH227; geometry passes Gorakhpur, Kushinagar, Gopalganj, Mehsi and Sheohar (not Muzaffarpur).
 * Sitamarhi government medical college under construction (Aug 2026 list): not named as a destination.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-sitamarhi',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'sitamarhi',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-26',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Sitamarhi',
    'secondary' => ['Delhi to Sitamarhi ambulance', 'Delhi to Pupri ambulance', 'Delhi to Belsand ambulance', 'dead body ambulance Delhi to Sitamarhi'],
    'title'     => 'Ambulance Service Delhi to Sitamarhi | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Sitamarhi ambulance via NH-27 and Sheohar: patient transfer, ICU and dead body ambulances to Sitamarhi, Belsand, Pupri and villages. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Sitamarhi',
    'crumb'     => 'Delhi to Sitamarhi',
    'dest_name' => 'Sitamarhi',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Sitamarhi district',
        'lead'    => 'Sitamarhi is {km:sitamarhi} from AIIMS New Delhi. The ambulance follows NH-27 through Gorakhpur and Gopalganj into East Champaran, then turns north-east through Sheohar. Plan for {hrs:sitamarhi} with a patient on board. We arrange the trip to Sitamarhi town, Belsand, Pupri and villages up to the Nepal border.',
        'img'     => '/assets/img/routes/delhi-to-sitamarhi-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Sitamarhi through Lucknow, Gorakhpur, Gopalganj and Sheohar',
        'chips'   => ['{km:sitamarhi} from AIIMS Delhi', 'Plan for {hrs:sitamarhi}', 'Sitamarhi, Belsand, Pupri', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Sitamarhi',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur, Gopalganj and Sheohar'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Sitamarhi']],
        'offers' => ['Patient transfer ambulance from Delhi to Sitamarhi', 'ICU ambulance from Delhi to Sitamarhi', 'Dead body ambulance from Delhi to Sitamarhi'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'sitamarhi',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Sitamarhi by road',
            'facts_title' => 'Delhi to Sitamarhi at a glance',
            'facts' => [
                ['Distance', '{km:sitamarhi} from AIIMS New Delhi to Sitamarhi town'],
                ['Plan for', '{hrs:sitamarhi} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, NH-27 into East Champaran, then north-east through Sheohar'],
                ['Leaves NH-27', 'In East Champaran, around Mehsi'],
                ['Nearest airport', 'Darbhanga, {air:sitamarhi:dbr} (check current flights)'],
            ],
            'paras' => [
                'After NH-27 crosses the Gandak into East Champaran, the ambulance leaves it around Mehsi and heads north-east through Sheohar to Sitamarhi. That is shorter than carrying on to Muzaffarpur and turning north from there.',
                'Sitamarhi borders Nepal, and villages in blocks such as Sonbarsa and Bairgania lie close to the border. Name the block when you book, so the driver can plan the final stretch.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'sitamarhi',
            'eyebrow' => 'Within Sitamarhi district',
            'h2' => 'Sitamarhi, Belsand and Pupri',
            'intro' => 'Sitamarhi district has three subdivisions: Sitamarhi Sadar, Belsand and Pupri. A village name, its block and something near the house that a stranger could find are what the crew needs.',
            'paras' => [
                'Belsand, {townhq:sitamarhi:Belsand} south-west of Sitamarhi, comes slightly before the district town on this route. Pupri lies {townhq:sitamarhi:Pupri} to the south-east.',
                'The Bagmati runs through the district and floods low-lying villages in heavy monsoons, including areas around Belsand; check that the road is open before setting out.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Sitamarhi',
            'h2' => 'Hospitals for patients going to Sitamarhi',
            'paras' => [
                'The Sadar Hospital in Sitamarhi is the district hospital. A government medical college for Sitamarhi is under construction and not yet open, so for specialist care families usually turn to SKMCH in Muzaffarpur or DMCH in Darbhanga.',
            ],
            'list' => [
                'Sadar Hospital, Sitamarhi (district hospital)',
                'SKMCH, Muzaffarpur: {care:sitamarhi:skmch} from Sitamarhi',
                'DMCH, Darbhanga: {care:sitamarhi:dmch} from Sitamarhi',
                'PMCH, Patna: {care:sitamarhi:pmch} from Sitamarhi',
            ],
            'note' => 'This is a planning aid only; none of these hospitals works with us. Confirm the bed or appointment directly.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Sitamarhi',
            'subs' => [
                ['h3' => 'Arrival', 'paras' => [
                    'With {hrs:sitamarhi} on the road, leaving Delhi in the evening usually means reaching Sitamarhi around midday or in the early afternoon. Villages towards the border add their own stretch.',
                ]],
                ['h3' => 'After the corridor', 'paras' => [
                    'Once off NH-27, the road passes through market towns, where progress is slower than on the corridor. The driver keeps the family posted on the phone about the arrival time.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is {air:sitamarhi:dbr} from Sitamarhi; it has fewer flights than before, so check what is running. Patna airport is {air:sitamarhi:pat} away.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Sitamarhi',
            'paras' => [
                'Sitamarhi is a long trip, and the last part is on smaller roads. For an elderly patient or someone recovering from a fracture, a well-padded stretcher and careful positioning matter as much as the equipment, so mention any pain or pressure sores when booking. If the patient needs monitoring, choose ALS or ICU support on the doctor\'s advice.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Sitamarhi',
            'paras' => [
                'The body reaches Sitamarhi in about {hrs:sitamarhi} in a freezer-box ambulance. Tell the desk whether the cremation will be in the village or at a riverside ghat, so the driver heads to the right place.',
                'See the [[ambulance-service-delhi-to-bihar#mortuary|documents needed to move a body]] before leaving Delhi.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Sitamarhi ambulance enquiry',
            'dest_default' => 'Sitamarhi',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Sitamarhi ambulance: questions families ask',
            'items' => [
                ['How far is Sitamarhi from Delhi?',
                 '{km:sitamarhi} by road from AIIMS New Delhi; from Noida Sector 18 it is {pick:sitamarhi:noida}.'],
                ['Does the ambulance go through Muzaffarpur?',
                 'Not on the fastest route. It leaves NH-27 in East Champaran and goes through Sheohar, which is shorter than going via Muzaffarpur.'],
                ['How long will the journey take?',
                 'Plan on {hrs:sitamarhi} including short halts; fog, floods or traffic can add more.'],
                ['Can you go to Pupri or Belsand?',
                 'Yes. Pupri is {town:sitamarhi:Pupri} and Belsand {town:sitamarhi:Belsand} from AIIMS New Delhi.'],
                ['Is there a Sitamarhi to Delhi ambulance as well?',
                 'Yes; see the [[/ambulance/bihar/sitamarhi-to-delhi-ambulance/|Sitamarhi to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/sitamarhi/', 'Ambulance service in Sitamarhi district'],
                ['/ambulance/bihar/sitamarhi-to-delhi-ambulance/', 'Sitamarhi to Delhi ambulance'],
                ['ambulance-service-delhi-to-sheohar', 'Delhi to Sheohar ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
                ['ambulance-service-delhi-to-darbhanga', 'Delhi to Darbhanga ambulance'],
                ['ambulance-service-delhi-to-madhubani', 'Delhi to Madhubani ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning a patient\'s trip home to Sitamarhi?',
        'text' => 'Give the desk the discharge date and the block, and it will choose the ambulance and a departure time that suits the last stretch.',
    ],
];
