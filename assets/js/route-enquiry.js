/* Enquiry form on route pages and /ambulance/delhi/ (any form with data-wa): builds a WhatsApp message from the fields. Nothing is sent to the website. */
(function () {
  document.querySelectorAll('form[data-wa]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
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
        'Ambulance enquiry: ' + document.title.split('|')[0].trim(),
        'Name: ' + val('name'),
        'Mobile: ' + val('mobile'),
        'Pickup: ' + val('pickup'),
        'Destination: ' + val('drop'),
        'Ambulance: ' + val('type'),
        'Preferred date/time: ' + (when || 'not decided'),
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
  });
})();
