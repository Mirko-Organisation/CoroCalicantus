/* Coro Calicantus — Concerti page: live filters.
   The page already works without JavaScript (the "Filtra" button reloads it
   with ?q=&dal=&al=&vista=). This script does the same filtering instantly
   while typing, with the same rules as concerti.php:
     - text: every word must appear in title, venue or city (no accents, any case)
     - dates: Dal / Al included; swapped if Dal is after Al
     - views: "Prossimi" (today or later) / "Passati" */
(function () {
  'use strict';

  var form = document.querySelector('[data-filters]');
  if (!form) return;

  var q = form.querySelector('#f-q');
  var dal = form.querySelector('#f-dal');
  var al = form.querySelector('#f-al');
  var hiddenView = form.querySelector('input[name="vista"]');
  var reset = form.querySelector('[data-reset]');
  var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-view]'));
  var lists = {};
  document.querySelectorAll('[data-list]').forEach(function (l) { lists[l.getAttribute('data-list')] = l; });
  var count = document.querySelector('[data-count]');
  var empty = document.querySelector('[data-empty]');
  var emptyText = document.querySelector('[data-empty-text]');
  var emptyOther = document.querySelector('[data-empty-other]');
  var otherCount = document.querySelector('[data-other-count]');

  var view = 'prossimi';
  tabs.forEach(function (t) { if (t.getAttribute('aria-current') === 'page') view = t.getAttribute('data-view'); });

  var normalize = function (s) {
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/\u2019/g, "'").replace(/\s+/g, ' ').trim();
  };

  var filters = function () {
    var from = dal.value, to = al.value;           // "" or "YYYY-MM-DD"
    if (from && to && from > to) { var tmp = from; from = to; to = tmp; }
    var words = normalize(q.value).split(' ').filter(Boolean);
    return { words: words, from: from, to: to, text: q.value.trim() };
  };

  var matches = function (row, f) {
    var d = row.getAttribute('data-date');
    if (f.from && d < f.from) return false;
    if (f.to && d > f.to) return false;
    var s = row.getAttribute('data-search');
    for (var i = 0; i < f.words.length; i++) { if (s.indexOf(f.words[i]) === -1) return false; }
    return true;
  };

  var urlFor = function (v, f) {
    var p = new URLSearchParams();
    if (f.text) p.set('q', f.text);
    if (f.from) p.set('dal', f.from);
    if (f.to) p.set('al', f.to);
    if (v === 'passati') p.set('vista', 'passati');
    var s = p.toString();
    return 'concerti.php' + (s ? '?' + s : '') + '#archivio';
  };

  var apply = function () {
    var f = filters();
    var found = { prossimi: 0, passati: 0 };

    Object.keys(lists).forEach(function (name) {
      var list = lists[name];
      var yearHasRows = {};
      list.querySelectorAll('.archive-row').forEach(function (row) {
        var ok = matches(row, f);
        row.hidden = !ok;
        if (ok) { found[name]++; yearHasRows[row.getAttribute('data-date').slice(0, 4)] = true; }
      });
      list.querySelectorAll('.year-divider').forEach(function (h) { h.hidden = !yearHasRows[h.getAttribute('data-year')]; });
      list.hidden = name !== view;
    });

    var n = found[view];
    var other = view === 'prossimi' ? 'passati' : 'prossimi';
    count.textContent = 'Risultati: ' + n + (n === 1 ? ' concerto' : ' concerti');

    empty.hidden = n > 0;
    if (n === 0) {
      var filtered = f.words.length || f.from || f.to;
      emptyText.textContent = filtered ? 'Nessun concerto trovato con questi filtri.'
        : (view === 'prossimi' ? 'Nessun concerto in programma.' : 'Nessun concerto in archivio.');
      emptyOther.hidden = found[other] === 0;
      emptyOther.firstChild.nodeValue = (other === 'passati' ? 'Vedi i concerti passati' : 'Vedi i prossimi concerti') + ' (';
      otherCount.textContent = found[other];
      emptyOther.setAttribute('href', urlFor(other, f));
      emptyOther.setAttribute('data-go', other);
    }

    tabs.forEach(function (t) {
      var v = t.getAttribute('data-view');
      t.setAttribute('aria-current', v === view ? 'page' : 'false');
      t.setAttribute('href', urlFor(v, f));
    });
    reset.setAttribute('href', urlFor(view, { text: '', from: '', to: '' }));
    if (hiddenView) hiddenView.value = view;

    // keep the address bar in step, so reload / share shows the same list
    if (window.history && history.replaceState) history.replaceState(null, '', urlFor(view, f).replace('#archivio', '') + location.hash);
  };

  var timer = 0;
  q.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(apply, 120); });
  [dal, al].forEach(function (el) { el.addEventListener('change', apply); el.addEventListener('input', apply); });
  form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); apply(); });

  var setView = function (v) {
    view = v;
    if (!hiddenView && v === 'passati') {           // the no-JS form needs it too
      hiddenView = document.createElement('input');
      hiddenView.type = 'hidden'; hiddenView.name = 'vista';
      form.appendChild(hiddenView);
    }
    apply();
  };
  tabs.forEach(function (t) {
    t.addEventListener('click', function (e) { e.preventDefault(); setView(t.getAttribute('data-view')); });
  });
  emptyOther.addEventListener('click', function (e) {
    e.preventDefault();
    setView(emptyOther.getAttribute('data-go') || (view === 'prossimi' ? 'passati' : 'prossimi'));
  });
  reset.addEventListener('click', function (e) {
    e.preventDefault();
    q.value = ''; dal.value = ''; al.value = '';
    apply();
    q.focus();
  });
})();
