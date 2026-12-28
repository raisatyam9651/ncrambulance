<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-nawada/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 across the Sone via Daudnagar and Goh
 * to Gaya, NH-120 east via Wazirganj to Hisua, SH-8 to Nawada. BMIMS Pawapuri (formerly VIMS) is in Nalanda district.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-nawada',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'nawada',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-29',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Nawada',
    'secondary' => ['Delhi to Nawada ambulance', 'Delhi to Rajauli ambulance', 'dead body ambulance Delhi to Nawada'],
    'title'     => 'Ambulance Service Delhi to Nawada | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Nawada ambulance, about 1,080 km by road through Gaya: patient transfer, ICU and dead body ambulances to Nawada, Hisua and Rajauli. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Nawada',
    'crumb'     => 'Delhi to Nawada',
    'dest_name' => 'Nawada',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Nawada district',
        'lead'    => 'Nawada is reached from Delhi through Gaya, about {km:nawada} from AIIMS New Delhi by road. Plan for {hrs:nawada} with a patient on board. We arrange ambulances from Delhi NCR to Nawada town, Rajauli near the Jharkhand border and the villages in between.',
        'body'    => 'Send the details to {phone} on WhatsApp, or call: where the patient is in Delhi, the address in Nawada district and the support they need. You agree the vehicle and fare with the desk; a partner operator does the driving.',
        'img'     => '/assets/img/routes/delhi-to-nawada-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Nawada through Prayagraj, Varanasi, Sasaram and Gaya',
        'chips'   => ['{km:nawada} from AIIMS Delhi', 'Plan for {hrs:nawada}', 'Nawada and Rajauli', 'ALS and ICU', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Nawada',
    ],
    'map' => ['road' => 'NH-120', 'via' => 'via Daudnagar, Gaya and Hisua'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Nawada']],
        'offers' => ['Patient transfer ambulance from Delhi to Nawada', 'ICU ambulance from Delhi to Nawada', 'Dead body ambulance from Delhi to Nawada'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'nawada',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Nawada by road',
            'facts_title' => 'Delhi to Nawada at a glance',
            'facts' => [
                ['Distance', '{km:nawada} from AIIMS New Delhi to Nawada town'],
                ['Plan for', '{hrs:nawada} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, then across the Sone and NH-120 to Gaya'],
                ['After Gaya', 'NH-120 east through Wazirganj to Hisua, then into Nawada'],
                ['Rajauli', 'Reached from Gaya on the Gaya–Rajauli road, without going through Nawada town'],
            ],
            'paras' => [
                'The fastest road to Nawada on the map data runs through Gaya. The ambulance leaves NH-19 at Dehri-on-Sone, crosses the Sone to Daudnagar and follows NH-120 through Goh to Gaya, then carries on east on the same highway through Wazirganj and Hisua to Nawada.',
                'Because the route passes through Gaya, a patient who needs to stop at ANMMCH on the way can do so without a long detour. Tell the desk in advance so the stop is part of the plan.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'nawada',
            'eyebrow' => 'Within Nawada district',
            'h2' => 'Nawada town, Hisua and Rajauli',
            'intro' => 'Nawada district has two subdivisions, Nawada Sadar and Rajauli. Hisua is on the way in from Gaya; for villages off the highway, the desk asks for the block and the nearest bazaar.',
            'paras' => [
                'Rajauli lies about {townhq:nawada:Rajauli} south of Nawada, close to the border with Jharkhand. From Delhi the ambulance does not need to go through Nawada town: it leaves Gaya on the direct Gaya–Rajauli road, about {town:nawada:Rajauli} from AIIMS New Delhi in all.',
                'Some villages towards the hills in the south of the district have narrow approach roads. If the house is far from a main road, say so when booking.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Nawada',
            'h2' => 'Hospitals for patients going to Nawada',
            'paras' => [
                'Nawada\'s district hospital is the Sadar Hospital in the town. The nearest government medical college is just over the border in Nalanda district: Bhagwan Mahavir Institute of Medical Sciences (BMIMS) at Pawapuri, formerly known as VIMS, about {care:nawada:vims} away.',
            ],
            'list' => [
                'Sadar Hospital, Nawada (district hospital)',
                'BMIMS, Pawapuri: about {care:nawada:vims} from Nawada',
                'ANMMCH, Gaya: about {care:nawada:anmmch} from Nawada',
                'PMCH, Patna: about {care:nawada:pmch} from Nawada',
            ],
            'note' => 'We have no link with any hospital named here. Please make sure the hospital will admit the patient before the ambulance sets out.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Nawada',
            'subs' => [
                ['h3' => 'Through Gaya', 'paras' => [
                    'The route runs through Gaya city, which is crowded during Pitru Paksha in September or October. If you are travelling then, allow extra time.',
                ]],
                ['h3' => 'Timing', 'paras' => [
                    'Nawada is about {hrs:nawada} from Delhi. Leaving in the afternoon usually means arriving the next morning or around midday.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gaya airport is about {air:nawada:gay} from Nawada and has scheduled flights from Delhi; Patna airport is about {air:nawada:pat}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Nawada',
            'paras' => [
                'Nawada is one of the longer trips in south Bihar. A patient discharged home in a stable condition usually goes in a patient transfer ambulance with oxygen. One who is drowsy, on continuous oxygen or recently out of intensive care may need an ALS or ICU ambulance; the treating doctor decides.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Nawada',
            'paras' => [
                'For a body going home to Nawada, the freezer-box ambulance takes about {hrs:nawada}. If the family wants the cremation somewhere other than near home, for example on the Ganga, say so at booking, as it changes the route and the fare.',
                'Documents: [[ambulance-service-delhi-to-bihar#mortuary|see the list on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Nawada ambulance enquiry',
            'dest_default' => 'Nawada',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Nawada ambulance: questions families ask',
            'items' => [
                ['What is the distance from Delhi to Nawada?',
                 'About {km:nawada} from AIIMS New Delhi by road. From Noida Sector 18 it is about {pick:nawada:noida}.'],
                ['Does the ambulance pass through Gaya?',
                 'Yes, on the fastest route. It goes through Gaya and then east on NH-120 through Wazirganj and Hisua to Nawada.'],
                ['How long is the trip to Rajauli?',
                 'Rajauli is about {town:nawada:Rajauli} from AIIMS New Delhi; plan for {townhrs:nawada:Rajauli} with a patient.'],
                ['Which hospital is nearest to Nawada?',
                 'BMIMS at Pawapuri, about {care:nawada:vims} from Nawada, is the nearest government medical college.'],
                ['Do you also run ambulances from Nawada to Delhi?',
                 'Yes, see [[/ambulance/bihar/nawada-to-delhi-ambulance/|Nawada to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/nawada/', 'Ambulance service in Nawada district'],
                ['/ambulance/bihar/nawada-to-delhi-ambulance/', 'Nawada to Delhi ambulance'],
                ['ambulance-service-delhi-to-gaya', 'Delhi to Gaya ambulance'],
                ['ambulance-service-delhi-to-nalanda', 'Delhi to Nalanda (Bihar Sharif) ambulance'],
                ['ambulance-service-delhi-to-jamui', 'Delhi to Jamui ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning the drive home to Nawada?',
        'text' => 'Call with the discharge date; the desk plans the ambulance and a departure time that aims to get the patient home in daylight.',
    ],
];
