<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-ara/  (Bhojpur district, HQ Arrah)
 * Named Ara, as on the existing /ambulance/bihar/ara-to-delhi-ambulance/ page; "arrah" and "bhojpur" redirect here.
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Veer Kunwar Singh Setu open since June 2017.
 * Bhojpur government medical college is under construction (Aug 2026 state list), so referrals go to Patna.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-ara',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'bhojpur',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-arrah', 'ambulance-service-delhi-to-bhojpur'],
    'status'    => 'published',
    'published_on' => '2026-12-28',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Ara',
    'secondary' => ['Delhi to Arrah ambulance', 'Delhi to Bhojpur ambulance', 'dead body ambulance Delhi to Ara', 'ICU ambulance Delhi to Arrah'],
    'title'     => 'Ambulance Service Delhi to Ara | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Ara (Arrah) ambulance for Bhojpur district, about 950 km via Buxar: patient transfer, ICU, ventilator and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Ara (Arrah), Bhojpur',
    'crumb'     => 'Delhi to Ara',
    'dest_name' => 'Ara',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Ara and Bhojpur district',
        'lead'    => 'Ara is the first large town on the road from Buxar to Patna, about {km:bhojpur} from AIIMS New Delhi. Plan for {hrs:bhojpur} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Ara, Jagdishpur, Piro and the villages of Bhojpur district.',
        'body'    => 'Give the desk the Delhi pickup, the destination in Bhojpur and the patient\'s present condition on {phone}, by call or WhatsApp. A partner operator supplies the ambulance; the vehicle, crew and fare are settled with you first.',
        'img'     => '/assets/img/routes/delhi-to-ara-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Ara in Bhojpur district through Lucknow, Ghazipur and Buxar',
        'chips'   => ['{km:bhojpur} from AIIMS Delhi', 'Plan for {hrs:bhojpur}', 'Ara, Jagdishpur, Piro', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Ara (Bhojpur)',
    ],
    'map' => ['road' => 'NH-922', 'via' => 'via Ghazipur, Buxar and Dumraon'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Arrah'], ['AdministrativeArea', 'Bhojpur district']],
        'offers' => ['Patient transfer ambulance from Delhi to Ara', 'ICU ambulance from Delhi to Ara', 'Ventilator ambulance from Delhi to Ara', 'Dead body ambulance from Delhi to Ara'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'bhojpur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Ara by road',
            'facts_title' => 'Delhi to Ara at a glance',
            'facts' => [
                ['Distance', '{km:bhojpur} from AIIMS New Delhi to Ara town'],
                ['Plan for', '{hrs:bhojpur} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut, Ganga and Purvanchal Expressways, then NH-922 from Buxar'],
                ['Enters Bihar', 'At Buxar, then east on NH-922 through Dumraon'],
                ['Compared with Patna', 'Ara comes roughly 60 km earlier on the same road'],
            ],
            'paras' => [
                'An ambulance to Ara follows the Patna route almost all the way. It runs on the Delhi–Meerut, Ganga and Purvanchal Expressways across Uttar Pradesh, crosses the Ganga into Bihar at Buxar, and then follows NH-922 east through Dumraon to Ara. Because Ara lies before the Sone river and Patna, the patient is home without the city traffic that slows the last hour of a Patna trip.',
                'If the expressways are shut by fog or an accident, the alternative is NH-19 through Varanasi to Mohania, then NH-319 north to Ara. The desk and the driver decide on the day which way is quicker.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'bhojpur',
            'eyebrow' => 'Within Bhojpur district',
            'h2' => 'Distances to Jagdishpur, Piro and the rest of Bhojpur',
            'intro' => 'Bhojpur has three subdivisions: Ara (Arrah) Sadar, Jagdishpur and Piro. Whether the patient is going to a mohalla in Ara or a village near the Sone, the phone number of someone at the house helps the driver on the final stretch.',
            'paras' => [
                'Jagdishpur lies about {townhq:bhojpur:Jagdishpur} from Ara and Piro about {townhq:bhojpur:Piro}, both to the south and south-west of the town, so for these the ambulance leaves NH-922 before it reaches Ara.',
                'The Diara villages along the Ganga in the north of the district, in blocks such as Barhara and Shahpur, can be hard to reach after the monsoon. Check with the family at home whether a four-wheeler can get to the door.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Bhojpur',
            'h2' => 'Hospitals for patients going to Ara',
            'paras' => [
                'Most patients going to Ara are going home. For continued treatment, the district hospital is the Sadar Hospital in Ara, and a government medical college for Bhojpur is still being built, so patients who need specialist care usually go on to Patna.',
            ],
            'list' => [
                'Sadar Hospital, Ara (district hospital)',
                'AIIMS Patna, Phulwari Sharif: about {care:bhojpur:aiims-patna} from Ara',
                'Patna Medical College & Hospital (PMCH): about {care:bhojpur:pmch} from Ara',
                'IMS-BHU, Varanasi, for families who already have treatment there: about {care:bhojpur:ims-bhu} from Ara',
            ],
            'note' => 'Listed for orientation only; we are not affiliated with any hospital. Confirm the admission with the hospital before the ambulance leaves Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Ara',
            'subs' => [
                ['h3' => 'Departure time', 'paras' => [
                    'At {hrs:bhojpur}, an evening departure from Delhi brings the ambulance to Ara around midday or early afternoon the next day. Tell the desk if someone has to receive the patient at a particular time, such as a doctor visiting the house.',
                ]],
                ['h3' => 'Crossing the rivers', 'paras' => [
                    'Ara sits between the Ganga to the north and the Sone to the east. The Veer Kunwar Singh Setu, open since 2017, links Ara with Chhapra across the Ganga, which helps families with relatives in Saran. The Sone bridge at Koilwar is on the road to Patna if the patient is later referred there.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'There is no airport in Bhojpur. For a patient too unwell for the road, an air ambulance can fly to Patna, about {air:bhojpur:pat} from Ara, and a road ambulance completes the journey.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Ara',
            'paras' => [
                'Ara is a long night on the road from Delhi. Patients going home after an operation or a fracture usually travel lying down in a patient transfer ambulance with oxygen; a patient with breathing difficulty or recent heart trouble should go in an ALS or ICU ambulance, as the treating doctor advises.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Bhojpur',
            'paras' => [
                'A mortuary ambulance with a freezer box takes about {hrs:bhojpur} to Ara. Families often want the last rites the same day or the next morning, so the desk plans the departure from the time the hospital or mortuary releases the body. Tell the driver whether to go to the house or straight to the cremation ghat.',
                'The documents to carry with the body are listed on the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Ara ambulance enquiry',
            'dest_default' => 'Arrah (Bhojpur)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Ara ambulance: questions families ask',
            'items' => [
                ['How far is Ara from Delhi by road?',
                 'About {km:bhojpur} from AIIMS New Delhi on the expressway route through Buxar. From Anand Vihar in east Delhi it is about {pick:bhojpur:anand-vihar}, and from Medanta in Gurugram about {pick:bhojpur:medanta}.'],
                ['How many hours does the ambulance take?',
                 'Plan for {hrs:bhojpur} with a patient on board, including short stops. Winter fog on the expressways can add a few hours.'],
                ['Is Ara the same as Arrah?',
                 'Yes. Ara and Arrah are two spellings of the same town, the headquarters of Bhojpur district.'],
                ['Can the ambulance go to Jagdishpur or Piro directly?',
                 'Yes. Jagdishpur is about {town:bhojpur:Jagdishpur} and Piro about {town:bhojpur:Piro} from AIIMS New Delhi. Give the village and a landmark when you book.'],
                ['Do you arrange ambulances from Ara to Delhi as well?',
                 'Yes; see the [[/ambulance/bihar/ara-to-delhi-ambulance/|Ara to Delhi ambulance]] page for patients coming to Delhi for treatment.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/bhojpur/', 'Ambulance service in Bhojpur district'],
                ['/ambulance/bihar/ara-to-delhi-ambulance/', 'Ara to Delhi ambulance'],
                ['ambulance-service-delhi-to-buxar', 'Delhi to Buxar ambulance'],
                ['ambulance-service-delhi-to-patna', 'Delhi to Patna ambulance'],
                ['ambulance-service-delhi-to-chhapra', 'Delhi to Chhapra (Saran) ambulance'],
                ['ambulance-service-delhi-to-sasaram', 'Delhi to Sasaram (Rohtas) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Ara?',
        'text' => 'Call when the discharge date is fixed, and the desk will plan the ambulance, the crew and the departure time around it.',
    ],
];
