<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-deoria/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: NH-27 past Gorakhpur, then NH-727A. Maharshi Devraha Baba Autonomous State Medical College stands next
 * to the district hospital.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-deoria',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'deoria',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Deoria',
    'secondary' => ['Delhi to Deoria ambulance', 'ambulance Delhi to Salempur', 'dead body ambulance Delhi to Deoria'],
    'title'     => 'Ambulance Service Delhi to Deoria | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance from Delhi to Deoria and its towns: Salempur, Barhaj, Rudrapur, Bhatpar Rani. Oxygen, ICU, stretcher and dead body transport. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Deoria',
    'crumb'     => 'Delhi to Deoria',
    'dest_name' => 'Deoria',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Deoria district',
        'lead' => 'Deoria lies just past Gorakhpur, {km:deoria} by road from AIIMS New Delhi. With a patient on the stretcher the journey needs {hrs:deoria}, normally one night and part of the next morning.',
        'body' => 'Our desk at {phone} arranges the ambulance for you: we ask about the patient, contact partner operators, and return with a named vehicle type, crew and fare for Deoria. You decide after hearing all three.',
        'img' => '/assets/img/routes/delhi-to-deoria-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Deoria, Uttar Pradesh, by NH-27 then NH-727A from Gorakhpur',
        'chips' => ['{km:deoria} by road', 'Salempur and Barhaj', 'Home or hospital drop', 'Oxygen planned'],
        'wa' => 'Hi, I need an ambulance from Delhi to Deoria, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-27', 'via' => 'then NH-727A from Gorakhpur'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Deoria']],
        'offers' => ['Patient transfer ambulance from Delhi to Deoria', 'ICU ambulance from Delhi to Deoria', 'Dead body ambulance from Delhi to Deoria'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'deoria',
            'eyebrow' => 'Route and distance',
            'h2' => 'The road from Delhi to Deoria',
            'facts_title' => 'Delhi to Deoria at a glance',
            'facts' => [
                ['Distance', '{km:deoria} from AIIMS New Delhi to Deoria town'],
                ['Plan for', '{hrs:deoria} with a patient on board (estimate)'],
                ['Road', 'Lucknow, NH-27 to Gorakhpur, then NH-727A'],
                ['Last leg', 'About 40 km from the Gorakhpur bypass'],
                ['Airport with flights', 'Gorakhpur, {air:deoria:gop} from Deoria'],
            ],
            'paras' => [
                'The first 760 km or so are shared with every Gorakhpur trip. The ambulance then skirts Gorakhpur on the bypass and turns south-east for Deoria, so there is no need to drive through Gorakhpur\'s traffic.',
                'For Barhaj and Rudrapur, in the south-west of the district, a driver may instead come by Barhalganj. Give the exact drop when you book, because the turn has to be made well before Deoria.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'deoria',
            'eyebrow' => 'Within Deoria district',
            'h2' => 'Salempur, Rudrapur, Barhaj and Bhatpar Rani',
            'intro' => 'Deoria has five tehsils: Deoria Sadar, Salempur, Rudrapur, Barhaj and Bhatpar Rani. With the tehsil, village and one landmark, the driver can plan the last stretch without repeated calls.',
            'paras' => [
                'Rudrapur is a little closer to Delhi than Deoria town. Salempur is {townhq:deoria:Salempur} beyond it, and Bhatpar Rani, near the Siwan border in Bihar, is the farthest at {town:deoria:Bhatpar Rani} from AIIMS. Lar, past Salempur, is served as well.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Deoria',
            'h2' => 'If treatment continues in or near Deoria',
            'paras' => [
                'Deoria has had its own government medical college since 2021, built beside the district hospital. For specialities it does not offer, patients go to Gorakhpur, about an hour or more away.',
            ],
            'list' => [
                'Maharshi Devraha Baba Autonomous State Medical College and District Hospital, Deoria',
                'AIIMS Gorakhpur: {care:deoria:aiims-gkp} from Deoria',
                'BRD Medical College, Gorakhpur: {care:deoria:brd} from Deoria',
            ],
            'note' => 'We are not linked to these institutions. If the patient needs dialysis or regular dressing, ask locally where it is available before the move.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Points to settle before leaving for Deoria',
            'subs' => [
                [
                    'h3' => 'Stop at Gorakhpur or go straight home?',
                    'paras' => [
                        'Some families show the patient to a doctor in Gorakhpur on the way and go home afterwards. It is possible, but the ambulance will be waiting, so mention it at the time of booking and get the waiting charge included in the fare.',
                    ],
                ],
                [
                    'h3' => 'What to keep within reach',
                    'paras' => [
                        'Discharge summary, medicines due during the night, the attendant\'s phone charger, drinking water, wipes and a spare sheet. Put the rest of the luggage at the back, away from the oxygen cylinder.',
                    ],
                ],
                [
                    'h3' => 'River country',
                    'paras' => [
                        'The Rapti and the Ghaghara meet near Barhaj, and water can stay on low roads there into September. Call the village in the morning of departure to ask whether the approach road is dry.',
                    ],
                ],
                [
                    'h3' => 'Airports',
                    'paras' => [
                        'Kushinagar airport is about as near as Gorakhpur, but it had no scheduled flights when we checked in December 2026. Relatives flying in should book to Gorakhpur.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Selecting an ambulance for the Deoria trip',
            'paras' => [
                'Age, weight and breathing decide more than the name of the illness. Tell the desk if the patient is heavy, cannot lie flat, or needs more than 4 or 5 litres of oxygen a minute; each of these changes the vehicle or the number of cylinders.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Taking a loved one\'s body home to Deoria',
            'paras' => [
                'The van brings the body to the house in {hrs:deoria}. Many families then go to Barhaj, where the Rapti joins the Ghaghara, for the last rites. Ask for the van to wait and take the body on to the ghat if you need it.',
                'Before the hospital hands over the body, check [[ambulance-service-delhi-to-uttar-pradesh#mortuary|the papers a mortuary van needs]].',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Deoria ambulance enquiry', 'dest_default' => 'Deoria'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Deoria ambulance FAQs',
            'items' => [
                ['What is the distance from Delhi to Deoria?', 'By road {km:deoria} from AIIMS New Delhi, and {pick:deoria:noida} from Noida.'],
                ['How much time should we keep?', '{hrs:deoria}, longer in fog. Leaving Delhi before 6 pm gives a good chance of arriving by late morning.'],
                ['Is Salempur covered?', 'Yes, along with Lar and Bhatpar Rani. Salempur is {town:deoria:Salempur} from AIIMS New Delhi.'],
                [
                    'Our village is on the Siwan side. Which page applies?',
                    'If the house is in Uttar Pradesh, this one. For villages in Bihar, see [[ambulance-service-delhi-to-siwan|Delhi to Siwan ambulance]].',
                ],
                [
                    'Do you bring patients from Deoria to AIIMS Delhi?',
                    'Yes. Read about the [[/ambulance/uttar-pradesh/deoria-to-delhi-ambulance/|Deoria to Delhi ambulance]].',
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
                ['/ambulance/uttar-pradesh/deoria/', 'Ambulance service in Deoria district'],
                ['/ambulance/uttar-pradesh/deoria-to-delhi-ambulance/', 'Deoria to Delhi ambulance'],
                ['ambulance-service-delhi-to-gorakhpur', 'Delhi to Gorakhpur ambulance'],
                ['ambulance-service-delhi-to-kushinagar', 'Delhi to Kushinagar ambulance'],
                ['ambulance-service-delhi-to-ballia', 'Delhi to Ballia ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Bringing a parent home to Deoria?',
        'text' => 'Tell us the discharge date and the tehsil. We will find out which ambulances are free that evening and call you back.',
    ],
];
