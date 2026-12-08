<?php
/**
 * Roll-out plan + data corrections used by tools/location-pages/build.php.
 * Edit this file (not LOCATION-PAGES.md) and re-run:  php tools/location-pages/build.php
 */

/** Sector list helper: numbers in a range, as strings. */
$rng = fn($a, $b) => array_map('strval', range($a, $b));
/** Same note for several sectors. */
$same = fn(array $keys, $note) => array_fill_keys(array_map('strval', $keys), $note);

return [

    // ------------------------------------------------------------------ Roll-out phases (order = publishing order)
    'phases' => [
        1 => ['title' => 'Finish the half-built states + Delhi + Uttarakhand + Haryana\'s new district', 'states' => ['bihar', 'jharkhand', 'delhi', 'uttarakhand', 'haryana']],
        2 => ['title' => 'North & Central India (Delhi / PGI / AIIMS referral belt)', 'states' => ['rajasthan', 'madhya-pradesh', 'punjab', 'chandigarh', 'himachal-pradesh']],
        3 => ['title' => 'West & East metros', 'states' => ['maharashtra', 'gujarat', 'west-bengal', 'odisha', 'chhattisgarh']],
        4 => ['title' => 'South India', 'states' => ['karnataka', 'tamil-nadu', 'telangana', 'andhra-pradesh', 'kerala', 'puducherry']],
        5 => ['title' => 'North-East, J&K, Ladakh, Goa and island UTs', 'states' => [
            'assam', 'jammu-and-kashmir', 'goa', 'tripura', 'meghalaya', 'manipur', 'arunachal-pradesh', 'nagaland', 'mizoram', 'sikkim',
            'ladakh', 'dadra-and-nagar-haveli-and-daman-and-diu', 'andaman-and-nicobar-islands', 'lakshadweep',
        ]],
    ],

    // Single-district UTs: hub + 8 service pages only (a district page would duplicate the hub).
    'single_district_skip' => ['chandigarh', 'lakshadweep'],

    // ------------------------------------------------------------------ Priority-A districts (enrich + publish first)
    // Rule: state capital, cities over ~3 lakh population, medical-college / AIIMS towns and highway junctions.
    // Slugs must match data/india.php (after the corrections below). build.php warns about unknown slugs.
    'priority' => [
        // Phase 1 (Delhi: all 13, home market, small enough for one batch)
        'bihar'          => ['patna', 'gaya', 'bhagalpur', 'muzaffarpur', 'darbhanga', 'nalanda', 'purnia', 'bhojpur'],
        'jharkhand'      => ['ranchi', 'dhanbad', 'east-singhbhum', 'bokaro', 'deoghar'],
        'delhi'          => ['central-delhi', 'central-north-delhi', 'east-delhi', 'new-delhi', 'north-delhi', 'north-east-delhi', 'north-west-delhi',
                             'old-delhi', 'outer-north-delhi', 'south-delhi', 'south-east-delhi', 'south-west-delhi', 'west-delhi'],
        'uttarakhand'    => ['dehradun', 'haridwar', 'nainital', 'udham-singh-nagar'],
        'haryana'        => ['hansi'],
        // Phase 2
        'rajasthan'      => ['jaipur', 'jodhpur', 'kota', 'bikaner', 'udaipur', 'ajmer', 'alwar', 'khairthal-tijara'],
        'madhya-pradesh' => ['bhopal', 'indore', 'jabalpur', 'gwalior', 'ujjain', 'rewa', 'sagar'],
        'punjab'         => ['sahibzada-ajit-singh-nagar', 'ludhiana', 'amritsar', 'jalandhar', 'patiala', 'bathinda'],
        'himachal-pradesh' => ['shimla', 'kangra', 'mandi', 'bilaspur', 'solan'],
        // Phase 3
        'maharashtra'    => ['mumbai-city', 'mumbai-suburban', 'thane', 'pune', 'nagpur', 'nashik', 'chhatrapati-sambhajinagar', 'palghar'],
        'gujarat'        => ['ahmedabad', 'surat', 'vadodara', 'rajkot', 'gandhinagar', 'bhavnagar', 'jamnagar'],
        'west-bengal'    => ['kolkata', 'howrah', 'north-24-parganas', 'south-24-parganas', 'paschim-bardhaman', 'darjeeling', 'nadia', 'purba-bardhaman'],
        'odisha'         => ['khordha', 'cuttack', 'ganjam', 'sundargarh', 'puri', 'sambalpur'],
        'chhattisgarh'   => ['raipur', 'durg', 'bilaspur', 'korba', 'rajnandgaon'],
        // Phase 4
        'karnataka'      => ['bengaluru-urban', 'dharwad', 'mysuru', 'kalaburagi', 'dakshina-kannada', 'belagavi', 'davanagere', 'ballari'],
        'tamil-nadu'     => ['chennai', 'coimbatore', 'madurai', 'tiruchirappalli', 'salem', 'tirunelveli', 'tiruppur', 'vellore'],
        'telangana'      => ['hyderabad', 'ranga-reddy', 'medchal-malkajgiri', 'hanumakonda', 'warangal', 'nizamabad', 'karimnagar', 'yadadri-bhuvanagiri'],
        'andhra-pradesh' => ['visakhapatnam', 'ntr', 'guntur', 'sri-potti-sriramulu-nellore', 'kurnool', 'ysr-kadapa', 'east-godavari', 'tirupati'],
        'kerala'         => ['thiruvananthapuram', 'ernakulam', 'kozhikode', 'kollam', 'thrissur', 'kottayam'],
        'puducherry'     => ['puducherry', 'karaikal'],
        // Phase 5
        'assam'          => ['kamrup-metropolitan', 'kamrup', 'dibrugarh', 'cachar', 'jorhat', 'nagaon', 'sonitpur'],
        'jammu-and-kashmir' => ['srinagar', 'jammu', 'samba', 'pulwama', 'anantnag', 'baramulla'],
        'goa'            => ['north-goa', 'south-goa'],
        'tripura'        => ['west-tripura', 'gomati', 'north-tripura'],
        'meghalaya'      => ['east-khasi-hills', 'ri-bhoi', 'west-garo-hills', 'west-jaintia-hills'],
        'manipur'        => ['imphal-west', 'imphal-east', 'thoubal', 'churachandpur'],
        'arunachal-pradesh' => ['itanagar-capital-complex', 'papum-pare', 'east-siang', 'lohit', 'lower-subansiri'],
        'nagaland'       => ['kohima', 'dimapur', 'chumoukedima', 'mokokchung'],
        'mizoram'        => ['aizawl', 'lunglei', 'mamit', 'kolasib'],
        'sikkim'         => ['gangtok', 'pakyong', 'namchi'],
        'ladakh'         => ['leh', 'kargil'],
        'dadra-and-nagar-haveli-and-daman-and-diu' => ['dadra-and-nagar-haveli', 'daman'],
        'andaman-and-nicobar-islands' => ['south-andaman'],
    ],

    // ------------------------------------------------------------------ District corrections (Dec 2026 check)
    // add: new notified districts · rename: old-slug => new entry (also used for HQ fixes) · remove: old-slug => why
    'corrections' => [
        'haryana' => ['add' => [
            ['district' => 'Hansi', 'note' => 'notified 22 Dec 2025, carved out of Hisar; add to the Hisar division'],
        ]],
        'delhi' => [
            'add' => [
                ['district' => 'Old Delhi', 'note' => 'new district, notified ~25 Dec 2025 (Chandni Chowk + Sadar Bazaar moved here from Central)'],
                ['district' => 'Central North Delhi', 'note' => 'new district, notified ~25 Dec 2025 (includes Model Town); official name "Central North"'],
                ['district' => 'Outer North Delhi', 'note' => 'new district, notified ~25 Dec 2025 (Narela, Bawana, Mundka); official name "Outer North"'],
            ],
            'rename' => [
                'central-delhi'    => ['district' => 'Central Delhi', 'note' => 'boundaries changed Dec 2025; HQ "Daryaganj" removed until re-verified'],
            ],
            'remove' => ['shahdara' => 'abolished Dec 2025 (merged into neighbouring districts). Shahdara can still get a locality page later.'],
        ],
        'ladakh' => ['add' => [
            ['district' => 'Nubra|Diskit', 'note' => 'notified 27 Apr 2026, from Leh'],
            ['district' => 'Sham|Khaltse', 'note' => 'notified 27 Apr 2026, from Leh'],
            ['district' => 'Changthang|Nyoma', 'note' => 'notified 27 Apr 2026, from Leh'],
            ['district' => 'Zanskar|Padum', 'note' => 'notified 27 Apr 2026, from Kargil'],
            ['district' => 'Drass', 'note' => 'notified 27 Apr 2026, from Kargil'],
            ['district' => 'Sankoo', 'note' => 'notified 16 Oct 2026, from Kargil'],
        ]],
        'mizoram' => ['rename' => [
            'saiha' => ['district' => 'Siaha', 'note' => 'official spelling (siaha.nic.in); 301 /saiha/ → /siaha/ if a page is ever built'],
        ]],
        'andhra-pradesh' => [
            'add' => [
                ['district' => 'Polavaram|Rampachodavaram', 'note' => 'notified 30 Dec 2025; one source gives HQ as Polavaram (check)'],
                ['district' => 'Markapuram', 'note' => 'notified 30 Dec 2025'],
            ],
            'rename' => [
                'annamayya' => ['district' => 'Annamayya|Madanapalle', 'note' => 'HQ moved from Rayachoti to Madanapalle, 31 Dec 2025'],
            ],
        ],
        'goa' => ['add' => [
            ['district' => 'Kushavati|Quepem', 'note' => 'notified 31 Dec 2025 (Quepem, Sanguem, Dharbandora, Canacona talukas, from South Goa)'],
        ]],
        'karnataka' => ['rename' => [
            'ramanagara' => ['district' => 'Bengaluru South|Ramanagara', 'note' => 'Ramanagara district renamed Bengaluru South, notified 23 May 2025; 301 from /ramanagara/'],
        ]],
    ],

    // Live pages that need an edit (shown as "Upgrade" in the state sections).
    // Done 8 Dec 2026: Bihar/Jharkhand hubs now list their districts + services, Haryana shows 23 districts incl. Hansi.
    'upgrade' => [],

    // Districts whose main page should live at a shorter city URL (like Gurugram → /ambulance/gurgaon/).
    'overrides' => [
        'punjab' => ['sahibzada-ajit-singh-nagar' => '/ambulance/mohali/'],
    ],

    'corrections_md' => [
        '| State / UT | Count in our file → official (Dec 2026) | Change | Status |',
        '|---|:-:|---|---|',
        '| Haryana | 22 → **23** | Add **Hansi** (from Hisar) | Notified 22 Dec 2025 |',
        '| Delhi | 11 → **13** | Add **Old Delhi, Central North, Outer North**; remove **Shahdara**; boundaries of the rest changed | Notified ~25 Dec 2025 |',
        '| Ladakh | 2 → **8** | Add **Nubra, Sham, Changthang, Zanskar, Drass** (27 Apr 2026) and **Sankoo** (16 Oct 2026) | Notified |',
        '| Andhra Pradesh | 26 → **28** | Add **Polavaram, Markapuram**; Annamayya HQ → **Madanapalle** | Notified 30–31 Dec 2025 |',
        '| Goa | 2 → **3** | Add **Kushavati** (HQ Quepem) | Notified 31 Dec 2025 |',
        '| Karnataka | 31 | Ramanagara → **Bengaluru South** | Notified 23 May 2025 |',
        '| Mizoram | 11 | Saiha → **Siaha** | Official spelling |',
        '| Delhi (label) | – | Central Delhi: drop the "Daryaganj" HQ label until the new district offices are published | Boundaries moved |',
        '| All other states / UTs | unchanged | Bihar 38, Jharkhand 24, UP 75, Punjab 23, HP 12, Uttarakhand 13, Rajasthan 41, MP 55, J&K 20, Chandigarh 1, West Bengal 23, Odisha 30, Chhattisgarh 33, Gujarat 34, Maharashtra 36, Telangana 33, Tamil Nadu 38, Kerala 14, Puducherry 4, Lakshadweep 1, DNH&DD 3, Arunachal 28, Manipur 16, Meghalaya 12, Nagaland 17, Sikkim 6, Tripura 8 | No change since 2023 |',
        '',
        '**Watch list (announced, not notified, so no pages yet):** West Bengal: Basirhat, Sundarbans, Jangipur, Arambagh and Kolkata as a full revenue district (June 2026 budget). '
        . 'UP: Kalyan Singh Nagar. Punjab: Anandpur Sahib. MP: Pichhore (decision deferred to 2027). Rajasthan: Khairthal-Tijara → "Bhartrihari Nagar" (approved, not notified). '
        . 'Karnataka: Belagavi split. Census 2027 freezes district boundaries from 1 Jan 2026 to 31 Mar 2027, so these are unlikely before April 2027.',
        '',
        '**Kept on purpose (old names that people still search):** the part after `|` in `data/india.php` is printed in titles as "District (Town)". '
        . 'So `Chhatrapati Sambhajinagar|Aurangabad`, `Ahilyanagar|Ahmednagar`, `Dharashiv|Osmanabad`, `Sribhumi|Karimganj`, `South Andaman|Port Blair`, '
        . '`Khordha|Bhubaneswar` and `Sundargarh|Rourkela` stay as they are, even though the official HQ name or town differs. They work like `Gautam Buddh Nagar|Noida`.',
        '',
        '**Not verified:** the official Local Government Directory (lgdirectory.gov.in) could not be loaded, so counts rest on state portals, Assembly replies and news reports. '
        . 'HQ towns of the new Delhi districts were not published anywhere found. Check spellings (Mahrajganj/Maharajganj, Shrawasti/Shravasti, Jalor/Jalore, Dhaulpur/Dholpur, Ananthapuramu/Anantapur) before generating.',
        '',
        'Full sources: `reports/India districts and sector cities 2026.md` and `research_notes/India districts and sector cities 2026/`.',
    ],

    'state_notes' => [
        'bihar'       => '38 "{city} to Delhi" route pages are already live; link each new district page to its route page and back.',
        'jharkhand'   => '24 "{city} to Delhi" route pages are already live; link each new district page to its route page and back. Bokaro sector pages: §6.',
        'delhi'       => '13 districts since Dec 2025. /ambulance/delhi/ and /ambulance/delhi/dwarka/ are hand-built and stay. Display names keep "Delhi" for search ("South East Delhi"); the notified names drop it.',
        'uttarakhand' => 'AIIMS Rishikesh is in Dehradun district; patients from Garhwal and Kumaon are often referred to Rishikesh or Delhi.',
        'haryana'     => 'Live. Only the new Hansi district (notified 22 Dec 2025) is pending, plus two edits to live pages. Gurugram and Faridabad sector pages: §6.',
        'uttar-pradesh' => 'Live and complete (75 districts + 75 to-Delhi routes). Noida, Greater Noida and Greater Noida West sector pages: §6.',
        'punjab'      => 'Build the SAS Nagar district page at /ambulance/mohali/ (people search "Mohali"), the way Gurugram uses /ambulance/gurgaon/.',
        'chandigarh'  => 'Single district: hub + 8 service pages + sector pages (§6), no separate district page.',
        'lakshadweep' => 'Single district: hub + 8 service pages only.',
        'odisha'      => 'Khordha keeps the "(Bhubaneswar)" label and Sundargarh "(Rourkela)", so the big-city searches land on the district pages. Rourkela Sector 19: §6.',
        'west-bengal' => 'Five new districts were announced in June 2026 but not notified; keep them as town pages under their current districts until notified.',
        'ladakh'      => 'Now 8 districts (6 new in 2026). Air ambulance is the main service here.',
        'andhra-pradesh' => '28 districts since 31 Dec 2025.',
        'goa'         => '3 districts since 31 Dec 2025.',
        'karnataka'   => 'Ramanagara is now Bengaluru South (keep "Ramanagara" in the label so old searches still match).',
        'maharashtra' => 'Old city names stay in the labels (Aurangabad, Ahmednagar, Osmanabad). Navi Mumbai node pages: §6.',
        'gujarat'     => 'Gandhinagar sector pages: §6.',
        'chhattisgarh'=> 'Bhilai city + sector pages: §6.',
    ],

    // ------------------------------------------------------------------ New city pages that are not districts
    'city_pages' => [
        ['url' => '/ambulance/greater-noida-west/', 'name' => 'Greater Noida West (Noida Extension)', 'state' => 'Uttar Pradesh', 'state_slug' => 'uttar-pradesh', 'phase' => 1, 'note' => 'Parent for GNW sector pages; target both "Greater Noida West" and "Noida Extension"'],
        ['url' => '/ambulance/delhi/rohini/',       'name' => 'Rohini, Delhi',        'state' => 'Delhi',       'state_slug' => 'delhi',        'phase' => 1, 'note' => 'Parent for Rohini sector pages (same format as /ambulance/delhi/dwarka/)'],
        ['url' => '/ambulance/chhattisgarh/bhilai/', 'name' => 'Bhilai',              'state' => 'Chhattisgarh', 'state_slug' => 'chhattisgarh', 'phase' => 3, 'note' => 'Chhattisgarh\'s 2nd-largest city (Durg district); JLN Hospital, Sector 9'],
        ['url' => '/ambulance/chhattisgarh/nava-raipur/', 'name' => 'Nava Raipur (Atal Nagar)', 'state' => 'Chhattisgarh', 'state_slug' => 'chhattisgarh', 'phase' => 3, 'note' => 'New capital city. One city page only: just "five complete sectors", none named'],
        ['url' => '/ambulance/maharashtra/navi-mumbai/', 'name' => 'Navi Mumbai',     'state' => 'Maharashtra', 'state_slug' => 'maharashtra',  'phase' => 3, 'note' => 'Parent for node pages (Thane + Raigad districts)'],
        ['url' => '/ambulance/west-bengal/salt-lake/', 'name' => 'Salt Lake (Bidhannagar)', 'state' => 'West Bengal', 'state_slug' => 'west-bengal', 'phase' => 3, 'note' => 'AMRI Salt Lake (Sector III); Sector V IT hub'],
        ['url' => '/ambulance/west-bengal/new-town/', 'name' => 'New Town (Rajarhat)', 'state' => 'West Bengal', 'state_slug' => 'west-bengal', 'phase' => 3, 'note' => 'Tata Medical Center. Action Area pages later, once verified'],
    ],

    // ------------------------------------------------------------------ Optional District-to-Delhi route pages
    'route_states' => ['uttarakhand', 'himachal-pradesh', 'punjab', 'jammu-and-kashmir', 'ladakh', 'rajasthan', 'madhya-pradesh'],
    'route_city'   => [
        'punjab'      => ['sahibzada-ajit-singh-nagar' => 'Mohali', 'shaheed-bhagat-singh-nagar' => 'Nawanshahr'],
        'uttarakhand' => ['udham-singh-nagar' => 'Rudrapur'],
    ],
    'route_md' => [
        'Already live: Uttar Pradesh (75), Bihar (38) and Jharkhand (24) in the `{city}-to-delhi-ambulance` format. '
        . 'The list below extends that format to North and Central states whose critical patients are often shifted to Delhi. '
        . 'These are long, high-value transfers, so they earn their place even in states whose district pages come later. '
        . 'Each state needs corridor, distance and airport data in `data/aiims_routes.php` (like UP, Bihar and Jharkhand) before the pages are generated.',
        '',
        'Later, the same idea works for other referral hubs (not listed here): **to Chandigarh PGIMER** for Punjab, Himachal and J&K; **to Vellore CMC** for South India; **to Kolkata** for the North-East.',
    ],

    // ------------------------------------------------------------------ Sector pages
    // base = URL prefix for the sector pages; parent = the page they hang off; sectors = labels ('62' → "Sector 62", other text as-is).
    'sector_cities' => [
        'noida' => [
            'name' => 'Noida', 'state' => 'Uttar Pradesh', 'state_slug' => 'uttar-pradesh', 'phase' => 1,
            'base' => '/ambulance/noida/', 'parent' => '/ambulance/noida/ (live)',
            'sectors' => array_merge(
                // 88 residential sectors
                ['11', '12', '14', '15', '15A', '17', '19', '20', '21', '22', '23', '25', '26', '27', '28', '29', '30', '31', '33', '34', '35', '36', '37',
                 '39', '40', '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '55', '56', '61', '62', '66', '70', '71', '72',
                 '73', '74', '75', '76', '77', '78', '79', '82', '92', '93', '99', '100', '104', '105', '107', '108', '110', '112', '113', '115', '116',
                 '117', '118', '119', '120', '121', '122', '128', '130', '131', '133', '134', '135', '137', '141', '142', '143', '150', '151', '158', '162', '168'],
                // commercial + institutional (footfall / hospitals)
                ['16', '18', '25A', '32', '94', '102', '124', '144', '16A', '24', '94A', '125', '126', '127', '132', '136', '153']
            ),
            'priority' => ['12', '15', '16', '18', '19', '24', '27', '44', '50', '62', '76', '77', '78', '128', '132', '137', '150'],
            'hospitals' => [
                '62' => 'Fortis Hospital (B-22, Sector 62)', '19' => 'Max (A-364); Indo Gulf', '26' => 'Apollo (E-2); ICARE Eye',
                '27' => 'Kailash Hospital & Heart Institute (H-33); Vinayak', '71' => 'Kailash (NH-1)', '128' => 'Jaypee Hospital (Wish Town)',
                '12' => 'Metro Hospital & Heart Institute (X-1)', '11' => 'Metro Multispeciality (L-94)', '30' => 'District Hospital; Child PGI',
                '24' => 'ESIC Model Hospital (A-3)', '110' => 'Yatharth Hospital', '33' => 'Prakash Hospital', '41' => 'Prayag Hospital',
                '50' => 'Neo Hospital (D-170A)', '34' => 'Manas Hospital', '35' => 'Sumitra; Surbhi', '132' => 'J S Hospital', '39' => 'District Covid facility',
                '119' => 'Tripathi Hospital', '70' => 'SRS Hospital', '18' => 'Commercial hub (Atta market)', '16' => 'Film City / commercial',
            ],
            'skip' => 'Never create 13, 103, 109, 111, 114 (do not exist). Skip SEZ 145–147, 155–157, 164–166 and green belt 21A, 33A, 38, 38A, 95, 101, 152, 167. '
                    . 'Industrial 1–10, 57–60, 63–65, 67–68, 80–81, 83–90, 138–140: optional "workplace injury" pages later. Unclassified 54, 69, 86, 91, 96–98, 106, 123, 129, 148, 149, 154, 159–161, 163: verify against Master Plan 2031 first. '
                    . 'No pages yet for New Noida (DNGIR) or YEIDA sectors (not built up).',
        ],
        'greater-noida' => [
            'name' => 'Greater Noida', 'state' => 'Uttar Pradesh', 'state_slug' => 'uttar-pradesh', 'phase' => 1, 'pattern' => '{alpha|beta|…|knowledge-park}/',
            'base' => '/ambulance/greater-noida/', 'parent' => '/ambulance/greater-noida/ (live)',
            'sectors' => ['Alpha', 'Beta', 'Gamma', 'Delta', 'Mu', 'Xi', 'Omicron', 'Tau', 'Omega', 'Knowledge Park'],
            'priority' => ['Knowledge Park', 'Omega', 'Beta', 'Alpha', 'Gamma'],
            'hospitals' => [
                'Knowledge Park' => 'Sharda Hospital; ITS/Surya (Knowledge Park III)', 'Omega' => 'Yatharth (Omega I)', 'Beta' => 'JR Hospital (Beta I)',
                'Delta' => 'Sharma Medicare (Delta II)', 'Gamma' => 'Chauhan Sanjeevani (Gamma 1)',
            ],
            'skip' => 'Greek-letter sectors have sub-parts (Alpha 1/2, Beta 1/2 …). Start with one page per letter; split once the GNIDA map is checked. Ecotech and Site V: verify first. '
                    . 'Local competitor: Fortis Greater Noida runs its own 24×7 ambulance line (since Nov 2025).',
        ],
        'greater-noida-west' => [
            'name' => 'Greater Noida West', 'state' => 'Uttar Pradesh', 'state_slug' => 'uttar-pradesh', 'phase' => 1,
            'base' => '/ambulance/greater-noida-west/', 'parent' => '/ambulance/greater-noida-west/ (new city page, §6 top)',
            'sectors' => ['1', '2', '3', '4', '10', '12', '16B', '16C', 'Techzone 4', 'Knowledge Park 5'],
            'priority' => ['16C', 'Techzone 4', '1', '16B'],
            'hospitals' => ['16C' => 'Gaur City 1', 'Techzone 4' => 'Residential corridor with Gaur City, Sectors 2, 4, 16B'],
            'skip' => 'Sector numbers clash with Noida\'s 1–4, 10, 12, so these must stay under /greater-noida-west/. Put "Noida Extension" in the title too.',
        ],
        'gurugram' => [
            'name' => 'Gurugram', 'state' => 'Haryana', 'state_slug' => 'haryana', 'phase' => 1,
            'base' => '/ambulance/gurgaon/', 'parent' => '/ambulance/gurgaon/ (live)',
            'sectors' => array_merge($rng(1, 95), $rng(99, 113)),
            'priority' => ['38', '43', '44', '51', '56', '29', '47', '48', '49', '65', '66', '67'],
            'hospitals' => [
                '38' => 'Medanta – The Medicity', '44' => 'Fortis Memorial Research Institute (opp. HUDA City Centre)', '43' => 'Paras; Max (Sushant Lok 1)',
                '51' => 'Artemis Hospital', '56' => 'Max facility (check)', '29' => 'Planned central business district',
            ] + $same([47, 48, 49], 'Sohna Road belt') + $same([65, 66, 67], 'Golf Course Extension Road') + $same([68, 69, 70, 71, 72, 75, 79], 'Southern Peripheral Road')
              + $same(range(99, 113), 'Dwarka Expressway belt'),
            'skip' => 'Deferred: 96–98 and 114–115 (fringe, occupancy not confirmed). Sub-sectors (70A, 95A, 99A, 102A) are covered by the main sector page. '
                    . 'No source lists non-existent or purely industrial Gurugram numbers: check each against the GMDA sector map before publishing. Both "Gurgaon" and "Gurugram" belong in titles.',
        ],
        'faridabad' => [
            'name' => 'Faridabad', 'state' => 'Haryana', 'state_slug' => 'haryana', 'phase' => 1,
            'base' => '/ambulance/faridabad/', 'parent' => '/ambulance/faridabad/ (live)',
            'sectors' => array_merge($rng(1, 16), ['16A'], $rng(17, 21), ['21A'], $rng(22, 65), $rng(75, 84), ['88']),
            'priority' => ['8', '15', '16', '16A', '21', '21A', '37', '88'],
            'hospitals' => [
                '88' => 'Amrita Hospital', '21A' => 'Asian Institute of Medical Sciences', '16' => 'Marengo Asia Hospital (ex-QRG)',
                '16A' => 'Metro Heart Institute', '8' => 'Sarvodaya Hospital',
            ],
            'skip' => 'Old-city range 1–65 was not verified: drop any number HSVP does not list. Neharpar 66–74 is industrial (optional later); 85–87 and 89 are still developing (Sector 88 kept for Amrita Hospital).',
        ],
        'dwarka' => [
            'name' => 'Dwarka', 'state' => 'Delhi', 'state_slug' => 'delhi', 'phase' => 1,
            'base' => '/ambulance/delhi/dwarka/', 'parent' => '/ambulance/delhi/dwarka/ (live)',
            'sectors' => $rng(1, 29),
            'priority' => ['3', '6', '7', '9', '10', '12', '21', '23'],
            'hospitals' => [
                '6' => 'Manipal Hospital', '3' => 'Aakash Healthcare (check: Sector 3 or 10)', '10' => 'Aakash Healthcare? (check)', '9' => 'Indira Gandhi Hospital (Delhi Govt)',
                '18' => 'Venkateshwar Hospital (Sector 18A)', '21' => 'Metro + Airport Express interchange', '11' => 'DDA Sports Complex',
                '20' => 'Planned park (low priority)', '24' => 'Golf course / diplomatic enclave (low priority)', '25' => 'Yashobhoomi convention centre (low priority)',
            ],
            'skip' => 'All 29 sectors are urban; 20, 24 and 25 are mostly non-residential, so publish them last.',
        ],
        'rohini' => [
            'name' => 'Rohini', 'state' => 'Delhi', 'state_slug' => 'delhi', 'phase' => 1,
            'base' => '/ambulance/delhi/rohini/', 'parent' => '/ambulance/delhi/rohini/ (new city page, §6 top)',
            'sectors' => ['3', '5', '6', '7', '11', '24'],
            'priority' => ['3', '5', '6', '7', '11', '24'],
            'hospitals' => [
                '6' => 'Dr Baba Saheb Ambedkar Hospital (Govt, ~500 beds)', '5' => 'Rajiv Gandhi Cancer Institute (D-18)',
                '3' => 'Jaipur Golden Hospital (check: Sector 3 or 2)',
            ],
            'skip' => 'Total sector count not confirmed (believed ~38). Add the rest after checking the DDA map. Saroj Hospital: Sector 14 Ext. or 19 (conflicting).',
        ],
        'chandigarh' => [
            'name' => 'Chandigarh', 'state' => 'Chandigarh', 'state_slug' => 'chandigarh', 'phase' => 2,
            'base' => '/ambulance/chandigarh/', 'parent' => '/ambulance/chandigarh/ (UT hub, pending)',
            'sectors' => array_merge($rng(1, 12), ['13 (Manimajra)'], $rng(14, 63), ['Sector 12 West', 'Sector 14 West', 'Sector 39 West', 'Sector 56 West']),
            'priority' => ['12', '16', '17', '22', '32', '35', '43'],
            'hospitals' => [
                '12' => 'PGIMER', '32' => 'GMCH', '16' => 'GMSH (General Hospital)', '1' => 'Capitol Complex', '14' => 'Panjab University',
                'Sector 12 West' => 'Sarangpur', 'Sector 14 West' => 'Dhanas', 'Sector 39 West' => 'Maloya, Dadu Majra', 'Sector 56 West' => 'Pocket 8',
            ],
            'skip' => 'Sectors 48, 51, 52, 54, 56, 61, 63 may be shared with Mohali: check before writing copy. Panchkula: hold until an HSVP sector list is found.',
        ],
        'mohali' => [
            'name' => 'Mohali', 'state' => 'Punjab', 'state_slug' => 'punjab', 'phase' => 2, 'pattern' => 'phase-{n}/ or sector-{n}/',
            'base' => '/ambulance/mohali/', 'parent' => '/ambulance/mohali/ (SAS Nagar district page, pending)',
            'sectors' => array_merge(array_map(fn($n) => "Phase $n", range(1, 11)), ['57', '70', '81'], $rng(84, 95), ['IT City', 'Aerocity']),
            'priority' => ['Phase 6', 'Phase 7', 'Phase 8', '70', 'IT City'],
            'hospitals' => ['Phase 8' => 'Fortis Mohali (Sector 62)', 'Phase 6' => 'Max Mohali', 'IT City' => 'Sectors 82, 82A, 83A'],
            'skip' => 'Phases 1–11 ARE sectors (Phase 8 = Sector 62): one page per phase, never both. Skip industrial 73–74 and 105–110 (still being acquired).',
        ],
        'bokaro' => [
            'name' => 'Bokaro Steel City', 'state' => 'Jharkhand', 'state_slug' => 'jharkhand', 'phase' => 1,
            'base' => '/ambulance/jharkhand/bokaro/', 'parent' => '/ambulance/jharkhand/bokaro/ (district page, pending)',
            'sectors' => ['4'], 'priority' => ['4'], 'hospitals' => ['4' => 'Bokaro General Hospital (SAIL); City Centre'],
            'skip' => 'Sectors 1–12 per a single source: add the rest once confirmed.',
        ],
        'bhilai' => [
            'name' => 'Bhilai', 'state' => 'Chhattisgarh', 'state_slug' => 'chhattisgarh', 'phase' => 3,
            'base' => '/ambulance/chhattisgarh/bhilai/', 'parent' => '/ambulance/chhattisgarh/bhilai/ (new city page)',
            'sectors' => ['9'], 'priority' => ['9'], 'hospitals' => ['9' => 'JLN Hospital & Research Centre ("Sector 9 Hospital", BSP)'],
            'skip' => 'Full sector range not found.',
        ],
        'rourkela' => [
            'name' => 'Rourkela', 'state' => 'Odisha', 'state_slug' => 'odisha', 'phase' => 3,
            'base' => '/ambulance/odisha/sundargarh/', 'parent' => '/ambulance/odisha/sundargarh/ (Sundargarh (Rourkela) district page, pending)',
            'sectors' => ['19'], 'priority' => ['19'], 'hospitals' => ['19' => 'Ispat General Hospital / IPGI&SSH (Apollo super-speciality wing)'],
            'skip' => 'Full sector range not found.',
        ],
        'gandhinagar' => [
            'name' => 'Gandhinagar', 'state' => 'Gujarat', 'state_slug' => 'gujarat', 'phase' => 3,
            'base' => '/ambulance/gujarat/gandhinagar/', 'parent' => '/ambulance/gujarat/gandhinagar/ (district page, pending)',
            'sectors' => ['12', 'GIFT City'], 'priority' => ['12', 'GIFT City'],
            'hospitals' => ['12' => 'GMERS Civil Hospital (650 beds)', 'GIFT City' => 'Lilavati Hospital (opened Apr 2026)'],
            'skip' => 'Sectors believed to run 1–30, not confirmed.',
        ],
        'navi-mumbai' => [
            'name' => 'Navi Mumbai', 'state' => 'Maharashtra', 'state_slug' => 'maharashtra', 'phase' => 3, 'pattern' => '{node}/',
            'base' => '/ambulance/maharashtra/navi-mumbai/', 'parent' => '/ambulance/maharashtra/navi-mumbai/ (new city page)',
            'sectors' => ['Vashi', 'Nerul', 'CBD Belapur', 'Kharghar', 'Airoli', 'Ghansoli', 'Kopar Khairane', 'Sanpada', 'Seawoods', 'Juinagar', 'Turbhe',
                          'Kamothe', 'Kalamboli', 'New Panvel', 'Ulwe', 'Dronagiri'],
            'priority' => ['Vashi', 'Nerul', 'CBD Belapur', 'Kharghar'],
            'hospitals' => [
                'Vashi' => 'Fortis Hiranandani (Sector 10A); NMMC hospital', 'CBD Belapur' => 'Apollo Hospitals (Sector 23)',
                'Nerul' => 'DY Patil (Sector 5 or 7, check); Terna; UMC', 'Kopar Khairane' => 'Kokilaben (check)', 'Kalamboli' => 'MGM Hospital',
                'Airoli' => 'NMMC hospital', 'Kharghar' => 'Central Park (Sectors 23–25)',
            ],
            'skip' => 'Every node reuses the same sector numbers, so pages are node-first (`/navi-mumbai/vashi/`), then node + sector (`/navi-mumbai/vashi/sector-17/`) once ranges are known.',
        ],
        'salt-lake' => [
            'name' => 'Salt Lake (Bidhannagar)', 'state' => 'West Bengal', 'state_slug' => 'west-bengal', 'phase' => 3, 'pattern' => 'sector-{i|ii|iii|iv|v}/',
            'base' => '/ambulance/west-bengal/salt-lake/', 'parent' => '/ambulance/west-bengal/salt-lake/ (new city page)',
            'sectors' => ['Sector III', 'Sector V'], 'priority' => ['Sector III', 'Sector V'],
            'hospitals' => ['Sector III' => 'AMRI Salt Lake (KB-23 / JC Block)', 'Sector V' => 'IT hub'],
            'skip' => 'Sectors I, II and IV: add after verifying. New Town uses Action Areas / road codes: city page only for now.',
        ],
    ],
    'sector_md' => [
        'People in planned cities give their address as a sector ("Sector 62, Noida"), and that is how many of them search. '
        . 'A sample search for "ambulance service in sector 62 noida" showed only city-level pages from big hospital chains, with no sector-level ambulance pages, '
        . 'so the niche looks open (based on that one check).',
        '',
        '**Rules that keep these pages useful, not thin:**',
        '',
        '- Only **populated** sectors. Skip SEZ, industrial-only and green-belt sectors and numbers that do not exist (all listed below as skipped).',
        '- Each page names the 2–4 nearest hospitals (with their sectors), the main access roads and the adjoining sectors, so it says something the city page does not.',
        '- Links: city page → "Sectors we cover" block → sector page; sector page → city page, neighbouring sectors, and the city\'s ICU and cardiac ambulance pages.',
        '- Pages sit under the existing city page URL (e.g. `/ambulance/noida/sector-62/`), so they inherit its authority.',
        '- Hospital addresses marked "check" had conflicting sources; confirm before writing them on a page.',
        '- **P = A** marks sectors with a major hospital, dense housing or an office hub: publish those first.',
        '',
        '**Not listed yet (research the sector lists first):** Panchkula (only Sectors 12 and 12-A confirmed), YEIDA / Yamuna Expressway, '
        . 'HSVP sector towns (Sonipat-Kundli, Karnal, Panipat, Rohtak, Hisar, Rewari, Sohna), Bhiwadi and Dharuhera, New Chandigarh / Zirakpur, '
        . 'New Town Action Areas, the rest of Rohini, Bokaro, Bhilai, Rourkela, Gandhinagar and Salt Lake. No keyword volumes were available for any sector.',
    ],

    'plan_md' => [
        'Location pages are the site\'s **acquisition** engine. Someone searches "ambulance service in {district}" or "ICU ambulance {city}", lands on a page, '
        . 'and becomes a lead when they tap **Call** or **WhatsApp** (activation). A lead becomes revenue when the trip is booked. '
        . 'The order below puts first the pages most likely to turn into booked trips, and publishes in batches so Google indexes each batch '
        . 'instead of parking it under "Discovered – currently not indexed".',
        '',
        '### 3.1 Phases',
        '',
        '| Phase | States / UTs | Why in this phase |',
        '|:-:|---|---|',
        '| **1** | Bihar, Jharkhand, Delhi (13 districts), Uttarakhand, **+ Haryana\'s new Hansi district + NCR sector pages** | '
        . 'Bihar and Jharkhand already have 62 live "to Delhi" route pages, so their district pages complete an existing cluster and give the route pages local pages to link to. '
        . 'Delhi NCR is the home market (Gurugram office, "NCR Ambulance" brand), and sector pages match how NCR callers give their address. '
        . 'Uttarakhand patients are often shifted to Delhi or AIIMS Rishikesh. |',
        '| **2** | Rajasthan, Madhya Pradesh, Punjab, Chandigarh (+ Tricity sectors), Himachal Pradesh | '
        . 'Hindi-speaking North and Central belt where critical patients travel to Delhi, PGIMER Chandigarh or AIIMS Bhopal/Jodhpur: long, high-value ICU transfers. Optional route pages (§7). |',
        '| **3** | Maharashtra, Gujarat, West Bengal, Odisha, Chhattisgarh | '
        . 'Large metros (Mumbai, Pune, Ahmedabad, Kolkata, Raipur). Expect hospital-chain ambulance pages to compete, as Apollo and Medanta already do in Noida. Publish only after partner coverage is confirmed. |',
        '| **4** | Karnataka, Tamil Nadu, Telangana, Andhra Pradesh, Kerala, Puducherry | '
        . 'Big cities and referral hubs (Bengaluru, Chennai, Hyderabad, CMC Vellore), furthest from the Delhi base. Needs local partner operators confirmed first. |',
        '| **5** | North-East (8 states), Jammu & Kashmir, Ladakh, Goa, Dadra-Nagar Haveli-Daman-Diu, Andaman & Nicobar, Lakshadweep | '
        . 'Smaller populations, so fewer searches; the strongest angle is air ambulance and long-distance transfer (e.g. to Guwahati, Delhi, Chennai). Small page counts per state. |',
        '',
        '### 3.2 Batch rules',
        '',
        '1. **Inside each state:** batch 1 = state hub + 8 state × service pages + **priority-A districts** (P = A in §5) with their 8 service pages. '
        . 'Batch 2 = the priority-B districts, 2–3 weeks later.',
        '2. **Pace:** about 300–500 new URLs a week. This is a working limit for a young domain, not a Google rule; speed up if indexing keeps pace.',
        '3. **Gate to the next phase** (from `docs/LOCATION-PAGES-STRATEGY.md`): at least 70% of the previous phase indexed (Search Console → Pages), '
        . 'impressions rising, and the priority-A districts carrying local content.',
        '4. **Coverage first:** publish a state only where partner operators can actually dispatch. A call we cannot serve wastes the lead and invites bad reviews.',
        '5. **No new doorway risk:** priority-A districts get 1–2 hand-written paragraphs, 10–15 localities and 3–5 verified hospitals in `data/local/{state}.php` before they go live.',
        '',
        '### 3.3 What to measure, per state',
        '',
        '| Funnel stage | Metric | Where |',
        '|---|---|---|',
        '| Acquisition | % of published URLs indexed; impressions and clicks for "ambulance … {district}" queries | Search Console, filtered by `/ambulance/{state}/` |',
        '| Activation (lead) | Call taps and WhatsApp taps per page and per state | GA4 events on `tel:` and `wa.me` links. **Not set up yet: no analytics or ads tag was found in the PHP templates.** |',
        '| Revenue | Booked trips and average fare per state | Dispatch log or CRM, with the state / page the caller came from |',
        '',
        '**North-star metric:** booked trips per week that came from location pages. **Leading indicator:** lead taps per 100 organic sessions on location pages.',
        '',
        '### 3.4 Open decisions (owner)',
        '',
        '1. **Partner coverage by state.** Which states can you serve today? The phase order assumes North India first; change it if your partners are elsewhere.',
        '2. **Brand.** "NCR Ambulance" reads as Delhi-only on a Patna or Chennai page. Decide a pan-India name before Phase 2.',
        '3. **Lead tracking.** Add GA4 / Google Ads conversion events for call and WhatsApp taps before Phase 1 goes live, or there is no way to tell which states produce leads.',
        '4. **Content budget.** Every priority-A district needs a short hand-written local section (see §8).',
        '5. **Keyword volumes.** The SE Ranking API credits ran out during research, so there are no search volumes per district or sector yet. Top up before Phase 2 to re-rank priorities on real demand.',
    ],
    'checklist_md' => [
        '1. **District list:** apply the §4 corrections to `data/india.php`, and recheck against lgdirectory.gov.in (the research could not load it). '
        . 'District boundaries are frozen for Census 2027 from 1 Jan 2026 to 31 Mar 2027, so few changes are expected before April 2027.',
        '2. **Enrich the data:** convert the state\'s flat `districts` list into `divisions` with `hubs` (referral hospitals) and an `airport`, as for UP and Haryana.',
        '3. **Local content:** write `data/local/{state}.php` entries for every priority-A district: 1–2 paragraphs, 10–15 localities, 3–5 hospitals (names verified).',
        '4. **Partner check:** confirm partner operators can dispatch in the state.',
        '5. **Generate the pages** as physical folders (same as `ambulance/haryana/`), and review a few with `?preview=1` (noindex).',
        '6. **Titles:** fix any title over 60 characters (see `title_length` in the CSV).',
        '7. **Redirects:** if a page ever went live under an old slug (`saiha`, `ramanagara`, `shahdara`), 301 it to the new one. Old town names stay in the titles through the HQ label (§4).',
        '8. **Publish:** add the state slug to `PUBLISHED_STATES` in `config.php`; check `/sitemap.xml` lists the new URLs.',
        '9. **Search Console:** resubmit the sitemap; request indexing for the state hub and the priority-A district pages.',
        '10. **Track:** re-run `php tools/location-pages/build.php` so published pages drop out. The script rewrites the CSV from scratch, so keep the Pending → Content → Published → Indexed status in your Google Sheet copy, not in the CSV.',
    ],
];
