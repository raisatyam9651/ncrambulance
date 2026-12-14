<?php
$post = [
  'title' => 'High-Voltage Electrocution & Fallen Power Line Accidents: Bystander Safety & Cardiac Arrest Steps',
  'seo_title' => 'High-Voltage Electrocution & Power Line First Aid',
  'description' => 'Fallen power line or transformer shock? Learn the 10-metre standoff distance before approaching, CPR steps, and electrical burn care after power cutoff.',
  'excerpt' => 'With fallen high-tension power lines, the damp ground around the victim stays electrified. Walking up to grab someone with a dry stick can kill bystanders too.',
  'topic' => 'High voltage electrocution first aid, fallen power line safety India, electric shock cardiac arrest CPR, electrical burn ambulance',
  'category' => 'accidents-injuries',
  'icon' => 'zap',
  'date' => '2026-12-14',
  'updated' => '2026-12-14',
  'order' => 47,
  'featured' => false,
  'image_alt' => 'Warning perimeter safety diagram showing high voltage cable standoff and emergency ambulance coordination',
  'steps_title' => '5 Critical Rules for High-Voltage Shocks',
  'steps' => [
    'STOP at least 10 metres away from fallen overhead power lines or sparking transformers.',
    'Do NOT use wooden poles, rubber slippers or umbrellas to pry HIGH-VOLTAGE street wires.',
    'Call 112, local Electricity Board emergency line, AND an ALS ambulance on 7317564794 at once.',
    'Approach ONLY after power authority confirms shutdown — never touch damp puddles near cables.',
    'Once completely safe, check breathing and start immediate CPR if no normal breaths exist.',
  ],
  'donts' => [
    'Rush up with a bamboo stick or plastic broom to knock off an 11kV overhead wire',
    'Walk normally across wet road surfaces near a snapped street wire (step potential kills)',
    'Cool large electrical shock victims with cold tubs or scrub deep entry/exit burns',
  ],
  'faqs' => [
    ['Why does a dry wooden stick fail on high-voltage street cables even though it works on house wiring?', 'Household sockets carry 220–240V, where dry wood/plastic blocks current nicely. Street distribution and transmission poles carry 11,000V to 132,000V+! High voltage easily arcs through damp air, surface moisture inside "dry" bamboo sticks, rubber chappals, and wet mud puddles several metres wide.'],
    ['What is "step voltage" and how do you retreat if already too close to a downed live wire?', 'Voltage spreads outward like ripples around a fallen 11kV wire in earth/water. If one foot stands closer to the wire than your other foot, electricity shoots up one leg and down the other ("step potential"). Keep both feet tightly pressed together and hop awkwardly or shuffle tiny baby-steps keeping both soles touching until at least 10 metres clear!'],
    ['Why do electricity shock victims die suddenly even when only tiny skin burns show?', 'High voltage shoots silently straight along moist internal nerves and blood vessels between the hand/head entry burn and feet/ground exit burn — causing violent fatal heart rhythm chaos (ventricular fibrillation) and deep invisible muscle cooking underneath calm-looking skin.'],
    ['If someone is inside a car with a snapped overhead wire resting on the car roof, should they step out?', 'If NO fire exists inside the car, STAY inside calmly with windows shut and call 112/electricity line — the metal chassis acts like a protective cage as long as you do not touch door handles and wet street asphalt simultaneously. Only jump completely clear (both feet together, never touching car metal and ground at once) if fire breaks out inside!'],
    ['What monitoring does an electrocution survivor need even if awake and talking after a strong shock?', 'Every significant electrical shock survivor needs a 12-lead ECG and continuous cardiac monitoring, spine checks (electric spasms violently throw victims off poles or roofs), and hospital kidney/urine tests for hidden deep muscle breakdown.'],
  ],
  'related' => ['electric-shock-first-aid', 'how-to-do-cpr', 'burns-first-aid'],
  'services' => ['emergency', 'icu', 'als', 'cardiac'],
];

if (!empty($BLOG_META_ONLY)) return $post;

require __DIR__ . '/_inc/post-top.php';
?>

<p>Monsoon storms snapping overhead cables, kite strings touching rail/feeder lines, truck roofs catching low street transformers, and home roof construction brushing 11kV feeder poles create tragic multi-victim electrocutions in India — mostly because brave onlookers rush straight into the electrified zone and collapse beside the first victim.</p>

<div class="callout callout-danger">
  <strong>CRITICAL DIFFERENCE — House socket vs Street Power Line:</strong> A dry wooden stick works ONLY for indoor 220V house plugs when main MCB trips. For fallen outdoor power lines, transformers, or sparking poles (<strong>11kV+</strong>), stay back <strong>10+ metres</strong>, shout warnings to traffic, and call <strong>112</strong> + Electricity Board + <a href="tel:<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a> immediately.
