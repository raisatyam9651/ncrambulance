<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';
$page_title = 'Contact ' . BRAND . ' - 7317564794';
$page_desc = 'Call or WhatsApp +91 7317564794 for 24/7 ambulance booking across Delhi NCR, UP & Haryana — emergency, ICU, ventilator, cardiac & patient transfer ambulances.';
$page_canonical = '/contact';
p_crumbs([['Home', '/'], ['Contact', '/contact']], $_crumbs);
$page_schema = [
    schema_webpage('/contact', $page_title, $page_desc, 'ContactPage', '/assets/img/emergency-ambulance.webp', ['mainEntity' => ['@id' => SITE_URL . '/#organization']]),
    $_crumbs,
];
include __DIR__ . '/header.php';
?>
<main class="ct-main">
  <h1 class="ct-h1">Contact Us</h1>
  <p class="ct-lead">
    We're here to help 24/7. Whether you need immediate emergency assistance or have questions about our services, please reach out to us using the information below.
  </p>
  
  <div class="ct-grid">
    <!-- Contact Info -->
    <div class="ct-card">
      <h3>Get in Touch</h3>
      
      <div class="ct-list">
        <div class="ct-item">
          <div class="ct-ico ct-ico--red">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </div>
          <div>
            <p class="ct-lbl">24/7 Helpline</p>
            <a href="tel:<?= PHONE_TEL ?>" class="ct-val-link"><?= e(PHONE_DISPLAY) ?></a>
          </div>
        </div>

        <div class="ct-item">
          <div class="ct-ico ct-ico--green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          </div>
          <div>
            <p class="ct-lbl">WhatsApp</p>
            <a href="<?= wa_href() ?>" target="_blank" rel="noopener" class="ct-val-link">Message Us (<?= e(PHONE_DISPLAY) ?>)</a>
          </div>
        </div>

        <div class="ct-item">
          <div class="ct-ico ct-ico--purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          </div>
          <div>
            <p class="ct-lbl">Head Office</p>
            <p class="ct-addr">
              Ground Floor, SupremeWork Co-working Space,<br>
              Plot No. 84, Institutional Area, Sector 32,<br>
              Gurugram, Haryana 122001
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
