<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-nalanda/  (Nalanda district, HQ Bihar Sharif)
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 to Daudnagar, NH-139 to Arwal,
 * NH-33 east through Jehanabad and Ekangarsarai to Bihar Sharif. BMIMS Pawapuri = former VIMS (government).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-nalanda',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'nalanda',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-bihar-sharif', 'ambulance-service-delhi-to-biharsharif'],
    'status'    => 'published',
    'published_on' => '2026-12-27',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Nalanda',
    'secondary' => ['Delhi to Bihar Sharif ambulance', 'Delhi to Rajgir ambulance', 'dead body ambulance Delhi to Nalanda'],
    'title'     => 'Ambulance Service Delhi to Nalanda | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Nalanda ambulance, about 1,080 km: patient transfer, ICU and dead body ambulances to Bihar Sharif, Rajgir, Hilsa and Pawapuri. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Nalanda (Bihar Sharif)',
    'crumb'     => 'Delhi to Nalanda',
    'dest_name' => 'Nalanda',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Bihar Sharif, Rajgir and Nalanda district',
        'lead'    => 'Bihar Sharif, the headquarters of Nalanda district, is about {km:nalanda} from AIIMS New Delhi by road. Plan for {hrs:nalanda} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Bihar Sharif, Rajgir, Hilsa, Pawapuri and the villages of Nalanda.',
        'body'    => 'Share three things on {phone}, by call or WhatsApp: where to collect the patient, where in Nalanda to take them, and how they are today. Partner operators supply the ambulances; the desk confirms the vehicle, crew and fare with you first.',
        'img'     => '/assets/img/routes/delhi-to-nalanda-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Bihar Sharif in Nalanda district through Prayagraj, Varanasi and Sasaram',
        'chips'   => ['{km:nalanda} from AIIMS Delhi', 'Plan for {hrs:nalanda}', 'Bihar Sharif, Rajgir, Hilsa', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Nalanda (Bihar Sharif)',
    ],
    'map' => ['road' => 'NH-33', 'via' => 'via Daudnagar, Arwal and Jehanabad'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Bihar Sharif'], ['AdministrativeArea', 'Nalanda district']],
        'offers' => ['Patient transfer ambulance from Delhi to Nalanda', 'ICU ambulance from Delhi to Nalanda', 'Ventilator ambulance from Delhi to Nalanda', 'Dead body ambulance from Delhi to Nalanda'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'nalanda',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Nalanda by road',
            'facts_title' => 'Delhi to Bihar Sharif at a glance',
            'facts' => [
                ['Distance', '{km:nalanda} from AIIMS New Delhi to Bihar Sharif'],
                ['Plan for', '{hrs:nalanda} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, across the Sone to Daudnagar, NH-139 to Arwal'],
                ['Last stretch', 'NH-33 east from Arwal through Jehanabad and Ekangarsarai to Bihar Sharif'],
                ['Not via Patna', 'The fastest road stays south of Patna'],
            ],
            'paras' => [
                'The fastest road to Nalanda does not go through Patna. The ambulance leaves the Grand Trunk Road at Dehri-on-Sone, crosses the Sone to Daudnagar, goes north to Arwal and then east on NH-33 through Jehanabad and Ekangarsarai to Bihar Sharif.',
                'Going by the Purvanchal Expressway and Patna is also possible, and the driver can take that road if the patient needs to stop at a Patna hospital on the way.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'nalanda',
            'eyebrow' => 'Within Nalanda district',
            'h2' => 'Bihar Sharif, Rajgir, Hilsa and the villages',
            'intro' => 'Nalanda has three subdivisions: Bihar Sharif, Rajgir and Hilsa. Give the driver the name of the village and the nearest market town, such as Islampur, Harnaut or Asthawan, and the route can be worked out before leaving Delhi.',
            'paras' => [
                'Hilsa lies north-west of Bihar Sharif, about {townhq:nalanda:Hilsa} away, and is closer to Delhi by road than the headquarters. Rajgir is about {townhq:nalanda:Rajgir} south-west of Bihar Sharif.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Nalanda',
            'h2' => 'Hospitals for patients going to Nalanda',
            'paras' => [
                'Bihar Sharif has the district\'s Sadar Hospital. Nalanda also has a government medical college, Bhagwan Mahavir Institute of Medical Sciences (BMIMS) at Pawapuri, formerly VIMS, about {care:nalanda:vims} from Bihar Sharif. The large Patna hospitals are further away, PMCH about {care:nalanda:pmch}.',
            ],
            'list' => [
                'Sadar Hospital, Bihar Sharif (district hospital)',
                'BMIMS, Pawapuri: about {care:nalanda:vims} from Bihar Sharif',
                'PMCH, Patna: about {care:nalanda:pmch} from Bihar Sharif',
                'IGIMS, Patna: about {care:nalanda:igims} from Bihar Sharif',
                'AIIMS Patna, Phulwari Sharif: about {care:nalanda:aiims-patna} from Bihar Sharif',
            ],
            'note' => 'Mentioned for reference only, with no commercial link to us. Check with the hospital that it can admit the patient.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Nalanda',
            'subs' => [
                ['h3' => 'Visitors at Rajgir and Pawapuri', 'paras' => [
                    'Rajgir and Pawapuri draw large numbers of visitors, especially in winter and at religious festivals, and the roads around them can be slow. Mention it if the patient is going to either town at a busy time.',
                ]],
                ['h3' => 'When to leave', 'paras' => [
                    'The trip takes about {hrs:nalanda}. An afternoon departure from Delhi usually means reaching Bihar Sharif the next morning or by midday, with time to reach outlying villages in daylight.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport, about {air:nalanda:pat} from Bihar Sharif, is the nearest; Gaya airport is about {air:nalanda:gay}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Nalanda',
            'paras' => [
                'If the patient is going on to BMIMS at Pawapuri rather than home, ask the hospital what monitoring it expects on the way. For someone stable going home, a patient transfer ambulance with oxygen is the usual choice, while an ALS ambulance adds a monitor and a paramedic for a patient who needs closer watching.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Nalanda',
            'paras' => [
                'For a body going to Nalanda, the freezer-box ambulance needs about {hrs:nalanda}. Some families prefer to hold the cremation on the Ganga, for example at a ghat in Patna, rather than near home; tell the desk at booking if that is the plan.',
                'A short list of [[ambulance-service-delhi-to-bihar#mortuary|documents for a dead body ambulance]] is on the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Nalanda ambulance enquiry',
            'dest_default' => 'Bihar Sharif (Nalanda)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Nalanda ambulance: questions families ask',
            'items' => [
                ['How far is Bihar Sharif from Delhi?',
                 'About {km:nalanda} from AIIMS New Delhi by road; from Anand Vihar it is about {pick:nalanda:anand-vihar}.'],
                ['Does the ambulance go through Patna?',
                 'Not on the fastest route, which runs through Daudnagar, Arwal and Jehanabad. It can go through Patna if the family needs a stop there.'],
                ['Can the patient be taken to Rajgir or Hilsa?',
                 'Yes. Rajgir is about {town:nalanda:Rajgir} and Hilsa about {town:nalanda:Hilsa} from AIIMS New Delhi.'],
                ['Is there a medical college in Nalanda?',
                 'Yes, BMIMS at Pawapuri, about {care:nalanda:vims} from Bihar Sharif. It used to be called VIMS.'],
                ['What about Nalanda to Delhi?',
                 'See the [[/ambulance/bihar/nalanda-to-delhi-ambulance/|Nalanda to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/nalanda/', 'Ambulance service in Nalanda district'],
                ['/ambulance/bihar/nalanda-to-delhi-ambulance/', 'Nalanda to Delhi ambulance'],
                ['ambulance-service-delhi-to-patna', 'Delhi to Patna ambulance'],
                ['ambulance-service-delhi-to-nawada', 'Delhi to Nawada ambulance'],
                ['ambulance-service-delhi-to-sheikhpura', 'Delhi to Sheikhpura ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Nalanda?',
        'text' => 'Get in touch as soon as you know the discharge date, and the desk will arrange an ambulance suited to the patient and the long road.',
    ],
];
