<?php
/** Directory of Noida sectors: nearest hospitals by road for every sector we could locate. */
require_once __DIR__ . '/../../../inc/noida.php';
$D = noida_data();
$static_page = true;
$page_title = 'Noida Sector-wise Ambulance & Nearest Hospital List';
$page_desc  = 'Find your Noida sector and see the three nearest major hospitals by road distance. Covers ' . count($D['sectors']) . ' sectors. Ambulance helpline +91 7317564794.';
$page_canonical = '/ambulance/noida/sectors/';
$page_tagline = 'Ambulance Service · Noida';
$crumbs = p_crumbs([['Home', '/'], ['Noida', '/ambulance/noida/'], ['Sectors', $page_canonical]], $schemaCrumbs);
$page_schema = [$schemaCrumbs];
include __DIR__ . '/../../../header.php';
?>
<main class="ns ns--wide">
<section class="ns-hero"><div class="lp-wrap">
  <?= $crumbs ?>
  <div class="ns-hero-in"><div class="ns-hero-txt">
    <h1 class="lp-h1">Nearest hospital by Noida sector</h1>
    <p class="lp-lead">Type your sector number to see the three closest major hospitals by road. Sectors with more local detail have their own page.</p>
    <?= p_ctas('Hi, I need an ambulance in Noida. My sector is: ') ?>
  </div></div>
</div></section>
<section class="ns-sec ns-sec--alt" id="nearest"><div class="lp-wrap">
  <h2 class="ns-h2">Find your sector</h2>
  <label for="ns-q" class="lp-p">Sector number</label><br>
  <input id="ns-q" class="ns-find" type="search" inputmode="text" autocomplete="off" placeholder="For example 78 or 93A">
  <p id="ns-none" class="lp-p" role="status" hidden>This sector is not in our list. The helpline can still arrange an ambulance: <a class="lp-link" href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a>.</p>
  <div class="lp-table-wrap"><table class="lp-table rt-table" id="ns-t">
    <thead><tr><th scope="col">Sector</th><th scope="col">Closest</th><th scope="col">Second</th><th scope="col">Third</th></tr></thead><tbody>
<?php foreach ($D['sectors'] as $k => $s): $k = (string)$k; ?>
    <tr data-s="<?= e(strtolower($k)) ?>"><td><?= noida_has_page($k) ? '<a class="lp-link" href="' . noida_url($k) . '">Sector ' . e($k) . '</a>' : 'Sector ' . e($k) ?></td><?php foreach (noida_nearest($k, 3) as $r): ?><td><?= e(trim(preg_replace('/\s*\(.*?\)|Hospital.*$|Super Speciality.*$/', '', $r[1])) . ', ' . $r[2]) ?> <small><?= $r[4] ? 'in this sector' : e(noida_km($r[3])) ?></small></td><?php endforeach; ?></tr>
<?php endforeach; ?>
  </tbody></table></div>
</div></section>
<section class="ns-sec"><div class="lp-wrap">
  <h2 class="ns-h2">Know the hospital before you go</h2>
  <p class="lp-p">The closest building is not always the right one. These are the hospitals used in the table.</p>
  <div class="lp-table-wrap rt-table-wrap"><table class="lp-table rt-table"><thead><tr><th scope="col">Hospital</th><th scope="col">Sector</th><th scope="col">Good to know</th></tr></thead><tbody>
<?php foreach ($D['hospitals'] as $k => $h): ?><tr><td><?= e($h['name']) ?></td><td><?= e($h['sector']) ?></td><td><?= e(noida_hospital_note($k)) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <p class="lp-note">"24-hour emergency" means the hospital says so on its own website. "Phone ahead" means we could not confirm it there. Small nursing homes are left out.</p>
</div></section>
<section class="ns-sec ns-sec--alt"><div class="lp-wrap"><div class="lp-prose">
  <h2 class="ns-h2">Which ambulance to ask for</h2>
  <ul class="lp-checks">
    <li><span><strong>Basic (BLS):</strong> the patient is stable and needs a stretcher, oxygen or help getting to hospital.</span></li>
    <li><span><strong>Advanced or cardiac (ALS):</strong> chest pain, fainting, or a patient who may get worse on the way.</span></li>
    <li><span><strong>ICU or ventilator:</strong> the patient is in an ICU now or cannot breathe without support.</span></li>
    <li><span><strong>Neonatal:</strong> a newborn who needs an incubator.</span></li>
  </ul>
  <p class="lp-p">Not sure? Describe the patient on the call. The operator confirms the vehicle, crew and fare before dispatch.</p>
</div></div></section>
<section class="ns-sec" id="method"><div class="lp-wrap"><div class="lp-prose">
  <h2 class="ns-h2">How we measured the distances</h2>
  <p class="lp-p">We took the middle of each sector from OpenStreetMap and measured the driving distance to each hospital with the OSRM routing engine on <?= e(date('j F Y', strtotime($D['measured']))) ?>. For Medanta, the District Hospital and ESIC the end point is the middle of the hospital's sector, because the building was not on the map.</p>
  <p class="lp-p">Your own distance can differ by a kilometre or so, depending on your gate and U-turns. We show no travel times because traffic changes them. Sectors missing from the table are not marked clearly enough in the map data.</p>
  <p class="lp-note">Map data © OpenStreetMap contributors. <?= e(BRAND) ?> is a booking helpline and partner operators run the ambulances. For the free government ambulance, dial 108.</p>
</div></div></section>
</main>
<script>
(function(){var q=document.getElementById('ns-q'),r=[].slice.call(document.querySelectorAll('#ns-t tbody tr')),n=document.getElementById('ns-none');
q.addEventListener('input',function(){var v=q.value.toLowerCase().replace(/sector|sec|noida|[\s.,-]/g,''),c=0;r.forEach(function(t){var s=t.getAttribute('data-s'),ok=!v||s===v||s.replace(/[a-z]+$/,'')===v;t.hidden=!ok;if(ok)c++;});n.hidden=c>0;});})();
</script>
<?php include __DIR__ . '/../../../footer.php'; ?>
