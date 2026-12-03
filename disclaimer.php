<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';
$page_title = 'Disclaimer - 9911002994 | ' . BRAND;
$page_desc = 'Disclaimer for ' . BRAND . ' (+91 99110 02994) — a 24/7 ambulance booking and dispatch helpline connecting patients with independent ambulance operators.';
$page_canonical = '/disclaimer.php';
p_crumbs([['Home', '/'], ['Disclaimer', '/disclaimer.php']], $_crumbs);
$page_schema = [schema_webpage('/disclaimer.php', $page_title, $page_desc), $_crumbs];
include __DIR__ . '/header.php';
?>
<main style='background:var(--canvas);padding:clamp(120px,10vw,160px) clamp(20px,5vw,64px);max-width:800px;margin:0 auto'>
  <a href="/" class="back-btn" style="display:inline-block;margin-bottom:24px;color:var(--purple-600);font-weight:700;text-decoration:none">&larr; Back to Home</a>
  
  <h1 style="margin-bottom:32px;font-weight:900;font-size:clamp(32px,5vw,48px);color:var(--ink)">Disclaimer</h1>

  <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);padding:24px;border-radius:16px;margin-bottom:32px">
    <strong style="color:#DC2626;font-size:18px">Important Notice:</strong>
    <p style="margin:12px 0 0;font-size:16px;line-height:1.6;color:var(--ink)">We are an emergency dispatch and connection network. We do NOT directly own or operate the ambulances. Our service is designed to connect you rapidly with the nearest independent third-party ambulance operators.</p>
  </div>

  <h2 style="margin-top:32px;font-size:24px;color:var(--ink)">Not Medical Advice</h2>
  <p style="font-size:16px;line-height:1.6;color:var(--ink-soft)">The content on this website is provided for informational and booking purposes only. It is not intended to be a substitute for professional medical advice, diagnosis, or treatment. Always seek the advice of your physician or other qualified health provider with any questions you may have regarding a medical condition.</p>

  <h2 style="margin-top:32px;font-size:24px;color:var(--ink)">Service Fulfillment</h2>
  <p style="font-size:16px;line-height:1.6;color:var(--ink-soft)">By using our platform, you acknowledge that the actual medical transportation and care is provided by independent third-party contractors. We do not guarantee the availability, response time, or specific medical outcome of the services rendered by these third parties.</p>

  <h2 style="margin-top:32px;font-size:24px;color:var(--ink)">Website Accuracy</h2>
  <p style="font-size:16px;line-height:1.6;color:var(--ink-soft)">While we endeavor to keep the information up to date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose.</p>

  <a href="/" class="back-btn" style="display:inline-block;margin-top:40px;color:var(--purple-600);font-weight:700;text-decoration:none">&larr; Back to Home</a>
</main>
<?php include __DIR__ . '/footer.php'; ?>
