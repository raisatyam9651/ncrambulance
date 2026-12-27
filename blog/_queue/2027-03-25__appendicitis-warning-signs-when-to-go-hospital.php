<?php
$post = [
  'title' => 'Appendicitis: Warning Signs and When to Go to Hospital',
  'seo_title' => 'Appendicitis: Warning Signs, When to Go',
  'description' => 'Tummy pain that starts near the navel and moves to the lower right may be appendicitis. Know the signs and what to avoid.',
  'excerpt' => 'It often starts as a dull ache near the navel. If the pain moves to the lower right and keeps growing, do not wait for morning.',
  'topic' => 'Appendicitis',
  'category' => 'medical-emergencies',
  'icon' => 'circle-alert',
  'date' => '2027-03-25',
  'updated' => '2027-03-25',
  'order' => 86,
  'featured' => false,
  'image_alt' => 'Person holding the lower right side of the tummy, a warning sign of appendicitis',
  'steps_title' => 'If You Suspect Appendicitis',
  'steps' => [
    'Ask where the pain began and where it is now.',
    'Check for fever, vomiting and loss of appetite.',
    'Let them lie still, with the knees bent if that helps.',
    'Give no food, and go to a hospital that can operate.',
    'Call an ambulance if the pain suddenly gets worse or spreads.',
  ],
  'donts' => [
    'Give a laxative or an enema',
    'Massage the tummy or use a hot water bag to hide the pain',
    'Relax if the pain suddenly stops and then returns',
  ],
  'faqs' => [
    ['Where is appendicitis pain felt?', 'It often begins around the navel and comes and goes. Within hours it usually moves to the lower right side, stays there and gets worse. Coughing or walking can make it sharper.'],
    ['Can I take a painkiller before going to hospital?', 'Ask a doctor, on the phone if needed. If you have already taken one, tell the hospital the name, dose and time. Do not use painkillers to put off the visit.'],
    ['Can appendicitis settle on its own?', 'Do not count on it. An inflamed appendix can burst and spread infection. Some patients are treated with antibiotics, but that decision needs an examination and usually a scan.'],
    ['Do children have different signs?', 'They may not point to the right side. A child with tummy pain who does not want to walk, eat or play, and has fever or vomiting, should be seen the same day.'],
  ],
  'related' => ['kidney-stone-pain-when-to-go-to-hospital', 'severe-dehydration-shock-diarrhoea-emergency', 'severe-sepsis-warning-signs-elderly-bedridden'],
  'services' => ['emergency', 'bls', 'als', 'contact'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Tummy pain is one of the most common complaints at home, and most of it is gas, indigestion or an upset stomach. Appendicitis is different. It gets steadily worse over hours, and waiting too long can lead to a burst appendix.</p>
<div class="callout callout-danger"><strong>Call 112, 108 or <a href="<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a></strong> if the pain suddenly gets much worse, spreads over the whole tummy, or eases for a while and then returns stronger. The appendix may have burst.</div>
<h2>The usual pattern</h2>
<ol><li>A dull pain near the navel that comes and goes.</li><li>Loss of appetite, nausea or vomiting.</li><li>After some hours, the pain moves to the lower right.</li><li>It becomes constant and sharper with coughing, walking or bumps on the road.</li><li>Fever, and sometimes constipation or loose motions.</li></ol>
<h2>When the pattern is different</h2>
<p>Pregnant women, young children and older people often do not follow the textbook. The pain may be higher, or on another side, or only mild. See a doctor early for tummy pain that lasts more than a few hours in these groups.</p>
<h2>Gas or appendicitis?</h2>
<div class="table-wrap"><table><thead><tr><th>More like gas or indigestion</th><th>More like appendicitis</th></tr></thead><tbody>
<tr><td>Pain moves around</td><td>Pain settles in the lower right</td></tr>
<tr><td>Eases after passing gas or stool</td><td>Keeps getting worse</td></tr>
<tr><td>Person can walk about</td><td>Person prefers to lie still</td></tr>
<tr><td>Appetite returns</td><td>No wish to eat</td></tr>
<tr><td>No fever</td><td>Fever may develop</td></tr></tbody></table></div>
<p>This table is a guide, not a test. Only an examination can rule appendicitis out.</p>

<?php inline_cta('emergency', 'Tummy pain getting worse by the hour?'); ?>

<h2>On the way to hospital</h2>
<ul><li>Give no food. If surgery is needed, an empty stomach is safer. Ask the hospital about sips of water and regular medicines.</li><li>Do not let the patient drive.</li><li>Carry ID, a list of medicines and allergies, and old reports.</li><li>Choose a hospital with a surgeon and a scan available at night.</li></ul>
<h2>What the hospital will do</h2>
<p>The doctor will examine the tummy, do blood and urine tests, and usually an ultrasound or CT scan. The common treatment is an operation to remove the appendix, often through small cuts.</p>
<h2>Other causes of pain on the right side</h2>
<p>A <a href="<?= post_url('kidney-stone-pain-when-to-go-to-hospital') ?>">kidney stone</a>, a urine infection, or a problem with an ovary can feel similar. In a woman who could be pregnant, sudden pain low in the tummy with faintness can be a pregnancy outside the womb. That is an emergency.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
