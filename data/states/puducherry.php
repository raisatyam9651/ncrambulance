<?php
/** Puducherry: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'puducherry' => 'Puducherry: JIPMER, Indira Gandhi Government General Hospital and Pondicherry Institute of Medical Sciences (PIMS)',
        'chennai'    => 'Chennai: Rajiv Gandhi Government General Hospital and other tertiary hospitals',
        'karaikal'   => 'Karaikal: Government General Hospital, the teaching hospital of JIPMER Karaikal',
        'thanjavur'  => 'Thanjavur: Thanjavur Medical College Hospital',
        'kannur'     => 'Kannur and Thalassery: Government Medical College Kannur, General Hospital Thalassery and Malabar Cancer Centre',
        'kozhikode'  => 'Kozhikode: Government Medical College Hospital, Kozhikode',
        'kakinada'   => 'Kakinada: Government General Hospital (Rangaraya Medical College)',
    ],
    'group_label' => 'region',
    'groups' => [
        'Puducherry' => ['hubs' => ['puducherry', 'chennai'], 'airport' => 'Chennai or Puducherry', 'districts' => ['puducherry']],
        'Karaikal'   => ['hubs' => ['karaikal', 'puducherry', 'thanjavur'], 'airport' => 'Tiruchirappalli', 'districts' => ['karaikal']],
        'Mahe'       => ['hubs' => ['kannur', 'kozhikode'], 'airport' => 'Kannur', 'districts' => ['mahe']],
        'Yanam'      => ['hubs' => ['kakinada'], 'airport' => 'Rajahmundry', 'districts' => ['yanam']],
    ],
    'routes_to' => ['Chennai', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Puducherry',
        'paras' => [
            'Puducherry is not one block of land. Its four districts are scattered across three states: Puducherry and Karaikal sit on the Tamil Nadu coast, Mahe is a small enclave on the Kerala coast next to Thalassery, and Yanam lies inside Andhra Pradesh near Kakinada. Each one depends on a different set of hospitals and roads, so the right ambulance plan changes with the district.',
            'In the Puducherry region, JIPMER is the main tertiary centre. It is a national institute that also receives large numbers of patients from Viluppuram, Cuddalore, Kallakurichi and Tiruvannamalai in Tamil Nadu. Indira Gandhi Government General Hospital and private medical colleges at Kalapet and Pillaiyarkuppam add capacity. Chennai is about 150 km north along the East Coast Road, the usual route for transfers to Chennai hospitals or the airport.',
            'Karaikal, around 130 km south in the Cauvery delta, has its own Government General Hospital, which is also the teaching hospital of JIPMER Karaikal. Complex cases there usually go to JIPMER Puducherry or Thanjavur. Mahe patients mostly use hospitals in Thalassery, Kannur and Kozhikode, and Yanam patients use Kakinada. The northeast monsoon from October to December brings cyclones to this coast, and low roads can flood.',
            'In an emergency, call 108, the free government ambulance number. Our helpline arranges private ALS, ICU and ventilator ambulances through partner operators for transfers within each district and to Chennai, Vellore or Bengaluru. For air ambulance cases, Mahe families usually fly from Kannur and Yanam families from Rajahmundry, so the plan starts from those airports rather than Puducherry.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Puducherry to Chennai?', 'Yes. We arrange ALS and ICU ambulances from Puducherry to Chennai hospitals and Chennai airport, usually along the East Coast Road, a drive of about 150 km. Share the receiving hospital details when you call.'],
        ['Which hospitals do Mahe patients usually go to?', 'Mahe has a Government General Hospital for routine and emergency care. For specialist treatment, families usually go to nearby Thalassery, Kannur or Kozhikode in Kerala, and we arrange ambulances on these routes.'],
        ['Can you arrange an ambulance from Karaikal to JIPMER Puducherry?', 'Yes. We arrange BLS, ALS and ICU ambulances from Karaikal to JIPMER, a coastal drive of around 130 km through Tamil Nadu. Carry the referral letter and previous reports with the patient.'],
    ],
];
