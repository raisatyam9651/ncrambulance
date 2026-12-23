<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-samastipur/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: expressways to Lucknow,
 * NH-27 past Gorakhpur to Muzaffarpur, then NH-122. Shri Ram Janki Medical College & Hospital, Sarairanjan: new
 * government college (Nov 2026), described cautiously.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-samastipur',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'samastipur',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-24',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Samastipur',
    'secondary' => ['Delhi to Samastipur ambulance', 'Delhi to Dalsinghsarai ambulance', 'Delhi to Rosera ambulance', 'dead body ambulance Delhi to Samastipur'],
    'title'     => 'Ambulance Service Delhi to Samastipur | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Samastipur ambulance via Muzaffarpur: patient transfer, ICU and dead body ambulances to Samastipur, Dalsinghsarai, Rosera and Patori. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Samastipur',
    'crumb'     => 'Delhi to Samastipur',
    'dest_name' => 'Samastipur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Samastipur district',
        'lead'    => 'Samastipur is about {km:samastipur} from AIIMS New Delhi, reached along NH-27 to Muzaffarpur and then south-east on NH-122. Plan for {hrs:samastipur} with a patient on board. We arrange ambulances from Delhi NCR to Samastipur town, Dalsinghsarai, Rosera, Shahpur Patori and the villages of the district.',
        'body'    => 'Share three things on {phone}, by call or WhatsApp: where the patient is in Delhi, the address in Samastipur, and the help they need on the way. A partner operator supplies the ambulance after you agree the vehicle and fare.',
        'img'     => '/assets/img/routes/delhi-to-samastipur-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Samastipur through Lucknow, Ayodhya and Gorakhpur, then NH-27 via Muzaffarpur',
        'chips'   => ['{km:samastipur} from AIIMS Delhi', 'Plan for {hrs:samastipur}', 'Four subdivisions', 'Darbhanga and Patna within reach', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Samastipur',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Gorakhpur and Muzaffarpur'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Samastipur'], ['AdministrativeArea', 'Samastipur district']],
        'offers' => ['Patient transfer ambulance from Delhi to Samastipur', 'ICU ambulance from Delhi to Samastipur', 'Dead body ambulance from Delhi to Samastipur'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'samastipur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Samastipur by road',
            'facts_title' => 'Delhi to Samastipur at a glance',
            'facts' => [
                ['Distance', '{km:samastipur} from AIIMS New Delhi to Samastipur town'],
                ['Plan for', '{hrs:samastipur} with a patient on board (estimate)'],
                ['Route', 'Ganga and Agra–Lucknow Expressways to Lucknow, then NH-27 through Gorakhpur'],
                ['Turn-off', 'At Muzaffarpur, south-east on NH-122'],
                ['Nearest big hospitals', 'DMCH about {care:samastipur:dmch} away, SKMCH about {care:samastipur:skmch}'],
            ],
            'paras' => [
                'Samastipur is reached from the north: the ambulance follows NH-27, the East–West Corridor, from Lucknow past Gorakhpur and into Bihar, leaves it at Muzaffarpur and runs south-east on NH-122 to the town.',
                'Shahpur Patori, in the south-west of the district towards the Ganga, is about {town:samastipur:Shahpur Patori} from AIIMS New Delhi, much the same as Samastipur town, because the fastest road to it does not pass through Samastipur at all. Name the subdivision when you book so the route is chosen for the actual address.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'samastipur',
            'eyebrow' => 'Within Samastipur district',
            'h2' => 'Samastipur, Dalsinghsarai, Rosera and Shahpur Patori',
            'intro' => 'Samastipur has four subdivisions: Samastipur Sadar, Dalsinghsarai, Rosera and Shahpur Patori. The desk passes the driver a contact at the house, which saves time once the ambulance leaves the main road.',
            'paras' => [
                'Dalsinghsarai lies about {townhq:samastipur:Dalsinghsarai} south of Samastipur town, and Rosera about {townhq:samastipur:Rosera} to the east.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Samastipur',
            'h2' => 'Hospitals for patients going to Samastipur',
            'paras' => [
                'The district hospital is the Sadar Hospital in Samastipur town. A new government medical college, Shri Ram Janki Medical College & Hospital at Sarairanjan, opened in November 2026; because it is so new, check with the hospital which departments are admitting patients before planning a transfer there.',
                'Samastipur sits between three large referral hospitals, so a patient who needs further care has a choice by road.',
            ],
            'list' => [
                'Sadar Hospital, Samastipur (district hospital)',
                'DMCH, Darbhanga: about {care:samastipur:dmch} from Samastipur',
                'SKMCH, Muzaffarpur: about {care:samastipur:skmch} from Samastipur',
                'PMCH, Patna: about {care:samastipur:pmch} from Samastipur',
            ],
            'note' => 'None of these hospitals works with us; they are listed for orientation. A confirmed bed comes from the hospital, not from the ambulance desk.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Samastipur',
            'subs' => [
                ['h3' => 'Leaving Delhi', 'paras' => [
                    'Most of the {hrs:samastipur} is spent on the expressways and on NH-27 across eastern Uttar Pradesh. Leaving Delhi after lunch usually brings the ambulance into Samastipur the next morning, with the slower town roads covered in daylight.',
                ]],
                ['h3' => 'Floods and festivals', 'paras' => [
                    'In the monsoon some low-lying villages in the district can be hard to reach, and around Chhath the roads into north Bihar are crowded. The desk asks the operator about local conditions before fixing a time.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Darbhanga airport is about {air:samastipur:dbr} from Samastipur and Patna airport about {air:samastipur:pat}. Check flights to Darbhanga, which run less often than before.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Samastipur',
            'paras' => [
                'Families sometimes plan to take the patient home and then to DMCH or SKMCH for follow-up. If that is likely within days, say so: the desk may suggest going straight to the hospital in the same ambulance rather than making two trips. For the drive itself, a stable patient usually travels in a patient transfer ambulance with oxygen, and the treating doctor decides when an ALS or ICU ambulance is needed.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Samastipur',
            'paras' => [
                'A body carried in a freezer box reaches Samastipur in about {hrs:samastipur}. If the cremation is to be on the Ganga rather than in the village, tell the desk when booking, because the ghat changes the route and the time.',
                'A short [[ambulance-service-delhi-to-bihar#mortuary|list of the papers to carry]] is on the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Samastipur ambulance enquiry',
            'dest_default' => 'Samastipur',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Samastipur ambulance: questions families ask',
            'items' => [
                ['How far is Samastipur from Delhi by road?',
                 'About {km:samastipur} from AIIMS New Delhi. From Medanta in Gurugram it is about {pick:samastipur:medanta}, and from IGI Airport about {pick:samastipur:igi}.'],
                ['What journey time should we allow?',
                 'Around {hrs:samastipur} with the patient, including short breaks. Fog season and festival traffic make it longer.'],
                ['Does the ambulance go through Samastipur town for Shahpur Patori?',
                 'Not usually. The fastest road reaches Shahpur Patori without passing the town; it is about {town:samastipur:Shahpur Patori} from AIIMS New Delhi.'],
                ['Is the new medical college at Sarairanjan an option?',
                 'It opened in November 2026. Ask the hospital directly whether it can admit the patient for the treatment needed before you plan around it.'],
                ['Do you arrange ambulances from Samastipur to Delhi?',
                 'Yes. That direction is on the [[/ambulance/bihar/samastipur-to-delhi-ambulance/|Samastipur to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/samastipur/', 'Ambulance service in Samastipur district'],
                ['/ambulance/bihar/samastipur-to-delhi-ambulance/', 'Samastipur to Delhi ambulance'],
                ['ambulance-service-delhi-to-darbhanga', 'Delhi to Darbhanga ambulance'],
                ['ambulance-service-delhi-to-muzaffarpur', 'Delhi to Muzaffarpur ambulance'],
                ['ambulance-service-delhi-to-begusarai', 'Delhi to Begusarai ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Arranging a return to Samastipur?',
        'text' => 'Call with the discharge date and the subdivision; the desk will suggest the vehicle and a departure time that suits the last stretch.',
    ],
];
