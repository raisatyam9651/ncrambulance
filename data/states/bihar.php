<?php
/** Bihar: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    // Free government ambulance number used on this state's pages (default 108).
    'govt_number' => '102',
    'hubs' => [
        'patna'       => 'Patna: AIIMS Patna, IGIMS and Patna Medical College & Hospital (PMCH)',
        'gaya'        => 'Gaya: Anugrah Narayan Magadh Medical College & Hospital (ANMMCH)',
        'muzaffarpur' => 'Muzaffarpur: Sri Krishna Medical College & Hospital (SKMCH) and Homi Bhabha Cancer Hospital',
        'darbhanga'   => 'Darbhanga: Darbhanga Medical College & Hospital (DMCH)',
        'bhagalpur'   => 'Bhagalpur: Jawaharlal Nehru Medical College & Hospital (JLNMCH), Mayaganj',
        'purnia'      => 'Purnia: Government Medical College & Hospital (GMCH) Purnia',
        'siliguri'    => 'Siliguri: North Bengal Medical College & Hospital and private multispeciality hospitals',
        'varanasi'    => 'Varanasi: IMS-BHU (Sir Sunderlal Hospital)',
    ],
    'group_label' => 'division',
    'groups' => [
        'Patna'     => ['hubs' => ['patna', 'varanasi'], 'airport' => 'Patna or Varanasi', 'districts' => ['patna', 'nalanda', 'bhojpur', 'buxar', 'rohtas', 'kaimur']],
        'Magadh'    => ['hubs' => ['gaya', 'patna'], 'airport' => 'Gaya or Patna', 'districts' => ['gaya', 'nawada', 'aurangabad', 'jehanabad', 'arwal']],
        'Tirhut'    => ['hubs' => ['muzaffarpur', 'patna'], 'airport' => 'Patna or Darbhanga', 'districts' => ['muzaffarpur', 'east-champaran', 'west-champaran', 'sitamarhi', 'sheohar', 'vaishali']],
        'Saran'     => ['hubs' => ['patna', 'muzaffarpur'], 'airport' => 'Patna or Gorakhpur', 'districts' => ['saran', 'siwan', 'gopalganj']],
        'Darbhanga' => ['hubs' => ['darbhanga', 'patna'], 'airport' => 'Darbhanga or Patna', 'districts' => ['darbhanga', 'madhubani', 'samastipur']],
        'Kosi'      => ['hubs' => ['darbhanga', 'purnia', 'patna'], 'airport' => 'Darbhanga or Purnia', 'districts' => ['saharsa', 'supaul', 'madhepura']],
        'Purnia'    => ['hubs' => ['purnia', 'siliguri', 'patna'], 'airport' => 'Purnia or Bagdogra', 'districts' => ['purnia', 'katihar', 'araria', 'kishanganj']],
        'Bhagalpur' => ['hubs' => ['bhagalpur', 'patna'], 'airport' => 'Deoghar or Patna', 'districts' => ['bhagalpur', 'banka']],
        'Munger'    => ['hubs' => ['patna', 'bhagalpur'], 'airport' => 'Patna', 'districts' => ['munger', 'jamui', 'khagaria', 'lakhisarai', 'sheikhpura', 'begusarai']],
    ],
    'routes_to' => ['Delhi', 'Kolkata'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Bihar',
        'paras' => [
            'The Ganga splits Bihar into two very different halves. North Bihar, from Champaran to Purnia, lies on the flood plains of the Kosi, Gandak, Bagmati and Mahananda, and many blocks are cut off by water between July and September. South Bihar is drier and is crossed by the Grand Trunk Road (NH-19) through Kaimur, Rohtas, Aurangabad and Gaya. Patients from the north usually reach Patna over the Mahatma Gandhi Setu, the J.P. Setu or the Rajendra Setu at Mokama, and bridge traffic can add hours to a transfer.',
            'Tertiary care is concentrated in Patna: AIIMS Patna at Phulwari Sharif, IGIMS at Sheikhpura, and the older PMCH and NMCH. Outside the capital, the main government medical colleges are SKMCH in Muzaffarpur, DMCH in Darbhanga, ANMMCH in Gaya, JLNMCH in Bhagalpur and GMCH in Purnia. Families in western Bihar often go to IMS-BHU in Varanasi, while Kishanganj and Araria are closer to Siliguri than to Patna. Tell us the receiving hospital when you call, because the best route depends on it.',
            'For ICU, ventilator and cardiac transfers we arrange ambulances from partner operators, with a paramedic or doctor on board as the case needs, and we plan oxygen for the full journey plus a margin for delays. Long-distance moves to AIIMS Delhi or Kolkata are usually planned a day ahead, either by road or by air ambulance from Patna, Gaya, Darbhanga or the new Purnia airport.',
            'Our helpline is a private service that works alongside government ambulances. For a free government ambulance in Bihar, dial 102, or 112 after a road accident. Call us when you need a particular vehicle type, a doctor on board or a planned inter-city transfer.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Patna to AIIMS Delhi?', 'Yes. We arrange ICU and ventilator road ambulances for the long drive to Delhi, or an air ambulance from Patna airport. Share the patient\'s condition and the admission details so the crew can plan.'],
        ['Does flooding in north Bihar affect ambulance pickups?', 'It can. During the monsoon some roads in the Kosi, Mithila and Seemanchal areas close. We check open routes and bridges with the local operator before confirming the pickup plan with you.'],
        ['Is the 102 ambulance in Bihar free?', 'Yes, the government 102 ambulance is free. Our helpline is a separate private service for families who need a specific ambulance type, a doctor on board or a long-distance transfer.'],
    ],
];
