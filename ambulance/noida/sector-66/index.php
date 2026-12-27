<?php
// Sector 66, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '66';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 66, Noida - 7317564794
meta: Ambulance in Sector 66 and Mamura, Noida for tenants, PGs and families. Where to meet and which hospital is near. Call +91 7317564794.
h1: Ambulance in Sector 66 and Mamura, Noida
eyebrow: Mamura village, PGs and rented rooms
hero: list
lead: Thousands of people who work in Sectors 62 to 67 rent rooms in Mamura. Many live alone, so the person calling may be a roommate who knows very little about the patient.
## Calling for a roommate {steps}
- Look for a wallet, phone lock-screen contact or office ID.
- Check for tablets nearby and photograph the strips.
- Ask the landlord for the exact house number and the family's phone number.
- Go along. Hospitals can start emergency care without family, but someone has to give the history.
## Meet at the main road
The inner lanes of Mamura are tight and full of parked bikes. Noida Sector 59 metro station and Sector 63 Road are the clearest meeting points. Carry or walk the patient out only if there is no neck, back or leg injury.
## Hospitals near Mamura {hosp-bars}
Om Hospital and Bharat Hospital are local. They are useful for fever or a small injury. For anything severe go to Kailash, {kailash71}, or Fortis, {fortis}.
## Gas heaters and closed rooms {panel}
In winter, small rooms with an angithi or gas heater can fill with carbon monoxide. If two people in a room have a headache and feel sleepy, get out into the air first and then call. More in our guide to [carbon monoxide poisoning](/blog/carbon-monoxide-poisoning-angithi-heater).
## Mamura on the map {map}
## Sector 66 FAQs {faq}
### I cannot pay for a private hospital. What are my options?
Call 108, which is free, and ask for the District Hospital in Sector 39. If your employer pays ESI, use the ESIC hospital in Sector 24.
### Can you take a patient home to a village after treatment?
Yes. Share the village, district and the nearest town, and ask for the full fare before you agree.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
