<?php
$post = [
  'title' => 'Hospital Discharge Checklist: Taking a Patient Home Safely',
  'seo_title' => 'Hospital Discharge Checklist for Families',
  'description' => 'Papers, medicines, equipment and questions to settle before a patient leaves hospital, and how to choose the ride home.',
  'excerpt' => 'Discharge day moves fast. Use this list to leave with the right papers, medicines and transport, and without a second trip back.',
  'topic' => 'Hospital discharge planning',
  'category' => 'be-prepared',
  'icon' => 'clipboard-check',
  'date' => '2027-02-22',
  'updated' => '2027-02-22',
  'order' => 77,
  'featured' => false,
  'image_alt' => 'Hospital discharge checklist with papers, medicines and transport for a patient going home',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Before You Leave the Ward',
  'steps' => [
    'Read the discharge summary and check the name, diagnosis and medicines.',
    'Ask a nurse to explain each medicine: dose, time and how many days.',
    'Collect all films, reports and the follow-up date.',
    'Learn the care you must do at home, and do it once in front of the nurse.',
    'Set up the bed, oxygen and toilet arrangement at home first.',
    'Book transport that suits the patient, not only the distance.',
  ],
  'donts' => [
    'Leave without knowing which warning signs mean "come back at once"',
    'Take a patient with a fresh operation or on oxygen home in a car without asking the doctor',
    'Stop or change a medicine because the patient looks better',
  ],
  'faqs' => [
    ['Does every discharged patient need an ambulance?', 'No. A patient who can sit, walk a few steps and breathe comfortably can often go by car. Ask the doctor if the patient must lie flat, needs oxygen, has a new fracture or operation, or is confused or very weak.'],
    ['What if we want to leave against medical advice?', 'Ask the doctor to explain the risk in plain words, and ask if a transfer to another hospital is possible instead. If you still leave, take a written summary, the medicines and a clear plan for emergency care.'],
    ['Can the ambulance crew bring the patient up the stairs?', 'Tell us the floor, the width of the stairs and whether there is a lift when you book. Carrying a patient on a narrow staircase needs planning and sometimes extra people.'],
    ['How soon should we book the ambulance?', 'Book when the doctor confirms discharge, but fix the pickup time only after billing starts. Billing and paperwork often take longer than families expect, and waiting time may be added to the fare.'],
  ],
  'related' => ['ambulance-fare-how-it-is-decided', 'elderly-fall-at-home', 'long-distance-oxygen-patient-highway-ambulance-transfer'],
  'services' => ['patient-transfer', 'bls', 'hospital-transfer', 'book'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Families wait days for the word "discharge", and then everything happens in two hours: bills, files, medicines, relatives, the vehicle. Things get missed. This checklist follows the order in which they usually come up.</p>
<div class="callout callout-info"><strong>Best time to start:</strong> the evening before. Ask the doctor on the last round, "If tomorrow is discharge, what will the patient need at home?"</div>
<h2>1. Papers to collect</h2>
<ul><li>Discharge summary, signed, with the diagnosis and treatment given.</li><li>Lab reports, and the films or CD of X-ray, CT and MRI.</li><li>Prescription with doses written clearly.</li><li>Follow-up date, department and the doctor's name.</li><li>Final bill and receipts, and insurance papers if there is a claim.</li><li>Fitness or travel advice in writing, if the home is in another city.</li></ul>
<p>Take a phone photo of every page. Papers get lost on the way home more often than you would think.</p>
<h2>2. Questions to ask the doctor</h2>
<ol><li>Which medicines are new, and which old ones should stop?</li><li>What can the patient eat, and is swallowing safe?</li><li>Can the patient walk, climb stairs or use a normal toilet?</li><li>How do we care for the wound, catheter or feeding tube?</li><li>Which warning signs mean we should return at once?</li><li>Whom do we call at night?</li></ol>
<h2>3. Prepare the home first</h2>
<p>Do this before the patient leaves the ward, not after they arrive.</p>
<ul><li>A bed on the ground floor if stairs are difficult, with space on both sides.</li><li>A light, a phone and water within reach.</li><li>Oxygen or suction equipment installed and tested, if advised. Keep a full backup cylinder for power cuts.</li><li>No loose rugs or wires on the way to the toilet. Many patients <a href="<?= post_url('elderly-fall-at-home') ?>">fall in the first week</a>.</li></ul>
<h2>4. Choose the ride home</h2>
<div class="table-wrap"><table><thead><tr><th>Patient's condition</th><th>Usually suitable</th></tr></thead><tbody>
<tr><td>Can sit and walk with help</td><td>Car, with the doctor's agreement</td></tr>
<tr><td>Must lie flat, or is very weak</td><td><a href="<?= link_to('patient-transfer') ?>">Patient transport ambulance</a></td></tr>
<tr><td>Needs low-flow oxygen but is stable</td><td><a href="<?= link_to('bls') ?>">BLS ambulance</a></td></tr>
<tr><td>Needs a monitor, drips or a ventilator</td><td><a href="<?= link_to('icu') ?>">ICU ambulance</a> with a trained crew</td></tr></tbody></table></div>
<p>Going home from Delhi to Bihar or Uttar Pradesh? Our page on <a href="/ambulance/delhi/">ambulances from Delhi hospitals</a> covers the long-distance journey.</p>

<?php inline_cta('patient-transfer', 'Discharge fixed? Book the ride home'); ?>

<h2>5. The first 48 hours at home</h2>
<p>Write the medicine times on one sheet and stick it near the bed. Check on the patient at night. Call the hospital, or an ambulance if it is serious, for fresh bleeding, breathing trouble, high fever, new confusion, severe pain, fainting, or if the patient has passed very little urine.</p>
<p>For chest pain, stroke signs or an unconscious patient, do not wait for the follow-up date. Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
