<?php
// Sector 33, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '33';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 33, Noida - 7317564794
meta: Ambulance in Sector 33 and 33A, Noida: RTO, Noida Haat, Prakash Hospital and homes. Flyover or surface road? Call +91 7317564794.
h1: Ambulance in Sector 33, Noida
eyebrow: Homes, RTO and Noida Haat
hero: list
lead: Maharaja Agrasen Marg runs past Sector 33 on two levels. A driver who takes the flyover goes straight past your turn.
## Tell the driver: stay below
Traffic from Sector 60 towards Sector 18 often uses the flyover. For Sector 33 the vehicle has to stay on the surface road. Mention Noida Haat or the RTO, which both face the lower road, and the right level is obvious.
## Sector 33 and 33A are different places {cards}
### Sector 33
Homes, Assisi Convent School, the Arya Samaj Mandir and Tirupati Eye Centre.
### Sector 33A
Regional Transport Office, sub-registrar office, Noida Haat and Prakash Hospital.
## Where to go {hosp-table}
Prakash Hospital in 33A is the closest to many homes. We have not confirmed its emergency hours, so ring before you go. ESIC is {esic} away but serves insured workers.
## Crowds at the RTO and the Haat
People wait for hours at the RTO in summer, and heat illness builds slowly. Move the person to shade, loosen clothes, wet the skin and fan them. Confusion or a fit in the heat is an emergency.
## Location map {map}
## Sector 33 FAQs {faq}
### Which hospital is best for a child from Sector 33?
Child PGI in Sector 30 is {childpgi} away. For a severe emergency, go to whichever emergency is nearest first.
### Can you pick up from Gijhore village?
Yes. It is next door in Sector 53. Meet the crew on Main Road Gijhor, as the inner lanes are narrow.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
