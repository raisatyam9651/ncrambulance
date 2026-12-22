<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-sheikhpura/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 to Nasriganj, NH-120 to Daudnagar, NH-139 to Arwal,
 * NH-33 through Jehanabad and Bihar Sharif to Barbigha, NH-333A to Sheikhpura. Barbigha row is a block town.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-sheikhpura',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'sheikhpura',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Sheikhpura',
    'secondary' => ['Delhi to Sheikhpura ambulance', 'Delhi to Barbigha ambulance', 'dead body ambulance Delhi to Sheikhpura'],
    'title'     => 'Ambulance Service Delhi to Sheikhpura | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Sheikhpura ambulance, about 1,120 km by road via Bihar Sharif and Barbigha: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Sheikhpura',
    'crumb'     => 'Delhi to Sheikhpura',
    'dest_name' => 'Sheikhpura',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Sheikhpura district',
        'lead'    => 'Sheikhpura is about {km:sheikhpura} from AIIMS New Delhi by road, reached through Bihar Sharif and Barbigha. Plan for {hrs:sheikhpura} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Sheikhpura town, Barbigha and the villages of all six blocks.',
        'img'     => '/assets/img/routes/delhi-to-sheikhpura-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Sheikhpura through Prayagraj, Varanasi and Bihar Sharif',
        'chips'   => ['{km:sheikhpura} from AIIMS Delhi', 'Plan for {hrs:sheikhpura}', 'Sheikhpura and Barbigha', 'Oxygen planned for the trip', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Sheikhpura',
    ],
    'map' => ['road' => 'NH-333A', 'via' => 'via Jehanabad, Bihar Sharif, Barbigha'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Sheikhpura']],
        'offers' => ['Patient transfer ambulance from Delhi to Sheikhpura', 'ICU ambulance from Delhi to Sheikhpura', 'Dead body ambulance from Delhi to Sheikhpura'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'sheikhpura',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Sheikhpura by road',
            'facts_title' => 'Delhi to Sheikhpura at a glance',
            'facts' => [
                ['Distance', '{km:sheikhpura} from AIIMS New Delhi to Sheikhpura town'],
                ['Plan for', '{hrs:sheikhpura} with a patient on board (estimate)'],
                ['Route', 'Ganga Expressway and NH-19 to Dehri-on-Sone, then across the Sone and north to Arwal'],
                ['Through Nalanda', 'NH-33 via Jehanabad and Bihar Sharif to Barbigha'],
                ['Last stretch', 'NH-333A from Barbigha to Sheikhpura'],
            ],
            'paras' => [
                'The ambulance reaches Sheikhpura from the west, through Nalanda district. After NH-19 brings it into Bihar, it turns off at Dehri-on-Sone, crosses the Sone and follows NH-139 and NH-33 through Arwal, Jehanabad and Bihar Sharif to Barbigha, where NH-333A branches off for the short run into Sheikhpura.',
                'Everything after Dehri-on-Sone is on ordinary highways through towns and markets, where speeds are lower than on the expressway, so this last part takes a good share of the journey time.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'sheikhpura',
            'eyebrow' => 'Within Sheikhpura district',
            'h2' => 'Sheikhpura town, Barbigha and the blocks',
            'intro' => 'Sheikhpura district has six blocks: Sheikhpura, Barbigha, Ariari, Chewara, Ghatkusumbha and Shekhopur Sarai. When booking, a village name with its block is usually all the driver needs.',
            'paras' => [
                'Barbigha is on the way in, about {townhq:sheikhpura:Barbigha} before Sheikhpura, so a patient going there is dropped first.',
                'Villages in low-lying parts of the district can stay waterlogged for weeks after the monsoon; check the road to the house with the family before the ambulance leaves.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Sheikhpura',
            'h2' => 'Hospitals for patients going to Sheikhpura',
            'paras' => [
                'The district hospital is the Sadar Hospital in Sheikhpura. The closest government medical college is BMIMS at Pawapuri in neighbouring Nalanda district, about {care:sheikhpura:vims} away; Patna\'s hospitals mean a longer drive back west.',
            ],
            'list' => [
                'Sadar Hospital, Sheikhpura (district hospital)',
                'BMIMS (formerly VIMS), Pawapuri: about {care:sheikhpura:vims} from Sheikhpura',
                'PMCH, Patna: about {care:sheikhpura:pmch} from Sheikhpura',
                'JLNMCH, Bhagalpur: about {care:sheikhpura:jlnmch} from Sheikhpura',
            ],
            'note' => 'No hospital on this list has any arrangement with us. It is safest to have the admission confirmed before leaving Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Sheikhpura',
            'subs' => [
                ['h3' => 'Close to a full day', 'paras' => [
                    'At {hrs:sheikhpura}, this is close to a full day on the road. The desk suggests a departure time that brings the ambulance into Sheikhpura in daylight, and for a patient who tires easily, short breaks are built in along the way.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Patna airport is about {air:sheikhpura:pat} from Sheikhpura, and Deoghar airport, across the border in Jharkhand, about {air:sheikhpura:dgh}.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Sheikhpura',
            'paras' => [
                'A patient travelling this far should be settled and comfortable before the ambulance leaves; ask the ward for a final check of vital signs and the medicines for the journey. A patient transfer ambulance with oxygen suits most stable patients, and an ALS or ICU ambulance is for those the treating doctor wants monitored.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Sheikhpura',
            'paras' => [
                'The freezer-box ambulance takes about {hrs:sheikhpura} to reach Sheikhpura, so a body released in Delhi in the evening usually arrives in the afternoon or evening of the next day.',
                'Before setting off, check the [[ambulance-service-delhi-to-bihar#mortuary|list of documents]] on the Delhi to Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Sheikhpura ambulance enquiry',
            'dest_default' => 'Sheikhpura',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Sheikhpura ambulance: questions families ask',
            'items' => [
                ['How far is Sheikhpura from Delhi?',
                 'Around {km:sheikhpura} from AIIMS New Delhi; from IGI Airport, about {pick:sheikhpura:igi}.'],
                ['Which way does the ambulance go?',
                 'Through Dehri-on-Sone, Arwal, Jehanabad, Bihar Sharif and Barbigha. The driver may vary it with the traffic on the day.'],
                ['Is Barbigha on the way?',
                 'Yes. Barbigha is about {town:sheikhpura:Barbigha} from AIIMS New Delhi, shortly before Sheikhpura.'],
                ['What is the nearest large hospital?',
                 'BMIMS at Pawapuri, about {care:sheikhpura:vims} away, is the nearest government medical college.'],
                ['Can a patient be brought from Sheikhpura to Delhi?',
                 'Yes, through the [[/ambulance/bihar/sheikhpura-to-delhi-ambulance/|Sheikhpura to Delhi ambulance]] service.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/sheikhpura/', 'Ambulance service in Sheikhpura district'],
                ['/ambulance/bihar/sheikhpura-to-delhi-ambulance/', 'Sheikhpura to Delhi ambulance'],
                ['ambulance-service-delhi-to-nalanda', 'Delhi to Nalanda (Bihar Sharif) ambulance'],
                ['ambulance-service-delhi-to-lakhisarai', 'Delhi to Lakhisarai ambulance'],
                ['ambulance-service-delhi-to-jamui', 'Delhi to Jamui ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Sheikhpura?',
        'text' => 'Speak to the desk early, ideally the day before discharge, so the right vehicle is ready when the hospital lets the patient go.',
    ],
];
