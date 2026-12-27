<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-chhapra/  (Saran district, HQ Chhapra)
 * Named Chhapra, as on the existing /ambulance/bihar/chhapra-to-delhi-ambulance/ page; "saran" redirects here.
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., Purvanchal Exp., NH128B, NH31; passes Ballia and Revelganj into Chhapra (no Ganga crossing).
 * Chhapra GMC: first MBBS batch Nov 2026 (state list), described cautiously. Ghazipur–Ballia link expressway: partial
 * trial use from Oct 2026, does not reach Bihar.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-chhapra',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'saran',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-saran'],
    'status'    => 'published',
    'published_on' => '2026-12-25',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Chhapra',
    'secondary' => ['Delhi to Chhapra ambulance', 'Delhi to Saran ambulance', 'Delhi to Sonepur ambulance', 'dead body ambulance Delhi to Chhapra'],
    'title'     => 'Ambulance Service Delhi to Chhapra | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Chhapra ambulance for Saran district, via Ballia without crossing Patna: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Chhapra (Saran)',
    'crumb'     => 'Delhi to Chhapra',
    'dest_name' => 'Chhapra',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Chhapra and Saran district',
        'lead'    => 'Chhapra lies north of the Ganga, and the ambulance reaches it from Uttar Pradesh through Ballia, {km:saran} from AIIMS New Delhi, without going through Patna. Plan for {hrs:saran} with a patient on board. We arrange the trip from any hospital or home in Delhi NCR to Chhapra, Marhaura, Sonepur and the villages of Saran.',
        'body'    => 'Tell us on {phone}, by phone or WhatsApp, which hospital the patient is leaving, the address in Saran and what support they need on the road. A partner operator runs the ambulance; the vehicle, crew and fare are fixed with you before the journey.',
        'img'     => '/assets/img/routes/delhi-to-chhapra-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Chhapra in Saran district through Lucknow and Ballia',
        'chips'   => ['{km:saran} from AIIMS Delhi', 'Plan for {hrs:saran}', 'Chhapra, Marhaura, Sonepur', 'No Ganga crossing', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Chhapra (Saran)',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Lucknow and Ballia'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Chhapra'], ['AdministrativeArea', 'Saran district']],
        'offers' => ['Patient transfer ambulance from Delhi to Chhapra', 'ICU ambulance from Delhi to Chhapra', 'Dead body ambulance from Delhi to Chhapra'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'saran',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Chhapra by road',
            'facts_title' => 'Delhi to Chhapra at a glance',
            'facts' => [
                ['Distance', '{km:saran} from AIIMS New Delhi to Chhapra town'],
                ['Plan for', '{hrs:saran} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut and Ganga Expressways, a short stretch of the Agra–Lucknow Expressway, the Purvanchal Expressway, then NH-128B and NH-31 through Ballia'],
                ['Enters Bihar', 'From Ballia, across the Ghaghra into Saran'],
                ['Avoids', 'Patna and the Ganga bridges'],
            ],
            'paras' => [
                'Saran is one of the few Bihar districts where the ambulance does not have to cross the Ganga at all. After the Purvanchal Expressway, the driver turns towards Ballia on NH-128B and NH-31, crosses the Ghaghra into Bihar and reaches Chhapra from the west, so the slow bridges and city traffic of Patna never come into the trip.',
                'Part of a new link expressway from Ghazipur towards Ballia has been in trial use since October 2026, but it does not yet reach the Bihar border, so the measured route uses the existing highway through Ballia.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'saran',
            'eyebrow' => 'Within Saran district',
            'h2' => 'Chhapra, Marhaura and Sonepur',
            'intro' => 'Saran\'s three subdivisions are Chhapra Sadar, Marhaura and Sonepur. Along with the village name, mention the thana or the nearest railway halt; it helps the crew more than a PIN code does.',
            'paras' => [
                'Marhaura is {townhq:saran:Marhaura} north-east of Chhapra. Sonepur, where the Gandak meets the Ganga opposite Hajipur, is {townhq:saran:Sonepur} to the east, and the ambulance stays on the north bank all the way there.',
                'During the Sonepur fair in November, the roads around Sonepur are crowded; allow extra time for the last stretch if the patient is going there.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Saran',
            'h2' => 'Hospitals for patients going to Chhapra',
            'paras' => [
                'The Sadar Hospital in Chhapra is the district hospital. Saran also has a new government medical college at Chhapra, which admitted its first MBBS students in November 2026; because it is new, check with the college directly which services it can offer before planning a transfer there. Patna\'s large hospitals are within reach across the Ganga.',
            ],
            'list' => [
                'Sadar Hospital, Chhapra (district hospital)',
                'Government Medical College, Chhapra (new: confirm services first)',
                'AIIMS Patna, Phulwari Sharif: {care:saran:aiims-patna} from Chhapra',
                'PMCH, Patna: {care:saran:pmch} from Chhapra',
                'SKMCH, Muzaffarpur: {care:saran:skmch} from Chhapra',
            ],
            'note' => 'These hospitals are not our partners and the list is only a starting point; a confirmed bed matters more than a name.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Chhapra',
            'subs' => [
                ['h3' => 'Arriving in daylight', 'paras' => [
                    'With {hrs:saran} on the road, an ambulance that sets out from Delhi in the evening usually pulls into Chhapra around midday. That leaves the afternoon for reaching a village before dark.',
                ]],
                ['h3' => 'Rivers on three sides', 'paras' => [
                    'Saran is bounded by the Ghaghra to the south-west, the Ganga to the south and the Gandak to the east. In a heavy monsoon, low-lying villages near any of them can be cut off, so ask someone at home about the road before the ambulance leaves.',
                ]],
                ['h3' => 'Relatives in Ara or Patna', 'paras' => [
                    'The Veer Kunwar Singh Setu, open since 2017, links Chhapra with Ara across the Ganga, which helps when family members from Bhojpur want to meet the ambulance. For Patna, the crossing is from the Sonepur and Hajipur side.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport, {air:saran:pat} from Chhapra, is the closest with regular flights. For a patient who cannot manage the full road journey, an air ambulance to Patna with a road transfer for the last stretch is the usual alternative.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Chhapra',
            'paras' => [
                'Because this route stays off the Patna bridges, the ride is steadier for a patient with a fracture or after abdominal surgery. Even so, {hrs:saran} is a long time, and a patient on oxygen needs it planned for the whole journey, with spare cylinders. Anyone still on cardiac or breathing support travels only with the treating doctor\'s clearance, in an ICU or ventilator ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Saran',
            'paras' => [
                'In a freezer-box ambulance the body reaches Chhapra in about {hrs:saran}. If the last rites are to be held on the bank of the Ganga or the Ghaghra rather than in the village, tell the desk, so the driver goes straight to the right place.',
                'Before leaving Delhi, check the papers listed under [[ambulance-service-delhi-to-bihar#mortuary|bringing a body home to Bihar]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Chhapra ambulance enquiry',
            'dest_default' => 'Chhapra (Saran)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Chhapra ambulance: questions families ask',
            'items' => [
                ['Does the ambulance go through Patna to reach Chhapra?',
                 'No. The measured route enters Bihar from Ballia and reaches Chhapra without crossing the Ganga or entering Patna.'],
                ['How far is Chhapra from Delhi?',
                 '{km:saran} by road from AIIMS New Delhi. From Medanta in Gurugram it is {pick:saran:medanta}, and from IGI Airport {pick:saran:igi}.'],
                ['How much time should we allow?',
                 'Around {hrs:saran} with the patient on board and short stops. Winter fog and flooded roads in the monsoon are the usual reasons it takes longer.'],
                ['Can you take the patient to Sonepur or Marhaura?',
                 'Yes. Sonepur is {town:saran:Sonepur} and Marhaura {town:saran:Marhaura} from AIIMS New Delhi.'],
                ['Is there a Chhapra to Delhi ambulance as well?',
                 'Yes, for patients travelling the other way; see the [[/ambulance/bihar/chhapra-to-delhi-ambulance/|Chhapra to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/saran/', 'Ambulance service in Saran district'],
                ['/ambulance/bihar/chhapra-to-delhi-ambulance/', 'Chhapra to Delhi ambulance'],
                ['ambulance-service-delhi-to-siwan', 'Delhi to Siwan ambulance'],
                ['ambulance-service-delhi-to-vaishali', 'Delhi to Vaishali (Hajipur) ambulance'],
                ['ambulance-service-delhi-to-ara', 'Delhi to Ara (Bhojpur) ambulance'],
                ['ambulance-service-delhi-to-gopalganj', 'Delhi to Gopalganj ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing someone home to Saran?',
        'text' => 'Share the discharge date and the address, and the desk will work out the ambulance, the crew and the best time to leave Delhi.',
    ],
];
