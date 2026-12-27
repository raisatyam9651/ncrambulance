<?php
// Sector 30, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '30';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 30, Noida - 7317564794
meta: Ambulance in Sector 30, Noida for Child PGI: newborn, child and neonatal transfers plus home pickups. Know before you go. Call +91 7317564794.
h1: Child and newborn ambulance, Sector 30, Noida
eyebrow: Child PGI sector
hero: list
lead: Sector 30 is where families from across western UP bring sick children. Child PGI is a government children's hospital on the edge of the sector.
## Bringing a child to Child PGI {steps}
- Call the hospital before you travel, especially at night. Government children's beds fill up, and a referral with a named doctor helps.
- Bring the birth and vaccination record, the referral letter and all test reports.
- One parent should travel with the child. A familiar person keeps a child calmer than any medicine.
- Say the child's age and weight on the call. Masks, cuffs and doses all depend on it.
## Newborns need a different vehicle
A baby who was born early, is underweight or needs help breathing should travel in a neonatal ambulance with a warmed incubator and trained staff. Holding a sick newborn in a blanket in a normal ambulance is not a safe substitute. Say "newborn" in your first sentence so the right unit is searched from the start.
## Adults in Sector 30 {hosp-table}
Child PGI does not admit adults. Kailash is {kailash27} away and Apollo {apollo}. The government hospital for adults is now in Sector 39.
## Blocks and school pickups {map}
Delhi Public School, the C Block park and D Block Market are the usual landmarks. School staff should name the gate and keep the parent on the line.
## Parents ask {faq}
### Can you take a baby from a nursing home to Child PGI?
Yes, after Child PGI or another hospital confirms a neonatal bed. The nursing home's paediatrician should speak to the receiving team directly.
### My child has a fever and a fit. Should I wait for a children's hospital?
No. Go to the closest emergency first. A child can be moved to a specialist hospital once stable.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
