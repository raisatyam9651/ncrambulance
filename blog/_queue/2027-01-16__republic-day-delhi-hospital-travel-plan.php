<?php
$post = [
  'title' => 'Republic Day Road Closures: Reaching a Delhi Hospital in Late January',
  'seo_title' => 'Republic Day: Reaching a Delhi Hospital',
  'description' => 'Rehearsals and the 26 January parade close roads in central Delhi. How to plan admission, discharge, dialysis or a transfer.',
  'excerpt' => 'If a patient has to reach a Delhi hospital in the last days of January, plan around the rehearsals and the parade. Here is a simple way to do it.',
  'topic' => 'Hospital travel in Delhi during Republic Day',
  'category' => 'be-prepared',
  'icon' => 'traffic-cone',
  'date' => '2027-01-16',
  'updated' => '2027-01-16',
  'order' => 80,
  'featured' => false,
  'image_alt' => 'Ambulance on a Delhi road with diversion signs during Republic Day week',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Plan a Hospital Trip in Parade Week',
  'steps' => [
    'Read the latest advisory from Delhi Traffic Police the evening before.',
    'Ask the hospital which gate is open and if OPD is running.',
    'Move planned trips to another day, or to the afternoon.',
    'Leave much earlier than usual if the date cannot change.',
    'Tell the ambulance operator the hospital, gate and appointment time.',
    'Keep the patient\'s ID, slip and reports in your hand for checks.',
  ],
  'donts' => [
    'Delay an emergency because of the parade',
    'Skip a dialysis session without speaking to the unit',
    'Trust last year\'s route list',
  ],
  'faqs' => [
    ['Will an ambulance be stopped on Republic Day?', 'Some roads are closed to all normal traffic and security checks are strict. In an emergency, call 112 or 108. Tell the police on duty that there is a patient, and follow the route they give.'],
    ['Do hospitals close on 26 January?', 'Emergency departments stay open. As it is a national holiday, OPD and planned services are usually closed or reduced. Call the hospital to confirm.'],
    ['When are the rehearsals?', 'They are held in the days before the parade, and the dates change each year. Delhi Traffic Police publishes them with the roads and timings.'],
    ['Is the metro a good choice for a patient?', 'It can help someone who can walk and sit. Some central stations have had entry and exit limits on the parade morning in past years, so check with Delhi Metro first.'],
  ],
  'related' => ['108-102-112-or-private-ambulance-which-to-call', 'aiims-delhi-referral-documents-checklist', 'hospital-discharge-checklist-taking-patient-home'],
  'services' => ['patient-transfer', 'hospital-transfer', 'emergency', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Each January, roads around Kartavya Path, India Gate and other parts of central Delhi are closed for rehearsals and for the parade on the 26th. There are extra checks at the city borders too. Several large hospitals are in or near this part of the city, so families need a plan.</p>
<div class="callout callout-danger"><strong>For an emergency, do not wait for the roads to open.</strong> Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>. The nearest hospital that can treat the problem is better than a famous one on the other side of a closed road.</div>
<h2>What usually changes</h2>
<ul><li>Kartavya Path and the roads that cross it are closed until the parade ends.</li><li>The parade route and nearby main roads are diverted for several hours in the morning.</li><li>Rehearsals bring similar closures on some earlier days.</li><li>Heavy vehicles are checked and held back at borders such as Singhu, Tikri, Ghazipur and Badarpur.</li><li>Fog can add to the delay in the early morning.</li></ul>
<p>This is the pattern of past years. The exact roads and times for 2027 come only from Delhi Traffic Police, so check their website or social media the evening before.</p>
<h2>Can the trip be moved?</h2>
<div class="table-wrap"><table><thead><tr><th>Reason for travel</th><th>What to do</th></tr></thead><tbody>
<tr><td>Routine OPD or test</td><td>Ask for a date after the 26th</td></tr>
<tr><td>Discharge</td><td>Leave the evening before, or in the afternoon after roads open</td></tr>
<tr><td>Dialysis or chemotherapy</td><td>Call the unit now. Do not skip. Ask for another slot if needed</td></tr>
<tr><td>Planned surgery</td><td>Ask if the patient can be admitted a day earlier</td></tr>
<tr><td>Transfer to another hospital</td><td>Let the two doctors decide the time, then plan the route</td></tr>
<tr><td>Emergency</td><td>Go now, to the nearest suitable hospital</td></tr></tbody></table></div>
<h2>Coming to Delhi from another state</h2>
<p>If the patient is coming from Uttar Pradesh, Bihar, Haryana or Punjab, try not to arrive at the border on the morning of the 26th. Ask the driver to check the entry points the night before, and carry more oxygen and medicine than the normal journey needs. Our guide to <a href="<?= post_url('winter-fog-travel-with-patient-highway') ?>">travelling with a patient in fog</a> will help with the rest.</p>

<?php inline_cta('patient-transfer', 'Hospital visit in Republic Day week?'); ?>

<h2>If you live inside the affected area</h2>
<ol><li>Find out now which hospital you can reach without crossing the parade route.</li><li>Refill regular medicines a few days early.</li><li>Keep a full oxygen cylinder at home if the patient uses oxygen.</li><li>Save 112, 108 and the hospital's emergency number.</li></ol>
<h2>At a police check</h2>
<p>Say it in one line: who the patient is, what is wrong, and which hospital. Show the appointment slip or referral. Officers on duty know which roads are open at that moment, and that is better information than any map app.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
