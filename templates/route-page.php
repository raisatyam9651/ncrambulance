<?php
/**
 * Delhi-to-destination route page: renders data/routes/pages/{slug}.php block by block.
 * Vars from route.php: $P (page record), $preview (bool).
 * Each page brings its own copy; this file only decides markup, so pages do not share paragraphs.
 */
$GLOBALS['ROUTE_STATE'] = $P['state'];   // {km:place} and friends look the place up in this state first
$H   = $P['hero'];
$url = route_url($P['slug']);
$wa  = $H['wa'] ?? ('Hi, I need an ambulance: ' . $P['crumb']);

$page_title    = $P['title'];
$page_desc     = $P['meta'];
$page_tagline  = $P['tagline'] ?? 'Ambulance · Delhi to ' . ($P['dest_name'] ?? route_dest($P['state'])['name']);
$page_og_image = $H['img'];
$mob_book_href = '#enquiry';

$trail = [['Home', '/'], ['Ambulance locations', '/ambulance/']];
foreach ($P['parents'] ?? [] as $parentSlug) {
    $pp = route_page($parentSlug);
    if ($pp && route_is_published($parentSlug)) $trail[] = [$pp['crumb'], route_url($parentSlug)];
}
$trail[] = [$P['crumb'], $url];
$crumbs = p_crumbs($trail, $schemaCrumbs);

$page_schema = [$schemaCrumbs, route_service_schema($P)];
$AREAS = route_areas_context($P['slug']);

$dest = route_dest($P['state']);
$alt  = false;   // alternate section backgrounds
$sec  = function ($id) use (&$alt) { $alt = !$alt; return '<section class="lp-section' . ($alt ? ' alt' : '') . '" id="' . e($id) . '"><div class="lp-wrap">'; };
$head = function ($b, $extra = '') {
    return '<div class="lp-head">' . (!empty($b['eyebrow']) ? '<span class="lp-eyebrow">' . e($b['eyebrow']) . '</span>' : '')
        . '<h2 class="lp-h2">' . e($b['h2']) . '</h2>'
        . (!empty($b['intro']) ? '<p class="lp-p">' . route_text($b['intro']) . '</p>' : '') . $extra . '</div>';
};
$list = function (array $items, $class = 'lp-checks') { $h = '<ul class="' . $class . '">'; foreach ($items as $i) $h .= '<li>' . route_text($i) . '</li>'; return $h . '</ul>'; };

include __DIR__ . '/../header.php';
?>
<main>
<?php if ($preview && ($P['status'] ?? 'draft') !== 'published'):
    $_st = is_string($P['status'] ?? null) ? $P['status'] : '(missing)'; $_sched = route_publish_date($P['slug']); $_exp = route_publish_plan()[$P['slug']] ?? null;
    $_d = function ($ymd) { return date('j M Y', strtotime($ymd)); }; ?>
<div class="rt-preview" role="status"><strong>Preview:</strong> this page is not published<?= $_st === 'draft' ? ' (draft)' : '' ?>. Visitors get a 404 and search engines are told not to index it (noindex, nofollow). Dashed links point to other drafts.
<?php if ($_st !== 'draft'): ?> Its status is "<?= e($_st) ?>", so the daily job does not publish it.
<?php elseif (!empty($P['published_on'])): ?> It went live on <?= e($_d($P['published_on'])) ?> and was taken down by hand, so the daily job leaves it alone; set 'published' to bring it back.
<?php elseif (route_publish_schedule()['error']): ?> data/routes/publish-schedule.php is missing or has an error, so no go-live date can be shown and the daily job stops until it is fixed.
<?php elseif ($_exp): ?> Should go live on <b><?= e($_d($_exp)) ?></b><?= $_sched && $_exp !== $_sched ? ' (scheduled for ' . e($_d($_sched)) . '; the queue has moved on since)' : '' ?>. The daily GitHub job publishes <?= (int)route_publish_schedule()['per_day'] ?> page(s) a day and can start some hours late.
<?php else: ?> It is not in data/routes/publish-schedule.php, so it is not published automatically.
<?php endif; ?></div>
<?php endif; ?>

