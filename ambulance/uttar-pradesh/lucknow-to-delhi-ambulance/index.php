<?php
/** Lucknow to Delhi ambulance: this page's own facts and copy. Layout and shared blocks: templates/to-delhi-page.php */
require_once __DIR__ . '/../../../config.php';
$R = [
    'city' => 'Lucknow',
    'place' => 'lucknow',
    'district' => 'lucknow',
    'canonical' => '/ambulance/uttar-pradesh/lucknow-to-delhi-ambulance/',
    'hindi' => 'लखनऊ से दिल्ली मरीज़ को ले जाने के लिए एम्बुलेंस चाहिए? हमें कॉल करें, 24 घंटे।',
    'lead' => 'Referred from KGMU, SGPGI or a private hospital in Lucknow to AIIMS or another Delhi hospital? One call arranges the ambulance, bed to bed.',
    'body' => 'Delhi is about {km} away, so the trip fits inside one day or one night: plan for {hours} with a patient on board.',
    'leave_by' => '10 pm the night before',
    'route_h2' => 'Lucknow to Delhi by road: two expressways to choose from',
    'route' => [
        'The shorter road leaves Lucknow on the Agra–Lucknow Expressway, turns on to the Ganga Expressway after about 50 km and runs past Hardoi and Budaun. It enters Delhi from the Ghaziabad side on the Delhi–Meerut Expressway.',
        'The older road stays on the Agra–Lucknow Expressway to Agra and takes the Yamuna Expressway, about 540 km in all. It suits a drop in Greater Noida, Faridabad or south Delhi when the Ghaziabad side is jammed. The operator picks the road on the day.',
        'If the appointment is in a morning OPD, travel overnight. For an ICU bed, leave only after the Delhi hospital confirms it.',
    ],
    'towns' => ['Malihabad', 'Kakori', 'Mohanlalganj', 'Bakshi Ka Talab'],
    'refer_h2' => 'From Lucknow hospitals to AIIMS and Delhi NCR',
    'refer' => [
        'Lucknow already has the largest group of referral hospitals in UP, so patients who move on to Delhi often need one particular surgeon, trial or ICU bed. Ask the Delhi hospital for the name of the accepting doctor before you leave.',
    ],
    'refer_list' => [
        'King George\'s Medical University (KGMU), Chowk',
        'SGPGI, Raebareli Road',
        'Dr Ram Manohar Lohia Institute, Gomti Nagar',
        'Kalyan Singh Super Speciality Cancer Institute',
        'Balrampur Hospital, Golaganj',
    ],
    'air' => [
        'For most stable patients the road is simpler. Flying also needs medical clearance, two ground ambulances and a wait at the airport, while the road is one direct drive of {hours}.',
        'For a critical patient, an air ambulance can leave from Amausi airport, about 12 km from the centre, if the doctor clears the flight.',
    ],
    'faqs' => [
        [
            'Can the ambulance pick up from the KGMU or SGPGI ward?',
            'Yes, once the hospital has discharged or referred the patient. Give us the building, ward and floor. Both campuses are large, and the right gate saves time with the patient on a stretcher.',
        ],
    ],
    'near' => [['barabanki', 'Barabanki'], ['unnao', 'Unnao'], ['sitapur', 'Sitapur'], ['raebareli', 'Raebareli'], ['hardoi', 'Hardoi'], ['ayodhya', 'Ayodhya']],
];
include __DIR__ . '/../../../templates/to-delhi-page.php';
