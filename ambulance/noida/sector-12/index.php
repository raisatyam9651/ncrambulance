<?php
// Sector 12, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '12';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 12, Noida - 7317564794
meta: Ambulance in Sector 12, Noida near Metro Hospital & Heart Institute. Help with cardiac transfers, home pickups and discharges. Call +91 7317564794.
h1: Ambulance in Sector 12, Noida near Metro Hospital
eyebrow: Cardiac hospital in the sector
hero: map
lead: Metro Hospital & Heart Institute is in X Block. Its multispeciality wing is next door in Sector 11, with a separate entrance, so check which building your doctor means.
## X-1 or L-94?
The heart institute is at X-1, Sector 12. The multispeciality hospital is at L-94, Sector 11. They are neighbours, but a patient taken to the wrong entrance has to be moved again. The appointment card or admission slip shows the right one.
## Chest pain at home in Sector 12 {panel}
Call 112 or 108 straight away and tell them it is chest pain. Let the patient sit up and rest. Do not let them walk down to a car or drive.
> A heart attack is treated by opening the artery, and minutes matter. Ask the hospital on the phone whether its cath lab is available now.
## Nearest hospitals after Metro {hosp-cards}
## Homes and small nursing homes
Sector 12 is a dense, older residential sector with narrow inner roads. Give the block letter, for example "Y Block near City Hospital", and send someone to the corner with a phone. Parked cars often mean the last few metres are done on foot with the stretcher.
## Sector 12 questions {faq}
### Can you bring a cardiac patient from Sector 12 to a Delhi hospital?
Yes, in a cardiac or ICU ambulance if the treating doctor agrees. AIIMS is about {aiims} by road.
### Which metro station is nearest?
None is within walking distance. The closest are close to three kilometres away, so do not use a station as the meeting point.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
