<?php
$post = [
  'title' => 'Ambulance Fare: What Decides It and What to Ask Before You Book',
  'seo_title' => 'Ambulance Fare: What Decides It, What to Ask',
  'description' => 'Why two ambulances quote different fares for one trip: distance, equipment, crew, waiting and tolls. Questions to ask first.',
  'excerpt' => 'The same trip can get very different quotes. This is what changes the fare, and the seven questions that stop arguments at the hospital gate.',
  'topic' => 'Ambulance fare',
  'category' => 'be-prepared',
  'icon' => 'wallet',
  'date' => '2027-01-07',
  'updated' => '2027-01-07',
  'order' => 64,
  'featured' => false,
  'image_alt' => 'Checklist of the things that decide an ambulance fare in India',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => '7 Questions to Ask Before You Say Yes',
  'steps' => [
    'What type of ambulance is it, and what equipment is on board?',
    'Who travels with the patient: an attendant, a paramedic or a doctor?',
    'Is the fare for the full trip, or per kilometre?',
    'Are tolls, parking and state entry charges included?',
    'How much waiting is included, and what happens after that?',
    'Is oxygen included for the whole journey?',
    'Will you send the total on WhatsApp before the ambulance leaves?',
  ],
  'donts' => [
    'Agree to "we will settle it later" when the patient is stable enough for you to ask',
    'Choose a basic ambulance only to save money when the doctor has advised ICU or ventilator support',
    'Pay the full amount before you have seen the vehicle and its equipment',
  ],
  'faqs' => [
    ['Why do you not print a rate on the website?', 'A printed rate would be wrong for most patients. The fare changes with the distance, the ambulance type, the crew and the waiting time. We tell you the fare for your trip on the call, before the ambulance is sent.'],
    ['Is the 108 ambulance free?', 'Yes. The 108 government emergency ambulance does not charge the patient in states that run it. In a life-threatening emergency, call 108 or 112 first and use whichever ambulance reaches sooner.'],
    ['Why does an ICU ambulance cost more than a basic one?', 'It carries a ventilator, a cardiac monitor, infusion pumps and more oxygen, and trained critical-care staff must travel with the patient. You are paying for the equipment and the people, not only the vehicle.'],
    ['Does insurance pay for an ambulance?', 'Many health policies cover some ambulance charges, often with a limit. Ask your insurer or the hospital insurance desk, and keep the bill, the discharge summary and the referral letter.'],
  ],
  'related' => ['bls-vs-als-vs-icu-ambulance', 'how-to-call-ambulance-delhi-ncr', 'when-patient-needs-ventilator-ambulance-vs-icu'],
  'services' => ['book', 'patient-transfer', 'icu', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Families usually ask two things on the first call: "Is an ambulance free?" and "How much will it be?" The second answer is hard to give in one word, because the fare depends on the patient as much as on the road. Here is what goes into it.</p>
<div class="callout callout-info"><strong>In a life-threatening emergency, do not compare fares.</strong> Call 112 or 108, call us on <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>, and use whichever ambulance reaches first.</div>
<h2>What changes the fare</h2>
<div class="table-wrap"><table><thead><tr><th>Factor</th><th>Why it matters</th></tr></thead><tbody>
<tr><td><strong>Distance</strong></td><td>Fuel, driver time and the empty return journey are part of a long trip.</td></tr>
<tr><td><strong>Type of ambulance</strong></td><td>A <a href="<?= link_to('bls') ?>">basic ambulance</a> has oxygen and a stretcher. An <a href="<?= link_to('icu') ?>">ICU ambulance</a> has a ventilator, monitor and pumps.</td></tr>
<tr><td><strong>Crew</strong></td><td>An attendant, a paramedic and a doctor are different levels of care.</td></tr>
<tr><td><strong>Waiting</strong></td><td>Discharge papers, scans and OPD visits can hold the vehicle for hours.</td></tr>
<tr><td><strong>Oxygen use</strong></td><td>A patient on high flow can empty several cylinders on a long road.</td></tr>
<tr><td><strong>Tolls, parking and permits</strong></td><td>These are small on a city trip and noticeable on an interstate one.</td></tr>
<tr><td><strong>Pickup point</strong></td><td>Stairs without a lift may need extra people to carry the stretcher.</td></tr></tbody></table></div>
<h2>Compare the same thing, not two different things</h2>
<p>A low quote and a high quote are often for different vehicles. One may be a van with a stretcher and one small cylinder. The other may be a full ICU ambulance with a trained crew. Before comparing, write down the type, the crew and what is included for each.</p>
<p>If you are not sure which one the patient needs, ask the treating doctor for one line in writing, such as "to be shifted in ICU ambulance with ventilator". Our guide to <a href="<?= post_url('bls-vs-als-vs-icu-ambulance') ?>">BLS, ALS and ICU ambulances</a> explains the difference.</p>
<h2>What to tell the operator for a correct quote</h2>
<ol><li>Exact pickup, with the hospital ward or the floor and lift details.</li><li>Exact drop, with the hospital name and city.</li><li>The patient's age, weight and main problem.</li><li>Oxygen flow in litres a minute, or ventilator settings if there are any.</li><li>One way or return, and how long the ambulance may have to wait.</li><li>How many family members will travel.</li></ol>
<p>If any of this changes later, the fare can change too. It is better to give the full picture at the start.</p>

<?php inline_cta('book', 'Want to know the fare for your trip?'); ?>

<h2>Signs of a problem</h2>
<ul><li>The operator will not say what equipment is on board.</li><li>The fare is given only after the patient is loaded.</li><li>Someone at the hospital gate pushes you towards one vehicle and will not let you look inside.</li><li>The oxygen gauge is near empty and you are told "it is enough".</li></ul>
<p>You can ask to see the vehicle, the oxygen gauge and the monitor working. A good crew will not mind.</p>
<h2>Keep these papers for a claim</h2>
<p>Ask for a bill with the date, route, vehicle number and type of ambulance. Keep it with the referral letter and discharge summary. If the trip is part of a hospital admission, show the bill to the insurance desk before discharge.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
