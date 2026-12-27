<?php /* Booking form of the Lucknow route pages and their hub. Uses $C (pickup place), $R['hindi'] and $wa_text. */ ?>
<section id="book" class="hp-book dh-book">
    <div class="hp-wrap">
      <div class="hp-book-box">
        <div class="hp-book-head">
          <div>
            <span class="hp-eyebrow">Booking Request</span>
            <h2 class="hp-book-h2">Book an ambulance from <?= e($C) ?> to Lucknow</h2>
            <p class="hp-book-sub">Share a few details and our dispatch desk will call you back. In an emergency, please call directly: it is always the fastest way.</p>
            <p class="dh-hindi" lang="hi"><?= e($R['hindi']) ?></p>
          </div>
          <span class="hp-book-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
            Requests answered 24×7
          </span>
        </div>
          <form class="hp-form" data-wa="<?= WHATSAPP_DIGITS ?>" method="post" action="<?= e(wa_href($wa_text)) ?>">
            <fieldset class="dh-trip">
              <legend class="hp-label">When is the ambulance needed?</legend>
              <div data-seg class="hp-seg">
                <label class="hp-seg-opt"><input type="radio" name="urgency" value="Emergency, as soon as possible" required><span class="hp-seg-lbl"><span class="hp-dot-red"></span>As soon as possible</span></label>
                <label class="hp-seg-opt"><input type="radio" name="urgency" value="Planned transfer"><span class="hp-seg-lbl">Planned transfer</span></label>
              </div>
            </fieldset>
            <div class="hp-form-row">
              <label class="hp-field">
                <span class="hp-label">Patient Name</span>
                <input name="name" type="text" required placeholder="Full name" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Mobile Number</span>
                <input name="mobile" type="tel" required placeholder="10-digit mobile number" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Where is the patient now?</span>
                <input name="pickup" type="text" required placeholder="Hospital and ward, or address in <?= e($C) ?>" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Where are they going?</span>
                <input name="drop" type="text" required placeholder="KGMU, SGPGI, another hospital" class="hp-input">
              </label>
              <label class="hp-field">
                <span class="hp-label">Ambulance Type</span>
                <select name="type" class="hp-input hp-input-select">
                  <option>Not sure — advise me</option>
                  <option>BLS Ambulance</option>
                  <option>ALS Ambulance</option>
                  <option>ICU Ambulance</option>
                  <option>Ventilator Ambulance</option>
                  <option>Cardiac Ambulance</option>
                  <option>Neonatal Ambulance</option>
                  <option>Patient Transfer</option>
                  <option>Mortuary Ambulance</option>
                </select>
              </label>
              <label class="hp-field">
                <span class="hp-label">Date &amp; Time</span>
                <input name="when" type="datetime-local" class="hp-input hp-input-date">
              </label>
            </div>

            <div class="hp-form-row-align">
              <label class="hp-field-wide">
                <span class="hp-label">Additional Requirements <span class="hp-label-opt">(optional)</span></span>
                <textarea name="notes" rows="2" placeholder="Diagnosis, oxygen or ventilator, bed confirmed or not, family members travelling…" class="hp-input hp-input-area"></textarea>
              </label>
            </div>

            <p class="rt-error" role="alert" hidden>Please fill in the patient name, mobile number, where the patient is and where they are going.</p>
            <div class="hp-form-actions">
              <button type="submit" class="hp-submit">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5V8.5a1 1 0 0 1 1-1h9v9"></path><path d="M13 10.5h3.6l3.4 3.6v2.4h-2.6"></path><circle cx="7.5" cy="17.5" r="2"></circle><circle cx="16.5" cy="17.5" r="2"></circle></svg>
                Send Request on WhatsApp
              </button>
              <a href="tel:<?= PHONE_TEL ?>" class="hp-form-call">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 4 4.6c-.9.4-1.3 1.4-1 2.3a17 17 0 0 0 11 11c.9.3 1.9-.1 2.3-1l1.1-2.6a1.5 1.5 0 0 0-.7-1.9l-2.6-1.3a1.5 1.5 0 0 0-1.8.4l-.9 1.1a12.6 12.6 0 0 1-4.9-4.9l1.1-.9a1.5 1.5 0 0 0 .4-1.8L8.5 4.2a1.5 1.5 0 0 0-1.9-.7Z"></path></svg>
                Call Now
              </a>
              <a href="<?= e(wa_href($wa_text)) ?>" target="_blank" rel="noopener" class="hp-form-wa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.2A8.4 8.4 0 1 1 21 11.5Z"></path></svg>
                WhatsApp Us
              </a>
            </div>
            <p class="hp-form-note">WhatsApp opens with your details filled in. Press send there to reach our dispatch desk. Your details are used only to arrange this ambulance request.</p>
          </form>
      </div>
    </div>
  </section>
