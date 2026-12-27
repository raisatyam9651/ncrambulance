<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-mau/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Purvanchal Expressway, then NH-128B. Azamgarh airport: no scheduled flights found, 27 Dec 2026.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-mau',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'mau',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Mau',
    'secondary' => ['Delhi to Mau ambulance', 'ambulance Delhi to Ghosi', 'dead body ambulance Delhi to Mau'],
    'title'     => 'Ambulance Service Delhi to Mau | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Mau ambulance (Maunath Bhanjan), with drops in Ghosi, Kopaganj, Madhuban and Muhammadabad Gohna. Oxygen, ALS, ICU, mortuary van. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Mau, Uttar Pradesh',
    'crumb'     => 'Delhi to Mau',
    'dest_name' => 'Mau',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Mau district',
        'lead' => 'Mau, or Maunath Bhanjan, is a short drive off the Purvanchal Expressway: {km:mau} from AIIMS New Delhi in all. We suggest keeping {hrs:mau} for the ambulance journey, halts included.',
        'body' => 'You can reach the booking desk at any hour on {phone}. Send a photo of the discharge summary if you have it; we match the patient to an ambulance from a partner operator and give you the full cost before you agree.',
        'img' => '/assets/img/routes/delhi-to-mau-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Mau, Uttar Pradesh, by Purvanchal Exp. then NH-128B',
        'chips' => ['{km:mau} by road', 'Ghosi and Kopaganj', 'Expressway for most of the way', 'WhatsApp the papers'],
        'wa' => 'Hi, I need an ambulance from Delhi to Mau, Uttar Pradesh',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'then NH-128B'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Mau']],
        'offers' => ['Patient transfer ambulance from Delhi to Mau', 'ICU ambulance from Delhi to Mau', 'Dead body ambulance from Delhi to Mau'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'mau',
            'eyebrow' => 'Route and distance',
            'h2' => 'Reaching Mau by the Purvanchal Expressway',
            'facts_title' => 'Delhi to Mau at a glance',
            'facts' => [
                ['Distance', '{km:mau} from AIIMS New Delhi to Mau city'],
                ['Plan for', '{hrs:mau} with a patient on board (estimate)'],
                ['Road', 'Ganga Expressway, Lucknow, Purvanchal Expressway, then NH-128B'],
                ['Off the expressway', 'About 30 km before Mau'],
                ['Flights', 'Gorakhpur, {air:mau:gop}; Varanasi, {air:mau:vns}'],
            ],
            'paras' => [
                'Around 250 km of this trip are on the Purvanchal Expressway alone, from the edge of Lucknow past Sultanpur and Azamgarh. After the exit there is about half an hour to an hour of two-lane road into Mau.',
                'Inside Mau railway crossings and market traffic are the usual delay. A driver bound for Ghosi or Kopaganj can go round the city.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'mau',
            'eyebrow' => 'Within Mau district',
            'h2' => 'Ghosi, Kopaganj, Madhuban and Muhammadabad Gohna',
            'intro' => 'Mau is a small district, so no town is far from the headquarters. Name the town all the same: people from Muhammadabad Gohna often say Azamgarh, since it was once part of that district.',
            'paras' => [
                'Muhammadabad Gohna is on the Azamgarh side, {townhq:mau:Muhammadabad Gohna} from Mau. Kopaganj is just {townhq:mau:Kopaganj} north of the city and Ghosi beyond it on the Gorakhpur road. Madhuban, near the Ghaghara, is the most distant from AIIMS at {town:mau:Madhuban}.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Mau',
            'h2' => 'Treatment options near Mau',
            'paras' => [
                'Mau has a district hospital and a number of private nursing homes. For higher care the choice is between Azamgarh, Gorakhpur and Varanasi, all within about 125 km.',
            ],
            'list' => [
                'District Hospital, Mau',
                'Government Medical College & Super Facility Hospital, Azamgarh: {care:mau:gmc-azamgarh} from Mau',
                'AIIMS Gorakhpur: {care:mau:aiims-gkp} from Mau',
                'BRD Medical College, Gorakhpur: {care:mau:brd} from Mau',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:mau:ims-bhu} from Mau',
            ],
            'note' => 'No hospital pays us or is partnered with us. Private nursing homes are not listed because we cannot check what each one offers today.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Before you book for Mau',
            'subs' => [
                [
                    'h3' => 'Agree who travels',
                    'paras' => [
                        'One relative beside the patient is ideal; a second can usually sit in front. Everyone else will be more comfortable on a train. Mau is a railway junction, and those going ahead can open the house and be ready with help at the door.',
                    ],
                ],
                [
                    'h3' => 'Medicines at night',
                    'paras' => [
                        'Write down each medicine with its time and keep the strips in one pouch. Insulin and some injections need a cool box, which the ward pharmacy can usually pack if you ask before discharge.',
                    ],
                ],
                [
                    'h3' => 'Weather and closures',
                    'paras' => [
                        'The Tons, which runs through Mau, and the Ghaghara at Madhuban are the ones to watch in the monsoon. In winter, fog on the expressway is the bigger worry, and starting two hours earlier is a cheap insurance.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'The ambulance for a Delhi to Mau journey',
            'paras' => [
                'Begin from what the ward is doing now. Oxygen by mask and tablets: a basic ambulance. Monitor, drip and frequent suction: ALS. Ventilator or drugs to hold up the blood pressure: an ICU ambulance, and only with the consultant\'s written consent to the journey.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Carrying a body home to Mau',
            'paras' => [
                'The mortuary van follows the same expressway and reaches Mau in {hrs:mau}. If burial or cremation is planned for the same day, the time of release from the Delhi hospital is the first thing to ask about.',
                'The [[ambulance-service-delhi-to-uttar-pradesh#mortuary|list of documents]] is short, and the hospital issues most of it.',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Mau ambulance enquiry', 'dest_default' => 'Mau'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Mau: short answers',
            'items' => [
                ['How far is Mau from Delhi?', '{km:mau} from AIIMS New Delhi. From Noida it is {pick:mau:noida}.'],
                ['When will we arrive if we leave at 6 pm?', 'Between about 7 and 10 the next morning, if the road takes {hrs:mau}.'],
                ['Is Ghosi the same distance?', 'Practically yes: {town:mau:Ghosi} from AIIMS New Delhi.'],
                ['Does Azamgarh airport help?', 'It is the closest to Mau, but no scheduled flights were found there in December 2026. Use Gorakhpur or Varanasi.'],
                ['Do you handle Mau to Delhi as well?', 'Yes: [[/ambulance/uttar-pradesh/mau-to-delhi-ambulance/|Mau to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/mau/', 'Ambulance service in Mau district'],
                ['/ambulance/uttar-pradesh/mau-to-delhi-ambulance/', 'Mau to Delhi ambulance'],
                ['ambulance-service-delhi-to-azamgarh', 'Delhi to Azamgarh ambulance'],
                ['ambulance-service-delhi-to-ballia', 'Delhi to Ballia ambulance'],
                ['ambulance-service-delhi-to-ghazipur', 'Delhi to Ghazipur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Ready when the ward is',
        'text' => 'Hospitals rarely discharge on the hour. Keep the desk posted, and the ambulance for Mau can be timed to the paperwork.',
    ],
];
