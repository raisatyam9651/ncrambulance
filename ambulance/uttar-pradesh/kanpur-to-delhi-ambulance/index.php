<?php
/** Kanpur to Delhi ambulance: this page's own facts and copy. Layout and shared blocks: templates/to-delhi-page.php */
require_once __DIR__ . '/../../../config.php';
$R = [
    'city' => 'Kanpur',
    'place' => 'kanpur-nagar',
    'district' => 'kanpur-nagar',
    'canonical' => '/ambulance/uttar-pradesh/kanpur-to-delhi-ambulance/',
    'hindi' => 'कानपुर से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।',
    'lead' => 'Taking a patient from Hallet, the Cardiology Institute or a private hospital in Kanpur to Delhi? One call arranges the right ambulance.',
    'body' => 'AIIMS New Delhi is about {km} by road. Plan for {hours} with a patient on board.',
    'leave_by' => '11 pm the night before',
    'route_h2' => 'Kanpur to Delhi by road: GT Road or the expressway',
    'route' => [
        'The direct road is NH-34, the old GT Road, through Kannauj, Etah and Aligarh to Ghaziabad. It is the shorter way, but it passes close to many towns, so the driver meets local traffic by day.',
        'The other choice is to join the Agra–Lucknow Expressway and continue on the Yamuna Expressway through Agra to Noida. It is longer but smoother, which matters for a patient with a fracture, a recent operation or a head injury. Tell us if the doctor has asked for a jerk-free ride.',
        'Getting out of Kanpur can be slow in the evening around Rawatpur, Kalyanpur and the GT Road crossings. A late-night start avoids most of it.',
    ],
    'towns' => [],
    'refer_h2' => 'From Kanpur hospitals to Delhi NCR',
    'refer' => [
        'Kanpur patients are often weighing Lucknow against Delhi. Lucknow is much closer, so for a patient who cannot safely travel {hours}, ask the doctor whether SGPGI or KGMU could treat them first.',
    ],
    'refer_list' => [
        'LLR Hospital (Hallet), GSVM Medical College',
        'LPS Institute of Cardiology',
        'JK Cancer Institute',
        'Ursula Horsman Memorial (UHM) Hospital',
        'Private hospitals in Swaroop Nagar, Kakadeo and Sarvodaya Nagar',
    ],
    'air' => [
        'At this distance the road is usually the practical choice, even for many ICU patients the doctor has cleared to travel. The patient is moved only twice: into the ambulance and out of it.',
        'An air ambulance is worth asking about if the doctor rules out {hours} on the road. It can use Kanpur airport or Lucknow, depending on the aircraft and the clearance.',
    ],
    'faqs' => [
        [
            'Which road is better for a patient, NH-34 or the expressway?',
            'NH-34 through Aligarh is shorter. The expressway through Agra is longer and smoother. For a stable patient either works; after surgery or a spine injury, ask the doctor whether the smoother road is worth the extra distance. The operator also checks traffic and fog on the day.',
        ],
        [
            'Can you take a heart patient from Kanpur to Delhi?',
            'Yes, if the cardiologist says the patient can travel. Ask for a cardiac or ICU ambulance with a monitor, a defibrillator and trained staff, and carry the ECG, echo and angiography reports.',
        ],
    ],
    'near' => [['kanpur-dehat', 'Kanpur Dehat'], ['unnao', 'Unnao'], ['fatehpur', 'Fatehpur'], ['kannauj', 'Kannauj'], ['auraiya', 'Auraiya'], ['etawah', 'Etawah']],
];
include __DIR__ . '/../../../templates/to-delhi-page.php';
