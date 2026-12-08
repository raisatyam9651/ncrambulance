<?php
/** Mizoram: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'aizawl'   => 'Aizawl: Zoram Medical College and Hospital (Falkawn), Civil Hospital Aizawl and Synod Hospital Durtlang',
        'lunglei'  => 'Lunglei: Civil Hospital Lunglei and Christian Hospital Serkawn',
        'silchar'  => 'Silchar: Silchar Medical College and Hospital (SMCH)',
        'guwahati' => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
    ],
    // Mizoram has no official administrative divisions; these are geographic regions.
    'group_label' => 'region',
    'groups' => [
        'Central'  => ['hubs' => ['aizawl', 'guwahati'], 'airport' => 'Aizawl (Lengpui)', 'districts' => ['aizawl', 'serchhip', 'saitual']],
        'Northern' => ['hubs' => ['aizawl', 'silchar'], 'airport' => 'Aizawl (Lengpui) or Silchar', 'districts' => ['kolasib', 'mamit']],
        'Eastern'  => ['hubs' => ['aizawl'], 'airport' => 'Aizawl (Lengpui)', 'districts' => ['champhai', 'khawzawl']],
        'Southern' => ['hubs' => ['lunglei', 'aizawl'], 'airport' => 'Aizawl (Lengpui)', 'districts' => ['lunglei', 'hnahthial', 'lawngtlai', 'siaha']],
    ],
    'routes_to' => ['Guwahati', 'Kolkata', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Mizoram',
        'paras' => [
            'Mizoram is a land of long, steep ridges running north to south, with most towns built along the ridgetops. Specialist care is concentrated in Aizawl: Zoram Medical College and Hospital at Falkawn, the state\'s first medical college, Civil Hospital Aizawl and the church-run Synod Hospital at Durtlang. In the south, Civil Hospital Lunglei and Christian Hospital Serkawn are the main hospitals. Beyond the state, families usually look to Silchar or Guwahati in Assam.',
            'NH-306 from Silchar through Vairengte and Kolasib to Aizawl is the state\'s lifeline, NH-54 carries traffic south from Aizawl through Serchhip and Lunglei, and NH-6 serves Champhai near the Myanmar border. These roads cut across soft hillsides, and from about May to September landslides and sinking stretches can close them. Distances look short on the map but driving is slow: a transfer from Siaha or Lawngtlai to Aizawl can take most of a day.',
            'For journeys like these we arrange ALS or ICU ambulances with oxygen for the full trip plus a reserve, and crews used to hill driving. Champhai and Khawzawl in the east also face long drives to Aizawl. We check the road status with the partner operator before dispatch, especially after heavy rain.',
            'Lengpui Airport, about 30 km from Aizawl in Mamit district, has flights to Kolkata, Guwahati and other cities, and it is the usual starting point for an air ambulance. Many families travel to Guwahati, Kolkata or Vellore for advanced treatment. The free government 108 ambulance handles emergency pickups. Our helpline is for private BLS, ALS, ICU and ventilator ambulances arranged through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Lunglei or Siaha to Aizawl?', 'Yes. We arrange ALS or ICU ambulances from the southern districts to Zoram Medical College, Civil Hospital Aizawl or Synod Hospital. The hill drive is long, so oxygen and stops are planned in advance.'],
        ['Can a patient travel from Aizawl to Silchar or Guwahati by road?', 'Yes. We arrange ICU or ventilator ambulances along NH-306 to Silchar Medical College and onward to Guwahati. Share the discharge summary, and allow extra time during the monsoon.'],
        ['Which airport is used for an air ambulance from Mizoram?', 'Lengpui Airport near Aizawl. We arrange a ground ambulance from the home or hospital to Lengpui, the medical flight, and a receiving ambulance at the destination city such as Kolkata or Guwahati.'],
    ],
];
