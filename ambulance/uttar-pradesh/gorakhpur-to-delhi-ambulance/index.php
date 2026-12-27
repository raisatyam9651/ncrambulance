<?php
/** Gorakhpur to Delhi ambulance: this page's own facts and copy. Layout and shared blocks: templates/to-delhi-page.php */
require_once __DIR__ . '/../../../config.php';
$R = [
    'city' => 'Gorakhpur',
    'place' => 'gorakhpur',
    'district' => 'gorakhpur',
    'canonical' => '/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/',
    'hindi' => 'गोरखपुर से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।',
    'lead' => 'Referred from BRD Medical College, AIIMS Gorakhpur or a private hospital to Delhi? One call arranges the ambulance from the ward in Gorakhpur to the ward in Delhi.',
    'body' => 'The road journey is about {km}. Plan for {hours}, usually through the night.',
    'leave_by' => '5 pm the day before',
    'route_h2' => 'Gorakhpur to Delhi by road through Ayodhya and Lucknow',
    'route' => [
        'The usual road is NH-27 through Khalilabad, Basti and Ayodhya to Lucknow, then the expressways to Delhi. NH-27 is four-lane, with local traffic near the bigger towns.',
        'The second road is the Gorakhpur Link Expressway to the Purvanchal Expressway and on to Lucknow, about 850 km to Delhi in all. It is longer, but useful when NH-27 is blocked.',
        'The plain between Gorakhpur and Basti is among the foggiest parts of the route in late December and January. In those weeks, add a few hours or start in daylight.',
    ],
    'towns' => ['Sahjanwa', 'Campierganj', 'Bansgaon', 'Gola Bazar', 'Barhalganj', 'Chauri Chaura'],
    'refer_h2' => 'From BRD Medical College and AIIMS Gorakhpur to Delhi',
    'refer' => [
        'If the referral letter only says "higher centre", ask the doctor which hospital, and call it before you leave. Lucknow is about 270 km away and on the same road, so it can be the safer first stop if the patient is not stable enough for Delhi.',
    ],
    'refer_list' => [
        'Baba Raghav Das (BRD) Medical College',
        'AIIMS Gorakhpur, Kunraghat',
        'District Hospital, Gorakhpur',
        'Private hospitals and nursing homes in the city',
        'Homes in the southern tehsils, up to Gola and Barhalganj',
    ],
    'air' => [
        'By road, an overnight run lets the family reach Delhi in the morning, when hospital desks open. It works for stable patients and for ICU patients cleared by the doctor.',
        'Gorakhpur airport is about 13 km from the city, which makes an air ambulance practical for a critical patient. It needs medical clearance and an aircraft that is free.',
    ],
    'faqs' => [
        [
            'Should we stop at Lucknow instead of going straight to Delhi?',
            'That is the doctor\'s decision. KGMU and SGPGI are about 270 to 280 km from Gorakhpur, so Lucknow is the nearer choice when the patient needs care quickly. If Lucknow refers the patient onward, we can arrange that journey too.',
        ],
        [
            'Do you pick up from Deoria, Kushinagar, Maharajganj or Basti?',
            'Yes. Basti is on the road to Delhi, so that journey is shorter. Deoria, Kushinagar and Maharajganj add some distance to the start.',
        ],
    ],
    'near' => [['deoria', 'Deoria'], ['kushinagar', 'Kushinagar'], ['maharajganj', 'Maharajganj'], ['basti', 'Basti'], ['sant-kabir-nagar', 'Sant Kabir Nagar'], ['azamgarh', 'Azamgarh']],
];
include __DIR__ . '/../../../templates/to-delhi-page.php';
