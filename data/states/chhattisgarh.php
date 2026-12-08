<?php
/** Chhattisgarh: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'raipur'    => 'Raipur: AIIMS Raipur, Dr. B.R. Ambedkar Memorial Hospital (Pt. JNM Medical College) and DKS Super Speciality Hospital',
        'bhilai'    => 'Bhilai: Jawaharlal Nehru Hospital and Research Centre (Sector 9) and Chandulal Chandrakar Memorial Government Medical College, Durg',
        'bilaspur'  => 'Bilaspur: Chhattisgarh Institute of Medical Sciences (CIMS) and Apollo Hospitals Bilaspur',
        'raigarh'   => 'Raigarh: Late Shri Lakhiram Agrawal Memorial Government Medical College Hospital',
        'jagdalpur' => 'Jagdalpur: Late Baliram Kashyap Memorial Government Medical College Hospital, Dimrapal',
        'ambikapur' => 'Ambikapur: Rajmata Shrimati Devendra Kumari Singhdeo Government Medical College Hospital',
        'nagpur'    => 'Nagpur: AIIMS Nagpur and Government Medical College and Hospital',
    ],
    'group_label' => 'division',
    'groups' => [
        'Raipur'   => ['hubs' => ['raipur'], 'airport' => 'Raipur', 'districts' => ['raipur', 'baloda-bazar', 'gariaband', 'mahasamund', 'dhamtari']],
        'Durg'     => ['hubs' => ['bhilai', 'raipur', 'nagpur'], 'airport' => 'Raipur', 'districts' => ['durg', 'balod', 'bemetara', 'rajnandgaon', 'kabirdham', 'khairagarh-chhuikhadan-gandai', 'mohla-manpur-ambagarh-chowki']],
        'Bilaspur' => ['hubs' => ['bilaspur', 'raipur', 'raigarh'], 'airport' => 'Bilaspur or Raipur', 'districts' => ['bilaspur', 'mungeli', 'korba', 'janjgir-champa', 'sakti', 'raigarh', 'sarangarh-bilaigarh', 'gaurela-pendra-marwahi']],
        'Surguja'  => ['hubs' => ['ambikapur', 'bilaspur', 'raipur'], 'airport' => 'Raipur or Bilaspur', 'districts' => ['surguja', 'surajpur', 'balrampur-ramanujganj', 'jashpur', 'koriya', 'manendragarh-chirmiri-bharatpur']],
        'Bastar'   => ['hubs' => ['jagdalpur', 'raipur'], 'airport' => 'Jagdalpur or Raipur', 'districts' => ['bastar', 'kondagaon', 'kanker', 'narayanpur', 'dantewada', 'bijapur', 'sukma']],
    ],
    'routes_to' => ['Nagpur', 'Hyderabad', 'Vellore'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Chhattisgarh',
        'paras' => [
            'Advanced care in Chhattisgarh is centred on Raipur, where AIIMS Raipur, the Dr. B.R. Ambedkar Memorial Hospital and the DKS Super Speciality Hospital take referrals from across the state. Bilaspur has CIMS and large private hospitals, Bhilai has the steel plant hospital in Sector 9, and government medical colleges at Jagdalpur, Ambikapur, Rajnandgaon, Raigarh and Korba handle first-level referrals in their regions.',
            'Geography makes some transfers long. In the south, Bastar division is heavily forested, and Jagdalpur is about 300 km from Raipur on NH-30 through the Keshkal ghat. Patients from Sukma, Bijapur or Narayanpur may travel for hours just to reach Jagdalpur. In the north, Surguja division is hilly, and Ambikapur patients often travel through Bilaspur to Raipur. For these journeys an ICU or ALS ambulance with full oxygen reserves is safer than a basic van.',
            'In the central plains, NH-53 links Raipur with Durg, Bhilai and Rajnandgaon and continues to Nagpur, which many families in the western districts also use for treatment. Coal mines, power plants and steel and cement industries around Korba, Raigarh, Bhilai and Baloda Bazar mean industrial injuries and burns are a real part of emergency work. Monsoon rain from June to September can flood rivers and cut forest roads in Bastar and Surguja.',
            'The free government ambulance in Chhattisgarh is 108, and 102 serves pregnant women and newborns. Our helpline arranges private BLS, ALS, ICU, ventilator and air ambulances through partner operators, with medical flights from Raipur, Bilaspur or Jagdalpur airports when the road journey is too long.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Jagdalpur or Bastar to AIIMS Raipur?', 'Yes. The road via NH-30 and the Keshkal ghat takes several hours, so we usually suggest an ICU or ALS ambulance with extra oxygen. Share the AIIMS Raipur referral details before departure.'],
        ['Do you arrange ambulances from Raipur to Nagpur or Hyderabad?', 'Yes. Nagpur is about 290 km away on NH-53, and Hyderabad is a much longer journey. We arrange ICU and ventilator ambulances for both, or an air ambulance when road travel is too long.'],
        ['Where do patients from Surguja usually go for specialised care?', 'Many start at the Government Medical College Hospital in Ambikapur. Complex cases usually travel on to Bilaspur or Raipur, and some families in Jashpur prefer Ranchi in Jharkhand, which can be closer.'],
    ],
];
