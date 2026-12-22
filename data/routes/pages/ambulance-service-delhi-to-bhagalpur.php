<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-bhagalpur/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route (OSRM): expressways, NH-922
 * through Arrah to Patna, then along the south bank of the Ganga past Mokama, Lakhisarai, Munger and Sultanganj.
 * Vikramshila Setu (Bhagalpur–Naugachhia): deck collapse May 2026, closed to vehicles from about Oct 2026, reopening
 * targeted around Feb 2027; OSRM/OpenStreetMap routes Bhagalpur–Naugachhia the long way (about 150 km).
 * Purnia airport / GMC Purnia distances from Bhagalpur not used: they cross the closed bridge and the measurement
 * could not be confirmed. Bhagalpur airport has no scheduled flights.
 * Subdivisions: Bhagalpur Sadar, Kahalgaon, Naugachhia. Sultanganj listed as an extra town.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-bhagalpur',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'bhagalpur',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-23',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Bhagalpur',
    'secondary' => ['Delhi to Bhagalpur ambulance', 'Delhi to Kahalgaon ambulance', 'Delhi to Naugachhia ambulance', 'dead body ambulance Delhi to Bhagalpur'],
    'title'     => 'Ambulance Service Delhi to Bhagalpur | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Bhagalpur ambulance, about 1,220 km via Munger: patient transfer, ICU and dead body ambulances to Bhagalpur, JLNMCH and Kahalgaon. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Bhagalpur',
    'crumb'     => 'Delhi to Bhagalpur',
    'dest_name' => 'Bhagalpur',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Bhagalpur district',
        'lead'    => 'Bhagalpur is about {km:bhagalpur} from AIIMS New Delhi by road. From Patna the ambulance follows the south bank of the Ganga through Mokama, Lakhisarai, Munger and Sultanganj. Plan for {hrs:bhagalpur} with a patient on board.',
        'body'    => 'Reach the desk on {phone}, by call or WhatsApp, with the Delhi hospital, the destination in Bhagalpur district and a short note on the patient. Ambulances come from partner operators; the vehicle, crew and fare are agreed before departure.',
        'img'     => '/assets/img/routes/delhi-to-bhagalpur-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Bhagalpur through Lucknow, Patna and Munger',
        'chips'   => ['{km:bhagalpur} from AIIMS Delhi', 'Plan for {hrs:bhagalpur}', 'Bhagalpur, Kahalgaon, Sultanganj', 'Transfers to JLNMCH', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Bhagalpur',
    ],
    'map' => ['road' => 'Purvanchal Exp.', 'via' => 'via Patna, Munger, Sultanganj'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Bhagalpur']],
        'offers' => ['Patient transfer ambulance from Delhi to Bhagalpur', 'ICU ambulance from Delhi to Bhagalpur', 'Dead body ambulance from Delhi to Bhagalpur'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'bhagalpur',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Bhagalpur by road',
            'facts_title' => 'Delhi to Bhagalpur at a glance',
            'facts' => [
                ['Distance', '{km:bhagalpur} from AIIMS New Delhi to Bhagalpur city'],
                ['Plan for', '{hrs:bhagalpur} with a patient on board (estimate)'],
                ['Route', 'Ganga, Agra–Lucknow and Purvanchal Expressways; NH-922 from Buxar through Arrah to Patna'],
                ['After Patna', 'South bank of the Ganga through Mokama, Lakhisarai, Munger and Sultanganj'],
                ['Vikramshila Setu', 'Closed to vehicles since about October 2026; not needed for this route'],
            ],
            'paras' => [
                'Bhagalpur is on the south bank of the Ganga, and the fastest road from Delhi stays on that side after Patna. The ambulance crosses Uttar Pradesh on the expressways, enters Bihar at Buxar, follows NH-922 to Patna and then runs east past Mokama, Lakhisarai and Munger, reaching Sultanganj before Bhagalpur.',
                'Vikramshila Setu, the bridge that links Bhagalpur with Naugachhia on the north bank, has been closed to vehicles since about October 2026, after part of its deck collapsed in May 2026. Reopening is targeted for around February 2027, but until it reopens the bridge cannot be part of any plan. The Delhi to Bhagalpur route does not use it, so it is not affected; trips to the north bank of the district are.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'bhagalpur',
            'eyebrow' => 'Within Bhagalpur district',
            'h2' => 'Bhagalpur, Kahalgaon, Sultanganj and Naugachhia',
            'intro' => 'Bhagalpur district has three subdivisions: Bhagalpur Sadar, Kahalgaon and Naugachhia. Sultanganj, which the ambulance passes on the way in, is listed too.',
            'labels' => ['Naugachhia' => 'Naugachhia (north bank; bridge closed)'],
            'paras' => [
                'Sultanganj is about {townhq:bhagalpur:Sultanganj} west of Bhagalpur and Kahalgaon about {townhq:bhagalpur:Kahalgaon} to the east, both on the south bank.',
                'Naugachhia is the exception. With Vikramshila Setu closed, it is about {townhq:bhagalpur:Naugachhia} from Bhagalpur by road today, so an ambulance from Delhi does not go through Bhagalpur at all: it crosses the Ganga at Mokama and follows the north-bank road to Naugachhia, about {town:bhagalpur:Naugachhia} from AIIMS New Delhi. A ferry runs between the two banks, but the ambulance plans its route by road.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Bhagalpur',
            'h2' => 'Hospitals for patients going to Bhagalpur',
            'paras' => [
                'Bhagalpur has a government teaching hospital, Jawaharlal Nehru Medical College & Hospital (JLNMCH) at Mayaganj, as well as the Sadar Hospital. If the patient is going into JLNMCH rather than home, tell the desk the department, so the crew hands over to the right ward.',
            ],
            'list' => [
                'JLNMCH, Mayaganj, Bhagalpur (government medical college)',
                'Sadar Hospital, Bhagalpur (district hospital)',
                'AIIMS Patna, Phulwari Sharif: about {care:bhagalpur:aiims-patna} from Bhagalpur',
            ],
            'note' => 'We are not linked to JLNMCH or any other hospital; this is for orientation. For a transfer, the receiving department should confirm the bed before the patient leaves Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Bhagalpur',
            'subs' => [
                ['h3' => 'A full day on the road', 'paras' => [
                    'At {hrs:bhagalpur}, the trip covers a night and most of the next day. The slow part is through and beyond Patna, and the desk picks a departure time with that in mind.',
                ]],
                ['h3' => 'Shravani Mela at Sultanganj', 'paras' => [
                    'In the month of Shravan (July–August), very large numbers of pilgrims gather at Sultanganj to collect Ganga water for Deoghar. Traffic around the town can be slow in those weeks, and the desk allows for it.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Bhagalpur\'s airport has no scheduled flights. Deoghar airport is about {air:bhagalpur:dgh} from Bhagalpur by road and Patna airport about {air:bhagalpur:pat}; a critical patient can fly to one of them and complete the trip by road ambulance.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Bhagalpur',
            'paras' => [
                'A transfer from a Delhi hospital into JLNMCH is a hospital-to-hospital move, and the patient usually needs the same support on the road as in the ward: an ALS, ICU or ventilator ambulance, chosen with the treating doctor. A patient going home in a stable condition is usually comfortable in a patient transfer ambulance with oxygen.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Bhagalpur',
            'paras' => [
                'A freezer-box ambulance reaches Bhagalpur in about {hrs:bhagalpur}. For a family on the north bank, around Naugachhia, the ambulance goes by the north-bank road while the bridge is closed, so give the exact village when you book.',
                'Before leaving Delhi, check the papers against the [[ambulance-service-delhi-to-bihar#mortuary|document list on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Bhagalpur ambulance enquiry',
            'dest_default' => 'Bhagalpur',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Bhagalpur ambulance: questions families ask',
            'items' => [
                ['What is the distance from Delhi to Bhagalpur by road?',
                 'About {km:bhagalpur} from AIIMS New Delhi. From Noida Sector 18 it is about {pick:bhagalpur:noida}, and from Medanta in Gurugram about {pick:bhagalpur:medanta}.'],
                ['Is Vikramshila Setu open?',
                 'Not to vehicles. It has been closed since about October 2026, and reopening is targeted for around February 2027. The road from Delhi to Bhagalpur does not use it.'],
                ['Can the ambulance go to Naugachhia?',
                 'Yes, by the north bank: about {town:bhagalpur:Naugachhia} from AIIMS New Delhi, crossing the Ganga at Mokama. While the bridge is closed, going there through Bhagalpur would add a long detour.'],
                ['Can you transfer a patient directly to JLNMCH?',
                 'Yes, once the hospital has confirmed the admission. Share the referral letter and the receiving department\'s contact with the desk.'],
                ['Do you arrange Bhagalpur to Delhi ambulances?',
                 'Yes; see the [[/ambulance/bihar/bhagalpur-to-delhi-ambulance/|Bhagalpur to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/bhagalpur/', 'Ambulance service in Bhagalpur district'],
                ['/ambulance/bihar/bhagalpur-to-delhi-ambulance/', 'Bhagalpur to Delhi ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
                ['ambulance-service-delhi-to-banka', 'Delhi to Banka ambulance'],
                ['ambulance-service-delhi-to-katihar', 'Delhi to Katihar ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Transferring a patient to Bhagalpur?',
        'text' => 'Call with the discharge or transfer date; the desk will plan the route by the right bank of the Ganga and match the crew to the patient.',
    ],
];
