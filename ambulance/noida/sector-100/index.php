<?php
// Sector 100, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '100';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 100, Noida - 7317564794
meta: Ambulance in Sector 100, Noida for Lotus Boulevard and nearby societies. Yatharth, Max or Medanta: which is nearer. Call +91 7317564794.
h1: Ambulance in Sector 100, Noida
eyebrow: Lotus Boulevard and Vishwakarma Road
hero: list
lead: From Sector 100 the hospitals to the south are nearer than the ones in old Noida. Yatharth is {yatharth} by road and Medanta {medanta}.
## Head south first
People who have lived in Noida for years often name Kailash or Apollo out of habit. From here both are a longer trip than Yatharth, Max or Medanta. In an emergency choose from the top of this list. For a planned visit, go to your own doctor wherever that is.
## The list {hosp-table}
## Lotus Boulevard pickup {steps}
- It is a very large society, so begin with the tower number.
- Say which gate faces your tower. Drivers use the map pin, and the pin usually shows the main gate.
- Ask the guard room to announce the ambulance to the tower lobby.
- If the patient can sit in a wheelchair, bring them to the lobby to save a lift trip.
## Allergy and insect stings {panel}
Swelling of the lips or tongue, noisy breathing or a sudden rash with dizziness after food, medicine or a sting is an emergency. Use an adrenaline pen if one was prescribed. Lay the person flat with legs raised, unless breathing is easier when sitting.
## Around Sector 100 {map}
Sectors 104, 105 and 107 are next door. No metro station is within easy walking distance.
## Sector 100 FAQs {faq}
### Is the ambulance fare fixed by distance?
Not only by distance. Vehicle type, crew, oxygen, floor and waiting time count too. You get the fare on the call before dispatch.
### Can you move a patient from a rehab centre back home?
Yes. Tell us how the patient is moved now: walking, wheelchair, hoist or stretcher.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
