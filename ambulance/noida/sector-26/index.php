<?php
// Sector 26, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '26';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 26, Noida - 7317564794
meta: Ambulance in Sector 26, Noida for Apollo Hospitals: transfer in, transfer out and discharge home. What papers to carry. Call +91 7317564794.
h1: Ambulance to and from Apollo Hospital, Sector 26, Noida
eyebrow: Apollo Hospitals, E-2
hero: list
lead: Apollo Hospitals Noida is at E-2, Sector 26. This page is mostly for families moving a patient in or out of it.
## Bringing a patient in {cards}
### From home
Phone Apollo's emergency on the way. Say age, main problem and when it began.
### From another hospital
Apollo must accept the patient first. Ask for the name of the accepting consultant and pass it to the crew.
### From out of town
Share the last ICU chart by WhatsApp with the hospital so the bed and equipment are ready.
## Taking a patient out
The Apollo in Delhi, Indraprastha Apollo at Sarita Vihar, is a separate hospital with its own admission. A transfer between the two still needs a handover note and a confirmed bed. For AIIMS, count on about {aiims} by road.
## Other hospitals close by {hosp-bars}
## Eye patients
Icare Eye Hospital is also in Sector 26, at E-3A. After an eye operation a patient can normally go home in a car. An ambulance makes sense only if they also cannot sit or walk.
## Sector 26 on the map {map}
The flyover on Maharaja Agrasen Marg passes one edge of the sector. Chameli Marg and Tulsi Marg are the roads to use for a pickup.
## Apollo Noida questions {faq}
### Will the crew come up to the ward?
Yes, with the ward's permission. Tell us the floor and bed number, and ask the nurse when the patient will be free to move.
### Can you send a ventilator ambulance for an ICU patient?
Yes, on confirmation from the ICU doctor of the ventilator settings and the drips that are running.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
