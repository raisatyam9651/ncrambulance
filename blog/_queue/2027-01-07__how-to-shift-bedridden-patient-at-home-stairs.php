<?php
$post = [
  'title' => 'How to Move a Bedridden Patient: Bed, Wheelchair and Stairs',
  'seo_title' => 'How to Move a Bedridden Patient Safely',
  'description' => 'Turn, lift and carry a bedridden patient without hurting them or your back. Bed to wheelchair, stairs, and when not to try.',
  'excerpt' => 'Most injuries at home happen during an ordinary lift. Learn the safe way to turn, sit and carry a weak patient, and when to leave them where they are.',
  'topic' => 'Moving a bedridden patient at home',
  'category' => 'be-prepared',
  'icon' => 'bed',
  'date' => '2027-01-07',
  'updated' => '2027-01-07',
  'order' => 71,
  'featured' => false,
  'image_alt' => 'Two carers moving a bedridden patient safely from bed to wheelchair',
  'steps_eyebrow' => 'Quick checklist',
  'steps_title' => 'Safe Moving in 6 Steps',
  'steps' => [
    'Tell the patient what you are going to do, even if they seem drowsy.',
    'Clear the path, lock the wheels and move tubes and bags out of the way.',
    'Get enough people: two for a bed transfer, four for stairs.',
    'Bend your knees, keep your back straight and stay close to the patient.',
    'Move together on a count of three.',
    'Check breathing, pain and tubes before the next step.',
  ],
  'donts' => [
    'Pull the patient by the arms or under the armpits',
    'Move someone after a fall if they have neck, back or hip pain',
    'Carry a patient down the stairs in a bedsheet',
  ],
  'faqs' => [
    ['How often should a bedridden patient be turned?', 'A common routine is every two hours in bed, to prevent bedsores. Some patients need it more often or have a special mattress. Follow the plan given by your doctor or nurse.'],
    ['Can we carry a patient downstairs on a plastic chair?', 'A plastic chair can crack or tip, so avoid it. An ambulance crew can bring a stair chair or a stretcher. Tell them the floor and the width of the stairs when you call.'],
    ['Which side should we help from after a stroke?', 'Stand on the weak side to support it, and place the wheelchair on the strong side so the patient can help. Never pull the weak arm, because the shoulder can come out of its joint.'],
    ['The patient slipped to the floor. Should we lift them?', 'First check for pain in the neck, back or hip, a head injury, or a leg that looks shorter or turned out. If you find any of these, keep them still and warm and call an ambulance.'],
  ],
  'related' => ['elderly-fall-at-home', 'hospital-discharge-checklist-taking-patient-home', 'fracture-first-aid'],
  'services' => ['patient-transfer', 'bls', 'hospital-transfer', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Caring for a parent who cannot get up means lifting them many times a day. A wrong lift can cause a shoulder injury, a skin tear or a fall, and it can hurt the carer's back for months. These methods are for patients whose doctor has said that they may be moved.</p>
<div class="callout callout-danger"><strong>Do not move the patient</strong> after a fall or accident if there is neck or back pain, a possible hip fracture, or loss of feeling in the limbs. Keep them still and call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>. See <a href="<?= post_url('spinal-injury-first-aid') ?>">spinal injury first aid</a>.</div>
<h2>Turning a patient in bed</h2>
<ol><li>Raise the bed or work with your knees bent.</li><li>Cross the patient's far arm over the chest and bend the far knee.</li><li>Place one hand behind the shoulder and one behind the hip.</li><li>Roll the patient towards you slowly, in one piece.</li><li>Put a pillow behind the back and one between the knees.</li></ol>
<p>Look at the heels, hips and tailbone each time. Redness that does not fade is an early bedsore, so tell the doctor.</p>
<h2>Moving up in bed</h2>
<p>Do not drag. Place a folded sheet under the patient from the shoulders to the thighs. One person stands on each side, holds the sheet close to the body, and slides the patient up on a count of three. Dragging tears weak skin.</p>
<h2>Bed to wheelchair</h2>
<ol><li>Place the wheelchair next to the bed, on the patient's stronger side. Lock both wheels.</li><li>Help the patient sit on the edge of the bed. Wait two minutes, as dizziness is common.</li><li>Put the patient's feet flat on the floor, in shoes that do not slip.</li><li>Stand in front with your knees bent. Hold at the waist or a transfer belt, not the arms.</li><li>Stand together, turn with small steps, and lower slowly into the chair.</li></ol>
<p>If the patient cannot take any weight on the legs, two people are needed, or a hoist. Do not try it alone.</p>
<h2>Stairs</h2>
<p>Stairs are where families get into real trouble. The safest choice is a proper stair chair or stretcher with a trained crew. If you call an ambulance, tell them:</p>
<ul><li>the floor, and whether the lift is large enough for a stretcher;</li><li>the width of the stairs and any sharp turn;</li><li>the patient's approximate weight;</li><li>any oxygen, catheter or feeding tube.</li></ul>
<p>Going down, the patient should face forward, with the strongest person below. Stop on every landing.</p>

<?php inline_cta('patient-transfer', 'Need help bringing a patient down the stairs?'); ?>

<h2>Protect the tubes</h2>
<p>Before any move, check the catheter, feeding tube, drip and oxygen line. Keep the urine bag lower than the bladder, but do not let it pull. If a tube comes out, do not push it back. Cover the area with something clean and call the doctor.</p>
<h2>Protect yourself</h2>
<p>If the patient is much heavier than you, wait for help. An injured carer cannot look after anyone. Ask the hospital physiotherapist to watch you do one transfer before discharge. It is the best lesson you can get, and it takes ten minutes.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
