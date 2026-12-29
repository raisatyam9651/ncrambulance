<?php
require_once __DIR__ . '/inc/locations.php';
$static_page = !empty($static_page);

/*
 * Footer: about us and contact, ambulance types, Delhi NCR pages, main routes, every state page
 * (service areas), then the copyright and legal row. All other pages are listed in /html-sitemap.
 * On location pages (state, district and service pages, which set $AREAS with
 * loc_areas_for_state()) each type links to that place's service page, the same URL the page
 * body links to. Everywhere else the types link to the services section of the home page.
 * Neonatal has no location pages, so it always goes to the home page.
 */
$_ftrAreas = $AREAS ?? ($GLOBALS['AREAS'] ?? null);
$_ftrCtx   = is_array($_ftrAreas) ? ($_ftrAreas['ctx'] ?? null) : null;
$_ftrState = $_ftrCtx ? loc_state($_ftrCtx['state']) : null;
$_ftrDist  = ($_ftrState && !empty($_ftrCtx['district'])) ? ($_ftrState['districts'][$_ftrCtx['district']] ?? null) : null;
$_ftrSvc   = loc_services();
$_ftrPath  = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$_ftrLinks = function (array $items) use ($_ftrPath) {
    $h = '';
    foreach ($items as $href => $name) $h .= '<li><a href="' . e($href) . '"' . ($_ftrPath === $href ? ' aria-current="page"' : '') . '>' . e($name) . "</a></li>\n";
    return $h;
};
$_ftrNcr = ['/ambulance/delhi/' => 'Ambulance Service in Delhi', '/ambulance/gurgaon/' => 'Gurgaon', '/ambulance/noida/' => 'Noida', '/ambulance/greater-noida/' => 'Greater Noida',
    '/ambulance/ghaziabad/' => 'Ghaziabad', '/ambulance/faridabad/' => 'Faridabad', '/ambulance/delhi/dwarka/' => 'Dwarka', '/ambulance/noida/sectors/' => 'All Noida sectors'];
$_ftrUp = '/ambulance/uttar-pradesh/';
$_ftrRoutes = ['/ambulance-service-delhi-to-bihar/' => 'Delhi to Bihar Ambulance', '/ambulance/bihar/patna-to-delhi-ambulance/' => 'Patna to Delhi Ambulance',
    $_ftrUp . 'lucknow-to-delhi-ambulance/' => 'Lucknow to Delhi Ambulance', $_ftrUp . 'ambulance-to-lucknow/' => 'Ambulance to Lucknow',
    $_ftrUp . 'gorakhpur-to-lucknow-ambulance/' => 'Gorakhpur to Lucknow Ambulance', $_ftrUp . 'varanasi-to-lucknow-ambulance/' => 'Varanasi to Lucknow Ambulance',
    $_ftrUp . 'prayagraj-to-lucknow-ambulance/' => 'Prayagraj (Allahabad) to Lucknow Ambulance'];
