# Census freeze locks India at 793 districts

India has **793 notified districts in December 2026**. The count is 792 if Arunachal's Itanagar Capital Complex is left out: the state portal counts it, but the district Act does not. Our `data/india.php` lists **781**. The gap is **13 notified districts in five states/UTs** that the file is missing:

- Hansi (Haryana)
- Old Delhi, Central North and Outer North (Delhi)
- Nubra, Sham, Changthang, Zanskar, Drass and Sankoo (Ladakh)
- Polavaram and Markapuram (Andhra Pradesh)
- Kushavati (Goa)

The file also still lists **Shahdara, which Delhi abolished**. It has one outdated district name (Ramanagara is now **Bengaluru South**), one headquarters that has moved (**Annamayya's HQ is now Madanapalle**), and one misspelling (**Saiha should be Siaha**).

The Registrar General's **Census 2027 boundary freeze runs from 1 Jan 2026 to 31 Mar 2027**, so this map is a stable planning baseline. Announced districts that have not been notified should stay off the district list until at least April 2027. These include West Bengal's four budget districts, UP's Kalyan Singh Nagar, MP's Pichhore and the Belagavi split. Ladakh's two notifications inside the freeze are the one unexplained exception.

Only Uttar Pradesh and Haryana are published, so **Hansi is the only correction that touches the live site**. Every other fix can go into the data before its state goes live.

For sector pages, two cities are documented well enough to build from now:
- **Noida:** 88 residential sectors. Five sector numbers do not exist, and the SEZ and green-belt sectors should be skipped.
- **Gurugram:** 115 planned sectors.

Navi Mumbai, Rohini, Panchkula, the steel towns, Nava Raipur and Salt Lake/New Town need an official sector list first. One search showed hospitals and directories ranking only city-level ambulance pages, so sector-level pages look like an open niche. But no keyword volumes were obtained, and almost every sector list comes from real-estate portals, not master plans.

## A census freeze pins the official map until April 2027

The Registrar General and Census Commissioner told every state and UT that **no district, tehsil, village or municipal boundary may change between 1 January 2026 and 31 March 2027**. Pending changes had to be finished by 31 December 2025 ([Business Standard](https://www.business-standard.com/india-news/boundaries-of-administrative-units-to-be-frozen-on-dec-31-2025-for-census-125062900361_1.html); [Deccan Herald](https://www.deccanherald.com/amp/story/india%2Fboundaries-of-administrative-units-to-be-frozen-on-dec-31-2025-for-census-3607742)). Houselisting began on 1 April 2026, and population enumeration starts on 1 February 2027 ([PIB New India Samachar](https://newindiasamachar.pib.gov.in/WriteReadData/flipbook/2026/may/2nd/English/files/basic-html/page22.html)).

The deadline explains a rush at the end of 2025. Four states and UTs notified new districts in the last ten days of December:
- Haryana: Hansi, 22 Dec
- Delhi: about 25 Dec
- Andhra Pradesh: 30 Dec
- Goa: 31 Dec

Telangana's Chief Minister confirmed on 6 April 2026 that the Centre had barred boundary changes until 31 March 2027. He said his reorganisation commission would be set up only after that date ([Telangana Today](https://telanganatoday.com/revanth-reddy-signals-policy-shift-on-districts-reorganisation)).

The one anomaly is **Ladakh**. It notified five districts on 27 April 2026 and Sankoo on 16 October 2026, both inside the freeze ([Reach Ladakh](https://www.reachladakh.com/news/social-news/historic-reorganisation-ladakh-notifies-5-new-districts); [Kashmir Patriot](https://www.kashmirpatriot.com/ladakh-gets-one-more-district/)). No source explained whether the Registrar General granted an exception. The notifications are real either way, and the districts belong in the file.

For planning, the 793-district map below should hold until at least April 2027. A full re-check against the Local Government Directory belongs in the April 2027 roll-out batch, not before.

### Twenty-three notified changes since January 2023

The table logs every notified creation, abolition, rename and HQ move since January 2023, and whether `india.php` already reflects it. "No" marks something we need to fix.

| Effective | State/UT | Change | Type | Instrument | In india.php? | Source |
|---|---|---|---|---|---|---|
| 5 Aug 2023 | Rajasthan | 17 districts + 3 divisions created | Creation | Revenue Dept notification | 8 survivors present | [Newsonair](https://www.newsonair.gov.in/17-new-districts-and-3-new-divisions-come-into-existence-in-rajasthan/) |
| 13 Aug 2023 | Madhya Pradesh | Mauganj (from Rewa) | Creation | Gazette, s.13 MP Land Revenue Code | Yes | [Lokmat Times](https://www.lokmattimes.com/politics/mauganj-becomes-53rd-district-of-madhya-pradesh) |
| Oct 2023 | Madhya Pradesh | Maihar (from Satna), Pandhurna (from Chhindwara) | Creation | Revenue Dept orders | Yes | [India TV](https://www.indiatvnews.com/madhya-pradesh/madhya-pradesh-expands-administrative-landscape-maihar-pandhurna-districts-cm-shivraj-singh-chouhan-sausar-tehsil-chhattisgarh-border-maihar-2023-10-05-896287) |
| Aug–Oct 2023 | Assam | Biswanath, Hojai, Bajali, Tamulpur restored after the Dec 2022 merger | Re-creation | Bajali gazette ECF-No.367433/32, 11 Oct 2023 | Yes | [RBI circular](https://rbi.org.in/SCRIPTS/BS_CircularIndexDisplay.aspx?Id=13463); [Wikipedia](https://en.wikipedia.org/wiki/List_of_districts_of_Assam) |
| 15 Sep 2023 | Maharashtra | Aurangabad → Chhatrapati Sambhajinagar; Osmanabad → Dharashiv (district and HQ town) | Rename | Revenue Dept notification | Names yes; HQ label shows old name | [ThePrint](https://theprint.in/india/maharashtra-govt-issues-notification-on-change-of-names-of-aurangabad-osmanabad-districts/1764559) |
| 23 Feb 2024 | Arunachal Pradesh | Keyi Panyor (HQ Yachuli), Bichom (HQ Napangphung) | Creation | Act No. 2 of 2024 | Yes (HQ missing) | [India Code](https://www.indiacode.nic.in/bitstream/123456789/20380/1/21112024150006.pdf) |
| 13 Sep 2024 | A&N Islands | Port Blair → Sri Vijaya Puram (South Andaman HQ) | HQ town rename | Govt of India (MHA) | HQ label shows old name | [Newsonair](https://www.newsonair.gov.in/port-blair-to-be-renamed-as-sri-vijaya-puram-home-minister-amit-shah) |
| 4 Oct 2024 | Maharashtra | Ahmednagar → Ahilyanagar (city certain; district scope contested) | Rename | Notification Ganab-2722/CR-156/Japuk(29) | Name yes; HQ label shows old name | [Lokmat Times](https://www.lokmattimes.com/maharashtra/union-home-ministry-approves-renaming-of-maharashtras-ahmednagar-to-ahilyanagar-a505) |
| 2 Nov 2024 | Nagaland | Meluri (from Phek) | Creation | Chief Secretary notification | Yes | [Newsonair](https://www.newsonair.gov.in/meluri-officially-becomes-17th-district-of-nagaland) |
| 21 Nov 2024 | Assam | Karimganj → Sribhumi (district and town) | Rename | Govt of Assam notification | Name yes; HQ label shows old name | [India Today NE](https://www.indiatodayne.in/assam/story/assam-government-issues-official-notification-renaming-karimganj-district-1124670-2024-11-21) |
| 2 Dec 2024 | Uttar Pradesh | Maha Kumbh Mela district (temporary), later merged back | Temporary | State order | n/a | [Wikipedia](https://en.wikipedia.org/wiki/List_of_districts_of_Uttar_Pradesh) |
| 28 Dec 2024 | Rajasthan | 9 abolished: Dudu, Kekri, Shahpura, Neem Ka Thana, Gangapur City, Jaipur Rural, Jodhpur Rural, Anupgarh, Sanchore; 3 divisions withdrawn | Abolition/merger | Cabinet + Revenue Dept order | Yes (correctly absent) | [India TV](https://www.indiatvnews.com/rajasthan/rajasthan-government-dissolves-nine-districts-in-cabinet-meeting-cm-bhajan-all-sharma-decision-check-full-list-ashok-gehlot-bjp-congress-latest-update-2024-12-28-968363); [Newsonair](https://www.newsonair.gov.in/rajasthan-govt-announces-to-dissolve-9-out-of-17-districts-created-by-previous-govt) |
| 16 May 2025 | Bihar | Gaya city → "Gaya Ji" (district scope disputed) | Town rename | Cabinet decision | Optional | [Drishti IAS](https://www.drishtiias.com/state-pcs-current-affairs/bihar-government-renames-gaya-to-gaya-ji/print_manually) |
| 23 May 2025 | Karnataka | Ramanagara → Bengaluru South (HQ stays Ramanagara) | Rename | s.4(4A) Karnataka Land Revenue Act | **No** | [NewsDrum/PTI](https://www.newsdrum.in/national/ktaka-government-notifies-renaming-ramanagara-district-as-bengaluru-south-9300863) |
| 26 May 2025 | Andhra Pradesh | YSR → YSR Kadapa | Rename | G.O.Ms.No.170 | Yes | [Kadapa district portal](https://kadapa.ap.gov.in/notice_category/announcements/) |
| 2 Oct 2025 | Gujarat | Vav-Tharad (HQ Tharad) from Banaskantha, notified 25 Sep | Creation | Gujarat Land Revenue Code | Yes | [DeshGujarat](https://deshgujarat.com/2025/09/25/gujarat-govt-notifies-creation-of-vav-tharad-district-new-district-to-comprise-8-talukas/) |
| 22 Dec 2025 | Haryana | Hansi (from Hisar: Hansi and Narnaund sub-divisions) | Creation | Governor's notification | **No** | [webindia123/IANS](https://news.webindia123.com/news/Articles/India/20251222/4397027.html) |
| c. 25 Dec 2025 | Delhi | 11 → 13: Old Delhi, Central North and Outer North added; Shahdara abolished; boundaries redrawn | Creation/abolition | GNCTD Revenue Dept notification | **No** | [Millennium Post](https://www.millenniumpost.in/delhi/delhi-now-has-13-districts-641461); [Tribune](https://www.tribuneindia.com/news/delhi/national-capital-gets-two-new-districts) |
| 31 Dec 2025 | Andhra Pradesh | Polavaram (from Alluri Sitharama Raju), Markapuram (from Prakasam) | Creation | AP final notification, 30 Dec | **No** | [The Hans India](https://www.thehansindia.com/andhra-pradesh/2-new-districts-created-in-state-total-rises-to-28-1035168) |
| 31 Dec 2025 | Andhra Pradesh | Annamayya HQ Rayachoti → Madanapalle | HQ move | AP notification | **No** | [The Hans India](https://www.thehansindia.com/andhra-pradesh/madanapalle-becomes-district-headquarters-from-today-1035505) |
| 31 Dec 2025 | Goa | Kushavati (HQ Quepem) from South Goa | Creation | Official Gazette | **No** | [Navhind Times](https://navhindtimes.in/goanews/new-year-gift-govt-notifies-goas-third-district-kushavati/) |
| 27 Apr 2026 | Ladakh | Nubra, Sham, Changthang (from Leh); Zanskar, Drass (from Kargil) | Creation | LG-approved notification | **No** | [Reach Ladakh](https://www.reachladakh.com/news/social-news/historic-reorganisation-ladakh-notifies-5-new-districts) |
| 16 Oct 2026 | Ladakh | Sankoo (from Kargil) | Creation | S.O. 284, UT Revenue Dept | **No** | [Kashmir Patriot](https://www.kashmirpatriot.com/ladakh-gets-one-more-district/) |

Three entries look like changes but are not district changes:
- Assam's **49 co-districts** are sub-district service units ([India Today NE](https://www.indiatodayne.in/assam/story/10-new-co-districts-of-assam-to-be-operational-from-august-15-government-notifies-1213420-2025-05-14)).
- Odisha's **Rairangpur** (January 2026) is a police district, not a revenue district ([OdishaTV](https://odishatv.in/odisha/rairangpur-declared-new-police-district-in-odisha-10996694)).
- West Bengal's **Kanthi** is a new police district announced in the 2026–27 budget ([ThePrint](https://theprint.in/india/governance/bjps-maiden-budget-in-west-bengal-has-big-announcement-5-new-districts-including-kolkata/2966655/)).

None of them should become a district page.

## Thirteen additions and one removal bring india.php level

The table covers all 36 states and UTs. "Notified edits" are changes backed by a notification. "Announced, not notified" items must **not** be added as districts. Strings use the file's own format (`'District'` or `'District|HQ town'`); pipes are escaped in the table, and the code block below them is ready to paste.

| State/UT | Official (Dec 2026) | india.php | Notified edits to make | Announced, NOT notified (do not add) |
|---|---|---|---|---|
| Andhra Pradesh | **28** | 26 | ADD `'Polavaram\|Rampachodavaram'`, `'Markapuram'`. HQ FIX `'Annamayya\|Rayachoti'` → `'Annamayya\|Madanapalle'` | Madanapalle as its own district (in the Nov 2025 plan, dropped in Dec) |
| Arunachal Pradesh | 28 (27 by Act + Itanagar Capital Complex) | 28 | None required. Optional HQs: `'Pakke-Kessang\|Lemmi'`, `'Kra Daadi\|Jamin'`, `'Kamle\|Raga'`, `'Keyi Panyor\|Yachuli'`, `'Bichom\|Napangphung'` | Zemithang, Lumla, Sangti, Sagalee, Tuting, Nampong, Borduria |
| Assam | 35 | 35 | HQ label `'Sribhumi\|Karimganj'` → `'Sribhumi'` (town renamed; see alias note). Optional HQs: `'Baksa\|Mushalpur'`, `'Biswanath\|Biswanath Chariali'`, `'Charaideo\|Sonari'`, `'Hojai\|Sankardev Nagar'`, `'Kamrup\|Amingaon'`, `'Majuli\|Garamur'` | None (co-districts are not districts) |
| Bihar | 38 | 38 | None. Optional `'Gaya\|Gaya Ji'` | None; the government told the Assembly in Feb 2026 that no district is planned |
| Chhattisgarh | 33 | 33 | None (keep `'Gaurela-Pendra-Marwahi\|Gaurela'`; "Gaurella" is only a spelling variant) | Dharamjaigarh, Pithora, Gudru-Semara and local demands |
| Goa | **3** | 2 | ADD `'Kushavati\|Quepem'` | — |
| Gujarat | 34 | 34 | None (Devbhumi/Devbhoomi, Khambhalia/Khambhaliya are transliterations) | East Kutch, Vadnagar |
| Haryana | **23** | 22 | ADD `'Hansi'` to the Hisar division | None found (not specifically searched) |
| Himachal Pradesh | 12 | 12 | None | Reorganisation panel: Nurpur, Dehra, Palampur, Sundernagar, Mahasu debated |
| Jharkhand | 24 | 24 | None | None found |
| Karnataka | 31 | 31 | RENAME `'Ramanagara'` → `'Bengaluru South\|Ramanagara'` | Belagavi split (Chikkodi, Gokak); opposition pledge to revert the rename |
| Kerala | 14 | 14 | None | None found |
| Madhya Pradesh | 55 | 55 | None (optional `'Agar Malwa\|Agar'` is for data accuracy only; it does not change the title label) | Pichhore (CM: decision "in 2027"); Gohad, Bijawar, Laundi, Junnardeo, Sihora, Bina, Sironj, Chandla, Khurai |
| Maharashtra | 36 | 36 | HQ labels (towns renamed): `'Ahilyanagar\|Ahmednagar'` → `'Ahilyanagar'`; `'Chhatrapati Sambhajinagar\|Aurangabad'` → `'Chhatrapati Sambhajinagar'`; `'Dharashiv\|Osmanabad'` → `'Dharashiv'` (see alias note) | 21–22 new districts; the committee was dissolved on 21 Feb 2025 |
| Manipur | 16 | 16 | None | None found |
| Meghalaya | 12 | 12 | None | Sohra, Mawhati, Dadenggre |
| Mizoram | 11 | 11 | RENAME `'Saiha'` → `'Siaha'` | Darlawn, Chawngte |
| Nagaland | 17 | 17 | None | Tobu and other sub-divisions |
| Odisha | 30 | 30 | HQ anchors `'Khordha\|Bhubaneswar'` and `'Sundargarh\|Rourkela'`: the true HQs are Khordha and Sundargarh (see anchor note) | 31 proposals; "no decision", 19 Nov 2026 |
| Punjab | 23 | 23 | None | Anandpur Sahib (proposed 24th) |
| Rajasthan | 41 | 41 | None (Salumbar/Salumber is a spelling variant) | Khairthal-Tijara → "Bhartrihari Nagar" with HQ at Bhiwadi (approved by the CM, not notified) |
| Sikkim | 6 | 6 | None | — |
| Tamil Nadu | 38 | 38 | None | Attur (party promise) |
| Telangana | 33 | 33 | None | Commission after 31 Mar 2027; Huzurabad, Manthani; Warangal–Hanumakonda merger |
| Tripura | 8 | 8 | None | None found |
| Uttar Pradesh | 75 | 75 | None | Kalyan Singh Nagar (announced 31 Oct 2025) |
| Uttarakhand | 13 | 13 | None | Didihat, Kotdwar, Ranikhet, Yamunotri (announced 2011, never implemented) |
| West Bengal | 23 | 23 | None | Basirhat, Sundarbans (HQ Jaynagar, Wikipedia only), Jangipur, Arambagh, and Kolkata as a full revenue district (budget, 22 Jun 2026); 2022 list: Ichhamati, Ranaghat, Bishnupur, Baharampur/Kandi |
| Andaman & Nicobar | 3 | 3 | HQ label `'South Andaman\|Port Blair'` → `'South Andaman\|Sri Vijaya Puram'` (see alias note) | — |
| Chandigarh | 1 | 1 | None | — |
| DNH & DD | 3 | 3 | None | — |
| Delhi | **13** | 11 | ADD `'Old Delhi'`, `'Central North Delhi'`, `'Outer North Delhi'`. REMOVE `'Shahdara'`. HQ: drop `\|Daryaganj` (unverified after the redraw) | — |
| Jammu & Kashmir | 20 | 20 | None | Private member's bill (Mar 2026): 2 divisions, 16 districts |
| Ladakh | **8** | 2 | ADD `'Nubra\|Diskit'`, `'Sham\|Khaltse'`, `'Changthang\|Nyoma'`, `'Zanskar\|Padum'`, `'Drass'`, `'Sankoo'` | — |
| Lakshadweep | 1 | 1 | None | — |
| Puducherry | 4 | 4 | None | — |
| **Total** | **793** | **781** | +13 added, −1 removed | |

Sources for the table:
- Counts: [Wikipedia national list](https://en.wikipedia.org/wiki/List_of_districts_in_India), cross-checked state by state with the change-log sources above.
- Announced items: [Drishti IAS (Kalyan Singh Nagar)](https://www.drishtiias.com/state-pcs-current-affairs/uttar-pradesh-to-create-its-76th-district), [AajTak (Pichhore)](https://www.aajtak.in/madhya-pradesh/story/pichhore-district-demand-cm-mohan-yadav-delimitation-2027-ladli-behna-42nd-installment-lcln-dskc-2695776-2026-11-13), [UNI (Belagavi)](https://www.uniindia.com/south-india/politics-belagavi-district-bifurcation/267184), [PTC News (Anandpur Sahib)](https://www.ptcnews.tv/punjab-2/anandpur-sahib-likely-to-become-24th-district-of-punjab-may-include-seats-from-hoshiarpur-constituency-4415569), [Prokerala/IANS (Bhartrihari Nagar not notified)](https://www.prokerala.com/news/articles/a1671665.html), [ThePrint (West Bengal budget)](https://theprint.in/india/governance/bjps-maiden-budget-in-west-bengal-has-big-announcement-5-new-districts-including-kolkata/2966655/), [Pragativadi (Odisha)](https://pragativadi.com/no-decision-on-new-districts-in-odisha-revenue-minister/), [The Chenab Times (J&K)](https://thechenabtimes.com/2026/03/24/pdp-mla-moves-bill-for-new-administrative-divisions-districts-in-jammu-and-kashmir/), [The Bridge Chronicle (Maharashtra)](https://www.thebridgechronicle.com/amp/story/news/maharashtra-government-dissolves-dangat-committee-halts-new-district-and-taluka-formation).
- Mizoram spelling: [Siaha district portal](https://siaha.nic.in/).

### Paste-ready replacement lines

These lines replace the matching entries in `data/india.php`. Everything not shown stays as it is.

```php
// ---- Haryana (LIVE state) — Hisar division gains Hansi (notified 22 Dec 2025)
'Hisar'     => ['hubs' => ['hisar', 'rohtak', 'chandigarh'], 'airport' => 'Hisar or Chandigarh', 'districts' => ['Fatehabad', 'Hansi', 'Hisar', 'Jind', 'Sirsa']],

// ---- Delhi — 13 districts (notified c. 25 Dec 2025). Shahdara abolished. "X Delhi" display names kept for search.
'delhi' => ['name' => 'Delhi', 'type' => 'Union Territory', 'capital' => 'New Delhi', 'state_override' => '/ambulance/delhi/', 'districts' => [
    'Central Delhi', 'Central North Delhi', 'East Delhi', 'New Delhi', 'North Delhi', 'North East Delhi', 'North West Delhi',
    'Old Delhi', 'Outer North Delhi', 'South Delhi', 'South East Delhi', 'South West Delhi|Dwarka', 'West Delhi',
]],

// ---- Ladakh — 8 districts (5 notified 27 Apr 2026; Sankoo notified 16 Oct 2026)
'ladakh' => ['name' => 'Ladakh', 'type' => 'Union Territory', 'capital' => 'Leh', 'districts' => [
    'Leh', 'Kargil', 'Nubra|Diskit', 'Sham|Khaltse', 'Changthang|Nyoma', 'Zanskar|Padum', 'Drass', 'Sankoo',
]],

// ---- Goa — 3 districts (Kushavati notified 31 Dec 2025)
'goa' => ['name' => 'Goa', 'type' => 'State', 'capital' => 'Panaji', 'districts' => [
    'North Goa|Panaji', 'South Goa|Margao', 'Kushavati|Quepem',
]],

// ---- Andhra Pradesh — 28 districts (Polavaram + Markapuram effective 31 Dec 2025; Annamayya HQ now Madanapalle)
'andhra-pradesh' => ['name' => 'Andhra Pradesh', 'type' => 'State', 'capital' => 'Amaravati', 'districts' => [
    'Srikakulam', 'Parvathipuram Manyam', 'Vizianagaram', 'Visakhapatnam', 'Alluri Sitharama Raju|Paderu', 'Anakapalli', 'Kakinada',
    'East Godavari|Rajamahendravaram', 'Dr. B.R. Ambedkar Konaseema|Amalapuram', 'Eluru', 'West Godavari|Bhimavaram', 'NTR|Vijayawada',
    'Krishna|Machilipatnam', 'Palnadu|Narasaraopet', 'Guntur', 'Bapatla', 'Prakasam|Ongole', 'Sri Potti Sriramulu Nellore|Nellore',
    'Kurnool', 'Nandyal', 'Anantapur', 'Sri Sathya Sai|Puttaparthi', 'YSR Kadapa|Kadapa', 'Annamayya|Madanapalle', 'Tirupati', 'Chittoor',
    'Polavaram|Rampachodavaram', 'Markapuram',
]],

// ---- Single-string swaps
// Karnataka:  'Ramanagara'                 =>  'Bengaluru South|Ramanagara'
// Mizoram:    'Saiha'                      =>  'Siaha'

// ---- Optional HQ additions (factual; each adds an HQ-town keyword to the title label)
// Assam:      'Baksa|Mushalpur', 'Biswanath|Biswanath Chariali', 'Charaideo|Sonari', 'Hojai|Sankardev Nagar', 'Kamrup|Amingaon', 'Majuli|Garamur'
// Arunachal:  'Pakke-Kessang|Lemmi', 'Kra Daadi|Jamin', 'Kamle|Raga', 'Keyi Panyor|Yachuli', 'Bichom|Napangphung'

// ---- Renamed HQ towns (apply only if you choose accuracy over the former-name alias; see note)
// Maharashtra: 'Ahilyanagar', 'Chhatrapati Sambhajinagar', 'Dharashiv'
// Assam:       'Sribhumi'
// A&N:         'South Andaman|Sri Vijaya Puram'
```

After the paste, the counts change as follows:
- Haryana +1, Delhi +2 net, Ladakh +6, Goa +1, Andhra Pradesh +2. That is 12 net, for 793 in total.
- `tools/location-pages/build.php` can also take these changes without editing `india.php`. Its `plan.php` `corrections` block accepts `add`, `rename` (old slug ⇒ new string) and `remove` entries in the same `'District|HQ'` format.

### Four judgement calls before pasting

**Delhi naming and Shahdara.** The notified names are bare directions: "Central, Central North, East, New Delhi, North, North East, North West, Old Delhi, Outer North, South, South East, South West, West" ([Millennium Post](https://www.millenniumpost.in/delhi/delhi-now-has-13-districts-641461)). Keeping the file's "X Delhi" form avoids ambiguous slugs such as `/central/` and matches how people search.

Boundaries moved even for districts that kept their names. Chandni Chowk and Sadar Bazaar moved from Central to Old Delhi. Shakurbasti and Shalimar Bagh moved from North West to Central North. Model Town moved from North to Central North ([Tribune](https://www.tribuneindia.com/news/delhi/national-capital-gets-two-new-districts)). That is why `|Daryaganj` should come off Central Delhi until the new DM offices are published.

`South West Delhi|Dwarka` can stay: South West now includes Najafgarh, Matiala, Dwarka and Bijwasan ([Oneindia](https://www.oneindia.com/new-delhi/delhi-government-reorganises-revenue-map-adds-three-new-districts-full-list-of-13-districts-7952470.html)). A live `/ambulance/delhi/dwarka/` page already exists.

No source said which new district absorbed Shahdara. Delhi's district pages are still pending (only the Delhi hub and Dwarka are live), so Shahdara can simply be dropped from the data with no redirect. It is better rebuilt later as a locality page.

**Renamed HQ towns work as search aliases in this codebase.** `tools/location-pages/build.php` and `inc/locations.php` print the HQ only as a parenthetical label: "Name (HQ)", and only when the HQ is not already part of the name. So `'Chhatrapati Sambhajinagar|Aurangabad'` renders as "Chhatrapati Sambhajinagar (Aurangabad)". That reads as a former-name gloss and keeps the old name in the title.

"Correcting" the field to `'Chhatrapati Sambhajinagar'` makes the label collapse to the new name alone. The same applies to Ahilyanagar/Ahmednagar, Dharashiv/Osmanabad, Sribhumi/Karimganj and South Andaman/Port Blair. The research notes treat these as stale HQs, and strictly they are. But the field functions as a keyword anchor, not as a statement of the administrative seat.

My recommendation is to **keep the old names as deliberate aliases and say so in a file comment**. Correct only the true seat move, Annamayya → Madanapalle, where the old town (Rayachoti) is no longer the HQ.

**Odisha's two "wrong" HQs are anchors, not errors.** Khordha's HQ is Khordha and Sundargarh's is Sundargarh ([Wikipedia](https://en.wikipedia.org/wiki/List_of_districts_of_Odisha)). Bhubaneswar and Rourkela are the districts' largest cities. The file already uses the same pattern for Noida: it pairs Gautam Buddh Nagar with Noida and overrides the district page to `/ambulance/noida/`.

Keep `'Khordha|Bhubaneswar'` and `'Sundargarh|Rourkela'` unless separate Bhubaneswar or Rourkela city pages are built. If they are, switch to the bare district names and use the Noida-style override, so that two pages never compete for the same city keyword.

**Live-site impact is one district.** `config.php` publishes only Uttar Pradesh and Haryana. Hansi is therefore the only correction that changes a live page set. It needs its district and service pages, and the live Hisar page's coverage text should be reviewed. Hansi took the Hansi and Narnaund sub-divisions, and Hisar kept only Hisar and Barwala ([Wikipedia: Hansi district](https://en.wikipedia.org/wiki/Hansi_district)).

The Ramanagara → Bengaluru South and Saiha → Siaha slug changes cost nothing now, because neither state is published. Make them before those states go live and no 301s are needed.

### Announced districts stay off the list, with one Wikipedia trap

Two places where secondary sources run ahead of the notifications deserve a warning.

**West Bengal:** Wikipedia already shows 27 districts, including Basirhat, Sundarbans, Jangipur and Arambagh "established 2026". It cites only the 22 June 2026 budget speech, and its own district pages still call them proposed ([Wikipedia](https://en.wikipedia.org/wiki/List_of_districts_of_West_Bengal)). As of about August 2026, the state was still carving out the Arambagh and Pursurah sub-divisions ([The Statesman](https://www.thestatesman.com/cities/kolkata/bengals-arambagh-to-be-divided-into-two-subdivisions-as-district-formation-gains-momentum-1503624704.html)).

**Uttar Pradesh:** Testbook claims UP "now has 76 districts", but Sarkari List's September 2026 working list still has 75, with the gazette and boundaries for Kalyan Singh Nagar pending ([Testbook](https://testbook.com/question-answer/which-new-district-has-been-created-by-the-uttar-p--691198c9377ad20634ae2d96); [Sarkari List](https://sarkarilist.in/up-district-list/)).

In both cases the safe move is a **town or sub-division page under the current parent district**, so that URLs survive any later notification:
- Basirhat under North 24 Parganas
- Jaynagar under South 24 Parganas
- Jangipur under Murshidabad
- Arambagh under Hooghly
- Atrauli/Dibai under Aligarh/Bulandshahr

## Priority-A districts follow capitals, big cities and referral hubs

`plan.php` defines priority-A as "state capital, cities over ~3 lakh population, medical-college / AIIMS towns and highway junctions". The table applies that rule using **district names exactly as spelled in `india.php`**, plus the post-patch names for Delhi.

The evidence column marks the basis for each pick:
- **Pop:** Census 2011 city population from [Wikipedia's list of cities by population](https://en.wikipedia.org/wiki/List_of_cities_in_India_by_population), as captured in the research notes. Census 2027 counts are not yet published.
- **File:** the referral hubs already written into `india.php`.
- **Cited:** a hospital or airport sourced in the research.
- **GK:** general knowledge not sourced in this research; verify before it goes into page copy.

| State/UT | Priority-A districts (india.php spelling) | Capital · largest cities · referral hubs | Evidence |
|---|---|---|---|
| Andhra Pradesh | Visakhapatnam, NTR, Guntur, Sri Potti Sriramulu Nellore, Kurnool, YSR Kadapa, East Godavari, Tirupati | Visakhapatnam 1.73 m, Vijayawada 1.03 m, Guntur 0.65 m, Nellore 0.50 m, Kurnool 0.43 m, Kadapa 0.34 m, Rajamahendravaram 0.34 m, Tirupati 0.29 m; Amaravati capital region and AIIMS Mangalagiri in Guntur | Pop; capital/AIIMS GK |
| Arunachal Pradesh | Itanagar Capital Complex, Papum Pare, East Siang, Lohit, Lower Subansiri | Capital and TRIHMS Naharlagun (inside the Capital Complex circles); airports at Hollongi (Itanagar), Pasighat, Tezu, Ziro | Cited ([Swarajya](https://swarajyamag.com/amp/story/infrastructure/connected-like-never-before-northeast-has-now-17-airports)); Hollongi's district GK |
| Assam | Kamrup Metropolitan, Kamrup, Dibrugarh, Cachar, Jorhat, Nagaon, Sonitpur | Dispur/Guwahati; GMCH, AIIMS Guwahati (Changsari), Assam Medical College, Silchar Medical College; airports at Guwahati, Dibrugarh, Silchar, Jorhat, Tezpur | Airports cited; hospitals unverified in the notes |
| Bihar | Patna, Gaya, Bhagalpur, Muzaffarpur, Darbhanga, Nalanda, Purnia, Bhojpur | Patna 1.68 m (AIIMS Patna, PMCH, IGIMS), Gaya 0.47 m, Bhagalpur 0.40 m (JLNMCH), Muzaffarpur 0.35 m, Bihar Sharif 0.30 m, Darbhanga 0.30 m (DMCH), Purnia 0.28 m, Arrah 0.26 m | Pop; hubs GK |
| Chhattisgarh | Raipur, Durg, Bilaspur, Korba, Rajnandgaon | Raipur 1.01 m (AIIMS Raipur), Bhilai 0.63 m + Durg 0.27 m (JLN Hospital, Sector 9 Bhilai), Korba 0.36 m, Bilaspur 0.33 m, Rajnandgaon 0.16 m | Pop; JLN cited; AIIMS GK |
| Goa | North Goa, South Goa | Panaji (capital), Margao (South Goa HQ), Vasco da Gama (largest city) | [Wikipedia: Goa](https://en.wikipedia.org/wiki/Goa); Vasco's district GK |
| Gujarat | Ahmedabad, Surat, Vadodara, Rajkot, Gandhinagar, Bhavnagar, Jamnagar | Ahmedabad 5.58 m, Surat 4.47 m, Vadodara 1.67 m, Rajkot 1.29 m (AIIMS Rajkot), Bhavnagar 0.59 m, Jamnagar 0.48 m; Gandhinagar capital with GMERS Civil Hospital, Sector 12 | Pop; GMERS cited; AIIMS GK |
| Haryana | Gurugram, Faridabad, Rohtak, Panchkula, Karnal, Hisar | Medanta/Artemis/Fortis; Amrita/ESIC/Metro Heart; PGIMS Rohtak; PGIMER via Panchkula; Kalpana Chawla GMC Karnal; Agroha (Hisar) | File |
| Himachal Pradesh | Shimla, Kangra, Mandi, Bilaspur, Solan | Shimla capital (IGMC); Kangra (Tanda medical college, Dharamshala); Mandi; AIIMS Bilaspur; Solan (gateway to Chandigarh) | GK |
| Jharkhand | Ranchi, Dhanbad, East Singhbhum, Bokaro, Deoghar | Dhanbad 1.16 m, Ranchi 1.07 m (RIMS), Jamshedpur 0.63 m, Bokaro 0.41 m (Bokaro General Hospital, Sector 4), Deoghar 0.20 m (AIIMS Deoghar) | Pop; BGH cited; RIMS/AIIMS GK |
| Karnataka | Bengaluru Urban, Dharwad, Mysuru, Kalaburagi, Dakshina Kannada, Belagavi, Davanagere, Ballari | Bengaluru 8.44 m, Hubballi-Dharwad 0.94 m, Mysuru 0.89 m, Kalaburagi 0.53 m, Mangaluru 0.49 m, Belagavi 0.49 m, Davanagere 0.43 m, Ballari 0.41 m | Pop |
| Kerala | Thiruvananthapuram, Ernakulam, Kozhikode, Kollam, Thrissur, Kottayam | Thiruvananthapuram 0.74 m, Kochi 0.60 m, Kozhikode 0.43 m, Kollam 0.35 m, Thrissur 0.32 m; Kottayam medical-college hub | Pop; Kottayam GK |
| Madhya Pradesh | Bhopal, Indore, Jabalpur, Gwalior, Ujjain, Rewa, Sagar | Capital and AIIMS Bhopal; Indore, Jabalpur and Gwalior are the largest cities; Rewa and Sagar medical colleges | GK (no MP city figures in the notes) |
| Maharashtra | Mumbai City, Mumbai Suburban, Thane, Pune, Nagpur, Nashik, Chhatrapati Sambhajinagar, Palghar | Mumbai 12.4 m, Pune 3.12 m (+ Pimpri-Chinchwad 1.73 m), Nagpur 2.41 m (AIIMS Nagpur), Thane 1.84 m with Kalyan-Dombivli 1.25 m and Navi Mumbai 1.12 m, Nashik 1.49 m, Vasai-Virar 1.22 m, Chh. Sambhajinagar 1.18 m | Pop; AIIMS and district placement GK |
| Manipur | Imphal West, Imphal East, Thoubal, Churachandpur | Imphal; RIMS (1,074 beds); JNIMS | RIMS cited ([MoHFW](https://main.mohfw.gov.in/sites/default/files/22Chapter.pdf)); JNIMS and placement GK |
| Meghalaya | East Khasi Hills, Ri-Bhoi, West Garo Hills, West Jaintia Hills | Shillong and NEIGRIHMS (531 beds); Umroi airport; Tura; Jowai | Cited ([NEIGRIHMS](https://neigrihms.gov.in/ataglance.html)); Ri-Bhoi placement GK |
| Mizoram | Aizawl, Lunglei, Mamit, Kolasib | Aizawl; Zoram Medical College, Falkawn; Lengpui airport (in Mamit) | Cited ([CollegeDekho](https://www.collegedekho.com/articles/top-government-medical-colleges-in-north-east-india/)) |
| Nagaland | Kohima, Dimapur, Chumoukedima, Mokokchung | Kohima and Naga Hospital Authority; Dimapur airport and CIHSR | Cited ([Eastern Mirror](https://easternmirrornagaland.com/naga-hospital-to-act-as-medical-college-till-nimsr-is-operational)); CIHSR's district GK |
| Odisha | Khordha, Cuttack, Ganjam, Sundargarh, Puri, Sambalpur | Bhubaneswar 0.84 m (AIIMS), Cuttack 0.61 m (SCB), Berhampur 0.36 m, Rourkela 0.27 m (Ispat General Hospital, Sector 19), Puri 0.20 m, Sambalpur 0.18 m | Pop; IGH cited; AIIMS/SCB GK |
| Punjab | Sahibzada Ajit Singh Nagar, Ludhiana, Amritsar, Jalandhar, Patiala, Bathinda | Mohali beside Chandigarh/PGIMER (Fortis Phase VIII, Max Phase 6); Ludhiana, Amritsar, Jalandhar, Patiala; AIIMS Bathinda | Mohali hospitals cited; rest GK |
| Rajasthan | Jaipur, Jodhpur, Kota, Bikaner, Udaipur, Ajmer, Alwar, Khairthal-Tijara | Capital (SMS); AIIMS Jodhpur; Kota, Bikaner, Udaipur, Ajmer; Alwar; Bhiwadi NCR industrial belt (now in Khairthal-Tijara, per the proposed HQ move) | Bhiwadi placement cited ([Patrika](https://www.patrika.com/alwar-news/khairthal-tijara-district-will-be-renamed-district-headquarters-will-also-be-new-cm-bhajanlal-gave-instructions-19847103)); rest GK |
| Sikkim | Gangtok, Pakyong, Namchi | Gangtok; Central Referral Hospital/SMIMS, STNM; Pakyong airport | CRH and airport cited; STNM unverified |
| Tamil Nadu | Chennai, Coimbatore, Madurai, Tiruchirappalli, Salem, Tirunelveli, Tiruppur, Vellore | Chennai 4.6–6.7 m (sources conflict), Coimbatore 1.05 m, Madurai 1.02 m (AIIMS Madurai), Tiruchirappalli 0.85 m, Salem 0.83 m, Tirunelveli 0.47 m, Tiruppur 0.44 m; CMC Vellore | Pop; AIIMS/CMC GK |
| Telangana | Hyderabad, Ranga Reddy, Medchal-Malkajgiri, Hanumakonda, Warangal, Nizamabad, Karimnagar, Yadadri Bhuvanagiri | Hyderabad 6.7–7.0 m (with its two suburban districts), Warangal 0.62 m (split across Hanumakonda/Warangal), Nizamabad 0.31 m, Karimnagar 0.26 m; AIIMS Bibinagar | Pop; suburban split and AIIMS GK |
| Tripura | West Tripura, Gomati, North Tripura | Agartala; Agartala Government Medical College; Agartala airport | AGMC and airport cited; others GK |
| Uttar Pradesh (live) | Lucknow, Gautam Buddh Nagar, Ghaziabad, Kanpur Nagar, Varanasi, Prayagraj, Gorakhpur, Agra | KGMU/SGPGIMS/RML; Noida and Ghaziabad override pages; GSVM; IMS-BHU; SRN; AIIMS Gorakhpur/BRD; S.N. Medical College | File |
| Uttarakhand | Dehradun, Haridwar, Nainital, Udham Singh Nagar | Capital; AIIMS Rishikesh (file hub); Haldwani; Rudrapur | File; Rishikesh's district GK |
| West Bengal | Kolkata, Howrah, North 24 Parganas, South 24 Parganas, Paschim Bardhaman, Darjeeling, Nadia, Purba Bardhaman | Kolkata 4.50 m, Howrah 1.08 m, Durgapur 0.57 m and Asansol 0.56 m, Siliguri 0.51 m, Bardhaman 0.31 m; Salt Lake/New Town (AMRI, Tata Medical Center); AIIMS Kalyani | Pop; district placement of Siliguri, Salt Lake and Kalyani GK |
| Andaman & Nicobar | South Andaman | Sri Vijaya Puram, the only city (108,058) | Pop |
| Chandigarh | Chandigarh (single district: build sector pages instead) | PGIMER Sector 12, GMCH Sector 32, GMSH Sector 16 | Cited ([Maps of India](https://www.mapsofindia.com/chandigarh/hospitals-in-chandigarh.html)) |
| DNH & DD | Dadra and Nagar Haveli, Daman | Silvassa (largest city), Daman (capital) | Cited ([Wikipedia](https://en.wikipedia.org/wiki/Dadra_and_Nagar_Haveli_and_Daman_and_Diu)) |
| Delhi | New Delhi, South West Delhi, North West Delhi, South Delhi, West Delhi, East Delhi, Central Delhi | Capital; AIIMS/Safdarjung (file hub); Dwarka hospitals; Rohini's Ambedkar Hospital and RGCI | File; [DM South-West](https://dmsouthwest.delhi.gov.in/public-utility-category/hospitals/page/2); [DM North-West](https://dmnorthwest.delhi.gov.in/health/) |
| Jammu & Kashmir | Srinagar, Jammu, Samba, Pulwama, Anantnag, Baramulla | Twin capitals; SKIMS/SMHS, GMC Jammu; AIIMS Vijaypur (Samba) and Awantipora (Pulwama) | GK |
| Ladakh | Leh, Kargil | Capital and main hospitals; the six new districts' offices may still be standing up ([RNA Media](https://www.rnamedia.in/latest-news/ladakh-notifies-sankoo-as-eighth-district-adds-five-tehsils-and-separate-hill-council/24531)) | GK |
| Lakshadweep | Lakshadweep (single district: hub page only) | Kavaratti | — |
| Puducherry | Puducherry, Karaikal | Ozhukarai 0.30 m and Puducherry 0.24 m; JIPMER | Pop; Ozhukarai's district and JIPMER GK |

A few states fall below the requested three-to-eight range, and that is deliberate:
- **Goa, DNH & DD, Puducherry, Ladakh:** they lack a third district with a city or hub.
- **Chandigarh and Lakshadweep:** `plan.php` already skips single-district pages.

In the North-East, the referral hospitals cited in the research cluster in a few cities: Guwahati, NEIGRIHMS Shillong and RIMS Imphal. That makes inter-state transfer pages ("Agartala to Guwahati", "Kohima to Guwahati") likely more valuable than deep district coverage there. This is an inference, not measured demand.

## Sector cities: Noida and Gurugram are ready, most others are not

Every sector range below comes from secondary sources: real-estate portals, directories and Wikipedia. **No official master plan was opened** (Noida Authority 2031, GMDA/DTCP, HSVP, GMADA, CIDCO or DDA).

The research found **no competitor sector-level ambulance pages**. A search for "ambulance service in sector 62 noida" returned only city-level pages:
- Apollo, emergency number 1066 ([Apollo](https://www.apollohospitals.com/corporate/emergency/ambulance-services-in-noida/))
- Medanta, number 1068, claiming a five-minute arrival inside Noida ([Medanta](https://www.medanta.org/noida-ambulance-services))

Directories do already rank sector-plus-hospital pages:
- Housing.com runs "hospitals in Sector X" pages for Noida, Dwarka, Faridabad and Gandhinagar sectors ([example: Noida Sector 110](https://housing.com/landmarks/sector-110-noida-overview/hospitals-ES2P2piow49vkg31vgof)).
- Bajaj Finserv Health lists 42 hospitals in Sector 4, Bokaro ([Bajaj Finserv Health](https://www.bajajfinservhealth.in/hospitals/bokaro/hospitals-in-sector-4)).

So the page pattern is proven. Ambulance intent at sector level looks uncontested, but that rests on a single SERP check, and no keyword volumes were available.

### Noida: 88 residential sectors to build, 19 numbers to skip

Noida's sector numbers run 1–168, but **Sectors 13, 103, 109, 111 and 114 do not exist**, and the master plan counts 163 sectors ([Noida Business Guide](https://www.noidabusinessguide.com/?p=11794)). About 88 sectors are residential, covering 37% of the land ([FindEasy](https://www.findeasy.in/noida-sectors/)).

The source puts some sectors in more than one class without explanation. For example, 62 is both residential and institutional, and 104, 150 and 151 are both residential and green. The table resolves those overlaps in favour of building the page.

| Class (per source) | Sector numbers | Page decision |
|---|---|---|
| Residential (88) | 11, 12, 14, 15, 15A, 17, 19, 20, 21, 22, 23, 25, 26, 27, 28, 29, 30, 31, 33, 34, 35, 36, 37, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 55, 56, 61, 62, 66, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 82, 92, 93, 99, 100, 104, 105, 107, 108, 110, 112, 113, 115, 116, 117, 118, 119, 120, 121, 122, 128, 130, 131, 133, 134, 135, 137, 141, 142, 143, 150, 151, 158, 162, 168 | **Build.** Tier 1: 12, 15, 19, 27, 44, 50, 62, 76, 77, 78, 128, 137, 150 |
| Commercial | 16, 18, 25A, 32, 94, 102, 124, 144 | **Build** (footfall); 16 and 18 are tier 1 |
| Institutional | 1, 16A, 24, 62, 94A, 125, 126, 127, 132, 136, 142, 153 | Build where a hospital sits (24, 62, 132); others tier 2 |
| Industrial | 1–11, 57, 58, 59, 60, 63, 64, 65, 67, 68, 80, 81, 83, 84, 85, 87, 88, 89, 90, 138, 139, 140 | Optional workplace-injury pages. 5, 58, 63, 68, 80, 85 and 87 contain village abadi, so they have residents |
| Unclassified, with village abadi | 86, 149, 154, 159, 163 | Verify; likely build |
| Unclassified, no data | 54, 69, 91, 96, 97, 98, 106, 123, 129, 148, 160, 161 | Verify against Master Plan 2031 before building |
| SEZ | 145, 146, 147, 155, 156, 157, 164, 165, 166 | **Skip** (145 and 165 contain abadi; verify) |
| Recreational/green only | 21A, 33A, 38, 38A, 95, 101, 152, 167 | **Skip** (167 contains abadi; verify) |
| Do not exist | 13, 103, 109, 111, 114 | **Never create** |

Two Noida-area projects should get no sector pages yet:
- **New Noida (DNGIR):** a separate future city of 114 planned sectors across 80 villages, not yet built ([Indian Masterminds](https://indianmasterminds.com/news/new-noida-city-plan-114-sectors-80-villages-254335/)).
- **YEIDA:** residential plot schemes in Sectors 16, 18, 20 and 22D ([Housing.com](https://housing.com/in/buy/resale/page/19457571-residential-plot-in-yeida-for-rs-16000000)). One headline says "3 sectors", which contradicts the four named in the text. No occupancy data was found.

### Greater Noida names its sectors, and Greater Noida West collides with Noida's numbers

**Greater Noida** uses Greek-letter sectors: Alpha, Beta, Gamma, Delta, Mu, Xi, Omicron, Tau and Omega. It also has Knowledge Park, Techzone, Ecotech and Site V ([Wikipedia](https://en.wikipedia.org/wiki/Greater_Noida)). The hospital addresses give the first anchors:

| Sector | Hospitals |
|---|---|
| Knowledge Park III | Sharda, ITS/Surya |
| Omega-I | Yatharth |
| Beta I | JR Hospital |
| Delta II | Sharma Medicare |
| Gamma 1 | Chauhan Sanjeevani |

Source: [Noida Business Guide](https://www.noidabusinessguide.com/?p=4846). GIMS has only a PIN code (201310) and no sector. Fortis Greater Noida launched a 24×7 ambulance line (900 900 1050) in November 2025, a direct local competitor ([Fortis](https://www.fortishealthcare.com/media-centre/press-release/fortis-hospital-greater-noida-launches-advanced-ambulance-services)).

**Greater Noida West (Noida Extension)** uses numbered sectors 1, 2, 3, 4, 10, 12, 16B and 16C, plus Techzone 4 and Knowledge Park 5 ([Wikipedia](https://en.wikipedia.org/wiki/Greater_Noida)). Gaur City 1 is in 16C ([Square Yards](https://www.squareyards.com/tech-zone-4-greater-noida-in-greater-noida-overview-343)). These numbers overlap with Noida's own Sectors 1–4, 10 and 12, so URLs must sit under a separate city path (for example, `/greater-noida-west/sector-1/`). Titles should carry both "Greater Noida West" and "Noida Extension", the two names people search.

Ecotech and Site V were not classified in any source, so verify them before building pages.

### Gurugram's 115 sectors split into an HSVP core and developer belts

The Gurgaon-Manesar Final Development Plan 2031 (notified 15 Nov 2012) has **115 sectors**. A secondary source says HSVP built Sectors 1–57 directly and left later sectors mostly to licensed developers ([1acre.in](https://1acre.in/map-layers/delhi/gurugram-masterplan)). Haryana is acquiring about 1,150 acres to finish sector roads that developers never completed in the **58–115 belt** ([Swarajya](https://swarajyamag.com/news-brief/haryana-plans-acquisition-of-1150-acres-to-build-missing-sector-roads-across-gurugram-report)), so parts of the newer belt are still incomplete.

Sources name these belts:

| Belt | Sectors | Source |
|---|---|---|
| Sohna Road | 47, 48, 49 | [Sobha](https://www.sobha.com/blog/best-areas-buy-flats-gurgaon-prices/) |
| Southern Peripheral Road | 68, 70, 70A, 71, 72, 75, 76, 79 | [Sobha](https://www.sobha.com/blog/best-areas-buy-flats-gurgaon-prices/) |
| Dwarka Expressway | 99–113, including 99A and 102A | [Sobha](https://www.sobha.com/blog/best-areas-buy-flats-gurgaon-prices/) |
| New Gurgaon | 76–95 (+95A), or also 102–113, or only 81–95 (definitions conflict) | [Wikipedia](https://en.wikipedia.org/wiki/New_Gurgaon) |
| Central business district (planned) | 29 | [Tribune](https://www.tribuneindia.com/news/haryana/hsvp-to-develop-gurugrams-sector-29-as-central-biz-district-599322/amp) |

The research's priority order puts the hospital sectors first (38, 43, 44, 51, 56), then:
- Sector 29
- Sohna Road and the Golf Course Extension (65–67)
- the HSVP core
- the Dwarka Expressway belt

Defer the fringe Sectors 96–98 and 114–115 until occupancy is confirmed. That they are thin is an inference, not a finding. No source identified non-existent or purely industrial Gurugram sector numbers, so that list is still a gap.

### Faridabad's best hospital anchor sits in an unfinished sector

Neharpar (Greater Faridabad) covers **Sectors 66–89**. 66–74 are industrial and 75–89 residential ([Wikiwand](https://www.wikiwand.com/en/Neharpar)). Development of the residential belt is uneven: one portal calls Sector 75 "well-developed" and another "developing" ([Square Yards](https://www.squareyards.com/sector-75-in-faridabad-overview-253); [NoBroker](https://www.nobroker.in/locality-iq/sector-75-faridabad-liqlt)).

**Amrita Hospital sits in Sector 88**, in the thin outer belt, so Sector 88 deserves a page as a hospital anchor whatever its housing occupancy ([DocIndia](https://www.docindia.org/healthblog/articles/hospitals-in-faridabad)). The other anchors are in the old city:
- Sector 21A: Asian Institute of Medical Sciences
- Sector 16: Marengo Asia (formerly QRG)
- Sector 16A: Metro Heart Institute
- Sector 8: Sarvodaya

The old core's range (roughly 1–65) was not verified. Skip Sectors 66–74 except as optional industrial-injury pages, and defer 85–89 apart from 88.

### Chandigarh, Panchkula and Mohali share a grid but not the data

**Chandigarh** runs **Sectors 1–63**:
- **Sector 13 = Manimajra**, renamed officially in 2020 ([Tribune](https://tribuneindia.com/news/chandigarh/its-official-mani-majra-is-sector-13-39042)).
- Peripheral "West" sectors: **12 West** (Sarangpur), **14 West** (Dhanas), **39 West** (Maloya, Dadu Majra) and **56 West** (Pocket 8). Eight areas were notified in total ([Daily Pioneer](https://www.dailypioneer.com/2020/state-editions/manimajra-named-sector-13--new-names--of-eight-areas-notified.html)).
- Sector 63 appears in a 2026 electoral roll ([ECI](https://voters.eci.gov.in/eroll/asd/2026/u02/1/uncollectable_elector_report_ac1_part575_ENG.pdf)).

The anchors are **PGIMER (Sector 12), GMCH (Sector 32) and GMSH (Sector 16)** ([Maps of India](https://www.mapsofindia.com/chandigarh/hospitals-in-chandigarh.html)). Chandigarh is a single district, so its sector pages are the only way below the hub page. Build all of 1–63 plus the West sectors.

Wikipedia says Sectors 48, 51, 52, 54, 56, 61 and 63 are shared with Mohali ([Wikipedia: Mohali](https://en.wikipedia.org/wiki/Mohali)). Verify that before writing copy, to avoid saying a sector is in the wrong city.

**Panchkula** has Sector 12 and 12-A but no Sector 13 ([Daily Pioneer](https://dailypioneer.com/2019/state-editions/soon--chandigarh-will-have-its-missing----sector-13---.html)). Nothing else was confirmed, including the Civil Hospital's sector. Hold Panchkula sector pages until an HSVP list is obtained.

**Mohali** names its first 11 sectors as **Phases 1–11** and has a master plan of up to 128 sectors ([Wikipedia](https://en.wikipedia.org/wiki/Mohali)):
- **Build first:** Phases 1–11, IT City (Sectors 82, 82A, 83A) and Aerocity.
- **Next:** the planned municipal expansion into Sectors 81–95 and 57 ([Tribune](https://www.tribuneindia.com/news/chandigarh/mohali-mc-limits-set-for-expansion)).
- **Skip:** the industrial Sectors 73–74 and Sectors 105, 106, 108, 109 and 110, which are still under land acquisition ([GMADA](https://gmada.gov.in/en/taxonomy/term/2?page=9)).
- **Anchors:** Fortis (Sector 62, Phase VIII) and Max (Phase 6) ([Turtlemint](https://www.turtlemint.com/health-insurance/hdfc-ergo/network-hospitals/mohali/)).

### Dwarka and Rohini: DDA sub-cities with disputed hospital addresses

**Dwarka** has **Sectors 1–29** and about 1.1–1.2 million residents, mostly in cooperative group housing ([Wikipedia](https://en.wikipedia.org/wiki/Dwarka,_Delhi)). The hospital anchors are:
- Sector 6: Manipal ([Housing.com](https://housing.com/news/manipal-hospital-dwarka))
- Sector 3: Aakash Healthcare, though one guide says Sector 10 ([Practo](https://www.practo.com/Delhi/hospital/aakash-health-care-dwarka-sector-3))
- Sector 18A: Venkateshwar ([Housing.com](https://housing.com/news/facts-about-venkateshwar-hospital-delhi))
- Sector 9: Indira Gandhi Hospital, Delhi Govt ([DM South-West](https://dmsouthwest.delhi.gov.in/public-utility-category/hospitals/page/2))

Build all residential sectors under the live `/ambulance/delhi/dwarka/` page. Treat three sectors as low priority because they are not residential:
- Sector 20: planned park
- Sector 24: planned golf course and diplomatic enclave
- Sector 25: Yashobhoomi convention centre

**Rohini** is a DDA sub-city of about 860,000 people over 3,015 ha. Its landmark sectors are 3, 5, 6, 10, 14, 16 and 25 ([Wikipedia](https://en.wikipedia.org/wiki/Rohini,_Delhi)). The total sector count was **not confirmed**: the researcher believes about 38, unverified.

| Sector | Hospital | Address conflict |
|---|---|---|
| 6 | Dr Baba Saheb Ambedkar Hospital (about 500 beds) | None |
| 5 | Rajiv Gandhi Cancer Institute (D-18) | None |
| 3 | Jaipur Golden Hospital | A Delhi Health list says Sector 2 |
| 14 Extension or 19 | Saroj | Listings conflict between Sector 14 Extension (Saroj Hospital) and Sector 19 (Saroj Medical Institute) |

Sources: [DM North-West](https://dmnorthwest.delhi.gov.in/health/); [Dwello](https://dwello.in/locations/rohini-delhi-overview/hospitals); [Delhi Health list](https://health.delhi.gov.in/sites/default/files/Health/circulars-orders/list50bed.pdf). Start with Sectors 3, 5, 6, 7, 11 and 24. Hold the rest until the sector list is confirmed.

### Navi Mumbai repeats sector numbers in every node

Navi Mumbai is built from **nodes**, and every node has its own numbered sectors ([Wikipedia](https://en.wikipedia.org/wiki/Navi_Mumbai)). "Sector 10" exists many times over, so the page key must be node + sector, and node pages should come first.

The nodes, by civic body:
- **NMMC (handed seven nodes):** CBD Belapur, Vashi, Nerul, Kopar Khairane, Ghansoli, Sanpada and Airoli ([NMMC](https://www.nmmc.gov.in/history)).
- **Also in the NMMC area:** Digha, Juinagar, Rabale, Seawoods-Darave and Turbhe.
- **Panvel Municipal Corporation area:** Kharghar, Kamothe, Kalamboli, Mansarovar, New Panvel, Ulwe, Bamandongri and Dronagiri.

Sources disagree on whether there are 13, 14 or 19 nodes.

Only a few sector numbers are confirmed:
- **Vashi:** Sectors 10A and 31
- **CBD Belapur:** Sector 23
- **Kharghar:** Sectors 11, 13 and 21; 23–25 (Central Park); 34–37
- **Ulwe:** Sector 13
- **Seawoods:** Sector 58 is the Flamingo Refuge; skip it

Sources: [Free Press Journal](https://www.freepressjournal.in/mumbai/navi-mumbai-plots-for-schools-junior-colleges-on-offer-in-vashi-ulwe-and-dronagiri); [DNA](https://www.dnaindia.com/mumbai/report-10-cidco-plots-to-rake-in-rs1000-crore-1630447/amp); [Wikipedia: Kharghar](https://en.wikipedia.org/wiki/Kharghar).

Hospital anchors:
- **Apollo:** Plot 13, Parsik Hill Road, **Sector 23, CBD Belapur** (official address) ([Apollo](https://www.apollohospitals.com/hospitals/apollo-hospitals-mumbai)).
- **Fortis Hiranandani:** **Sector 10A, Vashi** (directory) ([Bajaj Finserv Health](https://bajajfinservhealth.in/hospitals/navi-mumbai)).
- **DY Patil, Nerul:** one blog says Sector 7, not 5 ([NaviMumbai.com](https://navimumbai.com/best-hospitals-navi-mumbai-2026/)).
- **No sector given:** Kokilaben (Kopar Khairane), UMC and Terna (Nerul), MGM (Kalamboli), and the NMMC hospitals in Vashi and Airoli.

### Steel towns, Gandhinagar, Nava Raipur and Kolkata

The steel townships, Gandhinagar and Kolkata's Salt Lake each have one confirmed hospital anchor and little else:
- **Bokaro Steel City:** Sectors 1–12, with **Sector 4** as the City Centre. This rests on a single Wikipedia-derived page ([Sector 4 (Bokaro)](https://en.wikipedia-on-ipfs.org/wiki/Sector_4_(Bokaro))). Bokaro General Hospital is in Sector 4 ([bokaro.nic.in](https://bokaro.nic.in/public-utilities/)).
- **Bhilai:** JLN Hospital & Research Centre, the "Sector 9 Hospital", has about 970 beds per a directory ([Public Services Map](https://www.publicservicesmap.in/hospitals/centre/jawahar-lal-nehru-hospital-and-research-centre-durg-chhattisgarh-hosp22g103160)). The sector range is unknown.
- **Rourkela:** Ispat General Hospital (IPGI&SSH) is in **Sector 19**, with an Apollo-run 290-bed super-speciality wing ([Wikipedia](https://en.wikipedia.org/wiki/Ispat_Post_Graduate_Institute_and_Super_Specialty_Hospital)). The range is unknown, and reported bed counts conflict (300, 600 or 715).
- **Gandhinagar:** the 650-bed GMERS Civil Hospital has been in **Sector 12** since 1972 ([GMERS](https://www.gmersmchgandhinagar.com/GMERS-Gandhinagar-CitizenCharter)). Lilavati opened in GIFT City in April 2026 as phase one of a 375-bed hospital ([DeshGujarat](https://deshgujarat.com/2026/04/21/lilavati-hospital-begins-operations-in-gift-city/)). GIFT City is a named area, not a sector. The researcher believes the sectors run 1–30, but this was not confirmed.
- **Salt Lake (Bidhannagar):** Sectors I–V. AMRI is at KB-23/JC Block, **Sector III** ([Housing.com](https://housing.com/news/amri-hospital-salt-lake-kolkata)).
- **New Town:** addresses use road codes, not sectors. Tata Medical Center is at "14 MAR (E-W), New Town" ([TMC](https://tmckolkata.com/in/contact/)). Its Action Areas were not sourced.

For these towns, build only the anchor sectors (Bokaro 4, Bhilai 9, Rourkela 19, Gandhinagar 12, Salt Lake III and V) until a full range is obtained.

**Nava Raipur (Atal Nagar)** has its administrative Capitol Complex in **Sector 19**. The smart-city area covers Sector 17 and parts of 19–21 ([Wikipedia](https://en.wikipedia.org/wiki/Nava_Raipur_Atal_Nagar_Vikas_Pradhikaran)). Only "five complete sectors" are residential, and they are not named ([Housing.com](https://housing.com/news/atal-nagar-vikas-pradhikaran-anvp)). No hospital was found by sector, so Nava Raipur should get one city page and no sector pages.

### Sector-to-hospital map with conflicts flagged

| City | Sector | Hospital | Conflict / confidence |
|---|---|---|---|
| Noida | 62 | Fortis, B-22 | A Bajaj Finserv page titled "Fortis Hospital Sector 62" shows a Surajpur address ([link](https://bajajfinservhealth.in/hospitals/gautam-budha-nagar/fortis-hospital-limited-sector-62/contact)) |
| Noida | 19 | Max (A-364); Indo Gulf | Directory |
| Noida | 26 | Apollo (E-2); ICARE Eye (E3A) | Directory |
| Noida | 27 | Kailash Hospital & Heart Institute (H-33); Vinayak | Directory |
| Noida | 71 | Kailash (NH-1) | Directory |
| Noida | 128 | Jaypee (Wish Town); Sai Ambulance Service (private operator) | Directory; [IndiaMART](https://m.indiamart.com/saiambulanceservices) |
| Noida | 12 / 11 | Metro Hospital & Heart Institute (X-1, Sector 12); Metro Multispeciality (L-94, Sector 11) | Sector 11 entry from a search summary only; possibly the same group |
| Noida | 30 | District Hospital (Dr Bhimrao Ambedkar); Child PGI | Directory |
| Noida | 24 | ESIC Model Hospital (A-3) | Directory |
| Noida | 110 | Yatharth | Directory |
| Noida | 33, 34, 35, 39, 41, 50, 70, 119, 132 | Prakash; Manas; Sumitra and Surbhi; district facility; Prayag; Neo (D-170A); SRS; Tripathi; J S Hospital | Directory ([Noida Business Guide](https://www.noidabusinessguide.com/?p=4846)) |
| Greater Noida | Omega-I | Yatharth | The source repeats the same address for "Yatharth Greater Noida West", which looks like an error |
| Gurugram | 38 | Medanta – The Medicity | [Housing.com](https://housing.com:443/landmarks/sector-47-gurgaon-overview/hospitals-ES2P11nw9gv6abt2p9j8) |
| Gurugram | 44 | Fortis Memorial Research Institute | myUpchar gives a Sector 24/DLF Phase III address, probably a different or outdated listing |
| Gurugram | 51 | Artemis | [Policybazaar](https://www.policybazaar.com/hospitals/gurgaon/) |
| Gurugram | 43 / 56 | Paras (C-1 Sushant Lok I); Max (B Block Sushant Lok 1); another Max facility in 56 | Two Max addresses, possibly two facilities ([We Are Gurgaon](https://wearegurgaon.com/the-best-hospitals-gurgaon/)) |
| Faridabad | 88 / 21A / 16 / 16A / 8 | Amrita / Asian Institute / Marengo Asia / Metro Heart / Sarvodaya | Yatharth Faridabad's sector not captured |
| Chandigarh | 12 / 32 / 16 | PGIMER / GMCH / GMSH | Cited |
| Mohali | 62 (Phase VIII) / Phase 6 | Fortis / Max | Fortis bed count 300 vs 348 |
| Dwarka | 6 / 3 / 18A / 9 | Manipal / Aakash / Venkateshwar / Indira Gandhi Hospital | Aakash: Sector 3 vs 10 |
| Rohini | 6 / 5 / 3 / 14 Ext | Ambedkar Hospital / RGCI / Jaipur Golden / Saroj | Jaipur Golden 3 vs 2; Saroj 14 Ext vs 19 |
| Navi Mumbai | CBD Belapur 23 / Vashi 10A / Nerul 5 or 7 | Apollo / Fortis Hiranandani / DY Patil | DY Patil 5 vs 7 |
| Bokaro / Bhilai / Rourkela | 4 / 9 / 19 | BGH / JLN / IGH (IPGI&SSH) | IGH beds 300/600/715 |
| Gandhinagar / Salt Lake | 12 / Sector III | GMERS Civil / AMRI | Cited |

## Twenty gaps remain before mass publishing

| # | What could not be verified | Effect on the site | How to close it |
|---|---|---|---|
| 1 | **No district list was checked against the Local Government Directory** (lgdirectory.gov.in is a JavaScript application that could not be fetched). Every list rests on notifications reported in news, Wikipedia and state portals | Spellings and HQs could differ from the official record | Download LGD's state-wise district CSV before each roll-out batch, as the `india.php` header already advises |
| 2 | Gazette numbers for Hansi, the Delhi 13-district notification, AP's Dec 2025 order, Goa's Kushavati, Karnataka's Bengaluru South, Assam's Sribhumi (GAD number), the Biswanath/Hojai/Tamulpur re-notifications, Nagaland's Meluri, Mizoram's Siaha and Sri Vijaya Puram | Low: the changes are confirmed; only the citation is missing | Pull from state e-gazettes if pages cite notifications |
| 3 | Delhi: HQs of all 13 districts; the 39-sub-division map; which district absorbed Shahdara; effective date ("immediate" vs 1 Jan 2026) | Delhi page copy and HQ labels | Revenue Dept GNCTD notification or DM office pages |
| 4 | Ladakh: why notifications were allowed inside the census freeze; whether the new districts' DC offices and hospitals are working; Sankoo's tehsil count (4 vs 5); Drass HQ ("Drass-Ranbirpura") | Claims about local service on new Ladakh pages | UT Ladakh Revenue Dept; LAHDC websites |
| 5 | Polavaram's HQ: Rampachodavaram (Wikipedia, The News Minute) vs Polavaram (The Hans India); the new districts' mandal lists | The HQ label in the AP entry | AP gazette or the new district portal |
| 6 | Whether "Ahilyanagar" renamed the district or only the city (Lokmat vs Deccan Herald/India TV) | Low: the file already uses Ahilyanagar | Maharashtra gazette PDF |
| 7 | Whether "Gaya Ji" applies to the district or only the city | Optional label | Bihar gazette / LGD |
| 8 | West Bengal: whether any of the five budget districts was notified between September and December 2026; Sundarbans HQ (Jaynagar per Wikipedia only) | Four possible additions | WB e-gazette; DM postings |
| 9 | HQs of unchanged districts were not re-verified: Kandhamal (Phulbani), Subarnapur (Sonepur), the HQs of Rajasthan's 2023 districts. Possible spelling variants: Mahrajganj, Shrawasti, Rae Bareli, Jalor, Chittaurgarh, Dhaulpur, Jhunjhunun | Title labels | LGD export (gap 1) |
| 10 | Rajasthan: the exact gazette date of the Dec 2024 abolition; the names of the three abolished divisions; a Scroll headline claims 12 districts were scrapped, against 9 everywhere else | None for the file (41 confirmed) | Rajasthan Revenue Dept |
| 11 | J&K's 20-district list was not re-fetched. Chandigarh was not specifically searched. Kerala has no 2026-specific source. Manipur's 2023–25 period was not researched. Other Haryana proposals (Gohana, Dabwali, Assandh) were not searched | Low: no change surfaced in any search | LGD export |
| 12 | Priority-A for north and central states (MP, Rajasthan, Punjab, HP, Uttarakhand, J&K) has no sourced city populations. Many AIIMS and medical-college placements, and every Assam hospital, rest on general knowledge | Hub claims in page copy | Census 2011 tables; each AIIMS/college's official site |
| 13 | No official sector master plan was opened for Noida, Gurugram, Faridabad, Panchkula, Mohali, Navi Mumbai or Delhi DDA | Risk of pages for sectors that do not exist or are uninhabited | Noida Master Plan 2031, DTCP/GMDA FDP 2031, HSVP, GMADA, CIDCO and DDA maps |
| 14 | Sector ranges not confirmed: Faridabad old core (1–65), Rohini (total count), Gandhinagar, Bhilai, Rourkela, Bokaro (official), Panchkula, every Navi Mumbai node, Salt Lake/New Town Action Areas, YEIDA, Greater Noida Greek-sector occupancy, and 17 unclassified Noida numbers | Which sector pages to build | Same as gap 13 |
| 15 | Hospital address conflicts: Aakash (3 vs 10), Jaipur Golden (3 vs 2), Saroj (14 Ext vs 19), DY Patil Nerul (5 vs 7), Fortis Gurugram (44 vs 24), Fortis Noida (62 vs a Surajpur directory listing), Yatharth GNW, Metro Noida (11 vs 12), Max Gurugram (43 vs 56), bed counts | Wrong "nearest hospital" copy would undermine trust | Check each hospital's own website before publishing |
| 16 | Not researched at all: Sonipat/Kundli, Karnal, Panipat, Rohtak, Hisar, Rewari, Dharuhera, Sohna, Bhiwadi, New Chandigarh/Zirakpur and Jewar airport sectors. Hospitals in Panchkula, Kharghar, Ulwe, YEIDA, Nava Raipur and New Town | Gaps in the Haryana (live) sector roll-out | A second research pass |
| 17 | **No keyword volumes or CPC.** The SE Ranking API credits are exhausted. About 280 prepared "sector X {city}" keywords are untested | Priority tiers are reasoned, not measured | Top up SE Ranking and re-run `getKeywordsMetrics` for India |
| 18 | The claim that competitors lack sector-level ambulance pages rests on one SERP check (Sector 62 Noida); no competitor sitemaps were crawled | Opportunity size | Crawl the sitemaps of the main ambulance aggregators |
| 19 | Census 2011 city populations are 15 years old; Chennai (4.6 m vs 6.7 m) and Hyderabad figures conflict between sources | Priority ordering inside states | Census 2027 results (after 2027) |
| 20 | NE airports: sources say 15, 16 or 17 are operational, and Tezu, Ziro and Rupsi have patchy scheduled service | Airport lines in NE page copy | Check current AAI schedules |

## Conclusion

The census freeze turns district data, normally a moving target, into a fixed one for the next 16 weeks. That makes now the cheapest moment to settle it: about a dozen lines of `india.php`, of which only Hansi touches a live page.

The work that matters next is a dated watch list, re-checked in April 2027. It has sixteen named front-runners:
- West Bengal's four budget districts
- Kalyan Singh Nagar
- Pichhore
- Chikkodi and Gokak
- Anandpur Sahib
- Huzurabad and Manthani
- the five Himachal candidates

It also covers one rename (Bhartrihari Nagar). Any of these could arrive in a single post-freeze burst, just as December 2025 brought four states' worth of changes in ten days.

The code itself suggests a quieter fix. The HQ field already works as a former-name and big-city alias (Aurangabad, Port Blair, Bhubaneswar, Noida). A separate `alias` value would let the file be both administratively accurate and search-complete, instead of trading one against the other on each renamed town.

On sectors, the most useful pages and the weakest data are the same thing. Hospital-anchor sectors make the best pages, and they are exactly where the address conflicts cluster. So the first sector batch (Noida, Gurugram, Chandigarh, Dwarka and Faridabad's anchors) should be checked against each hospital's own website, not directories, before it goes live. The remaining cities should wait for the official master-plan sector lists.
