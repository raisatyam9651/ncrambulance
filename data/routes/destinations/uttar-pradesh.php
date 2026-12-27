<?php
/**
 * Uttar Pradesh destinations for Delhi-to-Uttar-Pradesh ambulance pages: the 40 districts that are a long-distance trip.
 * The districts near Delhi (Noida, Ghaziabad, Meerut, Aligarh, Agra, Bareilly and so on) are left out on purpose.
 *
 * km = road distance from AIIMS New Delhi (Ansari Nagar) to the district headquarters town, fastest route on
 * OpenStreetMap road data (OSRM), measured 27 Dec 2026 by tools/routes/measure/measure-up.php. Never type one in by hand.
 * corridor = the road family that fastest route uses (checked against the route's highway references).
 * page = URL slug of the district page; it is only linked once data/routes/pages/{page}.php exists and is published.
 */
return [
    'state'    => 'uttar-pradesh',
    'name'     => 'Uttar Pradesh',
    'origin'   => ['name' => 'AIIMS New Delhi', 'lat' => 28.5672, 'lon' => 77.2100],
    'measured' => '2026-12-27',
    'source'   => 'OpenStreetMap road data (OSRM fastest route) from AIIMS New Delhi to the district headquarters',

    'corridors' => [
        'east-west' => [
            'name'  => 'Lucknow and NH-27 to Ayodhya, Basti and Gorakhpur',
            'via'   => 'Ganga Expressway, a short stretch of the Agra–Lucknow Expressway into Lucknow, then NH-27',
        ],
        'ganga-south' => [
            'name'  => 'Ganga Expressway to Prayagraj, Jaunpur and Varanasi',
            'via'   => 'Ganga Expressway, then NH-19 to Varanasi or NH-31 to Jaunpur and Ghazipur',
        ],
        'purvanchal' => [
            'name'  => 'Purvanchal Expressway to Azamgarh, Mau and Ballia',
            'via'   => 'Ganga Expressway and Agra–Lucknow Expressway to Lucknow, then the Purvanchal Expressway',
        ],
        'terai' => [
            'name'  => 'Hardoi, Sitapur and the Terai districts',
            'via'   => 'Ganga Expressway as far as Hardoi district, then state and national highways',
        ],
        'south-west' => [
            'name'  => 'Kanpur and Bundelkhand',
            'via'   => 'NH-34 to Kanpur; NH-44 past Agra to Jhansi; Bundelkhand Expressway to Banda and Chitrakoot',
        ],
    ],

    // Simplified trace of the state border (lon, lat), clockwise from the north-west. For schematic maps only.
    'outline' => [[77.55, 30.4], [77.95, 30.2], [78.0, 29.7], [78.35, 29.75], [78.9, 29.4], [79.4, 28.9], [80.05, 28.85], [80.6, 28.65],
        [81.2, 28.35], [81.9, 27.9], [82.7, 27.7], [83.3, 27.35], [83.85, 27.4], [84.0, 27.1], [84.15, 26.85], [84.25, 26.65], [84.12, 26.35],
        [84.0, 26.15], [84.35, 25.95], [84.63, 25.75], [83.98, 25.6], [83.89, 25.52], [83.6, 25.28], [83.3, 24.9], [83.5, 24.55], [83.4, 24.1],
        [83.1, 23.9], [82.7, 24.1], [82.75, 24.65], [82.2, 24.8], [81.6, 25.15], [81.2, 25.15], [80.85, 24.95], [80.3, 25.05], [80.0, 25.35],
        [79.3, 25.15], [78.8, 24.6], [78.75, 24.2], [78.3, 24.3], [78.2, 24.7], [78.4, 25.2], [78.75, 25.4], [78.8, 25.75], [79.1, 26.3],
        [78.2, 26.85], [77.4, 27.0], [77.5, 27.5], [77.35, 27.85], [77.5, 28.3], [77.35, 28.6], [77.2, 28.9], [77.1, 29.4], [77.1, 29.9]],
    'label_at' => [78.6, 26.95],

    // Alternatives measured the same day with tools/routes/measure/variations-up.php (km from AIIMS New Delhi).
    'variations' => [
        'lucknow_via_agra'      => ['km' => 538, 'note' => 'NH-44 to Agra and the full Agra–Lucknow Expressway'],
        'prayagraj_via_agra'    => ['km' => 687, 'note' => 'NH-44 to Agra, part of the Agra–Lucknow Expressway, then NH-19 past Kanpur'],
        'gorakhpur_via_link'    => ['km' => 850, 'note' => 'Purvanchal Expressway and the Gorakhpur Link Expressway'],
        'padrauna_via_gorakhpur'=> ['km' => 836, 'note' => 'NH-27 through Gorakhpur and Kasia; the fastest mapped route (829 km) leaves NH-27 before Gorakhpur for NH-328 and NH-730'],
        'ghazipur_via_purvanchal' => ['km' => 870, 'note' => 'Purvanchal Expressway; the fastest route (844 km) uses the Ganga Expressway and NH-31 through Jaunpur'],
        'jaunpur_via_purvanchal' => ['km' => 777, 'note' => 'Purvanchal Expressway to Sultanpur, then NH-731'],
    ],

    'places' => [
        // ganga-south
        'unnao'              => ['name' => 'Unnao',             'hq' => 'Unnao',        'division' => 'Lucknow',    'km' => 485, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-unnao'],
        'raebareli'          => ['name' => 'Raebareli',         'hq' => 'Raebareli',    'division' => 'Lucknow',    'km' => 566, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-raebareli'],
        'fatehpur'           => ['name' => 'Fatehpur',          'hq' => 'Fatehpur',     'division' => 'Prayagraj',  'km' => 581, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-fatehpur'],
        'amethi'             => ['name' => 'Amethi',            'hq' => 'Gauriganj',    'division' => 'Ayodhya',    'km' => 614, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-amethi'],
        'kaushambi'          => ['name' => 'Kaushambi',         'hq' => 'Manjhanpur',   'division' => 'Prayagraj',  'km' => 641, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-kaushambi'],
        'pratapgarh'         => ['name' => 'Pratapgarh',        'hq' => 'Pratapgarh',   'division' => 'Prayagraj',  'km' => 648, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-pratapgarh'],
        'sultanpur'          => ['name' => 'Sultanpur',         'hq' => 'Sultanpur',    'division' => 'Ayodhya',    'km' => 654, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-sultanpur'],
        'prayagraj'          => ['name' => 'Prayagraj',         'hq' => 'Prayagraj',    'division' => 'Prayagraj',  'km' => 678, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-prayagraj'],
        'bhadohi'            => ['name' => 'Bhadohi',           'hq' => 'Gyanpur',      'division' => 'Mirzapur',   'km' => 735, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-bhadohi'],
        'jaunpur'            => ['name' => 'Jaunpur',           'hq' => 'Jaunpur',      'division' => 'Varanasi',   'km' => 739, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-jaunpur'],
        'mirzapur'           => ['name' => 'Mirzapur',          'hq' => 'Mirzapur',     'division' => 'Mirzapur',   'km' => 762, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-mirzapur'],
        'varanasi'           => ['name' => 'Varanasi',          'hq' => 'Varanasi',     'division' => 'Varanasi',   'km' => 792, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-varanasi'],
        'chandauli'          => ['name' => 'Chandauli',         'hq' => 'Chandauli',    'division' => 'Varanasi',   'km' => 821, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-chandauli'],
        'sonbhadra'          => ['name' => 'Sonbhadra',         'hq' => 'Robertsganj',  'division' => 'Mirzapur',   'km' => 843, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-sonbhadra'],
        'ghazipur'           => ['name' => 'Ghazipur',          'hq' => 'Ghazipur',     'division' => 'Varanasi',   'km' => 844, 'corridor' => 'ganga-south', 'page' => 'ambulance-service-delhi-to-ghazipur'],

        // purvanchal
        'ambedkar-nagar'     => ['name' => 'Ambedkar Nagar',    'hq' => 'Akbarpur',     'division' => 'Ayodhya',    'km' => 683, 'corridor' => 'purvanchal', 'page' => 'ambulance-service-delhi-to-ambedkar-nagar'],
        'azamgarh'           => ['name' => 'Azamgarh',          'hq' => 'Azamgarh',     'division' => 'Azamgarh',   'km' => 759, 'corridor' => 'purvanchal', 'page' => 'ambulance-service-delhi-to-azamgarh'],
        'mau'                => ['name' => 'Mau',               'hq' => 'Mau',          'division' => 'Azamgarh',   'km' => 802, 'corridor' => 'purvanchal', 'page' => 'ambulance-service-delhi-to-mau'],
        'ballia'             => ['name' => 'Ballia',            'hq' => 'Ballia',       'division' => 'Azamgarh',   'km' => 873, 'corridor' => 'purvanchal', 'page' => 'ambulance-service-delhi-to-ballia'],

        // east-west
        'lucknow'            => ['name' => 'Lucknow',           'hq' => 'Lucknow',      'division' => 'Lucknow',    'km' => 495, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-lucknow'],
        'barabanki'          => ['name' => 'Barabanki',         'hq' => 'Barabanki',    'division' => 'Ayodhya',    'km' => 521, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-barabanki'],
        'gonda'              => ['name' => 'Gonda',             'hq' => 'Gonda',        'division' => 'Devipatan',  'km' => 607, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-gonda'],
        'ayodhya'            => ['name' => 'Ayodhya',           'hq' => 'Ayodhya',      'division' => 'Ayodhya',    'km' => 629, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-ayodhya'],
        'basti'              => ['name' => 'Basti',             'hq' => 'Basti',        'division' => 'Basti',      'km' => 692, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-basti'],
        'sant-kabir-nagar'   => ['name' => 'Sant Kabir Nagar',  'hq' => 'Khalilabad',   'division' => 'Basti',      'km' => 729, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-sant-kabir-nagar'],
        'gorakhpur'          => ['name' => 'Gorakhpur',         'hq' => 'Gorakhpur',    'division' => 'Gorakhpur',  'km' => 763, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-gorakhpur'],
        'maharajganj'        => ['name' => 'Maharajganj',       'hq' => 'Maharajganj',  'division' => 'Gorakhpur',  'km' => 791, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-maharajganj'],
        'deoria'             => ['name' => 'Deoria',            'hq' => 'Deoria',       'division' => 'Gorakhpur',  'km' => 810, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-deoria'],
        'kushinagar'         => ['name' => 'Kushinagar',        'hq' => 'Padrauna',     'division' => 'Gorakhpur',  'km' => 829, 'corridor' => 'east-west', 'page' => 'ambulance-service-delhi-to-kushinagar'],

        // terai
        'hardoi'             => ['name' => 'Hardoi',            'hq' => 'Hardoi',       'division' => 'Lucknow',    'km' => 378, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-hardoi'],
        'sitapur'            => ['name' => 'Sitapur',           'hq' => 'Sitapur',      'division' => 'Lucknow',    'km' => 424, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-sitapur'],
        'lakhimpur-kheri'    => ['name' => 'Lakhimpur Kheri',   'hq' => 'Lakhimpur',    'division' => 'Lucknow',    'km' => 449, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-lakhimpur-kheri'],
        'bahraich'           => ['name' => 'Bahraich',          'hq' => 'Bahraich',     'division' => 'Devipatan',  'km' => 521, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-bahraich'],
        'shravasti'          => ['name' => 'Shravasti',         'hq' => 'Bhinga',       'division' => 'Devipatan',  'km' => 559, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-shravasti'],
        'balrampur'          => ['name' => 'Balrampur',         'hq' => 'Balrampur',    'division' => 'Devipatan',  'km' => 584, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-balrampur'],
        'siddharthnagar'     => ['name' => 'Siddharthnagar',    'hq' => 'Naugarh',      'division' => 'Basti',      'km' => 698, 'corridor' => 'terai', 'page' => 'ambulance-service-delhi-to-siddharthnagar'],

        // south-west
        'jhansi'             => ['name' => 'Jhansi',            'hq' => 'Jhansi',       'division' => 'Jhansi',     'km' => 433, 'corridor' => 'south-west', 'page' => 'ambulance-service-delhi-to-jhansi'],
        'kanpur-nagar'       => ['name' => 'Kanpur Nagar',      'hq' => 'Kanpur',       'division' => 'Kanpur',     'km' => 453, 'corridor' => 'south-west', 'page' => 'ambulance-service-delhi-to-kanpur-nagar'],
        'banda'              => ['name' => 'Banda',             'hq' => 'Banda',        'division' => 'Chitrakoot', 'km' => 595, 'corridor' => 'south-west', 'page' => 'ambulance-service-delhi-to-banda'],
        'chitrakoot'         => ['name' => 'Chitrakoot',        'hq' => 'Karwi',        'division' => 'Chitrakoot', 'km' => 654, 'corridor' => 'south-west', 'page' => 'ambulance-service-delhi-to-chitrakoot'],
    ],
];
