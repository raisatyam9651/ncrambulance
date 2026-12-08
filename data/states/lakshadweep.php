<?php
/** Lakshadweep: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'kavaratti' => 'Kavaratti: Indira Gandhi Hospital, the main referral hospital of the islands',
        'agatti'    => 'Agatti: Rajiv Gandhi Speciality Hospital',
        'kochi'     => 'Kochi: Government Medical College Ernakulam, General Hospital Ernakulam, Amrita Institute of Medical Sciences and Aster Medcity',
    ],
    'group_label' => 'region',
    'groups' => [
        'Lakshadweep Islands' => ['hubs' => ['kavaratti', 'kochi', 'agatti'], 'airport' => 'Agatti, then Kochi on the mainland', 'districts' => ['lakshadweep']],
    ],
    'routes_to' => ['Kochi', 'Kozhikode'],
    'article' => [
        'h2'    => 'What to know before arranging an ambulance for Lakshadweep',
        'paras' => [
            'Lakshadweep is a group of coral islands in the Arabian Sea, roughly 200 to 440 km off the Kerala coast. Only ten islands are inhabited, and there are no road links between them, so a road ambulance cannot carry a patient from one island to another or to the mainland. Indira Gandhi Hospital at Kavaratti and Rajiv Gandhi Speciality Hospital at Agatti are the main referral hospitals inside the territory.',
            'When a patient needs care that the islands cannot provide, the Lakshadweep administration arranges the evacuation. Critically ill patients are usually flown to Kochi by helicopter or by Navy and Coast Guard aircraft, while stable patients may travel on scheduled flights from Agatti or on passenger ships, which take many hours. During the southwest monsoon, rough seas and bad weather can delay ships and small craft.',
            'Our role is on the mainland side. Our helpline arranges a ground ICU or ALS ambulance to meet the patient at Kochi airport, the harbour or another handover point agreed with the authorities, and to take them to the hospital chosen by the family or the referring doctor. Where a private air ambulance charter to Agatti is possible, we help coordinate it with partner operators, subject to permits, weather and airport clearance.',
            'Families travelling from the mainland should remember that non-residents need an entry permit for Lakshadweep. Keep the referral letter, medical records and ID together, because the receiving hospital will ask for them. In Kochi, the usual receiving hospitals include Government Medical College Ernakulam, General Hospital Ernakulam and large private hospitals.',
        ],
    ],
    'faqs' => [
        ['Can you send an ambulance between islands in Lakshadweep?', 'No. There are no road links between the islands, and inter-island or island-to-mainland evacuation is arranged by the Lakshadweep administration. We arrange the receiving ambulance on the mainland, usually in Kochi.'],
        ['Where are Lakshadweep patients usually taken on the mainland?', 'Most are taken to Kochi, where Government Medical College Ernakulam, General Hospital Ernakulam and large private hospitals receive them. We arrange ICU or ALS ambulances from the arrival point to the hospital.'],
        ['Can a private air ambulance fly to Agatti?', 'Sometimes. Agatti is the main airstrip in Lakshadweep. A private charter needs permits, a suitable aircraft and clear weather, and we help coordinate it with partner operators where it is possible.'],
    ],
];
