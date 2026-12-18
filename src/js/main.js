/* Coro Calicantus — draft front end. Small, dependency-free.
   1. Mobile menu (hamburger → "Menu aperto" drawer)
   2. Horizontal scrolling: trackpad / wheel / touch native, plus mouse drag,
      arrows, dots and keys for the Home concerts carousel */
(function () {
  'use strict';

  /* ---------- 1. Mobile menu ---------- */
  var menu = document.getElementById('mobile-menu');
  var openBtn = document.querySelector('[data-menu-open]');
  if (menu && openBtn) {
    var closeBtn = menu.querySelector('[data-menu-close]');
    var lastFocus = null;
    var open = function () {
      lastFocus = document.activeElement;
      menu.classList.add('is-open');
      menu.removeAttribute('inert');
      menu.setAttribute('aria-hidden', 'false');
      openBtn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('menu-open');
      if (closeBtn) closeBtn.focus();
    };
    var close = function () {
      menu.classList.remove('is-open');
      menu.setAttribute('inert', '');
      menu.setAttribute('aria-hidden', 'true');
      openBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('menu-open');
      if (lastFocus) lastFocus.focus();
    };
    openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menu.classList.contains('is-open')) close();
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', function (mq) {
      if (mq.matches && menu.classList.contains('is-open')) close();
    });
  }

  /* ---------- 2. Horizontal scrolling (carousel + strips) ----------
     Everything that scrolls sideways is a native overflow-x scroller with
     scroll-snap, so laptop trackpads (two-finger swipe left/right), Shift +
     mouse wheel and touch swipes work out of the box, and a vertical wheel or
     swipe still scrolls the page. JS only adds:
       - mouse drag-to-scroll (for mice without horizontal scrolling)
       - arrow buttons, dots and Left/Right keys for the Home carousel */
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var behavior = reduceMotion ? 'auto' : 'smooth';

  var enableDrag = function (el) {
    var startX = 0, startLeft = 0, moved = false, down = false;
    var refresh = function () { el.classList.toggle('is-draggable', el.scrollWidth > el.clientWidth + 1); };
    el.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0 || el.scrollWidth <= el.clientWidth + 1) return;
      down = true; moved = false; startX = e.clientX; startLeft = el.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) return;
      var dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > 5) { moved = true; el.classList.add('is-dragging'); }
      if (moved) { el.scrollLeft = startLeft - dx; e.preventDefault(); }
    });
    window.addEventListener('pointerup', function () {
      if (!down) return;
      down = false;
      if (moved) {
        // re-enable snapping after the drag so the strip settles on a card
        var left = el.scrollLeft;
        el.classList.remove('is-dragging');
        el.scrollLeft = left;
        el.dispatchEvent(new CustomEvent('dragend'));
      }
    });
    // a drag must not count as a click on the card underneath
    el.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    el.addEventListener('dragstart', function (e) { e.preventDefault(); });
    window.addEventListener('resize', refresh);
    refresh();
  };
  document.querySelectorAll('.slider, .voice-card__members, .covers__grid, .project__members-scroll').forEach(enableDrag);

  document.querySelectorAll('[data-slider]').forEach(function (root) {
    var viewport = root.querySelector('.slider');
    var track = root.querySelector('.slider__track');
    var cards = Array.prototype.slice.call(track.children);
    var prev = root.querySelector('[data-slider-prev]');
    var next = root.querySelector('[data-slider-next]');
    var dots = Array.prototype.slice.call(root.querySelectorAll('.dots button'));
    var index = 0;

    var maxScroll = function () { return viewport.scrollWidth - viewport.clientWidth; };
    var posOf = function (i) { return Math.min(cards[i].offsetLeft - cards[0].offsetLeft, maxScroll()); };
    var current = function () {
      var best = 0, dist = Infinity;
      cards.forEach(function (c, i) { var d = Math.abs(posOf(i) - viewport.scrollLeft); if (d < dist) { dist = d; best = i; } });
      return best;
    };
    // arrows and dots only when there is something to scroll to
    var controls = Array.prototype.slice.call(root.querySelectorAll('[data-slider-controls]'));
    var paint = function () {
      var canScroll = maxScroll() > 1;
      controls.forEach(function (el) { el.hidden = !canScroll; });
      dots.forEach(function (d, i) { d.setAttribute('aria-current', i === index ? 'true' : 'false'); });
      if (prev) prev.disabled = viewport.scrollLeft <= 1;
      if (next) next.disabled = viewport.scrollLeft >= maxScroll() - 1;
    };
    var go = function (i) {
      i = Math.max(0, Math.min(i, cards.length - 1));
      viewport.scrollTo({ left: posOf(i), behavior: behavior });
    };
    var step = function (dir) {
      var i = current();
      // from the end, "back" should go to the card before the first fully visible one
      if (dir < 0 && viewport.scrollLeft >= maxScroll() - 2) {
        for (i = cards.length - 1; i > 0 && posOf(i) >= maxScroll() - 2; i--) {}
        go(i); return;
      }
      go(i + dir);
    };

    if (prev) prev.addEventListener('click', function () { step(-1); });
    if (next) next.addEventListener('click', function () { step(1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });

    // keyboard: the carousel is focusable; Left/Right move one card
    viewport.setAttribute('tabindex', '0');
    viewport.setAttribute('role', 'region');
    viewport.setAttribute('aria-label', 'Concerti: scorri con le frecce, il trackpad o trascinando');
    viewport.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); step(1); }
      else if (e.key === 'ArrowLeft') { e.preventDefault(); step(-1); }
      else if (e.key === 'Home') { e.preventDefault(); go(0); }
      else if (e.key === 'End') { e.preventDefault(); go(cards.length - 1); }
    });

    // dots and arrows follow every kind of scroll (trackpad, wheel, touch, drag, buttons)
    var raf = 0;
    viewport.addEventListener('scroll', function () {
      if (raf) return;
      raf = requestAnimationFrame(function () { raf = 0; index = current(); paint(); });
    }, { passive: true });
    window.addEventListener('resize', function () { index = current(); paint(); });
    paint();
  });
})();
