<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-banka/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15, NH-120, NH-139 to Arwal, NH-33 via Jehanabad and
 * Bihar Sharif to Barbigha, NH-333A via Sheikhpura, Jamui and Jhajha to Banka. Via Patna and Bhagalpur:
 * Bhagalpur 1224 + JLNMCH-Banka 52 = about the same distance. Town rows Amarpur, Katoria, Belhar are block towns.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-banka',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'banka',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-30',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Banka',
    'secondary' => ['Delhi to Banka ambulance', 'Delhi to Katoria ambulance', 'dead body ambulance Delhi to Banka'],
    'title'     => 'Ambulance Service Delhi to Banka | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Banka ambulance, about 1,280 km through Jamui: patient transfer, ICU and dead body ambulances to Banka, Amarpur, Katoria and Belhar. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Banka',
    'crumb'     => 'Delhi to Banka',
    'dest_name' => 'Banka',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Banka district',
        'lead'    => 'Banka, in the south-east of Bihar beside Jharkhand, is about {km:banka} from AIIMS New Delhi by road. Plan for {hrs:banka} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Banka town, Amarpur, Katoria, Belhar, Bounsi and the villages of the district.',
        'body'    => 'Because this is one of the longest trips in the state, call {phone} or send a WhatsApp as early as you can with the pickup, the address in Banka and the patient\'s condition. A partner operator runs the ambulance, and the vehicle and fare are agreed before it leaves.',
        'img'     => '/assets/img/routes/delhi-to-banka-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Banka through Prayagraj, Varanasi and Bihar Sharif',
        'chips'   => ['{km:banka} from AIIMS Delhi', 'Plan for {hrs:banka}', 'Amarpur, Katoria, Belhar', 'Patient transfer', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Banka',
    ],
    'map' => ['road' => 'NH-333A', 'via' => 'via Bihar Sharif, Jamui and Jhajha'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Banka']],
        'offers' => ['Patient transfer ambulance from Delhi to Banka', 'ICU ambulance from Delhi to Banka', 'Dead body ambulance from Delhi to Banka'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'banka',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Banka by road',
            'facts_title' => 'Delhi to Banka at a glance',
            'facts' => [
                ['Distance', '{km:banka} from AIIMS New Delhi to Banka town'],
                ['Plan for', '{hrs:banka} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, then via Arwal, Jehanabad and Bihar Sharif'],
                ['Last stretch', 'NH-333A through Sheikhpura, Jamui and Jhajha to Banka'],
                ['Other way', 'Through Patna and Bhagalpur, about the same distance'],
            ],
            'paras' => [
                'On the map data, the fastest road to Banka comes from the west, through Nalanda and Jamui. The ambulance leaves NH-19 at Dehri-on-Sone, crosses the Sone, runs through Arwal, Jehanabad and Bihar Sharif to Barbigha, and then follows NH-333A south-east through Sheikhpura, Jamui and Jhajha to Banka.',
                'The other way is the Purvanchal Expressway to Patna, the south bank of the Ganga to Bhagalpur and then south to Banka. It is about the same distance and suits a family that wants to stop at JLNMCH in Bhagalpur, about {care:banka:jlnmch} from Banka.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'banka',
            'eyebrow' => 'Within Banka district',
            'h2' => 'Banka town, Amarpur, Katoria and Belhar',
            'intro' => 'Banka\'s eleven blocks are spread between the plain to the north and the hills along the Jharkhand border. Bounsi, Rajaun, Dhoraiya and Shambhuganj are reached on local roads from Banka or Bhagalpur.',
            'paras' => [
                'Belhar, about {townhq:banka:Belhar} west of Banka, and Katoria, about {townhq:banka:Katoria} away, both come before the town on the road from Jamui. For Amarpur, about {townhq:banka:Amarpur} north of Banka, the driver may come in from the Ganga side instead, which is shorter.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Banka',
            'h2' => 'Hospitals for patients going to Banka',
            'paras' => [
                'The district hospital is the Sadar Hospital in Banka. Banka has no government medical college yet; the nearest is Jawaharlal Nehru Medical College & Hospital (JLNMCH) at Mayaganj in Bhagalpur, about {care:banka:jlnmch} away.',
            ],
            'list' => [
                'Sadar Hospital, Banka (district hospital)',
                'JLNMCH, Mayaganj, Bhagalpur: about {care:banka:jlnmch} from Banka',
                'BMIMS, Pawapuri (Nalanda district): about {care:banka:vims} from Banka, back towards Bihar Sharif',
            ],
            'note' => 'Hospital names are given only for planning, and there is no tie-up with any of them. Arrange the admission before the ambulance is booked.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Banka',
            'subs' => [
                ['h3' => 'Shravani Mela', 'paras' => [
                    'In the month of Shravan, usually July and August, large numbers of Kanwar pilgrims walk from Sultanganj to Deoghar, and their path crosses Banka district around Katoria. Roads near the path are crowded for the whole month, so tell the desk if the house is nearby.',
                ]],
                ['h3' => 'A night and most of a day', 'paras' => [
                    'Banka is about {hrs:banka} from Delhi with a patient, so the trip runs through a night and most of the next day. Allow for rest stops for the patient, and keep a family member reachable by phone at the Banka end.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Deoghar airport, about {air:banka:dgh} from Banka, is the nearest. Gaya airport is about {air:banka:gay} away and Patna airport about {air:banka:pat}, so for most families flying in, Deoghar is the practical choice.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Banka',
            'paras' => [
                'With {hrs:banka} on the road, comfort matters as much as equipment: a stretcher the patient can lie flat on, oxygen with a margin, and stops when the patient needs them. A stable patient usually travels in a patient transfer ambulance with oxygen; the treating doctor decides if ALS or ICU care is needed instead.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Banka',
            'paras' => [
                'The journey to Banka with a body in a freezer box takes about {hrs:banka}, the better part of a day. Families who want the cremation on the Ganga near Bhagalpur rather than at home should say so at booking.',
                'Keep the documents from the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar checklist]] with you.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Banka ambulance enquiry',
            'dest_default' => 'Banka',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Banka ambulance: questions families ask',
            'items' => [
                ['How long is the road from Delhi to Banka?',
                 'About {km:banka} from AIIMS New Delhi; from Medanta in Gurugram, about {pick:banka:medanta}.'],
                ['Is it quicker through Bhagalpur?',
                 'The distance is about the same either way. The map data favours the route through Jamui; the driver chooses on the day, or goes through Bhagalpur if the family needs a stop there.'],
                ['Can you go to Katoria or Belhar?',
                 'Yes. Katoria is about {town:banka:Katoria} and Belhar about {town:banka:Belhar} from AIIMS New Delhi.'],
                ['Where is the nearest airport?',
                 'Deoghar, in Jharkhand, about {air:banka:dgh} from Banka.'],
                ['Do you arrange Banka to Delhi ambulances too?',
                 'Yes, on the [[/ambulance/bihar/banka-to-delhi-ambulance/|Banka to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/banka/', 'Ambulance service in Banka district'],
                ['/ambulance/bihar/banka-to-delhi-ambulance/', 'Banka to Delhi ambulance'],
                ['ambulance-service-delhi-to-bhagalpur', 'Delhi to Bhagalpur ambulance'],
                ['ambulance-service-delhi-to-jamui', 'Delhi to Jamui ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Banka?',
        'text' => 'For a trip this long, call a day or two before discharge so the desk can line up a suitable ambulance and crew.',
    ],
];
