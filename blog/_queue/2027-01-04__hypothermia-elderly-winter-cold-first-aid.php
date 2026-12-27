<?php
$post = [
  'title' => 'Hypothermia in Older People: Winter Warning Signs and First Aid',
  'seo_title' => 'Hypothermia in Elderly: Signs and First Aid',
  'description' => 'A cold, confused or sleepy older person in winter may have hypothermia. Learn the signs, safe warming and when to call help.',
  'excerpt' => 'You do not need snow for hypothermia. An older person in a cold room can slip into it quietly. Know the signs and warm them the safe way.',
  'topic' => 'Hypothermia',
  'category' => 'medical-emergencies',
  'icon' => 'thermometer-snowflake',
  'date' => '2027-01-04',
  'updated' => '2027-01-04',
  'order' => 63,
  'featured' => false,
  'image_alt' => 'Older person wrapped in blankets being checked for signs of hypothermia in winter',
  'steps_title' => 'If You Suspect Hypothermia',
  'steps' => [
    'Call 112, 108 or our helpline if they are confused, very sleepy or breathing slowly.',
    'Move them gently to a warm room and lay them down.',
    'Take off wet clothes and dry the skin by patting.',
    'Wrap the body and head in dry blankets, chest and tummy first.',
    'Give a warm sweet drink only if they are fully awake and can swallow.',
    'Watch their breathing. If it is not normal, start CPR.',
  ],
  'donts' => [
    'Put them in a hot bath, or use a heater or hot water bottle directly on the skin',
    'Rub the arms and legs',
    'Give alcohol',
  ],
  'faqs' => [
    ['At what temperature does hypothermia start?', 'When the body temperature falls below 35°C. Many home thermometers do not read low temperatures well, so go by the signs: cold skin on the tummy, confusion, slurred speech and sleepiness.'],
    ['Can someone get hypothermia inside the house?', 'Yes. It often happens indoors in cold homes, especially to older people who move little, eat little, live alone, or have had a fall and lain on the floor.'],
    ['Why is rubbing the hands and feet wrong?', 'It can hurt cold skin and push cold blood back towards the heart. Warm the middle of the body first with blankets.'],
    ['Shivering has stopped. Is that a good sign?', 'Not if the person is still cold and drowsy. The body stops shivering when it gets too cold. Treat it as an emergency.'],
  ],
  'related' => ['elderly-fall-at-home', 'carbon-monoxide-poisoning-angithi-heater', 'unconscious-person-first-aid'],
  'services' => ['emergency', 'als', 'icu', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>North Indian homes are built for summer. In January, a room with a stone floor and no heating can stay below 10°C all night. An older person may not feel how cold they are, and may not complain. By the time the family notices, they may be confused or hard to wake.</p>
<div class="callout callout-danger"><strong>Call an ambulance now</strong> if a cold person is confused, slurring, very sleepy, breathing slowly, or cannot be woken. Dial 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</div>
<h2>Who is most at risk</h2>
<ul><li>People over 65, especially if they live alone.</li><li>Anyone who has fallen and lain on the floor for some time.</li><li>Patients with diabetes, thyroid disease, stroke or dementia.</li><li>People who take sleeping tablets or have been drinking alcohol.</li><li>Newborn babies, who lose heat very fast.</li></ul>
<h2>Signs to look for</h2>
<div class="table-wrap"><table><thead><tr><th>Early</th><th>Serious</th></tr></thead><tbody>
<tr><td>Shivering</td><td>Shivering stops, though they are still cold</td></tr>
<tr><td>Cold, pale skin</td><td>Very cold tummy and chest</td></tr>
<tr><td>Tiredness</td><td>Very sleepy or cannot be woken</td></tr>
<tr><td>Clumsy hands</td><td>Slurred speech and confusion</td></tr>
<tr><td>Fast breathing</td><td>Slow, shallow breathing and a weak pulse</td></tr></tbody></table></div>
<p>Put the back of your hand on the tummy, under the clothes. Hands and feet are cold on most people in winter. A cold tummy is not normal.</p>
<h2>How to warm them safely</h2>
<p>Warm slowly, from the middle outwards. Dry clothes, blankets around the chest, tummy, neck and head, and a warm room are enough until help comes. You can lie close to them under the blanket to share body heat.</p>
<p>Handle them gently. A very cold heart is easily upset, so do not make them walk or sit up quickly.</p>
<p>Confusion can also be a <a href="<?= post_url('stroke-first-aid-be-fast') ?>">stroke</a> or <a href="<?= post_url('low-blood-sugar-hypoglycemia-emergency') ?>">low blood sugar</a>. If you have a glucose meter, check the sugar and tell the crew the reading.</p>
<h2>If they are unconscious</h2>
<p>Check breathing for up to 10 seconds. If they are breathing normally, turn them on their side and keep them covered. If not, <a href="<?= post_url('how-to-do-cpr') ?>">start CPR</a> and do not stop because they feel cold. Some very cold people have recovered after a long resuscitation.</p>

<?php inline_cta('emergency', 'Cold, confused and hard to wake?'); ?>

<h2>Heating the room without a new danger</h2>
<p>Never use an angithi, coal or a generator in a closed room. <a href="<?= post_url('carbon-monoxide-poisoning-angithi-heater') ?>">Carbon monoxide poisoning</a> kills whole families every winter. Keep electric heaters a metre away from bedding, and keep a small gap for fresh air with gas heaters.</p>
<h2>Prevention for older parents</h2>
<ul><li>Several thin layers, socks and a cap, also at night.</li><li>Warm food and drinks through the day.</li><li>A mat or slippers on cold floors.</li><li>A phone within reach of the bed.</li><li>A call or visit twice a day if they live alone.</li></ul>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
