<?php
/** Prayagraj to Delhi ambulance: this page's own facts and copy. Layout and shared blocks: templates/to-delhi-page.php */
require_once __DIR__ . '/../../../config.php';
$R = [
    'city' => 'Prayagraj',
    'place' => 'prayagraj',
    'district' => 'prayagraj',
    'canonical' => '/ambulance/uttar-pradesh/prayagraj-to-delhi-ambulance/',
    'hindi' => 'प्रयागराज (इलाहाबाद) से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।',
    'lead' => 'Taking a patient from SRN Hospital or home in Prayagraj (Allahabad) to a hospital in Delhi? One call arranges the ambulance for the whole journey.',
    'body' => 'AIIMS New Delhi is about {km} by road, nearly all of it expressway. Plan for {hours} with a patient on board.',
    'leave_by' => '6 pm the day before',
    'route_h2' => 'Prayagraj to Delhi by the Ganga Expressway',
    'route' => [
        'The Ganga Expressway, opened in April 2026, starts on the north bank of the Ganga outside Prayagraj and ends near Meerut. For over 550 km there are no level crossings and few speed breakers, which makes a steadier ride for a patient after surgery or with a fracture.',
        'From there it is NH-9 past Hapur and the Delhi–Meerut Expressway into the city. The older road through Kanpur and Agra is about 690 km and is the fallback if the expressway is closed.',
        'From mid-January to Mahashivratri, Magh Mela crowds slow every approach to Prayagraj, and vehicles may be diverted on the main bathing days. Keep the referral letter in the front cabin to show at barriers.',
    ],
    'towns' => ['Soraon', 'Phulpur', 'Handia', 'Shankargarh', 'Meja', 'Koraon'],
    'refer_h2' => 'From SRN and other Prayagraj hospitals to Delhi',
    'refer' => [
        'SRN Hospital also receives patients from Kaushambi, Pratapgarh and Fatehpur. If the patient is still at a smaller hospital there, the ambulance can pick them up directly, with no need to come into Prayagraj first.',
    ],
    'refer_list' => [
        'Swaroop Rani Nehru (SRN) Hospital, Motilal Nehru Medical College',
        'Kamala Nehru Memorial Hospital',
        'Tej Bahadur Sapru (Beli) Hospital',
        'Private hospitals in the city',
        'Homes across the Ganga and the Yamuna',
    ],
    'air' => [
        'An overnight road journey suits most patients the doctor has cleared for {hours} of travel, and the crew stays with them throughout.',
        'For a critical patient, an air ambulance can use Prayagraj airport at Bamrauli, about 14 km from the centre. If that is not possible, Varanasi is the next choice, about 135 km away.',
    ],
    'faqs' => [
        [
            'Is the Ganga Expressway good for a patient?',
            'It is a smooth road with no towns on the way, but fuel, toilets and food are more widely spaced than on NH-19. Carry water, a meal and the patient\'s feeds and medicines.',
        ],
        [
            'Do you pick up from Meja, Koraon and Shankargarh?',
            'Yes. These towns are south of the Yamuna and add distance and time before the expressway, so mention the village and a landmark when you call.',
        ],
    ],
    'near' => [['kaushambi', 'Kaushambi'], ['pratapgarh', 'Pratapgarh'], ['fatehpur', 'Fatehpur'], ['mirzapur', 'Mirzapur'], ['bhadohi', 'Bhadohi'], ['jaunpur', 'Jaunpur']],
];
include __DIR__ . '/../../../templates/to-delhi-page.php';
