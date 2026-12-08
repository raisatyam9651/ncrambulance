<?php
/** Madhya Pradesh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'bhopal'   => 'Bhopal: AIIMS Bhopal, Hamidia Hospital (Gandhi Medical College) and Bhopal Memorial Hospital & Research Centre',
        'indore'   => 'Indore: MY Hospital (MGM Medical College), Bombay Hospital and CHL Hospital',
        'jabalpur' => 'Jabalpur: NSCB Medical College Hospital and Seth Govind Das Victoria District Hospital',
        'gwalior'  => 'Gwalior: Jayarogya Hospital (Gajra Raja Medical College) and Cancer Hospital & Research Institute',
        'rewa'     => 'Rewa: Sanjay Gandhi Memorial Hospital (Shyam Shah Medical College) and Super Speciality Hospital Rewa',
        'sagar'    => 'Sagar: Bundelkhand Medical College and District Hospital Sagar',
        'nagpur'   => 'Nagpur: AIIMS Nagpur, Government Medical College Nagpur and Indira Gandhi Government Medical College (Mayo Hospital)',
        'delhi'    => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    // Ten official revenue divisions.
    'group_label' => 'division',
    'groups' => [
        'Bhopal'       => ['hubs' => ['bhopal'], 'airport' => 'Bhopal', 'districts' => ['bhopal', 'raisen', 'rajgarh', 'sehore', 'vidisha']],
        'Chambal'      => ['hubs' => ['gwalior', 'delhi'], 'airport' => 'Gwalior', 'districts' => ['morena', 'bhind', 'sheopur']],
        'Gwalior'      => ['hubs' => ['gwalior', 'bhopal', 'delhi'], 'airport' => 'Gwalior', 'districts' => ['gwalior', 'ashoknagar', 'datia', 'guna', 'shivpuri']],
        'Indore'       => ['hubs' => ['indore'], 'airport' => 'Indore', 'districts' => ['indore', 'alirajpur', 'barwani', 'burhanpur', 'dhar', 'jhabua', 'khandwa', 'khargone']],
        'Jabalpur'     => ['hubs' => ['jabalpur', 'nagpur'], 'airport' => 'Jabalpur or Nagpur', 'districts' => ['jabalpur', 'balaghat', 'chhindwara', 'dindori', 'katni', 'mandla', 'narsinghpur', 'pandhurna', 'seoni']],
        'Narmadapuram' => ['hubs' => ['bhopal', 'nagpur'], 'airport' => 'Bhopal', 'districts' => ['narmadapuram', 'betul', 'harda']],
        'Rewa'         => ['hubs' => ['rewa', 'jabalpur'], 'airport' => 'Rewa or Jabalpur', 'districts' => ['rewa', 'maihar', 'mauganj', 'satna', 'sidhi', 'singrauli']],
        'Sagar'        => ['hubs' => ['sagar', 'bhopal', 'jabalpur'], 'airport' => 'Bhopal or Khajuraho', 'districts' => ['sagar', 'chhatarpur', 'damoh', 'niwari', 'panna', 'tikamgarh']],
        'Shahdol'      => ['hubs' => ['jabalpur', 'rewa'], 'airport' => 'Jabalpur', 'districts' => ['shahdol', 'anuppur', 'umaria']],
        'Ujjain'       => ['hubs' => ['indore'], 'airport' => 'Indore', 'districts' => ['ujjain', 'agar-malwa', 'dewas', 'mandsaur', 'neemuch', 'ratlam', 'shajapur']],
    ],
    'routes_to' => ['Delhi', 'Nagpur', 'Mumbai'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Madhya Pradesh',
        'paras' => [
            'Madhya Pradesh sits in the middle of India, and its tertiary care is spread across a handful of cities: AIIMS Bhopal and Hamidia Hospital in Bhopal, MY Hospital in Indore, NSCB Medical College in Jabalpur, Gajra Raja Medical College in Gwalior and Shyam Shah Medical College in Rewa. Many districts are 150 to 300 km from the nearest of these, so the choice between a basic ambulance and an ALS or ICU unit often depends on the length of the drive as much as on the patient\'s condition.',
            'The terrain changes a lot. The Vindhya and Satpura ranges and the forest belts around Mandla, Dindori, Balaghat and Betul have winding ghat roads where speeds stay low. Tribal districts in the west, such as Jhabua, Alirajpur and Barwani, can be several hours from an ICU bed. In the monsoon, the Narmada and its tributaries can flood causeways and low bridges, and in summer the Gwalior and Chambal belt gets very hot, so air conditioning and oxygen backup matter on long runs.',
            'Referral corridors often cross state lines. Families in Chhindwara, Pandhurna, Seoni, Balaghat and Betul often go to Nagpur, which is closer for them than Bhopal. Patients from Gwalior, Morena and Bhind regularly travel to Delhi, and some families in Singrauli head to Varanasi. For complex cancer or cardiac care, some patients go on to Mumbai.',
            'Air ambulance flights usually operate from Bhopal, Indore, Jabalpur or Gwalior, with Khajuraho and Rewa as further options subject to clearance. The free government 108 ambulance covers emergency pickups across the state. Our helpline arranges private BLS, ALS, ICU and ventilator ambulances through partner operators for planned transfers, hospital-to-hospital shifts and long-distance trips.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Chhindwara or Seoni to Nagpur?', 'Yes. Many families in southern Madhya Pradesh choose Nagpur. Call our helpline with the patient\'s details and we will arrange a suitable BLS, ALS or ICU ambulance through a partner operator.'],
        ['Do you arrange ambulances from Indore or Bhopal to Mumbai?', 'Yes. We arrange long-distance ALS and ICU ambulances to Mumbai and other cities. For very long or unstable transfers, ask us about an air ambulance from Indore or Bhopal airport.'],
        ['Is the 108 ambulance free in Madhya Pradesh?', 'Yes. Dial 108 for the free government emergency ambulance. Our helpline is a private service, useful when you need an ICU or ventilator ambulance, an inter-city transfer or a specific destination hospital.'],
    ],
];
