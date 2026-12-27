<?php
// Sector 22, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '22';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 22, Noida - 7317564794
meta: Ambulance in Sector 22, Noida. ESIC Hospital and Metro Hospital are the two closest by road. How to choose between them. Call +91 7317564794.
h1: Ambulance in Sector 22, Noida
eyebrow: Between ESIC and Metro hospitals
hero: map
lead: ESIC Hospital is {esic} away on one side and Metro Hospital {metro} on the other. Which one you want depends on your papers and your problem.
## Choose with two questions {cards}
### Is the patient covered by ESI?
If yes, and it is not a heart emergency, the ESIC hospital in Sector 24 treats insured workers and their families. Carry the e-Pehchan card.
### Is it the heart?
Chest pain, or a known heart patient who is breathless, should go to a hospital with a cath lab. Metro Hospital & Heart Institute in Sector 12 is the nearest heart hospital.
## Further options {hosp-bars}
## Local roads
Noida 22 Main Road and Tulsi Marg carry most of the traffic. The lanes behind Somerville School are quieter except at the start and end of the school day. From the Sector 55 side the approach is usually simpler than from the market side.
## Blood needed urgently?
Noida Charitable Blood Bank is listed in this sector, and Metro Hospital has its own blood bank. Hospitals ask for a request form signed by the treating doctor along with a sample, so get both before anyone goes to collect blood.
## Sector 22 questions {faq}
### What if we have lost the ESI card?
In an emergency go anyway and give the insurance number or the employer's name. The card can be checked later.
### Can you arrange a trip from Sector 22 to the railway station?
Yes, with help for a wheelchair or stretcher. Tell us the train number, coach and platform if known.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
