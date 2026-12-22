<?php
/**
 * Delhi NCR pickup points for Delhi-to-destination ambulance pages.
 * 'zone' groups pickups on the hub page. 'page' is a pickup-page slug, used only once that page is published.
 * Hospital names and areas are listed for orientation; the business is not affiliated with any hospital.
 */
return [
    'hospitals' => [
        'aiims-delhi'      => ['name' => 'AIIMS New Delhi',                         'area' => 'Ansari Nagar, Ring Road',            'zone' => 'south'],
        'safdarjung'       => ['name' => 'Safdarjung Hospital',                     'area' => 'Ansari Nagar West, opposite AIIMS',  'zone' => 'south'],
        'rml'              => ['name' => 'Dr. Ram Manohar Lohia Hospital',          'area' => 'Baba Kharak Singh Marg',             'zone' => 'central'],
        'lnjp'             => ['name' => 'Lok Nayak Hospital (LNJP)',               'area' => 'Jawaharlal Nehru Marg, Delhi Gate',  'zone' => 'central'],
        'ganga-ram'        => ['name' => 'Sir Ganga Ram Hospital',                  'area' => 'Old Rajinder Nagar',                 'zone' => 'central'],
        'blk-max'          => ['name' => 'BLK-Max Super Speciality Hospital',       'area' => 'Pusa Road',                          'zone' => 'central'],
        'max-saket'        => ['name' => 'Max Super Speciality Hospital',           'area' => 'Saket',                              'zone' => 'south'],
        'apollo'           => ['name' => 'Indraprastha Apollo Hospital',            'area' => 'Sarita Vihar, Mathura Road',         'zone' => 'south'],
        'fortis-escorts'   => ['name' => 'Fortis Escorts Heart Institute',          'area' => 'Okhla Road',                         'zone' => 'south'],
        'moolchand'        => ['name' => 'Moolchand Hospital',                      'area' => 'Lajpat Nagar',                       'zone' => 'south'],
        'gtb'              => ['name' => 'Guru Teg Bahadur Hospital (GTB)',         'area' => 'Dilshad Garden, Shahdara',           'zone' => 'east'],
        'rgci'             => ['name' => 'Rajiv Gandhi Cancer Institute',           'area' => 'Sector 5, Rohini',                   'zone' => 'north-west'],
        'medanta'          => ['name' => 'Medanta – The Medicity',                  'area' => 'Sector 38, Gurugram',                'zone' => 'ncr'],
    ],
    'transport' => [
        'igi-airport'      => ['name' => 'Indira Gandhi International Airport',     'area' => 'Terminals 1 and 3, for patients arriving by air', 'zone' => 'south-west'],
        'new-delhi-rs'     => ['name' => 'New Delhi Railway Station',               'area' => 'Paharganj side and Ajmeri Gate side', 'zone' => 'central'],
        'anand-vihar'      => ['name' => 'Anand Vihar Terminal and ISBT',           'area' => 'East Delhi',                         'zone' => 'east'],
    ],
    'localities' => [
        'south'      => ['Gautam Nagar', 'Kotla Mubarakpur', 'Yusuf Sarai', 'Saket', 'Malviya Nagar', 'Lajpat Nagar', 'Greater Kailash', 'Vasant Kunj'],
        'west'       => ['Dwarka', 'Janakpuri', 'Uttam Nagar', 'Najafgarh', 'Punjabi Bagh', 'Paschim Vihar', 'Patel Nagar', 'Karol Bagh', 'Rajendra Place'],
        'north'      => ['Rohini', 'Pitampura', 'Model Town', 'Civil Lines'],
        'east'       => ['Laxmi Nagar', 'Mayur Vihar', 'Preet Vihar', 'Shahdara'],
        'ncr'        => ['Noida', 'Greater Noida', 'Ghaziabad', 'Gurugram', 'Faridabad'],
    ],
];
