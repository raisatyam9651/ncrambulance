<?php
/**
 * Level 1 hub: /ambulance-service-delhi-to-uttar-pradesh/
 * For families in Delhi NCR taking a patient (or a body) home to central and eastern Uttar Pradesh.
 * Facts used here: distances in data/routes/destinations/uttar-pradesh.php (OSRM, 27 Dec 2026); Ganga Expressway opened
 * 29 Apr 2026; Gorakhpur Link Expressway opened 20 Jun 2025; free numbers 108 and 102 (district .nic.in pages).
 * No prices, fleet size, response times or hospital tie-ups: the business is a booking and dispatch helpline.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-uttar-pradesh',
    'type'      => 'hub',
    'state'     => 'uttar-pradesh',
    'status'    => 'draft',
    'index'     => true,
    'aliases'   => ['ambulance-service-delhi-to-up'],
    'updated'   => '2026-12-27',

    'keyword'   => 'ambulance service from Delhi to Uttar Pradesh',
    'secondary' => ['Delhi to UP ambulance', 'ambulance Delhi to Purvanchal', 'dead body ambulance Delhi to UP', 'patient transfer Delhi to Uttar Pradesh'],
    'title'     => 'Delhi to Uttar Pradesh Ambulance | Call ' . PHONE_NUMBER,
    'meta'      => 'Ambulance from Delhi to Uttar Pradesh: Lucknow, Varanasi, Gorakhpur, Prayagraj and Purvanchal. Oxygen, ICU, ventilator and mortuary vans. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Uttar Pradesh',
    'crumb'     => 'Delhi to Uttar Pradesh Ambulance',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Lucknow, Purvanchal and the rest of UP',
        'lead'    => 'A bed in Delhi is often only half of the treatment; the other half is getting home. We book ambulances from Delhi NCR to central and eastern Uttar Pradesh, from {km:lucknow} for Lucknow to {km:ballia} for Ballia, with the level of care the patient needs on the way.',
        'body'    => 'Reach the desk on {phone}, by call or WhatsApp, at any hour. We are a helpline that works with partner ambulance operators. You hear the vehicle type, the crew and the fare first and say yes or no after that.',
        'img'     => '/assets/img/als-ambulance.webp',
        'img_w'   => 867, 'img_h' => 1300,
        'alt'     => 'Paramedics moving a patient on a stretcher into an ambulance',
        'badge'   => 'You approve the fare first',
        'chips'   => ['Lucknow {km:lucknow}', 'Prayagraj {km:prayagraj}', 'Gorakhpur {km:gorakhpur}', 'Varanasi {km:varanasi}', 'Mortuary vans'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Uttar Pradesh',
    ],

    'schema' => [
        'service_type' => 'Intercity ambulance transport',
        'area'   => [['City', 'Delhi'], ['State', 'Uttar Pradesh']],
        'offers' => ['Patient transfer ambulance with oxygen', 'ALS ambulance', 'ICU ambulance', 'Ventilator ambulance', 'Dead body (mortuary) ambulance', 'Air ambulance with ground transfers'],
    ],

    'blocks' => [
        [
            'type' => 'prose', 'id' => 'who',
            'eyebrow' => 'Who this is for',
            'h2' => 'Four situations in which families call us',
            'subs' => [
                ['h3' => 'The hospital has said the patient can go', 'paras' => [
                    'Discharge does not mean the patient can sit in a train. After a fracture, an abdominal operation or weeks in bed, lying flat for the whole trip is safer and far less painful. Most bookings to Uttar Pradesh are of this kind.',
                ]],
                ['h3' => 'A bed is available nearer home', 'paras' => [
                    'Lucknow, Varanasi, Gorakhpur and Prayagraj have large government hospitals, and several districts have gained medical colleges since 2021. When one of them agrees to admit the patient, the move from Delhi has to be bed to bed, with the file and the medicines travelling along.',
                ]],
                ['h3' => 'The family wants the patient at home', 'paras' => [
                    'In advanced illness, being at home can matter more than another week in a ward. The doctor can write a comfort plan covering pain, breathlessness and feeding, and the crew keeps to it.',
                ]],
                ['h3' => 'Someone has died in Delhi', 'paras' => [
                    'A van with a cooling box takes the body to the village, or straight to the ghat or burial ground. See [[#mortuary|the papers you will need]].',
                ]],
            ],
            'note' => 'Going only as far as Noida, Ghaziabad, Meerut, Aligarh or Agra? Those are short trips; call the desk directly, as this page deals with the longer ones.',
        ],
        [
            'type' => 'corridors', 'id' => 'routes', 'state' => 'uttar-pradesh',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Uttar Pradesh by road: 40 districts, five routes',
            'intro' => 'Find your district in the tables. Each figure is the measured road distance from AIIMS New Delhi to the district headquarters; a village can be 20 to 60 km more.',
            'diagram' => ['src' => '/assets/img/routes/delhi-to-uttar-pradesh-road-corridors.svg', 'w' => 960, 'h' => 650,
                          'alt' => 'Schematic map of ambulance routes from Delhi into Uttar Pradesh: the Ganga Expressway to Prayagraj and Varanasi, NH-27 from Lucknow to Gorakhpur, and the Purvanchal Expressway to Azamgarh, Mau and Ballia'],
            'corridor_text' => [
                'east-west' => 'Lucknow is the hinge of the state\'s road network. Ambulances reach it by the Ganga Expressway and the end of the Agra–Lucknow Expressway, then continue on NH-27 through Ayodhya and Basti to Gorakhpur. Deoria and Kushinagar are a further hour or so east.',
                'ganga-south' => 'The Ganga Expressway, open since 29 April 2026, runs from the Meerut side to Prayagraj. Beyond it, NH-19 leads to Varanasi and Chandauli. For Pratapgarh, Jaunpur and Ghazipur the ambulance leaves the expressway earlier and follows NH-31.',
                'purvanchal' => 'From the edge of Lucknow the Purvanchal Expressway runs south-east by Sultanpur, Ambedkar Nagar and Azamgarh to Ghazipur district. Mau and Ballia are reached from it on NH-128B.',
                'terai' => 'For Hardoi, Sitapur and the districts along the Nepal border, the driver leaves the Ganga Expressway around Hardoi and goes north-east without touching Lucknow. These roads are narrower, and forest stretches in Lakhimpur Kheri and Bahraich are slow after dark.',
                'south-west' => 'Kanpur is reached on NH-34 through Aligarh, Etah and Kannauj. Jhansi is on NH-44 past Agra and Gwalior, while Banda and Chitrakoot are served by the Bundelkhand Expressway.',
            ],
            'variations_text' => [
                'To Lucknow through Agra, on NH-44 and the whole Agra–Lucknow Expressway: about 540 km, some 40 km more than by the Ganga Expressway.',
                'To Gorakhpur on the Purvanchal and Gorakhpur Link Expressways: about 850 km, against about 760 km on NH-27. Longer, but with fewer towns.',
                'To Ghazipur on the Purvanchal Expressway: about 870 km, against about 840 km through Jaunpur.',
                'To Prayagraj on the old road through Agra and Kanpur: about 690 km, almost the same as the new expressway.',
            ],
            'table_note' => 'The plan-for column assumes an average of 50 to 60 km/h with a patient on board and short stops. It is an estimate to plan by. Fog, crowds and the patient\'s needs can lengthen it.',
        ],
        [
            'type' => 'cards', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Ambulance types for the Delhi to Uttar Pradesh trip',
            'intro' => 'Choose by the patient\'s condition today and the hours on the road. What is adequate for eight hours to Lucknow may be too little for sixteen to Ballia. The treating doctor\'s advice comes first.',
            'items' => [
                ['title' => 'Patient transfer ambulance with oxygen', 'img' => '/assets/img/bls-ambulance.webp', 'alt' => 'Stretcher inside a basic life support ambulance',
                 'text' => 'Stretcher, oxygen and an attendant. It suits people who are stable but unable to sit up, which describes most planned discharges.'],
                ['title' => 'ALS ambulance', 'img' => '/assets/img/emergency-ambulance.webp', 'alt' => 'Force Traveller ambulance on a city road',
                 'text' => 'Carries a monitor, a defibrillator and airway equipment, with a paramedic on board. A sensible step up for heart patients and for those who left the ICU recently.'],
                ['title' => 'ICU ambulance', 'img' => '/assets/img/icu-ambulance.webp', 'alt' => 'Monitoring equipment beside the stretcher in an ICU ambulance',
                 'text' => 'Infusion pumps, continuous monitoring and trained critical-care staff, for a patient who is leaving one intensive care bed for another. A doctor is arranged on request, if available.'],
                ['title' => 'Ventilator ambulance', 'img' => '/assets/img/ventilator-ambulance.webp', 'alt' => 'Patient on ventilator support with a doctor in attendance',
                 'text' => 'For patients who cannot breathe unaided. Battery life and oxygen stock have to be worked out for the full distance, and the consultant should clear the journey in writing.'],
                ['title' => 'Dead body (mortuary) ambulance', 'img' => '/assets/img/patient-transfer.webp', 'alt' => 'Hospital stretcher standing in a corridor',
                 'text' => 'A separate van with a cooling box. There is normally room for one or two relatives; ask when booking.'],
                ['title' => 'Air ambulance with ground transfers', 'img' => '/assets/img/air-ambulance-cabin.webp', 'alt' => 'Stretcher and monitor in the cabin of an air ambulance',
                 'text' => 'Lucknow, Varanasi, Prayagraj, Gorakhpur and Ayodhya have airports with regular flights. A charter needs medical clearance and a road ambulance at both ends.'],
            ],
        ],
        [
            'type' => 'pickups', 'id' => 'pickup',
            'eyebrow' => 'Pickup in Delhi NCR',
            'h2' => 'Where the ambulance can collect the patient',
            'paras' => [
                'From a ward, an emergency department, a guest house near the hospital or a relative\'s flat: any address in Delhi, Noida, Ghaziabad, Gurugram or Faridabad works. Big hospitals have several gates, so send the building name and floor.',
                'Pickups in Noida, Ghaziabad and east Delhi are already on the correct side of the city for the Ganga Expressway and save 10 to 15 km compared with AIIMS. From Dwarka or the airport, add about the same.',
            ],
            'groups' => ['hospitals' => 'Hospital pickups', 'transport' => 'Airport and railway stations', 'localities' => 'Home pickups'],
            'note' => 'Hospitals are named only to help you identify the pickup point. They have no connection with this service.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'A checklist for the journey to Uttar Pradesh',
            'subs' => [
                ['h3' => 'From the hospital', 'list' => [
                    'Discharge summary, scans on CD or phone, and the current medicine chart.',
                    'Written advice on oxygen flow, position and feeding during travel.',
                    'For a transfer, the ward and doctor who will receive the patient.',
                    'Medicines for two days, because small-town chemists may not stock them.',
                ]],
                ['h3' => 'Working out the oxygen', 'paras' => [
                    'Multiply the flow in litres per minute by 60 and then by the hours on the road. A patient on 3 litres a minute going to Gorakhpur for 15 hours needs about 2,700 litres; one on 6 litres needs about 5,400. Ask for at least a third more than the answer, to cover fog and traffic.',
                ]],
                ['h3' => 'Asking the operator', 'list' => [
                    'Is there a second driver for trips over 12 hours?',
                    'What size are the oxygen cylinders, and are they full?',
                    'Does the fare include tolls, waiting, crew meals and the empty return?',
                    'Who do we call if the vehicle breaks down?',
                ]],
                ['h3' => 'Season and crowds', 'paras' => [
                    'Dense fog is common across the state from late December to early February, and speed limits on the expressways are usually cut for it. Magh Mela at Prayagraj, festivals in Ayodhya and Varanasi, Holi and Chhath all bring heavy traffic. The Ghaghara, Rapti and Ganga flood parts of Purvanchal between July and September.',
                ]],
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Dead body transport from Delhi to Uttar Pradesh',
            'paras' => [
                'The desk can send a van to a hospital mortuary, a home or the airport cargo terminal in Delhi. Let us know when the body is likely to be released and where the rites will be held, for example at the village, in Varanasi, or at the Sangam in Prayagraj.',
            ],
            'list' => [
                'Death certificate, or the hospital\'s death summary if the certificate is still being issued.',
                'Identity proof of the deceased and of the relative who receives the body.',
                'In accident, suicide or other police cases, the post-mortem papers and the police letter releasing the body.',
                'The phone number of one person at the destination.',
            ],
            'note' => 'Embalming is generally asked for by airlines; by road, the cooling box is normally enough, and the mortuary staff can advise if there will be a long delay before the rites.',
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Uttar Pradesh',
            'h2' => 'Main referral hospitals by city',
            'paras' => [
                'Patients moving from Delhi for further care most often go to one of these. Your own district hospital or a private hospital is equally possible.',
            ],
            'list' => [
                'Lucknow: KGMU, SGPGI, Dr Ram Manohar Lohia Institute, Kalyan Singh Super Speciality Cancer Institute',
                'Varanasi: Sir Sunderlal Hospital (BHU), Mahamana Pandit Madan Mohan Malaviya Cancer Centre, Homi Bhabha Cancer Hospital',
                'Gorakhpur: AIIMS Gorakhpur, BRD Medical College',
                'Prayagraj: Swaroop Rani Nehru Hospital, Kamala Nehru Memorial Hospital',
                'Azamgarh: Government Medical College & Super Facility Hospital, Chakrapanpur',
                'Medical colleges in Jaunpur, Ghazipur, Deoria, Basti and Kushinagar',
            ],
            'note' => 'We have no agreement with any hospital, in Delhi or in Uttar Pradesh. Beds are given by the hospital alone.',
        ],
        [
            'type' => 'steps', 'id' => 'booking',
            'eyebrow' => 'How booking works',
            'h2' => 'From first call to arrival',
            'steps' => [
                ['Describe the patient', 'On {phone}, tell us about breathing, consciousness, tubes and lines, and whether the patient can sit. Add the pickup ward, the district and the date.'],
                ['Compare and approve', 'The desk suggests a type of ambulance, asks operators about availability and tells you the fare. Nothing is sent until you agree.'],
                ['Hand over at the ward', 'The crew comes to the bedside. Check the cylinders and the stretcher, give them the file, and note the driver\'s number.'],
                ['Stay in touch', 'One relative travels, one stays by the phone. Call us if the plan or the patient\'s condition changes on the way.'],
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Uttar Pradesh ambulance enquiry',
            'intro' => 'Leave blank whatever you are unsure of beyond the first four boxes. For anything urgent, ring {phone}.',
            'dest_default' => '',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Uttar Pradesh ambulance: questions and answers',
            'items' => [
                ['Which districts of Uttar Pradesh do you cover from Delhi?',
                 'The tables list 40 districts in central, eastern and southern Uttar Pradesh. Ambulances can also be booked for districts closer to Delhi; phone the desk for those.'],
                ['How long is the journey to Varanasi or Gorakhpur?',
                 'Varanasi is {km:varanasi} from AIIMS New Delhi, so plan for {hrs:varanasi}. Gorakhpur is {km:gorakhpur}, for which {hrs:gorakhpur} is realistic.'],
                ['Can a patient reach home the same day?',
                 'To Lucknow, Kanpur, Sitapur or Raebareli, usually yes with a morning start. For Purvanchal, expect to travel through the night or to arrive late.'],
                ['What decides the cost?',
                 'Mainly the kind of ambulance and the kilometres to the actual address. Medical staff, extra oxygen and waiting add to it. Ask for one figure that includes tolls and the return trip.'],
                ['Can we stop at a hospital on the way?',
                 'Yes. If the patient becomes unwell the crew can divert to the nearest suitable hospital, and Lucknow is on the way for most of these routes.'],
                ['Is there a free government ambulance for this?',
                 'In Uttar Pradesh 108 is the free emergency ambulance and 102 is for pregnant women and infants. They are not meant for long planned trips from Delhi. Ours is a private, paid service.'],
                ['Do you bring patients from Uttar Pradesh to Delhi?',
                 'Yes. Start from the [[/ambulance/uttar-pradesh/|Uttar Pradesh ambulance page]], which links to every district.'],
                ['We live across the border in Bihar. Is there a page for us?',
                 'Yes, there is a separate guide to the [[ambulance-service-delhi-to-bihar|Delhi to Bihar ambulance]] with all 38 districts.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More on ambulances for Uttar Pradesh and Delhi',
            'items' => [
                ['/ambulance/uttar-pradesh/', 'Ambulance service in Uttar Pradesh, by district'],
                ['/ambulance/uttar-pradesh/lucknow/', 'Ambulance service within Lucknow'],
                ['/ambulance/delhi/', 'Ambulance service in Delhi'],
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance'],
                ['/blog/bls-vs-als-vs-icu-ambulance', 'BLS, ALS or ICU ambulance: how to choose'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Not sure an ambulance is needed?',
        'text' => 'Ask us. If the patient could travel safely in a car or by train, we will say so. If not, the desk will explain which ambulance fits the distance.',
    ],
];
