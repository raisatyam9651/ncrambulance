<?php
/** West Bengal: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    // Free government ambulance number used on this state's pages (default 108).
    'govt_number' => '112',
    'hubs' => [
        'kolkata'    => 'Kolkata: SSKM Hospital (IPGME&R), Medical College Kolkata, NRS Medical College and R.G. Kar Medical College',
        'kalyani'    => 'Kalyani: AIIMS Kalyani and College of Medicine & JNM Hospital',
        'bardhaman'  => 'Bardhaman: Burdwan Medical College & Hospital',
        'medinipur'  => 'Medinipur: Midnapore Medical College & Hospital',
        'bankura'    => 'Bankura: Bankura Sammilani Medical College & Hospital',
        'malda'      => 'Malda: Malda Medical College & Hospital',
        'baharampur' => 'Baharampur: Murshidabad Medical College & Hospital',
        'siliguri'   => 'Siliguri: North Bengal Medical College & Hospital and Siliguri District Hospital',
    ],
    'group_label' => 'division',
    'groups' => [
        'Presidency' => ['hubs' => ['kolkata', 'kalyani'], 'airport' => 'Kolkata', 'districts' => ['kolkata', 'howrah', 'north-24-parganas', 'south-24-parganas', 'nadia']],
        'Burdwan'    => ['hubs' => ['bardhaman', 'kolkata'], 'airport' => 'Kolkata or Durgapur (Andal)', 'districts' => ['purba-bardhaman', 'paschim-bardhaman', 'hooghly', 'birbhum']],
        'Medinipur'  => ['hubs' => ['medinipur', 'bankura', 'kolkata'], 'airport' => 'Kolkata or Ranchi', 'districts' => ['paschim-medinipur', 'purba-medinipur', 'jhargram', 'bankura', 'purulia']],
        'Malda'      => ['hubs' => ['malda', 'baharampur', 'kolkata'], 'airport' => 'Bagdogra or Kolkata', 'districts' => ['malda', 'murshidabad', 'uttar-dinajpur', 'dakshin-dinajpur']],
        'Jalpaiguri' => ['hubs' => ['siliguri', 'kolkata'], 'airport' => 'Bagdogra', 'districts' => ['jalpaiguri', 'darjeeling', 'kalimpong', 'cooch-behar', 'alipurduar']],
    ],
    'routes_to' => ['Vellore', 'Chennai', 'Bengaluru'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in West Bengal',
        'paras' => [
            'West Bengal runs from the Darjeeling and Kalimpong hills down to the Sundarbans delta on the Bay of Bengal, and most advanced care sits in Kolkata. Government teaching hospitals such as SSKM, Medical College, NRS and R.G. Kar, along with the private hospitals on the EM Bypass, take referrals from every district. AIIMS Kalyani in Nadia adds a second major referral point north of the city. In the north, North Bengal Medical College near Siliguri is the main government centre for the hills and the Dooars.',
            'Distance shapes most bookings. A transfer from Siliguri, Cooch Behar or Alipurduar to Kolkata covers well over 550 km on NH-12 through Raiganj, Malda, Farakka and Krishnanagar, usually overnight. For trips like this we arrange ALS or ICU ambulances with oxygen planned for the whole journey. From Asansol, Durgapur and Bardhaman, NH-19 and the Durgapur Expressway bring Kolkata much closer, so a well-equipped BLS or ALS vehicle often suits a stable patient.',
            'The hills and the delta need their own planning. Hill Cart Road (NH-110) and the Teesta valley stretch of NH-10 are prone to monsoon landslides, so a pickup in Darjeeling, Kurseong or Kalimpong may need a smaller vehicle down to the plains first. In the Sundarbans blocks of South and North 24 Parganas, patients from islands such as Gosaba or Sagar often cross a river by boat or ferry before a road ambulance can take over. Cyclones like Amphan and Yaas showed how quickly coastal roads in Purba Medinipur and the Sundarbans can close.',
            'Our helpline arranges BLS, ALS, ICU, ventilator and air ambulance transfers through partner ambulance operators. Government hospitals also run free referral transport for pregnant women and newborns. Many families travel to Vellore, Chennai or Bengaluru for planned treatment, and we can arrange the road leg to Kolkata or Bagdogra airport as well as the receiving ambulance at the other end.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Siliguri to Kolkata?', 'Yes. We arrange long-distance ALS and ICU ambulances from Siliguri and the rest of North Bengal to Kolkata hospitals, with oxygen planned for the full NH-12 journey. Air ambulance via Bagdogra is also possible.'],
        ['How do patients from the Sundarbans islands reach a hospital?', 'Many island patients cross the river by boat or ferry to a mainland point such as Canning, Namkhana or Kakdwip. We can arrange a road ambulance there to continue to Diamond Harbour or Kolkata.'],
        ['Can you arrange a transfer between Kolkata hospitals and AIIMS Kalyani?', 'Yes. AIIMS Kalyani is in Nadia district, north of Kolkata via the Kalyani Expressway. We arrange BLS, ALS and ICU ambulances for these transfers once the receiving hospital confirms it can admit the patient.'],
    ],
];
