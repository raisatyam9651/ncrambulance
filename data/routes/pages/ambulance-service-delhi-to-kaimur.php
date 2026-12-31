<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-kaimur/  (HQ Bhabua; official spelling Bhabhua)
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Varanasi–Kolkata expressway is under
 * construction in Kaimur (May 2026) and not open: not offered as a route.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-kaimur',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'kaimur',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-bhabua', 'ambulance-service-delhi-to-bhabhua'],
    'status'    => 'published',
    'published_on' => '2027-01-01',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Kaimur',
    'secondary' => ['Delhi to Bhabua ambulance', 'Delhi to Mohania ambulance', 'dead body ambulance Delhi to Kaimur'],
    'title'     => 'Ambulance Service Delhi to Kaimur | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Kaimur ambulance, nearest Bihar district by road: patient transfer, ICU and dead body ambulances to Bhabua, Mohania and the plateau. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Kaimur (Bhabua)',
    'crumb'     => 'Delhi to Kaimur',
    'dest_name' => 'Kaimur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Bhabua, Mohania and Kaimur district',
        'lead'    => 'Kaimur is the first district on NH-19 after it crosses into Bihar at Karmnasa, and Bhabua is about {km:kaimur} from AIIMS New Delhi. Plan for {hrs:kaimur} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Bhabua, Mohania and the villages of the plain and the plateau.',
        'body'    => 'Phone or WhatsApp {phone}: tell us the hospital in Delhi, the village or town in Kaimur, and whether the patient needs oxygen or monitoring. The ambulance belongs to a partner operator, and you agree the vehicle and fare before it sets off.',
        'img'     => '/assets/img/routes/delhi-to-kaimur-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Bhabua in Kaimur district through Prayagraj and Varanasi',
        'chips'   => ['{km:kaimur} from AIIMS Delhi', 'Plan for {hrs:kaimur}', 'Bhabua and Mohania', 'Varanasi hospitals nearby', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Kaimur (Bhabua)',
    ],
    'map' => ['road' => 'NH-19', 'via' => 'via Prayagraj and Varanasi'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Bhabua'], ['AdministrativeArea', 'Kaimur district']],
        'offers' => ['Patient transfer ambulance from Delhi to Kaimur', 'ICU ambulance from Delhi to Kaimur', 'Dead body ambulance from Delhi to Kaimur'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'kaimur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Kaimur by road',
            'facts_title' => 'Delhi to Bhabua at a glance',
            'facts' => [
                ['Distance', '{km:kaimur} from AIIMS New Delhi to Bhabua'],
                ['Plan for', '{hrs:kaimur} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut Expressway and Ganga Expressway to Prayagraj, then NH-19 past Varanasi'],
                ['Enters Bihar', 'At Karmnasa on NH-19, on the Karmanasa river'],
                ['Last stretch', 'Off NH-19 at Mohania, south to Bhabua'],
            ],
            'paras' => [
                'Since the Ganga Expressway opened in April 2026, the quickest road to Kaimur runs on it from Meerut to Prayagraj and then joins NH-19, the old Grand Trunk Road, past Varanasi. The highway enters Bihar at Karmnasa, and Mohania, the district\'s second town, is the first stop on the Bihar side. Bhabua lies a short way south of the highway.',
                'This makes Kaimur the nearest district headquarters in Bihar to Delhi by road, and one of the few destinations where the ambulance stays on one national highway for the whole Bihar part of the trip.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'kaimur',
            'eyebrow' => 'Within Kaimur district',
            'h2' => 'Bhabua, Mohania and the Kaimur plateau',
            'intro' => 'Kaimur has two subdivisions, Bhabua and Mohania, and most of its villages lie on the plain north of the hills. The block name and a nearby landmark are enough for the driver to plan the last few kilometres.',
            'paras' => [
                'Mohania is on NH-19 itself, about {townhq:kaimur:Mohania} from Bhabua.',
                'The south of the district rises onto the forested Kaimur plateau, around Adhaura, where roads are narrow hill roads with few services. For a patient going there, tell the desk well in advance so the operator can check the last stretch and plan oxygen with extra margin.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Kaimur',
            'h2' => 'Hospitals near Kaimur',
            'paras' => [
                'The district hospital is the Sadar Hospital in Bhabua. For specialist care, Kaimur families often use Varanasi, which is much closer than Patna.',
            ],
            'list' => [
                'Sadar Hospital, Bhabua (district hospital)',
                'IMS-BHU (Sir Sunderlal Hospital), Varanasi: about {care:kaimur:ims-bhu} from Bhabua',
                'AIIMS Patna, Phulwari Sharif: about {care:kaimur:aiims-patna} from Bhabua',
            ],
            'note' => 'We have no hospital partnerships; the list is only for planning. Check that a bed is available before the patient leaves Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Kaimur',
            'subs' => [
                ['h3' => 'Arriving in daylight', 'paras' => [
                    'At {hrs:kaimur}, an ambulance leaving Delhi in the evening usually reaches Bhabua by late morning. That leaves time to reach plateau villages in daylight, which matters on unlit hill roads.',
                ]],
                ['h3' => 'Truck traffic on NH-19', 'paras' => [
                    'NH-19 is one of India\'s busiest freight routes, and slow trucks around Varanasi and the Karmnasa border add time, especially at night. Road works on the Varanasi–Kolkata expressway, which is being built through Kaimur, can also cause diversions near the highway.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Varanasi airport is about {air:kaimur:vns} from Bhabua. For a critical patient, an air ambulance from Delhi to Varanasi with a road ambulance for the last stretch is usually the quickest option.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Kaimur',
            'paras' => [
                'For a plateau village, a patient on oxygen needs more cylinder margin than the road distance suggests, because the last stretch is slow. Tell the desk if the patient is on continuous oxygen. For anyone who needed ICU care in the last few days, the treating doctor should decide between an ALS and an ICU ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Kaimur',
            'paras' => [
                'The drive to Bhabua with the body in a freezer box takes about {hrs:kaimur}. Some families from Kaimur choose to hold the cremation at Varanasi on the way; if so, tell the desk when booking, because the destination changes the trip and the fare.',
                'The [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar page]] lists the documents to keep with the body on the road.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Kaimur ambulance enquiry',
            'dest_default' => 'Bhabua (Kaimur)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Kaimur ambulance: questions families ask',
            'items' => [
                ['How far is Bhabua from Delhi by road?',
                 'About {km:kaimur} from AIIMS New Delhi. From Noida Sector 18 it is about {pick:kaimur:noida}, and from IGI Airport about {pick:kaimur:igi}.'],
                ['How long is the drive to Bhabua?',
                 'Allow {hrs:kaimur} with a patient, breaks included. Slow freight traffic on NH-19 and winter fog both add time.'],
                ['Can you drop the patient in Mohania instead of Bhabua?',
                 'Yes. Mohania is on NH-19, about {town:kaimur:Mohania} from AIIMS New Delhi, so it is reached before Bhabua.'],
                ['Is Bhabua spelt Bhabhua?',
                 'Both spellings are used; official documents usually write Bhabhua. It is the headquarters of Kaimur district.'],
                ['Do you arrange ambulances from Kaimur to Delhi too?',
                 'Yes; see the [[/ambulance/bihar/kaimur-to-delhi-ambulance/|Kaimur to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/kaimur/', 'Ambulance service in Kaimur district'],
                ['/ambulance/bihar/kaimur-to-delhi-ambulance/', 'Kaimur to Delhi ambulance'],
                ['ambulance-service-delhi-to-sasaram', 'Delhi to Sasaram (Rohtas) ambulance'],
                ['ambulance-service-delhi-to-buxar', 'Delhi to Buxar ambulance'],
                ['ambulance-service-delhi-to-aurangabad-bihar', 'Delhi to Aurangabad (Bihar) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Kaimur?',
        'text' => 'Call once the discharge date is set. For plateau villages, the earlier the desk knows, the better it can plan the last stretch.',
    ],
];
