<?php
// Sector 24, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '24';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 24, Noida - 7317564794
meta: Ambulance for ESIC Model Hospital, Sector 24, Noida: admissions, referrals and discharge for insured workers. Call +91 7317564794.
h1: Ambulance for ESIC Hospital, Sector 24, Noida
eyebrow: ESIC Model Hospital, Tulsi Marg
hero: wide
lead: The ESIC Model Hospital at A-3, Sector 24 serves insured workers from factories across the district. Here is how a trip to it or from it usually goes.
## Before you leave for ESIC {steps}
- Keep the insured person's ESI number and Aadhaar ready. A family member needs the insured person's details too.
- For a work injury, ask the supervisor for a short written note of what happened and when.
- Go to the emergency entrance, not the OPD counter, if it cannot wait.
- Ask at the start if the hospital can treat this problem or will refer it.
## If ESIC refers you to another hospital
ESIC sends some patients to empanelled private hospitals. The referral letter must name the hospital, or the bill may land on you. Ask the hospital if it is providing the ambulance before you book one yourself.
> Do not leave without the stamped referral. A photo on WhatsApp is not always accepted.
## Hospitals near Sector 24 {hosp-cards}
## Offices and landmarks here {map}
NTPC, HCL, Kendriya Vidyalaya, V V Giri National Labour Institute and the Sector 24 police station are all in this sector. Maharaja Agrasen Marg has a flyover, and a driver on top of it cannot turn into the sector, so mention the police station as the landmark.
## ESIC FAQs {faq}
### Can a person without ESI use this hospital?
It is meant for insured people and their families. In a life-threatening emergency go to the nearest hospital, whichever it is.
### Can you take a worker home to another state after discharge?
Yes. Tell us the town, if the patient can sit, and how many people will travel.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
