/* Coro Calicantus — Progetti page: show one year at a time.
   The year buttons are normal links (#anno-2023), so without JavaScript the
   page simply jumps to that year. With JavaScript only the chosen year is
   shown. The address bar keeps the year (#anno-2023), so links and reloads
   open the same year; a link to a project (#progetto-...) opens its year. */
(function () {
  'use strict';
  var nav = document.querySelector('[data-year-nav]');
  var groups = Array.prototype.slice.call(document.querySelectorAll('[data-year-group]'));
  if (!nav || !groups.length) return;
  var links = Array.prototype.slice.call(nav.querySelectorAll('[data-year]'));

  var show = function (year) {
    var found = false;
    groups.forEach(function (g) {
      var on = g.getAttribute('data-year-group') === year;
      g.hidden = !on;
      if (on) found = true;
    });
    if (!found) return false;
    links.forEach(function (a) { a.setAttribute('aria-current', a.getAttribute('data-year') === year ? 'true' : 'false'); });
    return true;
  };

  // which year does the address point to? (#anno-2023, #copertine-2023 or #progetto-...)
  var yearFromHash = function () {
    var id = decodeURIComponent(location.hash.slice(1));
    if (!id) return null;
    var el = document.getElementById(id);
    var group = el && el.closest ? el.closest('[data-year-group]') : null;
    return group ? group.getAttribute('data-year-group') : null;
  };

  var start = yearFromHash() || groups[0].getAttribute('data-year-group');
  show(start);
  if (location.hash) {
    var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (target) target.scrollIntoView();
  }

  links.forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var year = a.getAttribute('data-year');
      show(year);
      if (history.replaceState) history.replaceState(null, '', '#anno-' + year);
      var g = document.getElementById('anno-' + year);
      if (g) g.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // links inside the page (covers, "Torna agli anni") and back/forward
  window.addEventListener('hashchange', function () {
    var y = yearFromHash();
    if (y) show(y);
  });
})();
