<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-supaul/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route: expressways to Lucknow, NH-27
 * past Gorakhpur, Muzaffarpur and Darbhanga, over the Kosi on NH-27 (Kosi Mahasetu, opened 2012), then south to
 * Supaul. Birpur has no scheduled flights. Supaul's government medical college is under construction (Dec 2026).
 * Nirmali: the stored geocode was off (Dec 2026 check), so no Nirmali distance is quoted in the text.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-supaul',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'supaul',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-29',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Supaul',
    'secondary' => ['Delhi to Supaul ambulance', 'Delhi to Birpur ambulance', 'Delhi to Triveniganj ambulance', 'dead body ambulance Delhi to Supaul'],
    'title'     => 'Ambulance Service Delhi to Supaul | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Supaul ambulance across the Kosi on NH-27: patient transfer, ICU and dead body ambulances to Supaul, Birpur, Nirmali and Triveniganj. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Supaul',
    'crumb'     => 'Delhi to Supaul',
    'dest_name' => 'Supaul',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Supaul and the Kosi',
        'lead'    => 'Supaul lies just east of the Kosi, about {km:supaul} from AIIMS New Delhi on the East–West Corridor. Plan for {hrs:supaul} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Supaul town, Birpur, Nirmali, Triveniganj and the villages of the district.',
        'body'    => 'Call or message {phone} with the Delhi pickup, the block and village in Supaul, and the patient\'s condition today. The ambulance is run by a partner operator, and the vehicle and fare are fixed with you in advance.',
        'img'     => '/assets/img/routes/delhi-to-supaul-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Supaul through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Darbhanga and across the Kosi',
        'chips'   => ['{km:supaul} from AIIMS Delhi', 'Plan for {hrs:supaul}', 'Across the Kosi Mahasetu', 'Birpur and Triveniganj', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Supaul',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Darbhanga and the Kosi bridge'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Supaul'], ['AdministrativeArea', 'Supaul district']],
        'offers' => ['Patient transfer ambulance from Delhi to Supaul', 'ICU ambulance from Delhi to Supaul', 'Dead body ambulance from Delhi to Supaul'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'supaul',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Supaul by road',
            'facts_title' => 'Delhi to Supaul at a glance',
            'facts' => [
                ['Distance', '{km:supaul} from AIIMS New Delhi to Supaul town'],
                ['Plan for', '{hrs:supaul} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, then NH-27 through Gorakhpur, Muzaffarpur and Darbhanga'],
                ['Kosi crossing', 'NH-27 bridge over the Kosi near Nirmali (Kosi Mahasetu, open since 2012)'],
                ['Last stretch', 'South from NH-27 to Supaul town'],
            ],
            'paras' => [
                'The ambulance crosses north Bihar on NH-27, past Muzaffarpur and Darbhanga and through Jhanjharpur, and crosses the Kosi on the Kosi Mahasetu near Nirmali. East of the river it leaves the highway and turns south for Supaul.',
                'Before the bridge opened in 2012, crossing the Kosi here meant a long detour. Now NH-27 runs straight across, and Supaul is reached on the same road as Darbhanga.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'supaul',
            'eyebrow' => 'Within Supaul district',
            'h2' => 'Supaul, Birpur, Nirmali and Triveniganj',
            'intro' => 'Supaul has four subdivisions: Supaul Sadar, Birpur, Nirmali and Triveniganj. Several blocks lie close to the Kosi and its embankments, and for those the driver will want a local contact who knows which road is open.',
            'paras' => [
                'Birpur, in the north near the Kosi barrage and the Nepal border, is about {townhq:supaul:Birpur} from Supaul town; Triveniganj is about {townhq:supaul:Triveniganj} to the east. Nirmali is close to the NH-27 bridge over the Kosi.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Supaul',
            'h2' => 'Hospitals for patients going to Supaul',
            'paras' => [
                'Supaul\'s district hospital is the Sadar Hospital in the town. A government medical college for the district is being built but is not yet open. The nearest functioning government medical college is in neighbouring Madhepura.',
            ],
            'list' => [
                'Sadar Hospital, Supaul (district hospital)',
                'Jannayak Karpoori Thakur Medical College & Hospital, Madhepura: about {care:supaul:jnktmch} from Supaul',
                'DMCH, Darbhanga: about {care:supaul:dmch} from Supaul',
                'Government Medical College & Hospital, Purnia: about {care:supaul:gmch-purnia} from Supaul',
            ],
            'note' => 'Listed for planning only; there is no arrangement between these hospitals and us. Ring the hospital to confirm a bed first.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Supaul',
            'subs' => [
                ['h3' => 'More than a full night', 'paras' => [
                    'At {hrs:supaul}, the trip runs through a night and most of the next day. For a trip of this length, ask whether the operator sends two drivers, and keep food, water and the patient\'s medicines within reach.',
                ]],
                ['h3' => 'The Kosi in the monsoon', 'paras' => [
                    'The Kosi has a long history of floods. In a bad monsoon, villages between its embankments can be cut off, even when NH-27 and the bridge are open. Ask about the road to the house before the ambulance leaves Delhi.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'There are no scheduled flights from the airstrip at Birpur. Purnia airport is about {air:supaul:pxn} from Supaul and Darbhanga airport about {air:supaul:dbr}; check current flights to Darbhanga, which run less often than before.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Supaul',
            'paras' => [
                'Over {hrs:supaul}, small needs add up: a bedridden patient needs turning, fluids and a clean change of sheets on the way. Tell the desk if the patient is tube-fed or catheterised, so the attendant is prepared. Stable patients usually go in a patient transfer ambulance with oxygen; the treating doctor decides whether an ALS or ICU ambulance is safer.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Supaul',
            'paras' => [
                'Expect about {hrs:supaul} for the body to reach Supaul in a freezer-box ambulance, so the family usually plans the rites for the day after departure. Tell the desk if the village is inside the Kosi embankments, so the operator can check the last stretch.',
                'The [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar page]] sets out the documents the family should carry.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Supaul ambulance enquiry',
            'dest_default' => 'Supaul',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Supaul ambulance: questions families ask',
            'items' => [
                ['How far is Supaul from Delhi?',
                 'About {km:supaul} by road from AIIMS New Delhi. From Noida Sector 18 it is about {pick:supaul:noida}, and from Medanta in Gurugram about {pick:supaul:medanta}.'],
                ['How long is the ambulance journey?',
                 'Plan for {hrs:supaul} with a patient, including short halts. Fog in Uttar Pradesh in winter and flood diversions in the monsoon can add hours.'],
                ['Does the route cross the Kosi?',
                 'Yes, on the NH-27 bridge near Nirmali, after Darbhanga and Jhanjharpur. Supaul town lies a short way south of the highway on the east side of the river.'],
                ['Can the ambulance reach Birpur?',
                 'Yes. Birpur is about {town:supaul:Birpur} from AIIMS New Delhi, in the north of the district near the Nepal border.'],
                ['Do you also arrange ambulances from Supaul to Delhi?',
                 'Yes; the [[/ambulance/bihar/supaul-to-delhi-ambulance/|Supaul to Delhi ambulance]] page has the details.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/supaul/', 'Ambulance service in Supaul district'],
                ['/ambulance/bihar/supaul-to-delhi-ambulance/', 'Supaul to Delhi ambulance'],
                ['ambulance-service-delhi-to-saharsa', 'Delhi to Saharsa ambulance'],
                ['ambulance-service-delhi-to-madhubani', 'Delhi to Madhubani ambulance'],
                ['ambulance-service-delhi-to-araria', 'Delhi to Araria ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home across the Kosi?',
        'text' => 'Call once the discharge date is fixed; the desk plans a long trip like this with the operator, including drivers, oxygen and stops.',
    ],
];
