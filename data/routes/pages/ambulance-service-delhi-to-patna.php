<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-patna/
 * Facts: distances from data/routes/destinations/bihar.php and bihar-measured.php (OSRM, Dec 2026).
 * Hospitals named for orientation only (no tie-ups). Variation distances from the hub's variations data.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-patna',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'patna',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-22',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Patna',
    'secondary' => ['Delhi to Patna ambulance', 'AIIMS Delhi to AIIMS Patna ambulance', 'ICU ambulance Delhi to Patna', 'dead body ambulance Delhi to Patna'],
    'title'     => 'Ambulance Service Delhi to Patna | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Patna ambulance, about 1,010 km by road: patient transfer, ICU, ventilator and dead body ambulances to AIIMS Patna, IGIMS and PMCH. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Patna',
    'crumb'     => 'Delhi to Patna',
    'dest_name' => 'Patna',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Patna, Bihar',
        'lead'    => 'From AIIMS New Delhi to Patna is about {km:patna} by road, most of it on the Ganga and Purvanchal Expressways before the last stretch through Buxar and Arrah. Plan for {hrs:patna} with a patient on board. We arrange the ambulance from any hospital or home in Delhi NCR to any hospital, house or ghat in Patna district.',
        'body'    => 'Call or WhatsApp {phone} with the pickup ward or address, where in Patna the patient is going and how they are today. We are a booking and dispatch helpline: a partner operator provides the ambulance, and the vehicle, crew and fare are confirmed with you before it leaves Delhi.',
        'img'     => '/assets/img/routes/delhi-to-patna-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Patna through Lucknow and Buxar, about 1,010 km',
        'chips'   => ['{km:patna} from AIIMS Delhi', 'Plan for {hrs:patna}', 'AIIMS Patna, IGIMS, PMCH', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Patna',
    ],
    'map' => ['road' => 'NH-922', 'via' => 'via Buxar, Arrah and Bihta'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Patna']],
        'offers' => ['Patient transfer ambulance from Delhi to Patna', 'ICU ambulance from Delhi to Patna', 'Ventilator ambulance from Delhi to Patna', 'Dead body ambulance from Delhi to Patna'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'patna',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Patna by road',
            'facts_title' => 'Delhi to Patna at a glance',
            'facts' => [
                ['Distance', '{km:patna} from AIIMS New Delhi to central Patna'],
                ['Plan for', '{hrs:patna} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut and Ganga Expressways, a short link near Lucknow, the Purvanchal Expressway, then NH-922'],
                ['Enters Bihar', 'At Buxar, across the Ganga from Uttar Pradesh'],
                ['Last stretch', 'NH-922 through Arrah, over the Sone at Koilwar and past Bihta into west Patna'],
            ],
            'paras' => [
                'Most of the drive to Patna is now on expressways. From AIIMS New Delhi the ambulance takes the Delhi–Meerut Expressway and the Ganga Expressway, crosses to Lucknow on a short stretch of the Agra–Lucknow Expressway, and follows the Purvanchal Expressway to its end near Ghazipur. It enters Bihar at Buxar and covers the last stretch on NH-922 through Arrah, over the Sone river at Koilwar and past Bihta.',
                'Arriving from the west suits the hospitals on that side of the city: AIIMS Patna and Mahavir Cancer Sansthan, both at Phulwari Sharif, are reached before the ambulance enters central Patna. PMCH on Ashok Rajpath and NMCH at Agamkuan are deeper in the old city, where evening traffic slows the last few kilometres, so the driver calls ahead to agree the gate.',
                'If fog or an accident closes the expressways, the ambulance can take NH-19 through Varanasi and turn off at Mohania for Arrah, about 1,040 km in all, much the same as the older road through Agra. Both take longer than the expressway route.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'patna',
            'eyebrow' => 'Within Patna district',
            'h2' => 'Distances to towns in Patna district',
            'intro' => 'Patna district has six subdivisions: Patna Sadar, Patna City, Danapur, Barh, Masaurhi and Paliganj. Inside the city, the lanes of Patna City and the old town can be slow for a large vehicle, so mention it if the house is away from a main road.',
            'labels' => ['Mokama' => 'Mokama (Barh subdivision)'],
            'paras' => [
                'Bihta and Danapur lie on the ambulance\'s way in, so patients going there are dropped before the city. Barh and Mokama are east of Patna along the Ganga, about {townhq:patna:Barh} and {townhq:patna:Mokama} from the city; Masaurhi is south on the road to Gaya, and Paliganj south-west towards Arwal.',
                'For villages in the Diara areas along the Ganga, ask the family at home whether the last stretch is passable by a four-wheeler, especially after the monsoon.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Patna',
            'h2' => 'Hospitals in Patna that patients transfer to',
            'paras' => [
                'Patna has the state\'s main referral hospitals, and most patients who move from Delhi to continue treatment go to one of them. Ask the receiving hospital to confirm a bed before the ambulance leaves Delhi, and keep the discharge summary with the patient.',
            ],
            'list' => [
                'AIIMS Patna, Phulwari Sharif: about {care:patna:aiims-patna} from central Patna by road',
                'Indira Gandhi Institute of Medical Sciences (IGIMS), Sheikhpura, off Bailey Road',
                'Patna Medical College & Hospital (PMCH), Ashok Rajpath',
                'Nalanda Medical College & Hospital (NMCH), Agamkuan, in Patna City',
                'Mahavir Cancer Sansthan, Phulwari Sharif',
                'ESIC Medical College & Hospital, Bihta, on NH-922 about {townhq:patna:Bihta} before Patna',
                'Private hospitals across the city, from Bailey Road and Raja Bazar to Kankarbagh',
            ],
            'note' => 'Listed for orientation only. We are not affiliated with these hospitals; please confirm the admission directly with the hospital.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning a Delhi to Patna ambulance journey',
            'subs' => [
                ['h3' => 'When to leave Delhi', 'paras' => [
                    'At {hrs:patna}, an ambulance that leaves Delhi in the late evening usually reaches Patna the next afternoon. If the receiving hospital wants the patient in the morning, or the patient needs a halt on the way, the desk works the departure time back from that.',
                ]],
                ['h3' => 'Fog, festivals and city traffic', 'paras' => [
                    'From late December to early February, fog over the Purvanchal Expressway and the Ganga plain around Buxar slows night driving. In the days around Chhath, roads into Patna and the ghats along the Ganga are crowded, and heavy monsoon rain can waterlog low-lying parts of the city. Tell the desk if your dates fall in these periods.',
                ]],
                ['h3' => 'If the patient is too unwell for the road', 'paras' => [
                    'An air ambulance can fly from Delhi to Patna airport, which is about {air:patna:pat} from central Patna, with a road ambulance at each end. It costs far more than road transport, and the treating doctor decides which the patient is fit for.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Patna',
            'paras' => [
                'Patients going to Patna are usually either heading home after treatment or moving to AIIMS Patna, IGIMS or PMCH for further care. A stable patient going home generally travels in a patient transfer ambulance with oxygen. For a hospital-to-hospital transfer, the receiving team sometimes asks for a particular level of monitoring on the way; tell the desk, so the crew and equipment match what the hospital expects.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Taking a body from Delhi to Patna',
            'paras' => [
                'A mortuary ambulance with a freezer box takes about as long as a patient ambulance, so plan for {hrs:patna}. Many Patna families go straight to Bans Ghat or Gulbi Ghat for the cremation; give the desk the exact place so the driver can plan the final approach.',
                'Carry the death certificate or the hospital\'s death summary, identity proof of the person who died and of the family member travelling, and, in medico-legal cases, the post-mortem report and the police clearance for release of the body.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Patna ambulance enquiry',
            'dest_default' => 'Patna',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Patna ambulance: questions families ask',
            'items' => [
                ['How far is Patna from Delhi by road?',
                 'About {km:patna} from AIIMS New Delhi to central Patna on the expressway route through Buxar. From IGI Airport it is about {pick:patna:igi}, and from Noida Sector 18 about {pick:patna:noida}.'],
                ['How long does an ambulance take from Delhi to Patna?',
                 'Plan for {hrs:patna} with a patient on board, including short stops. Fog, the patient\'s condition and traffic inside Patna can add time, so the desk gives you a departure time based on when the patient should arrive.'],
                ['Can the ambulance go ward to ward from AIIMS Delhi to AIIMS Patna?',
                 'Yes, once AIIMS Patna has confirmed the admission. It is at Phulwari Sharif, on the side of Patna the ambulance arrives from, so the patient does not have to be taken through the city centre.'],
                ['Do you go to Barh, Mokama and other towns outside Patna city?',
                 'Yes. Barh is about {town:patna:Barh} and Mokama about {town:patna:Mokama} from AIIMS New Delhi. Give the block, the village and a landmark when you book.'],
                ['What if the patient has to come back to Delhi later?',
                 'The same helpline arranges ambulances in the other direction too; see the [[/ambulance/bihar/patna-to-delhi-ambulance/|Patna to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/patna/', 'Ambulance service within Patna'],
                ['/ambulance/bihar/patna-to-delhi-ambulance/', 'Patna to Delhi ambulance'],
                ['ambulance-service-delhi-to-ara', 'Delhi to Ara (Bhojpur) ambulance'],
                ['ambulance-service-delhi-to-vaishali', 'Delhi to Vaishali (Hajipur) ambulance'],
                ['ambulance-service-delhi-to-nalanda', 'Delhi to Nalanda (Bihar Sharif) ambulance'],
                ['ambulance-service-delhi-to-chhapra', 'Delhi to Chhapra (Saran) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Patna?',
        'text' => 'Call as soon as the discharge date is known, so the desk can line up the right ambulance and crew for a 1,000 km journey.',
    ],
];
