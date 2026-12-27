<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-ballia/
 * Distances: uttar-pradesh.php / uttar-pradesh-measured.php (OSRM, 27 Dec 2026).
 * Route: Purvanchal Expressway, NH-128B past Mau. Ghazipur–Ballia greenfield road: first 34 km open for trial
 * from 1 Oct 2026; opening of the Ballia section not confirmed on 27 Dec 2026, so the page does not promise it.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-ballia',
    'type'      => 'district',
    'state'     => 'uttar-pradesh',
    'place'     => 'ballia',
    'parents'   => ['ambulance-service-delhi-to-uttar-pradesh'],
    'aliases'   => [],
    'status'    => 'draft',
    'index'     => true,
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Ballia',
    'secondary' => ['Delhi to Ballia ambulance', 'ambulance Delhi to Rasra', 'dead body ambulance Delhi to Ballia'],
    'title'     => 'Ambulance Service Delhi to Ballia | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Ballia ambulance to UP\'s easternmost district: Rasra, Bansdih, Belthara Road and Bairia. Oxygen, ICU and mortuary vans. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Ballia',
    'crumb'     => 'Delhi to Ballia',
    'dest_name' => 'Ballia',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Ballia district',
        'lead' => 'Ballia is as far east as Uttar Pradesh goes, between the Ganga and the Ghaghara on the Bihar border. It is {km:ballia} from AIIMS New Delhi and the longest of the Purvanchal trips we arrange: allow {hrs:ballia} with a patient.',
        'body' => 'On a journey of this length the preparation matters as much as the vehicle. Speak to the desk on {phone}; we go through oxygen, crew, halts and the last few kilometres with you, then book a partner ambulance at an agreed fare.',
        'img' => '/assets/img/routes/delhi-to-ballia-route-map.webp',
        'img_w' => 1000,
        'img_h' => 825,
        'map' => true,
        'alt' => 'Map of the ambulance route from Delhi to Ballia, Uttar Pradesh, by NH-128B after the Purvanchal Exp.',
        'chips' => ['{km:ballia} by road', 'Rasra, Bansdih, Bairia', 'Two-driver request', 'Freezer van'],
        'wa' => 'Hi, I need an ambulance from Delhi to Ballia, Uttar Pradesh',
    ],
    'map' => ['road' => 'NH-128B', 'via' => 'after the Purvanchal Exp.'],

    'schema' => [
        'area' => [['City', 'Delhi'], ['City', 'Ballia']],
        'offers' => ['Patient transfer ambulance from Delhi to Ballia', 'ICU ambulance from Delhi to Ballia', 'Dead body ambulance from Delhi to Ballia'],
    ],

    'blocks' => [
        [
            'type' => 'route',
            'id' => 'route',
            'place' => 'ballia',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Ballia: expressway, then NH-128B',
            'facts_title' => 'Delhi to Ballia at a glance',
            'facts' => [
                ['Distance', '{km:ballia} from AIIMS New Delhi to Ballia town'],
                ['Plan for', '{hrs:ballia} with a patient on board (estimate)'],
                ['Road', 'Expressways through Lucknow to the Mau turn-off, then NH-128B'],
                ['Slowest part', 'The last 80 km or so, from the expressway to Ballia'],
                ['Nearest flights', 'Gorakhpur, {air:ballia:gop}; Varanasi, {air:ballia:vns}'],
            ],
            'paras' => [
                'For about nine-tenths of the way the ambulance is on expressways and national highways of good width. The remaining part, on NH-128B past Mau, passes through bazaars where tractors, e-rickshaws and parked trucks slow everything down.',
                'A new greenfield road from Ghazipur to Ballia and Manjhi is being opened in stages: the first section, in Ghazipur district, was opened for trial traffic in October 2026. When the Ballia section is running, drivers will be able to use it. Until then we plan on NH-128B.',
            ],
        ],
        [
            'type' => 'towns',
            'id' => 'towns',
            'place' => 'ballia',
            'eyebrow' => 'Within Ballia district',
            'h2' => 'Rasra, Belthara Road, Sikanderpur, Bansdih and Bairia',
            'intro' => 'Distances inside Ballia are long because the district is a narrow strip between two rivers. The tehsil name changes the route by up to an hour.',
            'paras' => [
                'Rasra and Belthara Road are in the west, so the ambulance reaches them before Ballia town. Bansdih and Sikanderpur are on the Ghaghara side. Bairia is the far end: {townhq:ballia:Bairia} past Ballia and {town:ballia:Bairia} from AIIMS, close to the bridge into Chhapra.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Ballia',
            'h2' => 'Medical care after reaching Ballia',
            'paras' => [
                'Most patients on this route are going home, not to another ward. If treatment has to continue, find out before leaving Delhi which hospital will see the patient, because the big referral centres are two to four hours from Ballia.',
            ],
            'list' => [
                'District Hospital, Ballia',
                'Government Medical College & Super Facility Hospital, Azamgarh: {care:ballia:gmc-azamgarh} from Ballia',
                'AIIMS Gorakhpur: {care:ballia:aiims-gkp} from Ballia',
                'Sir Sunderlal Hospital, BHU, Varanasi: {care:ballia:ims-bhu} from Ballia',
            ],
            'note' => 'Distances are by road. We do not represent any of these hospitals. For a patient who may need intensive care again, consider stopping at Varanasi or Gorakhpur instead.',
        ],
        [
            'type' => 'prose',
            'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'A long trip with a patient: what to arrange',
            'subs' => [
                [
                    'h3' => 'Crew and rest',
                    'paras' => [
                        'Ask whether the operator is sending a second driver. If not, agree on a rest halt. A patient lying on one side for this long also needs turning every two hours or so; ask the ward nurse to show a relative how it is done.',
                    ],
                ],
                [
                    'h3' => 'Flood season',
                    'paras' => [
                        'Between July and September the Ganga and the Ghaghara erode their banks and flood low villages in Bairia, Bansdih and Belthara Road tehsils. If the road to the house is under water, name a relative\'s home or a hospital on higher ground as the drop.',
                    ],
                ],
                [
                    'h3' => 'Chhath and wedding months',
                    'paras' => [
                        'Traffic from Delhi to Ballia rises sharply before Chhath and Holi, and suitable vehicles get booked early. Two or three days\' notice makes a real difference in those weeks.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'types-compact',
            'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'How much ambulance does this journey need?',
            'paras' => [
                'More than a short one would. A patient who is fine on a ward today still faces {hrs:ballia} in a moving vehicle, so for anyone recently out of intensive care we suggest discussing an ALS ambulance with a paramedic, even when a basic one would do for Lucknow.',
            ],
        ],
        [
            'type' => 'prose',
            'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body back to Ballia',
            'paras' => [
                'Families usually want the van to go to the village first and then to the Ganga ghat. Tell the desk the name of the ghat, for example in Ballia town or near Bairia, and whether the road down to it is motorable.',
                'The papers needed are the same across the state: [[ambulance-service-delhi-to-uttar-pradesh#mortuary|read the checklist]] before going to the mortuary.',
            ],
        ],
        ['type' => 'enquiry', 'id' => 'enquiry', 'eyebrow' => 'Enquiry', 'h2' => 'Send a Delhi to Ballia ambulance enquiry', 'dest_default' => 'Ballia'],
        [
            'type' => 'faq',
            'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Ballia ambulance: questions and answers',
            'items' => [
                ['How far is Ballia from Delhi by ambulance?', '{km:ballia} from AIIMS New Delhi to Ballia town; Rasra is nearer at {town:ballia:Rasra}.'],
                ['How long does it take?', 'Plan for {hrs:ballia}. A 5 pm departure usually means arrival between 8 and 10 in the morning.'],
                [
                    'Is the new Ghazipur to Ballia expressway open?',
                    'Only partly, as far as we could confirm in December 2026. The desk asks the driver which road is in use on the day.',
                ],
                [
                    'Can you drop a patient across the border in Chhapra?',
                    'Yes. That is a separate route: [[ambulance-service-delhi-to-chhapra|Delhi to Chhapra ambulance]].',
                ],
                [
                    'Can a patient be brought from Ballia to Delhi?',
                    'Yes, please see [[/ambulance/uttar-pradesh/ballia-to-delhi-ambulance/|Ballia to Delhi ambulance]].',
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
                ['/ambulance/uttar-pradesh/ballia/', 'Ambulance service in Ballia district'],
                ['/ambulance/uttar-pradesh/ballia-to-delhi-ambulance/', 'Ballia to Delhi ambulance'],
                ['ambulance-service-delhi-to-mau', 'Delhi to Mau ambulance'],
                ['ambulance-service-delhi-to-ghazipur', 'Delhi to Ghazipur ambulance'],
                ['ambulance-service-delhi-to-azamgarh', 'Delhi to Azamgarh ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2' => 'Long way to Ballia? Start with a phone call',
        'text' => 'We will tell you plainly whether the road journey looks reasonable for this patient, and what to ask the doctor first.',
    ],
];
