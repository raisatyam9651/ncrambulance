/* /work-with-us registration form: builds a WhatsApp message from the fields. Nothing is sent to the website. */
(function () {
  var form = document.getElementById('register-form');
  if (!form) return;
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var f = form.elements, err = form.querySelector('.rt-error');
    var val = function (n) { return (f[n] && f[n].value || '').trim(); };
    var types = Array.prototype.slice.call(form.querySelectorAll('input[name="types"]:checked')).map(function (c) { return c.value; });
    var missing = ['name', 'mobile', 'base'].filter(function (n) { return !val(n); });
    if (missing.length || !types.length) {
      err.hidden = false;
      (missing.length ? f[missing[0]] : form.querySelector('input[name="types"]')).focus();
      return;
    }
    err.hidden = true;
    var lines = [
      'Ambulance registration (Work with us)',
      'Name: ' + val('name'),
      'Mobile: ' + val('mobile'),
      'Company or hospital: ' + (val('company') || 'none given'),
      'Base location: ' + val('base'),
      'Number of ambulances: ' + (val('count') || 'not given'),
      'Ambulance types: ' + types.join(', '),
      'Available: ' + val('hours'),
      'Other details: ' + (val('notes') || 'none'),
      'Page: ' + location.origin + location.pathname
    ];
    var a = document.createElement('a');
    a.href = 'https://wa.me/' + form.getAttribute('data-wa') + '?text=' + encodeURIComponent(lines.join('\n'));
    a.target = '_blank'; a.rel = 'noopener';
    document.body.appendChild(a); a.click(); a.remove();
  });
})();
