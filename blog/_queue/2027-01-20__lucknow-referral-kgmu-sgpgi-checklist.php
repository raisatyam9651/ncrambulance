<?php
$post = [
  'title' => 'Referred to Lucknow? How to Prepare for KGMU, SGPGI or RMLIMS',
  'seo_title' => 'Referred to Lucknow: KGMU, SGPGI Checklist',
  'description' => 'Referred from a UP district to KGMU, SGPGI or Lohia Institute? Papers, the right building, and what to confirm first.',
  'excerpt' => 'Lucknow has several big hospitals, on different sides of the city. Confirm the right one before the patient leaves the district.',
  'topic' => 'Referral to Lucknow hospitals',
  'category' => 'be-prepared',
  'icon' => 'building-2',
  'date' => '2027-01-20',
  'updated' => '2027-01-20',
  'order' => 84,
  'featured' => false,
  'image_alt' => 'Referral papers and a road map for a patient going to a Lucknow hospital',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Before You Leave for Lucknow',
  'steps' => [
    'Get the hospital and department written on the referral.',
    'Ask the doctor to call the receiving hospital about a bed.',
    'Check if it is OPD, emergency or trauma.',
    'Put reports, films and ID in one folder.',
    'Tell the driver the building and road, not only "KGMU" or "PGI".',
    'Keep a second hospital in mind.',
  ],
  'donts' => [
    'Leave an unstable patient\'s first treatment for later',
    'Assume that SGPGI and KGMU are close to each other',
    'Pay anyone outside the gate for a bed or an early number',
  ],
  'faqs' => [
    ['Is a referral letter enough to get a bed?', 'No. The hospital decides after it sees the patient and checks for a bed. A call from one doctor to another before you leave gives the clearest answer.'],
    ['How do I book an OPD appointment?', 'KGMU appointments are offered through the national online registration system at ors.gov.in. SGPGI has its own registration, with details on its website. Steps and timings change, so confirm on the hospital\'s official site or by phone.'],
    ['Where should a road accident patient go?', 'To the nearest hospital first, to control bleeding and protect the airway. For trauma care in Lucknow, KGMU has a trauma centre in the Chowk area, and SGPGI has an Apex Trauma Centre on Raebareli Road.'],
    ['How long does it take to reach Lucknow?', 'It depends on the district and the road. Our Lucknow route pages show the distance and a planning time for each district, with a patient on board.'],
  ],
  'related' => ['aiims-delhi-referral-documents-checklist', 'no-icu-bed-available-what-families-can-do', 'how-to-safely-shift-icu-ventilator-patient-between-hospitals'],
  'services' => ['hospital-transfer', 'icu', 'patient-transfer', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>For patients in Gorakhpur, Varanasi, Prayagraj, Bahraich, Gonda and many other districts, Lucknow is the nearest city with the full range of specialist care. The usual problem is not the road. It is reaching the wrong building, without the right paper.</p>
<div class="callout callout-info"><strong>If the patient is unstable,</strong> the nearest hospital comes first. Ask for treatment there, and move when the doctor says it is safe. For help call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</div>
<h2>Know which side of the city</h2>
<div class="table-wrap"><table><thead><tr><th>Hospital</th><th>Area</th></tr></thead><tbody>
<tr><td><strong>KGMU</strong> and its trauma centre</td><td>Chowk, old Lucknow</td></tr>
<tr><td><strong>SGPGI</strong></td><td>Raebareli Road, south Lucknow</td></tr>
<tr><td><strong>SGPGI Apex Trauma Centre</strong></td><td>Vrindavan Yojana, Raebareli Road</td></tr>
<tr><td><strong>Dr Ram Manohar Lohia Institute (RMLIMS)</strong></td><td>Vibhuti Khand, Gomti Nagar</td></tr>
<tr><td><strong>Kalyan Singh Cancer Institute</strong></td><td>CG City, Sultanpur Road</td></tr></tbody></table></div>
<p>People say "PGI" for SGPGI and "Medical College" for KGMU. Crossing the city between them takes time in traffic, so confirm the name before you start. Our <a href="/ambulance/uttar-pradesh/ambulance-to-lucknow/">Lucknow route guide</a> lists more hospitals by area, and which side you enter from.</p>
<h2>OPD, emergency or trauma?</h2>
<ul><li><strong>OPD:</strong> for patients who can wait. Book first, and reach the city the evening before.</li><li><strong>Emergency:</strong> for stroke, heart attack, severe breathing trouble or heavy bleeding. No appointment is needed.</li><li><strong>Trauma centre:</strong> for accidents, falls from a height and serious injuries.</li></ul>
<h2>Papers to carry</h2>
<ol><li>Referral letter with the reason, the department and the treatment given.</li><li>Discharge summary or bed-head notes from the first hospital.</li><li>CT, MRI and X-ray films or CD.</li><li>Latest blood reports and blood group.</li><li>Photo ID, Ayushman card if you have one, and some cash.</li><li>For an accident, the medico-legal papers from the first hospital.</li></ol>
<h2>Choose the ambulance by the patient's condition</h2>
<p>Ask the doctor to write the type of ambulance needed. A stable patient may only need a stretcher and oxygen. A patient on a ventilator or heart medicines through a pump needs an <a href="<?= link_to('icu') ?>">ICU ambulance</a> with a trained crew. The 108 service may also move emergency patients between government hospitals, so ask the district hospital about it.</p>

<?php inline_cta('hospital-transfer', 'Going to a Lucknow hospital?'); ?>

<h2>Popular routes</h2>
<ul><li><a href="/ambulance/uttar-pradesh/gorakhpur-to-lucknow-ambulance/">Gorakhpur to Lucknow</a></li><li><a href="/ambulance/uttar-pradesh/varanasi-to-lucknow-ambulance/">Varanasi to Lucknow</a></li><li><a href="/ambulance/uttar-pradesh/prayagraj-to-lucknow-ambulance/">Prayagraj to Lucknow</a></li></ul>
<h2>If there is no bed</h2>
<p>Do not start driving from gate to gate. Ask the emergency doctor to stabilise the patient and to write a referral. Then make the calls. Our guide on <a href="<?= post_url('no-icu-bed-available-what-families-can-do') ?>">what to do when there is no ICU bed</a> gives a script for them.</p>
<h2>Plan the family's stay</h2>
<p>One relative should stay with the patient and one should handle papers and medicines. Carry warm clothes, a phone charger and a list of numbers on paper. Ask at the hospital enquiry desk about official places to stay for attendants.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
