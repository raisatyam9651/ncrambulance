<?php
/**
 * /work-with-us — ambulance owners and operators register to receive bookings in their area.
 * The form builds a WhatsApp message (assets/js/partner-register.js); nothing is stored on the website.
 * Only facts the business has confirmed go on this page: no fees, commission, payment terms or
 * guaranteed numbers of bookings.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/partials.php';

$static_page    = true;
$page_title     = 'Register Your Ambulance | Work With ' . BRAND;
$page_desc      = 'Own or run an ambulance? Register it free with ' . BRAND . ' to get booking calls for patients near your base, in Delhi NCR and across India. Call ' . PHONE_NUMBER . '.';
$page_canonical = '/work-with-us';
$page_og_image  = '/assets/img/dispatch-desk.webp';
$page_tagline   = 'Work with us';

$crumbs = p_crumbs([['Home', '/'], ['Work With Us', '/work-with-us']], $schemaCrumbs);
$page_schema = [
    schema_webpage('/work-with-us', $page_title, $page_desc, 'WebPage', $page_og_image),
    $schemaCrumbs,
];

$types = ['BLS ambulance (oxygen, stretcher)', 'ALS ambulance', 'Cardiac ambulance', 'ICU ambulance', 'Ventilator ambulance',
          'Neonatal ambulance', 'Patient transfer van', 'Dead body (mortuary) ambulance', 'Air ambulance'];
$hours = ['24 hours', 'Daytime only', 'Night only', 'On call, when free'];

$faqs = [
    ['Is there a fee to register?', 'No. Registering your ambulance with ' . BRAND . ' is free.'],
    ['Will I get a fixed number of bookings?', 'No. A booking goes to an operator whose ambulance type, location and availability suit that patient, so how often we call depends on demand near your base. We do not promise a fixed number of calls.'],
    ['Which areas can I register for?', 'Delhi NCR and the other districts we serve across India. Tell us the town or area where your ambulance is parked and how far you are willing to travel for a pickup.'],
    ['Can I register more than one ambulance?', 'Yes. Put the number of vehicles and every type you run in the form, or add details in the last box. We note each vehicle when we call you back.'],
    ['What happens after I send the form?', 'Our team calls you on the number you give, checks your vehicle and crew details and explains how bookings and payments work with us. You are added to our list for your area only after that call.'],
    ['Is my information stored on this website?', 'No. The button opens WhatsApp with your details filled in, so you can check them before sending them to us. Nothing you type is saved on the website.'],
];

include __DIR__ . '/header.php';
?>
<main>
<?= p_hero(
    $crumbs,
    'For ambulance owners and operators',
    'Register Your Ambulance With ' . BRAND,
    'Own or run an ambulance? Register it with us for free, and when a patient near your base needs the kind of ambulance you run, our dispatch desk can call you with the booking.',
    BRAND . ' is a 24/7 ambulance booking and dispatch helpline. The ambulances we send are run by independent operators. We pass each booking to an operator whose vehicle, location and availability suit the patient.',
    'Hi, I want to register my ambulance with ' . BRAND,
    '/assets/img/dispatch-desk.webp',
    'Dispatch desk staff with headsets taking ambulance booking calls',
    ['Free registration', 'BLS, ALS and cardiac', 'ICU and ventilator', 'Dead body ambulance', 'Delhi NCR and across India']
) ?>

<section class="lp-section alt" id="who">
  <div class="lp-wrap lp-split">
    <div>
      <div class="lp-head">
        <span class="lp-eyebrow">Who can register</span>
        <h2 class="lp-h2">Ambulance owners, operators and hospitals</h2>
      </div>
      <ul class="lp-checks">
        <li>Owners of a single ambulance and operators with a fleet</li>
        <li>Hospitals and nursing homes that run their own ambulances</li>
        <li>Any type: BLS, ALS, cardiac, ICU, ventilator, neonatal, patient transfer, dead body (mortuary) and air ambulances</li>
        <li>Based in Delhi NCR or in any other district we serve</li>
      </ul>
    </div>
    <div class="lp-panel">
      <h3 class="lp-h3">Details we will ask about</h3>
      <ul class="lp-checks">
        <li>Vehicle registration, insurance and the other papers the vehicle must carry</li>
        <li>Driving licence of each driver</li>
        <li>Equipment on board, such as oxygen, stretcher, monitor or ventilator</li>
        <li>Crew who travel with the patient: attendant, paramedic, nurse or doctor</li>
        <li>The hours you are available and how far you travel for a pickup</li>
      </ul>
    </div>
  </div>
</section>

<section class="lp-section" id="how">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">How it works</span>
      <h2 class="lp-h2">From registration to your first booking call</h2>
    </div>
    <div class="lp-steps">
      <div class="lp-step"><h3 class="lp-h3">Send your details</h3><p>Fill in the form below. It opens WhatsApp with your details so you can check them and send them to us.</p></div>
      <div class="lp-step"><h3 class="lp-h3">We call you back</h3><p>Our team calls you to go through your vehicles, crew and documents, and explains how bookings and payments work.</p></div>
      <div class="lp-step"><h3 class="lp-h3">You join the list for your area</h3><p>Once the details are checked, your ambulance is added to the operators we call for your area and ambulance type.</p></div>
      <div class="lp-step"><h3 class="lp-h3">Booking calls</h3><p>When a patient near your base needs your type of ambulance, the dispatch desk calls you with the pickup, destination and patient needs.</p></div>
    </div>
  </div>
</section>

<section class="lp-section alt" id="register">
  <div class="lp-wrap">
    <div class="hp-book-box rt-book">
      <div class="lp-head">
        <span class="lp-eyebrow">Register</span>
        <h2 class="lp-h2">Register your ambulance</h2>
        <p class="lp-p">Registration is free. Fields marked * are needed. Press the button to send them to us on WhatsApp.</p>
      </div>
      <form class="hp-form rt-form pr-form" id="register-form" data-wa="<?= e(WHATSAPP_DIGITS) ?>" novalidate>
        <div class="hp-form-row">
          <label class="hp-field"><span class="hp-label">Your name *</span><input name="name" type="text" autocomplete="name" required class="hp-input" placeholder="Owner or manager"></label>
          <label class="hp-field"><span class="hp-label">Mobile number *</span><input name="mobile" type="tel" inputmode="tel" autocomplete="tel" required class="hp-input" placeholder="10-digit mobile number" pattern="[0-9+ ]{10,14}"></label>
          <label class="hp-field"><span class="hp-label">Company or hospital <span class="hp-label-opt">(if any)</span></span><input name="company" type="text" autocomplete="organization" class="hp-input" placeholder="Business name"></label>
          <label class="hp-field"><span class="hp-label">Base location *</span><input name="base" type="text" required class="hp-input" placeholder="Town or area, district, state"></label>
          <label class="hp-field"><span class="hp-label">Number of ambulances</span><input name="count" type="number" min="1" max="999" inputmode="numeric" class="hp-input" placeholder="1"></label>
          <label class="hp-field"><span class="hp-label">When are you available?</span>
            <select name="hours" class="hp-input hp-input-select"><?php foreach ($hours as $h): ?><option><?= e($h) ?></option><?php endforeach; ?></select>
          </label>
        </div>
        <fieldset class="rt-needs">
          <legend class="hp-label">Ambulance types you run * <span class="hp-label-opt">(tick all that apply)</span></legend>
          <?php foreach ($types as $t): ?><label class="rt-need"><input type="checkbox" name="types" value="<?= e($t) ?>"><span><?= e($t) ?></span></label><?php endforeach; ?>
        </fieldset>
        <label class="hp-field"><span class="hp-label">Anything else <span class="hp-label-opt">(areas you cover, equipment, crew)</span></span><textarea name="notes" rows="3" class="hp-input pr-notes" placeholder="For example: covers all of Patna district, oxygen and monitor on board, paramedic available"></textarea></label>
        <p class="lp-note rt-privacy">Pressing the button opens WhatsApp with these details filled in so you can check them before sending; nothing is saved on this website. Please do not send document photos until our team asks for them.</p>
        <p class="rt-error" role="alert" hidden>Please fill in your name, mobile number and base location, and tick at least one ambulance type.</p>
        <div class="lp-ctas rt-form-ctas">
          <button type="submit" class="btn btn-red rt-submit"><?= ICON_WA ?>Send registration on WhatsApp</button>
          <a class="btn btn-line" href="tel:<?= PHONE_TEL ?>"><?= ICON_PHONE ?>Call <?= e(PHONE_DISPLAY) ?></a>
        </div>
      </form>
    </div>
  </div>
</section>

<section class="lp-section" id="faq">
  <div class="lp-wrap">
    <div class="lp-head">
      <span class="lp-eyebrow">Questions</span>
      <h2 class="lp-h2">Questions from ambulance operators</h2>
    </div>
    <div class="lp-faq">
      <?php foreach ($faqs as [$q, $a]): ?><details><summary><?= e($q) ?><?= ICON_CHEV ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?>
    </div>
    <p class="lp-note">Need an ambulance for a patient instead? Call <a href="tel:<?= PHONE_TEL ?>"><?= e(PHONE_DISPLAY) ?></a> or see our <a href="/ambulance/">ambulance service locations</a>.</p>
  </div>
</section>
</main>
<script src="/assets/js/partner-register.js?v=<?= @filemtime(__DIR__ . '/assets/js/partner-register.js') ?>" defer></script>
<?php include __DIR__ . '/footer.php'; ?>
