<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-jamui/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 to Daudnagar, NH-139 to Arwal,
 * NH-33 via Jehanabad and Bihar Sharif to Barbigha, NH-333A via Sheikhpura and Sikandra to Jamui.
 * Government medical college for Jamui under construction (Aug 2026 state list): described as not yet open.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-jamui',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'jamui',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-31',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Jamui',
    'secondary' => ['Delhi to Jamui ambulance', 'Delhi to Jhajha ambulance', 'dead body ambulance Delhi to Jamui'],
    'title'     => 'Ambulance Service Delhi to Jamui | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Jamui ambulance, about 1,170 km via Sheikhpura: patient transfer, ICU and dead body ambulances to Jamui, Jhajha and Chakai. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Jamui',
    'crumb'     => 'Delhi to Jamui',
    'dest_name' => 'Jamui',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Jamui district',
        'lead'    => 'Jamui is about {km:jamui} from AIIMS New Delhi by road, on Bihar\'s southern edge next to Jharkhand. Plan for {hrs:jamui} with a patient on board. We arrange ambulances from Delhi NCR to Jamui town, Sikandra, Jhajha, Chakai and the forest and hill villages of the district.',
        'body'    => 'Before a vehicle is booked, the desk needs the pickup in Delhi, the village or town in Jamui and an idea of the patient\'s condition; send these on WhatsApp to {phone} or call. The ambulance comes from a partner operator.',
        'img'     => '/assets/img/routes/delhi-to-jamui-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Jamui through Prayagraj, Varanasi and Bihar Sharif',
        'chips'   => ['{km:jamui} from AIIMS Delhi', 'Plan for {hrs:jamui}', 'Jamui, Jhajha, Chakai', 'ALS and ICU', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Jamui',
    ],
    'map' => ['road' => 'NH-333A', 'via' => 'via Bihar Sharif and Sheikhpura'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Jamui']],
        'offers' => ['Patient transfer ambulance from Delhi to Jamui', 'ICU ambulance from Delhi to Jamui', 'Dead body ambulance from Delhi to Jamui'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'jamui',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Jamui by road',
            'facts_title' => 'Delhi to Jamui at a glance',
            'facts' => [
                ['Distance', '{km:jamui} from AIIMS New Delhi to Jamui town'],
                ['Plan for', '{hrs:jamui} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, then through Arwal, Jehanabad and Bihar Sharif'],
                ['Last stretch', 'NH-333A from Barbigha through Sheikhpura and Sikandra to Jamui'],
                ['Beyond Jamui', 'Jhajha and Chakai, towards the Jharkhand border'],
            ],
            'paras' => [
                'Jamui is reached through Nalanda rather than Patna. The ambulance leaves NH-19 at Dehri-on-Sone, crosses the Sone, runs through Arwal and Jehanabad to Bihar Sharif, and at Barbigha turns south-east on NH-333A through Sheikhpura and Sikandra to Jamui.',
                'The final part of the route passes through smaller towns and markets, so leave enough daylight for it, particularly if the house is beyond Jamui in the hillier south.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'jamui',
            'eyebrow' => 'Within Jamui district',
            'h2' => 'Jamui town, Sikandra, Jhajha and Chakai',
            'intro' => 'Jamui\'s blocks run from Sikandra in the north to Jhajha, Sono and Chakai in the hilly south. Distances to three block towns are in the table.',
            'paras' => [
                'Sikandra comes about {townhq:jamui:Sikandra} before Jamui on the way in. Jhajha, about {townhq:jamui:Jhajha} beyond Jamui, and Chakai, about {townhq:jamui:Chakai}, are reached through the town.',
                'Some villages in the forested south have narrow approach roads. If the house is far from a paved road, mention it so the operator can plan the last stretch.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Jamui',
            'h2' => 'Hospitals for patients going to Jamui',
            'paras' => [
                'Jamui\'s Sadar Hospital is the district hospital. A government medical college for Jamui is being built but is not yet open, so families needing specialist care look to Pawapuri, Bhagalpur or Patna.',
            ],
            'list' => [
                'Sadar Hospital, Jamui (district hospital)',
                'BMIMS (formerly VIMS), Pawapuri: about {care:jamui:vims} from Jamui',
                'JLNMCH, Bhagalpur: about {care:jamui:jlnmch} from Jamui',
                'PMCH, Patna: about {care:jamui:pmch} from Jamui',
            ],
            'note' => 'The hospitals are listed as a guide only and none is connected with us. Confirm that a bed is free before the long drive.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Jamui',
            'subs' => [
                ['h3' => 'Nearly a day on the road', 'paras' => [
                    'At {hrs:jamui}, Jamui is close to a full day from Delhi. The desk usually suggests leaving in the afternoon or evening so the ambulance arrives in daylight.',
                ]],
                ['h3' => 'In the rains', 'paras' => [
                    'In the monsoon, ask someone at home whether the road to the house is open, especially in the hillier south of the district.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Deoghar airport in Jharkhand is the nearest, about {air:jamui:dgh} from Jamui; Gaya and Patna airports are about {air:jamui:gay} and {air:jamui:pat} away.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Jamui',
            'paras' => [
                'On a trip of this length, oxygen supply is the first thing to plan. Tell the desk the flow rate the patient is on, so enough cylinders are carried for {hrs:jamui} with a margin. For a patient who needs monitoring, the treating doctor chooses between an ALS and an ICU ambulance.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Jamui',
            'paras' => [
                'A body travelling to Jamui spends about {hrs:jamui} in the freezer-box ambulance. Many families want the cremation to take place before sunset, and the desk can work out a departure time from Delhi with that in mind.',
                'For papers to carry, see [[ambulance-service-delhi-to-bihar#mortuary|the dead body ambulance notes]] on the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Jamui ambulance enquiry',
            'dest_default' => 'Jamui',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Jamui ambulance: questions families ask',
            'items' => [
                ['What is the road distance to Jamui?',
                 'About {km:jamui} from AIIMS New Delhi, about {pick:jamui:noida} from Noida Sector 18 and about {pick:jamui:anand-vihar} from Anand Vihar.'],
                ['Can the ambulance reach Jhajha or Chakai?',
                 'Yes. Jhajha is about {town:jamui:Jhajha} from AIIMS New Delhi and Chakai about {town:jamui:Chakai}; plan for {townhrs:jamui:Chakai} to Chakai.'],
                ['Is there a medical college in Jamui?',
                 'One is under construction and not yet open. The nearest working government medical colleges are BMIMS at Pawapuri and JLNMCH in Bhagalpur.'],
                ['Would flying be quicker?',
                 'Deoghar airport is about {air:jamui:dgh} from Jamui. For a patient too unwell for a long road trip, an air ambulance there with a road ambulance for the last leg is an option to discuss with the desk.'],
                ['Can you arrange a Jamui to Delhi ambulance?',
                 'Yes; that direction is on the [[/ambulance/bihar/jamui-to-delhi-ambulance/|Jamui to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/jamui/', 'Ambulance service in Jamui district'],
                ['/ambulance/bihar/jamui-to-delhi-ambulance/', 'Jamui to Delhi ambulance'],
                ['ambulance-service-delhi-to-sheikhpura', 'Delhi to Sheikhpura ambulance'],
                ['ambulance-service-delhi-to-banka', 'Delhi to Banka ambulance'],
                ['ambulance-service-delhi-to-munger', 'Delhi to Munger ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning to bring a patient back to Jamui?',
        'text' => 'The sooner the desk knows the discharge date, the easier it is to arrange the right vehicle for a trip of this length.',
    ],
];