<section class="lp-hero">
  <div class="lp-wrap">
    <?= $crumbs ?>
    <div class="lp-hero-grid">
      <div>
        <span class="lp-live"><i></i><?= e($H['eyebrow']) ?></span>
        <h1 class="lp-h1"><?= e($P['h1']) ?></h1>
        <p class="lp-lead"><?= route_text($H['lead']) ?></p>
        <?php if (!empty($H['body'])): ?><p class="lp-p"><?= route_text($H['body']) ?></p><?php endif; ?>
        <div class="lp-ctas">
          <a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><?= ICON_PHONE ?>Call <?= e(PHONE_DISPLAY) ?></a>
          <a class="btn btn-wa" href="<?= e(wa_href($wa)) ?>" target="_blank" rel="noopener"><?= ICON_WA ?>WhatsApp us</a>
          <a class="btn btn-line" href="#enquiry">Send an enquiry</a>
        </div>
        <div class="lp-chips"><?php foreach ($H['chips'] as $c): ?><span class="lp-chip"><b></b><?= route_text($c) ?></span><?php endforeach; ?></div>
      </div>
      <div class="lp-hero-img<?= !empty($H['map']) ? ' rt-hero-map' : '' ?>">
        <img src="<?= e($H['img']) ?>" alt="<?= e($H['alt']) ?>" width="<?= (int)$H['img_w'] ?>" height="<?= (int)$H['img_h'] ?>" fetchpriority="high" decoding="async">
        <?php if (!empty($H['badge'])): ?><span class="lp-hero-badge"><?= ICON_PHONE ?> <?= e($H['badge']) ?></span><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php foreach ($P['blocks'] as $b): switch ($b['type']):

case 'prose': ?>
<?= $sec($b['id']) ?>
    <div class="lp-prose">
      <?= $head($b) ?>
      <?= route_paras($b['paras'] ?? []) ?>
      <?php if (!empty($b['list'])) echo $list($b['list']); ?>
      <?php foreach ($b['subs'] ?? [] as $s): ?>
        <h3 class="lp-h3 rt-h3"><?= e($s['h3']) ?></h3>
        <?= route_paras($s['paras'] ?? []) ?>
        <?php if (!empty($s['list'])) echo $list($s['list']); ?>
      <?php endforeach; ?>
      <?php if (!empty($b['note'])): ?><p class="lp-note"><?= route_text($b['note']) ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php break;

case 'cards': ?>
<?= $sec($b['id']) ?>
    <?= $head($b) ?>
    <div class="lp-grid">
      <?php foreach ($b['items'] as $c): $sz = @getimagesize(__DIR__ . '/..' . $c['img']); ?>
        <div class="lp-card">
          <div class="lp-card-img"><img src="<?= e($c['img']) ?>" alt="<?= e($c['alt']) ?>"<?= $sz ? ' width="' . $sz[0] . '" height="' . $sz[1] . '"' : '' ?> loading="lazy" decoding="async"></div>
          <div class="lp-card-body">
            <h3 class="lp-h3"><?= e($c['title']) ?></h3>
            <p><?= route_text($c['text']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'corridors':
    $D = route_dest($b['state']);
    $byCorr = [];
    foreach ($D['places'] as $slug => $pl) $byCorr[$pl['corridor']][$slug] = $pl;
    ?>
<?= $sec($b['id']) ?>
    <?= $head($b) ?>
    <figure class="rt-diagram">
      <img src="<?= e($b['diagram']['src']) ?>" alt="<?= e($b['diagram']['alt']) ?>" width="<?= (int)$b['diagram']['w'] ?>" height="<?= (int)$b['diagram']['h'] ?>" loading="lazy" decoding="async">
      <figcaption>Schematic, not to scale. Distances in the tables below are measured road distances.</figcaption>
    </figure>
    <?php foreach ($D['corridors'] as $ck => $c): if (empty($byCorr[$ck])) continue; $rows = $byCorr[$ck]; uasort($rows, fn($x, $y) => ($x['km'] ?? 9999) <=> ($y['km'] ?? 9999)); ?>
      <div class="rt-corridor">
        <h3 class="lp-h3"><?= e($c['name']) ?></h3>
        <p class="lp-p"><?= route_text($b['corridor_text'][$ck] ?? '') ?></p>
        <div class="lp-table-wrap rt-table-wrap">
          <table class="lp-table rt-table">
            <thead><tr><th scope="col">District <small>(headquarters)</small></th><th scope="col">Road distance from AIIMS Delhi</th><th scope="col">Plan for (estimate)</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $pl): $anchor = route_is_published($pl['page']) || (!empty($GLOBALS['ROUTE_PREVIEW']) && route_page($pl['page'])) ? 'Delhi to ' . $pl['name'] : $pl['name']; ?>
              <tr>
                <td><?= route_link($pl['page'], $anchor) ?><?php if ($pl['hq'] !== $pl['name']): ?> <small>(<?= e($pl['hq']) ?>)</small><?php endif; ?></td>
                <td><?= $pl['km'] ? e(route_km($pl['km'])) : 'Ask the desk' ?></td>
                <td><?= $pl['km'] ? e(route_hours($pl['km'])) : '–' ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!empty($b['variations_text'])): ?>
      <div class="rt-corridor">
        <h3 class="lp-h3">Route variations</h3>
        <?= $list($b['variations_text']) ?>
      </div>
    <?php endif; ?>
    <p class="lp-note"><?= e($b['table_note']) ?> Distances: <?= e($D['source']) ?>, measured on <?= e(date('j F Y', strtotime($D['measured']))) ?>.</p>
  </div>
