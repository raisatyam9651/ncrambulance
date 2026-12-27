<?php
// Sector 39, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '39';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 39, Noida - 7317564794
meta: Ambulance in Sector 39, Noida near the government District Combined Hospital. When to use free 108 and when to book privately. Call +91 7317564794.
h1: Ambulance in Sector 39, Noida and the District Hospital
eyebrow: Government hospital sector
hero: wide
lead: The District Combined Hospital is in this sector. Before you pay for an ambulance, check if the free 108 service can do the job.
## Free 108 or a private ambulance? {cards}
### Call 108 first
Accidents, labour pain, sudden collapse and any emergency going to the government hospital. It costs nothing.
### Book privately
A planned move, a discharge home, a trip to a private hospital, or a long journey with a doctor or ventilator.
### Call both
When life is at risk and nobody has given you an arrival time. Cancel the one that is slower.
## The Sector 30 mix-up
The district hospital used to run from Sector 30, and some maps still show it there. The building in Sector 30 is now known for Child PGI, which is only for children. For an adult going to the government hospital, tell the driver "District Hospital, Sector 39".
## What else is near {hosp-bars}
## If the hospital refers the patient elsewhere {steps}
- Take the referral slip in writing, with the reason and the time.
- Ask if the hospital is arranging a 108 ambulance for the transfer. If yes, wait for it.
- If you need a private one, tell us the exact ward and what support the patient is on.
- For AIIMS or Safdarjung, about {aiims} away, carry originals of all reports.
## See the area {map}
Noida Golf Course metro is the nearest station. Sectors 36, 40 and 43 are around it.
## Sector 39 FAQs {faq}
### Do you charge for a trip to the government hospital?
Yes, we are a private booking helpline and the operator charges a fare. 108 is free, so use it if it is available.
### Do accident cases go to the district hospital?
Take an injured person to the nearest hospital that can treat them. Police paperwork can follow later and must never delay treatment.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
