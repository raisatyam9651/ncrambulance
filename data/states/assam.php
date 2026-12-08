<?php
/** Assam: referral hubs, district groups and hub-page article. Reviewed Dec 2026. */
return [
    'hubs' => [
        'guwahati'  => 'Guwahati: Gauhati Medical College and Hospital (GMCH), AIIMS Guwahati and Dr. B. Borooah Cancer Institute',
        'dibrugarh' => 'Dibrugarh: Assam Medical College and Hospital (AMCH) and Dibrugarh Cancer Centre',
        'jorhat'    => 'Jorhat: Jorhat Medical College and Hospital (JMCH) and Jorhat Cancer Centre',
        'tezpur'    => 'Tezpur: Tezpur Medical College and Hospital, Kanaklata Civil Hospital and Baptist Christian Hospital',
        'silchar'   => 'Silchar: Silchar Medical College and Hospital (SMCH), Cachar Cancer Hospital and S.M. Dev Civil Hospital',
        'barpeta'   => 'Barpeta: Fakhruddin Ali Ahmed Medical College and Hospital (FAAMCH)',
        'nagaon'    => 'Nagaon: Nagaon Medical College and Hospital and Bhogeswari Phukanani Civil Hospital',
        'lakhimpur' => 'North Lakhimpur: Lakhimpur Medical College and Hospital',
    ],
    'group_label' => 'division',
    'groups' => [
        'Lower Assam'   => ['hubs' => ['guwahati', 'barpeta'], 'airport' => 'Guwahati', 'districts' => ['kamrup-metropolitan', 'kamrup', 'nalbari', 'barpeta', 'bajali', 'baksa', 'tamulpur', 'bongaigaon', 'chirang', 'kokrajhar', 'dhubri', 'south-salmara-mankachar', 'goalpara']],
        'North Assam'   => ['hubs' => ['tezpur', 'lakhimpur', 'guwahati'], 'airport' => 'Tezpur, North Lakhimpur (Lilabari) or Guwahati', 'districts' => ['sonitpur', 'biswanath', 'darrang', 'udalguri', 'lakhimpur', 'dhemaji']],
        'Central Assam' => ['hubs' => ['nagaon', 'guwahati'], 'airport' => 'Guwahati or Silchar', 'districts' => ['nagaon', 'hojai', 'morigaon', 'karbi-anglong', 'west-karbi-anglong', 'dima-hasao']],
        'Upper Assam'   => ['hubs' => ['dibrugarh', 'jorhat', 'guwahati'], 'airport' => 'Dibrugarh or Jorhat', 'districts' => ['dibrugarh', 'tinsukia', 'sivasagar', 'charaideo', 'jorhat', 'majuli', 'golaghat']],
        'Barak Valley'  => ['hubs' => ['silchar', 'guwahati'], 'airport' => 'Silchar', 'districts' => ['cachar', 'sribhumi', 'hailakandi']],
    ],
    'routes_to' => ['Kolkata', 'Vellore', 'Delhi'],
    'article' => [
        'h2'    => 'What to know before booking an ambulance in Assam',
        'paras' => [
            'Guwahati is the referral hub for Assam and much of the North-East. Gauhati Medical College and Hospital, AIIMS Guwahati at Changsari on the north bank and Dr. B. Borooah Cancer Institute receive patients from every district, along with families from Meghalaya, Arunachal Pradesh and Nagaland. Assam Medical College in Dibrugarh, Silchar Medical College and the newer medical colleges at Jorhat, Tezpur, Barpeta, Nagaon, Diphu and North Lakhimpur handle a great deal locally, but complex cases often move on to Guwahati, Kolkata, Vellore or Delhi.',
            'The Brahmaputra divides the state, and every transfer between the north and south banks has to use a bridge or a ferry. The main road crossings are at Guwahati (Saraighat), Tezpur (Kolia Bhomora Setu), Dibrugarh (Bogibeel) and Jogighopa (Naranarayan Setu), with the Dhola-Sadiya bridge over the Lohit in the far east. Majuli has long depended on ferries from Neamati Ghat, which do not run at night.',
            'Monsoon floods from May to September are the biggest planning issue. Floodwater and erosion close roads in Dhemaji, Lakhimpur, Morigaon, Barpeta and the Barak Valley, and landslides in Dima Hasao and Meghalaya can cut Silchar\'s road links to Guwahati. For long flood-season transfers, an ICU ambulance with extra oxygen is the usual choice, or an air ambulance from Silchar, Dibrugarh or Jorhat when the road is not safe.',
            'Our helpline arranges BLS, ALS, ICU, ventilator and cardiac ambulances through partner operators across all 35 districts, and air ambulances from Lokpriya Gopinath Bordoloi International Airport in Guwahati. For an immediate emergency, call the free government 108 service (Mrityunjoy 108) first.',
        ],
    ],
    'faqs' => [
        ['Can you arrange an ambulance from Silchar to Guwahati during the monsoon?', 'Yes, if the road is open. We check whether the Dima Hasao or Meghalaya route is passable, and suggest an air ambulance from Silchar when roads are blocked.'],
        ['Can I book an ICU ambulance from Dibrugarh or Tinsukia to Guwahati?', 'Yes. We arrange ICU and ventilator ambulances from Upper Assam to GMCH, AIIMS Guwahati or private hospitals. The road trip is over 400 km, so oxygen is planned in advance.'],
        ['Do you arrange transfers from Assam to Kolkata, Vellore or Delhi?', 'Yes. We arrange long-distance ICU road ambulances and air ambulances from Guwahati, Dibrugarh or Silchar to Kolkata, CMC Vellore, Delhi and other cities, including ground ambulances at both ends.'],
    ],
];
