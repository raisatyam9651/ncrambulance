<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-ghazipur/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Ganga Expressway, NH-31 through Pratapgarh and Jaunpur. Via the Purvanchal Expressway 870 km. Maharshi
 * Vishwamitra Autonomous State Medical College, Ghazipur.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-ghazipur',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'ghazipur',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Ghazipur',
    'secondary' => ['Delhi to Ghazipur ambulance', 'ambulance Delhi to Zamania', 'dead body ambulance Delhi to Ghazipur'],
    'title'     => 'Ambulance Service Delhi to Ghazipur | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance service Delhi to Ghazipur, UP: patient drops in Saidpur, Mohammadabad, Zamania and Dildarnagar, ICU transfers and mortuary vans. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Ghazipur',
    'crumb'     => 'Delhi to Ghazipur',
    'dest_name' => 'Ghazipur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Ghazipur district',
        'lead' => 'This page is about Ghazipur in eastern Uttar Pradesh, {km:ghazipur} from AIIMS New Delhi, and not the Ghazipur locality in east Delhi. An ambulance with a patient should be given {hrs:ghazipur} for the trip.',
        'body' => 'When you call {phone}, say "Ghazipur district, UP" and the town or village. The desk then checks the patient\'s needs, arranges a partner operator\'s ambulance and gives you the crew details and the fare in advance.',
        'img' => '/assets/img/routes/delhi-to-ghazipur-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Ghazipur, Uttar Pradesh, by NH-31 via Pratapgarh and Jaunpur',
        'chips' => ['{km:ghazipur} by road', 'Both banks of the Ganga', 'Zamania and Dildarnagar', 'ICU on request'],
        'wa' => 'Hi, I need an ambulance from Delhi to Ghazipur, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Pratapgarh and Jaunpur'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Ghazipur']],
        'offers' => ['Patient transfer ambulance from Delhi to Ghazipur', 'ICU ambulance from Delhi to Ghazipur', 'Dead body ambulance from Delhi to Ghazipur'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'ghazipur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Ghazipur: Jaunpur road or Purvanchal Expressway',
            'facts_title' => 'Delhi to Ghazipur at a glance',
            'facts' => [
                ['Distance', '{km:ghazipur} from AIIMS New Delhi to Ghazipur city'],
                ['Plan for', '{hrs:ghazipur} with a patient on board (estimate)'],
                ['Shortest road', 'Ganga Expressway, then NH-31 through Pratapgarh and Jaunpur'],
                ['Expressway option', 'Purvanchal Expressway through Lucknow and Azamgarh; about 870 km'],
                ['Airport', 'Varanasi, {air:ghazipur:vns} from Ghazipur'],
            ],
            'paras' => [
                'On the map the shortest way is across country from the Ganga Expressway, through Pratapgarh and Jaunpur. It includes well over 200 km of ordinary highway, much of it through towns.',
                'The Purvanchal Expressway ends in Ghazipur district and is roughly 25 km longer in all. For a patient in pain, or one on a ventilator, the extra distance is often a fair exchange for a steadier road. Ask the operator which way the driver plans to go.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'ghazipur',
            'eyebrow' => 'Within Ghazipur district',
            'h2' => 'Saidpur, Mohammadabad, Jakhania, Zamania and Dildarnagar',
            'intro' => 'The Ganga runs through the middle of the district. Zamania, Dildarnagar and Gahmar are on the south bank, and everything else in the list is on the north.',
            'paras' => [
                'Saidpur, on the Varanasi road, and Jakhania in the north-west are both nearer to Delhi than Ghazipur city. Mohammadabad is {townhq:ghazipur:Mohammadabad} to the east on the Ballia side. For the south-bank towns the ambulance either crosses the bridge at Ghazipur or comes from the Varanasi and NH-19 direction.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Ghazipur',
            'h2' => 'Hospitals for patients returning to Ghazipur',
            'paras' => [
                'The state medical college in Ghazipur opened in 2021 and works with the district hospital. For neurosurgery, cancer or advanced cardiac care, BHU in Varanasi is where most patients are referred.',
            ],
            'list' => [
                'Maharshi Vishwamitra Autonomous State Medical College, Ghazipur',
                'District Hospital, Ghazipur',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:ghazipur:ims-bhu} from Ghazipur',
                'Government Medical College, Chakrapanpur, Azamgarh: {care:ghazipur:gmc-azamgarh} from Ghazipur',
            ],
            'note' => 'We mention these because families ask; there is no commercial link. Whichever hospital you choose, get a doctor\'s name there before the patient travels.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Advice for the Delhi to Ghazipur journey',
            'subs' => [
                [
                    'h3' => 'Split the journey in your mind',
                    'paras' => [
                        'Think of it as a long, smooth night on the expressway followed by three to five slower hours. Pain relief and feeds should be timed for the second part, when the patient feels the road more.',
                    ],
                ],
                [
                    'h3' => 'South bank addresses',
                    'paras' => [
                        'For Zamania or Dildarnagar, tell the desk at the start. A driver who learns of it only at Ghazipur may have lost an hour. Some families from this side find it easier to meet the ambulance on the main road and lead it in.',
                    ],
                ],
                [
                    'h3' => 'High water',
                    'paras' => [
                        'When the Ganga and the Gomti rise in August or September, low-lying roads near Saidpur and Mohammadabad can be closed. Ask someone at home to look at the road the same day.',
                    ],
                ],
                [
                    'h3' => 'If the patient should fly',
                    'paras' => ['There are no passenger flights to Ghazipur itself. An air ambulance would use Varanasi, with about two hours by road at the end.'],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Ambulances suited to the Ghazipur route',
            'paras' => [
                'Because the last hours are on town roads, a well-secured stretcher and an attendant who stays beside the patient are worth insisting on. Patients with low oxygen, a recent heart attack or an unhealed head injury should travel at ALS or ICU level if they are cleared to travel at all.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'From a Delhi mortuary to Ghazipur',
            'paras' => [
                'Please write "Ghazipur, Uttar Pradesh" on every paper and message, as Ghazipur in east Delhi causes mix-ups. The van can go to the home and then to a ghat on the Ganga, on either bank.',
                'For the certificates and police clearance, see [[ambulance-service-delhi-to-uttar-pradesh#mortuary|what to arrange before the body is released]].',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Ghazipur ambulance enquiry', 'dest_default' => 'Ghazipur'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Ghazipur ambulance: your doubts cleared',
            'items' => [
                ['How far is Ghazipur (UP) from Delhi?', 'It is {km:ghazipur} from AIIMS New Delhi by the shortest road.'],
                [
                    'How long should we expect to travel?',
                    '{hrs:ghazipur} with a patient. The Purvanchal Expressway way round is a little longer in distance but not necessarily in time.',
                ],
                ['Will the ambulance cross to Zamania?', 'Yes. Zamania is {town:ghazipur:Zamania} from AIIMS New Delhi, on the south bank of the Ganga.'],
                [
                    'Can we go on to Buxar?',
                    'Buxar is a short drive across the Ganga in Bihar and has its own page: [[ambulance-service-delhi-to-buxar|Delhi to Buxar ambulance]].',
                ],
                [
                    'Who arranges Ghazipur to Delhi transfers?',
                    'The same desk. See [[/ambulance/uttar-pradesh/ghazipur-to-delhi-ambulance/|Ghazipur to Delhi ambulance]].',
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
                ['/ambulance/uttar-pradesh/ghazipur/', 'Ambulance service in Ghazipur district'],
                ['/ambulance/uttar-pradesh/ghazipur-to-delhi-ambulance/', 'Ghazipur to Delhi ambulance'],
                ['ambulance-service-delhi-to-varanasi', 'Delhi to Varanasi ambulance'],
                ['ambulance-service-delhi-to-ballia', 'Delhi to Ballia ambulance'],
                ['ambulance-service-delhi-to-mau', 'Delhi to Mau ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Ghazipur, north bank or south?',
        'text' => 'Start with that, then the ward and the discharge time. The desk will do the rest of the asking.',
    ],
];
