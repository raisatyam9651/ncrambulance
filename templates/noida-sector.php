<?php
/** Renders one Noida sector page. Vars: $SECTOR ('62'), $TEXT (see noida_parse()). */
require_once __DIR__ . '/../inc/noida.php';
$P = noida_parse($TEXT);
$D = noida_data();
$sec = $D['sectors'][$SECTOR];
$T = fn($s) => noida_text($s, $SECTOR);
$near = noida_nearest($SECTOR);
$page_canonical = noida_url($SECTOR);
$static_page   = true;
$page_title    = $P['title'];
$page_desc     = noida_text($P['meta'], $SECTOR, false);
$page_tagline  = 'Ambulance Service · Noida';
$page_robots   = noida_is_indexable($SECTOR) ? 'index, follow, max-image-preview:large' : 'noindex, follow';
$mob_book_href = '#nearest';
$wa  = $P['wa'] ?? "Hi, I need an ambulance in Sector $SECTOR, Noida.";
$map = '/assets/img/noida/sector-' . strtolower($SECTOR) . '.svg';
$mapImg = '<img src="' . $map . '" width="720" height="560" alt="' . e("Map of Sector $SECTOR, Noida with nearby hospitals and metro stations") . '" decoding="async">';
$crumbs = p_crumbs([['Home', '/'], ['Noida', '/ambulance/noida/'], ['Sectors', '/ambulance/noida/sectors/'], ["Sector $SECTOR", $page_canonical]], $schemaCrumbs);

$faqs = [];
foreach ($P['blocks'] as $b) if ($b['type'] === 'faq') { $q = null; foreach ($b['items'] as $i) { if ($i[0] === 'h3') $q = $i[1]; elseif ($i[0] === 'p' && $q) { $faqs[] = [$q, noida_text($i[1], $SECTOR, false)]; $q = null; } } }
$page_schema = array_values(array_filter([
    $schemaCrumbs,
    p_service_schema('Ambulance Service', "Sector $SECTOR, Noida, Uttar Pradesh", $page_canonical, [], $page_desc),
    schema_faq_items($faqs),
]));

$ctas = '<div class="lp-ctas"><a class="btn btn-red" href="tel:' . PHONE_TEL . '">' . ICON_PHONE . 'Call ' . e(PHONE_DISPLAY) . '</a>'
      . '<a class="btn btn-wa" href="' . e(wa_href($wa)) . '" target="_blank" rel="noopener">' . ICON_WA . 'WhatsApp</a></div>';
$dist = fn($r) => $r[4] ? 'In this sector' : noida_km($r[3]);
$hospital = function ($style) use ($near, $dist) {
    if ($style === 'cards') {
        $h = '<ol class="ns-hcards">';
        foreach (array_slice($near, 0, 4) as $r) $h .= '<li><b>' . e($dist($r)) . '</b><h3 class="lp-h3">' . e($r[1]) . '</h3><span>' . e($r[2]) . ' · ' . e(noida_hospital_note($r[0])) . '</span></li>';
        return $h . '</ol>';
    }
    if ($style === 'bars') {
        $max = max(array_column($near, 3)) ?: 1; $h = '<ul class="ns-bars">';
        foreach ($near as $r) $h .= '<li><span>' . e($r[1]) . '<small>' . e($r[2]) . ' · ' . e(noida_hospital_note($r[0])) . '</small></span><i style="--w:' . max(3, round($r[3] / $max * 100)) . '%"></i><b>' . e($dist($r)) . '</b></li>';
        return $h . '</ul>';
    }
    $h = '<div class="lp-table-wrap"><table class="lp-table rt-table"><thead><tr><th scope="col">Hospital</th><th scope="col">By road</th><th scope="col">Good to know</th></tr></thead><tbody>';
    foreach ($near as $r) $h .= '<tr><td>' . e($r[1]) . ' <small>' . e($r[2]) . '</small></td><td>' . e($dist($r)) . '</td><td>' . e(noida_hospital_note($r[0])) . '</td></tr>';
    return $h . '</tbody></table></div>';
};
/** Paragraphs, lists, sub-heads. $step: list becomes numbered steps. */
$body = function (array $items, $listClass = 'lp-checks') use ($T) {
    $h = ''; $open = false;
    foreach ($items as $i) {
        if ($i[0] === 'li') { if (!$open) { $h .= '<ul class="' . $listClass . '">'; $open = true; } $h .= '<li>' . '<span>' . $T($i[1]) . '</span></li>'; continue; }
        if ($open) { $h .= '</ul>'; $open = false; }
        if ($i[0] === 'p') $h .= '<p class="lp-p">' . $T($i[1]) . '</p>';
        if ($i[0] === 'h3') $h .= '<h3 class="lp-h3 rt-h3">' . $T($i[1]) . '</h3>';
        if ($i[0] === 'note') $h .= '<p class="ns-note">' . $T($i[1]) . '</p>';
    }
    return $h . ($open ? '</ul>' : '');
};
$hero = $P['hero'] ?? 'map';
$hasMapBlock = (bool)array_filter($P['blocks'], fn($b) => $b['type'] === 'map');
include __DIR__ . '/../header.php';
?>
<main class="ns ns--<?= e($hero) ?>">
<section class="ns-hero">
  <div class="lp-wrap">
    <?= $crumbs ?>
    <div class="ns-hero-in">
      <div class="ns-hero-txt">
        <span class="lp-eyebrow"><?= e($P['eyebrow']) ?></span>
        <h1 class="lp-h1"><?= e($P['h1']) ?></h1>
        <p class="lp-lead"><?= $T($P['lead']) ?></p>
        <?= $ctas ?>
      </div>
