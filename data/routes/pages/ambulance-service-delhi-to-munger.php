<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-munger/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM): expressways, NH-922
 * through Arrah to Patna, then along the south bank of the Ganga past Mokama and Lakhisarai. Shri Krishna Setu
 * (Munger Ganga bridge) carries road traffic since 2022. Munger government medical college under construction.
 * Subdivisions: Munger Sadar, Haveli Kharagpur, Tarapur. Jamalpur listed as an extra town.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-munger',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'munger',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2027-01-01',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Munger',
    'secondary' => ['Delhi to Munger ambulance', 'Delhi to Jamalpur ambulance', 'dead body ambulance Delhi to Munger'],
    'title'     => 'Ambulance Service Delhi to Munger | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Munger ambulance on the Ganga\'s south bank via Patna: patient transfer, ICU and dead body ambulances to Munger, Jamalpur and Tarapur. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Munger',
    'crumb'     => 'Delhi to Munger',
    'dest_name' => 'Munger',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Munger district',
        'lead'    => 'Munger is about {km:munger} from AIIMS New Delhi. After the expressways and Patna, the ambulance stays on the south bank of the Ganga all the way, past Mokama and Lakhisarai, so there is no river to cross. Plan for {hrs:munger} with a patient on board.',
        'body'    => 'Tell the desk on {phone}, by phone or WhatsApp, which hospital the patient is leaving, where in Munger district they are going and how they are doing. A partner operator sends the ambulance once you have agreed the vehicle, crew and fare.',
        'img'     => '/assets/img/routes/delhi-to-munger-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Munger through Lucknow, Buxar and Patna',
        'chips'   => ['{km:munger} from AIIMS Delhi', 'Plan for {hrs:munger}', 'Munger and Jamalpur', 'Tarapur, Haveli Kharagpur', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Munger',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'via Patna and Lakhisarai'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Munger']],
        'offers' => ['Patient transfer ambulance from Delhi to Munger', 'ICU ambulance from Delhi to Munger', 'Dead body ambulance from Delhi to Munger'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'munger',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Munger by road',
            'facts_title' => 'Delhi to Munger at a glance',
            'facts' => [
                ['Distance', '{km:munger} from AIIMS New Delhi to Munger town'],
                ['Plan for', '{hrs:munger} with a patient on board (estimate)'],
                ['Route', 'Ganga, Agra–Lucknow and Purvanchal Expressways; NH-922 from Buxar through Arrah to Patna'],
                ['In Bihar', 'East from Patna along the south bank of the Ganga, past Mokama and Lakhisarai'],
                ['River crossings', 'None needed: Munger is on the same bank as Patna'],
            ],
            'paras' => [
                'Munger sits on the south bank of the Ganga, the same side as Patna, which keeps the route simple. The ambulance enters Bihar at Buxar, follows NH-922 to Patna and then the road that runs east near the river, through Mokama and past Lakhisarai, into Munger.',
                'The Shri Krishna Setu, the Ganga bridge at Munger that has carried road traffic since 2022, is not on the way from Delhi. It matters if the patient is going on to a village on the north bank, or if the family later needs to reach Begusarai or Khagaria from Munger.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'munger',
            'eyebrow' => 'Within Munger district',
            'h2' => 'Munger, Jamalpur, Tarapur and Haveli Kharagpur',
            'intro' => 'Munger has three subdivisions: Munger Sadar, Haveli Kharagpur and Tarapur. Jamalpur, the railway town next to Munger, is in the table as well, because it is a common destination in its own right.',
            'paras' => [
                'Jamalpur is only about {townhq:munger:Jamalpur} from Munger town. Haveli Kharagpur, about {townhq:munger:Haveli Kharagpur} away, is in the hillier south of the district, and Tarapur is about {townhq:munger:Tarapur} from Munger.',
                'In the month of Shravan (July–August), the pilgrim route from Sultanganj towards Deoghar runs through the Tarapur area and the roads there are crowded. Mention it if the patient is travelling to that side in those weeks.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Munger',
            'h2' => 'Hospitals for patients going to Munger',
            'paras' => [
                'The Sadar Hospital in Munger is the district hospital. Munger\'s government medical college is still under construction, so for specialist care most families go to Bhagalpur, which is close by on the same bank, or to Patna.',
            ],
            'list' => [
                'Sadar Hospital, Munger (district hospital)',
                'JLNMCH, Mayaganj, Bhagalpur: about {care:munger:jlnmch} from Munger',
                'PMCH, Patna: about {care:munger:pmch} from Munger',
                'AIIMS Patna, Phulwari Sharif: about {care:munger:aiims-patna} from Munger',
            ],
            'note' => 'There is no arrangement between us and any of these hospitals; they are listed for planning. The family should secure the bed first.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Munger',
            'subs' => [
                ['h3' => 'Leaving Delhi', 'paras' => [
                    'At {hrs:munger}, an ambulance leaving Delhi in the early evening would reach Munger around the middle of the next day. Some patients need longer rests than the usual short halts, and the desk builds that into the plan.',
                ]],
                ['h3' => 'East of Patna', 'paras' => [
                    'The stretch from Patna to Mokama is the busiest part of the Bihar section. In fog season, and in Chhath week when crowds gather at the river ghats, allow extra time for it.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'No airport in Munger has scheduled flights. Deoghar airport, about {air:munger:dgh} from Munger, and Patna airport, about {air:munger:pat}, are the usual choices if a critical patient has to fly part of the way.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Munger',
            'paras' => [
                'Most patients going home to Munger travel in a patient transfer ambulance with oxygen. A patient moving from a Delhi ICU to JLNMCH or a Patna hospital usually needs the same level of care on the road as in the ward, which means an ICU or ventilator ambulance; the treating doctor makes that call, not the desk.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Munger',
            'paras' => [
                'The mortuary ambulance, with a freezer box, takes about {hrs:munger} to Munger. Say at booking whether the family will go to the house first or directly to a ghat on the Ganga, and whether relatives will join on the way.',
                'For the documents, follow the list on the [[ambulance-service-delhi-to-bihar#mortuary|Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Munger ambulance enquiry',
            'dest_default' => 'Munger',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Munger ambulance: questions families ask',
            'items' => [
                ['How far is Munger from Delhi?',
                 'About {km:munger} by road from AIIMS New Delhi. From Medanta in Gurugram it is about {pick:munger:medanta}, and from IGI Airport about {pick:munger:igi}.'],
                ['Does the ambulance cross the Ganga on the way to Munger?',
                 'No. Munger is on the south bank, like Patna, and the ambulance stays on that side the whole way.'],
                ['Can the patient be dropped in Jamalpur?',
                 'Yes. Jamalpur is about {town:munger:Jamalpur} from AIIMS New Delhi, right next to Munger.'],
                ['What about Tarapur or Haveli Kharagpur?',
                 'Both are reachable: Tarapur is about {town:munger:Tarapur} from AIIMS New Delhi and Haveli Kharagpur about {town:munger:Haveli Kharagpur}. Give the village and a landmark when you book.'],
                ['Do you also run Munger to Delhi?',
                 'Yes; the [[/ambulance/bihar/munger-to-delhi-ambulance/|Munger to Delhi ambulance]] page has the details.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/munger/', 'Ambulance service in Munger district'],
                ['/ambulance/bihar/munger-to-delhi-ambulance/', 'Munger to Delhi ambulance'],
                ['ambulance-service-delhi-to-lakhisarai', 'Delhi to Lakhisarai ambulance'],
                ['ambulance-service-delhi-to-bhagalpur', 'Delhi to Bhagalpur ambulance'],
                ['ambulance-service-delhi-to-khagaria', 'Delhi to Khagaria ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Moving a patient to Munger?',
        'text' => 'Give the desk the discharge date and the address in Munger district, and it will propose the ambulance, the crew and a time to leave.',
    ],
];
