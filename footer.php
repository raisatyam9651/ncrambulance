<?php
require_once __DIR__ . '/inc/locations.php';
$static_page = !empty($static_page);
$AREAS = $GLOBALS['AREAS'] ?? (isset($areas_state) ? loc_areas_for_state($areas_state) : null) ?? loc_areas_default();
?>
<footer class="ftr">
  <div class="ftr-wrap">
    <div class="ftr-grid">
      <div class="ftr-brand-col">
        <div class="ftr-brand">
          <span class="ftr-mark">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle><path d="M6 11h4M8 9v4"></path></svg>
          </span>
          <span class="ftr-brand-name"><?= e(BRAND) ?></span>
        </div>
        <p class="ftr-desc">24/7 ambulance service across Delhi, Gurgaon, Noida, Ghaziabad and Faridabad — emergency response, hospital transfers and patient transportation.</p>
        <span class="ftr-live"><span class="ftr-live-dot"></span>24/7 availability</span>
      </div>

      <div>
        <h3 class="ftr-col-title">Ambulance Services</h3>
        <ul class="ftr-list">
          <li><a href="/#services" class="foot-link">Emergency Ambulance</a></li>
          <li><a href="/#services" class="foot-link">ICU Ambulance</a></li>
          <li><a href="/#services" class="foot-link">ALS Ambulance</a></li>
          <li><a href="/#services" class="foot-link">BLS Ambulance</a></li>
          <li><a href="/#services" class="foot-link">Cardiac Ambulance</a></li>
          <li><a href="/#services" class="foot-link">Ventilator Ambulance</a></li>
          <li><a href="/#services" class="foot-link">Neonatal Ambulance</a></li>
          <li><a href="/#services" class="foot-link">Patient Transfer</a></li>
          <li><a href="/#services" class="foot-link">Air Ambulance</a></li>
        </ul>
      </div>

      <div>
        <h3 class="ftr-col-title">Service Areas</h3>
        <ul class="ftr-list">
          <li><a href="/ambulance/delhi/" class="foot-link">Delhi</a></li>
          <li><a href="/ambulance/gurgaon/" class="foot-link">Gurgaon</a></li>
          <li><a href="/ambulance/noida/" class="foot-link">Noida</a></li>
          <li><a href="/ambulance/ghaziabad/" class="foot-link">Ghaziabad</a></li>
          <li><a href="/ambulance/faridabad/" class="foot-link">Faridabad</a></li>
          <li><a href="/ambulance/greater-noida/" class="foot-link">Greater Noida</a></li>
<?php foreach (loc_published_states() as $_s): ?>
          <li><a href="<?= url_state($_s) ?>" class="foot-link"><?= e($_s['name']) ?></a></li>
<?php endforeach; ?>
          <li><a href="/ambulance/bihar/" class="foot-link">Bihar to Delhi</a></li>
          <li><a href="/ambulance/jharkhand/" class="foot-link">Jharkhand to Delhi</a></li>
          <li><a href="/ambulance/" class="foot-link ftr-all-loc">All locations &rarr;</a></li>
        </ul>
      </div>

      <div>
        <h3 class="ftr-col-title">Quick Links</h3>
        <ul class="ftr-list">
          <li><a href="/#about" class="foot-link">About</a></li>
          <li><a href="/#services" class="foot-link">Services</a></li>
          <li><a href="/#types" class="foot-link">Ambulance Types</a></li>
          <li><a href="/#areas" class="foot-link">Areas We Serve</a></li>
          <li><a href="/blog/" class="foot-link">Blog</a></li>
          <li><a href="/#faqs" class="foot-link">FAQs</a></li>
          <li><a href="/contact" class="foot-link">Contact</a></li>
        </ul>
      </div>

      <div>
        <h3 class="ftr-col-title">Contact</h3>
        <ul class="ftr-contact-list">
          <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg><a href="tel:<?= PHONE_TEL ?>" class="ftr-tel"><?= e(PHONE_DISPLAY) ?></a></li>
          <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg><a href="<?= wa_href() ?>" target="_blank" rel="noopener" class="ftr-wa">WhatsApp us</a></li>
          <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"></rect><path d="m4 7 8 6 8-6"></path></svg><?php /* TODO: add business email */ ?>Email: coming soon</li>
          <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>Ground Floor, SupremeWork Co-working Space, Plot No. 84, Institutional Area, Sector 32, Gurugram, Haryana 122001</li>
        </ul>
      </div>
    </div>


<?php if ($AREAS && $AREAS['links']): ?>
    <details class="areas">
      <summary>
        <span><?= e($AREAS['title']) ?><span class="areas-count"><?= count($AREAS['links']) ?> locations</span></span>
        <svg class="areas-chev" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg>
      </summary>
      <div class="areas-body">
        <a class="areas-parent" href="<?= e($AREAS['parent_href']) ?>"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5m-7 7 7-7 7 7"></path></svg><?= e($AREAS['parent_text']) ?></a>
        <ul class="areas-cols">
<?php foreach ($AREAS['links'] as $_l): ?>
          <li><a href="<?= e($_l['href']) ?>"<?= $_l['current'] ? ' aria-current="page"' : '' ?>><?= e($_l['text']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
    </details>
<?php endif; ?>
    <div class="ftr-bottom">
      <p class="ftr-copy">© <span><?= date('Y') ?></span> <?= e(BRAND) ?>. All rights reserved.</p>
      <div class="ftr-legal">
        <a href="/privacy-policy.php">Privacy Policy</a>
        <a href="/terms-and-conditions.php">Terms &amp; Conditions</a>
        <a href="/disclaimer.php">Disclaimer</a>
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
  <a href="/#book" class="mob-book">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>
    Book
  </a>
</div>

<?php if (!$static_page): ?>
</x-dc>
<script type="text/x-dc" data-dc-script data-props="{&quot;brandName&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;NCR Ambulance&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;phone&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;+91 7317564794&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;whatsappNumber&quot;:{&quot;editor&quot;:&quot;text&quot;,&quot;default&quot;:&quot;+91 7317564794&quot;,&quot;tsType&quot;:&quot;string&quot;,&quot;section&quot;:&quot;Business details&quot;},&quot;showFloatingCta&quot;:{&quot;editor&quot;:&quot;boolean&quot;,&quot;default&quot;:true,&quot;tsType&quot;:&quot;boolean&quot;,&quot;section&quot;:&quot;Conversion&quot;},&quot;showTestimonials&quot;:{&quot;editor&quot;:&quot;boolean&quot;,&quot;default&quot;:true,&quot;tsType&quot;:&quot;boolean&quot;,&quot;section&quot;:&quot;Conversion&quot;}}">
class Component extends DCLogic {
  state = { menuOpen: false, sent: false };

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
      menuOpen: this.state.menuOpen,
      sent: this.state.sent,
      notSent: !this.state.sent,
      showFloatingCta: this.props.showFloatingCta ?? true,
      showTestimonials: this.props.showTestimonials ?? true,
      toggleMenu: () => this.setState((s) => ({ menuOpen: !s.menuOpen })),
      closeMenu: () => this.setState({ menuOpen: false }),
      submitBooking: (e) => { e.preventDefault(); this.setState({ sent: true }); },
      resetBooking: () => this.setState({ sent: false })
    };
  }
}
</script>
<?php endif; ?>
</body>
</html>
