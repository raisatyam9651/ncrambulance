<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-azamgarh/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Purvanchal Expressway from Lucknow. GMC Azamgarh at Chakrapanpur (gmcazamgarh.com). Azamgarh airport:
 * no flights found, 27 Dec 2026.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-azamgarh',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'azamgarh',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Azamgarh',
    'secondary' => ['Delhi to Azamgarh ambulance', 'ambulance Delhi to Mubarakpur', 'dead body ambulance Delhi to Azamgarh'],
    'title'     => 'Ambulance Service Delhi to Azamgarh | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance from Delhi to Azamgarh by the Purvanchal Expressway, with drops in Mubarakpur, Lalganj, Phulpur and villages. Oxygen, ICU, mortuary. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Azamgarh',
    'crumb'     => 'Delhi to Azamgarh',
    'dest_name' => 'Azamgarh',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Azamgarh district',
        'lead' => 'The Purvanchal Expressway passes through Azamgarh district, so an ambulance from Delhi stays on expressways until the last few kilometres. The distance from AIIMS New Delhi is {km:azamgarh}, and {hrs:azamgarh} is a fair plan with a patient.',
        'body' => 'To book or just to ask, call {phone}. Say who the patient is, which hospital in Delhi NCR they are leaving and which village or mohalla in Azamgarh they are going to; the operator, crew and fare are fixed after that.',
        'img' => '/assets/img/routes/delhi-to-azamgarh-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Azamgarh, Uttar Pradesh, by Purvanchal Exp. via Lucknow',
        'chips' => ['{km:azamgarh} by road', 'Purvanchal Expressway', 'Village drops', 'ICU ambulance on request'],
        'wa' => 'Hi, I need an ambulance from Delhi to Azamgarh, Uttar Pradesh',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'via Lucknow'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Azamgarh']],
        'offers' => ['Patient transfer ambulance from Delhi to Azamgarh', 'ICU ambulance from Delhi to Azamgarh', 'Dead body ambulance from Delhi to Azamgarh'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'azamgarh',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Azamgarh on the Purvanchal Expressway',
            'facts_title' => 'Delhi to Azamgarh at a glance',
            'facts' => [
                ['Distance', '{km:azamgarh} from AIIMS New Delhi to Azamgarh town'],
                ['Plan for', '{hrs:azamgarh} with a patient on board (estimate)'],
                ['Road', 'Ganga Expressway, Lucknow bypass, then about 230 km of the Purvanchal Expressway'],
                ['If it is closed', 'Ganga Expressway, Pratapgarh and Jaunpur, about 810 km'],
                ['Nearest flights', 'Varanasi, {air:azamgarh:vns}; Gorakhpur, {air:azamgarh:gop}'],
            ],
            'paras' => [
                'Three expressways follow one another: the Ganga Expressway out of the Meerut side, a short link into Lucknow, and then the Purvanchal Expressway past Sultanpur and Ambedkar Nagar. The driver leaves it for Azamgarh town on ordinary roads.',
                'Before the expressway opened, this trip meant long hours on NH-28 or through Jaunpur. Those roads are still there as a fallback if an accident or fog closes the expressway.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'azamgarh',
            'eyebrow' => 'Within Azamgarh district',
            'h2' => 'Mubarakpur, Lalganj, Mehnagar, Phulpur, Atraulia and Jiyanpur',
            'intro' => 'Azamgarh is a large, thickly settled district. There is also a Phulpur in Prayagraj and a Lalganj in several districts, so always give the district name along with the town.',
            'paras' => [
                'Atraulia and Phulpur are in the west and are nearer to Delhi than Azamgarh town. Mubarakpur, the weaving town, is {townhq:azamgarh:Mubarakpur} from the headquarters, and Jiyanpur is on the road towards the Ghaghara. Lalganj and Mehnagar are to the south, on the Varanasi and Ghazipur sides.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Azamgarh',
            'h2' => 'Hospitals around Azamgarh',
            'paras' => [
                'The government medical college is not in the town. It is at Chakrapanpur, on the southern side of the district, so decide in advance whether the patient is going there or to the district hospital.',
            ],
            'list' => [
                'Government Medical College & Super Facility Hospital, Chakrapanpur: {care:azamgarh:gmc-azamgarh} from Azamgarh town',
                'District Hospital, Azamgarh',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:azamgarh:ims-bhu}',
                'AIIMS Gorakhpur: {care:azamgarh:aiims-gkp}',
            ],
            'note' => 'We earn nothing from these hospitals and cannot reserve a bed in them. Speak to the hospital first, then fix the ambulance.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Preparing for the drive to Azamgarh',
            'subs' => [
                [
                    'h3' => 'Leaving in the evening',
                    'paras' => [
                        'Start by 6 or 7 pm and the patient sleeps through the expressway hours, reaching Azamgarh in the morning. Families with an elderly patient often ask for one longer halt near Lucknow, roughly two-thirds of the way.',
                    ],
                ],
                [
                    'h3' => 'Speed limits in fog',
                    'paras' => [
                        'In the fog season the state lowers the speed limit on its expressways, and traffic may be moved in convoys. The plan-for time assumes clear weather; add a margin from mid-December to the end of January.',
                    ],
                ],
                [
                    'h3' => 'No scheduled flights to Azamgarh',
                    'paras' => [
                        'Azamgarh has an airport, {air:azamgarh:azh} from the town, but we found no scheduled flights there in December 2026. Varanasi is the practical airport for relatives flying in, and the usual one to consider for an air ambulance.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Matching the ambulance to the patient',
            'paras' => [
                'Kidney, liver and cancer patients returning to Azamgarh are often weak but stable; a stretcher ambulance with oxygen and an attendant suits them. Say so if the patient has a tracheostomy, a drain or a feeding tube, because the crew must be used to handling it.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'A mortuary ambulance to Azamgarh',
            'paras' => [
                'The body travels in a cooled box and reaches Azamgarh in about {hrs:azamgarh}. Where burial or cremation is planned for the same day, ask the Delhi mortuary for its earliest release time and book the van for that hour.',
                'If a death happened after an accident, police papers are needed too; the [[ambulance-service-delhi-to-uttar-pradesh#mortuary|document list for Uttar Pradesh]] explains them.',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Azamgarh ambulance enquiry', 'dest_default' => 'Azamgarh'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Common questions for Azamgarh',
            'items' => [
                ['How far is Azamgarh from Delhi?', '{km:azamgarh} from AIIMS New Delhi. Gurugram\'s Medanta is {pick:azamgarh:medanta} away.'],
                ['Is it expressway all the way?', 'Nearly. The gaps are the crossing of Lucknow\'s outskirts and the final stretch into Azamgarh town.'],
                ['Do you go to Mubarakpur and Jiyanpur?', 'Yes. Each is about {town:azamgarh:Jiyanpur} from AIIMS New Delhi.'],
                ['Can the ambulance go directly to the medical college at Chakrapanpur?', 'Yes. Tell the desk, as the driver would then avoid Azamgarh town.'],
                [
                    'What about Azamgarh to Delhi?',
                    'Use the [[/ambulance/uttar-pradesh/azamgarh-to-delhi-ambulance/|Azamgarh to Delhi ambulance]] page for that direction.',
                ],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/azamgarh/', 'Ambulance service in Azamgarh district'],
                ['/ambulance/uttar-pradesh/azamgarh-to-delhi-ambulance/', 'Azamgarh to Delhi ambulance'],
                ['ambulance-service-delhi-to-mau', 'Delhi to Mau ambulance'],
                ['ambulance-service-delhi-to-jaunpur', 'Delhi to Jaunpur ambulance'],
                ['ambulance-service-delhi-to-ballia', 'Delhi to Ballia ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Is the patient ready to go home to Azamgarh?',
        'text' => 'One call is enough to start: we note the details, look for a vehicle and ring you back with the fare.',
    ],
];