<?php if ($hero === 'map'): ?>
      <figure class="ns-map"><?= $mapImg ?></figure>
<?php elseif ($hero === 'list'): ?>
      <div class="lp-panel ns-hero-list"><strong>Closest by road</strong><ol><?php foreach (array_slice($near, 0, 3) as $r): ?><li><span><?= e($r[1]) ?></span><b><?= e($dist($r)) ?></b></li><?php endforeach; ?></ol><a class="lp-link" href="#nearest">All nearby hospitals</a></div>
<?php elseif ($hero === 'dark'): ?>
      <dl class="ns-stats"><?php foreach (array_slice($near, 0, 2) as $r): ?><div><dt><?= e($r[1]) ?></dt><dd><?= e($dist($r)) ?></dd></div><?php endforeach; ?><div><dt>AIIMS, New Delhi</dt><dd><?= e(noida_km($sec['km']['aiims'])) ?></dd></div></dl>
<?php endif; ?>
    </div>
  </div>
</section>
<?php $anchored = false; foreach ($P['blocks'] as $n => $b):
    $isH = strpos($b['type'], 'hosp-') === 0; $id = $isH && !$anchored ? ' id="nearest"' : ''; if ($isH) $anchored = true; ?>
<section class="ns-sec<?= $n % 2 ? ' ns-sec--alt' : '' ?> ns-sec--<?= e($b['type']) ?>"<?= $id ?>>
  <div class="lp-wrap">
<?php if ($b['type'] === 'faq'): ?>
    <h2 class="ns-h2"><?= e($b['h2']) ?></h2>
    <div class="lp-faq"><?php foreach ($b['items'] as $i): if ($i[0] === 'h3'): ?><details><summary><?= e($i[1]) ?><?= ICON_CHEV ?></summary><?php elseif ($i[0] === 'p'): ?><p><?= $T($i[1]) ?></p></details><?php endif; endforeach; ?></div>
<?php elseif ($isH): ?>
    <div class="ns-two"><div><h2 class="ns-h2"><?= e($b['h2']) ?></h2><?= $body($b['items']) ?></div><div><?= $hospital(substr($b['type'], 5)) ?></div></div>
<?php elseif ($b['type'] === 'map'): ?>
    <div class="ns-two ns-two--map"><figure class="ns-map"><?= $mapImg ?></figure><div><h2 class="ns-h2"><?= e($b['h2']) ?></h2><?= $body($b['items']) ?></div></div>
<?php elseif ($b['type'] === 'cards'):
    $cards = []; $intro = [];
    foreach ($b['items'] as $i) { if ($i[0] === 'h3') $cards[] = [$i[1], []]; elseif ($cards) $cards[count($cards) - 1][1][] = $i; else $intro[] = $i; } ?>
    <h2 class="ns-h2"><?= e($b['h2']) ?></h2><?= $body($intro) ?>
    <div class="ns-cards"><?php foreach ($cards as [$t, $its]): ?><div class="lp-panel"><h3 class="lp-h3"><?= e($t) ?></h3><?= $body($its) ?></div><?php endforeach; ?></div>
<?php elseif ($b['type'] === 'steps'): ?>
    <div class="ns-two"><h2 class="ns-h2"><?= e($b['h2']) ?></h2><div><?= $body($b['items'], 'ns-steps') ?></div></div>
<?php elseif ($b['type'] === 'panel'): ?>
    <div class="lp-panel ns-panel"><h2 class="ns-h2"><?= e($b['h2']) ?></h2><?= $body($b['items']) ?></div>
<?php else: ?>
    <div class="lp-prose"><h2 class="ns-h2"><?= e($b['h2']) ?></h2><?= $body($b['items']) ?></div>
<?php endif; ?>
  </div>
</section>
<?php endforeach; ?>
<section class="ns-end">
  <div class="lp-wrap">
    <h2 class="ns-h3">Neighbouring sectors</h2>
    <ul class="lp-links"><?php foreach ($sec['near'] as $j): if (noida_has_page($j)): ?><li><a href="<?= noida_url($j) ?>">Sector <?= e($j) ?></a></li><?php endif; endforeach; ?><li><a href="/ambulance/noida/sectors/">All Noida sectors</a></li></ul>
    <p class="lp-note">Road distances measured <?= e(date('j M Y', strtotime($D['measured']))) ?> from the middle of the sector (<a class="lp-link" href="/ambulance/noida/sectors/#method">method</a>). We are a booking helpline; partner operators run the ambulances. Free government ambulance: 108.</p>
  </div>
</section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
