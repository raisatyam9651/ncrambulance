<?php
// Sector 128, Noida. Edit the text below; the format is explained at noida_parse() in inc/noida.php.
$SECTOR = '128';
$TEXT = <<<'PAGE'
title: Ambulance Service in Sector 128, Noida - 7317564794
meta: Ambulance in Sector 128, Noida near Max Super Speciality Hospital (earlier Jaypee Hospital), JIIT campus and Wish Town. Call +91 7317564794.
h1: Ambulance in Sector 128, Noida near Max Hospital
eyebrow: Off the Noida-Greater Noida Expressway
hero: map
lead: The hospital here was called Jaypee Hospital and is now Max Super Speciality Hospital. Both names still turn up on papers and maps. They are the same place.
## One hospital, two names
Old prescriptions, insurance files may still say Jaypee. When you book, say "Max, Sector 128". There is another Max centre in Sector 19 and one more in Vaishali, and a driver sent to the wrong one loses a lot of time.
## Distances from Sector 128 {hosp-table}
After Max and Yatharth, the next hospitals are much further. Medanta is {medanta} away and Kailash in Sector 27 is {kailash27}.
## Coming off the expressway {steps}
- Tell us which direction you are facing: towards Delhi or towards Greater Noida. The two sides of the expressway do not connect everywhere.
- For a breakdown or accident on the expressway, read out the nearest sector sign or share a live location.
- Stand behind the crash barrier with your hazard lights on. Do not wait beside the car.
- Use the Sector 108-128 underpass as a landmark if you are coming from the Noida side.
## Students at the JIIT campus
Campus staff should call from the medical room or security desk, name the hostel or block and keep the student's ID and a parent's number ready. The hospital will ask for both.
## Common questions {faq}
### Can a patient be moved from Max Sector 128 to a hospital in Delhi?
Yes. AIIMS is about {aiims} by road. The sending doctor decides if the patient is fit to travel and which level of ambulance is needed.
### Is the Greater Noida side covered from here?
Yes. Felix Hospital in Sector 137 is {felix} down the expressway, and we also arrange trips to Greater Noida hospitals.
PAGE;
require __DIR__ . '/../../../templates/noida-sector.php';
