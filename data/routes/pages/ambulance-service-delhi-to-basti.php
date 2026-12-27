<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-basti/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Lucknow, NH-27 through Ayodhya. Maharshi Vashishtha Autonomous State Medical College is in Basti.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-basti',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'basti',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Basti',
    'secondary' => ['Delhi to Basti ambulance', 'ambulance Delhi to Harraiya', 'dead body ambulance Delhi to Basti'],
    'title'     => 'Ambulance Service Delhi to Basti | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance from Delhi to Basti on NH-27, just after Ayodhya: drops in Harraiya, Rudhauli and Bhanpur, with oxygen, ICU or mortuary vans. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Basti',
    'crumb'     => 'Delhi to Basti',
    'dest_name' => 'Basti',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Basti district',
        'lead' => 'Basti sits directly on NH-27 between Ayodhya and Gorakhpur, which makes it one of the simpler Purvanchal journeys. From AIIMS New Delhi it is {km:basti}; plan {hrs:basti} for a patient travelling lying down.',
        'body' => 'Phone or WhatsApp {phone} for a Basti ambulance. We are the booking desk, and the vehicle belongs to a partner operator, whose crew and charges you will know before anyone sets off.',
        'img' => '/assets/img/routes/delhi-to-basti-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Basti, Uttar Pradesh, by NH-27 via Lucknow and Ayodhya',
        'chips' => ['{km:basti} by road', 'On NH-27', 'Harraiya, Rudhauli, Bhanpur', 'Fare agreed first'],
        'wa' => 'Hi, I need an ambulance from Delhi to Basti, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Lucknow and Ayodhya'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Basti']],
        'offers' => ['Patient transfer ambulance from Delhi to Basti', 'ICU ambulance from Delhi to Basti', 'Dead body ambulance from Delhi to Basti'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'basti',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Basti: one highway after Lucknow',
            'facts_title' => 'Delhi to Basti at a glance',
            'facts' => [
                ['Distance', '{km:basti} from AIIMS New Delhi to Basti town'],
                ['Plan for', '{hrs:basti} with a patient on board (estimate)'],
                ['Road', 'Expressways to Lucknow, then about 200 km on NH-27'],
                ['Landmark', 'Ayodhya, a little over an hour before Basti'],
                ['Airports', 'Ayodhya, {air:basti:ayj}; Gorakhpur, {air:basti:gop}'],
            ],
            'paras' => [
                'The road divides neatly in two. Roughly 500 km to Lucknow are expressway. The remaining 200 km are on NH-27 through Barabanki, the Ayodhya bypass and Harraiya, with the Ghaghara bridge at Ayodhya as the only narrow point that matters.',
                'Pilgrim traffic in Ayodhya has grown a great deal. The bypass keeps the ambulance out of the temple area, yet queues build on big festival days, and a driver who knows this will pass Ayodhya at night.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'basti',
            'eyebrow' => 'Within Basti district',
            'h2' => 'Harraiya, Rudhauli, Bhanpur and Kaptanganj',
            'intro' => 'The four tehsils are Basti Sadar, Harraiya, Rudhauli and Bhanpur. Only Harraiya is on the highway from Delhi; the other two lie north of Basti town.',
            'paras' => [
                'A patient going to Harraiya is home {townhq:basti:Harraiya} earlier than one going to Basti. Rudhauli is {townhq:basti:Rudhauli} from the district town on the Siddharthnagar side, and Bhanpur {townhq:basti:Bhanpur}. Kaptanganj here is the block on NH-27, not the town of the same name in Kushinagar.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Basti',
            'h2' => 'Hospitals in Basti and nearby',
            'paras' => [
                'Basti has a government medical college of its own, and three larger centres, Ayodhya, Gorakhpur and Lucknow, are on the same highway. That gives families a fallback if the patient\'s condition changes.',
            ],
            'list' => [
                'Maharshi Vashishtha Autonomous State Medical College, Basti',
                'District Hospital, Basti',
                'AIIMS Gorakhpur: {care:basti:aiims-gkp} from Basti',
                'BRD Medical College, Gorakhpur: {care:basti:brd} from Basti',
                'KGMU, Lucknow: {care:basti:kgmu} from Basti',
            ],
            'note' => 'Use this as a map, not a recommendation; we have no agreement with any hospital on it. Ask about the bed yourself or through the Delhi doctor.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Things to decide before going to Basti',
            'subs' => [
                [
                    'h3' => 'Day or night',
                    'paras' => [
                        'Both work at this distance. A 5 am start reaches Basti in the evening of the same day, which some elderly patients prefer because they are awake for meals and medicines. A 7 pm start arrives next morning.',
                    ],
                ],
                [
                    'h3' => 'Pressure sores and pain',
                    'paras' => [
                        'For a bedridden patient ask the ward to do the dressing just before discharge and to give the pain relief timetable in writing. An air mattress can be requested, though not every vehicle has one.',
                    ],
                ],
                [
                    'h3' => 'Fog around the Ghaghara',
                    'paras' => [
                        'Fog settles over the river near Ayodhya on many January nights, and visibility can drop within minutes. Crews may halt at a dhaba or a toll plaza until it lifts, which is the right decision even if it costs two hours.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Ambulance types for a patient going to Basti',
            'paras' => [
                'A basic ambulance covers most discharges to Basti. Choose a higher level if the patient left the ICU only a few days ago, has had fits, or needed a change of oxygen flow during the final day in hospital.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Last journey home to Basti',
            'paras' => [
                'A body leaving Delhi in the evening is with the family in Basti next morning. If the rites are to be held at Ayodhya on the Saryu, the van can stop there on the way, and there is no need to come back from Basti.',
                'The formalities, including medico-legal cases, are covered in [[ambulance-service-delhi-to-uttar-pradesh#mortuary|our Uttar Pradesh guide]].',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Basti ambulance enquiry', 'dest_default' => 'Basti'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Answers for families in Basti',
            'items' => [
                ['How far is Basti from Delhi by road?', '{km:basti} from AIIMS New Delhi, and {pick:basti:igi} from IGI Airport.'],
                ['How long is the ambulance journey?', 'About {hrs:basti} with halts. The Lucknow to Basti part alone takes around four hours.'],
                [
                    'Does the ambulance pass through Ayodhya?',
                    'It uses the NH-27 bypass around Ayodhya. A stop in the city is possible if you ask for it when booking.',
                ],
                [
                    'Can you drop in Khalilabad or Naugarh?',
                    'Yes. Khalilabad is {km:sant-kabir-nagar} and Naugarh {km:siddharthnagar} from AIIMS New Delhi. Call the desk for either.',
                ],
                ['And a patient who has to come to Delhi?', 'The [[/ambulance/uttar-pradesh/basti-to-delhi-ambulance/|Basti to Delhi ambulance]] page is for that.'],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/basti/', 'Ambulance service in Basti district'],
                ['/ambulance/uttar-pradesh/basti-to-delhi-ambulance/', 'Basti to Delhi ambulance'],
                ['ambulance-service-delhi-to-gorakhpur', 'Delhi to Gorakhpur ambulance'],
                ['ambulance-service-delhi-to-lucknow', 'Delhi to Lucknow ambulance'],
                ['ambulance-service-delhi-to-deoria', 'Delhi to Deoria ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Going back to Basti after treatment?',
        'text' => 'Tell us how the patient sits, eats and breathes today. That is what we need to suggest a vehicle.',
    ],
];
