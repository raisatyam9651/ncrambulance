<?php
// Sector 29, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '29';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 29, Noida - 7317564794
meta: Ambulance in Sector 29, Noida near Botanical Garden metro and Ganga Shopping Complex. Pickup points and hospitals. Call +91 7317564794.
h1: Ambulance in Sector 29, Noida near Botanical Garden
eyebrow: Beside a major metro interchange
hero: dark
lead: Sector 29 sits beside Botanical Garden, where two metro lines and a bus station meet. Travellers fall ill here as often as residents do.
## Taken ill at the station or bus stand {steps}
- Tell metro staff. They have a first-aid room, a wheelchair and a lift to street level.
- Say which line you were on, Blue or Magenta, because the exits are apart.
- Do not cross the main road with the patient. Ask the ambulance to come to your side.
- If you are travelling alone, unlock your phone and show staff an emergency contact.
## If you live in Sector 29
The shopping complex is the simplest landmark: "Ganga Shopping Complex" is known to local drivers. Shaheed Smarak is the other. Bhardwaj Hospital is a small hospital in the sector. Phone ahead before taking a serious case there.
## Bigger hospitals nearby {hosp-table}
Kailash, Apollo and the District Hospital are all within about {district}.
## Sector 29 and around {map}
## Sector 29 FAQs {faq}
### A passenger fainted but feels better. Is an ambulance needed?
Fainting with chest pain, injury, pregnancy or diabetes needs a check today. Otherwise rest, fluids and a doctor's visit may be enough. When in doubt, go.
### Can you take a patient from a train or bus to a Delhi hospital?
Yes. Send the bus or train details and we will fix a meeting point at the exit with road access.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
