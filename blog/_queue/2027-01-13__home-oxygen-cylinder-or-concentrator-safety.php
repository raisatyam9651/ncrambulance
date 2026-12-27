<?php
$post = [
  'title' => 'Oxygen at Home: Cylinder or Concentrator, and How to Use It Safely',
  'seo_title' => 'Home Oxygen: Cylinder vs Concentrator Safety',
  'description' => 'Cylinder or concentrator? How each works, fire safety, power cuts, and the signs that a patient on oxygen needs hospital.',
  'excerpt' => 'Oxygen at home helps many patients live better, but it is a medicine and a fire risk. Set it up properly on the first day.',
  'topic' => 'Home oxygen therapy',
  'category' => 'be-prepared',
  'icon' => 'wind',
  'date' => '2027-01-13',
  'updated' => '2027-01-13',
  'order' => 77,
  'featured' => false,
  'image_alt' => 'Oxygen concentrator and cylinder placed safely beside a home patient bed',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Set Up Home Oxygen Safely',
  'steps' => [
    'Write the doctor\'s flow rate and target oxygen level on a card near the bed.',
    'Keep the machine or cylinder well away from flames, heaters and the kitchen.',
    'Stop all smoking and incense in the house.',
    'Fix the cylinder upright so that it cannot fall.',
    'Keep a full backup cylinder for power cuts.',
    'Check the oxygen level with a pulse oximeter and note it down.',
  ],
  'donts' => [
    'Raise the flow yourself because the patient feels breathless',
    'Use Vaseline, balm or oil on the face near the tube',
    'Hide the tube under a carpet or blanket',
  ],
  'faqs' => [
    ['Which is better, a cylinder or a concentrator?', 'A concentrator suits long daily use, because it makes oxygen from room air and does not need refilling. It needs electricity. A cylinder works without power and gives high flow, but it runs out. Many homes keep a concentrator with a cylinder as backup.'],
    ['What oxygen level should we aim for?', 'Your doctor must set this. Many adults are kept in the mid-90s, but some patients with long-term lung disease need a lower target, and too much oxygen can harm them.'],
    ['Can we cook in the next room?', 'Keep oxygen at least two to three metres from any flame, with fresh air in the room. The patient must not cook or stand near the stove while using oxygen.'],
    ['Can a home concentrator be used in a car for a long journey?', 'Do not depend on it. A car socket may not supply enough power, and many portable machines give only low flow. Ask the doctor, and use an ambulance if the patient needs oxygen all the way.'],
  ],
  'related' => ['long-distance-oxygen-patient-highway-ambulance-transfer', 'sudden-breathlessness-first-aid', 'hospital-discharge-checklist-taking-patient-home'],
  'services' => ['bls', 'als', 'icu', 'patient-transfer'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Patients with COPD, lung scarring, heart failure or a slow recovery from pneumonia are often sent home on oxygen. The equipment looks simple. Most problems come from three things: the wrong flow, fire, and a power cut with no backup.</p>
<div class="callout callout-danger"><strong>Call an ambulance</strong> if the patient has blue lips, cannot finish a sentence, is newly confused or very sleepy, or stays below the oxygen level set by the doctor. Dial 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</div>
<h2>Cylinder and concentrator compared</h2>
<div class="table-wrap"><table><thead><tr><th></th><th>Concentrator</th><th>Cylinder</th></tr></thead><tbody>
<tr><td><strong>Source</strong></td><td>Takes oxygen from room air</td><td>Stored compressed oxygen</td></tr>
<tr><td><strong>Needs power</strong></td><td>Yes, all the time</td><td>No</td></tr>
<tr><td><strong>Runs out</strong></td><td>No, while power is on</td><td>Yes, needs refilling</td></tr>
<tr><td><strong>Flow</strong></td><td>Usually up to 5 or 10 litres a minute, by model</td><td>Can give high flow</td></tr>
<tr><td><strong>Good for</strong></td><td>Long daily use at low flow</td><td>Backup, emergencies and short trips</td></tr></tbody></table></div>
<h2>Oxygen is a medicine</h2>
<p>The flow rate is a dose. More is not always better. In some patients with long-term lung disease, too much oxygen makes them drowsy and dangerously ill. If the patient is breathless at the usual flow, call the doctor instead of turning the knob.</p>
<h2>Fire safety</h2>
<p>Oxygen does not burn by itself, but it makes everything else burn faster and hotter. Cloth, hair and bedding soak it up.</p>
<ul><li>No cigarettes, bidis, candles, diyas or incense in the room, even when the oxygen is off.</li><li>Keep at least two to three metres from stoves, heaters and the puja area.</li><li>Use water-based cream for dry lips or nose, not petroleum jelly or oil.</li><li>Switch the oxygen off when it is not in use.</li><li>Keep a window slightly open.</li></ul>
<h2>Plan for a power cut</h2>
<ol><li>Keep one full cylinder with a regulator already fitted and tested.</li><li>Make sure that everyone at home can switch over in two minutes. Practise once.</li><li>Check if your inverter can run the concentrator, and for how long.</li><li>Save the refill supplier's number, and a second one.</li></ol>
<h2>Reading the gauge</h2>
<p>Look at the cylinder pressure each morning and evening, and call for a refill before it falls to a quarter. Our <a href="<?= post_url('long-distance-oxygen-patient-highway-ambulance-transfer') ?>">guide to oxygen on long journeys</a> shows how to work out the hours left at each flow rate.</p>

<?php inline_cta('als', 'Oxygen level falling at home?'); ?>

<h2>Small things that prevent trouble</h2>
<ul><li>Clean the concentrator filter as the manual says.</li><li>Change the nasal tube when it gets hard or dirty.</li><li>Keep the tube where nobody will trip on it.</li><li>Check behind the ears and in the nose for sores.</li></ul>
<p>If breathing suddenly gets worse, follow our <a href="<?= post_url('sudden-breathlessness-first-aid') ?>">first aid steps for sudden breathlessness</a> while help is on the way.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
