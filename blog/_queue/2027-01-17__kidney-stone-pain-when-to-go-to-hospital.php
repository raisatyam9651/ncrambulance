<?php
$post = [
  'title' => 'Kidney Stone Pain: What to Do and When It Is an Emergency',
  'seo_title' => 'Kidney Stone Pain: When Is It an Emergency?',
  'description' => 'Sudden severe pain in the side or back may be a kidney stone. Learn the danger signs, what helps and what to avoid.',
  'excerpt' => 'Kidney stone pain can bring a strong adult to the floor. It is often treatable, but fever with it is a real emergency.',
  'topic' => 'Kidney stone',
  'category' => 'medical-emergencies',
  'icon' => 'activity',
  'date' => '2027-01-17',
  'updated' => '2027-01-17',
  'order' => 81,
  'featured' => false,
  'image_alt' => 'Person holding the side of the lower back because of kidney stone pain',
  'steps_title' => 'Severe Side Pain: What to Do',
  'steps' => [
    'Check the temperature. Fever or shivering means hospital now.',
    'Ask if they are passing urine, and if there is blood in it.',
    'Let them rest in any position that eases the pain.',
    'Use only a painkiller their doctor has already approved.',
    'Go to a hospital if the pain is severe or vomiting will not stop.',
  ],
  'donts' => [
    'Wait at home if there is fever or shivering',
    'Drink litres of water during severe pain and vomiting',
    'Assume it is a stone if the person is over 60, pregnant or feels faint',
  ],
  'faqs' => [
    ['What does kidney stone pain feel like?', 'It is usually a sharp pain in one side of the back or tummy that comes in waves and may move down to the groin. The person often cannot sit still. There may be nausea or blood in the urine.'],
    ['Why is fever with a stone dangerous?', 'It can mean that infected urine is trapped behind the stone. The infection can spread to the blood quickly. This needs hospital treatment on the same day, not only a painkiller.'],
    ['Will drinking beer or a lot of water push the stone out?', 'Beer does not treat stones and it dries out the body. Water helps to prevent stones, but forcing large amounts during severe pain can make vomiting worse. Follow your doctor\'s advice.'],
    ['Do all kidney stones need surgery?', 'No. Many small stones pass on their own with medicine for the pain. Larger stones may need a procedure. A scan shows the size and position.'],
  ],
  'related' => ['aortic-dissection-severe-chest-abdominal-pain', 'severe-sepsis-warning-signs-elderly-bedridden', 'diabetic-ketoacidosis-dka-high-blood-sugar-emergency'],
  'services' => ['emergency', 'bls', 'als', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>The pain often starts suddenly, late at night, on one side of the back. It rises to a peak, eases, and then returns. Many families spend hours trying gas tablets and hot water bags. This guide helps you decide if it can wait until morning.</p>
<div class="callout callout-danger"><strong>Go to a hospital at once</strong> if there is fever, shivering, no urine, fainting, or pain that is too severe to bear. Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a> if the person cannot travel safely by car.</div>
<h2>Common signs of a stone</h2>
<ul><li>Pain in the side, back or lower tummy that comes in waves.</li><li>Pain that moves towards the groin.</li><li>Nausea or vomiting.</li><li>Pink, red or brown urine.</li><li>Needing to pass urine often, or burning.</li></ul>
<h2>Go now, or see a doctor soon?</h2>
<div class="table-wrap"><table><thead><tr><th>Go to hospital now</th><th>See a doctor in a day</th></tr></thead><tbody>
<tr><td>High temperature, or feeling hot and shivery</td><td>Mild pain that settles with the usual medicine</td></tr>
<tr><td>Severe pain</td><td>Small amount of blood in the urine, no fever</td></tr>
<tr><td>Passing little or no urine</td><td>Burning when passing urine, no fever</td></tr>
<tr><td>Vomiting everything, even water</td><td>A known small stone with the usual symptoms</td></tr>
<tr><td>Pregnant, only one kidney, or a kidney transplant</td><td></td></tr></tbody></table></div>
<h2>It may not be a stone</h2>
<p>Other serious problems can feel similar. Do not decide at home if:</p>
<ul><li>the person is over 60 and has sudden back or tummy pain with sweating or faintness, which can be a <a href="<?= post_url('aortic-dissection-severe-chest-abdominal-pain') ?>">tear or leak in the main artery</a>;</li><li>a woman could be pregnant, as a pregnancy outside the womb can cause sudden pain on one side;</li><li>the pain is low on the right with fever, which can be appendicitis;</li><li>a boy or man has sudden pain in a testicle.</li></ul>
<h2>What helps on the way</h2>
<ol><li>Let the person choose the position. With a stone, many people prefer to move about.</li><li>Take small sips of water if they are not vomiting.</li><li>Carry old scan reports and a list of medicines.</li><li>Tell the doctor about kidney disease, stomach ulcers or blood thinners before any painkiller is given. Some common painkillers are not safe in these cases.</li></ol>

<?php inline_cta('emergency', 'Severe pain with fever or vomiting?'); ?>

<h2>After the attack</h2>
<p>If the doctor asks you to, pass urine through a fine strainer and keep any stone for testing. Knowing the type helps to prevent the next one. Go for the follow-up scan even if the pain has gone, because a stone can block the kidney without causing pain.</p>
<h2>Lowering the risk</h2>
<ul><li>Drink water through the day, enough to keep the urine pale. In winter many people forget.</li><li>Cut down on salt.</li><li>Do not stop milk and curd unless a doctor says so.</li><li>Patients with heart or kidney disease must ask how much water is safe for them.</li></ul>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
