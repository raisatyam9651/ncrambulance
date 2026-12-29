<?php
/** State hub: /ambulance-service/{state}/  — vars: $S, $SVC */
$st    = $S['name'];
$count = count($S['districts']);
$wa    = "Hi, I need an ambulance in $st";
$url   = url_state($S);
$capital = preg_replace('/\s*\(.*$/', '', $S['capital']);

$page_title    = "Ambulance Service in $st - " . PHONE_NUMBER;
$page_desc     = "24/7 Ambulance Service in $st (all $count districts). Call or WhatsApp " . PHONE_DISPLAY . " for emergency, ICU, ALS, BLS, cardiac, ventilator & patient transfer ambulances.";
$page_tagline  = "24/7 Ambulance · $st";

$crumbs = p_crumbs([['Home', '/'], ['Locations', url_india()], ["Ambulance Service in $st", $url]], $schemaCrumbs);

$cards = [];
foreach ($SVC as $slug => $s) $cards[] = [url_state_service($S, $slug), $slug, $s['name'] . ' in ' . $st];

// Group districts by division when available.
$groups = [];
foreach ($S['districts'] as $d) $groups[$d['division']][] = $d;
ksort($groups);

$faqs = [
    ["Do you provide ambulance service in every district of $st?", "Yes. Our 24/7 helpline arranges ambulances in all $count districts of $st through partner ambulance operators. Choose your district above for local details, or simply call " . PHONE_DISPLAY . "."],
    ["Can I book an ICU or ventilator ambulance in $st?", "Yes. ICU and ventilator ambulances can be arranged for critical patients, including transfers from district hospitals to $capital and other cities with tertiary hospitals."],
    ["Do you arrange inter-state ambulance transfers from $st?", "Yes. We arrange road ambulances and air ambulances from $st to Delhi and other states. Share the destination hospital and patient condition for a quote."],
    ["Is this the government " . loc_govt_number($S) . " ambulance service?", "No. We are a private ambulance booking helpline. For the free government emergency ambulance in $st, dial " . loc_govt_number($S) . ". We arrange private BLS, ALS, ICU, ventilator, cardiac and air ambulances and planned transfers."],
];
// State-specific questions from data/states/{state}.php
foreach ($S['faqs'] ?? [] as $f) array_splice($faqs, -1, 0, [$f]);
$faqHtml = p_faq($faqs, $schemaFaq);

$districtNames = array_map(fn($d) => $d['name'], $S['districts']);
$page_schema = [$schemaCrumbs, p_service_schema('Ambulance service', $st, $url, $districtNames, $page_desc), schema_howto_booking($st, 'Ambulance Service', $url), $schemaFaq];
$AREAS = loc_areas_for_state($S['slug']);

include __DIR__ . '/../header.php';
?>
<main>
<?= p_hero($crumbs, "Helpline open 24×7 · $st", "Ambulance Service in $st", "24/7 ambulance booking across all $count districts of $st — from a basic patient shift to an ICU, ventilator or air ambulance transfer.", "Call one number from anywhere in $st. Our dispatch desk finds the nearest suitable ambulance, confirms the fare and shares the driver's details before the ambulance leaves.", $wa, '/assets/img/emergency-ambulance.webp', "Ambulance service in $st", ["All $count districts", 'ICU & ventilator', 'Air ambulance', 'Inter-state transfers']) ?>