</div>

<h2 id="standoff-physics">Why High Voltage Kills Without Touching the Wire</h2>
<p>High-tension electricity doesn't stay trapped inside a fallen metal conductor on asphalt or grass. It radiates invisibly through soil, concrete, iron fences, and rain puddles creating concentric danger rings:</p>
<ul>
  <li><strong>Arc flash jump:</strong> High voltage leaps several centimetres through damp air — a wooden stick or plastic pipe cannot insulate someone leaning toward 11kV lines.</li>
  <li><strong>Ground gradient ("step potential"):</strong> Stepping wide across electrified damp mud lets huge voltage rush straight up one leg, through the heart/pelvis, and out the trailing foot.</li>
  <li><strong>Auto-reclosing grid danger:</strong> Even if a fallen cable stops sparking quietly for 30 seconds, grid breakers automatically re-energise circuits several times before tripping permanently! Never trust a silent snapped street wire.</li>
</ul>

<h2 id="before-and-after">Step-by-Step: Before vs After Power Authority Isolates Lines</h2>
<ol>
  <li><strong>Hold a 10-metre perimeter:</strong> Loudly yell back curious crowds, scooterists, and pets — especially across puddles, wet grass, or metal shop shutters nearby.</li>
  <li><strong>Dial emergency rescue &amp; utility shutoff:</strong> Call <strong>112</strong> and local power DISCOM emergency immediately while simultaneously summoning an <a href="<?= link_to('als') ?>">ALS/ICU ambulance</a> on <a href="tel:<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</li>
  <li><strong>Wait for official isolation:</strong> Do not touch the patient until line engineers physically turn off feeder supply and verify dead lines (for indoor <a href="<?= post_url('electric-shock-first-aid') ?>">home shock emergencies</a>, flipping the main household breaker off lets you start first aid right away).</li>
  <li><strong>Once safe — check responsiveness, breathing &amp; pulse fast:</strong> High voltage routinely freezes breathing muscles or throws the heart into ventricular fibrillation (<a href="<?= post_url('sudden-cardiac-arrest-home-gym-first-aid') ?>">cardiac arrest</a>). If there is no normal breathing, begin continuous hard, fast chest compressions immediately (<a href="<?= post_url('how-to-do-cpr') ?>">how to do CPR</a>) until defibrillation arrives!</li>
  <li><strong>Check for falls &amp; deep burns:</strong> Violent muscle spasms or falls from poles often fracture neck/back bones alongside charring entry (hand) and exit (foot) burns. Stabilise the neck while dressing dry sterile cloths gently over burn patches without breaking blisters or smearing ice/paste.</li>
</ol>

<?php inline_cta('Need an ALS or Cardiac ambulance with defibrillator?', 'Rapid response for cardiac arrest, electrical shock & severe burns across Delhi NCR. Call ' . BLOG_PHONE . '.'); ?>

<h2 id="car-wire-rule">If a Power Cable Lands on Your Car During a Storm</h2>
<div class="do-dont">
  <div class="do">
    <h3>Safe Survival Rules</h3>
    <ul>
      <li>Stay inside with doors closed if the car isn't burning — warn pedestrians away through shut glass.</li>
      <li>If fire forces escape, open door carefully without leaning out, leap clear landing BOTH feet tightly pressed together simultaneously, then shuffle away cleanly without separating steps.</li>
      <li>Give prolonged shock survivors urgent ECG monitoring and ICU trauma clearance even if burns appear minor.</li>
    </ul>
  </div>
  <div class="dont">
    <h3>Fatal Errors</h3>
    <ul>
      <li>Never try to move a downed 11kV/33kV street cable with bamboo poles, umbrellas, or rubber gloves.</li>
      <li>Never step one foot onto wet street asphalt while your other hand still holds a metal car door!</li>
      <li>Never assume an unconscious shock victim "died permanently" without starting prolonged <a href="<?= post_url('how-to-do-cpr') ?>">CPR</a> — electrocuted hearts often restart cleanly once ventilated and shocked by an AED/defibrillator!</li>
    </ul>
  </div>
</div>

<p>Read our companion guide on <a href="<?= post_url('electric-shock-first-aid') ?>">indoor electrical shock first aid</a> and <a href="<?= post_url('burns-first-aid') ?>">burn emergency care</a>. Every second of uninterrupted chest compressions after power shutoff keeps brain cells alive until our <a href="<?= link_to('cardiac') ?>">cardiac/ALS ambulance</a> arrives — call <a href="tel:<?= BLOG_TEL ?>"><?= BLOG_PHONE ?></a>.</p>

<?php require __DIR__ . '/_inc/post-bottom.php'; ?>
