<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-jehanabad/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 across the Sone to Daudnagar,
 * NH-139 north to Arwal, NH-33 east to Jehanabad. Town rows Kako and Makhdumpur are block towns (no second subdivision).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-jehanabad',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'jehanabad',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2027-01-02',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Jehanabad',
    'secondary' => ['Delhi to Jehanabad ambulance', 'Delhi to Makhdumpur ambulance', 'dead body ambulance Delhi to Jehanabad'],
    'title'     => 'Ambulance Service Delhi to Jehanabad | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Jehanabad ambulance via Daudnagar and Arwal: patient transfer, ICU and dead body ambulances to Jehanabad, Kako, Makhdumpur and Ghosi. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Jehanabad',
    'crumb'     => 'Delhi to Jehanabad',
    'dest_name' => 'Jehanabad',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Jehanabad district',
        'lead'    => 'Jehanabad lies between Patna and Gaya, about {km:jehanabad} from AIIMS New Delhi by road. Plan for {hrs:jehanabad} with a patient on board. We arrange ambulances from Delhi NCR hospitals and homes to Jehanabad town and its blocks, from Kako to Makhdumpur and Ghosi.',
        'body'    => 'A WhatsApp message to {phone} with the pickup, the Jehanabad address and the discharge summary is enough to start; the desk calls back to agree the vehicle and the fare with you. Partner operators run the ambulances.',
        'img'     => '/assets/img/routes/delhi-to-jehanabad-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Jehanabad through Prayagraj, Varanasi and Sasaram',
        'chips'   => ['{km:jehanabad} from AIIMS Delhi', 'Plan for {hrs:jehanabad}', 'Kako, Makhdumpur, Ghosi', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Jehanabad',
    ],
    'map' => ['road' => 'NH-33', 'via' => 'via Dehri, Daudnagar and Arwal'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Jehanabad']],
        'offers' => ['Patient transfer ambulance from Delhi to Jehanabad', 'ICU ambulance from Delhi to Jehanabad', 'Dead body ambulance from Delhi to Jehanabad'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'jehanabad',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Jehanabad by road',
            'facts_title' => 'Delhi to Jehanabad at a glance',
            'facts' => [
                ['Distance', '{km:jehanabad} from AIIMS New Delhi to Jehanabad town'],
                ['Plan for', '{hrs:jehanabad} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, then across the Sone to Daudnagar'],
                ['Last stretch', 'NH-139 north to Arwal, then NH-33 east to Jehanabad'],
                ['Big hospitals nearby', 'PMCH Patna about {care:jehanabad:pmch}, ANMMCH Gaya about {care:jehanabad:anmmch}'],
            ],
            'paras' => [
                'Jehanabad is not on the Grand Trunk Road, so the ambulance leaves NH-19 at Dehri-on-Sone, crosses the Sone to Daudnagar and heads north on NH-139 to Arwal. From Arwal, NH-33 runs east to Jehanabad town. The last part of the trip is on ordinary national highways, slower going than the expressway miles before it.',
                'The road distance from Delhi works out the same as to Gaya. If the patient has to stop at a Patna hospital on the way, the ambulance can come round by Patna instead; tell the desk when booking.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'jehanabad',
            'eyebrow' => 'Within Jehanabad district',
            'h2' => 'Jehanabad town and the block towns',
            'intro' => 'Jehanabad is one of Bihar\'s smaller districts. The table lists two block towns, Kako to the east of Jehanabad and Makhdumpur to the south; Ghosi and Hulasganj are reached on local roads from the town.',
            'paras' => [
                'Kako is about {townhq:jehanabad:Kako} from Jehanabad and Makhdumpur about {townhq:jehanabad:Makhdumpur}. Both lie past the town for an ambulance coming in from Arwal, so the driver goes through Jehanabad to reach them.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Jehanabad',
            'h2' => 'Hospitals for patients going to Jehanabad',
            'paras' => [
                'The Sadar Hospital in Jehanabad is the district hospital. Jehanabad has no government medical college of its own, but it sits between two cities that do: the Patna hospitals are about {care:jehanabad:pmch} to the north-east, and ANMMCH in Gaya about {care:jehanabad:anmmch} to the south.',
            ],
            'list' => [
                'Sadar Hospital, Jehanabad (district hospital)',
                'PMCH, Patna: about {care:jehanabad:pmch} from Jehanabad',
                'IGIMS, Patna: about {care:jehanabad:igims} from Jehanabad',
                'AIIMS Patna, Phulwari Sharif: about {care:jehanabad:aiims-patna} from Jehanabad',
                'ANMMCH, Gaya: about {care:jehanabad:anmmch} from Jehanabad',
            ],
            'note' => 'None of these hospitals is linked to us. A confirmed bed avoids being turned away at the gate after a long drive.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Jehanabad',
            'subs' => [
                ['h3' => 'Arriving in daylight', 'paras' => [
                    'With about {hrs:jehanabad} on the road, the desk usually suggests leaving Delhi in the afternoon or evening, so the last stretch from Daudnagar is driven in daylight.',
                ]],
                ['h3' => 'In the monsoon', 'paras' => [
                    'In the rains, check with someone at home that the village road near the house is not under water before the ambulance sets out.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport is about {air:jehanabad:pat} from Jehanabad and Gaya airport about {air:jehanabad:gay}, so a patient flown from Delhi to either can finish the trip by road ambulance.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Jehanabad',
            'paras' => [
                'Because the drop-off is so close to the Patna and Gaya hospitals, some families use the trip to move a patient straight into continued care rather than home. In that case, ask the receiving hospital what level of monitoring it wants on the way. For a stable patient going home, a patient transfer ambulance with oxygen is usually enough.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Jehanabad',
            'paras' => [
                'The journey to Jehanabad with a body takes about {hrs:jehanabad}. Most families want the last rites held soon after the body arrives, so the desk works back from that to a departure time from Delhi.',
                'See the [[ambulance-service-delhi-to-bihar#mortuary|documents list on the Delhi to Bihar page]] before leaving the hospital.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Jehanabad ambulance enquiry',
            'dest_default' => 'Jehanabad',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Jehanabad ambulance: questions families ask',
            'items' => [
                ['How many kilometres is Jehanabad from Delhi?',
                 'About {km:jehanabad} from AIIMS New Delhi. From Anand Vihar it is about {pick:jehanabad:anand-vihar}, and from Medanta in Gurugram about {pick:jehanabad:medanta}.'],
                ['Why doesn\'t the ambulance go through Patna?',
                 'Coming from Delhi, the road across the Sone at Daudnagar and through Arwal is shorter than going round by Patna. If the patient has to stop at a Patna hospital first, the ambulance can go that way instead.'],
                ['Can the patient be dropped at Makhdumpur or Kako?',
                 'Yes. Makhdumpur is about {town:jehanabad:Makhdumpur} from AIIMS New Delhi and Kako about {town:jehanabad:Kako}.'],
                ['How long does the trip take?',
                 'Plan on {hrs:jehanabad}, including short breaks. That is an estimate; fog, traffic and the patient\'s needs decide the actual time.'],
                ['And from Jehanabad to Delhi?',
                 'That direction is on the [[/ambulance/bihar/jehanabad-to-delhi-ambulance/|Jehanabad to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/jehanabad/', 'Ambulance service in Jehanabad district'],
                ['/ambulance/bihar/jehanabad-to-delhi-ambulance/', 'Jehanabad to Delhi ambulance'],
                ['ambulance-service-delhi-to-gaya', 'Delhi to Gaya ambulance'],
                ['ambulance-service-delhi-to-arwal', 'Delhi to Arwal ambulance'],
                ['ambulance-service-delhi-to-nalanda', 'Delhi to Nalanda (Bihar Sharif) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing someone home to Jehanabad?',
        'text' => 'Ring the desk once the hospital gives a discharge date; it will suggest the right ambulance and a time to leave.',
    ],
];
