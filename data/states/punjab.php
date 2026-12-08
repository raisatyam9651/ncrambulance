<?php
/** Punjab: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'chandigarh' => 'Chandigarh: PGIMER, GMCH Sector 32 and GMSH Sector 16',
        'mohali'     => 'Mohali: Fortis Hospital, Max Super Speciality Hospital and Homi Bhabha Cancer Hospital, New Chandigarh',
        'ludhiana'   => 'Ludhiana: Dayanand Medical College & Hospital (DMCH) and Christian Medical College & Hospital (CMC)',
        'amritsar'   => 'Amritsar: Guru Nanak Dev Hospital (Government Medical College) and Sri Guru Ram Das Institute of Medical Sciences & Research',
        'patiala'    => 'Patiala: Rajindra Hospital (Government Medical College Patiala)',
        'bathinda'   => 'Bathinda: AIIMS Bathinda and Advanced Cancer Institute',
        'faridkot'   => 'Faridkot: Guru Gobind Singh Medical College & Hospital',
    ],
    // Five official divisions.
    'group_label' => 'division',
    'groups' => [
        'Faridkot'  => ['hubs' => ['bathinda', 'faridkot', 'ludhiana'], 'airport' => 'Bathinda or Chandigarh', 'districts' => ['bathinda', 'faridkot', 'mansa']],
        'Ferozepur' => ['hubs' => ['faridkot', 'ludhiana', 'bathinda'], 'airport' => 'Amritsar or Bathinda', 'districts' => ['ferozepur', 'fazilka', 'moga', 'sri-muktsar-sahib']],
        'Jalandhar' => ['hubs' => ['amritsar', 'ludhiana', 'chandigarh'], 'airport' => 'Amritsar', 'districts' => ['jalandhar', 'amritsar', 'gurdaspur', 'hoshiarpur', 'kapurthala', 'pathankot', 'tarn-taran']],
        'Patiala'   => ['hubs' => ['patiala', 'ludhiana', 'chandigarh'], 'airport' => 'Chandigarh', 'districts' => ['patiala', 'barnala', 'fatehgarh-sahib', 'ludhiana', 'malerkotla', 'sangrur']],
        'Rupnagar'  => ['hubs' => ['chandigarh', 'mohali'], 'airport' => 'Chandigarh', 'districts' => ['rupnagar', 'sahibzada-ajit-singh-nagar', 'shaheed-bhagat-singh-nagar']],
    ],
    'routes_to' => ['Chandigarh', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Punjab',
        'paras' => [
            'Punjab is compact and flat, with a dense road network, so most transfers within the state take a few hours at most. The strongest referral pull is towards Chandigarh, where PGIMER and GMCH Sector 32 take serious cases from every district, and to the large Mohali hospitals just across the boundary. Within Punjab, DMCH and CMC in Ludhiana, the government medical colleges in Amritsar, Patiala and Faridkot, and AIIMS Bathinda carry much of the tertiary load.',
            'The busiest corridor is NH-44, which follows the old Grand Trunk Road from Delhi through Rajpura and Ludhiana to Jalandhar. From there the GT Road continues to Amritsar, while NH-44 turns north towards Pathankot and Jammu. The route carries heavy truck traffic, and highway accidents are a common reason for trauma transfers. In the Malwa belt, families from Bathinda, Mansa, Muktsar and Fazilka often travel for cancer care to Bathinda, Faridkot, Sangrur or Chandigarh.',
            'Weather shapes timing. In December and January, dense fog can bring highway visibility close to zero and can delay air ambulance flights, so night transfers need an experienced driver and extra time. During the monsoon, the Ravi, Beas and Sutlej have flooded roads in border districts such as Gurdaspur, Kapurthala, Ferozepur and Fazilka in recent years, and the Ghaggar has done the same around Patiala and Sangrur.',
            'For air ambulance moves, Chandigarh and Amritsar airports are the usual options. The free government 108 ambulance handles emergency pickups in Punjab. Our helpline arranges private BLS, ALS, ICU and ventilator ambulances through partner operators, including transfers to PGIMER Chandigarh and longer trips to Delhi.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance to PGIMER Chandigarh from anywhere in Punjab?', 'Yes. We arrange ambulances to PGIMER and other Chandigarh and Mohali hospitals from every district. Keep the referral slip and recent reports ready, as PGIMER emergency may ask for them on arrival.'],
        ['Does winter fog affect ambulance transfers in Punjab?', 'It can. Dense fog in December and January slows highway driving and can delay air ambulance flights. Tell us early so the operator can plan extra travel time and a suitable vehicle.'],
        ['Can you arrange an ambulance from Punjab to Delhi?', 'Yes. We arrange ALS, ICU and ventilator ambulances from Punjab to Delhi hospitals along NH-44. Share the patient\'s condition and destination hospital so we can match the right vehicle and crew.'],
    ],
];
