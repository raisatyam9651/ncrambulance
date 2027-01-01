<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-lakhisarai/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM): expressways, NH-922
 * through Arrah to Patna, then east along the south bank of the Ganga past Mokama and Barahiya. Single subdivision
 * district; Barahiya listed as an extra town (Suryagarha could not be geocoded: named without a distance).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-lakhisarai',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'lakhisarai',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2027-01-02',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Lakhisarai',
    'secondary' => ['Delhi to Lakhisarai ambulance', 'Delhi to Barahiya ambulance', 'dead body ambulance Delhi to Lakhisarai'],
    'title'     => 'Ambulance Service Delhi to Lakhisarai | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Lakhisarai ambulance, about 1,120 km via Patna and Mokama: patient transfer, ICU and dead body ambulances to Lakhisarai and Barahiya. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Lakhisarai',
    'crumb'     => 'Delhi to Lakhisarai',
    'dest_name' => 'Lakhisarai',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Lakhisarai district',
        'lead'    => 'Lakhisarai is about {km:lakhisarai} from AIIMS New Delhi, east of Patna on the south side of the Ganga. Past Patna the ambulance runs through Mokama and Barahiya, with no river to cross. Plan for {hrs:lakhisarai} with a patient on board.',
        'body'    => 'A call or WhatsApp to {phone} is enough to start: the Delhi pickup, the address in Lakhisarai and the patient\'s condition. The trip is run by a partner operator, and you approve the vehicle and fare before it starts.',
        'img'     => '/assets/img/routes/delhi-to-lakhisarai-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Lakhisarai through Lucknow, Buxar and Patna',
        'chips'   => ['{km:lakhisarai} from AIIMS Delhi', 'Plan for {hrs:lakhisarai}', 'Lakhisarai and Barahiya', 'Oxygen and ICU', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Lakhisarai',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'via Patna and Mokama'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Lakhisarai']],
        'offers' => ['Patient transfer ambulance from Delhi to Lakhisarai', 'ICU ambulance from Delhi to Lakhisarai', 'Dead body ambulance from Delhi to Lakhisarai'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'lakhisarai',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Lakhisarai by road',
            'facts_title' => 'Delhi to Lakhisarai at a glance',
            'facts' => [
                ['Distance', '{km:lakhisarai} from AIIMS New Delhi to Lakhisarai town'],
                ['Plan for', '{hrs:lakhisarai} with a patient on board (estimate)'],
                ['Route', 'Expressways across Uttar Pradesh to Buxar, then NH-922 through Arrah to Patna'],
                ['After Patna', 'East through Mokama and Barahiya, on the south side of the Ganga'],
                ['Compared with Patna', 'Lakhisarai is roughly 120 km further east'],
            ],
            'paras' => [
                'Lakhisarai is the first district headquarters east of Patna on the south-bank road. The ambulance takes the Ganga, Agra–Lucknow and Purvanchal Expressways across Uttar Pradesh, enters Bihar at Buxar, follows NH-922 through Arrah to Patna and then continues east through Mokama. Barahiya, in the west of the district, comes before Lakhisarai town.',
                'Since the road stays on the south side of the river, the trip does not depend on any Ganga bridge, which removes one common source of delay on Bihar journeys.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'lakhisarai',
            'eyebrow' => 'Within Lakhisarai district',
            'h2' => 'Lakhisarai town, Barahiya and the blocks',
            'intro' => 'Lakhisarai is a single-subdivision district. Its blocks include Barahiya, which the ambulance passes on the way in, and Suryagarha; for any of them, the name of the panchayat and a known landmark help the driver most.',
            'paras' => [
                'Barahiya is about {townhq:lakhisarai:Barahiya} from Lakhisarai town and comes first from the Patna side, so a drop there does not add distance.',
                'Some low-lying village roads become hard to use in the monsoon. If the house is off the main road, ask a relative to confirm the approach before the day of travel.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Lakhisarai',
            'h2' => 'Hospitals for patients going to Lakhisarai',
            'paras' => [
                'Lakhisarai\'s Sadar Hospital is the district hospital. For a teaching hospital, the closest by road are the government medical college at Pawapuri in Nalanda and JLNMCH in Bhagalpur; Patna is a little further.',
            ],
            'list' => [
                'Sadar Hospital, Lakhisarai (district hospital)',
                'BMIMS (formerly VIMS), Pawapuri, Nalanda: about {care:lakhisarai:vims} from Lakhisarai',
                'JLNMCH, Mayaganj, Bhagalpur: about {care:lakhisarai:jlnmch} from Lakhisarai',
                'PMCH, Patna: about {care:lakhisarai:pmch} from Lakhisarai',
            ],
            'note' => 'Listed for reference; we are independent of all these hospitals. Please get the admission confirmed before the ambulance leaves.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Lakhisarai',
            'subs' => [
                ['h3' => 'The Patna to Mokama stretch', 'paras' => [
                    'Traffic between Patna and Mokama is the slowest part of the Bihar section. The desk times the departure from Delhi so that this stretch falls outside the town rush hours where possible.',
                ]],
                ['h3' => 'Fog season', 'paras' => [
                    'From late December to early February, fog on the expressways can hold the ambulance up for several hours at night. A morning arrival in Lakhisarai can turn into an afternoon one, so keep the family at home informed.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'There is no airport in Lakhisarai. Deoghar airport is about {air:lakhisarai:dgh} away and Patna airport about {air:lakhisarai:pat}; a critical patient can fly to either and continue by road ambulance.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Lakhisarai',
            'paras' => [
                'For a patient discharged home in a stable condition, a patient transfer ambulance with oxygen and a stretcher is usually right. If the patient is elderly or bedridden, ask the desk about an attendant travelling with them, since the journey lasts {hrs:lakhisarai}. Monitoring, ICU and ventilator support are for patients whose doctor says they need it on the road.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Lakhisarai',
            'paras' => [
                'Expect about {hrs:lakhisarai} for a mortuary ambulance with a freezer box to reach Lakhisarai. If the family plans the cremation on the Ganga rather than in the village, mention it while booking so the driver knows where the journey ends.',
                'The [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance part of the Delhi to Bihar page]] explains which documents to carry.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Lakhisarai ambulance enquiry',
            'dest_default' => 'Lakhisarai',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Lakhisarai ambulance: questions families ask',
            'items' => [
                ['How far is Lakhisarai by road from Delhi?',
                 'About {km:lakhisarai} from AIIMS New Delhi. From Anand Vihar it is about {pick:lakhisarai:anand-vihar}, and from IGI Airport about {pick:lakhisarai:igi}.'],
                ['Which way does the ambulance go after Patna?',
                 'East along the south side of the Ganga, through Mokama and Barahiya. It does not cross the river.'],
                ['Can you drop the patient at Barahiya?',
                 'Yes. Barahiya is about {town:lakhisarai:Barahiya} from AIIMS New Delhi and is reached before Lakhisarai town.'],
                ['Where are the nearest medical colleges?',
                 'By road, BMIMS at Pawapuri is about {care:lakhisarai:vims} from Lakhisarai and JLNMCH in Bhagalpur about {care:lakhisarai:jlnmch}. AIIMS Patna is about {care:lakhisarai:aiims-patna}.'],
                ['Is there a Lakhisarai to Delhi service?',
                 'Yes; see the [[/ambulance/bihar/lakhisarai-to-delhi-ambulance/|Lakhisarai to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/lakhisarai/', 'Ambulance service in Lakhisarai district'],
                ['/ambulance/bihar/lakhisarai-to-delhi-ambulance/', 'Lakhisarai to Delhi ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
                ['ambulance-service-delhi-to-sheikhpura', 'Delhi to Sheikhpura ambulance'],
                ['ambulance-service-delhi-to-jamui', 'Delhi to Jamui ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Arranging a ride home to Lakhisarai?',
        'text' => 'Let the desk know the discharge date early; it will suggest the vehicle, the crew and a departure that keeps the Patna stretch out of rush hour.',
    ],
];
