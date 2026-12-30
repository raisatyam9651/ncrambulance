<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-kishanganj/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route: expressways to Lucknow, NH-27
 * past Gorakhpur, Muzaffarpur, Darbhanga, over the Kosi and past Forbesganj to Araria, then east through Bahadurganj.
 * Kishanganj is the farthest district HQ in Bihar from AIIMS New Delhi by road (bihar.php). Single subdivision;
 * Bahadurganj and Thakurganj are block towns (extra).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-kishanganj',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'kishanganj',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-31',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Kishanganj',
    'secondary' => ['Delhi to Kishanganj ambulance', 'Delhi to Bahadurganj ambulance', 'Delhi to Thakurganj ambulance', 'dead body ambulance Delhi to Kishanganj'],
    'title'     => 'Ambulance Service Delhi to Kishanganj | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Kishanganj ambulance, about 1,310 km, the farthest Bihar district by road: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . ' to plan.',
    'h1'        => 'Ambulance Service from Delhi to Kishanganj',
    'crumb'     => 'Delhi to Kishanganj',
    'dest_name' => 'Kishanganj',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Kishanganj',
        'lead'    => 'Kishanganj is the farthest district headquarters in Bihar from Delhi by road, about {km:kishanganj} from AIIMS New Delhi. Plan for {hrs:kishanganj} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Kishanganj town, Bahadurganj, Thakurganj and the villages of the district.',
        'body'    => 'Give the desk the Delhi pickup and the Kishanganj address on {phone}, by call or WhatsApp, together with a short note on the patient. A partner operator does the drive, and you agree the vehicle, crew and fare before it leaves.',
        'img'     => '/assets/img/routes/delhi-to-kishanganj-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Kishanganj through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Darbhanga and Araria',
        'chips'   => ['{km:kishanganj} from AIIMS Delhi', 'Plan for {hrs:kishanganj}', 'Bahadurganj and Thakurganj', 'Siliguri hospitals nearby', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Kishanganj',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Darbhanga and Araria'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Kishanganj']],
        'offers' => ['Patient transfer ambulance from Delhi to Kishanganj', 'ICU ambulance from Delhi to Kishanganj', 'Dead body ambulance from Delhi to Kishanganj'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'kishanganj',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Kishanganj by road',
            'facts_title' => 'Delhi to Kishanganj at a glance',
            'facts' => [
                ['Distance', '{km:kishanganj} from AIIMS New Delhi to Kishanganj town'],
                ['Plan for', '{hrs:kishanganj} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Muzaffarpur and Darbhanga, across the Kosi'],
                ['Through', 'Forbesganj and Araria on NH-27'],
                ['Last stretch', 'East from Araria through Bahadurganj'],
            ],
            'paras' => [
                'The ambulance crosses the whole width of north Bihar. From Lucknow it follows NH-27 past Gorakhpur, Muzaffarpur and Darbhanga, crosses the Kosi on the Kosi Mahasetu and runs on past Forbesganj to Araria. From there the fastest road heads east through Bahadurganj to Kishanganj.',
                'Kishanganj sits at the corner where Bihar meets West Bengal and Nepal. That makes Siliguri the nearest big city, which matters for hospitals and airports, as the sections below show.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'kishanganj',
            'eyebrow' => 'Within Kishanganj district',
            'h2' => 'Kishanganj town, Bahadurganj and Thakurganj',
            'intro' => 'Kishanganj district is a single subdivision. The table adds two of its block towns, Bahadurganj and Thakurganj, so you can see how the distance changes across the district.',
            'paras' => [
                'Bahadurganj lies on the road in from Araria, about {townhq:kishanganj:Bahadurganj} before Kishanganj town. Thakurganj, near the Nepal border to the north-east, is about {townhq:kishanganj:Thakurganj} from the town.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Kishanganj',
            'h2' => 'Hospitals for patients going to Kishanganj',
            'paras' => [
                'The district hospital is the Sadar Hospital in Kishanganj town. For specialist care, North Bengal Medical College in Siliguri, West Bengal, is about {care:kishanganj:nbmch} away, much nearer than Patna or Darbhanga; GMCH Purnia is closer still.',
            ],
            'list' => [
                'Sadar Hospital, Kishanganj (district hospital)',
                'Government Medical College & Hospital, Purnia: about {care:kishanganj:gmch-purnia} from Kishanganj',
                'North Bengal Medical College & Hospital, Siliguri: about {care:kishanganj:nbmch} from Kishanganj',
                'AIIMS Patna: about {care:kishanganj:aiims-patna} from Kishanganj',
            ],
            'note' => 'We have no ties with these hospitals and name them only so families can plan. The admission itself is arranged with the hospital.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Kishanganj',
            'subs' => [
                ['h3' => 'The longest Bihar run', 'paras' => [
                    'At {hrs:kishanganj}, this trip runs well past a full day. For a trip of this length, ask whether the operator sends two drivers, and plan meals, the patient\'s medicines and phone charging for two days rather than one.',
                ]],
                ['h3' => 'Fog and floods', 'paras' => [
                    'Winter fog in Uttar Pradesh slows the first half of the trip; floods between July and September can affect roads in Seemanchal. The desk checks with the operator before giving a departure time.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Bagdogra airport, near Siliguri, is about {air:kishanganj:ixb} from Kishanganj, and Purnia airport about {air:kishanganj:pxn}. For a patient who should not be on the road this long, a flight to either with a road ambulance at each end is worth asking about.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Kishanganj',
            'paras' => [
                'On a run of {hrs:kishanganj}, the choice of vehicle depends as much on endurance as on equipment. A patient who is stable but weak may be better served by an ALS ambulance with a paramedic than by a basic one, because a paramedic can act if anything changes on the second day. Whether a ventilated or ICU patient should travel by road at all is for the treating doctor to decide.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Kishanganj',
            'paras' => [
                'The freezer-box ambulance takes about {hrs:kishanganj} to bring the body to Kishanganj. Families planning a burial or cremation should allow for arrival on the second day after departure, depending on the release time.',
                'See the [[ambulance-service-delhi-to-bihar#mortuary|documents section of the Delhi to Bihar page]] before the ambulance leaves.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Kishanganj ambulance enquiry',
            'dest_default' => 'Kishanganj',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Kishanganj ambulance: questions families ask',
            'items' => [
                ['How far is Kishanganj from Delhi by road?',
                 'About {km:kishanganj} from AIIMS New Delhi, the longest road distance to any district headquarters in Bihar. From Medanta in Gurugram it is about {pick:kishanganj:medanta}, and from Noida Sector 18 about {pick:kishanganj:noida}.'],
                ['How many hours will the ambulance take?',
                 'Plan for {hrs:kishanganj} with a patient on board, including short stops. Fog or flooding can make it longer.'],
                ['Does the ambulance go through Purnia?',
                 'Not on the fastest road. It reaches Kishanganj from Araria through Bahadurganj; Purnia is to the south-west.'],
                ['Which big hospital is nearest to Kishanganj?',
                 'GMCH Purnia, about {care:kishanganj:gmch-purnia} away, and North Bengal Medical College in Siliguri, about {care:kishanganj:nbmch}.'],
                ['Can you arrange an ambulance from Kishanganj to Delhi?',
                 'Yes; see the [[/ambulance/bihar/kishanganj-to-delhi-ambulance/|Kishanganj to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/kishanganj/', 'Ambulance service in Kishanganj district'],
                ['/ambulance/bihar/kishanganj-to-delhi-ambulance/', 'Kishanganj to Delhi ambulance'],
                ['ambulance-service-delhi-to-araria', 'Delhi to Araria ambulance'],
                ['ambulance-service-delhi-to-purnia', 'Delhi to Purnia ambulance'],
                ['ambulance-service-delhi-to-katihar', 'Delhi to Katihar ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning a patient\'s return to Kishanganj?',
        'text' => 'Call a day or two before discharge if you can; the longest Bihar trip needs the most planning, from drivers to oxygen.',
    ],
];
