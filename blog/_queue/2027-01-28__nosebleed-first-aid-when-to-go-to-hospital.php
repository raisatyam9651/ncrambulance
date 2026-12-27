<?php
$post = [
  'title' => 'Nosebleed First Aid: How to Stop It and When to Go to Hospital',
  'seo_title' => 'Nosebleed First Aid: How to Stop It Safely',
  'description' => 'Lean forward, pinch the soft part of the nose and wait 10 to 15 minutes. Learn when a nosebleed needs a hospital.',
  'excerpt' => 'Most people tilt the head back. That is the wrong way. Here is how to stop a nosebleed, and the signs that need a doctor.',
  'topic' => 'Nosebleed',
  'category' => 'medical-emergencies',
  'icon' => 'droplet',
  'date' => '2027-01-28',
  'updated' => '2027-01-28',
  'order' => 70,
  'featured' => false,
  'image_alt' => 'Person sitting and leaning forward while pinching the soft part of the nose to stop a nosebleed',
  'steps_title' => 'Stop a Nosebleed in 5 Steps',
  'steps' => [
    'Sit up and lean forward, with the mouth open.',
    'Pinch the soft part of the nose, just above the nostrils.',
    'Keep pinching for 10 to 15 minutes without letting go to check.',
    'Breathe through the mouth and spit out any blood.',
    'If it has not stopped after 15 minutes, go to a hospital.',
  ],
  'donts' => [
    'Tilt the head back or lie flat',
    'Push cotton or tissue deep into the nose',
    'Blow or pick the nose for a day after it stops',
  ],
  'faqs' => [
    ['Why should I not tilt my head back?', 'The blood runs down the throat. It can cause choking or vomiting, and it hides how much blood is being lost.'],
    ['Is a nosebleed a sign of high blood pressure?', 'Not by itself. Dry air, nose picking, a cold and injury are more common causes. If the person has high blood pressure, check it once the bleeding stops and tell the doctor if it is high.'],
    ['My father takes a blood thinner. Is a nosebleed more serious?', 'It can be. Bleeding may take longer to stop. Start pinching the nose, call the doctor early, and go to a hospital if it is heavy or lasts more than 10 to 15 minutes. Do not stop the medicine without advice.'],
    ['My child gets nosebleeds every winter. What can I do?', 'Keep the nails short, discourage nose picking and keep the room from getting too dry. See a doctor if they happen often, or if the child also bruises easily.'],
  ],
  'related' => ['how-to-stop-severe-bleeding', 'hypertensive-crisis-dangerously-high-bp-emergency', 'head-injury-first-aid'],
  'services' => ['emergency', 'bls', 'als', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Nosebleeds are common in winter, when the air is dry and rooms are heated. They look alarming, but most stop at home with one simple action done properly: a firm pinch, held long enough.</p>
<div class="callout callout-danger"><strong>Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a></strong> if the bleeding is very heavy, the person feels faint or has trouble breathing, or the bleeding began after a blow to the head.</div>
<h2>The right way to pinch</h2>
<p>Do not press on the hard, bony part at the top. That does nothing. Use your thumb and finger to close the soft lower part of the nose completely. Look at a clock and hold for a full 10 to 15 minutes. Most people let go after two, and the clot breaks.</p>
<p>A cold pack on the bridge of the nose may feel good, but the pinch is what stops the bleeding.</p>
<h2>When to go to a hospital</h2>
<ul><li>It is still bleeding after 10 to 15 minutes of a firm pinch.</li><li>There is a lot of blood, or the person has swallowed blood and is vomiting.</li><li>They feel weak, dizzy or look pale.</li><li>It followed a fall, an accident or a punch to the face.</li><li>They take a blood thinner or have a bleeding disorder.</li><li>The patient is a baby or toddler under two.</li></ul>
<p>After a head injury, clear, watery fluid from the nose can be a sign of a skull fracture. Do not try to block it. Read <a href="<?= post_url('head-injury-first-aid') ?>">head injury first aid</a> and call an ambulance.</p>

<?php inline_cta('emergency', 'Bleeding that will not stop?'); ?>

<h2>After it stops</h2>
<ul><li>Rest, and keep the head higher than the heart.</li><li>Do not blow or pick the nose for 24 hours.</li><li>Avoid hot drinks, alcohol, heavy lifting and hard exercise for a day.</li><li>Sneeze with the mouth open.</li></ul>
<h2>Why it happens</h2>
<p>The front of the nose has many tiny blood vessels close to the surface. Dry air, a cold, allergy sprays, nose picking or a small knock can break them. Bleeding from the back of the nose is less common. It is more often seen in older people and is harder to stop at home.</p>
<h2>Preventing the next one</h2>
<p>Drink enough water, and do not sit close to a room heater. Saline drops can keep the nose moist; ask your doctor or chemist which to use. If nosebleeds come back often, see an ENT doctor. The cause is usually minor, but it should be checked.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
