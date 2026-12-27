<?php
$post = [
  'title' => '108, 102, 112 or a Private Ambulance: Which One Should You Call?',
  'seo_title' => '108, 102, 112 or Private: Which to Call?',
  'description' => 'What 108, 102 and 112 are for in UP and Bihar, when a private ambulance makes sense, and what to say in the first 30 seconds.',
  'excerpt' => 'In an emergency, nobody should be guessing the number. Here is what each one is for, and what to say when they pick up.',
  'topic' => 'Emergency ambulance numbers in India',
  'category' => 'be-prepared',
  'icon' => 'phone-call',
  'date' => '2027-01-11',
  'updated' => '2027-01-11',
  'order' => 75,
  'featured' => false,
  'image_alt' => 'Comparison of 108, 102 and 112 ambulance numbers and private ambulances in India',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'What to Say in the First 30 Seconds',
  'steps' => [
    'Where you are: village or colony, district and a landmark.',
    'What happened: "not breathing", "road accident", "chest pain".',
    'How many people are hurt.',
    'Is the patient awake and breathing?',
    'The number you are calling from.',
    'Stay on the line until they tell you to hang up.',
  ],
  'donts' => [
    'Start with a long history before giving the location',
    'Cut the call to dial another number, if someone else can make the second call',
    'Wait for a private ambulance if 108 can arrive sooner',
  ],
  'faqs' => [
    ['Can I call 108 and a private ambulance together?', 'Yes. In a life-threatening emergency, use whichever arrives first. Then call the other one and cancel, so that it can go to someone else.'],
    ['Can I tell the 108 ambulance which hospital to go to?', 'You can ask, but the crew normally goes to a suitable nearby government hospital. If you need a particular hospital or a long-distance transfer, a private ambulance is usually needed.'],
    ['Is 102 only for pregnant women?', 'In Uttar Pradesh, 102 is mainly for pregnant women and small children. In Bihar, 102 is the state ambulance line and covers more groups. Rules change, so call and ask if the patient is covered.'],
    ['What if no number connects?', 'Try 112 first, as it works on any network that has signal. If nothing connects, send someone to the nearest police station, hospital or toll plaza while another person stays with the patient.'],
  ],
  'related' => ['how-to-call-ambulance-delhi-ncr', 'golden-hour-emergency', 'before-ambulance-arrives-checklist'],
  'services' => ['emergency', 'hospital-transfer', 'icu', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>India has more than one ambulance number, and the rules are not the same in every state. If you live in Uttar Pradesh or Bihar, or have parents there, save this page and talk it over at home once.</p>
<div class="callout callout-danger"><strong>Someone is not breathing, bleeding heavily or unconscious?</strong> Call 112 or 108 now. You can also call us on <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>. Use whichever ambulance reaches first.</div>
<h2>The numbers at a glance</h2>
<div class="table-wrap"><table><thead><tr><th>Number</th><th>Use it for</th><th>Good to know</th></tr></thead><tbody>
<tr><td><strong>112</strong></td><td>Any emergency: police, fire or medical</td><td>One number across India. Useful when you are travelling</td></tr>
<tr><td><strong>108</strong></td><td>Accidents and serious medical emergencies</td><td>Free government ambulance in many states, including Uttar Pradesh</td></tr>
<tr><td><strong>102</strong></td><td>Mainly mothers and small children in UP. The state ambulance line in Bihar</td><td>Free for the groups it covers. Rules differ by state</td></tr>
<tr><td><strong>1033</strong></td><td>Help on a national highway</td><td>Give the kilometre stone and direction</td></tr>
<tr><td><strong>Private</strong></td><td>Hospital transfers, discharge, long distance, a hospital you choose</td><td>Paid. Agree the fare first</td></tr></tbody></table></div>
<h2>Call 108 or 112 when</h2>
<ul><li>there is a road accident, heavy bleeding or a serious burn;</li><li>someone has chest pain, stroke signs or trouble breathing;</li><li>a person cannot be woken;</li><li>you do not know which hospital to go to.</li></ul>
<h2>Call a private ambulance when</h2>
<ul><li>a hospital has referred the patient to another city;</li><li>you need an <a href="<?= link_to('icu') ?>">ICU</a> or <a href="<?= link_to('ventilator') ?>">ventilator ambulance</a> for a planned transfer;</li><li>the patient is going home after discharge;</li><li>108 has told you that no vehicle is free nearby.</li></ul>
<p>We are a private booking helpline. We check which partner ambulance is free and tell you honestly if none is close. Read <a href="<?= post_url('ambulance-fare-how-it-is-decided') ?>">what decides an ambulance fare</a> before you book.</p>

<?php inline_cta('hospital-transfer', 'Need a transfer that 108 does not cover?'); ?>

<h2>Help the ambulance find you</h2>
<ol><li>Send one person to the main road with a phone and a torch.</li><li>Name a landmark that everyone knows, such as a school, temple or petrol pump.</li><li>Open the gate, tie up the dog and move parked bikes.</li><li>Keep the phone free after the call.</li></ol>
<p>While you wait, follow our <a href="<?= post_url('before-ambulance-arrives-checklist') ?>">checklist for the minutes before the ambulance arrives</a>.</p>
<h2>Do this today</h2>
<p>Save 112 and 108 on every phone in the house, including the phones of grandparents and older children. Write your full address and a landmark on a paper near the door. In a panic, people forget even their own house number.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
