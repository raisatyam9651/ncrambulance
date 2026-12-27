<?php
$post = [
  'title' => 'Travelling With a Cancer Patient for Treatment: A Family Checklist',
  'seo_title' => 'Cancer Patient Travel: Family Checklist',
  'description' => 'Taking a cancer patient to another city for treatment? Check fitness, papers, fever, pain relief and the right transport.',
  'excerpt' => 'Many families travel hundreds of kilometres for chemotherapy or surgery. Good planning keeps the patient comfortable and avoids a crisis on the road.',
  'topic' => 'Travel for cancer treatment',
  'category' => 'be-prepared',
  'icon' => 'ribbon',
  'date' => '2027-02-04',
  'updated' => '2027-02-04',
  'order' => 72,
  'featured' => false,
  'image_alt' => 'Family helping a cancer patient prepare for travel to a hospital in another city',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Before the Journey',
  'steps' => [
    'Ask the cancer doctor if the patient is fit to travel, and how.',
    'Take the temperature before you leave.',
    'Carry pain and nausea medicine in your hand bag, not in the luggage.',
    'Keep the treatment file and the doctor\'s number with you.',
    'Plan stops, a place to lie down and simple food.',
    'Choose transport by the patient\'s strength on a bad day.',
  ],
  'donts' => [
    'Ignore a fever of 38°C or more during chemotherapy',
    'Give a fever tablet and carry on travelling without calling the doctor',
    'Run out of strong pain medicine on the way',
  ],
  'faqs' => [
    ['Why is fever so serious during chemotherapy?', 'The treatment can lower the white cells that fight infection. Fever may be the only sign, and the patient can become very ill within hours. Call the cancer team at once, or go to the nearest emergency department and say that the patient is on chemotherapy.'],
    ['Can a cancer patient travel by train?', 'Many do. Indian Railways gives a fare concession to cancer patients who travel for treatment, on a certificate in its format. Ask the hospital for the certificate and check the current rules at the reservation office.'],
    ['When is an ambulance the better choice?', 'When the patient cannot sit for long, needs oxygen or a drip, has severe pain on movement, has a broken bone or spinal problem, or is confused or bleeding.'],
    ['Is there a risk of blood clots on a long journey?', 'Yes. Long journeys, cancer, recent surgery and staying in bed all raise the risk. Move the feet and legs often, offer water and ask the doctor about prevention. Swelling in one leg, chest pain or breathlessness needs urgent care.'],
  ],
  'related' => ['pulmonary-embolism-leg-swelling-breathlessness', 'hospital-discharge-checklist-taking-patient-home', 'aiims-delhi-referral-documents-checklist'],
  'services' => ['patient-transfer', 'hospital-transfer', 'bls', 'air-ambulance'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Cancer care often means travelling to Delhi, Lucknow or another large city again and again. The patient may be well on the way there and very weak on the way back. Plan for the return trip too, because that is usually the harder one.</p>
<div class="callout callout-danger"><strong>Do not continue the journey</strong> if there is a fever of 38°C or more, breathing trouble, heavy bleeding, new confusion, or sudden weakness in the legs. Go to the nearest emergency department, or call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</div>
<h2>Ask the cancer team first</h2>
<ul><li>Is the patient fit to travel this week?</li><li>Are the blood counts safe?</li><li>Can they sit for the whole trip, or must they lie down?</li><li>What should we do for pain, vomiting or fever on the way?</li><li>Is there a hospital closer to home for blood tests and minor problems?</li></ul>
<h2>The file to carry</h2>
<ol><li>Biopsy report and stage of the disease.</li><li>Scan films or CD.</li><li>Chemotherapy or radiation record, with dates and doses.</li><li>Latest blood counts.</li><li>Medicine list, with the prescription for strong painkillers.</li><li>ID, insurance or Ayushman card, and appointment slips.</li></ol>
<h2>Which transport?</h2>
<div class="table-wrap"><table><thead><tr><th>Patient's condition</th><th>Option to consider</th></tr></thead><tbody>
<tr><td>Walks and sits comfortably</td><td>Train or car, with rest breaks</td></tr>
<tr><td>Weak, or in pain when sitting</td><td><a href="<?= link_to('patient-transfer') ?>">Patient transport ambulance</a> with a stretcher</td></tr>
<tr><td>Needs oxygen or monitoring</td><td><a href="<?= link_to('bls') ?>">BLS</a> or <a href="<?= link_to('als') ?>">ALS ambulance</a></td></tr>
<tr><td>Critical, very long distance</td><td>ICU or <a href="<?= link_to('air-ambulance') ?>">air ambulance</a>, if the doctor agrees</td></tr></tbody></table></div>

<?php inline_cta('patient-transfer', 'Regular trips for cancer treatment?'); ?>

<h2>Comfort on the road</h2>
<ul><li>Give pain medicine on time, not after the pain returns.</li><li>Carry vomit bags, wipes, a towel and a change of clothes.</li><li>Offer small sips and plain food often.</li><li>Keep away from crowds and people with a cough. A mask helps.</li><li>Use a soft pillow under the back and heels.</li><li>Protect any chemo port or line from pulling.</li></ul>
<h2>Bone pain needs extra care</h2>
<p>If the cancer has spread to the bones, a sudden jerk can cause a fracture. New back pain, weak or numb legs, or loss of control of urine can mean pressure on the spinal cord. This needs a hospital the same day. Keep the patient flat and move them as described in <a href="<?= post_url('spinal-injury-first-aid') ?>">spinal injury first aid</a>.</p>
<h2>Going home when treatment has ended</h2>
<p>Some families travel so that the patient can be at home with their people. Ask the doctor about pain relief, oxygen and what to expect, and get a summary letter for the local doctor. Tell the ambulance team too. The journey can then be slow, quiet and as comfortable as possible.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
