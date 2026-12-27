<?php
$post = [
  'title' => 'Fainting: First Aid, Common Causes and When to Worry',
  'seo_title' => 'Fainting First Aid: When Should You Worry?',
  'description' => 'Someone fainted? Check breathing, lay them flat and raise the legs. Learn which faints need an ambulance straight away.',
  'excerpt' => 'Most faints pass in under a minute. A few are a warning from the heart. Here is how to help, and how to tell the difference.',
  'topic' => 'Fainting',
  'category' => 'medical-emergencies',
  'icon' => 'person-standing',
  'date' => '2027-03-22',
  'updated' => '2027-03-22',
  'order' => 85,
  'featured' => false,
  'image_alt' => 'Person lying flat with legs raised while a helper checks breathing after fainting',
  'steps_title' => 'Someone Has Fainted',
  'steps' => [
    'Check if they respond and are breathing normally.',
    'If they are breathing, lay them flat and raise the legs.',
    'Loosen tight clothes and give them air.',
    'If they do not wake within one minute, call 112 or 108.',
    'If they are not breathing normally, start CPR.',
  ],
  'donts' => [
    'Sit or stand them up quickly',
    'Pour water into the mouth or put anything in it',
    'Make them smell a shoe, an onion or strong chemicals',
  ],
  'faqs' => [
    ['How long does a normal faint last?', 'Usually less than a minute once the person is lying flat. They should soon know who and where they are. If they do not wake within one minute, call an ambulance.'],
    ['How do I tell a faint from a seizure?', 'In a simple faint the person goes pale and limp and recovers quickly. A few small jerks can happen. A seizure often has stronger shaking for longer, a bitten tongue and confusion afterwards. If you are not sure, call for help.'],
    ['Can I give water or sugar after a faint?', 'Only when they are fully awake and can swallow. If they have diabetes, check the blood sugar.'],
    ['A pregnant woman has fainted. What is different?', 'Lay her on her side, preferably the left, especially in later pregnancy. Call a doctor. Call an ambulance if there is bleeding, tummy pain, chest pain or breathlessness.'],
  ],
  'related' => ['unconscious-person-first-aid', 'low-blood-sugar-hypoglycemia-emergency', 'seizure-first-aid'],
  'services' => ['emergency', 'cardiac', 'als', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Someone stands for a long time at a wedding or in a queue, turns pale, sweats and falls. In most cases the blood pressure dropped for a moment, and lying flat brings the blood back to the brain. The skill is to help calmly, and to notice the faint that is not simple.</p>
<div class="callout callout-danger"><strong>Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a></strong> if they do not wake within one minute, are not breathing normally, have chest pain, fainted during exercise or while lying down, or are hurt.</div>
<h2>Before the fall: if someone feels faint</h2>
<ol><li>Help them lie down at once and raise the legs.</li><li>If they cannot lie down, let them sit with the head between the knees.</li><li>Open a window and loosen the collar or belt.</li><li>Stay with them until the colour returns, and let them get up slowly.</li></ol>
<h2>After the fall</h2>
<p>Tap the shoulders and speak loudly. Look at the chest for up to 10 seconds.</p>
<ul><li><strong>Breathing normally:</strong> flat on the back, legs raised on a chair or bag.</li><li><strong>Breathing but not waking:</strong> <a href="<?= post_url('unconscious-person-first-aid') ?>">recovery position</a>, on the side, and call for help.</li><li><strong>Not breathing normally, or only gasping:</strong> <a href="<?= post_url('how-to-do-cpr') ?>">start CPR</a> and call for help.</li></ul>
<p>Check for a head or hip injury from the fall, especially in an older person. If there is neck pain, keep them still.</p>
<h2>Faints that need an ambulance</h2>
<ul><li>Chest pain, a pounding or irregular heartbeat, or breathlessness.</li><li>It happened during exercise, or while lying down.</li><li>Trouble speaking, a drooping face or a weak arm, which are signs of <a href="<?= post_url('stroke-first-aid-be-fast') ?>">stroke</a>.</li><li>Shaking or jerking that does not stop.</li><li>Heavy bleeding, black stools or severe tummy pain.</li><li>They do not fully recover.</li></ul>

<?php inline_cta('cardiac', 'Fainted with chest pain or a racing heart?'); ?>

<h2>Common causes of a simple faint</h2>
<ul><li>Standing for a long time, or a hot, crowded room.</li><li>Skipping meals or not drinking enough.</li><li>Pain, fear or the sight of blood.</li><li>Standing up too quickly.</li><li>Medicines for blood pressure, prostate problems or sleep.</li></ul>
<h2>See a doctor even if they feel fine</h2>
<p>Book a visit after a first faint, if faints keep happening, or if the person has heart disease or diabetes, is pregnant or is over 60. Go sooner if a close relative died suddenly at a young age. The doctor may do an ECG and check the blood pressure lying and standing.</p>
<h2>What to tell the doctor</h2>
<p>A witness helps more than any test. Note what the person was doing, how they looked, how long they were out, whether there was shaking, and how quickly they became normal. A phone video is useful, if someone else is already helping.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
