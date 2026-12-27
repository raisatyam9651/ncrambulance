<?php
$post = [
  'title' => 'Dialysis Patients: Safe Travel, Missed Sessions and Fistula Bleeding',
  'seo_title' => 'Dialysis Patient Travel and Emergency Signs',
  'description' => 'How to get a dialysis patient to sessions safely, the danger signs after a missed session, and how to stop fistula bleeding.',
  'excerpt' => 'Dialysis means many trips a week, often with a tired patient. Plan the rides, and learn the two emergencies every family should know.',
  'topic' => 'Dialysis patient transport',
  'category' => 'be-prepared',
  'icon' => 'droplets',
  'date' => '2027-01-19',
  'updated' => '2027-01-19',
  'order' => 83,
  'featured' => false,
  'image_alt' => 'Dialysis patient being helped from a wheelchair into a patient transport ambulance',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'A Safe Dialysis Day',
  'steps' => [
    'Fix the ride both ways, not only to the centre.',
    'Carry the dialysis record, medicines and a warm layer.',
    'Keep the fistula arm free: no tight sleeve, watch or bag.',
    'After dialysis, sit for a while and stand up slowly.',
    'Check the needle site for bleeding before you leave.',
    'Know the date and place of the next session.',
  ],
  'donts' => [
    'Skip a session because the patient feels fine',
    'Let anyone take blood pressure or blood from the fistula arm',
    'Wrap a towel around a bleeding fistula instead of pressing on the exact spot',
  ],
  'faqs' => [
    ['What if we miss one dialysis session?', 'Call the dialysis unit the same day and ask for the next free slot. Ask what to eat and how much to drink until then. Breathlessness, chest pain, weakness or a strange heartbeat need a hospital at once.'],
    ['Can a dialysis patient travel to another city?', 'Often yes, with planning. Book sessions at a centre in the other city before you leave, and carry recent reports, including virus test reports, which most centres ask for.'],
    ['Does every patient need an ambulance for dialysis?', 'No. Many go by car or auto. An ambulance is useful for patients who cannot sit, need oxygen, are very weak after sessions, or live on an upper floor without a lift.'],
    ['What does a healthy fistula feel like?', 'Many patients can feel a gentle buzz over it. Your unit will show you how to check. If the buzz stops, or the area is hot, red or painful, call the unit straight away.'],
  ],
  'related' => ['how-to-stop-severe-bleeding', 'how-to-shift-bedridden-patient-at-home-stairs', 'ambulance-fare-how-it-is-decided'],
  'services' => ['patient-transfer', 'bls', 'als', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Most patients on haemodialysis travel to a centre two or three times a week, for months or years. The treatment is planned, but the journey often is not. A missed ride can become a missed session, and that can become an emergency.</p>
<div class="callout callout-danger"><strong>Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a></strong> for heavy bleeding from the fistula, severe breathlessness, chest pain, fainting, or a very slow or irregular heartbeat.</div>
<h2>Emergency 1: the fistula is bleeding heavily</h2>
<p>This is rare, but blood can be lost very fast. Act at once:</p>
<ol><li>Press firmly on the exact bleeding point with a thumb or two fingers, over a small clean dressing. Do not lose time looking for one.</li><li>Do not use a towel or a thick pad. It spreads the pressure and hides the spot.</li><li>Shout for help. Someone else should call the ambulance and say "bleeding from a dialysis fistula".</li><li>Lie the patient down and raise the arm.</li><li>Keep pressing until the crew takes over. It may need more pressure than you expect.</li></ol>
<p>Even if it stops, the patient must be checked in hospital. General steps are in <a href="<?= post_url('how-to-stop-severe-bleeding') ?>">how to stop severe bleeding</a>.</p>
<h2>Emergency 2: danger signs after a missed session</h2>
<p>Without dialysis, water and potassium build up. High potassium can stop the heart with little warning.</p>
<ul><li>Breathlessness, or being unable to lie flat.</li><li>Fast swelling of the legs, face or tummy.</li><li>Weak or heavy muscles.</li><li>Chest pain, or a slow or irregular heartbeat.</li><li>Confusion or unusual sleepiness.</li></ul>
<p>Go to a hospital that has dialysis. Tell them the date of the last session as soon as you arrive.</p>

<?php inline_cta('patient-transfer', 'Regular rides to dialysis?'); ?>

<h2>Planning the regular ride</h2>
<div class="table-wrap"><table><thead><tr><th>Patient</th><th>Usually suitable</th></tr></thead><tbody>
<tr><td>Walks and sits well</td><td>Car, with someone along for the return</td></tr>
<tr><td>Needs a wheelchair or help on stairs</td><td><a href="<?= link_to('patient-transfer') ?>">Patient transport</a> with an attendant</td></tr>
<tr><td>Must lie flat or needs oxygen</td><td><a href="<?= link_to('bls') ?>">BLS ambulance</a></td></tr>
<tr><td>Unstable, or in intensive care</td><td><a href="<?= link_to('icu') ?>">ICU ambulance</a></td></tr></tbody></table></div>
<p>Ask for a fixed plan for the whole month, with the same pickup time. Sessions can end late, so ask how waiting is handled before you agree.</p>
<h2>After the session</h2>
<p>Low blood pressure, cramps and tiredness are common. Let the patient rest before standing. If they feel faint, lay them down and raise the legs, and tell the dialysis staff before you leave the building.</p>
<h2>Keep this card in the wallet</h2>
<ul><li>Name, age and blood group.</li><li>Dialysis centre and phone number.</li><li>Days of dialysis and dry weight.</li><li>Fistula side: "No BP or needles in the left (or right) arm".</li><li>Medicines and allergies.</li></ul>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
