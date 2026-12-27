<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-lucknow/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Ganga Expressway, then the last 49 km of the Agra–Lucknow Expressway. Via Agra 538 km
 * (variations-up.php).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-lucknow',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'lucknow',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Lucknow',
    'secondary' => ['Delhi to Lucknow ambulance', 'ICU ambulance Delhi to Lucknow', 'dead body ambulance Delhi to Lucknow'],
    'title'     => 'Ambulance Service Delhi to Lucknow | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Lucknow ambulance for discharge, ICU transfer to KGMU or SGPGI, and dead body transport. Vehicle and fare agreed before departure. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Lucknow',
    'crumb'     => 'Delhi to Lucknow',
    'dest_name' => 'Lucknow',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Lucknow district',
        'lead' => 'Lucknow is {km:lucknow} from AIIMS New Delhi, almost all of it on expressways, so a patient can leave Delhi after breakfast and be in a Lucknow ward the same evening. Allow {hrs:lucknow} with a patient on board.',
        'body' => 'Tell the desk on {phone} which Delhi hospital the patient is in and where in Lucknow they are going. We book the ambulance through a partner operator and settle the vehicle, the crew and the fare with you first.',
        'img' => '/assets/img/routes/delhi-to-lucknow-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Lucknow, Uttar Pradesh, by Expressways Ganga, then Agra–Lucknow',
        'chips' => ['{km:lucknow} by road', 'Same-day journey', 'KGMU and SGPGI transfers', 'ICU and ventilator'],
        'wa' => 'Hi, I need an ambulance from Delhi to Lucknow, Uttar Pradesh',
    ],
    'map' => ['road' => 'Expressways', 'via' => 'Ganga, then Agra–Lucknow'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Lucknow']],
        'offers' => ['Patient transfer ambulance from Delhi to Lucknow', 'ICU ambulance from Delhi to Lucknow', 'Dead body ambulance from Delhi to Lucknow'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'lucknow',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Lucknow by road',
            'facts_title' => 'Delhi to Lucknow at a glance',
            'facts' => [
                ['Distance', '{km:lucknow} from AIIMS New Delhi to central Lucknow'],
                ['Plan for', '{hrs:lucknow} with a patient on board (estimate)'],
                ['Main road', 'Ganga Expressway, then the last stretch of the Agra–Lucknow Expressway'],
                ['Older road', 'NH-44 to Agra and the full Agra–Lucknow Expressway, about 540 km'],
                ['City airport', 'Amausi, {air:lucknow:lko} from the centre'],
            ],
            'paras' => [
                'Until April 2026 nearly every ambulance to Lucknow went through Agra. The Ganga Expressway has changed that: the shorter road now leaves Delhi on the Meerut side, runs down past Budaun and Hardoi, and meets the Agra–Lucknow Expressway for the final 50 km or so into the city.',
                'The Agra road is still a sound choice from south Delhi, Faridabad or Gurugram when traffic towards Ghaziabad is bad. The operator picks between the two on the day.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'lucknow',
            'eyebrow' => 'Within Lucknow district',
            'h2' => 'Reaching the city, Malihabad, Mohanlalganj and Bakshi Ka Talab',
            'intro' => 'Lucknow is spread out, and the right entry road depends on which side of the city you need. Give the colony or the hospital gate, not only "Lucknow".',
            'paras' => [
                'Malihabad and Kakori lie on the western side, which the ambulance reaches before the city, so those drops are shorter than a trip to the centre. Mohanlalganj is on the Raebareli road to the south, and Bakshi Ka Talab on the Sitapur road to the north.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Lucknow',
            'h2' => 'Lucknow hospitals that take patients from Delhi',
            'paras' => [
                'Lucknow has the largest group of referral hospitals in Uttar Pradesh. Some patients come here for follow-up near home after surgery in Delhi; others are moved because a specialist bed has opened up.',
            ],
            'list' => [
                'King George\'s Medical University (KGMU), Chowk',
                'Sanjay Gandhi Postgraduate Institute (SGPGI), Raebareli Road: {care:lucknow:sgpgi} from the centre',
                'Dr Ram Manohar Lohia Institute of Medical Sciences, Gomti Nagar',
                'Kalyan Singh Super Speciality Cancer Institute, Chak Ganjaria',
                'Balrampur Hospital, Golaganj',
            ],
            'note' => 'These names are here to help you plan the drop. We have no tie-up with any of them, and a bed has to be arranged by the family or the treating doctors.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning a same-day trip to Lucknow',
            'subs' => [
                [
                    'h3' => 'When to leave',
                    'paras' => [
                        'Because the trip fits inside one day, the departure can follow the hospital\'s own timetable. Discharge papers in Delhi are often ready only in the afternoon; an ambulance leaving at 4 pm would usually reach Lucknow after midnight, so check that someone will be awake to receive the patient.',
                    ],
                ],
                [
                    'h3' => 'For a bed-to-bed transfer',
                    'paras' => [
                        'Ask the Lucknow hospital for the name of the accepting doctor and the exact entrance: trauma centre, emergency or ward block. At KGMU and SGPGI these are far apart, and a crew sent to the wrong gate loses time with the patient on the stretcher.',
                    ],
                ],
                [
                    'h3' => 'Road or air',
                    'paras' => [
                        'Lucknow has frequent scheduled flights, and airlines carry some stretcher patients with advance medical clearance. By the time clearance, two ground ambulances and airport waiting are added up, many families find the direct road journey simpler for a stable patient.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Choosing the ambulance for Lucknow',
            'paras' => [
                'A shorter journey widens the choice. Patients who would be advised against a 15-hour drive may still be cleared for this one, including some on a ventilator, but that is for the treating doctor to say. For a planned discharge, a stretcher, oxygen and an attendant are normally enough.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Taking a body from Delhi to Lucknow',
            'paras' => [
                'A mortuary van leaving Delhi by mid-morning generally reaches Lucknow before night, which lets the family hold the last rites the next morning. If relatives are gathering at the cremation ground or the kabristan instead of the house, send that location to the driver.',
                'Papers are the same as for any trip within the state; the list is in the [[ambulance-service-delhi-to-uttar-pradesh#mortuary|Uttar Pradesh dead body transport section]].',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Lucknow ambulance enquiry', 'dest_default' => 'Lucknow'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Lucknow ambulance: your questions',
            'items' => [
                [
                    'How many kilometres is Lucknow from Delhi for an ambulance?',
                    '{km:lucknow} from AIIMS New Delhi by the Ganga Expressway. From Noida Sector 18 it is {pick:lucknow:noida}.',
                ],
                [
                    'Can a patient reach Lucknow the same day?',
                    'Yes, in most cases. At {hrs:lucknow}, a morning departure from Delhi means an evening arrival, unless fog or a hospital delay intervenes.',
                ],
                [
                    'Which is better, the Agra route or the Ganga Expressway?',
                    'The Ganga Expressway route is about 40 km shorter from AIIMS. From Faridabad or Gurugram the difference is smaller, and the driver may prefer Agra.',
                ],
                ['Can you drop the patient directly at SGPGI?', 'Yes, once SGPGI has confirmed the admission. It stands on Raebareli Road in the south of the city.'],
                [
                    'We need to bring a patient from Lucknow to Delhi. Is that possible?',
                    'Yes. That direction is covered on the [[/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/|Lucknow to Delhi ambulance]] page.',
                ],
            ],
        ],
        [
            'type' => 'links',
            'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-uttar-pradesh', 'Delhi to Uttar Pradesh ambulance: routes and distances'],
                ['/ambulance/uttar-pradesh/lucknow/', 'Ambulance service in Lucknow district'],
                ['/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/', 'Lucknow to Delhi ambulance'],
                ['ambulance-service-delhi-to-prayagraj', 'Delhi to Prayagraj ambulance'],
                ['ambulance-service-delhi-to-basti', 'Delhi to Basti ambulance'],
                ['ambulance-service-delhi-to-gorakhpur', 'Delhi to Gorakhpur ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Moving a patient to Lucknow this week?',
        'text' => 'Send the discharge summary on WhatsApp. The desk will tell you which level of ambulance fits and what it will cost before you decide.',
    ],
];
