<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-bettiah/  (West Champaran district, HQ Bettiah)
 * Named Bettiah, as on the existing /ambulance/bihar/bettiah-to-delhi-ambulance/ page; "west-champaran" redirects here.
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Fastest route refs: NE3, NH9, Ganga Exp.,
 * Agra–Lucknow Exp., NH27, NH328, NH730, NH727; geometry passes Ayodhya, Basti, Kaptanganj, Padrauna and Lauriya
 * (about 27 km north of Gorakhpur city). GMC Bettiah functioning. Kushinagar airport: no scheduled flights.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-bettiah',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'west-champaran',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-west-champaran'],
    'status'    => 'published',
    'published_on' => '2026-12-25',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Bettiah',
    'secondary' => ['Delhi to Bettiah ambulance', 'Delhi to West Champaran ambulance', 'Delhi to Bagaha ambulance', 'Delhi to Narkatiaganj ambulance'],
    'title'     => 'Ambulance Service Delhi to Bettiah | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Bettiah ambulance for West Champaran: patient transfer, ICU and dead body ambulances to Bettiah, Bagaha, Narkatiaganj and villages. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Bettiah (West Champaran)',
    'crumb'     => 'Delhi to Bettiah',
    'dest_name' => 'Bettiah',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Bettiah and West Champaran',
        'lead'    => 'Bettiah is {km:west-champaran} from AIIMS New Delhi. The fastest road leaves NH-27 after Basti, passes north of Gorakhpur through Padrauna, and crosses the Gandak into West Champaran. Plan for {hrs:west-champaran} with a patient on board. We arrange ambulances from Delhi NCR to Bettiah, Bagaha, Narkatiaganj and the villages up to the Nepal border.',
        'body'    => 'Share the pickup and the West Champaran address on {phone}, by call or WhatsApp. The ambulance comes from a partner operator once you have agreed the vehicle and the fare.',
        'img'     => '/assets/img/routes/delhi-to-bettiah-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Bettiah in West Champaran through Lucknow, Padrauna and Lauriya',
        'chips'   => ['{km:west-champaran} from AIIMS Delhi', 'Plan for {hrs:west-champaran}', 'Bettiah, Bagaha, Narkatiaganj', 'Medical college in Bettiah', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Bettiah (West Champaran)',
    ],
    'map' => ['road' => 'NH-727', 'via' => 'via Padrauna and Lauriya'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Bettiah'], ['AdministrativeArea', 'West Champaran district']],
        'offers' => ['Patient transfer ambulance from Delhi to Bettiah', 'ICU ambulance from Delhi to Bettiah', 'Dead body ambulance from Delhi to Bettiah'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'west-champaran',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Bettiah by road',
            'facts_title' => 'Delhi to Bettiah at a glance',
            'facts' => [
                ['Distance', '{km:west-champaran} from AIIMS New Delhi to Bettiah'],
                ['Plan for', '{hrs:west-champaran} with a patient on board (estimate)'],
                ['Route', 'Expressways to Lucknow, NH-27 to Basti, then north of Gorakhpur through Kaptanganj and Padrauna'],
                ['Enters Bihar', 'Across the Gandak from Kushinagar district, then south through Lauriya'],
                ['Nearest airport', 'Gorakhpur, {air:west-champaran:gop} from Bettiah'],
            ],
            'paras' => [
                'West Champaran is the north-west corner of Bihar, and the measured route reaches it without going through Gorakhpur city or Gopalganj. After NH-27 to Basti, the ambulance heads north-east past Kaptanganj and Padrauna, crosses the Gandak, and comes south to Bettiah through Lauriya, finishing on NH-727.',
                'Bagaha, on the Gandak, is nearer to Delhi by road than Bettiah, at {town:west-champaran:Bagaha} from AIIMS New Delhi, so a patient going there does not pass through Bettiah.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'west-champaran',
            'eyebrow' => 'Within West Champaran',
            'h2' => 'Bettiah, Bagaha, Narkatiaganj and the forest villages',
            'intro' => 'The district has three subdivisions: Bettiah Sadar, Bagaha and Narkatiaganj. For a village address, the block and the nearest railway station or market help the driver most.',
            'paras' => [
                'Narkatiaganj is {townhq:west-champaran:Narkatiaganj} north of Bettiah, and Bagaha {townhq:west-champaran:Bagaha} to the north-west, on the Gandak.',
                'Villages around the Valmiki Tiger Reserve in Bagaha subdivision are reached on forest roads, and the trip there is best planned to arrive in daylight.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in West Champaran',
            'h2' => 'Hospitals for patients going to Bettiah',
            'paras' => [
                'Bettiah has the district\'s Government Medical College and Hospital (GMCH), so a patient going home to West Champaran has a teaching hospital in the district town. Larger referral centres are in Muzaffarpur and Patna.',
            ],
            'list' => [
                'Government Medical College & Hospital, Bettiah (in the town)',
                'SKMCH, Muzaffarpur: {care:west-champaran:skmch} from Bettiah',
                'PMCH, Patna: {care:west-champaran:pmch} from Bettiah',
                'AIIMS Patna, Phulwari Sharif: {care:west-champaran:aiims-patna} from Bettiah',
            ],
            'note' => 'Names are given for orientation; we have no ties with any hospital. Confirm the admission before the ambulance sets out from Delhi.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Bettiah',
            'subs' => [
                ['h3' => 'Timing', 'paras' => [
                    'At {hrs:west-champaran}, the trip to Bettiah is shorter than to most of north Bihar. Leaving Delhi in the evening, the ambulance usually arrives by late morning or around noon.',
                ]],
                ['h3' => 'Rivers from the hills', 'paras' => [
                    'The Gandak and the streams that come down from the Nepal hills rise quickly in the monsoon, and some village roads in the north of the district can close for days. Check with the family whether the road to the house is open.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gorakhpur airport, {air:west-champaran:gop} from Bettiah, is the closest with scheduled flights; Kushinagar\'s airport, though nearer, has none at present. Patna airport is {air:west-champaran:pat} away.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Bettiah',
            'paras' => [
                'The trip to Bettiah is highway driving until Padrauna, then smaller roads that are slower. Tell the desk about any recent operation, so the crew can position and secure the patient for that last part. For a patient on continuous monitoring, an ALS or ICU ambulance is the safer choice, decided with the treating doctor.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to West Champaran',
            'paras' => [
                'A freezer-box ambulance needs about {hrs:west-champaran} to Bettiah. If the cremation is to be on the Gandak or in a village in Bagaha or Narkatiaganj, tell the desk so the driver goes straight there.',
                'What to carry: the [[ambulance-service-delhi-to-bihar#mortuary|paperwork for a body travelling to Bihar]] is listed on our main Bihar page.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Bettiah ambulance enquiry',
            'dest_default' => 'Bettiah (West Champaran)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Bettiah ambulance: questions families ask',
            'items' => [
                ['How far is Bettiah from Delhi?',
                 '{km:west-champaran} by road from AIIMS New Delhi. From Anand Vihar in east Delhi it is {pick:west-champaran:anand-vihar}.'],
                ['Does the ambulance go through Gorakhpur?',
                 'Not through the city. The fastest measured route leaves NH-27 after Basti and passes north of Gorakhpur, through Padrauna, before crossing the Gandak.'],
                ['Is Bagaha farther than Bettiah?',
                 'No, it is nearer by road: {town:west-champaran:Bagaha} from AIIMS New Delhi, against {km:west-champaran} to Bettiah.'],
                ['How long should we plan for?',
                 '{hrs:west-champaran} with a patient on board and short halts; the monsoon and winter fog can add time.'],
                ['Is there a Bettiah to Delhi ambulance page?',
                 'Yes: [[/ambulance/bihar/bettiah-to-delhi-ambulance/|Bettiah to Delhi ambulance]].'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/west-champaran/', 'Ambulance service in West Champaran'],
                ['/ambulance/bihar/bettiah-to-delhi-ambulance/', 'Bettiah to Delhi ambulance'],
                ['ambulance-service-delhi-to-motihari', 'Delhi to Motihari (East Champaran) ambulance'],
                ['ambulance-service-delhi-to-gopalganj', 'Delhi to Gopalganj ambulance'],
                ['ambulance-service-delhi-to-siwan', 'Delhi to Siwan ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to West Champaran?',
        'text' => 'Call once the discharge date is clear. For a forest or riverside village, the desk plans the departure so the last stretch is driven in daylight.',
    ],
];
