<?php
// Sector 104, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '104';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 104, Noida - 7317564794
meta: Ambulance in Sector 104 and Hajipur, Noida: market, clinics, gyms and homes. Max and Yatharth are closest. Call +91 7317564794.
h1: Ambulance in Sector 104 and Hajipur, Noida
eyebrow: Busy market street and clinics
hero: dark
lead: Sector 104 has a long row of restaurants, gyms and clinics facing Hajipur village. On weekend nights the road in front is half parking.
## A clinic wants to send a patient to hospital {panel}
Small clinics here refer patients when something looks serious. Ask the doctor for three things in writing: what was found, what was given and at what time. Hand that sheet to the crew. Do not take the patient on a two-wheeler or let them drive.
## Nearest hospitals {hosp-cards}
Max in Sector 128 is {max} and Yatharth in Sector 110 is {yatharth}. They lie in different directions, so decide before the ambulance turns.
## Getting past the parked cars
Ask for a pickup at the end of the market nearer Vishwakarma Road. If the patient is upstairs in a commercial building, check whether the lift is running, since some close after office hours.
## Hajipur village
The village lanes start right behind the shops. The Pink Booth of the police on the main road is a clear place to meet the crew.
## Sector 104 on the map {map}
The sector outline is not in the open map data, so the dashed circle shows the approximate area.
## Sector 104 FAQs {faq}
### A friend has had too much alcohol and will not wake up. What do we do?
Turn them on their side and do not leave them alone. Slow or noisy breathing, cold skin or vomiting while asleep needs an ambulance. Do not wait for them to sleep it off.
### Can an ambulance take a patient from an IVF or day-care clinic?
Yes. The clinic should call the receiving hospital and send the operation notes with the patient.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
