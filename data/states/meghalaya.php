<?php
/** Meghalaya: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'shillong' => 'Shillong: NEIGRIHMS, Civil Hospital Shillong, Nazareth Hospital and Woodland Hospital',
        'guwahati' => 'Guwahati: AIIMS Guwahati, Gauhati Medical College and Hospital (GMCH) and Dr. B. Borooah Cancer Institute',
        'tura'     => 'Tura: Tura Civil Hospital, Holy Cross Hospital and Christian Hospital',
        'jowai'    => 'Jowai: Jowai Civil Hospital',
        'silchar'  => 'Silchar: Silchar Medical College and Hospital (SMCH)',
    ],
    // Grouped by the three hill regions (Khasi, Jaintia, Garo) plus Ri-Bhoi; not official divisions.
    'group_label' => 'region',
    'groups' => [
        'Khasi Hills'   => ['hubs' => ['shillong', 'guwahati'], 'airport' => 'Shillong (Umroi) or Guwahati', 'districts' => ['east-khasi-hills', 'eastern-west-khasi-hills', 'west-khasi-hills', 'south-west-khasi-hills']],
        'Ri-Bhoi'       => ['hubs' => ['guwahati', 'shillong'], 'airport' => 'Guwahati or Shillong (Umroi)', 'districts' => ['ri-bhoi']],
        'Jaintia Hills' => ['hubs' => ['jowai', 'shillong', 'silchar'], 'airport' => 'Shillong (Umroi) or Guwahati', 'districts' => ['west-jaintia-hills', 'east-jaintia-hills']],
        'Garo Hills'    => ['hubs' => ['tura', 'guwahati'], 'airport' => 'Guwahati', 'districts' => ['west-garo-hills', 'east-garo-hills', 'north-garo-hills', 'south-garo-hills', 'south-west-garo-hills']],
    ],
    'routes_to' => ['Guwahati', 'Vellore', 'Kolkata'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Meghalaya',
        'paras' => [
            'Meghalaya is a high plateau split into three hill regions: the Khasi Hills around Shillong, the Jaintia Hills around Jowai and the Garo Hills in the west. Most specialist care is in Shillong, at NEIGRIHMS in Mawdiangdiang, Civil Hospital Shillong and mission hospitals such as Nazareth and Woodland. In the west, Tura Civil Hospital is the referral centre for all five Garo Hills districts. Guwahati, about 100 km from Shillong, is the most common destination outside the state.',
            'NH-6 is the spine of the state, climbing from Guwahati through Ri-Bhoi to Shillong and then running east through Jowai and Khliehriat towards Silchar in Assam. It carries heavy truck traffic, so highway accidents are a regular reason for ambulance calls. The southern slopes around Sohra and Mawsynram get some of the heaviest rain in the world, and from June to September landslides can block hill roads for hours. Fog on the plateau in winter also slows night driving.',
            'Distance works differently in the Garo Hills. Tura is more than 200 km from Guwahati by road through the Assam plains, and for most Garo Hills families Guwahati is easier to reach than Shillong. In East Jaintia Hills, Silchar can be a practical option along NH-6. For long transfers we arrange ALS or ICU ambulances with oxygen for the full trip plus a reserve.',
            'Shillong airport at Umroi has limited flights, so most air ambulance transfers use Guwahati. The free government 108 ambulance handles emergency pickups across the state. Our helpline is for families who need a private BLS, ALS, ICU or ventilator ambulance for a planned or long-distance transfer, arranged through partner operators.',
        ],
    ],
    'faqs' => [
        ['Can I book an ambulance from Shillong to Guwahati?', 'Yes. We arrange ALS, ICU or ventilator ambulances from Shillong to AIIMS Guwahati, GMCH or private hospitals along NH-6. Share the patient\'s condition and reports so the operator can plan oxygen and medicines.'],
        ['How are patients from Tura shifted to Guwahati?', 'By road through the Assam plains, a drive of more than 200 km. We arrange an ALS or ICU ambulance with oxygen for the journey and coordinate pickup from Tura Civil Hospital or your home.'],
        ['Do landslides affect ambulance travel in Meghalaya?', 'They can, mainly from June to September, when slips sometimes block NH-6 and hill roads for a few hours. We check the route with the partner operator and may suggest an earlier start.'],
    ],
];
