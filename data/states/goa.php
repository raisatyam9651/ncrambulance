<?php
/** Goa: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'bambolim' => 'Bambolim: Goa Medical College and Hospital (GMC), near Panaji',
        'mapusa'   => 'Mapusa: North Goa District Hospital',
        'margao'   => 'Margao: South Goa District Hospital (Hospicio)',
        'panaji'   => 'Panaji: Manipal Hospitals Goa (Dona Paula) and Healthway Hospitals (Old Goa)',
    ],
    'group_label' => 'region',
    'groups' => [
        'North Goa' => ['hubs' => ['bambolim', 'mapusa'], 'airport' => 'Mopa (Manohar International) or Dabolim', 'districts' => ['north-goa']],
        'South Goa' => ['hubs' => ['margao', 'bambolim'], 'airport' => 'Dabolim', 'districts' => ['south-goa', 'kushavati']],
    ],
    'routes_to' => ['Mumbai', 'Belagavi', 'Bengaluru'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Goa',
        'paras' => [
            'Goa is small, but most advanced care runs through one place: Goa Medical College and Hospital at Bambolim, near Panaji. The North Goa District Hospital in Mapusa, the South Goa District Hospital (Hospicio) in Margao and sub-district hospitals at Ponda and Chicalim handle first-level care, with private hospitals around Panaji, Old Goa and Margao. The state now has three districts: North Goa, South Goa and the new Kushavati district, with its headquarters at Quepem.',
            'Road distances are short, but traffic is not always light. NH-66 runs the length of the coast, and the bridges over the Mandovi and Zuari rivers can back up at peak hours and during the tourist season from November to February. The monsoon brings very heavy rain from June to September, with waterlogging on low roads and slower travel in the hilly east, in Sattari, Sanguem and Dharbandora.',
            'Many calls involve visitors: tourists hurt on the beaches or roads, or people who fall ill on holiday and need to get home. For these patients an air ambulance from Dabolim or Mopa airport is often more practical than a long road journey, and we coordinate the ground ambulance at both ends. Goa families who need specialised treatment also travel to Mumbai, Belagavi or Bengaluru, and the roads to Belagavi climb the Anmod or Chorla ghats.',
            'For the free government ambulance in Goa, dial 108. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner operators across all three districts, for local admissions, transfers to Bambolim and long-distance journeys.',
        ],
    ],
    'faqs' => [
        ['Can a tourist who falls ill in Goa be flown home by air ambulance?', 'Yes, if the treating doctor approves the flight. We arrange the ground ambulance to Dabolim or Mopa airport, the medical charter, and a receiving ambulance at the destination city.'],
        ['Do you arrange ambulances from Goa to Mumbai or Belagavi?', 'Yes. Both are common long-distance routes. Belagavi is reached through the ghats, and Mumbai is a long journey on NH-66, so an ICU ambulance with oxygen backup is usually advised.'],
        ['Which hospital handles the most serious cases in Goa?', 'Goa Medical College and Hospital at Bambolim is the main government referral centre. District hospitals at Mapusa and Margao usually send critical cases there, and private hospitals near Panaji also take emergencies.'],
    ],
];
