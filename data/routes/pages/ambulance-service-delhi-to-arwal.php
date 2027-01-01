<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-arwal/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 across the Sone to Daudnagar,
 * NH-139 north to Arwal. Town rows Karpi and Kurtha are block towns.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-arwal',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'arwal',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2027-01-02',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Arwal',
    'secondary' => ['Delhi to Arwal ambulance', 'Delhi to Kurtha ambulance', 'dead body ambulance Delhi to Arwal'],
    'title'     => 'Ambulance Service Delhi to Arwal | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Arwal ambulance, about 990 km via Dehri and Daudnagar: patient transfer, ICU and dead body ambulances to Arwal, Kurtha and Karpi. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Arwal',
    'crumb'     => 'Delhi to Arwal',
    'dest_name' => 'Arwal',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Arwal district',
        'lead'    => 'Arwal stands on the east bank of the Sone, about {km:arwal} from AIIMS New Delhi by road. Plan for {hrs:arwal} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Arwal town and the villages of Kurtha, Karpi, Kaler and the other blocks.',
        'img'     => '/assets/img/routes/delhi-to-arwal-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Arwal through Prayagraj and Varanasi',
        'chips'   => ['{km:arwal} from AIIMS Delhi', 'Plan for {hrs:arwal}', 'Kurtha, Karpi, Kaler', 'Oxygen on board', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Arwal',
    ],
    'map' => ['road' => 'NH-139', 'via' => 'via Dehri, Nasriganj and Daudnagar'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Arwal']],
        'offers' => ['Patient transfer ambulance from Delhi to Arwal', 'ICU ambulance from Delhi to Arwal', 'Dead body ambulance from Delhi to Arwal'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'arwal',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Arwal by road',
            'facts_title' => 'Delhi to Arwal at a glance',
            'facts' => [
                ['Distance', '{km:arwal} from AIIMS New Delhi to Arwal town'],
                ['Plan for', '{hrs:arwal} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway, then NH-19 past Varanasi to Dehri-on-Sone'],
                ['Crosses the Sone', 'From Nasriganj to Daudnagar'],
                ['Last stretch', 'NH-139 north from Daudnagar to Arwal'],
            ],
            'paras' => [
                'From Delhi, Arwal is reached up the Sone valley rather than through Patna. After the Ganga Expressway and NH-19 bring the ambulance into Bihar at Karmnasa, it leaves the highway at Dehri-on-Sone, follows the west bank north to Nasriganj, crosses to Daudnagar and takes NH-139 the rest of the way to Arwal.',
                'By road, Arwal is closer to Delhi than Patna, Gaya or Jehanabad, which makes it one of the shorter trips into central Bihar.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'arwal',
            'eyebrow' => 'Within Arwal district',
            'h2' => 'Arwal town, Kurtha and Karpi',
            'intro' => 'Arwal is a small district with five blocks: Arwal, Kaler, Karpi, Kurtha and Sonbhadra Banshi Suryapur. For a village drop, the name of the panchayat and the phone number of someone at the house help on the final stretch.',
            'paras' => [
                'Karpi lies about {townhq:arwal:Karpi} from Arwal and Kurtha about {townhq:arwal:Kurtha}, both to the south-east towards Jehanabad. Kurtha is reached through Arwal, while for Karpi the fastest road turns off before the town.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Arwal',
            'h2' => 'Hospitals for patients going to Arwal',
            'paras' => [
                'Arwal\'s district hospital is the Sadar Hospital in the town. For anything beyond it, AIIMS Patna at Phulwari Sharif is the closest of the large hospitals, about {care:arwal:aiims-patna} away.',
            ],
            'list' => [
                'Sadar Hospital, Arwal (district hospital)',
                'AIIMS Patna, Phulwari Sharif: about {care:arwal:aiims-patna} from Arwal',
                'IGIMS, Patna: about {care:arwal:igims} from Arwal',
                'PMCH, Patna: about {care:arwal:pmch} from Arwal',
                'ANMMCH, Gaya: about {care:arwal:anmmch} from Arwal',
            ],
            'note' => 'This list is for orientation and implies no arrangement with any hospital. Please book the bed yourself before the patient travels.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Arwal',
            'subs' => [
                ['h3' => 'When to set off', 'paras' => [
                    'Arwal is about {hrs:arwal} away. If the ambulance leaves Delhi after an afternoon discharge, it should reach Arwal the next morning or around midday.',
                ]],
                ['h3' => 'Fog', 'paras' => [
                    'From December to February, fog over the Ganga plain slows the expressway part of the trip and can add hours. The desk keeps in touch with the driver and tells the family about any delay.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport is about {air:arwal:pat} from Arwal and is the nearest one with regular flights from Delhi.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Arwal',
            'paras' => [
                'For the trip to Arwal most families book a patient transfer ambulance with oxygen. Ask for an ALS ambulance if the patient has a heart condition or needs a monitor, and for an ICU or ventilator ambulance only on the treating doctor\'s advice.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Arwal',
            'paras' => [
                'A body reaches Arwal from Delhi in about {hrs:arwal} in a freezer-box ambulance. Tell the driver whether to go to the house or straight to the place of cremation, and how many relatives will ride along; there is room for one or two.',
                'What to carry: [[ambulance-service-delhi-to-bihar#mortuary|the papers listed on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Arwal ambulance enquiry',
            'dest_default' => 'Arwal',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Arwal ambulance: questions families ask',
            'items' => [
                ['How far is Arwal from Delhi?',
                 'About {km:arwal} by road from AIIMS New Delhi, and about {pick:arwal:noida} from Noida Sector 18.'],
                ['Is Arwal on the way to Patna?',
                 'Not on the fastest road. Patna is reached from the west through Buxar and Ara, while Arwal is reached up the Sone valley from Dehri-on-Sone. By road, Patna\'s PMCH is about {care:arwal:pmch} from Arwal.'],
                ['Can the ambulance go to Kurtha?',
                 'Yes. Kurtha is about {town:arwal:Kurtha} from AIIMS New Delhi, beyond Arwal towards Jehanabad.'],
                ['What if the patient needs a hospital rather than home?',
                 'AIIMS Patna is the nearest large hospital, about {care:arwal:aiims-patna} from Arwal. The ambulance can go straight there once the hospital has agreed to admit the patient.'],
                ['Can you bring a patient from Arwal to Delhi?',
                 'Yes, the same desk arranges it: see [[/ambulance/bihar/arwal-to-delhi-ambulance/|Arwal to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/arwal/', 'Ambulance service in Arwal district'],
                ['/ambulance/bihar/arwal-to-delhi-ambulance/', 'Arwal to Delhi ambulance'],
                ['ambulance-service-delhi-to-jehanabad', 'Delhi to Jehanabad ambulance'],
                ['ambulance-service-delhi-to-aurangabad-bihar', 'Delhi to Aurangabad (Bihar) ambulance'],
                ['ambulance-service-delhi-to-patna', 'Delhi to Patna ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Arranging the trip home to Arwal?',
        'text' => 'Let the desk know the discharge date and how the patient is managing; it will line up a suitable ambulance and crew.',
    ],
];
