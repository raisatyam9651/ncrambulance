<?php
/** Dadra and Nagar Haveli and Daman and Diu: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'silvassa' => 'Silvassa: Shri Vinoba Bhave Civil Hospital and NAMO Medical Education and Research Institute',
        'daman'    => 'Daman: Government Hospital, Marwad (Nani Daman)',
        'diu'      => 'Diu: Government Hospital, Diu',
        'vapi'     => 'Vapi: Haria L.G. Rotary Hospital and other private hospitals',
        'surat'    => 'Surat: New Civil Hospital, SMIMER Hospital and Kiran Multi Super Speciality Hospital',
        'mumbai'   => 'Mumbai: Tata Memorial Hospital, KEM Hospital and other tertiary hospitals',
        'rajkot'   => 'Rajkot: AIIMS Rajkot and PDU Government Medical College and Civil Hospital',
    ],
    'group_label' => 'region',
    'groups' => [
        'Dadra and Nagar Haveli' => ['hubs' => ['silvassa', 'vapi', 'mumbai'], 'airport' => 'Surat or Mumbai', 'districts' => ['dadra-and-nagar-haveli']],
        'Daman coast'            => ['hubs' => ['daman', 'vapi', 'surat'], 'airport' => 'Surat or Mumbai', 'districts' => ['daman']],
        'Diu island'             => ['hubs' => ['diu', 'rajkot'], 'airport' => 'Diu, or Rajkot (Hirasar)', 'districts' => ['diu']],
    ],
    'routes_to' => ['Mumbai', 'Surat', 'Ahmedabad'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Dadra and Nagar Haveli and Daman and Diu',
        'paras' => [
            'This union territory has had a single administration since Dadra and Nagar Haveli and Daman and Diu were merged in January 2020, but it is still made of separate pieces of land.Dadra and Nagar Haveli and Daman sit on the mainland between Gujarat and Maharashtra, close to Vapi and NH-48. Diu is an island off the southern Saurashtra coast, hundreds of kilometres away by road. Each part has different hospitals and different referral routes, so tell us exactly where the patient is before anything else.',
            'Silvassa has the main hospital of the territory, Shri Vinoba Bhave Civil Hospital, which now works with the NAMO Medical Education and Research Institute, and there is a Sub District Hospital at Khanvel. Daman has the Government Hospital at Marwad. For specialised care, families from both areas often go first to Vapi, then to Surat or Mumbai. Mumbai is roughly 170 to 190 km from Silvassa and Daman on NH-48, a common route for cardiac and cancer treatment.',
            'Diu has the Government Hospital in Diu town for emergencies. Serious cases usually cross to Una in Gujarat and travel on to Junagadh, Rajkot or Ahmedabad, a long road journey where an ICU ambulance with enough oxygen is the safer choice. Diu also has an airport, which can help in some air ambulance cases.',
            'Industrial estates in Silvassa, Dadra and Daman, heavy monsoon rain in the hilly Nagar Haveli interior, and weekend tourist traffic at the beaches all shape emergency needs here. Dial 108 for the free government ambulance. Our helpline arranges private BLS, ICU, ventilator and air ambulances through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Silvassa or Daman to Mumbai?', 'Yes. It is a common route on NH-48. We arrange BLS, ICU and ventilator ambulances and suggest leaving outside Mumbai peak hours where the patient\'s condition allows.'],
        ['Where are patients from Diu usually referred?', 'Most serious cases go by road through Una to Junagadh, Rajkot or Ahmedabad in Gujarat. For these long journeys we arrange ICU ambulances with oxygen backup, and air ambulance options where suitable.'],
    ],
];
