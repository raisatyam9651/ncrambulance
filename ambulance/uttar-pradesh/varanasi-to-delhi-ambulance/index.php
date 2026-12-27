<?php
/** Varanasi to Delhi ambulance: this page's own facts and copy. Layout and shared blocks: templates/to-delhi-page.php */
require_once __DIR__ . '/../../../config.php';
$R = [
    'city' => 'Varanasi',
    'place' => 'varanasi',
    'district' => 'varanasi',
    'canonical' => '/ambulance/uttar-pradesh/varanasi-to-delhi-ambulance/',
    'hindi' => 'वाराणसी (बनारस) से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।',
    'lead' => 'Moving a patient from BHU or another hospital in Varanasi (Banaras) to AIIMS or a private hospital in Delhi? One call arranges the ambulance.',
    'body' => 'It is a long journey of about {km}, so plan for {hours} with a patient on board and oxygen for the whole route.',
    'leave_by' => '4 pm the day before',
    'route_h2' => 'Varanasi to Delhi by road, mostly on the Ganga Expressway',
    'route' => [
        'The ambulance takes NH-19 to Prayagraj and joins the Ganga Expressway there. From that point it is about 565 km without a single town to drive through, almost to Delhi.',
        'The slow part comes first. From Lanka, Sigra or Kabir Chaura to the highway, city traffic can take as long as 60 km of expressway. If the house is in the lanes near the ghats, the crew may have to carry the stretcher to the main road, so keep two relatives ready to help.',
        'Sawan, Dev Deepawali, Mahashivratri and the Magh Mela at Prayagraj bring crowds and road closures. If you must travel then, call a day earlier.',
    ],
    'towns' => ['Rajatalab', 'Ramnagar', 'Pindra'],
    'refer_h2' => 'From BHU and Varanasi hospitals to Delhi',
    'refer' => [
        'Varanasi has two Tata Memorial Centre cancer hospitals, so before taking a cancer patient on a journey of {hours}, ask whether the treatment planned in Delhi is available here.',
    ],
    'refer_list' => [
        'Sir Sunderlal Hospital, IMS-BHU',
        'Mahamana Pandit Madan Mohan Malaviya Cancer Centre, BHU campus',
        'Homi Bhabha Cancer Hospital, Lahartara',
        'Deen Dayal Upadhyay District Hospital, Pandeypur',
        'Shiv Prasad Gupta Divisional Hospital, Kabir Chaura',
    ],
    'air' => [
        'By road the patient spends a night in the ambulance. That suits stable patients, but {hours} is a lot for someone on high ventilator support or medicines to hold up blood pressure.',
        'For them, ask the doctor about an air ambulance from Babatpur airport, about 24 km from the city, with a second ambulance waiting in Delhi.',
    ],
    'faqs' => [
        [
            'Does the ambulance stop on the way?',
            'Yes, for fuel, rest for the driver and the patient\'s care. Stops are widely spaced on the Ganga Expressway, so carry water, food for the family and the patient\'s feeds.',
        ],
        [
            'Do you pick up from Chandauli, Ghazipur, Jaunpur or Mirzapur?',
            'Yes. Give us the district, the town and a landmark, and we check which partner ambulance is closest.',
        ],
    ],
    'near' => [['jaunpur', 'Jaunpur'], ['ghazipur', 'Ghazipur'], ['chandauli', 'Chandauli'], ['mirzapur', 'Mirzapur'], ['ballia', 'Ballia'], ['azamgarh', 'Azamgarh']],
];
include __DIR__ . '/../../../templates/to-delhi-page.php';
