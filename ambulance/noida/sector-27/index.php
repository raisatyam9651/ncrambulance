<?php
// Sector 27, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '27';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 27, Noida - 7317564794
meta: Ambulance in Sector 27, Noida for Kailash Hospital admissions, discharges and transfers, and for homes near Atta. Call +91 7317564794.
h1: Ambulance in Sector 27, Noida around Kailash Hospital
eyebrow: Old Noida, next to Atta
hero: list
lead: Sector 27 has Kailash Hospital & Heart Institute at H-33 and Vinayak Hospital on the Atta side, so many bookings here start at a hospital, not at a home.
## Leaving Kailash for another hospital {steps}
- Get the referral or discharge summary and the last test reports, including the ECG.
- Ask the receiving hospital for the name of the doctor who accepted the patient.
- Tell us what is running now: oxygen flow, drips, monitor or ventilator. This decides the ambulance, not the diagnosis alone.
- Confirm the fare and the vehicle type on the call before the patient leaves the ward.
## If Kailash is full {hosp-table}
Apollo in Sector 26 is {apollo} away. For a child, Child PGI in Sector 30 is {childpgi}.
## Pickup from homes in Sector 27
Houses are numbered by block. The Atta side is busy through the evening while the inner blocks stay quiet, so ask for the approach from the Tulsi Marg or Chameli Marg side if you live deeper in the sector.
## Map of Sector 27 {map}
Noida Sector 18 metro station is about 400 metres from the centre, close enough to use as a landmark.
## Questions {faq}
### Kailash is in two sectors. Which one should I go to?
Sector 27 is the older heart institute. The Sector 71 hospital is the neuro institute. If your doctor has not named one, call Kailash and describe the problem before you set out.
### Can I book from Sector 27 to a home town in UP or Bihar?
Yes. Long trips are planned with fuel, food and oxygen stops. See our [Delhi to Bihar route page](/ambulance-service-delhi-to-bihar/) for how such trips work.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
