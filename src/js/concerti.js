/* Coro Calicantus — Concerti page.
   1. Live filters. The page also works without JavaScript (Filtra reloads it
      with ?q=&dal=&al=&vista=); this does the same instantly, with the same
      rules as concerti.php:
        - text: every word must appear in title, venue, city or organizer
          (no accents, any case)
        - dates: Dal / Al included; swapped if Dal is after Al
        - Mostra: Prossimi / Passati / Tutti. Until the visitor picks one,
          it is "Prossimi" with no search and "Tutti" while searching
        - while searching, the "Prossimo concerto" box is hidden, so the
          results are at the top
   2. Details card: a click on a concert opens its card in a pop-up
      (the card comes from a <template> written by concerti.php). */
(function () {
  'use strict';

  /* ---------- 1. Filters ---------- */
  var form = document.querySelector('[data-filters]');
  if (form) {
    var q = form.querySelector('#f-q');
    var dal = form.querySelector('#f-dal');
    var al = form.querySelector('#f-al');
    var radios = Array.prototype.slice.call(form.querySelectorAll('input[name="vista"]'));
    var reset = form.querySelector('[data-reset]');
    var list = document.querySelector('[data-list]');
    var rows = Array.prototype.slice.call(list.querySelectorAll('.archive-row'));
    var years = Array.prototype.slice.call(list.querySelectorAll('.year-divider'));
    var whenHeads = Array.prototype.slice.call(list.querySelectorAll('[data-when-head]'));
    var featured = document.querySelector('[data-featured]');
    var count = document.querySelector('[data-count]');
    var empty = document.querySelector('[data-empty]');
    var emptyText = document.querySelector('[data-empty-text]');
    var emptyAll = document.querySelector('[data-empty-all]');
    var allCount = document.querySelector('[data-all-count]');

    var view = 'prossimi';
    radios.forEach(function (r) { if (r.checked) view = r.value; });
    var viewChosen = new URLSearchParams(location.search).has('vista');

    var normalize = function (s) {
      return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/\u2019/g, "'").replace(/\s+/g, ' ').trim();
    };

    var filters = function () {
      var from = dal.value, to = al.value;          // "" or "YYYY-MM-DD"
      if (from && to && from > to) { var tmp = from; from = to; to = tmp; }
      var words = normalize(q.value).split(' ').filter(Boolean);
      return { words: words, from: from, to: to, text: q.value.trim(), active: !!(words.length || from || to) };
    };

    var matches = function (row, f) {
      var d = row.getAttribute('data-date');
      if (f.from && d < f.from) return false;
      if (f.to && d > f.to) return false;
      var s = row.getAttribute('data-search');
      for (var i = 0; i < f.words.length; i++) { if (s.indexOf(f.words[i]) === -1) return false; }
      return true;
    };

    var inView = function (row, v) {
      return v === 'tutti' || (v === 'prossimi') === (row.getAttribute('data-when') === 'future');
    };

    var urlFor = function (f, v, chosen) {
      var p = new URLSearchParams();
      if (f.text) p.set('q', f.text);
      if (f.from) p.set('dal', f.from);
      if (f.to) p.set('al', f.to);
      if (chosen) p.set('vista', v);
      var s = p.toString();
      return 'concerti.php' + (s ? '?' + s : '');
    };

    var apply = function () {
      var f = filters();
      if (!viewChosen) view = f.active ? 'tutti' : 'prossimi';
      radios.forEach(function (r) { r.checked = r.value === view; });

      var shown = 0, total = 0, yearSeen = {}, whenSeen = {};
      rows.forEach(function (row) {
        var ok = matches(row, f);
        var when = row.getAttribute('data-when');
        if (ok) { total++; whenSeen[when] = true; }
        var visible = ok && inView(row, view);
        row.hidden = !visible;
        if (visible) { shown++; yearSeen[when + row.getAttribute('data-date').slice(0, 4)] = true; }
      });
      years.forEach(function (h) { h.hidden = !yearSeen[h.getAttribute('data-when') + h.getAttribute('data-year')]; });
      whenHeads.forEach(function (h) { h.hidden = !(view === 'tutti' && whenSeen[h.getAttribute('data-when-head')]); });
      if (featured) featured.hidden = f.active;

      count.textContent = 'Risultati: ' + shown + (shown === 1 ? ' concerto' : ' concerti');
      empty.hidden = shown > 0;
      if (shown === 0) {
        emptyText.textContent = f.active ? 'Nessun concerto trovato con questi filtri.'
          : (view === 'prossimi' ? 'Nessun concerto in programma.' : 'Nessun concerto in archivio.');
        emptyAll.hidden = !(view !== 'tutti' && total > 0);
        allCount.textContent = total;
        emptyAll.setAttribute('href', urlFor(f, 'tutti', true) + '#archivio');
      }
      reset.hidden = !(f.active || viewChosen);

      // keep the address bar in step, so reload / share shows the same list
      if (window.history && history.replaceState) {
        history.replaceState(null, '', urlFor(f, view, viewChosen) + (location.hash === '#archivio' ? '#archivio' : ''));
      }
    };

    var timer = 0;
    q.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(apply, 120); });
    [dal, al].forEach(function (el) { el.addEventListener('change', apply); el.addEventListener('input', apply); });
    radios.forEach(function (r) {
      r.addEventListener('change', function () { if (r.checked) { view = r.value; viewChosen = true; apply(); } });
    });
    form.addEventListener('submit', function (e) {
      e.preventDefault(); clearTimeout(timer); apply();
      if (document.activeElement && document.activeElement.blur) document.activeElement.blur();   // closes the phone keyboard
      count.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    reset.addEventListener('click', function (e) {
      e.preventDefault();
      q.value = ''; dal.value = ''; al.value = '';
      viewChosen = false;
      apply();
      q.focus();
    });
    emptyAll.addEventListener('click', function (e) { e.preventDefault(); view = 'tutti'; viewChosen = true; apply(); });

    apply();
  }

  /* ---------- 2. Details card in a pop-up ---------- */
  var dialog = document.getElementById('concert-dialog');
  if (!dialog || typeof dialog.showModal !== 'function') return;   // old browsers: the links open ?concerto=ID
  var body = dialog.querySelector('[data-dialog-body]');
  var opener = null;

  document.addEventListener('click', function (e) {
    var link = e.target.closest ? e.target.closest('[data-detail]') : null;
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.button > 0) return;
    var tpl = document.getElementById('dettaglio-' + link.getAttribute('data-detail'));
    if (!tpl) return;
    e.preventDefault();
    opener = link;
    body.textContent = '';
    body.appendChild(tpl.content.cloneNode(true));
    var title = body.querySelector('.concert-detail__title');
    if (title) dialog.setAttribute('aria-labelledby', title.id);
    dialog.showModal();
    dialog.scrollTop = 0;
    body.scrollTop = 0;
    var info = body.querySelector('.concert-detail__info');
    if (info) info.scrollTop = 0;
  });
  dialog.querySelector('[data-dialog-close]').addEventListener('click', function () { dialog.close(); });
  // a click on the dark background closes the card
  dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
  dialog.addEventListener('close', function () {
    body.textContent = '';
    document.body.classList.remove('dialog-open');
    if (opener) opener.focus();
  });
  new MutationObserver(function () { document.body.classList.toggle('dialog-open', dialog.open); })
    .observe(dialog, { attributes: true, attributeFilter: ['open'] });
})();
