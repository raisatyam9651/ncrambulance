<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-varanasi/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Ganga Expressway to Prayagraj, NH-19. HBCH and MPMMCC are Tata Memorial Centre units (tmc.gov.in,
 * checked 27 Dec 2026).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-varanasi',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'varanasi',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Varanasi',
    'secondary' => ['Delhi to Varanasi ambulance', 'Delhi to Banaras ambulance', 'dead body ambulance Delhi to Varanasi'],
    'title'     => 'Ambulance Service Delhi to Varanasi | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance from Delhi to Varanasi: transfers to BHU and the Tata cancer hospitals, ICU ambulances, dead body transport to Kashi for last rites. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Varanasi',
    'crumb'     => 'Delhi to Varanasi',
    'dest_name' => 'Varanasi',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Varanasi district',
        'lead' => 'The road from Delhi to Varanasi is now expressway to Prayagraj and highway after it: {km:varanasi} from AIIMS New Delhi, or {hrs:varanasi} with a patient. We arrange that journey for people going home to Banaras, to a ward at BHU, or to the ghats for the last rites.',
        'body' => 'Ring or message {phone} with the ward in Delhi, the address in Varanasi and the condition of the patient. As a booking helpline we find a partner operator\'s ambulance and confirm its type, crew and price with you.',
        'img' => '/assets/img/routes/delhi-to-varanasi-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Varanasi, Uttar Pradesh, by NH-19 after the Ganga Expressway',
        'chips' => ['{km:varanasi} by road', 'BHU transfers', 'Cancer care transfers', 'Mortuary van to Kashi'],
        'wa' => 'Hi, I need an ambulance from Delhi to Varanasi, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-19', 'via' => 'after the Ganga Expressway'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Varanasi']],
        'offers' => ['Patient transfer ambulance from Delhi to Varanasi', 'ICU ambulance from Delhi to Varanasi', 'Dead body ambulance from Delhi to Varanasi'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'varanasi',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Varanasi by road',
            'facts_title' => 'Delhi to Varanasi at a glance',
            'facts' => [
                ['Distance', '{km:varanasi} from AIIMS New Delhi to Varanasi city'],
                ['Plan for', '{hrs:varanasi} with a patient on board (estimate)'],
                ['Road', 'Ganga Expressway to Prayagraj, then NH-19, the Grand Trunk Road'],
                ['Alternative', 'Lucknow and Sultanpur, about 40 km longer'],
                ['Airport', 'Babatpur, {air:varanasi:vns} from the city'],
            ],
            'paras' => [
                'The Ganga Expressway carries the ambulance for about 565 km without a single town to drive through. At Prayagraj it joins the six-lane bypass on NH-19 and stays on that highway to the edge of Varanasi.',
                'The slow part comes last. City traffic from the highway to Lanka, Sigra or Pandeypur can take as long as 60 km of expressway, so an arrival late at night or before 8 in the morning is easier on the patient.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'varanasi',
            'eyebrow' => 'Within Varanasi district',
            'h2' => 'Varanasi city, Ramnagar, Rajatalab and Pindra',
            'intro' => 'Name the locality and the nearest road a van can enter. Many houses in the old city stand on lanes too narrow for any ambulance.',
            'paras' => [
                'Rajatalab is on the highway side and comes {townhq:varanasi:Rajatalab} before the city. Ramnagar is across the Ganga, and Pindra lies north-west near the airport road. For a home in the lanes behind the ghats, plan for the crew to carry the stretcher the last stretch and ask two relatives to meet them at the main road.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Varanasi',
            'h2' => 'Where patients are admitted in Varanasi',
            'paras' => [
                'Varanasi treats patients from eastern Uttar Pradesh, western Bihar and beyond. For people with cancer it is often the reason for the move: two Tata Memorial Centre hospitals here can continue treatment that began in Delhi.',
            ],
            'list' => [
                'Sir Sunderlal Hospital, Institute of Medical Sciences, BHU: {care:varanasi:ims-bhu} from the district centre',
                'Mahamana Pandit Madan Mohan Malaviya Cancer Centre, BHU campus (Tata Memorial Centre)',
                'Homi Bhabha Cancer Hospital, Lahartara (Tata Memorial Centre)',
                'Pandit Deen Dayal Upadhyay District Hospital, Pandeypur',
                'Shiv Prasad Gupta Divisional Hospital, Kabir Chaura',
            ],
            'note' => 'We are independent of all these hospitals. Take the Delhi treatment file, scans and pathology slides along, and get the admission or OPD date confirmed before setting out.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Before the patient leaves for Varanasi',
            'subs' => [
                [
                    'h3' => 'A night on the road',
                    'paras' => [
                        'At {hrs:varanasi}, most families choose to leave Delhi between 4 and 7 in the evening. The expressway is quiet through the night, and the ambulance reaches Varanasi as the city wakes up.',
                    ],
                ],
                [
                    'h3' => 'Crowded weeks',
                    'paras' => [
                        'Dev Deepawali, Mahashivratri and the month of Sawan bring very large crowds and closed roads around the ghats and the Vishwanath temple. In January and February, Magh Mela traffic at Prayagraj also spills on to NH-19.',
                    ],
                ],
                [
                    'h3' => 'Flying instead',
                    'paras' => [
                        'Varanasi airport has regular flights from Delhi. A critical patient can go by air ambulance and be met at Babatpur by a second vehicle; ask the treating doctor whether {hrs:varanasi} by road is acceptable before looking at that option.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'The right vehicle for a patient going to Varanasi',
            'paras' => [
                'Patients on chemotherapy or recovering from major surgery usually manage well lying flat with an attendant beside them. If blood pressure, oxygen level or consciousness has been changing in the last day or two, ask for an ALS or ICU ambulance.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Last rites in Kashi: bringing a body to Varanasi',
            'paras' => [
                'Families from many states bring a relative to Varanasi for cremation at Manikarnika or Harishchandra Ghat. The freezer van can come close to Harishchandra Ghat by road; for Manikarnika the final part is through lanes, on foot. Decide on the ghat before departure so that the driver takes the correct road into the city.',
                'Carry the death certificate or hospital death summary; the cremation ground will ask for it. Other papers are explained under [[ambulance-service-delhi-to-uttar-pradesh#mortuary|taking a body home to Uttar Pradesh]].',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Varanasi ambulance enquiry', 'dest_default' => 'Varanasi'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Questions about the Delhi to Varanasi ambulance',
            'items' => [
                ['What is the road distance from Delhi to Varanasi?', '{km:varanasi} measured from AIIMS New Delhi, and {pick:varanasi:igi} from IGI Airport.'],
                ['How long will the ambulance take?', 'Allow {hrs:varanasi}. The drive inside Varanasi can add more if you arrive in the daytime.'],
                [
                    'Can a body be taken straight to the ghat?',
                    'Yes. Give the name of the ghat when booking. A few family members can travel in the van, subject to its seating.',
                ],
                [
                    'Do you arrange transfers to the Tata cancer hospitals in Varanasi?',
                    'We arrange the ambulance to either of them. The appointment or admission has to come from the hospital itself.',
                ],
                ['Is there a service from Varanasi to Delhi?', 'Yes, see [[/ambulance/uttar-pradesh/varanasi-to-delhi-ambulance/|Varanasi to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/varanasi/', 'Ambulance service in Varanasi district'],
                ['/ambulance/uttar-pradesh/varanasi-to-delhi-ambulance/', 'Varanasi to Delhi ambulance'],
                ['ambulance-service-delhi-to-jaunpur', 'Delhi to Jaunpur ambulance'],
                ['ambulance-service-delhi-to-ghazipur', 'Delhi to Ghazipur ambulance'],
                ['ambulance-service-delhi-to-prayagraj', 'Delhi to Prayagraj ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Need to reach Varanasi by a certain time?',
        'text' => 'Tell the desk when the patient or the family has to be there, and the departure from Delhi will be worked out backwards from it.',
    ],
];
