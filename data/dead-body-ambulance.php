<?php
/**
 * Dead Body Ambulance service definition for /dead-body-ambulance/ pages.
 * `{place}` is replaced with the district / state / India name at render time.
 */
return [
    'name'  => 'Dead Body Ambulance',
    'short' => 'Dead Body Ambulance',
    'image' => '/assets/img/patient-transfer.webp',
    'alt'   => 'Dead body ambulance and mortuary van',
    'card'  => 'Respectful 24/7 dead body transport, AC mortuary van, Shav Vahan and freezer box ambulance for local and outstation transfers.',
    'intro' => 'A Dead Body Ambulance (mortuary van / Shav Vahan) provides dignified, timely transport for mortal remains from hospital to home, home to cremation or burial ground, or across cities and states. Call our 24/7 helpline in {place} and our dispatch desk will arrange a clean AC mortuary van or freezer-box vehicle and confirm the fare upfront.',
    'when'  => [
        'Hospital-to-home transport after passing away',
        'Home to cremation ground or burial site (Antim Yatra)',
        'Long-distance and inter-state dead body transportation',
        'Airport cargo / embalming coordination for outstation transfers',
        'Overnight preservation with portable dead body freezer box',
    ],
    'equip' => ['AC mortuary van / hearse vehicle', 'Dead body freezer box (0°C to -5°C, on request)', 'Stretcher & clean body cover', 'Seating for family members', 'Trained, respectful driver & helper'],
    'faqs'  => [
        ['How do I book a Dead Body Ambulance in {place}?', 'Call {phone} or message us on WhatsApp with the pickup address (hospital or home) and the destination. Our 24/7 desk confirms the nearest AC mortuary van or freezer-box dead body ambulance and shares the driver\'s number.'],
        ['Is a dead body freezer box available in {place}?', 'Yes. A portable freezer box (ice box / chiller) or AC mortuary van can be arranged for overnight preservation or long-distance transfers. Mention this on the call so we confirm availability.'],
        ['Can a Dead Body Ambulance be booked for inter-state transport from {place}?', 'Yes. We arrange inter-city and inter-state dead body ambulance transfers across India, and can also coordinate transport to or from the nearest airport for air cargo repatriation.'],
    ],
];
