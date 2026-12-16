/* Galleria (draft)
   1. Filter chips: show one group or all.
   2. Lightbox: click a photo to enlarge it. Left/Right keys, swipe, Esc to close.
   Without JavaScript every thumbnail is a plain link to the large image. */
(function () {
  'use strict';

  /* ---------- 1. Filters ---------- */
  var chips = document.querySelectorAll('.gal-chip');
  var sections = document.querySelectorAll('.gal-section');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      var f = chip.getAttribute('data-filter');
      chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
      sections.forEach(function (s) { s.hidden = !(f === 'all' || s.getAttribute('data-cat') === f); });
    });
  });

  /* ---------- 2. Lightbox ---------- */
  var lb = document.getElementById('lightbox');
  if (!lb || typeof lb.showModal !== 'function') return; // old browsers: links still work
  var img = lb.querySelector('.lightbox__img');
  var tTitle = lb.querySelector('.lightbox__title');
  var tSub = lb.querySelector('.lightbox__sub');
  var tPos = lb.querySelector('.lightbox__pos');
  var tFile = lb.querySelector('.lightbox__file');
  var tOrig = lb.querySelector('.lightbox__orig');
  var list = [];      // links of the visible sections, in page order
  var index = 0;
  var opener = null;

  function visibleLinks() {
    return Array.prototype.filter.call(document.querySelectorAll('a[data-gal]'), function (a) {
      return !a.closest('.gal-section').hidden;
    });
  }

  function show(i) {
    index = (i + list.length) % list.length;
    var a = list[index];
    img.classList.add('is-loading');
    img.onload = function () { img.classList.remove('is-loading'); };
    img.src = a.getAttribute('href');
    img.width = +a.dataset.w; img.height = +a.dataset.h;
    img.alt = a.querySelector('img').alt;
    tTitle.textContent = a.dataset.title;
    tSub.textContent = a.dataset.sub + (a.dataset.uses ? ' — usata in: ' + a.dataset.uses : '');
    tPos.textContent = (index + 1) + ' / ' + list.length;
    tFile.textContent = a.dataset.file;
    tOrig.href = a.dataset.orig;
    // preload neighbours so next/previous feel instant
    [index + 1, index - 1].forEach(function (j) {
      var n = list[(j + list.length) % list.length];
      if (n) { var p = new Image(); p.src = n.getAttribute('href'); }
    });
  }

  function open(a) {
    list = visibleLinks();
    opener = a;
    lb.showModal();
    document.body.classList.add('lb-open');
    show(list.indexOf(a));
    lb.querySelector('[data-lb-close]').focus();
  }

  function close() { lb.close(); }
  lb.addEventListener('close', function () {
    document.body.classList.remove('lb-open');
    img.removeAttribute('src');
    if (opener) opener.focus();
  });

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[data-gal]');
    if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
    e.preventDefault();
    open(a);
  });

  lb.querySelector('[data-lb-close]').addEventListener('click', close);
  lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(index - 1); });
  lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(index + 1); });

  // click on the dark area around the photo closes the view
  lb.addEventListener('click', function (e) {
    if (swiped) { swiped = false; return; }
    if (e.target === lb || e.target.classList.contains('lightbox__stage')) close();
  });

  lb.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') { e.preventDefault(); show(index + 1); }
    else if (e.key === 'ArrowLeft') { e.preventDefault(); show(index - 1); }
    else if (e.key === 'Home') { e.preventDefault(); show(0); }
    else if (e.key === 'End') { e.preventDefault(); show(list.length - 1); }
    // Esc is handled by <dialog> itself
  });

  // swipe (touch, pen, or mouse drag); vertical scroll / pinch are left to the browser
  var sx = null, sy = 0, st = 0, swiped = false;
  var stage = lb.querySelector('.lightbox__stage');
  stage.addEventListener('pointerdown', function (e) {
    swiped = false;
    if (!e.isPrimary) { sx = null; return; }
    sx = e.clientX; sy = e.clientY; st = Date.now();
  });
  stage.addEventListener('pointermove', function (e) {
    if (sx === null || !e.isPrimary) return;
    var dx = e.clientX - sx;
    if (Math.abs(dx) > Math.abs(e.clientY - sy)) img.style.transform = 'translateX(' + dx * 0.6 + 'px)';
  });
  function end(e) {
    if (sx === null) return;
    var dx = e.clientX - sx, dy = e.clientY - sy;
    img.style.transform = '';
    var fast = Date.now() - st < 400;
    if (Math.abs(dx) > Math.abs(dy) && (Math.abs(dx) > 60 || (fast && Math.abs(dx) > 30))) {
      show(index + (dx < 0 ? 1 : -1));
      swiped = true;
    }
    sx = null;
  }
  stage.addEventListener('pointerup', end);
  stage.addEventListener('pointercancel', function () { sx = null; img.style.transform = ''; });
})();
