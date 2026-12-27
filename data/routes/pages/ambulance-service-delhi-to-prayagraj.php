<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-prayagraj/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: the Ganga Expressway runs from Meerut to Prayagraj (opened 29 Apr 2026). Via Agra and NH-19 687 km.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-prayagraj',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'prayagraj',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => ['ambulance-service-delhi-to-allahabad'],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Prayagraj',
    'secondary' => ['Delhi to Prayagraj ambulance', 'Delhi to Allahabad ambulance', 'dead body ambulance Delhi to Prayagraj'],
    'title'     => 'Ambulance Service Delhi to Prayagraj | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Prayagraj (Allahabad) ambulance on the Ganga Expressway: stretcher and oxygen transfers, ICU ambulances and mortuary vans. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Prayagraj',
    'crumb'     => 'Delhi to Prayagraj',
    'dest_name' => 'Prayagraj',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Prayagraj district',
        'lead' => 'The Ganga Expressway ends at Prayagraj, and no other district on it gains more from the new road. From AIIMS New Delhi the city is {km:prayagraj} away, which means {hrs:prayagraj} for an ambulance with a patient.',
        'body' => 'We are a helpline, not a hospital fleet: call {phone}, describe the patient and the two addresses, and the desk will line up a partner ambulance for Prayagraj with the price agreed beforehand.',
        'img' => '/assets/img/routes/delhi-to-prayagraj-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Prayagraj, Uttar Pradesh, by Ganga Exp. Meerut side to Prayagraj',
        'chips' => ['{km:prayagraj} by road', 'Expressway to the city', 'Trans-Ganga and Trans-Yamuna drops', 'Mortuary van'],
        'wa' => 'Hi, I need an ambulance from Delhi to Prayagraj, Uttar Pradesh',
    ],
    'map' => ['road' => 'Ganga Exp.', 'via' => 'Meerut side to Prayagraj'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Prayagraj']],
        'offers' => ['Patient transfer ambulance from Delhi to Prayagraj', 'ICU ambulance from Delhi to Prayagraj', 'Dead body ambulance from Delhi to Prayagraj'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'prayagraj',
            'eyebrow' => 'Route and distance',
            'h2' => 'The Ganga Expressway to Prayagraj',
            'facts_title' => 'Delhi to Prayagraj at a glance',
            'facts' => [
                ['Distance', '{km:prayagraj} from AIIMS New Delhi to Prayagraj city'],
                ['Plan for', '{hrs:prayagraj} with a patient on board (estimate)'],
                ['Road', 'Delhi–Meerut Expressway, NH-9 past Hapur, then the Ganga Expressway to its last exit'],
                ['Older road', 'Agra, Kanpur and NH-19, about 690 km'],
                ['Airport', 'Bamrauli, {air:prayagraj:ixd} from the city'],
            ],
            'paras' => [
                'Opened on 29 April 2026, the expressway starts near Meerut and finishes on the north bank of the Ganga outside Prayagraj. In distance it saves little over the Kanpur road. What the patient notices is the ride: no level crossings, few speed breakers and no towns for over 550 km.',
                'Fuel, toilets and food stops are more widely spaced on a new expressway than on NH-19. Families should carry water, a meal and the patient\'s feeds instead of counting on finding them on the way.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'prayagraj',
            'eyebrow' => 'Within Prayagraj district',
            'h2' => 'Soraon, Phulpur, Handia, Meja, Koraon and Shankargarh',
            'intro' => 'Two rivers divide the district into three parts, and the bridges decide the route. Tell us whether the house is in the city, across the Ganga or across the Yamuna.',
            'paras' => [
                'Soraon, Phulpur and Handia are on the Ganga\'s north side; Soraon is reached before the city itself. Meja, Koraon and Shankargarh are south of the Yamuna. Koraon, at {town:prayagraj:Koraon} from AIIMS, is the farthest of these towns, and the road there is narrower.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Prayagraj',
            'h2' => 'Hospitals in Prayagraj',
            'paras' => [
                'The government medical college, Motilal Nehru Medical College, runs the main referral hospital. Patients from Kaushambi, Pratapgarh and Fatehpur are also brought to the city.',
            ],
            'list' => [
                'Swaroop Rani Nehru (SRN) Hospital, Motilal Nehru Medical College: {care:prayagraj:srn} from the city centre',
                'Kamala Nehru Memorial Hospital, known for cancer care',
                'Tej Bahadur Sapru (Beli) Hospital',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:prayagraj:ims-bhu} from Prayagraj',
            ],
            'note' => 'Named for orientation; none of them is connected with our service. Phone the ward or the admission counter before the patient leaves Delhi.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'What to plan for on the way to Prayagraj',
            'subs' => [
                [
                    'h3' => 'Choosing the hour',
                    'paras' => [
                        '{hrs:prayagraj} suits either an early start or an overnight run. With a 6 am departure the ambulance should arrive before dark, which helps if the last part is a village road beyond Meja or Koraon.',
                    ],
                ],
                [
                    'h3' => 'Magh Mela and bathing days',
                    'paras' => [
                        'From Makar Sankranti in mid-January to Mahashivratri, pilgrims fill the city, and on the main bathing days vehicles are held back or diverted at the approaches. Keep the discharge papers in the front cabin to show at barriers.',
                    ],
                ],
                [
                    'h3' => 'Going by air',
                    'paras' => [
                        'Prayagraj airport has a limited number of flights. For an air ambulance the runway at Bamrauli is {air:prayagraj:ixd} from the centre, and Varanasi is the next choice at {air:prayagraj:vns}.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance to send to Prayagraj',
            'paras' => [
                'For orthopaedic and cardiac patients going home in a stable state, basic life support is the normal choice, and the smoother new road helps with pain. If the doctor wants the heart rhythm watched on the way, ask for ALS.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Taking a body to Prayagraj',
            'paras' => [
                'Some families are bringing a relative home; others come to Prayagraj because they want the rites near the Sangam. The van can go to the house first and then to Rasulabad Ghat or another cremation ground. Mention both stops while booking, as waiting time affects the fare.',
                'Document details: [[ambulance-service-delhi-to-uttar-pradesh#mortuary|dead body ambulance to Uttar Pradesh]].',
            ],
        ],
        [
            'type' => 'enquiry',
            'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Prayagraj ambulance enquiry',
            'dest_default' => 'Prayagraj',
        ],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Prayagraj ambulance questions',
            'items' => [
                [
                    'How far is Prayagraj from Delhi on the Ganga Expressway?',
                    '{km:prayagraj} from AIIMS New Delhi, and {pick:prayagraj:anand-vihar} from Anand Vihar.',
                ],
                ['Is Allahabad a different booking?', 'No. Prayagraj is the present name of Allahabad; use either name when you call.'],
                ['What time should we leave Delhi?', 'Count back {hrs:prayagraj} from when you want to arrive. For village drops, plan to arrive in daylight.'],
                [
                    'Will the Magh Mela stop the ambulance?',
                    'It can slow it down on bathing days. Check the dates with the desk, who will ask the operator about diversions.',
                ],
                [
                    'Can you bring a patient from Prayagraj to Delhi?',
                    'Yes. Details are on the [[/ambulance/uttar-pradesh/prayagraj-to-delhi-ambulance/|Prayagraj to Delhi ambulance]] page.',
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
                ['/ambulance/uttar-pradesh/prayagraj/', 'Ambulance service in Prayagraj district'],
                ['/ambulance/uttar-pradesh/prayagraj-to-delhi-ambulance/', 'Prayagraj to Delhi ambulance'],
                ['ambulance-service-delhi-to-varanasi', 'Delhi to Varanasi ambulance'],
                ['ambulance-service-delhi-to-jaunpur', 'Delhi to Jaunpur ambulance'],
                ['ambulance-service-delhi-to-lucknow', 'Delhi to Lucknow ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Taking someone home to Prayagraj?',
        'text' => 'Share the pickup hospital and the tehsil. You will get the vehicle options and a fare to consider, with no obligation to book.',
    ],
];
