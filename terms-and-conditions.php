<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';
$page_title = 'Terms & Conditions - 7317564794';
$page_desc = 'Terms and conditions for using ' . BRAND . ' 24/7 ambulance booking and dispatch helpline (+91 7317564794) across Delhi NCR, UP & Haryana.';
$page_canonical = '/terms-and-conditions.php';
p_crumbs([['Home', '/'], ['Terms & Conditions', '/terms-and-conditions.php']], $_crumbs);
$page_schema = [schema_webpage('/terms-and-conditions.php', $page_title, $page_desc), $_crumbs];
include __DIR__ . '/header.php';
?>
<main class="legal-main">
  <a href="/" class="back-btn back-btn--top">&larr; Back to Home</a>
  
  <h1>Terms & Conditions</h1>

  <h2>1. Acceptance of Terms</h2>
  <p>By accessing our website and utilizing our ambulance dispatch and connection services, you agree to comply with and be bound by these Terms & Conditions. If you disagree with any part of these terms, please do not use our services.</p>

  <h2>2. Nature of Service</h2>
  <p>We act as an aggregator and dispatch connection service. We connect patients with third-party independent ambulance operators. We do not directly own or operate the ambulances dispatched to you.</p>

  <h2>3. User Responsibilities</h2>
  <p>When requesting an ambulance, you must provide accurate and complete information regarding the patient's condition, location, and requirements. Misrepresentation of a medical condition may result in the wrong type of ambulance being dispatched.</p>

  <h2>4. Liability Limitation</h2>
  <p>While we strive to connect you with reliable ambulance partners in the shortest possible time, we are not liable for delays caused by traffic, weather, or operational constraints of the independent ambulance providers. We are also not liable for any medical outcomes or quality of care provided by the third-party medical staff on board.</p>

  <h2>5. Pricing and Payments</h2>
  <p>Fares are determined by distance, ambulance type, and current availability. The final fare is agreed upon between the user and the ambulance provider. We do not process payments directly unless explicitly stated during the booking process.</p>

  <h2>6. Amendments</h2>
  <p>We reserve the right to modify these terms at any time. Changes will be posted on this page, and your continued use of the service constitutes acceptance of the modified terms.</p>

  <a href="/" class="back-btn back-btn--bottom">&larr; Back to Home</a>
</main>
<?php include __DIR__ . '/footer.php'; ?>