</section>
<?php break;

case 'pickups':
    $PK = route_pickups();
    $zones = ['south' => 'South Delhi', 'west' => 'West Delhi', 'north' => 'North Delhi', 'east' => 'East Delhi', 'ncr' => 'NCR cities'];
    ?>
<?= $sec($b['id']) ?>
    <div class="lp-prose">
      <?= $head($b) ?>
      <?= route_paras($b['paras']) ?>
    </div>
    <div class="lp-grid rt-pick-grid">
      <div class="lp-panel">
        <h3 class="lp-h3"><?= e($b['groups']['hospitals']) ?></h3>
        <ul class="rt-plain"><?php foreach ($PK['hospitals'] as $h): ?><li><strong><?= e($h['name']) ?></strong><span><?= e($h['area']) ?></span></li><?php endforeach; ?></ul>
      </div>
      <div class="lp-panel">
        <h3 class="lp-h3"><?= e($b['groups']['transport']) ?></h3>
        <ul class="rt-plain"><?php foreach ($PK['transport'] as $h): ?><li><strong><?= e($h['name']) ?></strong><span><?= e($h['area']) ?></span></li><?php endforeach; ?></ul>
        <h3 class="lp-h3 rt-h3"><?= e($b['groups']['localities']) ?></h3>
        <ul class="rt-plain"><?php foreach ($PK['localities'] as $z => $areas): ?><li><strong><?= e($zones[$z] ?? ucfirst($z)) ?></strong><span><?= e(implode(', ', $areas)) ?></span></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php if (!empty($b['note'])): ?><p class="lp-note"><?= e($b['note']) ?></p><?php endif; ?>
  </div>
</section>
<?php break;

case 'steps': ?>
<?= $sec($b['id']) ?>
    <?= $head($b) ?>
    <div class="lp-steps">
      <?php foreach ($b['steps'] as [$t, $d]): ?><div class="lp-step"><h3 class="lp-h3"><?= e($t) ?></h3><p><?= route_text($d) ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'enquiry':
    $opts = [];
    foreach ($dest['places'] as $pl) $opts[] = $pl['hq'] === $pl['name'] ? $pl['name'] : $pl['hq'] . ' (' . $pl['name'] . ')';
    sort($opts);
    ?>
<?= $sec($b['id']) ?>
    <div class="hp-book-box rt-book">
      <?= $head($b) ?>
      <?= route_enquiry_form($b['dest_default'] ?? '', $opts, $b['id'], $dest['name']) ?>
    </div>
  </div>
</section>
<?php break;

case 'faq': ?>
<?= $sec($b['id']) ?>
    <?= $head($b) ?>
    <div class="lp-faq">
      <?php foreach ($b['items'] as [$q, $a]): ?><details><summary><?= e($q) ?><?= ICON_CHEV ?></summary><p><?= route_text($a) ?></p></details><?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'links': ?>
<?= $sec($b['id']) ?>
    <?= $head($b) ?>
    <ul class="lp-links">
      <?php foreach ($b['items'] as [$href, $text]): $l = route_link($href, $text, false, ''); if (strpos($l, '<a') === 0): ?><li><?= $l ?></li><?php endif; endforeach; ?>
    </ul>
  </div>
</section>
<?php break;

case 'route':
    $PL = route_place($b['place']);
    $M  = $PL['m'] ?? [];
    $pickNames = ['aiims' => 'AIIMS New Delhi, Ansari Nagar', 'igi' => 'IGI Airport, Terminal 3', 'anand-vihar' => 'Anand Vihar, East Delhi', 'noida' => 'Noida Sector 18', 'medanta' => 'Medanta, Sector 38, Gurugram'];
    ?>
