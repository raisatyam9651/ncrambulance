<?php
$post = [
  'title' => 'Sudden Cardiac Arrest at Home or the Gym: Signs vs Heart Attack and Immediate Action',
  'seo_title' => 'Sudden Cardiac Arrest at Home or Gym: CPR Guide',
  'description' => 'Someone suddenly collapses off a treadmill or sofa and stops breathing? Recognise sudden cardiac arrest vs heart attack, grab an AED, and start Hands-Only CPR.',
  'excerpt' => 'Unlike a heart attack where the patient is usually awake complaining of chest pressure, sudden cardiac arrest kills in minutes with zero pulse and no warning breaths. Every second counts.',
  'topic' => 'Sudden cardiac arrest gym home first aid, cardiac arrest vs heart attack India, AED CPR emergency response',
  'category' => 'heart-breathing',
  'icon' => 'heart-pulse',
  'date' => '2026-12-16',
  'updated' => '2026-12-16',
  'order' => 49,
  'featured' => false,
  'image_alt' => 'Bystander performing hard fast Hands-Only CPR compressions after someone collapsed at home or a fitness studio',
  'steps_title' => '5 Minutes That Save a Collapsed Person',
  'steps' => [
    'Tap shoulders firmly and shout loudly — check for zero response and zero normal breathing (10 sec max).',
    'Note: occasional loud gasping or snorting sounds ("agonal gasps") are NOT real breathing — start CPR!',
    'Tell one person specifically: "Call 7317564794 for a cardiac ambulance AND grab the gym/mall AED now!"',
    'Push hard and fast straight down 5–6 cm in the centre of the chest at 100–120 beats per minute.',
    'Turn on the AED the second it arrives, stick pads as shown, and continue CPR with zero long pauses.',
  ],
  'donts' => [
    'Wait to see if a motionless victim wakes up after splashing cold water or fanning faces',
    'Waste time searching endlessly for a faint wrist pulse (check 10s responsiveness + breathing only)',
    'Rub feet, push spoons into clenched teeth or drive upright inside an auto instead of doing CPR',
  ],
  'faqs' => [
    ['What is the exact difference between a Heart Attack and Sudden Cardiac Arrest?', 'A heart attack is a "plumbing problem": a blocked artery chokes heart muscle blood flow, usually leaving the person awake with tight chest pressure, sweating, or arm pain. Sudden cardiac arrest is an "electrical short-circuit": the heart suddenly quivers chaotically (ventricular fibrillation) and stops pumping blood altogether — causing instant collapse, zero pulse, and stopped breathing within seconds.'],
    ['Why do collapsed cardiac arrest victims sometimes make weird snoring or gasping noises?', 'These are "agonal gasps" — brainstem reflexes occurring during early cardiac arrest when oxygen hits zero. Families frequently mistake 2–3 noisy throat gasps as "he is still breathing" and delay CPR by 4 fatal minutes! If the chest isn’t rising steadily with regular breaths, start CPR immediately.'],
    ['Does every neighbourhood gym, corporate office or metro station have an AED now?', 'Major shopping malls, airports, DMRC metro stations, corporate offices, hotels, and modern gyms increasingly keep wall-mounted AEDs (Automated External Defibrillators). Always shout for an AED immediately — it gives simple voice prompts in English/Hindi and NEVER shocks someone whose heart does not need a shock!'],
    ['Can a single bystander break ribs during CPR — and should you stop if you hear a crack?', 'Correct chest compressions push 5–6 cm straight down over the breastbone; cartilage clicks or hairline rib cracks occasionally happen in older adults. Never slow down or stop! A bruised or cracked rib heals cleanly in weeks — stopping compressions guarantees irreversible brain death in 4–6 minutes.'],
    ['Why call a Cardiac / ICU ambulance instead of rushing to a clinic in a car?', 'Moving a pulseless person into a lift and car backseat stops continuous chest compressions cleanly and removes defibrillation readiness. Continue steady CPR on the flat hard floor while our cardiac/ALS ambulance rushes straight up with an advanced biphasic defibrillator and airway drugs.'],
  ],
  'related' => ['how-to-do-cpr', 'how-to-use-aed-defibrillator', 'heart-attack-first-aid'],
  'services' => ['cardiac', 'icu', 'als', 'emergency'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Over the last few years, sudden cardiac collapse on gym treadmills, wedding dance floors, badminton courts, and living room sofas has shocked families across India. In almost every tragic video or home story, the pattern repeats painfully: onlookers rush to lift the limp person upright onto a sofa, slap their cheeks, fetch water, or carry them straight down four flights of stairs in arms — wasting the exact 4-minute oxygen window when Hands-Only CPR keeps the brain alive.</p>

<div class="callout callout-danger">
  <strong>Unresponsive + not breathing normally = Cardiac Arrest until proven otherwise:</strong> Every minute without chest compressions cuts survival by ~10%. Start Hands-Only CPR on a hard flat surface immediately while someone dials <a href="tel:<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a> for a <a href="<?= link_to('cardiac') ?>">Cardiac / ALS ambulance</a> and hunts for any nearby AED.
</div>

<h2 id="heart-attack-vs-arrest">Plumbing vs Electricity: Why Both Are Different (And Linked)</h2>
<p>People often swap the two terms casually, but bystanders act differently depending on which happens first:</p>
<ul>
  <li><strong>Heart Attack (Circulation blockage):</strong> An artery feeds heart muscle poorly. The patient stays <strong>conscious, sweaty, and in pain</strong>. First aid means resting calmly sitting up, loosening collar buttons, checking for aspirin advice, and rushing via cardiac ambulance (<a href="<?= post_url('heart-attack-first-aid') ?>">heart attack first aid guide</a>).</li>
  <li><strong>Sudden Cardiac Arrest (Electrical collapse):</strong> Heart rhythm turns erratic and stops pumping entirely. The patient drops abruptly to the floor <strong>unresponsive, pulseless, and not breathing properly</strong>. First aid is immediate continuous <strong>chest compressions + early defibrillation (AED)</strong>. Note: an untreated heart attack can deteriorate suddenly into cardiac arrest at any second!</li>
</ul>

<h2 id="three-step-check">The 10-Second Check &amp; Action Plan</h2>
<ol>
  <li><strong>Check response firmly:</strong> Tap both collarbones hard and ask loudly, <em>"Hello! Are you okay?"</em></li>
  <li><strong>Watch the chest for no more than 10 seconds:</strong> Look for steady rhythmic chest rises. <strong>Do not confuse faint irregular gasps ("fish-out-of-water breaths") with real breathing</strong> — agonal gasps are a classic early warning of cardiac arrest!</li>
  <li><strong>Assign exact roles out loud:</strong> Point straight at two bystanders: <em>"You call <?= BLOG_PHONE ?> on speakerphone and say 'cardiac arrest at [Landmark] — send cardiac/AED ambulance!'"</em> Point to another: <em>"You run to gym reception/security desk and bring the AED machine now!"</em></li>
  <li><strong>Start Hands-Only CPR on the hard floor immediately:</strong> Kneel straight beside the chest, heel of one hand dead-centre between nipples on the lower half of the breastbone, other hand locked cleanly on top, elbows locked straight. Push hard <strong>5–6 cm deep</strong> and let the chest spring ALL the way back up between beats at <strong>100–120 pushes per minute</strong> (the beat of "Stayin' Alive" or fast rhythmic counting). Read our detailed <a href="<?= post_url('how-to-do-cpr') ?>">step-by-step CPR technique</a>.</li>
  <li><strong>Apply the AED the moment it lands beside you:</strong> Keep pumping while someone opens the box, powers it on, and sticks bare-skin pads cleanly onto the right upper chest and left lower ribs. Step back ONLY when the machine announces <em>"Analysing rhythm / Clear, deliver shock"</em> — then immediately resume compressions! See <a href="<?= post_url('how-to-use-aed-defibrillator') ?>">how an AED works</a>.</li>
</ol>

<?php inline_cta('Need a Cardiac Ambulance with Defibrillator & Monitor?', 'Rapid emergency cardiac & ICU ambulances ready 24/7 across Delhi NCR. Call ' . BLOG_PHONE . ' now.'); ?>

<h2 id="gym-and-home-tips">Special Caution at Gyms, Morning Walks &amp; Home Bedrooms</h2>
<div class="do-dont">
  <div class="do">
    <h3>Saves Brain Function</h3>
    <ul>
      <li>Keep the victim flat on a solid floor (mattresses absorb compression depth — pull gently onto firm floor!).</li>
      <li>Switch compressors smoothly every 2 minutes if a second helper is present so depth doesn't tire and shrink.</li>
      <li>Check all gates and gym elevators early so our stretcher team reaches the victim unobstructed.</li>
    </ul>
  </div>
  <div class="dont">
    <h3>Wastes Fatal Minutes</h3>
    <ul>
      <li>Never splash water onto faces, massage palms, smell crushed onions, or wait for family elders before starting CPR.</li>
      <li>Never pack a pulseless patient upright into a back car seat unless a trained helper is compressing cleanly along a long isolated highway where no ambulance exists.</li>
      <li>Never touch or shock the victim while metal jewellery or wet gym sweat puddles cross chest pads — quickly towel-wipe a sweaty gym chest dry before sticking AED pads!</li>
    </ul>
  </div>
</div>

<p>Even if the gym or family doesn't hold an AED on site, uninterrupted bystander Hands-Only CPR doubles or triples survival odds until our <a href="<?= link_to('als') ?>">ALS</a> / <a href="<?= link_to('cardiac') ?>">cardiac ambulance</a> arrives carrying a defibrillator, bag-valve oxygen mask, and resuscitation team. Keep <a href="tel:<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a> on speed dial.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
