<?php
// Sector 25, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '25';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 25, Noida - 7317564794
meta: Ambulance in Sector 25, Noida for Jal Vayu Vihar and nearby blocks. Apollo is the closest hospital by road. Call +91 7317564794.
h1: Ambulance in Sector 25, Noida and Jal Vayu Vihar
eyebrow: Jal Vayu Vihar and Sector 25 market
hero: map
lead: Apollo in Sector 26 is {apollo} by road, close enough that a prepared family can be at the emergency door very soon after the crew arrives.
## Getting to the right block
Blocks here run through J, K, L and M, and their parks share the same letters. "M Block park" is a better landmark than "the park". The market, the gurudwara and the two bus stops on the main road are known to most drivers.
## Many residents are older. Plan ahead {panel}
- Save the helpline and one hospital number under "A" in your parent's phone.
- Keep ECHS, CGHS or insurance cards in one envelope. Hospitals differ on which they accept, so ask in advance.
- Walk the route from bed to gate once and move the furniture that would block a stretcher.
## Nearest hospitals {hosp-table}
Five hospitals sit within about {metro}, which is unusual even for Noida. If the first is full, the next is minutes away.
## Mall side: Sector 25A
Spice Mall and Modi Mall are in 25A, across Tulsi Marg. For someone taken ill at the cinema, tell the mall's control room and give the ambulance the mall name, not "Sector 25".
## Sector 25 FAQs {faq}
### Can an ambulance wait while my mother has a test?
Yes. Waiting time is charged by the operator, so ask for the rate when you book.
### We need oxygen for a patient going home. Is that possible?
Yes. Say the flow the doctor has written, in litres per minute, so enough cylinders are carried.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