<?php if (loc_single_district($S)): $L = reset($S['districts'])['local'] ?? []; ?>
<section class="lp-section alt" id="districts">
  <div class="lp-wrap lp-split">
    <div>
      <span class="lp-eyebrow">Local guide</span>
      <h2 class="lp-h2">Areas we cover in <?= e($st) ?></h2>
      <?php foreach ((array)($L['about'] ?? []) as $para): ?><p class="lp-p"><?= e($para) ?></p><?php endforeach; ?>
      <?php if (!empty($L['areas'])): ?><ul class="lp-links lp-links--spaced"><?php foreach ($L['areas'] as $a): ?><li><a href="tel:<?= PHONE_TEL ?>" title="Call for an ambulance in <?= e($a) ?>">Ambulance in <?= e($a) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <?php if (!empty($L['hospitals'])): ?>
    <div class="lp-panel">
      <h3 class="lp-h3">Hospitals we commonly transfer patients to</h3>
      <ul class="lp-checks"><?php foreach ($L['hospitals'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
      <p class="lp-note">Listed for convenience only; we are not affiliated with these hospitals. Tell us your preferred hospital when you call.</p>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php else: ?>
<section class="lp-section alt" id="districts">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Choose your district</span>
      <h2 class="lp-h2">Ambulance service in all <?= $count ?> districts of <?= e($st) ?></h2>
      <p class="lp-p">Select a district to see local coverage, referral hospitals and the ambulance services available there.</p>
    </div>
    <?php foreach ($groups as $div => $ds): ?>
      <div class="lp-division">
        <?php if ($div !== ''): ?><h3><?= e(loc_group_label($S) === 'division' ? "$div division" : $div) ?></h3><?php endif; ?>
        <ul class="lp-dlist">
          <?php foreach ($ds as $d): ?><li><a href="<?= e(url_district($S, $d)) ?>">Ambulance Service in <?= e($d['name']) ?></a><?php if ($d['hq'] && stripos($d['name'], $d['hq']) === false): ?> <small>(<?= e($d['hq']) ?>)</small><?php endif; ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($S['article']['paras'])): ?>
<section class="lp-section">
  <div class="lp-wrap lp-prose">
    <div class="lp-head">
      <span class="lp-eyebrow">Local guide · <?= e($st) ?></span>
      <h2 class="lp-h2"><?= e($S['article']['h2'] ?? "Booking an ambulance in $st") ?></h2>
    </div>
    <?php foreach ($S['article']['paras'] as $para): ?><p class="lp-p"><?= e($para) ?></p><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-section<?= !empty($S['article']['paras']) ? ' alt' : '' ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Services in <?= e($st) ?></span>
      <h2 class="lp-h2">Ambulance services across <?= e($st) ?></h2>
    </div>
    <?= p_service_cards($cards) ?>
    <?php if ($S['slug'] === 'uttar-pradesh'):
        require_once __DIR__ . '/../inc/aiims.php';
        $_upRoutes = aiims_routes_for_state('uttar-pradesh');
        $_upFeat   = aiims_featured_slugs('uttar-pradesh');
        $_upMeta   = aiims_data();
    ?>
      <p class="lp-p lp-mt-24">Need an intercity patient transfer from UP to AIIMS, Safdarjung, RML, Medanta or other Delhi NCR hospitals? <a href="#delhi-routes" class="lp-link">Browse all <?= count($_upRoutes) ?> Uttar Pradesh to Delhi ambulance routes &darr;</a></p>
    <?php endif; ?>
  </div>
</section>

<?php if ($S['slug'] === 'uttar-pradesh'): ?>
<section class="lp-section alt" id="delhi-routes">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Outstation → Delhi NCR</span>
      <h2 class="lp-h2">Uttar Pradesh to Delhi &amp; AIIMS Ambulance Routes (<?= count($_upRoutes) ?> districts)</h2>
      <p class="lp-p">Direct bed-to-bed ICU, ventilator, oxygen and air ambulance transfers from every UP district to AIIMS Delhi, Safdarjung, RML, Sir Ganga Ram, Apollo, Max, Fortis and Medanta.</p>
    </div>
    <ul class="lp-links">
      <?php foreach ($_upFeat as $_dSlug): if (!isset($_upRoutes[$_dSlug])) continue; $_r = $_upRoutes[$_dSlug]; ?>
        <li><a href="<?= e($_r['url']) ?>"><?= e($_r['city']) ?> to Delhi ambulance</a></li>
      <?php endforeach; ?>
    </ul>
    <div class="lp-division">
      <h3>All <?= count($_upRoutes) ?> UP districts to Delhi hospitals</h3>
      <ul class="lp-dlist">
        <?php foreach ($_upRoutes as $_r): ?>
          <li><a href="<?= e($_r['url']) ?>"><?= e($_r['city']) ?> to Delhi ambulance</a><?php if ($_r['alt_name']): ?> <small>(<?= e($_r['alt_name']) ?>)</small><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $_isUp = (($S['slug'] === 'uttar-pradesh') xor !empty($S['article']['paras'])); // keeps alt/plain sections alternating ?>
<?php if ($S['hubs']): ?>
<section class="lp-section<?= $_isUp ? '' : ' alt' ?>">
  <div class="lp-wrap lp-split">
    <div class="lp-photo"><img src="/assets/img/icu-monitor.webp" alt="ICU patient monitor used during critical transfers in <?= e($st) ?>" loading="lazy"></div>
    <div>
      <span class="lp-eyebrow">Referral transfers</span>
      <h2 class="lp-h2">Transfers to major hospitals in <?= e($st) ?></h2>
      <p class="lp-p">Patients from district hospitals are often shifted to these referral centres. We arrange BLS, ALS, ICU and ventilator ambulances for these trips:</p>
      <ul class="lp-checks"><?php foreach ($S['hubs'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
      <?= p_disclaimer(loc_govt_number($S)) ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="lp-section<?= $_isUp ? ' alt' : '' ?>">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Ambulance types</span>
      <h2 class="lp-h2">Which ambulance does the patient need?</h2>
    </div>
    <?= p_types_table() ?>
  </div>
</section>

<section class="lp-section<?= $_isUp ? '' : ' alt' ?>">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">How it works</span><h2 class="lp-h2">How to book an ambulance in <?= e($st) ?></h2></div>
    <?= p_steps($st) ?>
  </div>
</section>

<section class="lp-section<?= $_isUp ? ' alt' : '' ?>">
  <div class="lp-wrap">
    <div class="lp-head"><span class="lp-eyebrow">FAQs</span><h2 class="lp-h2">Ambulance service in <?= e($st) ?> — FAQs</h2></div>
    <?= $faqHtml ?>
  </div>
</section>

<?= p_cta_band($st, $wa, !$_isUp) ?>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
