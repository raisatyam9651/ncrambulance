<?php
$post = [
  'title' => 'Pneumonia in Older People: Warning Signs Families Miss in Winter',
  'seo_title' => 'Pneumonia in Elderly: Signs Families Miss',
  'description' => 'An older person with pneumonia may have confusion and weakness, not a high fever. Learn the signs and when to call help.',
  'excerpt' => 'In older people, pneumonia can start with confusion, sleepiness or a fall instead of a cough. Spotting it a day earlier matters.',
  'topic' => 'Pneumonia',
  'category' => 'heart-breathing',
  'icon' => 'stethoscope',
  'date' => '2027-01-18',
  'updated' => '2027-01-18',
  'order' => 82,
  'featured' => false,
  'image_alt' => 'Family member checking the breathing and oxygen level of an older person with a chest infection',
  'steps_title' => 'If You Suspect Pneumonia',
  'steps' => [
    'Count the breaths for a full minute while they rest.',
    'Look at the lips and fingertips for a blue or grey colour.',
    'Check the oxygen level and temperature if you can.',
    'Ask simple questions to see if they are confused.',
    'Sit them up, and call an ambulance if they struggle to breathe.',
  ],
  'donts' => [
    'Wait for a high fever before you act',
    'Give leftover antibiotics or cough syrup that makes them sleepy',
    'Feed someone who is drowsy or breathing fast',
  ],
  'faqs' => [
    ['Can an older person have pneumonia without fever?', 'Yes. Some have a normal or even low temperature. New confusion, unusual sleepiness, weakness, poor appetite or a fall may be the first signs.'],
    ['What oxygen level is worrying?', 'For most people a reading of 92% or lower needs urgent medical help. People with long-term lung disease may have a different target set by their doctor. If the person looks unwell, act even if the reading is normal.'],
    ['How fast is too fast for breathing?', 'A resting adult usually takes 12 to 20 breaths a minute. More than 24 at rest is a warning, and 30 or more is an emergency.'],
    ['Can pneumonia be prevented?', 'Vaccines for flu and pneumococcus lower the risk. Ask the doctor which ones suit your parent. Not smoking, clean hands, good mouth care and sitting up to eat also help.'],
  ],
  'related' => ['sudden-breathlessness-first-aid', 'severe-sepsis-warning-signs-elderly-bedridden', 'home-oxygen-cylinder-or-concentrator-safety'],
  'services' => ['als', 'icu', 'ventilator', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>"She only has a cold, she is just sleeping more." Doctors hear this often, a day or two too late. In an older person the usual signs of pneumonia can be weak or missing. The change you notice may be in behaviour, not in the chest.</p>
<div class="callout callout-danger"><strong>Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a> now</strong> if they are struggling to breathe, cannot speak in full sentences, have blue or grey lips, or cannot be woken properly.</div>
<h2>Signs that families often miss</h2>
<ul><li>New confusion, or not knowing the day or the people around.</li><li>Sleeping much more than usual.</li><li>Not eating or drinking.</li><li>A fall, or sudden trouble standing.</li><li>A temperature that is lower than normal.</li><li>Faster breathing, even while resting.</li></ul>
<p>The better-known signs are cough, coloured or blood-stained phlegm, fever, and chest pain when breathing in.</p>
<h2>Three checks you can do at home</h2>
<ol><li><strong>Breathing rate.</strong> Watch the chest and count for one full minute, without telling them.</li><li><strong>Oxygen level.</strong> Warm the finger, remove nail polish and wait for a steady reading.</li><li><strong>Alertness.</strong> Ask their name, where they are and what day it is.</li></ol>
<p>Write down the numbers and the time. The ambulance crew and the doctor will find them useful.</p>
<h2>What to do while you wait</h2>
<ul><li>Help them sit up, with pillows behind the back.</li><li>Loosen tight clothes and keep the room warm but airy.</li><li>If they use home oxygen, keep to the flow the doctor set and tell the crew.</li><li>Give nothing to eat or drink if they are drowsy or very breathless.</li></ul>

<?php inline_cta('als', 'Older parent breathing fast or confused?'); ?>

<h2>Who is at higher risk</h2>
<ul><li>People over 65.</li><li>Those with COPD, asthma, heart disease, diabetes or kidney disease.</li><li>Bedridden patients, and those who choke or cough when eating after a stroke.</li><li>Smokers.</li><li>People on chemotherapy or long-term steroids.</li></ul>
<h2>When it turns into sepsis</h2>
<p>Pneumonia is a common cause of sepsis. Cold or blotchy skin, very little urine, a racing heart and sudden confusion are danger signs. Read our guide to <a href="<?= post_url('severe-sepsis-warning-signs-elderly-bedridden') ?>">sepsis in older patients</a>.</p>
<h2>Caring at home after treatment starts</h2>
<p>If the doctor says that home care is safe, finish the full course of medicine, offer drinks often and help them sit up and move. Check the breathing and oxygen level morning and evening. Go back if they are no better in two to three days, or sooner if they get worse. Feeling tired for some weeks is common, but breathing should improve steadily.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
