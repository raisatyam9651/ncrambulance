/* Enquiry form on the home, city and route pages (any form with data-wa): builds a WhatsApp message from the fields.
   Nothing is sent to the website. One listener on document, because the React runtime pages draw their form after load. */
(function () {
  document.addEventListener('submit', function (ev) {
    var form = ev.target;
    if (!form.matches || !form.matches('form[data-wa]') || form.id === 'register-form') return;
    ev.preventDefault();
    var f = form.elements, err = form.querySelector('.rt-error');
    var val = function (n) { return (f[n] && f[n].value || '').trim(); };
    var missing = ['name', 'mobile', 'pickup', 'drop'].filter(function (n) { return !val(n); });
    if (missing.length) {
      err.hidden = false;
      f[missing[0]].focus();
      return;
    }
    err.hidden = true;
    var needs = Array.prototype.slice.call(form.querySelectorAll('input[name="needs"]:checked')).map(function (c) { return c.value; });
    var hasNeeds = !!form.querySelector('input[name="needs"]');
    var when = val('when').replace('T', ' ');
    var lines = [
      'Ambulance enquiry: ' + document.title.split('|')[0].replace(/\s*-\s*\d{10}\s*$/, '').trim(),
      'Name: ' + val('name'),
      'Mobile: ' + val('mobile'),
      'Pickup: ' + val('pickup'),
      'Destination: ' + val('drop'),
      'Ambulance: ' + val('type'),
      'Preferred date/time: ' + (when || 'not decided'),
      val('trip') ? 'Trip: ' + val('trip') : '',
      val('urgency') ? 'Emergency or planned: ' + val('urgency') : '',
      hasNeeds ? 'Needs: ' + (needs.length ? needs.join(', ') : 'none ticked') : '',
      val('notes') ? 'Additional requirements: ' + val('notes') : '',
      'Page: ' + location.origin + location.pathname
    ].filter(Boolean);
    var url = 'https://wa.me/' + form.getAttribute('data-wa') + '?text=' + encodeURIComponent(lines.join('\n'));
    var a = document.createElement('a');
    a.href = url; a.target = '_blank'; a.rel = 'noopener';
    document.body.appendChild(a); a.click(); a.remove();
  });

  // Links to the form can fill part of it in: data-drop="Patna, Bihar" and data-trip="home" (a radio's data-trip-id).
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest && ev.target.closest('a[data-trip], a[data-drop]');
    var form = a && document.querySelector('form[data-wa]');
    if (!form) return;
    var drop = a.getAttribute('data-drop'), trip = a.getAttribute('data-trip');
    if (drop && form.elements.drop) form.elements.drop.value = drop;
    var radio = trip && form.querySelector('input[data-trip-id="' + trip + '"]');
    if (radio) radio.checked = true;
  });
})();
