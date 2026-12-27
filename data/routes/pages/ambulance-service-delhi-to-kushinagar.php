<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-kushinagar/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * HQ Padrauna. Fastest mapped route leaves NH-27 at Basti for NH-328/NH-730 (829 km); via Gorakhpur and Kasia
 * 836 km. Medical college since 2024, District Combined Hospital campus. Kushinagar airport: no scheduled
 * flights confirmed, 27 Dec 2026.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-kushinagar',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'kushinagar',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Kushinagar',
    'secondary' => ['Delhi to Kushinagar ambulance', 'ambulance Delhi to Padrauna', 'dead body ambulance Delhi to Kushinagar'],
    'title'     => 'Ambulance Service Delhi to Kushinagar | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Kushinagar ambulance for Padrauna, Kasia, Hata, Khadda and Tamkuhi Raj: patient transfer with oxygen, ICU and dead body vans, 24/7. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Kushinagar (Padrauna)',
    'crumb'     => 'Delhi to Kushinagar',
    'dest_name' => 'Kushinagar',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Kushinagar district',
        'lead' => 'Kushinagar is the last district of Uttar Pradesh on the road to north Bihar. Padrauna, its headquarters, is {km:kushinagar} from AIIMS New Delhi, so set aside {hrs:kushinagar} for an ambulance journey with a patient.',
        'body' => 'People say "Kushinagar" for the district, for Kasia and for the temple town, so begin your call to {phone} with the exact place. The desk then arranges an ambulance from a partner operator and shares the crew, vehicle and fare for your approval.',
        'img' => '/assets/img/routes/delhi-to-kushinagar-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Padrauna, Uttar Pradesh, by NH-27 and NH-730 via Basti',
        'chips' => ['Padrauna {km:kushinagar}', 'Kasia, Hata, Khadda', 'Patient or mortuary van', '24/7 helpline'],
        'wa' => 'Hi, I need an ambulance from Delhi to Kushinagar, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'and NH-730 via Basti'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Padrauna']],
        'offers' => ['Patient transfer ambulance from Delhi to Kushinagar', 'ICU ambulance from Delhi to Kushinagar', 'Dead body ambulance from Delhi to Kushinagar'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'kushinagar',
            'eyebrow' => 'Route and distance',
            'h2' => 'Two ways to reach Padrauna from Delhi',
            'facts_title' => 'Delhi to Kushinagar at a glance',
            'facts' => [
                ['Distance', '{km:kushinagar} from AIIMS New Delhi to Padrauna'],
                ['Plan for', '{hrs:kushinagar} with a patient on board (estimate)'],
                ['Shortest road', 'NH-27 to Basti, then NH-328 and NH-730 through Maharajganj district'],
                ['Through Gorakhpur', 'NH-27 to Kasia, then north to Padrauna; about 10 km longer'],
                ['Airport with flights', 'Gorakhpur, {air:kushinagar:gop} from Padrauna'],
            ],
            'paras' => [
                'Up to Basti there is only one sensible road: expressways to Lucknow and NH-27 from there. After Basti the map offers a choice. The northern road misses Gorakhpur altogether, while NH-27 goes past Gorakhpur to Hata and Kasia on a wider carriageway.',
                'The two differ by only a few kilometres. For Hata, Kasia or Tamkuhi Raj the driver should simply stay on NH-27. For a sick patient going to Padrauna, many drivers would also pick NH-27 for its four lanes and its hospitals at Gorakhpur.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'kushinagar',
            'eyebrow' => 'Within Kushinagar district',
            'h2' => 'Padrauna, Kasia, Hata, Khadda and Tamkuhi Raj',
            'intro' => 'Check the name twice: Kasia is the town beside the Mahaparinirvana temple, and Padrauna, where the district offices are, is {townhq:kushinagar:Kasia} north of it.',
            'paras' => [
                'Hata comes first on NH-27, then Kasia, then Tamkuhi Raj close to the Bihar border. Khadda is on its own in the north, near the Gandak and the Nepal side, and is reached through Padrauna or from Maharajganj. Kaptanganj, west of Padrauna, is also covered.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Kushinagar',
            'h2' => 'Where a patient can be seen in Kushinagar',
            'paras' => [
                'An Autonomous State Medical College was opened in the district in 2024, linked with the district hospital near Padrauna. It is new, so ask which departments are running before you rely on it for specialist care.',
            ],
            'list' => [
                'District Combined Hospital and Autonomous State Medical College, Kushinagar',
                'BRD Medical College, Gorakhpur: {care:kushinagar:brd} from Padrauna',
                'AIIMS Gorakhpur: {care:kushinagar:aiims-gkp} from Padrauna',
            ],
            'note' => 'Our role ends at the transport. None of these hospitals has asked us to list it, and admission is entirely their decision.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'A practical plan for the Kushinagar trip',
            'subs' => [
                [
                    'h3' => 'Set out before the evening rush',
                    'paras' => [
                        'Leaving Delhi by 4 pm clears Ghaziabad and Hapur before the worst traffic. The patient is then on the expressway by nightfall and on NH-27 at dawn, when the last part is easiest to drive.',
                    ],
                ],
                [
                    'h3' => 'Kasia, Padrauna or the village?',
                    'paras' => [
                        'If you will only be sure of the drop later, book for Padrauna and tell the desk that it may change. Khadda and the Gandak villages add up to an hour and a half, and that affects both the fare and the oxygen.',
                    ],
                ],
                [
                    'h3' => 'The local airport',
                    'paras' => [
                        'Kushinagar International Airport is {air:kushinagar:kbk} from Padrauna. We could not find any scheduled flight there in December 2026, so relatives should look at Gorakhpur. Whether a medical charter can land at Kushinagar is a question for the air ambulance operator.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which level of care for Kushinagar?',
            'paras' => [
                'Paralysis, fracture and post-operative patients usually go in a stretcher ambulance with an attendant. Ask for a nurse as well if injections or suction fall due at night, because there will be {hrs:kushinagar} between the Delhi ward and home.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Dead body transport to Kushinagar',
            'paras' => [
                'Please give both the village and the police station area when booking a mortuary van to Kushinagar; many villages here share a name. The van can stop at the house and continue to a ghat on the Gandak or to the burial ground.',
                'What the hospital and the police must provide is listed on our [[ambulance-service-delhi-to-uttar-pradesh#mortuary|page for Uttar Pradesh]].',
            ],
        ],
        [
            'type' => 'enquiry',
            'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Kushinagar ambulance enquiry',
            'dest_default' => 'Padrauna (Kushinagar)',
        ],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Kushinagar: frequent questions',
            'items' => [
                [
                    'How far is Padrauna from Delhi?',
                    'Padrauna is {km:kushinagar} from AIIMS New Delhi. Kasia is {town:kushinagar:Kasia} and Hata {town:kushinagar:Hata}.',
                ],
                [
                    'Which road will the ambulance take?',
                    'NH-27 to Basti in every case. After that the driver chooses between Gorakhpur and the northern NH-730 road, depending on the drop and the traffic.',
                ],
                ['Can you go up to Khadda?', 'Yes. Khadda is {townhq:kushinagar:Khadda} from Padrauna; check the village road in the monsoon.'],
                [
                    'Is there a flight from Delhi to Kushinagar?',
                    'We found none operating on a schedule in December 2026. Gorakhpur is the nearest airport with regular flights.',
                ],
                ['How do I book from Padrauna to Delhi?', 'See the [[/ambulance/uttar-pradesh/kushinagar-to-delhi-ambulance/|Kushinagar to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/kushinagar/', 'Ambulance service in Kushinagar district'],
                ['/ambulance/uttar-pradesh/kushinagar-to-delhi-ambulance/', 'Kushinagar to Delhi ambulance'],
                ['ambulance-service-delhi-to-gorakhpur', 'Delhi to Gorakhpur ambulance'],
                ['ambulance-service-delhi-to-deoria', 'Delhi to Deoria ambulance'],
                ['ambulance-service-delhi-to-gopalganj', 'Delhi to Gopalganj ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Is it Padrauna, Kasia or a village near them?',
        'text' => 'Whichever it is, tell the desk once and the driver will get the same address, with your phone number for the last few turns.',
    ],
];
