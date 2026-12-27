<?php
// Sector 35, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '35';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 35, Noida - 7317564794
meta: Ambulance in Sector 35 and Morna, Noida near City Centre metro. Local hospitals, bus terminus pickup and distances. Call +91 7317564794.
h1: Ambulance in Sector 35 and Morna, Noida
eyebrow: Morna village and City Centre side
hero: list
lead: Sector 35 has two small hospitals of its own, Sumitra and Surbhi, with a bus terminus and Morna village beside them.
## Small hospital or big hospital? {cards}
### A nearby small hospital can help with
Fever, minor injuries, dehydration, a first check of blood pressure or sugar, and stitches.
### Go straight to a larger one for
Chest pain, stroke signs, heavy bleeding, major accidents, breathing trouble and unconscious patients.
## Larger hospitals by road {hosp-bars}
The government District Hospital is {district} away, and Medanta is {medanta}.
## Morna lanes and the bus terminus
In Morna, wait at the Bharat Petroleum pump near Surbhi Hospital and guide the crew from there. At the bus terminus, take the patient to the exit side, since buses fill the bays and block other vehicles.
## Map {map}
Noida City Centre metro is about 700 metres from the middle of the sector.
## Sector 35 FAQs {faq}
### The nursing home says it cannot manage the patient. What now?
Ask it to call the next hospital and write a referral with the treatment given so far. Then book, telling us what support the patient is on.
### Is the ride to AIIMS long from here?
It is about {aiims}. Traffic decides the time, so ask for a current estimate on the call.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
