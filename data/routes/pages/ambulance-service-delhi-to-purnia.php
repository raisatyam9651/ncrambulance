<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-purnia/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: expressways to Lucknow,
 * NH-27 past Gorakhpur, Muzaffarpur and Darbhanga, SH-56 to Saharsa, NH-231 via Madhepura. Variation via Patna and
 * Kursela: 1,311 km (bihar.php variations). Purnia airport opened 15 Sep 2025 (Delhi, Kolkata, Hyderabad).
 * Bhagalpur hospitals not quoted: Vikramshila Setu closed to vehicles (Oct 2026).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-purnia',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'purnia',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-23',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Purnia',
    'secondary' => ['Delhi to Purnia ambulance', 'Delhi to Purnea ambulance', 'Delhi to Banmankhi ambulance', 'dead body ambulance Delhi to Purnia'],
    'title'     => 'Ambulance Service Delhi to Purnia | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Purnia ambulance, about 1,250 km via Darbhanga and Saharsa: patient transfer, ICU and dead body ambulances to GMCH Purnia or home. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Purnia',
    'crumb'     => 'Delhi to Purnia',
    'dest_name' => 'Purnia',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Purnia and Seemanchal',
        'lead'    => 'Purnia is about {km:purnia} from AIIMS New Delhi on the fastest road, through Darbhanga, Saharsa and Madhepura. Plan for {hrs:purnia} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Purnia city, Banmankhi, Baisi, Dhamdaha and the villages of the district.',
        'body'    => 'Tell the desk on {phone} where the patient is in Delhi, where in Purnia they are going, and how they are. A partner operator handles the drive, and the vehicle, crew and fare are confirmed with you before it sets off.',
        'img'     => '/assets/img/routes/delhi-to-purnia-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Purnia through Lucknow, Ayodhya, Gorakhpur and Muzaffarpur, then via Darbhanga, Saharsa and Madhepura',
        'chips'   => ['{km:purnia} from AIIMS Delhi', 'Plan for {hrs:purnia}', 'GMCH Purnia', 'Purnia airport nearby', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Purnia',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Darbhanga, Saharsa, Madhepura'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Purnia'], ['AdministrativeArea', 'Purnia district']],
        'offers' => ['Patient transfer ambulance from Delhi to Purnia', 'ICU ambulance from Delhi to Purnia', 'Ventilator ambulance from Delhi to Purnia', 'Dead body ambulance from Delhi to Purnia'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'purnia',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Purnia by road',
            'facts_title' => 'Delhi to Purnia at a glance',
            'facts' => [
                ['Distance', '{km:purnia} from AIIMS New Delhi to Purnia city'],
                ['Plan for', '{hrs:purnia} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, NH-27 through Gorakhpur and Muzaffarpur to Darbhanga'],
                ['Then', 'SH-56 to Saharsa and NH-231 through Madhepura to Purnia'],
                ['Longer alternative', 'Through Patna and Kursela: about 1,310 km'],
            ],
            'paras' => [
                'On the fastest road the ambulance follows the East–West Corridor to Darbhanga, then leaves it for SH-56 to Saharsa and NH-231 east through Madhepura and Banmankhi into Purnia. It is a long trip, among the longest from Delhi to any district in Bihar.',
                'The southern road, through Buxar and Patna, across the Ganga and east along NH-31 through Kursela, is about 1,310 km, roughly 60 km longer. If the northern roads are flooded, the operator may suggest it instead.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'purnia',
            'eyebrow' => 'Within Purnia district',
            'h2' => 'Purnia city, Banmankhi, Baisi and Dhamdaha',
            'intro' => 'Purnia has four subdivisions: Purnia Sadar, Banmankhi, Baisi and Dhamdaha. Banmankhi is passed on the way in from Madhepura, so a drop-off there comes before the city.',
            'paras' => [
                'Baisi, in the north-east of the district, is about {townhq:purnia:Baisi} from Purnia city. Give the block as well as the village name, which helps where village names repeat.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Purnia',
            'h2' => 'Hospitals for patients going to Purnia',
            'paras' => [
                'Government Medical College & Hospital (GMCH) Purnia is the government medical college hospital in the city. For care it cannot provide, Siliguri in West Bengal is much closer by road than Patna.',
            ],
            'list' => [
                'Government Medical College & Hospital (GMCH), Purnia',
                'Jannayak Karpoori Thakur Medical College & Hospital, Madhepura: about {care:purnia:jnktmch} from Purnia',
                'North Bengal Medical College & Hospital, Siliguri: about {care:purnia:nbmch} from Purnia',
                'AIIMS Patna: about {care:purnia:aiims-patna} from Purnia',
            ],
            'note' => 'Hospital names are for orientation; no hospital here is our partner. Confirm the bed with the hospital before the ambulance is booked.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Purnia',
            'subs' => [
                ['h3' => 'A trip of more than a day', 'paras' => [
                    'At {hrs:purnia}, the ambulance is on the road for more than a full day. Ask whether the operator sends two drivers, keep a list of the patient\'s medicines and timings with the attendant, and carry enough of every medicine for an extra day.',
                ]],
                ['h3' => 'Monsoon roads', 'paras' => [
                    'From July to September, floods in the Kosi and Seemanchal areas can close state roads or village approaches. The operator checks the route before departure and may choose a different one on the day.',
                ]],
                ['h3' => 'Flying instead', 'paras' => [
                    'Purnia airport opened in September 2025 and has flights to Delhi, Kolkata and Hyderabad; it is about {air:purnia:pxn} from the city. Bagdogra airport is about {air:purnia:ixb} away. For a patient who cannot manage more than a day by road, ask the desk whether an air ambulance with road transfers at both ends is possible.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Purnia',
            'paras' => [
                'Over a trip this long, oxygen is the first thing to plan: the desk works out the cylinders from the patient\'s flow rate and {hrs:purnia} on the road, with a margin. A ventilated patient can travel by road only after the treating doctor has cleared it; for some patients a flight to Purnia is the safer choice.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Purnia',
            'paras' => [
                'A freezer-box ambulance takes about {hrs:purnia} to bring the body to Purnia, so the family should expect it the day after departure, sometimes later. Keep the receiving relatives informed of the driver\'s phone number.',
                'For the documents to carry, follow the [[ambulance-service-delhi-to-bihar#mortuary|checklist on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Purnia ambulance enquiry',
            'dest_default' => 'Purnia',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Purnia ambulance: questions families ask',
            'items' => [
                ['What is the road distance from Delhi to Purnia?',
                 'About {km:purnia} from AIIMS New Delhi on the fastest route. From IGI Airport it is about {pick:purnia:igi}, and from Anand Vihar about {pick:purnia:anand-vihar}.'],
                ['How long is the ambulance on the road?',
                 'Plan for {hrs:purnia} with a patient, including short stops; fog or flooding can add more.'],
                ['Is it quicker to go through Patna?',
                 'No. The road through Patna and Kursela is about 1,310 km, roughly 60 km longer than the route through Darbhanga and Saharsa, though a driver may still use it if the northern roads are flooded.'],
                ['Can the patient fly to Purnia instead?',
                 'Purnia airport has had flights to Delhi since September 2025, about {air:purnia:pxn} from the city. Whether a patient can fly, and on what kind of flight, is for the treating doctor and the desk to work out together.'],
                ['Do you arrange ambulances from Purnia to Delhi?',
                 'Yes; see the [[/ambulance/bihar/purnia-to-delhi-ambulance/|Purnia to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/purnia/', 'Ambulance service in Purnia district'],
                ['/ambulance/bihar/purnia-to-delhi-ambulance/', 'Purnia to Delhi ambulance'],
                ['ambulance-service-delhi-to-araria', 'Delhi to Araria ambulance'],
                ['ambulance-service-delhi-to-katihar', 'Delhi to Katihar ambulance'],
                ['ambulance-service-delhi-to-madhepura', 'Delhi to Madhepura ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning the long trip to Purnia?',
        'text' => 'Call early, ideally a day before discharge; a journey of this length goes more smoothly when the desk and operator can plan drivers, oxygen and stops.',
    ],
];
