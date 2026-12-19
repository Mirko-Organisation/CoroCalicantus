/* Coro Calicantus — Progetti page: show the projects of one period at a time.
   The period tiles are normal links (#anni-2011-2020), so without JavaScript
   the page simply jumps to that period. With JavaScript only the projects of
   the chosen period are shown. The address bar keeps the period, so links and
   reloads open the same one; a link to a project (#progetto-...) opens its
   period. */
(function () {
  'use strict';
  var nav = document.querySelector('[data-range-nav]');
  var groups = Array.prototype.slice.call(document.querySelectorAll('[data-range-group]'));
  if (!nav || !groups.length) return;
  var tiles = Array.prototype.slice.call(nav.querySelectorAll('[data-range]'));
  var current = null;

  var show = function (key) {
    var found = false;
    groups.forEach(function (g) {
      var on = g.getAttribute('data-range-group') === key;
      g.hidden = !on;
      if (on) found = true;
    });
    if (!found) return false;
    tiles.forEach(function (t) { t.setAttribute('aria-current', t.getAttribute('data-range') === key ? 'true' : 'false'); });
    current = key;
    return true;
  };

  // which period does the address point to? (#anni-..., or #progetto-... inside it)
  var keyFromHash = function () {
    var id = decodeURIComponent(location.hash.slice(1));
    if (!id) return null;
    var el = document.getElementById(id);
    var group = el && el.closest ? el.closest('[data-range-group]') : null;
    return group ? group.getAttribute('data-range-group') : null;
  };

  var active = nav.querySelector('[aria-current="true"]');
  show(keyFromHash() || (active ? active.getAttribute('data-range') : groups[0].getAttribute('data-range-group')));
  if (location.hash) {
    var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (target && target.closest('[data-range-group]')) target.scrollIntoView();
  }

  tiles.forEach(function (t) {
    t.addEventListener('click', function (e) {
      e.preventDefault();
      var key = t.getAttribute('data-range');
      if (key !== current) show(key);
      if (history.replaceState) history.replaceState(null, '', '#anni-' + key);
      var g = document.getElementById('anni-' + key);
      if (g) g.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // links inside the page ("Torna ai periodi") and back/forward
  window.addEventListener('hashchange', function () {
    var k = keyFromHash();
    if (!k) return;
    var wasHidden = k !== current;
    show(k);
    // the target was hidden when the browser tried to scroll to it: scroll now
    if (wasHidden) {
      var el = document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (el) el.scrollIntoView({ block: 'start' });
    }
  });
})();
