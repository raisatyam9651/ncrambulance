<?php
$post = [
  'title' => 'No ICU Bed Available? What Families Can Do Next',
  'seo_title' => 'No ICU Bed Available? What to Do Next',
  'description' => 'The hospital says there is no ICU bed. How to keep the patient safe, search faster, and confirm a bed before you move.',
  'excerpt' => 'Hearing "no bed" is frightening. The answer is rarely to drive from gate to gate. Keep the patient where help is, and search by phone.',
  'topic' => 'Finding an ICU bed',
  'category' => 'be-prepared',
  'icon' => 'hospital',
  'date' => '2027-02-18',
  'updated' => '2027-02-18',
  'order' => 76,
  'featured' => false,
  'image_alt' => 'Family member phoning hospitals to find an ICU bed for a patient',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'When You Hear "No Bed"',
  'steps' => [
    'Ask the doctor to stabilise the patient first.',
    'Ask what the patient needs: ICU, ventilator, dialysis or surgery.',
    'Split the work: one stays with the patient, two make calls.',
    'Call the emergency desk of each hospital with the same short summary.',
    'Get the name of the person who confirms the bed, and the time.',
    'Book an ambulance that matches the patient, then move.',
  ],
  'donts' => [
    'Take an unstable patient from hospital to hospital in a car',
    'Leave before the new hospital has confirmed the bed',
    'Pay a stranger who offers to arrange a bed',
  ],
  'faqs' => [
    ['Can a hospital refuse an emergency patient because there is no bed?', 'The Supreme Court has held that government hospitals have a duty to give timely emergency treatment. A full hospital may still have to refer the patient once first treatment is given. Ask for first treatment and a written referral.'],
    ['How long does a confirmed bed stay reserved?', 'Often only for a short time. Ask the hospital directly, and tell them when the ambulance is leaving and when it should arrive.'],
    ['Can the patient wait in the ambulance outside a hospital?', 'It is not a good plan. Oxygen and battery are limited, and the ambulance is not a ward. Confirm the bed first.'],
    ['Can you find us an ICU bed?', 'We arrange the ambulance, not the bed. Only the hospital can confirm a bed. If you tell us the hospital, we can plan the right ambulance and crew.'],
  ],
  'related' => ['how-to-safely-shift-icu-ventilator-patient-between-hospitals', 'when-patient-needs-ventilator-ambulance-vs-icu', 'golden-hour-emergency'],
  'services' => ['icu', 'ventilator', 'hospital-transfer', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>It can happen in any city, at any hospital: the doctor says the patient needs an ICU, and then says there is no bed. Many families put the patient in the first vehicle they find and start driving. That journey, without a confirmed destination, is one of the most dangerous parts of the illness.</p>
<h2>First, keep the patient safe where they are</h2>
<p>An emergency room without a free ICU bed still has oxygen, drips, monitors and doctors. A car has none of these. Ask the team:</p>
<ul><li>Can you treat and stabilise the patient here while we search?</li><li>Is the patient fit to be moved now?</li><li>Which kind of ambulance and crew are needed?</li><li>Can you call another hospital, doctor to doctor?</li></ul>
<p>The last question matters most. A call from a doctor gets a clearer answer than a call from a relative.</p>
<h2>Prepare a 20-second summary</h2>
<p>You will repeat it many times, so write it down:</p>
<div class="callout callout-info">"Male, 62. Pneumonia. On 10 litres of oxygen, saturation 90. Awake. Needs an ICU bed with ventilator support. Now at the district hospital. Do you have a bed, and who can confirm it?"</div>
<h2>Where to search</h2>
<ol><li>Other government medical colleges and district hospitals nearby.</li><li>Private hospitals with an ICU. Ask about the deposit, insurance and Ayushman card at the same time.</li><li>Specialist hospitals, if the problem is only heart, brain, kidney or cancer.</li><li>The next city, if the doctor says the patient can travel.</li></ol>
<p>Use one shared list, so that two people do not call the same place. Note the time of each call, because beds open up after morning rounds and discharges.</p>
<h2>Confirm the bed properly</h2>
<ul><li>Type of bed: ICU, HDU or ward.</li><li>Is a ventilator available, if one is needed?</li><li>Name and number of the doctor or desk that confirmed it.</li><li>How long will it be held?</li><li>Which gate should the ambulance use?</li></ul>
<h2>Move with the right ambulance</h2>
<p>A patient who needs an ICU bed usually needs an <a href="<?= link_to('icu') ?>">ICU ambulance</a> too. One who cannot breathe alone needs a <a href="<?= link_to('ventilator') ?>">ventilator ambulance</a>. Our guide on <a href="<?= post_url('how-to-safely-shift-icu-ventilator-patient-between-hospitals') ?>">shifting an ICU patient between hospitals</a> explains the handover.</p>

<?php inline_cta('icu', 'Bed confirmed? Get the right ambulance'); ?>

<h2>If the patient gets worse during the search</h2>
<p>Stop searching and tell the doctor at once. New confusion, blue lips, very fast breathing, a falling blood pressure or a drop in oxygen needs treatment first. The bed can wait. The patient cannot.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
