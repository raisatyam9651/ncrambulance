<?php
// Sector 18, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '18';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 18, Noida - 7317564794
meta: Ambulance pickup in Sector 18 Noida market, malls, offices and metro station. Where to meet the crew and which hospital is nearest. Call +91 7317564794.
h1: Ambulance pickup in Sector 18 market, Noida
eyebrow: Market, malls and metro
hero: dark
lead: In a crowded market the hard part is not the distance. It is getting the stretcher to the patient. A clear meeting point saves the most time here.
## Pick a meeting point {steps}
- **Inside a mall:** tell the security desk first. In The Great India Place or Wave Mall they can clear a service lift and say which gate the ambulance should use.
- **In a shop or restaurant:** give the building name, such as Ocean Plaza, Krishna Apra Plaza or Chokhani Square, and not only the shop name.
- **On the street:** move to the edge of the market on a main road if the patient can be moved safely.
- **At the metro:** give the exit number at Noida Sector 18 station and tell the station staff.
## Hospitals around the market {hosp-table}
Three hospitals are within about {childpgi}. Child PGI treats children only, so adults should look at Kailash or Apollo first.
## If someone collapses in the market {panel}
Call 112 or 108 at once, and ask mall security whether they have a defibrillator. If the person is not breathing normally, start chest compressions and do not stop to look for a vehicle. Our first-aid guide on [sudden cardiac arrest](/blog/sudden-cardiac-arrest-home-gym-first-aid) explains the steps.
## What the map shows {map}
Sectors 27 and 28 begin right across the road. For the Atta side of the market, a pickup from Sector 27 can be simpler than one from inside Sector 18.
## Sector 18 questions {faq}
### Can an ambulance come into the market on a weekend evening?
It can, but inner lanes fill up with parked cars. We ask for a pickup on the outer road wherever the patient can be brought there safely.
### Someone felt unwell in an office here but is stable. Do we need an ICU ambulance?
Usually not. A basic ambulance with oxygen suits a stable patient. Chest pain, fainting or trouble breathing changes that, so describe the symptoms on the call.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
