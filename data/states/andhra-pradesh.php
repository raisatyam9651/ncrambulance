<?php
/** Andhra Pradesh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'visakhapatnam' => 'Visakhapatnam: King George Hospital (KGH), Visakha Institute of Medical Sciences (VIMS) and Homi Bhabha Cancer Hospital',
        'kakinada'      => 'Kakinada: Government General Hospital (Rangaraya Medical College) Kakinada and Government General Hospital Rajamahendravaram',
        'vijayawada'    => 'Vijayawada: Government General Hospital Vijayawada, AIIMS Mangalagiri and Government General Hospital Guntur',
        'tirupati'      => 'Tirupati: SVIMS, SVRR Government General Hospital (Ruia) and Sri Padmavathi Children\'s Heart Centre',
        'kurnool'       => 'Kurnool: Government General Hospital (Kurnool Medical College) Kurnool',
        'hyderabad'     => 'Hyderabad: NIMS, Osmania General Hospital and large private hospitals',
        'chennai'       => 'Chennai: Rajiv Gandhi Government General Hospital, large private hospitals and CMC Vellore nearby',
        'bengaluru'     => 'Bengaluru: NIMHANS, Sri Jayadeva Institute of Cardiovascular Sciences and large private hospitals',
    ],
    'group_label' => 'region',
    'groups' => [
        'Uttarandhra'                   => ['hubs' => ['visakhapatnam'], 'airport' => 'Visakhapatnam (Bhogapuram)', 'districts' => ['srikakulam', 'parvathipuram-manyam', 'vizianagaram', 'visakhapatnam', 'anakapalli', 'alluri-sitharama-raju']],
        'Godavari'                      => ['hubs' => ['kakinada', 'visakhapatnam', 'vijayawada'], 'airport' => 'Rajahmundry or Vijayawada', 'districts' => ['kakinada', 'east-godavari', 'dr-br-ambedkar-konaseema', 'polavaram', 'west-godavari', 'eluru']],
        'Krishna-Guntur'                => ['hubs' => ['vijayawada', 'hyderabad'], 'airport' => 'Vijayawada (Gannavaram)', 'districts' => ['ntr', 'krishna', 'guntur', 'palnadu', 'bapatla']],
        'South Coastal'                 => ['hubs' => ['vijayawada', 'tirupati', 'chennai'], 'airport' => 'Vijayawada or Tirupati', 'districts' => ['prakasam', 'markapuram', 'sri-potti-sriramulu-nellore']],
        'Rayalaseema (Kurnool-Anantapur)' => ['hubs' => ['kurnool', 'hyderabad', 'bengaluru'], 'airport' => 'Hyderabad or Bengaluru', 'districts' => ['kurnool', 'nandyal', 'anantapur', 'sri-sathya-sai']],
        'Rayalaseema (Kadapa-Tirupati)'   => ['hubs' => ['tirupati', 'chennai', 'bengaluru'], 'airport' => 'Tirupati (Renigunta) or Kadapa', 'districts' => ['ysr-kadapa', 'annamayya', 'tirupati', 'chittoor']],
    ],
    'routes_to' => ['Hyderabad', 'Chennai', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Andhra Pradesh',
        'paras' => [
            'Andhra Pradesh has no single medical capital. Tertiary care is spread along the coast and the south: King George Hospital and VIMS in Visakhapatnam, the Government General Hospitals at Kakinada, Rajamahendravaram, Vijayawada and Guntur, AIIMS Mangalagiri between Vijayawada and Guntur, SVIMS and Ruia Hospital in Tirupati, and the Government General Hospital in Kurnool. For complex care many families still travel out of the state: to Hyderabad on NH-65 and NH-44, to Chennai and CMC Vellore from the south, and to Bengaluru from Anantapur and Sri Sathya Sai.',
            'The coast shapes most transfers. NH-16 runs the full length of the state from Srikakulam to Tada, and the long coastline is exposed to cyclones between October and December. The Godavari and Krishna flood in the monsoon, and in September 2024 the Budameru flash flood left large parts of Vijayawada under water. Inland, the agency areas of Paderu, Araku, Rampachodavaram and Parvathipuram depend on ghat roads, where an ALS ambulance with oxygen backup is the safer choice.',
            'Rayalaseema is drier, but distances are long. Kurnool, Nandyal and Anantapur feed NH-44 towards Hyderabad or Bengaluru, Kadapa links to Tirupati and Chennai, and the Srisailam and Tirumala ghat roads add slow, winding stretches. For long ICU transfers in summer heat, working air conditioning, spare oxygen and a trained crew matter on every trip.',
            'Our helpline arranges BLS, ALS, ICU, ventilator and cardiac ambulances through partner operators in all 28 districts, including the new Polavaram and Markapuram districts. Air ambulance transfers usually start from Visakhapatnam\'s new airport at Bhogapuram, Vijayawada, Rajahmundry or Tirupati. For an immediate emergency, call the free government 108 service first.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Vijayawada or Guntur to Hyderabad?', 'Yes. We arrange ICU, ventilator and patient-transfer ambulances from Vijayawada, Guntur and the Krishna delta to Hyderabad hospitals, usually along NH-65 through Suryapet. Share the patient\'s condition so the right crew is planned.'],
        ['Do you arrange transfers from Tirupati or Chittoor to CMC Vellore or Chennai?', 'Yes. Families in Tirupati, Chittoor and Annamayya often choose CMC Vellore or Chennai hospitals. We arrange ICU and patient-transfer ambulances on these routes and can plan the return journey after discharge.'],
        ['Which airports are used for air ambulances in Andhra Pradesh?', 'Medical flights usually use Bhogapuram (Visakhapatnam), Vijayawada, Rajahmundry or Tirupati. We coordinate the ground ICU ambulance from your town to the aircraft and from the destination airport to the receiving hospital.'],
    ],
];
