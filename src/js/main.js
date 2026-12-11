/* Coro Calicantus — draft front end. Small, dependency-free.
   1. Mobile menu (hamburger → "Menu aperto" drawer)
   2. Home concerts slider (arrows + dots on desktop, swipe + dots on mobile) */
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

  /* ---------- 2. Concerts slider ---------- */
  document.querySelectorAll('[data-slider]').forEach(function (root) {
    var viewport = root.querySelector('.slider');
    var track = root.querySelector('.slider__track');
    var cards = Array.prototype.slice.call(track.children);
    var prev = root.querySelector('[data-slider-prev]');
    var next = root.querySelector('[data-slider-next]');
    var dots = Array.prototype.slice.call(root.querySelectorAll('.dots button'));
    var index = 0;
    var desktop = window.matchMedia('(min-width: 1024px)');

    var step = function () {
      var gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0;
      return cards[0].getBoundingClientRect().width + gap;
    };
    var maxIndex = function () {
      var visible = Math.floor((viewport.clientWidth + 1) / step());
      return Math.max(0, cards.length - Math.max(1, visible));
    };
    var paint = function () {
      dots.forEach(function (d, i) { d.setAttribute('aria-current', i === index ? 'true' : 'false'); });
      if (prev) prev.disabled = index <= 0;
      if (next) next.disabled = index >= maxIndex();
    };
    var go = function (i) {
      index = Math.max(0, Math.min(i, cards.length - 1));
      if (desktop.matches) {
        var shift = Math.min(index, maxIndex()) * step();
        track.style.transform = 'translateX(' + (-shift) + 'px)';
      } else {
        viewport.scrollTo({ left: cards[index].offsetLeft - cards[0].offsetLeft, behavior: 'smooth' });
      }
      paint();
    };

    if (prev) prev.addEventListener('click', function () { go(Math.min(index, maxIndex()) - 1); });
    if (next) next.addEventListener('click', function () { go(index + 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });

    // keep dots in sync when swiping on touch screens
    var t;
    viewport.addEventListener('scroll', function () {
      if (desktop.matches) return;
      clearTimeout(t);
      t = setTimeout(function () {
        var i = Math.round(viewport.scrollLeft / step());
        index = Math.max(0, Math.min(i, cards.length - 1));
        paint();
      }, 60);
    }, { passive: true });

    desktop.addEventListener('change', function () { track.style.transform = ''; index = 0; viewport.scrollLeft = 0; paint(); });
    window.addEventListener('resize', function () { if (desktop.matches) go(index); });
    paint();
  });
})();
