<?php
/**
 * Bihar destinations for Delhi-to-Bihar ambulance pages.
 *
 * km = road distance from AIIMS New Delhi (Ansari Nagar) to the district headquarters town, fastest route on
 * OpenStreetMap road data (OSRM), measured 21 Dec 2026. HQ coordinates from OpenStreetMap Nominatim.
 * corridor = the road family that fastest route uses (checked against the route's highway references).
 * Re-measure when a new expressway opens; never type a distance in by hand.
 *
 * page = URL slug of the district page: the district name, or the headquarters town where that is the name people
 * search for (Ara, Sasaram, Motihari, Bettiah, Chhapra, as on the existing Bihar-to-Delhi pages). It is only linked once data/routes/pages/{page}.php exists
 * with 'status' => 'published'.
 */
return [
    'state'    => 'bihar',
    'name'     => 'Bihar',
    'origin'   => ['name' => 'AIIMS New Delhi', 'lat' => 28.5672, 'lon' => 77.2100],
    'measured' => '2026-12-21',
    'source'   => 'OpenStreetMap road data (OSRM fastest route) from AIIMS New Delhi to the district headquarters',

    'corridors' => [
        'gt-road' => [
            'name'  => 'Ganga Expressway and NH-19 (Grand Trunk Road)',
            'via'   => 'Delhi–Meerut Expressway, Ganga Expressway to Prayagraj, then NH-19 through Varanasi, Mohania, Sasaram and Aurangabad',
            'enter' => 'enters Bihar at Karmnasa, on the Kaimur border',
        ],
        'ganga-purvanchal' => [
            'name'  => 'Ganga and Purvanchal Expressways via Buxar',
            'via'   => 'Delhi–Meerut Expressway, Ganga Expressway, a short stretch of the Agra–Lucknow Expressway into Lucknow, the Purvanchal Expressway to Ghazipur, then NH-922 from Buxar through Arrah to Patna',
            'enter' => 'enters Bihar at Buxar',
        ],
        'purvanchal-ballia' => [
            'name'  => 'Purvanchal Expressway via Ballia (north of the Ganga)',
            'via'   => 'the same expressways as far as the Purvanchal Expressway, then NH-128B and NH-31 through Ballia to Chhapra and Hajipur',
            'enter' => 'enters Bihar from Ballia into Saran',
        ],
        'east-west' => [
            'name'  => 'NH-27 East–West Corridor via Gorakhpur',
            'via'   => 'Ganga Expressway and the Agra–Lucknow Expressway to Lucknow, then NH-27 through Ayodhya, Gorakhpur and Kushinagar',
            'enter' => 'enters Bihar at Gopalganj',
        ],
    ],

    // Variations measured the same day (km from AIIMS New Delhi).
    // Simplified trace of the state border (lon, lat), clockwise from Valmikinagar. For schematic maps only.
    'outline' => [[83.92, 27.45], [84.6, 27.35], [85.0, 27.02], [85.6, 26.85], [86.3, 26.6], [86.9, 26.5], [87.5, 26.4], [88.1, 26.5],
        [88.2, 26.2], [87.95, 25.8], [88.05, 25.5], [87.8, 25.25], [87.2, 25.0], [86.9, 24.55], [86.3, 24.5], [85.6, 24.6],
        [85.0, 24.35], [84.3, 24.4], [84.0, 24.5], [83.5, 24.55], [83.3, 24.9], [83.6, 25.28], [83.89, 25.52], [83.98, 25.6],
        [84.63, 25.75], [84.35, 25.95], [84.0, 26.15], [84.12, 26.35], [84.25, 26.65], [84.15, 26.85], [84.0, 27.1]],

    'variations' => [
        'patna_via_agra'          => ['km' => 1043, 'note' => 'Older route: through Agra and the full Agra–Lucknow Expressway, then the Purvanchal Expressway'],
        'patna_via_nh19'          => ['km' => 1040, 'note' => 'Ganga Expressway to Prayagraj, NH-19 past Varanasi to Mohania, then north to Arrah and NH-922 to Patna'],
        'gaya_via_agra'           => ['km' => 1032, 'note' => 'Through Agra, then NH-19 through Kanpur and Prayagraj'],
        'bhagalpur_via_patna_towns' => ['km' => 1247, 'note' => 'South bank of the Ganga, driving into Lakhisarai and Munger towns; the fastest route (1224 km) runs past them'],
        'bhagalpur_via_naugachhia'  => ['km' => 1380, 'note' => 'North bank to Naugachhia: Vikramshila Setu closed to vehicles (from about Oct 2026), so OpenStreetMap routing goes the long way round'],
        'purnia_via_patna'        => ['km' => 1311, 'note' => 'via Buxar, Patna and NH-31 through Kursela; the NH-27 route through Darbhanga and Saharsa is shorter (1254 km)'],
    ],

    'places' => [
        // Patna division
        'patna'          => ['name' => 'Patna',          'hq' => 'Patna',       'division' => 'Patna',     'km' => 1006, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-patna'],
        'nalanda'        => ['name' => 'Nalanda',        'hq' => 'Bihar Sharif','division' => 'Patna',     'km' => 1083, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-nalanda'],
        'bhojpur'        => ['name' => 'Bhojpur',        'hq' => 'Arrah',       'division' => 'Patna',     'km' => 947,  'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-ara'],
        'buxar'          => ['name' => 'Buxar',          'hq' => 'Buxar',       'division' => 'Patna',     'km' => 879,  'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-buxar'],
        'rohtas'         => ['name' => 'Rohtas',         'hq' => 'Sasaram',     'division' => 'Patna',     'km' => 902,  'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-sasaram'],
        'kaimur'         => ['name' => 'Kaimur',         'hq' => 'Bhabua',      'division' => 'Patna',     'km' => 866,  'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-kaimur'],
        // Magadh division
        'gaya'           => ['name' => 'Gaya',           'hq' => 'Gaya',        'division' => 'Magadh',    'km' => 1026, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-gaya'],
        'jehanabad'      => ['name' => 'Jehanabad',      'hq' => 'Jehanabad',   'division' => 'Magadh',    'km' => 1026, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-jehanabad'],
        'arwal'          => ['name' => 'Arwal',          'hq' => 'Arwal',       'division' => 'Magadh',    'km' => 992,  'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-arwal'],
        'nawada'         => ['name' => 'Nawada',         'hq' => 'Nawada',      'division' => 'Magadh',    'km' => 1084, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-nawada'],
        'aurangabad'     => ['name' => 'Aurangabad',     'hq' => 'Aurangabad',  'division' => 'Magadh',    'km' => 948,  'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-aurangabad-bihar'],
        // Tirhut division
        'muzaffarpur'    => ['name' => 'Muzaffarpur',    'hq' => 'Muzaffarpur', 'division' => 'Tirhut',    'km' => 1007, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-muzaffarpur'],
        'vaishali'       => ['name' => 'Vaishali',       'hq' => 'Hajipur',     'division' => 'Tirhut',    'km' => 1000, 'corridor' => 'purvanchal-ballia', 'page' => 'ambulance-service-delhi-to-vaishali'],
        'sitamarhi'      => ['name' => 'Sitamarhi',      'hq' => 'Sitamarhi',   'division' => 'Tirhut',    'km' => 1021, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-sitamarhi'],
        'sheohar'        => ['name' => 'Sheohar',        'hq' => 'Sheohar',     'division' => 'Tirhut',    'km' => 995,  'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-sheohar'],
        'east-champaran' => ['name' => 'East Champaran', 'hq' => 'Motihari',    'division' => 'Tirhut',    'km' => 968,  'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-motihari'],
        'west-champaran' => ['name' => 'West Champaran', 'hq' => 'Bettiah',     'division' => 'Tirhut',    'km' => 907,  'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-bettiah'],
        // Saran division
        'saran'          => ['name' => 'Saran',          'hq' => 'Chhapra',     'division' => 'Saran',     'km' => 943,  'corridor' => 'purvanchal-ballia', 'page' => 'ambulance-service-delhi-to-chhapra'],
        'siwan'          => ['name' => 'Siwan',          'hq' => 'Siwan',       'division' => 'Saran',     'km' => 885,  'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-siwan'],
        'gopalganj'      => ['name' => 'Gopalganj',      'hq' => 'Gopalganj',   'division' => 'Saran',     'km' => 886,  'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-gopalganj'],
        // Darbhanga division
        'darbhanga'      => ['name' => 'Darbhanga',      'hq' => 'Darbhanga',   'division' => 'Darbhanga', 'km' => 1064, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-darbhanga'],
        'madhubani'      => ['name' => 'Madhubani',      'hq' => 'Madhubani',   'division' => 'Darbhanga', 'km' => 1095, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-madhubani'],
        'samastipur'     => ['name' => 'Samastipur',     'hq' => 'Samastipur',  'division' => 'Darbhanga', 'km' => 1062, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-samastipur'],
        // Munger division
        'begusarai'      => ['name' => 'Begusarai',      'hq' => 'Begusarai',   'division' => 'Munger',    'km' => 1119, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-begusarai'],
        'khagaria'       => ['name' => 'Khagaria',       'hq' => 'Khagaria',    'division' => 'Munger',    'km' => 1162, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-khagaria'],
        'munger'         => ['name' => 'Munger',         'hq' => 'Munger',      'division' => 'Munger',    'km' => 1169, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-munger'],
        'lakhisarai'     => ['name' => 'Lakhisarai',     'hq' => 'Lakhisarai',  'division' => 'Munger',    'km' => 1124, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-lakhisarai'],
        'sheikhpura'     => ['name' => 'Sheikhpura',     'hq' => 'Sheikhpura',  'division' => 'Munger',    'km' => 1120, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-sheikhpura'],
        'jamui'          => ['name' => 'Jamui',          'hq' => 'Jamui',       'division' => 'Munger',    'km' => 1170, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-jamui'],
        // Purnia division
        'purnia'         => ['name' => 'Purnia',         'hq' => 'Purnia',      'division' => 'Purnia',    'km' => 1254, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-purnia'],
        'katihar'        => ['name' => 'Katihar',        'hq' => 'Katihar',     'division' => 'Purnia',    'km' => 1296, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-katihar'],
        'araria'         => ['name' => 'Araria',         'hq' => 'Araria',      'division' => 'Purnia',    'km' => 1243, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-araria'],
        'kishanganj'     => ['name' => 'Kishanganj',     'hq' => 'Kishanganj',  'division' => 'Purnia',    'km' => 1313, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-kishanganj'],
        // Kosi division
        'supaul'         => ['name' => 'Supaul',         'hq' => 'Supaul',      'division' => 'Kosi',      'km' => 1185, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-supaul'],
        'madhepura'      => ['name' => 'Madhepura',      'hq' => 'Madhepura',   'division' => 'Kosi',      'km' => 1174, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-madhepura'],
        'saharsa'        => ['name' => 'Saharsa',        'hq' => 'Saharsa',     'division' => 'Kosi',      'km' => 1152, 'corridor' => 'east-west',         'page' => 'ambulance-service-delhi-to-saharsa'],
        // Bhagalpur division
        'bhagalpur'      => ['name' => 'Bhagalpur',      'hq' => 'Bhagalpur',   'division' => 'Bhagalpur', 'km' => 1224, 'corridor' => 'ganga-purvanchal',  'page' => 'ambulance-service-delhi-to-bhagalpur'],
        'banka'          => ['name' => 'Banka',          'hq' => 'Banka',       'division' => 'Bhagalpur', 'km' => 1280, 'corridor' => 'gt-road',           'page' => 'ambulance-service-delhi-to-banka'],
    ],
];
