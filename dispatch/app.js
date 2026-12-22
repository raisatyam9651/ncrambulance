/* Ambulance finder: small helpers. Every page still works without this file. */
(function () {
  'use strict';

  // Changing the ambulance type re-runs the search.
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { if (el.form.querySelector('[name=q]').value.trim()) el.form.submit(); });
  });

  // Ask before deleting.
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) { if (!window.confirm(f.getAttribute('data-confirm'))) ev.preventDefault(); });
  });

  // Filter the driver list as you type.
  var filter = document.querySelector('[data-filter]');
  if (filter) {
    var rows = Array.prototype.slice.call(document.querySelectorAll('[data-row]'));
    var none = document.querySelector('[data-none]');
    filter.addEventListener('input', function () {
      var words = filter.value.toLowerCase().split(/\s+/).filter(Boolean), shown = 0;
      rows.forEach(function (r) {
        var t = r.getAttribute('data-text'), ok = words.every(function (w) { return t.indexOf(w) !== -1; });
        r.hidden = !ok; if (ok) shown++;
      });
      if (none) none.hidden = shown > 0;
    });
  }

  // Fill the driver form from a Work With Us registration pasted from WhatsApp.
  var parseBtn = document.querySelector('[data-parse]');
  if (parseBtn) {
    parseBtn.addEventListener('click', function () {
      var form = parseBtn.form, note = form.querySelector('[data-parse-note]');
      var text = form.querySelector('[data-paste]').value, m = {};
      text.split(/\r?\n/).forEach(function (line) {
        line = line.replace(/^[*_\s]+|[*_\s]+$/g, '');
        var i = line.indexOf(':');
        if (i > 0) m[line.slice(0, i).trim().toLowerCase()] = line.slice(i + 1).trim();
      });
      var empty = function (v) { return !v || /^(none|none given|not given|-)$/i.test(v); };
      var set = function (name, v) { var el = form.elements[name]; if (el && !empty(v)) { el.value = v; return 1; } return 0; };
      var n = set('name', m.name) + set('phone', m.mobile) + set('base', m['base location']);
      if (m.available) {
        var sel = form.elements.hours;
        Array.prototype.forEach.call(sel.options, function (o) { if (o.value && o.value.toLowerCase() === m.available.toLowerCase()) { sel.value = o.value; n++; } });
      }
      var keys = { bls: /\bbls\b/i, als: /\bals\b/i, cardiac: /cardiac/i, icu: /\bicu\b/i, ventilator: /ventilator/i,
        neonatal: /neonatal/i, transfer: /transfer/i, deadbody: /dead body|mortuary/i, air: /\bair\b/i };
      var types = m['ambulance types'] || '';
      form.querySelectorAll('input[name="types[]"]').forEach(function (c) { if (keys[c.value] && keys[c.value].test(types)) { c.checked = true; n++; } });
      var notes = [];
      if (!empty(m['company or hospital'])) notes.push('Company: ' + m['company or hospital']);
      if (!empty(m['number of ambulances'])) notes.push('Ambulances: ' + m['number of ambulances']);
      if (!empty(m['other details'])) notes.push(m['other details']);
      if (notes.length && !form.elements.notes.value.trim()) { form.elements.notes.value = notes.join('. '); n++; }
      note.textContent = n ? 'Filled in. Check the details, then press Find on map or Save.' : 'Could not read that message. Paste the whole registration message.';
    });
  }
})();