$_ftrStates = [];
foreach (loc_published_states() as $_s) if (!isset($_ftrNcr[url_state($_s)])) $_ftrStates[url_state($_s)] = $_s['name'];
unset($_ftrStates['/ambulance/dadra-and-nagar-haveli-and-daman-and-diu/']);   // left out at the client's request; still in /html-sitemap
asort($_ftrStates);
$_ftrTypes = [];
foreach (['emergency-ambulance', 'icu-ambulance', 'als-ambulance', 'bls-ambulance', 'cardiac-ambulance',
          'ventilator-ambulance', 'neonatal', 'patient-transfer-ambulance', 'air-ambulance', 'dead-body-ambulance'] as $_t) {
    if ($_t === 'dead-body-ambulance') {
        $_href = $_ftrState ? ($_ftrDist ? url_dead_body_district($_ftrState, $_ftrDist) : url_dead_body_state($_ftrState)) : url_dead_body_india();
        $_ftrTypes[] = ['Dead Body Ambulance', $_href, $_ftrState && ($_ftrCtx['svc'] ?? null) === 'dead-body-ambulance'];
        continue;
    }
    if (!isset($_ftrSvc[$_t])) { $_ftrTypes[] = ['Neonatal Ambulance', '/#types', false]; continue; }
    $_href = '/#services';
    if ($_ftrState) $_href = $_ftrDist ? url_district_service($_ftrState, $_ftrDist, $_t) : url_state_service($_ftrState, $_t);
    $_ftrTypes[] = [$_ftrSvc[$_t]['name'], $_href, $_ftrState && ($_ftrCtx['svc'] ?? null) === $_t];
}
?>
<footer class="ftr">
  <div class="ftr-wrap">
    <div class="ftr-cols">
      <section class="ftr-about" aria-labelledby="ftr-about-title">
        <a href="/" class="ftr-brand">
          <span class="ftr-mark">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg>
          </span>
          <span class="ftr-brand-name"><?= e(BRAND) ?></span>
        </a>
        <h2 id="ftr-about-title" class="ftr-col-title">About Us</h2>
        <p><?= e(BRAND) ?> is a 24/7 ambulance booking and dispatch helpline based in Gurugram. Tell us where the patient is, the hospital and their condition. We find a partner ambulance with the right equipment, and you agree the crew and fare before it leaves.</p>
        <a href="tel:<?= PHONE_TEL ?>" class="ftr-tel">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#F87171" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
          <?= e(PHONE_DISPLAY) ?>
        </a>
        <address><?= e(BUSINESS_ADDRESS) ?></address>
        <p class="ftr-more"><a href="/#about">More about us</a> <a href="/contact">Contact us</a></p>
      </section>
      <nav aria-labelledby="ftr-svc-title">
        <h2 id="ftr-svc-title" class="ftr-col-title">Ambulance Services</h2>
        <ul class="ftr-list">
<?php foreach ($_ftrTypes as [$_name, $_href, $_cur]): ?>
          <li><a href="<?= e($_href) ?>"<?= $_cur ? ' aria-current="page"' : '' ?>><?= e($_name) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
      <nav aria-labelledby="ftr-ncr-title">
        <h2 id="ftr-ncr-title" class="ftr-col-title">Delhi NCR</h2>
        <ul class="ftr-list"><?= $_ftrLinks($_ftrNcr) ?></ul>
      </nav>
      <nav aria-labelledby="ftr-routes-title">
        <h2 id="ftr-routes-title" class="ftr-col-title">Popular Routes</h2>
        <ul class="ftr-list ftr-list--one"><?= $_ftrLinks($_ftrRoutes) ?></ul>
      </nav>
    </div>

    <nav class="ftr-areas" aria-labelledby="ftr-areas-title">
      <h2 id="ftr-areas-title" class="ftr-col-title">Service Areas</h2>
      <ul class="ftr-areas-list"><?= $_ftrLinks($_ftrStates) ?></ul>
      <p class="ftr-more"><a href="/ambulance/">All locations in India</a> <a href="/dead-body-ambulance/">Dead Body Ambulance in India</a> <a href="/html-sitemap">All districts and routes</a></p>
    </nav>

    <div class="ftr-bottom">
      <p class="ftr-copy">© <span><?= date('Y') ?></span> <?= e(BRAND) ?>. All rights reserved.</p>
      <div class="ftr-legal">
        <a href="/work-with-us">Register Your Ambulance</a>
        <a href="/privacy-policy.php">Privacy Policy</a>
        <a href="/terms-and-conditions.php">Terms &amp; Conditions</a>
        <a href="/disclaimer.php">Disclaimer</a>
        <a href="/html-sitemap">Sitemap</a>
      </div>
    </div>
    <p class="ftr-disc">This page describes ambulance transportation services only. It does not provide medical advice or diagnosis. In a life-threatening emergency, contact your nearest hospital emergency department.</p>
  </div>
  <div data-show-mobile class="ftr-mob-spacer"></div>
