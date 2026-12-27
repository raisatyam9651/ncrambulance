<?php
$post = [
  'title' => 'Referred to AIIMS Delhi? Papers and Plans to Sort Out First',
  'seo_title' => 'AIIMS Delhi Referral: Papers and Checklist',
  'description' => 'Coming to AIIMS Delhi from UP or Bihar? What to carry, how to book OPD, and what to settle before the patient travels.',
  'excerpt' => 'A referral slip is not a bed. Sort out the papers, the appointment and a second option before you put a sick person on a long road.',
  'topic' => 'Referral to AIIMS New Delhi',
  'category' => 'be-prepared',
  'icon' => 'file-text',
  'date' => '2027-01-10',
  'updated' => '2027-01-10',
  'order' => 74,
  'featured' => false,
  'image_alt' => 'Folder with referral letter, reports and ID for a patient going to AIIMS Delhi',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Before the Patient Leaves Home',
  'steps' => [
    'Ask the doctor to write the exact department and reason on the referral.',
    'Find out if it is an OPD visit or an emergency.',
    'Book the OPD online before you travel, if it is not an emergency.',
    'Put all reports, films and ID in one folder, with photos on your phone.',
    'Decide on a second hospital in Delhi in case there is no bed.',
    'Choose the ambulance by the doctor\'s advice, and share the drop gate.',
  ],
  'donts' => [
    'Travel overnight with a stable patient hoping to get an OPD slip on arrival',
    'Pay anyone who promises an AIIMS bed or an early appointment',
    'Leave the original films and the discharge summary at home',
  ],
  'faqs' => [
    ['Does an ambulance or a referral letter guarantee admission at AIIMS?', 'No. The hospital decides after seeing the patient and checking for a bed. A clear referral helps the doctors, but keep a second hospital ready.'],
    ['How do I book an AIIMS Delhi OPD appointment?', 'Use the official online registration system or the AIIMS website, and choose AIIMS New Delhi and the right department. An ABHA number can make registration at the hospital quicker. Check the current steps on aiims.edu, as they change.'],
    ['Which gate should the ambulance go to?', 'It depends on the department. The main emergency, the trauma centre and the cancer centre are separate buildings. Ask the referring doctor and tell the driver before leaving.'],
    ['What if AIIMS has no bed?', 'Ask the emergency doctor for advice in writing and move to your second option. Safdarjung Hospital is across the road, and there are other government and private hospitals in Delhi.'],
  ],
  'related' => ['outstation-patient-transfer-delhi-aiims-road-train-air', 'ambulance-fare-how-it-is-decided', 'how-to-safely-shift-icu-ventilator-patient-between-hospitals'],
  'services' => ['hospital-transfer', 'icu', 'patient-transfer', 'air-ambulance'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>"Take the patient to AIIMS" is something thousands of families in Uttar Pradesh and Bihar hear each year. What often goes unsaid is that AIIMS New Delhi is very busy, has several separate buildings, and cannot admit everyone who arrives. An hour of preparation can save a day of running between counters.</p>
<div class="callout callout-info"><strong>If the patient is unstable now,</strong> do not start a long journey without the doctor's clearance. The nearest hospital that can treat the problem comes first. Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</div>
<h2>OPD or emergency? Settle this first</h2>
<p><strong>OPD</strong> is for patients who can wait for an appointment. Book it first and travel to match the date. <strong>Emergency</strong> is for patients who cannot wait. No appointment is needed, but the doctors see the sickest first, and a bed may not be free.</p>
<p>Ask your doctor to say clearly which one applies. A stable patient who arrives at the emergency for an OPD problem may be sent back to the queue.</p>
<h2>What a good referral letter says</h2>
<ul><li>The diagnosis, or the suspected problem.</li><li>Why the patient is being referred, and to which department.</li><li>Treatment given, with dates and doses.</li><li>Present condition: blood pressure, oxygen, consciousness.</li><li>The doctor's name, phone number and stamp.</li></ul>
<h2>The folder to carry</h2>
<ol><li>Referral letter and discharge summary.</li><li>Films or CD of CT, MRI and X-ray, not only the printed report.</li><li>Blood reports, with the newest on top.</li><li>List of medicines and allergies.</li><li>Photo ID of the patient and one relative.</li><li>Ayushman card, insurance papers or ABHA number, if you have them.</li><li>Two passport photos and some cash.</li></ol>
<h2>Know which building</h2>
<p>The AIIMS campus at Ansari Nagar has the main hospital, the cardiac and neurosciences centre and the cancer centre. The Jai Prakash Narayan Apex Trauma Centre is a separate building nearby. Tell the driver the building name, not only "AIIMS".</p>
<h2>Choosing how to travel</h2>
<p>A stable patient may come by train. One who needs a stretcher, oxygen or a monitor should travel by a suitable ambulance. See our comparison of <a href="<?= post_url('outstation-patient-transfer-delhi-aiims-road-train-air') ?>">road, train and air transfer</a>. For route pages with distances, open <a href="/ambulance/bihar/patna-to-delhi-ambulance/">Patna to Delhi</a> or <a href="/ambulance/uttar-pradesh/gorakhpur-to-delhi-ambulance/">Gorakhpur to Delhi</a>.</p>

<?php inline_cta('hospital-transfer', 'Coming to Delhi for treatment?'); ?>

<h2>Lucknow may be closer</h2>
<p>For many districts of Uttar Pradesh, KGMU and SGPGI in Lucknow are nearer than Delhi. Ask the doctor if the treatment is available there. Our <a href="/ambulance/uttar-pradesh/ambulance-to-lucknow/">Lucknow hospital and route guide</a> lists the distances.</p>
<h2>Beware of touts</h2>
<p>No agent can sell you a bed or a quick appointment. If someone offers one near the gate, walk away and ask at the official enquiry counter.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
