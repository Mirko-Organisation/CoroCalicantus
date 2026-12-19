/* Coro Calicantus — Progetti page: show one year at a time.
   The timeline points are normal links (#anno-2023), so without JavaScript
   the page simply jumps to that year. With JavaScript only the chosen year is
   shown, the ‹ › arrows move one year back or forward, and the chosen year is
   kept in the middle of the timeline. The address bar keeps the year
   (#anno-2023), so links and reloads open the same year; a link to a project
   (#progetto-...) opens its year. */
(function () {
  'use strict';
  var picker = document.querySelector('[data-year-picker]');
  var groups = Array.prototype.slice.call(document.querySelectorAll('[data-year-group]'));
  if (!picker || !groups.length) return;
  var track = picker.querySelector('[data-year-nav]');
  var links = Array.prototype.slice.call(track.querySelectorAll('[data-year]'));
  var prev = picker.querySelector('[data-year-step="-1"]');
  var next = picker.querySelector('[data-year-step="1"]');
  var current = null;

  var indexOf = function (year) {
    for (var i = 0; i < links.length; i++) if (links[i].getAttribute('data-year') === year) return i;
    return -1;
  };

  // keep the chosen year in the middle of the timeline
  var centre = function (link, smooth) {
    var left = link.offsetLeft - (track.clientWidth - link.offsetWidth) / 2;
    if (track.scrollTo) track.scrollTo({ left: Math.max(0, left), behavior: smooth ? 'smooth' : 'auto' });
    else track.scrollLeft = left;
  };

  var show = function (year, smooth) {
    var i = indexOf(year);
    if (i < 0) return false;
    groups.forEach(function (g) { g.hidden = g.getAttribute('data-year-group') !== year; });
    links.forEach(function (a, j) { a.setAttribute('aria-current', j === i ? 'true' : 'false'); });
    prev.disabled = i === 0;
    next.disabled = i === links.length - 1;
    current = year;
    centre(links[i], smooth);
    return true;
  };

  // go to a year: show it, remember it in the address bar, and if the page
  // was scrolled further down, go back up to the start of that year
  var go = function (year) {
    if (year === current || !show(year, true)) return;
    if (history.replaceState) history.replaceState(null, '', '#anno-' + year);
    var g = document.getElementById('anno-' + year);
    if (g && g.getBoundingClientRect().top < picker.offsetHeight) g.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  // which year does the address point to? (#anno-2023, #copertine-2023 or #progetto-...)
  var yearFromHash = function () {
    var id = decodeURIComponent(location.hash.slice(1));
    if (!id) return null;
    var el = document.getElementById(id);
    var group = el && el.closest ? el.closest('[data-year-group]') : null;
    return group ? group.getAttribute('data-year-group') : null;
  };

  prev.hidden = false;
  next.hidden = false;
  show(yearFromHash() || groups[0].getAttribute('data-year-group'), false);
  if (location.hash) {
    var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (target) target.scrollIntoView();
  }

  links.forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      go(a.getAttribute('data-year'));
    });
  });
  var step = function (d) {
    var i = indexOf(current) + d;
    if (i < 0 || i >= links.length) return;
    go(links[i].getAttribute('data-year'));
  };
  prev.addEventListener('click', function () { step(-1); });
  next.addEventListener('click', function () { step(1); });
  // Left / Right keys on the timeline
  track.addEventListener('keydown', function (e) {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    e.preventDefault();
    step(e.key === 'ArrowLeft' ? -1 : 1);
    links[indexOf(current)].focus({ preventScroll: true });
  });

  // links inside the page (covers, "Torna agli anni") and back/forward
  window.addEventListener('hashchange', function () {
    var y = yearFromHash();
    if (y) show(y, true);
  });
  window.addEventListener('resize', function () {
    var i = indexOf(current);
    if (i >= 0) centre(links[i], false);
  });
})();
