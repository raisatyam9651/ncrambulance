<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-begusarai/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM refs): expressways to
 * the Purvanchal Expressway, NH-922 through Arrah to Patna, east to Mokama, across the Ganga to Simaria, NH-31.
 * Aunta–Simaria bridge opened 22 Aug 2025. Begusarai's government medical college is under construction: not named
 * as a destination.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-begusarai',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'begusarai',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-27',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Begusarai',
    'secondary' => ['Delhi to Begusarai ambulance', 'Delhi to Barauni ambulance', 'dead body ambulance Delhi to Begusarai'],
    'title'     => 'Ambulance Service Delhi to Begusarai | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Begusarai ambulance, about 1,120 km via Patna and Mokama: patient transfer, ICU and dead body ambulances to Begusarai and Barauni. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Begusarai',
    'crumb'     => 'Delhi to Begusarai',
    'dest_name' => 'Begusarai',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Begusarai district',
        'lead'    => 'Begusarai lies just north of the Ganga, about {km:begusarai} from AIIMS New Delhi by road. The ambulance comes through Patna, crosses the river at Mokama and reaches the town a short way up NH-31. Plan for {hrs:begusarai} with a patient on board.',
        'body'    => 'Message or call {phone} with the ward and hospital in Delhi, the block or mohalla in Begusarai, and the latest discharge note. A partner operator provides the vehicle and crew, and the fare is agreed with you before anyone sets off.',
        'img'     => '/assets/img/routes/delhi-to-begusarai-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Begusarai through Lucknow, Buxar and Patna',
        'chips'   => ['{km:begusarai} from AIIMS Delhi', 'Plan for {hrs:begusarai}', 'Begusarai, Barauni, Teghra', 'ICU and oxygen', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Begusarai',
    ],
    'map' => ['road' => 'NH-31', 'via' => 'via Patna and Mokama'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Begusarai']],
        'offers' => ['Patient transfer ambulance from Delhi to Begusarai', 'ICU ambulance from Delhi to Begusarai', 'Dead body ambulance from Delhi to Begusarai'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'begusarai',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Begusarai by road',
            'facts_title' => 'Delhi to Begusarai at a glance',
            'facts' => [
                ['Distance', '{km:begusarai} from AIIMS New Delhi to Begusarai town'],
                ['Plan for', '{hrs:begusarai} with a patient on board (estimate)'],
                ['Route', 'Ganga, Agra–Lucknow and Purvanchal Expressways, then NH-922 from Buxar through Arrah to Patna'],
                ['Crosses the Ganga', 'Between Mokama and Simaria, on the Aunta–Simaria bridge opened in August 2025'],
                ['Last stretch', 'NH-31 from Simaria to Begusarai'],
            ],
            'paras' => [
                'Begusarai is on the north bank, so the trip has two halves. The first is the familiar expressway run across Uttar Pradesh, which brings the ambulance into Bihar at Buxar and along NH-922 through Arrah to Patna. The second runs east of Patna to Mokama, where the ambulance crosses the Ganga to Simaria and turns onto NH-31 for the last few kilometres into Begusarai.',
                'The Aunta–Simaria bridge, opened in August 2025 next to the older Rajendra Setu, has made this crossing much easier than it used to be. If it is badly jammed on the day, the driver may use another Ganga bridge at Patna instead; the desk will tell you if the plan changes.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'begusarai',
            'eyebrow' => 'Within Begusarai district',
            'h2' => 'Begusarai town, Barauni and the subdivisions',
            'intro' => 'The district has five subdivisions: Begusarai Sadar, Teghra, Manjhaul, Balia and Bakhri. Barauni, the refinery and railway town, is listed too because many patients are headed there.',
            'labels' => ['Barauni' => 'Barauni (refinery town)'],
            'paras' => [
                'Barauni is about {townhq:begusarai:Barauni} from Begusarai town and Teghra about {townhq:begusarai:Teghra}. Bakhri, the farthest of the subdivision towns, is about {townhq:begusarai:Bakhri} away.',
                'Low-lying villages near the rivers can be hard to reach in the monsoon. A relative at home who can say whether the village road is open saves the crew a wasted detour.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Begusarai',
            'h2' => 'Hospitals for patients going to Begusarai',
            'paras' => [
                'Begusarai\'s district hospital is the Sadar Hospital in the town. A government medical college for the district is being built but has not opened, so patients who need a teaching hospital are usually referred to Darbhanga or to Patna.',
            ],
            'list' => [
                'Sadar Hospital, Begusarai (district hospital)',
                'Darbhanga Medical College & Hospital (DMCH): about {care:begusarai:dmch} from Begusarai',
                'PMCH, Patna: about {care:begusarai:pmch} from Begusarai',
                'AIIMS Patna, Phulwari Sharif: about {care:begusarai:aiims-patna} from Begusarai',
            ],
            'note' => 'These names are only to help you plan; no hospital here is tied to us. Settle the admission with the hospital before the ambulance is booked.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Begusarai',
            'subs' => [
                ['h3' => 'Through Patna at the right hour', 'paras' => [
                    'Most of the delay on this trip comes in Bihar, between Patna and Mokama, not on the expressways. The desk times the departure so the ambulance passes Patna outside the morning and evening rush where it can.',
                ]],
                ['h3' => 'Fog and festivals', 'paras' => [
                    'Dense fog on the expressways from late December to early February slows the first half of the trip. Around Chhath, the roads near the Ganga ghats are crowded, so allow extra time if you travel in that week.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Begusarai has no airport. Darbhanga airport is about {air:begusarai:dbr} away by road, though it has fewer flights than before, and Patna airport is about {air:begusarai:pat}. A flight with road ambulances at both ends is worth considering only for a critical patient.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Begusarai',
            'paras' => [
                '{hrs:begusarai} is a long time for a patient to lie on a stretcher, so comfort matters as much as equipment. A stable patient going home usually travels in a patient transfer ambulance with oxygen; a patient who needed monitoring in the ward should go in an ALS ambulance, and an ICU patient in an ICU ambulance, as the treating doctor advises.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Begusarai',
            'paras' => [
                'A freezer-box ambulance brings the body to Begusarai in about {hrs:begusarai}. Many families of the area hold the last rites at Simaria ghat on the Ganga, close to where the ambulance crosses the river, so tell the driver whether to stop there or go on to the house.',
                'Which papers to keep with the body is set out in the [[ambulance-service-delhi-to-bihar#mortuary|dead body section of the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Begusarai ambulance enquiry',
            'dest_default' => 'Begusarai',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Begusarai ambulance: questions families ask',
            'items' => [
                ['What is the road distance from Delhi to Begusarai?',
                 'About {km:begusarai} from AIIMS New Delhi. From Medanta in Gurugram it is about {pick:begusarai:medanta}, and from Anand Vihar in east Delhi about {pick:begusarai:anand-vihar}.'],
                ['Where does the ambulance cross the Ganga?',
                 'Normally between Mokama and Simaria, on the Aunta–Simaria bridge. From there it is a short drive up NH-31 to Begusarai.'],
                ['Can the patient be dropped in Barauni or Teghra?',
                 'Yes. Barauni is about {town:begusarai:Barauni} from AIIMS New Delhi and Teghra about {town:begusarai:Teghra}. Give the mohalla or village when you book.'],
                ['Is there a government medical college in Begusarai?',
                 'One is under construction. Until it opens, DMCH in Darbhanga, about {care:begusarai:dmch} away, and the Patna hospitals are the usual referral choices.'],
                ['Can you also bring a patient from Begusarai to Delhi?',
                 'Yes; the [[/ambulance/bihar/begusarai-to-delhi-ambulance/|Begusarai to Delhi ambulance]] page covers that direction.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/begusarai/', 'Ambulance service in Begusarai district'],
                ['/ambulance/bihar/begusarai-to-delhi-ambulance/', 'Begusarai to Delhi ambulance'],
                ['ambulance-service-delhi-to-khagaria', 'Delhi to Khagaria ambulance'],
                ['ambulance-service-delhi-to-samastipur', 'Delhi to Samastipur ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Begusarai?',
        'text' => 'Ring the desk as soon as the hospital gives a discharge date; it plans the crossing at Mokama and a departure time around the Patna traffic.',
    ],
];
