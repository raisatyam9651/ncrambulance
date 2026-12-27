<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-gorakhpur/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Lucknow, then NH-27. Via the Gorakhpur Link Expressway 850 km. AIIMS Gorakhpur and BRD Medical College
 * on the map (OSM).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-gorakhpur',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'gorakhpur',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Gorakhpur',
    'secondary' => ['Delhi to Gorakhpur ambulance', 'patient transfer Delhi to Gorakhpur', 'dead body ambulance Delhi to Gorakhpur'],
    'title'     => 'Ambulance Service Delhi to Gorakhpur | Call ' . PHONE_NUMBER,
    'meta'      => 'Book an ambulance from Delhi to Gorakhpur: discharge from AIIMS or Safdarjung, transfer to AIIMS Gorakhpur or BRD, oxygen, ICU, mortuary van. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Gorakhpur',
    'crumb'     => 'Delhi to Gorakhpur',
    'dest_name' => 'Gorakhpur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Gorakhpur district',
        'lead' => 'Gorakhpur is where much of Purvanchal goes for hospital care, and a common destination after treatment in Delhi. The journey is {km:gorakhpur} from AIIMS New Delhi. Plan for {hrs:gorakhpur} with a patient lying down.',
        'body' => 'Give us the pickup ward, the Gorakhpur address and the patient\'s oxygen need on {phone}. We then check which partner operator has a suitable ambulance and come back with the crew details and the fare.',
        'img' => '/assets/img/routes/delhi-to-gorakhpur-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Gorakhpur, Uttar Pradesh, by NH-27 via Lucknow, Ayodhya and Basti',
        'chips' => ['{km:gorakhpur} by road', 'AIIMS Gorakhpur', 'BRD Medical College', 'Oxygen on board'],
        'wa' => 'Hi, I need an ambulance from Delhi to Gorakhpur, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'via Lucknow, Ayodhya and Basti'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Gorakhpur']],
        'offers' => ['Patient transfer ambulance from Delhi to Gorakhpur', 'ICU ambulance from Delhi to Gorakhpur', 'Dead body ambulance from Delhi to Gorakhpur'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'gorakhpur',
            'eyebrow' => 'Route and distance',
            'h2' => 'How the ambulance gets from Delhi to Gorakhpur',
            'facts_title' => 'Delhi to Gorakhpur at a glance',
            'facts' => [
                ['Distance', '{km:gorakhpur} from AIIMS New Delhi to Gorakhpur city'],
                ['Plan for', '{hrs:gorakhpur} with a patient on board (estimate)'],
                ['Usual road', 'Expressways to Lucknow, then NH-27 through Ayodhya and Basti'],
                ['Second road', 'Purvanchal Expressway and Gorakhpur Link Expressway, about 850 km'],
                ['Airport', '{air:gorakhpur:gop} from the city, with scheduled flights'],
            ],
            'paras' => [
                'After Lucknow, NH-27 heads east over the Ghaghara at Ayodhya and through Basti and Khalilabad to the Rapti plain. It is four-lane throughout, with markets and local traffic close to the bigger towns.',
                'The Link Expressway, opened in June 2025, joins the Purvanchal Expressway to the south side of Gorakhpur. That way round is roughly 90 km longer from Delhi, but it is access-controlled nearly to the city and useful when NH-27 is blocked or under heavy fog.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'gorakhpur',
            'eyebrow' => 'Within Gorakhpur district',
            'h2' => 'Gorakhpur city, Bansgaon, Gola, Chauri Chaura and Campierganj',
            'intro' => 'The district stretches a long way south to the Ghaghara and north towards Nepal, so the drop point matters. Mention the tehsil and the nearest chowk.',
            'paras' => [
                'Sahjanwa is on NH-27 and is passed on the way in. For Bansgaon, Gola Bazar and Barhalganj the driver may turn south before entering the city. Chauri Chaura is {townhq:gorakhpur:Chauri Chaura} beyond Gorakhpur on the Deoria side.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Gorakhpur',
            'h2' => 'Continuing treatment in Gorakhpur',
            'paras' => [
                'Patients discharged from AIIMS New Delhi are sometimes asked to do their follow-up at AIIMS Gorakhpur. If that is the plan, ask the Delhi doctors to write it on the discharge summary and carry the complete file.',
            ],
            'list' => [
                'AIIMS Gorakhpur, Kunraghat: {care:gorakhpur:aiims-gkp} from the city centre',
                'Baba Raghav Das (BRD) Medical College, Medical College Road: {care:gorakhpur:brd} from the city centre',
                'District Hospital, Gorakhpur',
                'King George\'s Medical University, Lucknow, if a higher centre is needed on the way: {care:gorakhpur:kgmu} from Gorakhpur',
            ],
            'note' => 'The list is for planning only; we do not work for these hospitals. A bed at AIIMS Gorakhpur or BRD has to be confirmed by the hospital, not by the ambulance desk.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Getting ready for the trip to Gorakhpur',
            'subs' => [
                [
                    'h3' => 'Oxygen for the distance',
                    'paras' => [
                        'At 2 litres a minute, {hrs:gorakhpur} uses roughly 1,600 to 1,800 litres; at 5 litres a minute, about 4,000 to 4,500 litres. Tell the desk the flow rate written on the ward chart so that spare cylinders are loaded in Delhi.',
                    ],
                ],
                [
                    'h3' => 'Winter fog and monsoon water',
                    'paras' => [
                        'The plain between Basti and Gorakhpur is among the foggiest parts of the route in late December and January. In August and September the Rapti and the Ghaghara can flood the southern tehsils, and village roads around Gola and Barhalganj may be cut.',
                    ],
                ],
                [
                    'h3' => 'When road is not advised',
                    'paras' => [
                        'Gorakhpur airport is close to both AIIMS Gorakhpur and the city, which makes an air ambulance practical for critical patients. It needs a doctor\'s fitness note and a ground ambulance at each end.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Ambulance choice for Gorakhpur',
            'paras' => [
                'Stroke, spinal and post-surgical patients are the ones most often taken home on this route, and they need a firm stretcher, regular turning and suction kept within reach. For an ICU-to-ICU move, a ventilator or infusion pumps have to be requested by name when booking.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a relative\'s body home to Gorakhpur',
            'paras' => [
                'Allow {hrs:gorakhpur} for the mortuary van, plus the time the Delhi hospital needs to release the body. Families who want cremation on the Rapti at Rajghat can have the van go there directly.',
                'See [[ambulance-service-delhi-to-uttar-pradesh#mortuary|which papers to keep ready]] before the van arrives at the mortuary.',
            ],
        ],
        [
            'type' => 'enquiry',
            'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Gorakhpur ambulance enquiry',
            'dest_default' => 'Gorakhpur',
        ],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Gorakhpur: what families ask',
            'items' => [
                ['What is the distance from Delhi to Gorakhpur by road?', '{km:gorakhpur} from AIIMS New Delhi through Lucknow and Ayodhya.'],
                ['How many hours does it take with a patient?', '{hrs:gorakhpur} is a sensible plan, including short halts. Fog can stretch it by several hours.'],
                [
                    'Does the ambulance use the Gorakhpur Link Expressway?',
                    'Sometimes. It is longer from Delhi than NH-27, so drivers use it mainly when NH-27 is slow, or for drops south of the city.',
                ],
                [
                    'Can you take a patient on to Deoria, Kushinagar or Maharajganj?',
                    'Yes. [[ambulance-service-delhi-to-deoria|Deoria]] and [[ambulance-service-delhi-to-kushinagar|Kushinagar]] have their own pages; for Maharajganj, call the desk.',
                ],
                [
                    'And from Gorakhpur to a hospital in Delhi?',
                    'That is arranged too: [[/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/|Gorakhpur to Delhi ambulance]].',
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
                ['/ambulance/uttar-pradesh/gorakhpur/', 'Ambulance service in Gorakhpur district'],
                ['/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/', 'Gorakhpur to Delhi ambulance'],
                ['ambulance-service-delhi-to-deoria', 'Delhi to Deoria ambulance'],
                ['ambulance-service-delhi-to-kushinagar', 'Delhi to Kushinagar ambulance'],
                ['ambulance-service-delhi-to-basti', 'Delhi to Basti ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Discharge from a Delhi hospital, home in Gorakhpur?',
        'text' => 'Call a day ahead if you can. It gives the desk time to find a vehicle with enough oxygen and, if needed, a nurse.',
    ],
];