<?= $sec($b['id']) ?>
    <div class="lp-split rt-route">
      <div class="lp-prose">
        <?= $head($b) ?>
        <?= route_paras($b['paras'] ?? []) ?>
      </div>
      <div class="rt-route-side">
        <div class="lp-panel rt-facts">
          <h3 class="lp-h3"><?= e($b['facts_title'] ?? 'At a glance') ?></h3>
          <dl class="rt-dl"><?php foreach ($b['facts'] as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= route_text($v) ?></dd></div><?php endforeach; ?></dl>
        </div>
        <?php if (!empty($M['pickups'])): ?>
        <div class="lp-table-wrap rt-table-wrap">
          <table class="lp-table rt-table">
            <caption>Road distance to <?= e($PL['hq']) ?> by pickup point</caption>
            <thead><tr><th scope="col">Pickup in Delhi NCR</th><th scope="col">Distance</th><th scope="col">Plan for</th></tr></thead>
            <tbody>
            <?php foreach ($pickNames as $pk => $pn): if (!isset($M['pickups'][$pk])) continue; ?>
              <tr><td><?= e($pn) ?></td><td><?= e(route_km($M['pickups'][$pk])) ?></td><td><?= e(route_hours($M['pickups'][$pk])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <p class="lp-note"><?= route_text($b['note'] ?? '') ?> Road distances to <?= e($PL['hq']) ?>: OSRM on OpenStreetMap data, <?= e(date('j M Y', strtotime($dest['measured']))) ?>. Plan-for times (50–60 km/h with stops) are estimates, not arrival guarantees.</p>
  </div>
</section>
<?php break;

case 'towns':
    $PL = route_place($b['place']);
    $T  = $PL['m']['towns'] ?? [];
    uasort($T, fn($x, $y) => ($x['km'] ?? 0) <=> ($y['km'] ?? 0));
    ?>
<?= $sec($b['id']) ?>
    <div class="lp-prose">
      <?= $head($b) ?>
    </div>
    <div class="lp-table-wrap rt-table-wrap">
      <table class="lp-table rt-table">
        <thead><tr><th scope="col">Town</th><th scope="col">From AIIMS New Delhi</th><th scope="col">From <?= e($PL['hq']) ?></th><th scope="col">Plan for (estimate)</th></tr></thead>
        <tbody>
          <tr><td><strong><?= e($PL['hq']) ?></strong> <small>(district headquarters)</small></td><td><?= e(route_km($PL['km'])) ?></td><td>–</td><td><?= e(route_hours($PL['km'])) ?></td></tr>
        <?php foreach ($T as $tn => $t): if (empty($t['km'])) continue; ?>
          <tr><td><?= e($b['labels'][$tn] ?? $tn) ?></td><td><?= e(route_km($t['km'])) ?></td><td><?= isset($t['from_hq']) ? e(route_km_local($t['from_hq'])) : '–' ?></td><td><?= e(route_hours($t['km'])) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="lp-prose rt-after-table">
      <?= route_paras($b['paras'] ?? []) ?>
      <?php if (!empty($b['note'])): ?><p class="lp-note"><?= route_text($b['note']) ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php break;

case 'types-compact':
    $hubSlug = $P['parents'][0] ?? '';
    // Names only: what each vehicle carries is explained once, on the parent hub page (avoids the same text on every district page)
    $types = $b['types'] ?? ['Patient transfer with oxygen', 'ALS ambulance', 'ICU ambulance', 'Ventilator ambulance', 'Dead body (mortuary) ambulance', 'Air ambulance'];
    ?>
<?= $sec($b['id']) ?>
    <div class="lp-prose">
      <?= $head($b) ?>
      <?= route_paras($b['paras'] ?? []) ?>
      <div class="lp-chips rt-types"><?php foreach ($types as $t): ?><span class="lp-chip"><b></b><?= e($t) ?></span><?php endforeach; ?></div>
      <?php if ($hubSlug && (route_is_published($hubSlug) || !empty($GLOBALS['ROUTE_PREVIEW']))): ?>
        <p class="lp-note">What each one carries: <?= route_link($hubSlug . '#types', 'ambulance types for the Delhi to ' . route_dest($P['state'])['name'] . ' trip') ?>.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php break;

endswitch; endforeach; ?>

<section class="lp-section lp-section--tight rt-cta">
  <div class="lp-wrap">
    <div class="lp-band">
      <div>
        <span class="lp-live lp-live--dark"><i></i>Dispatch desk</span>
        <h2 class="lp-band-h2"><?= e($P['cta']['h2']) ?></h2>
        <p><?= route_text($P['cta']['text']) ?></p>
        <div class="lp-ctas">
          <a class="btn btn-red" href="tel:<?= PHONE_TEL ?>"><?= ICON_PHONE ?>Call <?= e(PHONE_DISPLAY) ?></a>
          <a class="btn btn-wa" href="<?= e(wa_href($wa)) ?>" target="_blank" rel="noopener"><?= ICON_WA ?>WhatsApp us</a>
        </div>
      </div>
      <div class="lp-band-img"><img src="/assets/img/ambulance-night.webp" alt="Ambulance with its emergency lights on at night" width="1400" height="1050" loading="lazy" decoding="async"></div>
    </div>
    <?= p_disclaimer(loc_govt_number(loc_state($P['state']))) ?>
  </div>
</section>
</main>
<script src="/assets/js/route-enquiry.js?v=<?= @filemtime(__DIR__ . '/../assets/js/route-enquiry.js') ?>" defer></script>
<?php include __DIR__ . '/../footer.php'; ?>
