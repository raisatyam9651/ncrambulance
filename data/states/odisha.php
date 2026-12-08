<?php
/** Odisha: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'bhubaneswar' => 'Bhubaneswar: AIIMS Bhubaneswar, Capital Hospital, IMS & SUM Hospital and KIMS',
        'cuttack'     => 'Cuttack: SCB Medical College & Hospital, Acharya Harihar Post Graduate Institute of Cancer and Sardar Vallabhbhai Patel Post Graduate Institute of Paediatrics',
        'berhampur'   => 'Berhampur: MKCG Medical College & Hospital',
        'burla'       => 'Burla: Veer Surendra Sai Institute of Medical Sciences and Research (VIMSAR)',
        'rourkela'    => 'Rourkela: Ispat General Hospital and Rourkela Government Hospital',
        'koraput'     => 'Koraput: Saheed Laxman Nayak Medical College & Hospital',
        'kolkata'     => 'Kolkata: SSKM Hospital (IPGME&R) and other tertiary hospitals',
    ],
    'group_label' => 'division',
    'groups' => [
        'Central'  => ['hubs' => ['bhubaneswar', 'cuttack', 'kolkata'], 'airport' => 'Bhubaneswar', 'districts' => ['balasore', 'bhadrak', 'cuttack', 'jagatsinghpur', 'jajpur', 'kendrapara', 'khordha', 'mayurbhanj', 'nayagarh', 'puri']],
        'Northern' => ['hubs' => ['burla', 'rourkela', 'bhubaneswar'], 'airport' => 'Jharsuguda or Bhubaneswar', 'districts' => ['angul', 'balangir', 'bargarh', 'deogarh', 'dhenkanal', 'jharsuguda', 'kendujhar', 'sambalpur', 'subarnapur', 'sundargarh']],
        'Southern' => ['hubs' => ['berhampur', 'koraput', 'bhubaneswar'], 'airport' => 'Bhubaneswar, Jeypore or Visakhapatnam', 'districts' => ['boudh', 'gajapati', 'ganjam', 'kalahandi', 'kandhamal', 'koraput', 'malkangiri', 'nabarangpur', 'nuapada', 'rayagada']],
    ],
    'routes_to' => ['Kolkata', 'Vellore', 'Hyderabad'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Odisha',
        'paras' => [
            'Advanced care in Odisha is concentrated in the Bhubaneswar and Cuttack twin cities. AIIMS Bhubaneswar, Capital Hospital and the large private hospitals in the capital, together with SCB Medical College in Cuttack, take referrals from all 30 districts. Away from the coast, the main government referral centres are VIMSAR at Burla for western Odisha, MKCG Medical College at Berhampur for the south, and SLN Medical College at Koraput for the tribal hill districts.',
            'The coastal belt is served by NH-16, which runs from Balasore and Bhadrak through Cuttack and Bhubaneswar to Berhampur, so transfers along it are fairly direct. Inland trips are much longer. From Malkangiri, Nabarangpur or Kalahandi, the road to Bhubaneswar crosses the Eastern Ghats and can take most of a day, and from Sundargarh or Bargarh it means a long run on NH-55 via Sambalpur and Angul. For journeys like these we arrange ALS or ICU ambulances with oxygen planned for the full distance.',
            'Weather matters here. Cyclones such as Phailin and Fani struck the Ganjam and Puri coasts, and monsoon floods on the Mahanadi, Brahmani and Baitarani can cut roads in Kendrapara, Jajpur and Jagatsinghpur. During a cyclone warning, a planned transfer is best moved earlier or later, and an urgent one may need a route that avoids flooded stretches. In the hill districts of Kandhamal, Koraput and Rayagada, sharp ghat bends make steady driving and a well-secured patient more important than speed.',
            'The free 108 government ambulance handles emergency pickups across the state. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulance transfers through partner ambulance operators, including road transfers to Kolkata and medical flights from Bhubaneswar or Jharsuguda for families heading to Vellore, Hyderabad or Chennai.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Bhubaneswar to CMC Vellore?', 'Yes. We can arrange a long-distance ICU road ambulance or, for unstable patients, an air ambulance from Bhubaneswar with ground ambulances at both ends. Keep the medical summary ready when you call.'],
        ['How are patients from Koraput or Malkangiri moved to a bigger hospital?', 'Most first reach SLN Medical College in Koraput or MKCG in Berhampur, then go on to Bhubaneswar if needed. We arrange ALS or ICU ambulances suited to these long ghat-road journeys.'],
        ['Can a patient be shifted during a cyclone warning in Odisha?', 'It depends on official advisories and road conditions. For an urgent transfer we check which routes are open and arrange a suitable ambulance; for planned moves we suggest travelling before or after the storm.'],
    ],
];
