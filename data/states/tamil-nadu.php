<?php
/** Tamil Nadu: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'chennai'     => 'Chennai: Rajiv Gandhi Government General Hospital, Government Stanley Hospital, Government Multi Super Speciality Hospital Omandurar and Apollo Hospitals, Greams Road',
        'vellore'     => 'Vellore: Christian Medical College (CMC) Hospital and Government Vellore Medical College Hospital, Adukkamparai',
        'puducherry'  => 'Puducherry: JIPMER, Indira Gandhi Government General Hospital and Pondicherry Institute of Medical Sciences',
        'coimbatore'  => 'Coimbatore: Coimbatore Medical College Hospital, ESIC Medical College Hospital, PSG Hospitals and KMCH',
        'salem'       => 'Salem: Government Mohan Kumaramangalam Medical College Hospital, Manipal Hospital Salem and SKS Hospital',
        'trichy'      => 'Tiruchirappalli: Mahatma Gandhi Memorial Government Hospital, Kauvery Hospital and Apollo Speciality Hospital',
        'madurai'     => 'Madurai: Government Rajaji Hospital, Velammal Medical College Hospital and Meenakshi Mission Hospital',
        'tirunelveli' => 'Tirunelveli: Tirunelveli Medical College Hospital, Palayamkottai',
    ],
    'group_label' => 'region',
    'groups' => [
        'Chennai Metro'             => ['hubs' => ['chennai'], 'airport' => 'Chennai', 'districts' => ['chennai', 'chengalpattu', 'kancheepuram', 'tiruvallur']],
        'Vellore and North Arcot'   => ['hubs' => ['vellore', 'chennai'], 'airport' => 'Chennai or Bengaluru', 'districts' => ['vellore', 'ranipet', 'tirupathur', 'tiruvannamalai']],
        'Viluppuram and Cuddalore'  => ['hubs' => ['puducherry', 'chennai'], 'airport' => 'Chennai or Puducherry', 'districts' => ['viluppuram', 'cuddalore', 'kallakurichi']],
        'Coimbatore and Nilgiris'   => ['hubs' => ['coimbatore'], 'airport' => 'Coimbatore', 'districts' => ['coimbatore', 'tiruppur', 'erode', 'nilgiris']],
        'Salem and Dharmapuri'      => ['hubs' => ['salem', 'vellore', 'coimbatore'], 'airport' => 'Bengaluru, Coimbatore or Salem', 'districts' => ['salem', 'namakkal', 'dharmapuri', 'krishnagiri']],
        'Central Tamil Nadu'        => ['hubs' => ['trichy', 'madurai'], 'airport' => 'Tiruchirappalli', 'districts' => ['tiruchirappalli', 'karur', 'perambalur', 'ariyalur', 'pudukkottai']],
        'Cauvery Delta'             => ['hubs' => ['trichy', 'puducherry'], 'airport' => 'Tiruchirappalli', 'districts' => ['thanjavur', 'tiruvarur', 'nagapattinam', 'mayiladuthurai']],
        'Madurai and South-Central' => ['hubs' => ['madurai'], 'airport' => 'Madurai', 'districts' => ['madurai', 'dindigul', 'theni', 'sivaganga', 'ramanathapuram', 'virudhunagar']],
        'Far South'                 => ['hubs' => ['tirunelveli', 'madurai'], 'airport' => 'Thoothukudi, Madurai or Thiruvananthapuram', 'districts' => ['tirunelveli', 'tenkasi', 'thoothukudi', 'kanniyakumari']],
    ],
    'routes_to' => ['Bengaluru', 'Puducherry', 'Thiruvananthapuram'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Tamil Nadu',
        'paras' => [
            'Most Tamil Nadu districts now have a government medical college hospital, but the biggest referral centres sit in a few cities: Chennai, Vellore, Coimbatore, Madurai, Tiruchirappalli and Salem, with JIPMER in neighbouring Puducherry serving Viluppuram, Cuddalore and Kallakurichi. CMC Vellore is a national destination. Families from West Bengal, Assam, Jharkhand and Bihar often arrive by train at Katpadi Junction and then need a short ambulance ride to the hospital. In the far south, many Kanniyakumari families find Thiruvananthapuram in Kerala closer than Madurai.',
            'Most long transfers run on three corridors. NH-44 links Krishnagiri, Salem, Karur, Dindigul, Madurai and Tirunelveli down to Kanniyakumari. NH-48 joins Chennai with Vellore and Bengaluru. NH-544 runs from Salem past Erode and Coimbatore into Kerala. Chennai to Madurai is roughly 460 km by road, so a critical patient on that route needs an ICU ambulance with enough oxygen and a crew ready for a full day on the road.',
            'Weather and terrain matter as well. The northeast monsoon from October to December brings cyclones and flooding along the coast, from Chennai down to Nagapattinam and the Cauvery delta. In the Nilgiris, Kodaikanal and Valparai, ghat roads with tight hairpin bends need slow, careful driving, and seriously ill patients are usually brought down to Coimbatore or Madurai. Air ambulance flights can be arranged from Chennai, Coimbatore, Madurai, Tiruchirappalli or Thoothukudi airports.',
            'For any emergency, dial 108 first. It is Tamil Nadu\'s free government ambulance service. Our helpline arranges private ALS, ICU, ventilator and inter-state ambulances through partner operators, including planned transfers to CMC Vellore, JIPMER Puducherry and Bengaluru.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from another state to CMC Vellore?', 'Yes. We arrange long-distance ICU and ALS ambulances to CMC Vellore, and pickups from Katpadi railway station or from Chennai and Bengaluru airports. Confirm the appointment or admission with CMC before travelling.'],
        ['Is the 108 ambulance free in Tamil Nadu?', 'Yes. 108 is the free government emergency ambulance in Tamil Nadu and should be your first call in an emergency. Our private helpline helps with ICU, ventilator, long-distance and planned transfers.'],
        ['Can you bring a patient down from Ooty to Coimbatore?', 'Yes. We arrange ambulances from Ooty, Coonoor and Kotagiri to Coimbatore hospitals. The ghat road down to Mettupalayam is slow, with many hairpin bends, so allow extra time and oxygen for critical patients.'],
    ],
];
