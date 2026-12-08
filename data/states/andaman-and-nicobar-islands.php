<?php
/** Andaman and Nicobar Islands: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    // Free government ambulance number used on this state's pages (default 108).
    'govt_number' => '112',
    'hubs' => [
        'srivijayapuram' => 'Sri Vijaya Puram (Port Blair): G.B. Pant Hospital, the teaching hospital of ANIIMS',
        'chennai'        => 'Chennai: Rajiv Gandhi Government General Hospital, Apollo Hospitals and other tertiary hospitals',
        'kolkata'        => 'Kolkata: SSKM Hospital (IPGME&R), Tata Medical Center and other tertiary hospitals',
        'vellore'        => 'Vellore: Christian Medical College (CMC) Hospital',
    ],
    'group_label' => 'region',
    'groups' => [
        'South Andaman'            => ['hubs' => ['srivijayapuram', 'chennai', 'kolkata'], 'airport' => 'Sri Vijaya Puram (Veer Savarkar International Airport)', 'districts' => ['south-andaman']],
        'North and Middle Andaman' => ['hubs' => ['srivijayapuram', 'chennai'], 'airport' => 'Sri Vijaya Puram (Veer Savarkar International Airport), reached by road', 'districts' => ['north-and-middle-andaman']],
        'Nicobar'                  => ['hubs' => ['srivijayapuram', 'chennai'], 'airport' => 'Sri Vijaya Puram, after transfer by government ship or helicopter', 'districts' => ['nicobar']],
    ],
    'routes_to' => ['Chennai', 'Kolkata', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before arranging an ambulance in the Andaman and Nicobar Islands',
        'paras' => [
            'The Andaman and Nicobar Islands lie more than 1,000 km from the Indian mainland, and advanced treatment inside the territory is concentrated at G.B. Pant Hospital in Sri Vijaya Puram, formerly Port Blair, which is the teaching hospital of ANIIMS. Patients who need super speciality care are usually referred to Chennai, Kolkata or CMC Vellore. Flights from Sri Vijaya Puram to Chennai or Kolkata take about two hours, while passenger ships take around three days.',
            'Reaching Sri Vijaya Puram can be the hardest part of the journey. From North and Middle Andaman, the Andaman Trunk Road runs south through the Jarawa Tribal Reserve, where vehicles travel only in escorted convoys at fixed times. Patients from the Nicobar islands depend on government ships and helicopters. Government ambulances in the islands are coordinated from G.B. Pant Hospital and reached through the 112 emergency number.',
            'Our helpline does not run inter-island transport, and we cannot book government ships or helicopters. What we do is help families plan the onward journey: a ground ambulance to Veer Savarkar International Airport where a local operator is available, a commercial flight with a medical escort or a private air ambulance through partner operators, and a receiving ICU ambulance in Chennai or Kolkata to take the patient to hospital.',
            'Weather matters too. The southwest monsoon from May to September and cyclones later in the year can cancel ships and delay flights. Keep medical records, referral letters and ID ready, and confirm the bed at the mainland hospital before the patient leaves the islands.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an air ambulance from Sri Vijaya Puram to Chennai?', 'Yes, we help coordinate one through partner air ambulance operators, subject to aircraft availability, weather and airport permissions, with a ground ICU ambulance waiting in Chennai to take the patient to hospital.'],
        ['Can you move a patient from Diglipur or Car Nicobar to Sri Vijaya Puram?', 'These transfers depend on trunk road convoys, government ships and helicopters, which we cannot book or guarantee. Once the patient reaches Sri Vijaya Puram, we help plan the onward flight and the mainland ambulance.'],
        ['Which mainland city is usually chosen for treatment from the Andaman Islands?', 'It depends on the referring doctor\'s advice. Chennai and Kolkata are the usual choices because of direct flights, and CMC Vellore is about 140 km by road from Chennai airport.'],
    ],
];
