<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-gaya/
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026).
 * Fastest route (OSRM steps): NH-19 to Dehri-on-Sone, SH-15 north along the Sone to Nasriganj, NH-120 across the Sone
 * through Daudnagar and Goh to Gaya. Gaya airport: scheduled flights incl. Delhi (Dec 2026 research).
 */
return [
    'slug'      => 'ambulance-service-delhi-to-gaya',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'gaya',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => [],
    'status'    => 'published',
    'published_on' => '2026-12-22',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Gaya',
    'secondary' => ['Delhi to Gaya ambulance', 'Delhi to Bodh Gaya ambulance', 'dead body ambulance Delhi to Gaya'],
    'title'     => 'Ambulance Service Delhi to Gaya | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Gaya ambulance, about 1,030 km by road: patient transfer, ICU and dead body ambulances to Gaya, Bodh Gaya, Sherghati and Tekari. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Gaya',
    'crumb'     => 'Delhi to Gaya',
    'dest_name' => 'Gaya',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Gaya, Bodh Gaya and Gaya district',
        'lead'    => 'Gaya is about {km:gaya} from AIIMS New Delhi by road, and the city also has an airport with flights from Delhi. Plan for {hrs:gaya} with a patient on board. We arrange road ambulances from any Delhi NCR hospital or home to Gaya city, Bodh Gaya and the towns and villages of the district.',
        'body'    => 'Tell us on {phone}, by phone or WhatsApp, the ward or address the patient leaves from, the place in Gaya district they are going to, and what support they need on the way. A partner operator runs the ambulance, and the crew and fare are settled with you before it moves.',
        'img'     => '/assets/img/routes/delhi-to-gaya-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Gaya through Prayagraj, Varanasi and Sasaram',
        'chips'   => ['{km:gaya} from AIIMS Delhi', 'Plan for {hrs:gaya}', 'Gaya and Bodh Gaya', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Gaya',
    ],
    'map' => ['road' => 'NH-120', 'via' => 'via Varanasi, Dehri and Daudnagar'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Gaya'], ['AdministrativeArea', 'Gaya district']],
        'offers' => ['Patient transfer ambulance from Delhi to Gaya', 'ICU ambulance from Delhi to Gaya', 'Ventilator ambulance from Delhi to Gaya', 'Dead body ambulance from Delhi to Gaya'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'gaya',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Gaya by road',
            'facts_title' => 'Delhi to Gaya at a glance',
            'facts' => [
                ['Distance', '{km:gaya} from AIIMS New Delhi to Gaya city'],
                ['Plan for', '{hrs:gaya} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut and Ganga Expressways to Prayagraj, then NH-19 past Varanasi'],
                ['Enters Bihar', 'At Karmnasa on NH-19'],
                ['Last stretch', 'From Dehri-on-Sone across the Sone to Daudnagar, then NH-120 through Goh to Gaya'],
            ],
            'paras' => [
                'On the map data, the fastest road to Gaya leaves the Grand Trunk Road at Dehri-on-Sone instead of following it all the way east. From Dehri the ambulance runs north along the west bank of the Sone to Nasriganj, crosses the river to Daudnagar and takes NH-120 east through Goh into Gaya.',
                'Staying on NH-19 as far as Sherghati and turning north to Gaya is only slightly longer, and the driver picks between the two on the day. For Sherghati itself, and for villages to its south in blocks such as Imamganj and Dumaria, NH-19 is the natural way in.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'gaya',
            'eyebrow' => 'Within Gaya district',
            'h2' => 'Sherghati, Tekari, Bodh Gaya and the rest of the district',
            'intro' => 'Gaya district has four subdivisions: Gaya Sadar, Sherghati, Tekari and Neemchak Bathani. Bodh Gaya is listed too, as it lies just south of the city.',
            'paras' => [
                'Sherghati, on the Grand Trunk Road, and Tekari, north-west of the city, are both closer to Delhi by road than Gaya itself, so a patient going to either is dropped without entering the city.',
                'Neemchak Bathani lies in the north-east of the district, about {townhq:gaya:Neemchak Bathani} from Gaya, and the drive there continues through the city.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Gaya',
            'h2' => 'Hospitals for patients going to Gaya',
            'paras' => [
                'Anugrah Narayan Magadh Medical College and Hospital (ANMMCH) is the government medical college for the Magadh region, only about {care:gaya:anmmch} from the city centre. A patient being moved for further care rather than going home can be taken there, or on to the large hospitals in Patna. The district also has its Sadar Hospital.',
            ],
            'list' => [
                'Sadar Hospital, Gaya (district hospital)',
                'ANMMCH, Gaya: about {care:gaya:anmmch} from the city centre',
                'AIIMS Patna, Phulwari Sharif: about {care:gaya:aiims-patna} from Gaya',
                'IGIMS, Patna: about {care:gaya:igims} from Gaya',
            ],
            'note' => 'Hospitals are named only to help you plan; we do not work with any of them. Get the admission confirmed by the hospital first.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Gaya',
            'subs' => [
                ['h3' => 'Pitru Paksha and the pilgrim season', 'paras' => [
                    'During Pitru Paksha, the fortnight in September or October when families from across India come to Gaya for pind daan, and in the winter months when Bodh Gaya is full of pilgrims, roads into the city can be crowded. Give the exact address so the driver can plan the way in.',
                ]],
                ['h3' => 'Leaving Delhi', 'paras' => [
                    'With {hrs:gaya} on the road, an ambulance that leaves Delhi in the late afternoon usually reaches Gaya the next morning or around midday. In winter, fog on the expressway section can add several hours.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'Gaya airport, about {air:gaya:gay} from the city, has scheduled flights from Delhi. For a patient who cannot manage the long road journey, an air ambulance to Gaya with a road ambulance at each end is worth asking about.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Gaya',
            'paras' => [
                'Gaya is a full night on the road. A patient going home who is stable and alert usually travels in a patient transfer ambulance with oxygen. If the patient is moving to ANMMCH or a Patna hospital for further care, the receiving doctors may want ALS or ICU-level monitoring on the way, and the desk matches the crew to what the treating doctor writes.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Gaya',
            'paras' => [
                'A freezer-box ambulance takes about {hrs:gaya} from Delhi to Gaya. Gaya holds a special place in Hindu last rites, and some families arrange the cremation or later rituals in the city itself; tell the desk whether the body goes to the family home, a cremation ground or another address.',
                'The [[ambulance-service-delhi-to-bihar#mortuary|dead body ambulance checklist]] on the Delhi to Bihar page sets out the documents to keep with the body.',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Gaya ambulance enquiry',
            'dest_default' => 'Gaya',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Gaya ambulance: questions families ask',
            'items' => [
                ['What is the distance between Delhi and Gaya by road?',
                 'About {km:gaya} from AIIMS New Delhi. From IGI Airport it is about {pick:gaya:igi}, and from Noida Sector 18 about {pick:gaya:noida}.'],
                ['Is it better to fly to Gaya?',
                 'For most patients the road ambulance is simpler, because it goes door to door. Flying makes sense when the patient\'s doctor feels {hrs:gaya} on the road is too much; a road ambulance then takes the patient to the plane in Delhi and from Gaya airport, about {air:gaya:gay} from the city, to the destination.'],
                ['Can you drop the patient in Bodh Gaya?',
                 'Yes. Bodh Gaya is about {townhq:gaya:Bodh Gaya} from Gaya city and about {town:gaya:Bodh Gaya} from AIIMS New Delhi in all.'],
                ['Does the ambulance go to villages beyond Sherghati?',
                 'Yes, wherever a road reaches the house. Sherghati is about {town:gaya:Sherghati} from AIIMS New Delhi on NH-19; for villages beyond it, give the block name when booking.'],
                ['Is there an ambulance from Gaya back to Delhi?',
                 'Yes; the [[/ambulance/bihar/gaya-to-delhi-ambulance/|Gaya to Delhi ambulance]] page covers that direction.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/gaya/', 'Ambulance service in Gaya district'],
                ['/ambulance/bihar/gaya-to-delhi-ambulance/', 'Gaya to Delhi ambulance'],
                ['ambulance-service-delhi-to-jehanabad', 'Delhi to Jehanabad ambulance'],
                ['ambulance-service-delhi-to-nawada', 'Delhi to Nawada ambulance'],
                ['ambulance-service-delhi-to-aurangabad-bihar', 'Delhi to Aurangabad (Bihar) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Taking a patient home to Gaya?',
        'text' => 'Share the discharge date and the patient\'s condition as early as you can; the desk will work out the vehicle, the crew and a sensible time to set off.',
    ],
];
