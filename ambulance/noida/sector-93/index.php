<?php
// Sector 93, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '93';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 93, 93A & 93B, Noida
meta: Ambulance in Sector 93, 93A and 93B, Noida: ATS Village, Emerald Court, Parsvnath, Omaxe Forest Spa. Call +91 7317564794.
h1: Ambulance in Sectors 93, 93A and 93B, Noida
eyebrow: One number, three sectors
hero: map
lead: Sector 93, 93A and 93B each have their own gates and roads. The letter after 93 decides where the ambulance goes.
## Which 93 is yours? {cards}
### Sector 93
Plots and flats on the Gejha Road side, near Sector 110.
### Sector 93A
ATS Village, Emerald Court, Parsvnath Prestige and Parsvnath Srishti.
### Sector 93B
Grand Omaxe, Omaxe Forest Spa and Indraprastha Global School.
## Hospitals close to all three {hosp-bars}
Yatharth is {yatharth} from the centre of Sector 93 and Max {max}. The hospitals of central Noida are about {medanta} or more, so there is rarely a reason to go there in an emergency.
## Use the expressway or not?
For Max in Sector 128 the crew can pass under or over the expressway and need not join it. For Felix in Sector 137 ({felix}) it helps. If you are going to Delhi, tell us before the pickup, because entry points to the expressway are limited.
## Older residents in large flats {panel}
Give the crew a clear path from the bedroom to the service lift. Many of these towers have a separate service lobby where a stretcher turns more easily than in the main one. Ask your guard which door leads to it.
## Sector 93 FAQs {faq}
### Can I get a nurse to travel with a patient after surgery?
Yes, ask for a paramedic or nurse on the call. Mention drains, drips and the last dose of painkiller.
### How far is AIIMS from Sector 93A?
From the centre of Sector 93 it is about {aiims} by road. From 93A the difference is small.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
