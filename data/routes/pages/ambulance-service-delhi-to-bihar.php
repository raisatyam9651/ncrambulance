<?php
/**
 * Level 1 hub: /ambulance-service-delhi-to-bihar/
 * Written for families in Delhi NCR taking a patient (or a body) home to Bihar.
 * Facts used here: distances in data/routes/destinations/bihar.php (OSRM, 21 Dec 2026); Ganga Expressway opened
 * 29 Apr 2026; Gorakhpur Link Expressway opened 20 Jun 2025; Bihar hospitals as in data/states/bihar.php.
 * No prices, fleet size, response times or hospital tie-ups: the business is a booking and dispatch helpline.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-bihar',
    'type'      => 'hub',
    'state'     => 'bihar',
    'status'    => 'published',            // draft | published  (drafts: 404, preview with ?preview=1)
    'index'     => true,               // false keeps a published page out of Google until ready
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Bihar',
    'secondary' => ['Delhi to Bihar ambulance', 'ICU ambulance from Delhi to Bihar', 'dead body ambulance Delhi to Bihar', 'patient transfer Delhi to Bihar'],
    'title'     => 'Ambulance Service Delhi to Bihar | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance service from Delhi to Bihar\'s 38 districts: patient transfer, ICU, ventilator and dead body ambulances, oxygen planned for the trip. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Bihar',
    'crumb'     => 'Delhi to Bihar Ambulance',

    'hero' => [
        'eyebrow' => 'Delhi NCR to all 38 districts of Bihar',
        'lead'    => 'Taking a patient home to Bihar after treatment in Delhi means {km:kaimur} to {km:kishanganj} on the road. We arrange the ambulance, the crew and the plan for that journey, from any hospital or home in Delhi NCR to any district, town or village in Bihar.',
        'body'    => 'Call or WhatsApp {phone} with the pickup point, the destination and how the patient is today. We are a booking and dispatch helpline: the ambulance comes from a partner operator, and the vehicle, crew and fare are confirmed with you before it leaves.',
        'img'     => '/assets/img/emergency-ambulance.webp',
        'img_w'   => 867, 'img_h' => 1300,
        'alt'     => 'Force Traveller ambulance van driving on a city road',
        'badge'   => 'Fare confirmed before dispatch',
        'chips'   => ['Patna {km:patna}', 'Gaya {km:gaya}', 'Muzaffarpur {km:muzaffarpur}', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Bihar',
    ],

    'schema' => [
        'service_type' => 'Intercity ambulance transport',
        'area'   => [['City', 'Delhi'], ['State', 'Bihar']],
        'offers' => ['Patient transfer ambulance with oxygen', 'ALS ambulance', 'ICU ambulance', 'Ventilator ambulance', 'Dead body (mortuary) ambulance', 'Air ambulance with ground transfers'],
    ],

    'blocks' => [
        [
            'type' => 'prose', 'id' => 'who',
            'eyebrow' => 'Why families book this trip',
            'h2' => 'When a Delhi to Bihar ambulance is needed',
            'paras' => [
                'Many families from Bihar come to Delhi for treatment at AIIMS, Safdarjung and the city\'s private hospitals. When the treatment ends, or when care can continue nearer home, the patient still has a journey ahead that takes most of a day and a night. These are the trips we arrange most often.',
            ],
            'subs' => [
                ['h3' => 'Going home after discharge', 'paras' => [
                    'A patient who cannot sit through a long train or bus journey, for example after surgery, a stroke or a long stay in intensive care, travels lying down in a patient-transfer ambulance with oxygen and an attendant. Many families plan the departure for the evening of discharge so that the ambulance reaches Bihar the next morning.',
                ]],
                ['h3' => 'Continuing treatment closer to home', 'paras' => [
                    'Some patients move from a Delhi hospital to AIIMS Patna, IGIMS, a medical college hospital or a private hospital in their own district for further treatment or rehabilitation. The receiving hospital should confirm a bed before the ambulance leaves Delhi, and the discharge summary should travel with the patient.',
                ]],
                ['h3' => 'Palliative and end-of-life journeys', 'paras' => [
                    'When the treating team advises that more hospital treatment will not help, many families want the patient to be at home in Bihar. Ask the doctor for a written plan for pain relief, oxygen and feeding during the journey, so that the crew can follow it on the road.',
                ]],
                ['h3' => 'Bringing a body home', 'paras' => [
                    'If a patient dies in Delhi, a mortuary ambulance with a freezer box can take the body to the family home or the cremation ground in Bihar. The documents needed are listed [[#mortuary|further down this page]].',
                ]],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits a 1,000 km journey',
            'intro' => 'The right vehicle depends on how the patient is on the day of travel, not on the destination. Share the latest discharge summary on WhatsApp and the dispatch desk will suggest a level of care; the treating doctor has the final word.',
            'items' => [
                ['title' => 'Patient transfer ambulance with oxygen', 'img' => '/assets/img/bls-ambulance.webp', 'alt' => 'Basic life support ambulance with a stretcher inside',
                 'text' => 'For stable patients who need to lie down: a stretcher, oxygen cylinders and a trained attendant. This is the usual choice for going home after a planned discharge.'],
                ['title' => 'ALS ambulance', 'img' => '/assets/img/als-ambulance.webp', 'alt' => 'Paramedics loading a patient into an advanced life support ambulance',
                 'text' => 'Adds a cardiac monitor, defibrillator, airway kit and a paramedic. Worth choosing when the patient is stable today but could get worse over 17 to 20 hours on the road.'],
                ['title' => 'ICU ambulance', 'img' => '/assets/img/icu-ambulance.webp', 'alt' => 'Inside an ICU ambulance: stretcher and patient monitoring equipment',
                 'text' => 'For patients on infusions, with unstable blood pressure or heart rhythm, or moving from one ICU to another. A doctor or critical-care nurse can be requested and is confirmed before dispatch.'],
                ['title' => 'Ventilator ambulance', 'img' => '/assets/img/ventilator-ambulance.webp', 'alt' => 'Doctor attending a patient on ventilator support',
                 'text' => 'A transport ventilator with battery backup and oxygen for the whole route. A long road journey on a ventilator should be cleared by the treating doctor before it is booked.'],
                ['title' => 'Dead body (mortuary) ambulance', 'img' => '/assets/img/patient-transfer.webp', 'alt' => 'Empty hospital stretcher in a corridor',
                 'text' => 'A van with a freezer box that keeps the body cool for the whole distance, usually with seats for one or two family members.'],
                ['title' => 'Air ambulance with ground transfers', 'img' => '/assets/img/air-ambulance-cabin.webp', 'alt' => 'Inside an air ambulance cabin with a stretcher and patient monitor',
                 'text' => 'For critical patients when a long road journey is too risky: an ambulance to Delhi airport, a medical flight to the airport nearest the destination, such as Patna, Gaya, Darbhanga or Purnia, and a second ambulance in Bihar.'],
            ],
        ],
        [
            'type' => 'corridors', 'id' => 'routes', 'state' => 'bihar',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Bihar by road: the corridors and distances',
            'intro' => 'Every Delhi to Bihar ambulance follows one of three main road corridors, chosen by where in Bihar the patient is going. The distances below were measured on OpenStreetMap road data from AIIMS New Delhi to each district headquarters; your pickup point and the exact drop address change them by a few kilometres.',
            'diagram' => ['src' => '/assets/img/routes/delhi-to-bihar-road-corridors.svg', 'w' => 960, 'h' => 650,
                          'alt' => 'Schematic map of the road corridors from Delhi to Bihar: Ganga Expressway and NH-19 to south Bihar, Purvanchal Expressway to Buxar and Patna, and NH-27 through Gorakhpur to north Bihar'],
            'corridor_text' => [
                'gt-road' => 'South-west and south Bihar. Since the Ganga Expressway opened in April 2026, the fastest road from Delhi to Gaya runs on it as far as Prayagraj and then joins NH-19, the old Grand Trunk Road, through Varanasi. The highway enters Bihar at Karmnasa and passes Mohania, Sasaram, Dehri and Aurangabad; Gaya, Jehanabad, Nalanda, Nawada and the districts further east are reached by branching off it.',
                'ganga-purvanchal' => 'Patna, Bhojpur, Buxar and the districts along the Ganga to the east. The route crosses Uttar Pradesh on the Ganga, Agra–Lucknow and Purvanchal Expressways, enters Bihar at Buxar and follows NH-922 through Arrah to Patna. From Patna, Lakhisarai, Munger and Bhagalpur are reached along the south bank of the Ganga, while Begusarai, Khagaria and Katihar are reached by crossing the river at Mokama and taking NH-31. Traffic on both stretches can be slow.',
                'purvanchal-ballia' => 'Saran and Vaishali, north of the Ganga. The ambulance leaves the Purvanchal Expressway before Ghazipur and crosses into Bihar from Ballia, which avoids Patna and the Ganga bridges altogether.',
                'east-west' => 'North Bihar: Champaran, Tirhut, Mithila, Kosi and Seemanchal. From Lucknow the ambulance takes NH-27, the East–West Corridor, through Ayodhya, Gorakhpur and Kushinagar, enters Bihar at Gopalganj and continues east through Muzaffarpur and Darbhanga, then either over the Kosi towards Araria and Kishanganj, or through Saharsa and Madhepura towards Purnia. Since June 2025 the Gorakhpur Link Expressway has also connected the Purvanchal Expressway to Gorakhpur, which gives drivers a second way onto this corridor.',
            ],
            'variations_text' => [
                'The older road through Agra, on NH-44 and the full length of the Agra–Lucknow Expressway, is about 1,040 km to Patna, against about 1,010 km on the Ganga Expressway route.',
                'If fog or an accident closes the expressways, NH-19 through Varanasi and NH-319 from Mohania to Arrah reaches Patna in about 1,040 km.',
                'For Bhagalpur, the fastest road runs through Patna and along the south bank of the Ganga past Munger. Vikramshila Setu, the bridge at Bhagalpur, has been closed to vehicles since October 2026, so the north-bank road through Naugachhia does not reach the town until it reopens.',
            ],
            'table_note' => 'Plan-for times are estimates for an ambulance with a patient on board, at an average of 50 to 60 km/h including short stops. Fog, traffic, bridge congestion and the patient\'s condition can make the journey longer. They are not arrival guarantees.',
        ],
        [
            'type' => 'pickups', 'id' => 'pickup',
            'eyebrow' => 'Pickup in Delhi NCR',
            'h2' => 'Pickup from any hospital or home in Delhi NCR',
            'paras' => [
                'The ambulance can collect the patient from the ward, the emergency department or the hospital gate, from a rented room or dharamshala near the hospital, or from a relative\'s home anywhere in Delhi, Noida, Ghaziabad, Gurugram or Faridabad. Tell the desk the ward and bed number, and who will complete the discharge formalities, so the crew is not kept waiting at the wrong gate.',
                'The pickup point changes the trip less than families expect. Measured to Patna, the road distance from Dwarka or the airport is about 15 km more than from AIIMS, and from Noida or east Delhi about 10 km less. Gurugram is about 20 km shorter on the map, but the drive out of the city takes longer, and the desk allows for that when it suggests a departure time.',
            ],
            'groups' => [
                'hospitals' => 'Hospitals in Delhi NCR',
                'transport' => 'Airport and stations',
                'localities' => 'Homes and lodgings',
            ],
            'note' => 'Hospital names are given so you can find your pickup quickly. We are not affiliated with any hospital.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning a journey of 900 to 1,300 km with a patient',
            'subs' => [
                ['h3' => 'Papers to carry', 'list' => [
                    'The discharge summary and the latest prescriptions.',
                    'For ICU and ventilator patients, a note from the treating doctor that the patient can travel by road.',
                    'Photo ID of the patient and of each family member travelling.',
                    'For a hospital transfer, the name of the receiving doctor and confirmation that a bed is ready.',
                ]],
                ['h3' => 'How much oxygen is enough', 'paras' => [
                    'Oxygen use depends on the flow rate the doctor prescribes. At 2 litres a minute, a 20-hour journey uses about 2,400 litres; at 5 litres a minute it uses about 6,000 litres. A full D-type (jumbo) cylinder holds roughly 7,000 litres, so at higher flow rates one cylinder leaves little margin for delays. Ask how many cylinders the ambulance will carry and of what size.',
                ]],
                ['h3' => 'For the road', 'list' => [
                    'Medicines for the whole journey plus a day\'s spare.',
                    'A feeding and fluids plan from the ward, especially for tube-fed patients.',
                    'Adult diapers, a urine bag, sheets and a phone power bank.',
                    'Space is limited: usually one or two family members can travel with the patient.',
                    'For a trip of this length, ask whether the operator sends two drivers.',
                ]],
                ['h3' => 'Seasons that slow the trip', 'paras' => [
                    'Dense fog across the Gangetic plains, mostly from late December to early February, slows night driving, and Uttar Pradesh has lowered expressway speed limits for the fog season in past winters. In north Bihar, floods between July and September can cut roads to blocks in the Kosi, Mithila and Seemanchal areas. Around Chhath and Diwali, Bihar-bound traffic is heavy on every corridor. The desk checks conditions with the operator before confirming a departure time.',
                ]],
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home from Delhi to Bihar',
            'paras' => [
                'A mortuary ambulance carries the body in a freezer box that keeps it cool for the whole distance. Most families want to reach home in time for the last rites, so the desk plans the departure around the time the hospital or mortuary releases the body.',
                'Keep these documents ready: the death certificate or the hospital\'s death summary, identity proof of the person who died and of the family member travelling, and, in medico-legal cases, the post-mortem report and the police clearance for release of the body. Airlines generally ask for an embalming certificate before carrying a body; for road travel, embalming is the family\'s choice, and the hospital mortuary can advise on it.',
                'If the body arrives at Delhi airport from abroad, the ambulance can collect it from the cargo terminal once the airline and customs formalities are complete.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Bihar',
            'h2' => 'Hospitals in Bihar that patients are transferred to',
            'paras' => [
                'The ambulance can go to any hospital or home in Bihar. When a patient moves from Delhi to continue treatment, it is usually to one of the state\'s main referral hospitals:',
            ],
            'list' => [
                'Patna: AIIMS Patna at Phulwari Sharif, IGIMS at Sheikhpura, Patna Medical College & Hospital (PMCH), Nalanda Medical College & Hospital (NMCH) and Mahavir Cancer Sansthan',
                'Muzaffarpur: Sri Krishna Medical College & Hospital (SKMCH) and the Homi Bhabha Cancer Hospital on its campus',
                'Darbhanga: Darbhanga Medical College & Hospital (DMCH), Laheriasarai',
                'Gaya: Anugrah Narayan Magadh Medical College & Hospital (ANMMCH)',
                'Bhagalpur: Jawaharlal Nehru Medical College & Hospital (JLNMCH), Mayaganj',
                'Purnia: Government Medical College & Hospital (GMCH)',
                'Pawapuri, Nalanda: Bhagwan Mahavir Institute of Medical Sciences',
            ],
            'note' => 'Listed for orientation only. We are not affiliated with these hospitals; please confirm the admission with the hospital before the ambulance leaves Delhi.',
        ],
        [
            'type' => 'steps', 'id' => 'booking',
            'eyebrow' => 'How booking works',
            'h2' => 'Booking a Delhi to Bihar ambulance in four steps',
            'steps' => [
                ['Tell us the plan', 'Call or WhatsApp {phone} with the discharge date, the pickup ward or address, the destination in Bihar and the patient\'s current condition.'],
                ['Get the vehicle and fare', 'The desk suggests the ambulance type and crew, checks availability with a partner operator and tells you the fare and what it includes.'],
                ['Check before departure', 'You receive the driver\'s and crew\'s phone numbers. Check the oxygen cylinders, the stretcher and the papers before the patient is moved.'],
                ['Travel with the desk on call', 'The desk stays reachable during the journey and helps if plans change on the way, such as an unplanned hospital stop.'],
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Bihar ambulance enquiry',
            'intro' => 'Fill in what you know; the desk will call you back on the number you give. In an emergency, call {phone} instead of using the form.',
            'dest_default' => '',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Bihar ambulance: common questions',
            'items' => [
                ['How long does an ambulance take from Delhi to Patna?',
                 'Patna is about {km:patna} from AIIMS New Delhi on the Ganga and Purvanchal Expressway route. Plan for {hrs:patna} with a patient on board, including short stops. Fog, traffic on the Ganga bridges and the patient\'s condition can add time.'],
                ['Which parts of Bihar are farthest from Delhi by road?',
                 'The far east and north-east. Kishanganj is about {km:kishanganj} from AIIMS New Delhi and Katihar about {km:katihar}; Banka, Purnia, Araria and Bhagalpur are all between {km:bhagalpur} and {km:banka}. The nearest district headquarters are Bhabua in Kaimur, about {km:kaimur}, and Buxar, about {km:buxar}.'],
                ['Can the ambulance go to my village, not just the district town?',
                 'Yes, if a road reaches the house. Give the block, the village and a landmark when you book. In the monsoon some roads in north Bihar close, so the operator confirms the last stretch before departure.'],
                ['How many family members can travel with the patient?',
                 'Usually one or two, depending on the vehicle and how many crew members are on board. Tell the desk when you book so the right vehicle is sent.'],
                ['Will a doctor travel with the patient?',
                 'A doctor or critical-care nurse can be requested for ICU and ventilator transfers. It depends on availability and is confirmed with you, along with the fare, before dispatch.'],
                ['Is road or air better for taking a patient to Bihar?',
                 'For a stable patient, road is the usual choice. For a critical patient, or one on high ventilator support, the treating doctor may advise an air ambulance to the airport nearest the destination with ground ambulances at both ends. It costs considerably more than road transport.'],
                ['What does the fare depend on?',
                 'The ambulance type, the distance to the exact drop point, whether a doctor or nurse travels, how much oxygen is needed and any waiting time. Ask whether the quote includes tolls, oxygen, the crew and the vehicle\'s return journey, and get it confirmed before the patient is moved.'],
                ['Do you also arrange ambulances from Bihar to Delhi?',
                 'Yes. For patients coming to AIIMS Delhi or another Delhi NCR hospital from Bihar, see the [[/ambulance/bihar/|Bihar to Delhi ambulance]] page.'],
                ['Is this the free government ambulance?',
                 'No. This is a private, paid booking service. In Bihar the free government ambulance number is 102, and 112 handles road accidents and police emergencies.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More on ambulances for Bihar and Delhi',
            'items' => [
                ['/ambulance/bihar/', 'Bihar to Delhi ambulance service'],
                ['/ambulance/bihar/patna/', 'Ambulance service within Patna'],
                ['/ambulance/delhi/', 'Ambulance service in Delhi'],
                ['/blog/bls-vs-als-vs-icu-ambulance', 'BLS, ALS or ICU ambulance: how to choose'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Planning a discharge from a Delhi hospital?',
        'text' => 'Call the desk as soon as the discharge date is known. A transfer ambulance is quicker to arrange than an ICU ambulance with a doctor on board.',
    ],
];
