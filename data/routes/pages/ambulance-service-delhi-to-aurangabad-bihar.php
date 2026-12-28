<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-aurangabad-bihar/  (Aurangabad district, Bihar, not Maharashtra)
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): Ganga Expressway to Prayagraj, then NH-19 all the way. Daudnagar (second subdivision)
 * is reached via Dehri-on-Sone and Nasriganj, shorter than going through Aurangabad (958 vs 948 + 37 km).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-aurangabad-bihar',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'aurangabad',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-29',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Aurangabad Bihar',
    'secondary' => ['Delhi to Aurangabad Bihar ambulance', 'Delhi to Daudnagar ambulance', 'dead body ambulance Delhi to Aurangabad Bihar'],
    'title'     => 'Ambulance Service Delhi to Aurangabad | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Aurangabad (Bihar) ambulance on NH-19, about 950 km: patient transfer, ICU and dead body ambulances to Aurangabad, Daudnagar and Deo. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Aurangabad, Bihar',
    'crumb'     => 'Delhi to Aurangabad (Bihar)',
    'dest_name' => 'Aurangabad',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Aurangabad district, Bihar',
        'lead'    => 'Aurangabad in Bihar sits on NH-19, the Grand Trunk Road, about {km:aurangabad} from AIIMS New Delhi. Plan for {hrs:aurangabad} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Aurangabad town, Daudnagar, Deo and the villages of the district.',
        'body'    => 'This page is for Aurangabad in Bihar\'s Magadh division, not the city in Maharashtra. To book, give the desk on {phone} the Delhi pickup, the address in the district and how the patient is; a partner operator\'s ambulance makes the trip once the vehicle and fare are agreed.',
        'img'     => '/assets/img/routes/delhi-to-aurangabad-bihar-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Aurangabad in Bihar through Prayagraj, Varanasi and Sasaram',
        'chips'   => ['{km:aurangabad} from AIIMS Delhi', 'Plan for {hrs:aurangabad}', 'Aurangabad, Daudnagar, Deo', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Aurangabad, Bihar',
    ],
    'map' => ['road' => 'NH-19', 'via' => 'via Prayagraj, Varanasi and Sasaram'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Aurangabad, Bihar'], ['AdministrativeArea', 'Aurangabad district, Bihar']],
        'offers' => ['Patient transfer ambulance from Delhi to Aurangabad, Bihar', 'ICU ambulance from Delhi to Aurangabad, Bihar', 'Dead body ambulance from Delhi to Aurangabad, Bihar'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'aurangabad',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Aurangabad (Bihar) by road',
            'facts_title' => 'Delhi to Aurangabad at a glance',
            'facts' => [
                ['Distance', '{km:aurangabad} from AIIMS New Delhi to Aurangabad town'],
                ['Plan for', '{hrs:aurangabad} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut and Ganga Expressways to Prayagraj, then NH-19 the rest of the way'],
                ['Enters Bihar', 'At Karmnasa, then through Mohania, Sasaram and Dehri-on-Sone'],
                ['Crosses the Sone', 'On NH-19, just after Dehri-on-Sone'],
            ],
            'paras' => [
                'Aurangabad is the simplest of the south Bihar trips. After the Ganga Expressway reaches Prayagraj, the ambulance stays on NH-19 through Varanasi into Bihar at Karmnasa, passes Mohania, Sasaram and Dehri-on-Sone, crosses the Sone and reaches Aurangabad without leaving the highway.',
                'NH-19 is a busy freight route, so the driver keeps a steady pace rather than a fast one; the Varanasi stretch and the state border at Karmnasa are where time is most often lost.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'aurangabad',
            'eyebrow' => 'Within Aurangabad district',
            'h2' => 'Aurangabad town, Daudnagar and the blocks',
            'intro' => 'Aurangabad has two subdivisions, Aurangabad Sadar and Daudnagar. Block towns such as Obra, Rafiganj, Nabinagar and Deo are reached from the town or from NH-19.',
            'paras' => [
                'Daudnagar is about {townhq:aurangabad:Daudnagar} north of Aurangabad, on the Sone. For it, the ambulance can leave NH-19 at Dehri-on-Sone and cross the river at Nasriganj instead of going through Aurangabad, which is shorter.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Aurangabad',
            'h2' => 'Hospitals for patients going to Aurangabad',
            'paras' => [
                'The Sadar Hospital in Aurangabad is the district hospital. For specialist care, ANMMCH in Gaya is the nearest government medical college, about {care:aurangabad:anmmch} away; Patna and Varanasi are both further.',
            ],
            'list' => [
                'Sadar Hospital, Aurangabad (district hospital)',
                'ANMMCH, Gaya: about {care:aurangabad:anmmch} from Aurangabad',
                'AIIMS Patna, Phulwari Sharif: about {care:aurangabad:aiims-patna} from Aurangabad',
                'IMS-BHU (Sir Sunderlal Hospital), Varanasi: about {care:aurangabad:ims-bhu} from Aurangabad',
            ],
            'note' => 'We name these hospitals for planning only; there is no partnership with any of them. Please confirm the admission yourself.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Aurangabad',
            'subs' => [
                ['h3' => 'Chhath at Deo', 'paras' => [
                    'The sun temple at Deo draws very large crowds at Chhath, in October or November, and the roads around it are slow for several days. If the patient is going to Deo or a nearby village then, tell the desk early.',
                ]],
                ['h3' => 'Departure time', 'paras' => [
                    'At {hrs:aurangabad}, an evening departure from Delhi usually reaches Aurangabad by late morning or midday.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gaya airport is about {air:aurangabad:gay} from Aurangabad and has flights from Delhi; Varanasi airport is about {air:aurangabad:vns}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Aurangabad',
            'paras' => [
                'Almost all of this trip is on expressway and national highway, so the ride is steadier than on village roads. A patient on oxygen still needs enough cylinders for {hrs:aurangabad}, and anyone who needed ICU care recently should travel with the level of monitoring the treating doctor advises.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Aurangabad',
            'paras' => [
                'With the body in a freezer box, the ambulance reaches Aurangabad in about {hrs:aurangabad}. If the cremation will be at a place other than the family home, give that address when booking so the driver goes straight there.',
                '[[ambulance-service-delhi-to-bihar#mortuary|Documents to take along]] are listed on the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Aurangabad (Bihar) ambulance enquiry',
            'dest_default' => 'Aurangabad',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Aurangabad (Bihar) ambulance: questions families ask',
            'items' => [
                ['Is this the Aurangabad in Bihar?',
                 'Yes. This page covers Aurangabad district in Bihar, on NH-19 east of Dehri-on-Sone. For Aurangabad in Maharashtra, call the desk on {phone}.'],
                ['How far is Aurangabad, Bihar from Delhi?',
                 'About {km:aurangabad} from AIIMS New Delhi, about {pick:aurangabad:igi} from IGI Airport and about {pick:aurangabad:medanta} from Medanta in Gurugram.'],
                ['How long will the journey take?',
                 'Plan for {hrs:aurangabad} with a patient on board, short stops included. Truck traffic on NH-19 and winter fog are the usual causes of delay.'],
                ['Can you go to Daudnagar?',
                 'Yes. Daudnagar is about {town:aurangabad:Daudnagar} from AIIMS New Delhi.'],
                ['Is an ambulance from Aurangabad to Delhi available?',
                 'Yes, on the [[/ambulance/bihar/aurangabad-to-delhi-ambulance/|Aurangabad to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/aurangabad/', 'Ambulance service in Aurangabad district, Bihar'],
                ['/ambulance/bihar/aurangabad-to-delhi-ambulance/', 'Aurangabad to Delhi ambulance'],
                ['ambulance-service-delhi-to-gaya', 'Delhi to Gaya ambulance'],
                ['ambulance-service-delhi-to-sasaram', 'Delhi to Sasaram (Rohtas) ambulance'],
                ['ambulance-service-delhi-to-arwal', 'Delhi to Arwal ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Aurangabad?',
        'text' => 'Tell the desk when the hospital plans to discharge; it will arrange a matching ambulance and a sensible departure time.',
    ],
];
