<?php
/** Nagaland: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'kohima'     => 'Kohima: Naga Hospital Authority Kohima (teaching hospital of NIMSR) and Oking Hospital',
        'dimapur'    => 'Dimapur: Christian Institute of Health Sciences and Research (CIHSR), District Hospital Dimapur and Eden Medical Centre',
        'mokokchung' => 'Mokokchung: Imkongliba Memorial District Hospital (IMDH)',
        'jorhat'     => 'Jorhat: Jorhat Medical College and Hospital',
        'dibrugarh'  => 'Dibrugarh: Assam Medical College and Hospital (AMCH)',
        'guwahati'   => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
    ],
    // Nagaland has no official administrative divisions; these are geographic regions.
    'group_label' => 'region',
    'groups' => [
        'Kohima and Phek'   => ['hubs' => ['kohima', 'dimapur'], 'airport' => 'Dimapur', 'districts' => ['kohima', 'tseminyu', 'phek', 'meluri']],
        'Dimapur Plains'    => ['hubs' => ['dimapur', 'guwahati'], 'airport' => 'Dimapur', 'districts' => ['dimapur', 'chumoukedima', 'niuland', 'peren']],
        'Central Nagaland'  => ['hubs' => ['mokokchung', 'jorhat', 'kohima'], 'airport' => 'Jorhat or Dimapur', 'districts' => ['mokokchung', 'wokha', 'zunheboto']],
        'Eastern Nagaland'  => ['hubs' => ['mokokchung', 'kohima', 'jorhat'], 'airport' => 'Jorhat or Dimapur', 'districts' => ['tuensang', 'noklak', 'shamator', 'kiphire']],
        'Mon and Longleng'  => ['hubs' => ['dibrugarh', 'jorhat', 'mokokchung'], 'airport' => 'Dibrugarh or Jorhat', 'districts' => ['mon', 'longleng']],
    ],
    'routes_to' => ['Guwahati', 'Vellore', 'Kolkata'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Nagaland',
        'paras' => [
            'Nagaland is almost entirely hill country, with one stretch of plains around Dimapur on the Assam border. Dimapur and neighbouring Chumoukedima are the commercial centre, with the state\'s airport, its main railway station, CIHSR at 4th Mile and several private hospitals. Kohima has Naga Hospital Authority Kohima, the state referral hospital, which now also serves as the teaching hospital for NIMSR, Nagaland\'s first medical college. Imkongliba Memorial District Hospital in Mokokchung serves the central districts.',
            'NH-29 between Dimapur and Kohima, about 75 km, is the busiest medical corridor in the state. Its four-laning has dragged on for years, and in the monsoon slips and broken stretches can slow it badly. NH-2 runs north from Kohima through Wokha towards Mokokchung and Assam, and south to Mao and Imphal. The eastern districts of Tuensang, Mon, Kiphire, Noklak and Shamator are far from any large hospital, and many patients there are taken down to Jorhat or Dibrugarh in Assam.',
            'For these long hill drives we arrange ALS or ICU ambulances with oxygen for the full journey plus a reserve. Outside the state, Guwahati is the usual destination by road, and families also travel to Kolkata and Vellore. Dimapur airport is the starting point for most air ambulance transfers, with Jorhat and Dibrugarh useful for the north and east.',
            'Visitors from outside Nagaland generally need an Inner Line Permit, so relatives travelling in to accompany a patient should check this early. The free government 108 ambulance covers emergency pickups. Our helpline is for private BLS, ALS, ICU and ventilator ambulances arranged through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Kohima to Dimapur or Guwahati?', 'Yes. We arrange ALS, ICU or ventilator ambulances from Kohima down NH-29 to Dimapur hospitals or onward to Guwahati. Share the discharge summary so the operator can plan oxygen and medicines.'],
        ['Where are patients from Mon or Tuensang usually taken?', 'Many go to Mokokchung, or across the border to Jorhat or Dibrugarh in Assam, depending on the condition and the road. We arrange ALS or ICU ambulances with oxygen planned for the long drive.'],
        ['Do relatives need an Inner Line Permit to travel with the patient?', 'Visitors from outside Nagaland generally need an Inner Line Permit, while residents do not. If you are unsure, check with the district administration or the treating hospital before you travel.'],
    ],
];