</footer>

<?php if (!$static_page): ?><sc-if value="{{ showFloatingCta }}" hint-placeholder-val="{{ true }}"><?php endif; ?>
  <div data-hide-mobile class="float-ctas">
    <a href="<?= wa_href() ?>" target="_blank" rel="noopener" class="float-wa" aria-label="WhatsApp Us">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"/><path d="M8.8 8.6c.3-.7 1.4-.6 1.7 0l.5 1.1-.7.9c.5 1 1.2 1.7 2.2 2.2l.9-.7 1.1.5c.6.3.7 1.4 0 1.7-1.4.6-3.4-.3-4.6-1.5S8.2 10 8.8 8.6Z"/></svg>
      WhatsApp
    </a>
    <a href="tel:<?= PHONE_TEL ?>" class="float-call">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg>
      Call Ambulance
    </a>
  </div>
<?php if (!$static_page): ?></sc-if><?php endif; ?>

<div data-show-mobile class="mob-bar">
  <a href="tel:<?= PHONE_TEL ?>" class="mob-call">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
    Call
  </a>
  <a href="<?= wa_href() ?>" target="_blank" rel="noopener" class="mob-wa">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
    WhatsApp
  </a>
  <a href="<?= e($mob_book_href ?? '/#book') ?>" class="mob-book">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>
    Book
  </a>
</div>

<?php if (!$static_page): ?>
</x-dc>
<script type="text/x-dc" data-dc-script data-props="{&quot;brandName&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;NCR Ambulance&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;phone&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;+91 7317564794&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;whatsappNumber&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;+91 7317564794&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;showFloatingCta&quot;:{&quot;editor&quot;:&quot;boolean&quot;,&quot;default&quot;:true,&quot;tsType&quot;:&quot;boolean&quot;,&quot;section&quot;:&quot;Conversion&quot;},&quot;showTestimonials&quot;:{&quot;editor&quot;:&quot;boolean&quot;,&quot;default&quot;:true,&quot;tsType&quot;:&quot;boolean&quot;,&quot;section&quot;:&quot;Conversion&quot;}}">
class Component extends DCLogic {
  // The mobile menu is handled by assets/js/site-nav.js and the booking form by assets/js/route-enquiry.js, not here.

  componentDidMount() {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return;
    this._io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.style.transition = 'opacity 520ms cubic-bezier(0.22,1,0.36,1), transform 520ms cubic-bezier(0.22,1,0.36,1)';
        e.target.style.opacity = '1';
        e.target.style.transform = 'none';
        this._io.unobserve(e.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    this._sweep();
  }

  componentDidUpdate() { this._sweep(); }

  _sweep() {
    if (!this._io) return;
    document.querySelectorAll('[data-reveal]:not([data-revealed])').forEach((el) => {
      el.setAttribute('data-revealed', '1');
      el.style.opacity = '0';
      el.style.transform = 'translateY(10px)';
      this._io.observe(el);
    });
  }

  componentWillUnmount() { if (this._io) this._io.disconnect(); }

  renderVals() {
    const brand = this.props.brandName ?? 'NCR Ambulance';
    const phone = this.props.phone ?? '+91 7317564794';
    const wa = this.props.whatsappNumber ?? '+91 7317564794';
    const digits = (s) => String(s).replace(/[^0-9+]/g, '');
    const waDigits = String(wa).replace(/[^0-9]/g, '');
    return {
      brand,
      phone,
      telHref: 'tel:' + digits(phone),
      waHref: waDigits ? 'https://wa.me/' + waDigits : 'https://wa.me/',
      showFloatingCta: this.props.showFloatingCta ?? true,
      showTestimonials: this.props.showTestimonials ?? true
    };
  }
}
</script>
<script src="/assets/js/route-enquiry.js?v=<?= filemtime(__DIR__ . '/assets/js/route-enquiry.js') ?>" defer></script>
<?php endif; ?>
</body>
</html>
