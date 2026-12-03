<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';
$page_title = 'Privacy Policy - 9911002994 | ' . BRAND;
$page_desc = 'Privacy Policy for ' . BRAND . ' 24/7 ambulance helpline (+91 99110 02994). Learn how we collect, use and protect details shared when booking an ambulance.';
$page_canonical = '/privacy-policy.php';
p_crumbs([['Home', '/'], ['Privacy Policy', '/privacy-policy.php']], $_crumbs);
$page_schema = [schema_webpage('/privacy-policy.php', $page_title, $page_desc), $_crumbs];
include __DIR__ . '/header.php';
?>
<main style='background:var(--canvas);padding:clamp(120px,10vw,160px) clamp(20px,5vw,64px);max-width:800px;margin:0 auto'>
  <a href="/" class="back-btn">&larr; Back to Home</a>
  
  <h1>Privacy Policy & Disclaimer</h1>

  <div class="highlight-box">
    <strong>Important Disclaimer:</strong> We are NOT a direct ambulance provider. We operate as an emergency connection and dispatch service. When you call our helpline or book through our website, we immediately transfer your request and connect you with the nearest independent ambulance provider in your area.
  </div>

  <h2>1. Introduction</h2>
  <p>Welcome to our Ambulance Service connection platform. This Privacy Policy outlines how we collect, use, and protect your information when you use our website or contact our helpline.</p>

  <h2>2. Service Clarification</h2>
  <p>As clearly stated above, we are a dispatch and connection service. We do not own or operate our own fleet of ambulances. Our primary role is to rapidly connect you with third-party ambulance operators situated nearest to your location to ensure quick response times.</p>

  <h2>3. Information We Collect</h2>
  <p>When you book an ambulance through our platform, we may collect the following information:</p>
  <ul>
    <li>Patient Name</li>
    <li>Mobile Number</li>
    <li>Pickup Location (Address, area, or hospital)</li>
    <li>Drop Location</li>
    <li>Type of ambulance required</li>
  </ul>

  <h2>4. How We Use Your Information</h2>
  <p>Your information is used strictly for the purpose of facilitating your emergency request. <strong>We will share your provided name, contact number, and location details with the nearest independent ambulance provider</strong> so they can reach you as quickly as possible. We do not sell or rent your personal information to marketing agencies.</p>

  <h2>5. Data Security</h2>
  <p>We take appropriate security measures to protect against unauthorized access, alteration, disclosure, or destruction of your personal information. However, please note that no method of transmission over the internet or method of electronic storage is 100% secure.</p>

  <h2>6. Changes to This Policy</h2>
  <p>We may update our Privacy Policy from time to time. Any changes will be posted on this page with an updated revision date.</p>

  <h2>7. Contact Us</h2>
  <p>If you have any questions or concerns about this Privacy Policy, please contact us via the contact methods listed on our homepage.</p>

  <a href="/" class="back-btn">&larr; Back to Home</a>
</main>
<?php include __DIR__ . '/footer.php'; ?>
