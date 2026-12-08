<?php
/** Rajasthan: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'jaipur'    => 'Jaipur: SMS Hospital (SMS Medical College), Mahatma Gandhi Hospital Sitapura and Eternal Hospital',
        'jodhpur'   => 'Jodhpur: AIIMS Jodhpur, MDM Hospital and Mahatma Gandhi Hospital (Dr S.N. Medical College)',
        'bikaner'   => 'Bikaner: PBM Hospital (Sardar Patel Medical College) and Acharya Tulsi Regional Cancer Treatment & Research Institute',
        'udaipur'   => 'Udaipur: MB Hospital (RNT Medical College), Geetanjali Medical College & Hospital and Pacific Medical College & Hospital',
        'kota'      => 'Kota: MBS Hospital and New Medical College Hospital (Government Medical College Kota)',
        'ajmer'     => 'Ajmer: JLN Hospital (Jawaharlal Nehru Medical College)',
        'ahmedabad' => 'Ahmedabad: Civil Hospital Asarwa, U.N. Mehta Institute of Cardiology and Gujarat Cancer & Research Institute',
        'delhi'     => 'Delhi: AIIMS New Delhi, Safdarjung and other tertiary hospitals',
    ],
    // Seven official divisions (Banswara, Pali and Sikar divisions were abolished in December 2024).
    'group_label' => 'division',
    'groups' => [
        'Ajmer'     => ['hubs' => ['ajmer', 'jaipur'], 'airport' => 'Kishangarh or Jaipur', 'districts' => ['ajmer', 'beawar', 'bhilwara', 'didwana-kuchaman', 'nagaur', 'tonk']],
        'Bharatpur' => ['hubs' => ['jaipur', 'delhi'], 'airport' => 'Jaipur or Agra', 'districts' => ['bharatpur', 'deeg', 'dholpur', 'karauli', 'sawai-madhopur']],
        'Bikaner'   => ['hubs' => ['bikaner', 'jaipur'], 'airport' => 'Bikaner or Jaipur', 'districts' => ['bikaner', 'churu', 'hanumangarh', 'sri-ganganagar']],
        'Jaipur'    => ['hubs' => ['jaipur', 'delhi'], 'airport' => 'Jaipur or Delhi (IGI)', 'districts' => ['jaipur', 'alwar', 'dausa', 'jhunjhunu', 'khairthal-tijara', 'kotputli-behror', 'sikar']],
        'Jodhpur'   => ['hubs' => ['jodhpur', 'ahmedabad'], 'airport' => 'Jodhpur or Jaisalmer', 'districts' => ['jodhpur', 'balotra', 'barmer', 'jaisalmer', 'jalore', 'pali', 'phalodi', 'sirohi']],
        'Kota'      => ['hubs' => ['kota', 'jaipur'], 'airport' => 'Jaipur', 'districts' => ['kota', 'baran', 'bundi', 'jhalawar']],
        'Udaipur'   => ['hubs' => ['udaipur', 'ahmedabad'], 'airport' => 'Udaipur', 'districts' => ['udaipur', 'banswara', 'chittorgarh', 'dungarpur', 'pratapgarh', 'rajsamand', 'salumbar']],
    ],
    'routes_to' => ['Delhi', 'Ahmedabad'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Rajasthan',
        'paras' => [
            'Rajasthan is India\'s largest state by area, and distance decides most ambulance bookings here. Tertiary care is concentrated in Jaipur, at AIIMS Jodhpur and in the medical college hospitals of Bikaner, Udaipur, Kota and Ajmer. A patient in Jaisalmer faces a drive of roughly 285 km to Jodhpur, and families in Barmer, Churu or Sri Ganganagar often travel 200 km or more for specialist care. For journeys this long we arrange ALS or ICU ambulances carrying enough oxygen for the full trip plus a reserve.',
            'Heat is the other big factor. From April to June, daytime temperatures in the Thar often cross 45 degrees Celsius, so a working air conditioner and a charged backup power supply for monitors and suction matter as much as the equipment list. Dust storms can cut visibility on desert highways. In the monsoon, low-lying roads in the south and east, around Kota, Jhalawar and Banswara, can flood after heavy rain.',
            'Most long transfers run on NH-48, which links Delhi, Jaipur, Ajmer, Udaipur and Ahmedabad. Patients from Alwar, Khairthal-Tijara and Kotputli-Behror often go to Delhi NCR, which is as close as Jaipur for them, while families in Udaipur, Banswara, Dungarpur and Sirohi commonly head to Ahmedabad. In the north, Sri Ganganagar and Hanumangarh patients are referred to Bikaner or to Bathinda and Ludhiana in neighbouring Punjab.',
            'Air ambulance flights can use Jaipur, Jodhpur and Udaipur airports, with Bikaner, Jaisalmer and Kishangarh as further options subject to clearance. The free government 108 ambulance handles emergency pickups across the state. Our helpline is for families who need a private BLS, ALS, ICU or ventilator ambulance for a planned or long-distance transfer, which we arrange through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Jaisalmer or Barmer to AIIMS Jodhpur?', 'Yes. Call our helpline with the patient\'s condition and pickup point. We arrange an ALS or ICU ambulance from partner operators, with enough oxygen for the long desert drive to Jodhpur.'],
        ['Can a ventilator patient be moved from Jaipur to Delhi by road?', 'Often, yes. We arrange ventilator ambulances with a trained crew for the Jaipur to Delhi run on NH-48. Share the discharge summary so the operator can plan oxygen and medicines for the journey.'],
        ['How do I plan a patient transfer during Rajasthan\'s summer heat?', 'Ask for an air-conditioned ambulance and avoid the hottest afternoon hours if the treating doctor agrees. Keep medicines and reports ready, and tell us about the patient\'s condition when booking.'],
    ],
];
