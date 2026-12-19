<?php
/* Concerti: next concert + archive of all concerts from the database.

   Filters (all in one bar): text, Dal / Al, and which concerts to show:
     Prossimi (today or later, soonest first) - default when nothing is searched
     Passati  (newest first)
     Tutti    (prossimi first, then passati) - default as soon as something is searched
   While searching, the "Prossimo concerto" box is hidden so the results are on top.
   Each concert has a poster on the left; a click opens the same details card
   for every concert (a pop-up with JavaScript, ?concerto=ID without).
   Live filtering is done by js/concerti.js with the same rules as here. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$today = today();
$dbOk  = db() !== null;
$all   = db_rows(
    'SELECT id, title, italiacori_title, event_date, start_time, venue, city, organizer,
            description_html, cover_image_path, italiacori_id, italiacori_url
       FROM concerts
      ORDER BY event_date ASC, start_time IS NULL, start_time ASC, id ASC'
);

/* ---- filters from the address bar (?q=&dal=&al=&vista=&concerto=) ---- */
$q     = mb_substr(trim(input_str($_GET, 'q')), 0, 100);
$from  = parse_date_input(input_str($_GET, 'dal'));
$to    = parse_date_input(input_str($_GET, 'al'));
if ($from !== '' && $to !== '' && $from > $to) { [$from, $to] = [$to, $from]; }
$words = array_values(array_filter(explode(' ', search_key($q)), 'strlen'));
$hasFilters = $words || $from !== '' || $to !== '';
$views = ['prossimi' => 'Prossimi', 'passati' => 'Passati', 'tutti' => 'Tutti'];
$vista = input_str($_GET, 'vista');
$viewChosen = isset($views[$vista]);
$view  = $viewChosen ? $vista : ($hasFilters ? 'tutti' : 'prossimi');
$openId = (int) input_str($_GET, 'concerto');

/* ---- prepare rows: upcoming (soonest first), then past (newest first) ---- */
$future = [];
$past = [];
$byId = [];
foreach ($all as $c) {
    $c['when']   = $c['event_date'] >= $today ? 'future' : 'past';
    $c['search'] = search_key(implode(' ', [$c['title'], $c['italiacori_title'], $c['venue'], $c['city'], $c['organizer']]));
    $match = true;
    foreach ($words as $w) { if (strpos($c['search'], $w) === false) { $match = false; break; } }
    if ($from !== '' && $c['event_date'] < $from) { $match = false; }
    if ($to !== '' && $c['event_date'] > $to) { $match = false; }
    $c['match']  = $match;
    $c['poster'] = concert_poster($c);
    if ($c['when'] === 'future') { $future[] = $c; } else { $past[] = $c; }
    $byId[(int) $c['id']] = $c;
}
$rows = array_merge($future, array_reverse($past));
$next = $future[0] ?? null;
$open = $byId[$openId] ?? null;

$count = ['future' => 0, 'past' => 0];
foreach ($rows as $c) { if ($c['match']) { $count[$c['when']]++; } }
$shown = $view === 'prossimi' ? $count['future'] : ($view === 'passati' ? $count['past'] : $count['future'] + $count['past']);
$totalMatches = $count['future'] + $count['past'];

function in_view(array $c, string $view): bool
{
    return $view === 'tutti' || ($view === 'prossimi') === ($c['when'] === 'future');
}

/** Link to this page keeping the filters. */
function concerti_url(array $p): string
{
    $p = array_filter($p, fn($v) => $v !== '' && $v !== null);
    return 'concerti.php' . ($p ? '?' . http_build_query($p) : '');
}

function result_text(int $n): string
{
    return 'Risultati: ' . $n . ($n === 1 ? ' concerto' : ' concerti');
}

/** Date + time line: "Sabato 20 marzo 2027 · ore 20:30" */
function when_text(array $c): string
{
    $time = time_short($c['start_time']);
    return date_long($c['event_date']) . ($time ? ' · ore ' . $time : '');
}

/** The details card: the same for every concert. */
function concert_card(array $c, string $headingId): string
{
    $place = place_text($c['venue'], $c['city']);
    $time  = time_short($c['start_time']);
    $text  = safe_html($c['description_html']);
    $past  = $c['when'] === 'past';
    $h  = '<article class="concert-detail" aria-labelledby="' . e($headingId) . '">' . "\n";
    if ($c['poster']) {
        $h .= '  <a class="concert-detail__poster" href="' . e($c['poster']['large']) . '" target="_blank" rel="noopener" title="Apri la locandina">'
            . img_tag($c['poster']['large'], 'Locandina: ' . $c['title']) . "</a>\n";
    } else {
        $h .= '  <div class="concert-detail__poster ph" role="img" aria-label="Locandina non disponibile">Locandina non disponibile</div>' . "\n";
    }
    $h .= "  <div class=\"concert-detail__info\">\n";
    $h .= '    <span class="badge' . ($past ? ' badge--muted' : '') . '">' . ($past ? 'Concerto passato' : 'In programma') . "</span>\n";
    $h .= '    <h2 class="heading-m text-ink concert-detail__title" id="' . e($headingId) . '">' . e($c['title']) . "</h2>\n";
    $h .= "    <dl class=\"concert-detail__list\">\n";
    $h .= '      <div><dt class="eyebrow">Data</dt><dd>' . e(date_long($c['event_date'])) . "</dd></div>\n";
    if ($time) { $h .= '      <div><dt class="eyebrow">Ora</dt><dd>' . e($time) . "</dd></div>\n"; }
    if (trim((string) $c['venue']) !== '') { $h .= '      <div><dt class="eyebrow">Luogo</dt><dd>' . e($c['venue']) . "</dd></div>\n"; }
    if (trim((string) $c['city']) !== '') { $h .= '      <div><dt class="eyebrow">Città</dt><dd>' . e($c['city']) . "</dd></div>\n"; }
    if (trim((string) $c['organizer']) !== '') { $h .= '      <div><dt class="eyebrow">Organizza</dt><dd>' . e($c['organizer']) . "</dd></div>\n"; }
    $h .= "    </dl>\n";
    if ($text !== '') { $h .= "    <div class=\"concert-detail__text\">\n" . $text . "\n    </div>\n"; }
    $actions = '';
    if ($place !== '' && !$past) {
        $actions .= '<a class="btn btn--primary" href="https://www.google.com/maps/search/?api=1&amp;query=' . e(rawurlencode($place)) . '" target="_blank" rel="noopener">Come arrivare →</a>';
    }
    if (!empty($c['italiacori_url']) && preg_match('#^https://(www\.)?italiacori\.it/#', $c['italiacori_url'])) {
        $actions .= '<a class="btn btn--secondary" href="' . e($c['italiacori_url']) . '" target="_blank" rel="noopener">Scheda su Italia Cori ↗</a>';
    }
    if ($actions !== '') { $h .= '    <div class="concert-detail__actions">' . $actions . "</div>\n"; }
    $h .= "  </div>\n</article>\n";
    return $h;
}

/** One row of the list: poster on the left, text on the right. */
function archive_row(array $c, string $view): string
{
    $place = place_text($c['venue'], $c['city']);
    $desc  = excerpt($c['description_html']);
    $url   = 'concerti.php?concerto=' . (int) $c['id'] . '#dettaglio';
    $hidden = !$c['match'] || !in_view($c, $view);
    $h  = '          <article class="archive-row archive-row--poster" id="concerto-' . (int) $c['id'] . '" data-date="' . e($c['event_date'])
        . '" data-when="' . $c['when'] . '" data-search="' . e($c['search']) . '"' . ($hidden ? ' hidden' : '') . ">\n";
    if ($c['poster']) {
        $h .= '            <div class="archive-row__poster">' . img_tag($c['poster']['thumb'], '') . "</div>\n";
    } else {
        $h .= '            <div class="archive-row__poster archive-row__poster--empty" aria-hidden="true"><span>' . date('d', strtotime($c['event_date']))
            . '</span><span class="eyebrow">' . IT_MONTHS_SHORT[(int) date('n', strtotime($c['event_date']))] . ' ' . substr($c['event_date'], 0, 4) . "</span></div>\n";
    }
    $h .= "            <div class=\"archive-row__body\">\n"
        . "              <div class=\"archive-row__head\">\n"
        . '                <p class="archive-row__when">' . e(when_text($c)) . "</p>\n"
        . '                <h3 class="heading-s text-ink archive-row__title"><a class="archive-row__link" href="' . e($url) . '" data-detail="' . (int) $c['id'] . '">' . e($c['title']) . "</a></h3>\n";
    if ($place !== '') { $h .= '                <p class="archive-row__meta">' . e($place) . "</p>\n"; }
    $h .= "              </div>\n";
    if ($desc !== '') { $h .= '              <p class="archive-row__desc">' . e($desc) . "</p>\n"; }
    if (trim((string) $c['organizer']) !== '') {
        $h .= '              <p class="archive-row__choirs"><span class="eyebrow">Organizzato da</span><span>' . e($c['organizer']) . "</span></p>\n";
    }
    $h .= "            </div>\n"
        . "            <span class=\"archive-row__more\" aria-hidden=\"true\">Dettagli →</span>\n"
        . "          </article>\n";
    return $h;
}

/** The whole list: "In programma" / "Concerti passati" headings, a line for each year. */
function archive_list(array $rows, string $view): string
{
    $groups = [];
    foreach ($rows as $c) { $groups[$c['when']][substr($c['event_date'], 0, 4)][] = $c; }
    $titles = ['future' => 'In programma', 'past' => 'Concerti passati'];
    $h = "        <div class=\"archive__list\" data-list>\n";
    foreach (['future', 'past'] as $when) {
        if (empty($groups[$when])) { continue; }
        $anyWhen = false;
        foreach ($groups[$when] as $items) { foreach ($items as $c) { if ($c['match']) { $anyWhen = true; } } }
        $showHead = $view === 'tutti' && $anyWhen;
        $h .= '          <h3 class="when-divider" data-when-head="' . $when . '"' . ($showHead ? '' : ' hidden') . '>' . $titles[$when] . "</h3>\n";
        foreach ($groups[$when] as $year => $items) {
            $any = false;
            foreach ($items as $c) { if ($c['match'] && in_view($c, $view)) { $any = true; } }
            $h .= '          <h4 class="year-divider" data-when="' . $when . '" data-year="' . $year . '"' . ($any ? '' : ' hidden') . '><span class="heading-m text-ink">' . $year . "</span></h4>\n";
            foreach ($items as $c) { $h .= archive_row($c, $view); }
        }
    }
    return $h . "        </div>\n";
}

/* The pop-up used by js/concerti.js (empty until a concert is clicked). */
$dialog = <<<HTML
  <dialog class="concert-dialog" id="concert-dialog" aria-label="Dettagli del concerto">
    <div class="concert-dialog__bar">
      <p class="concert-dialog__label">Dettagli del concerto</p>
      <button class="concert-dialog__close" type="button" data-dialog-close aria-label="Chiudi" title="Chiudi (Esc)">✕</button>
    </div>
    <div class="concert-dialog__body" data-dialog-body></div>
  </dialog>

HTML;

page_start([
    'title'       => ($open ? $open['title'] . ' — ' : '') . 'Concerti — Coro Calicantus',
    'description' => 'Il prossimo concerto e l’archivio dei concerti del Coro Calicantus.',
    'current'     => 'concerti',
    'en'          => 'en/concerti.html',
    'js'          => ['js/concerti.js'],
]);
?>
  <main id="main">
    <section class="container page-hero" aria-labelledby="h1">
      <div class="section-head">
        <p class="eyebrow">Concerti</p>
        <h1 class="display-xl text-ink" id="h1">Concerti</h1>
      </div>
      <p class="body-l text-muted">Il prossimo appuntamento e l'archivio di tutti i concerti del Coro Calicantus.</p>
    </section>

<?php if ($open): ?>
    <section class="container concert-detail-page" id="dettaglio" aria-label="Dettagli del concerto">
<?= concert_card($open, 'dettaglio-titolo') ?>
      <a class="text-link" href="<?= e(concerti_url(['q' => $q, 'dal' => $from, 'al' => $to, 'vista' => $viewChosen ? $view : ''])) ?>#concerto-<?= (int) $open['id'] ?>">← Torna all'elenco dei concerti</a>
    </section>

<?php endif; ?>
<?php if ($next):
    $time  = time_short($next['start_time']);
    $place = place_text($next['venue'], $next['city']);
    $desc  = excerpt($next['description_html'], 320);
?>
    <section class="container featured" aria-labelledby="h-next" data-featured<?= $hasFilters ? ' hidden' : '' ?>>
      <article class="featured__card">
<?php if ($next['poster']): ?>
        <div class="ph featured__poster ph--photo"><?= img_tag($next['poster']['large'], 'Locandina: ' . $next['title']) ?></div>
<?php else: ?>
        <div class="ph featured__poster" role="img" aria-label="Locandina del concerto">Locandina del concerto</div>
<?php endif; ?>
        <div class="featured__info">
          <span class="badge">Prossimo concerto</span>
          <h2 class="display-xl featured__title" id="h-next"><?= e($next['title']) ?></h2>
          <dl class="featured__details">
            <div class="featured__row"><dt class="eyebrow eyebrow--on-dark">Data</dt><dd class="body-l"><?= e(date_long($next['event_date'])) ?></dd></div>
<?php if ($time): ?>
            <div class="featured__row"><dt class="eyebrow eyebrow--on-dark">Ora</dt><dd class="body-l"><?= e($time) ?></dd></div>
<?php endif; ?>
<?php if ($place !== ''): ?>
            <div class="featured__row"><dt class="eyebrow eyebrow--on-dark">Luogo</dt><dd class="body-l"><?= e($place) ?></dd></div>
<?php endif; ?>
<?php if (trim((string) $next['organizer']) !== ''): ?>
            <div class="featured__row"><dt class="eyebrow eyebrow--on-dark">Organizza</dt><dd class="body-l"><?= e($next['organizer']) ?></dd></div>
<?php endif; ?>
          </dl>
<?php if ($desc !== ''): ?>
          <p class="body-l text-on-dark-muted featured__desc"><?= e($desc) ?></p>
<?php endif; ?>
          <div class="featured__actions">
            <a class="btn btn--highlight" href="concerti.php?concerto=<?= (int) $next['id'] ?>#dettaglio" data-detail="<?= (int) $next['id'] ?>">Tutti i dettagli →</a>
<?php if ($place !== ''): ?>
            <a class="btn btn--ondark" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($place)) ?>" target="_blank" rel="noopener">Come arrivare →</a>
<?php endif; ?>
          </div>
        </div>
      </article>
    </section>

<?php endif; ?>
    <section class="bg-surface" id="archivio" aria-labelledby="h-arch">
      <div class="container archive">
        <div class="section-head">
          <p class="eyebrow">Archivio</p>
          <h2 class="display-l text-ink" id="h-arch">Tutti i concerti</h2>
        </div>
<?php if (!$dbOk): ?>
        <?= db_error_box('i concerti') ?>

<?php else: ?>
        <form class="filters filters--concerti" role="search" aria-label="Filtra i concerti" method="get" action="concerti.php#archivio" data-filters>
          <div class="field field--grow"><label class="field__label" for="f-q">Cerca per nome o luogo</label><input class="field__input" id="f-q" name="q" type="search" value="<?= e($q) ?>" placeholder="🔍  Es. Natale, Pergine" maxlength="100" autocomplete="off"></div>
          <div class="field field--date"><label class="field__label" for="f-dal">Dal</label><input class="field__input" id="f-dal" name="dal" type="date" value="<?= e($from) ?>"></div>
          <div class="field field--date"><label class="field__label" for="f-al">Al</label><input class="field__input" id="f-al" name="al" type="date" value="<?= e($to) ?>"></div>
          <fieldset class="field view-switch">
            <legend class="field__label">Mostra</legend>
            <div class="view-switch__options">
<?php foreach ($views as $key => $label): ?>
              <label class="view-switch__option"><input type="radio" name="vista" value="<?= $key ?>"<?= $key === $view ? ' checked' : '' ?>><span><?= $label ?></span></label>
<?php endforeach; ?>
            </div>
          </fieldset>
          <div class="filters__buttons">
            <button class="btn btn--primary" type="submit" data-submit>Filtra</button>
            <a class="text-link filters__reset" href="concerti.php#archivio" data-reset>Azzera</a>
          </div>
        </form>

        <p class="body-s text-muted archive__count" data-count aria-live="polite"><?= e(result_text($shown)) ?></p>

        <div class="archive__empty" data-empty<?= $shown === 0 ? '' : ' hidden' ?>>
          <p class="body-l text-muted" data-empty-text><?php
            if ($hasFilters) { echo 'Nessun concerto trovato con questi filtri.'; }
            elseif ($view === 'prossimi') { echo 'Nessun concerto in programma.'; }
            else { echo 'Nessun concerto in archivio.'; } ?></p>
          <a class="text-link" href="<?= e(concerti_url(['q' => $q, 'dal' => $from, 'al' => $to, 'vista' => 'tutti'])) ?>#archivio" data-empty-all<?= ($view !== 'tutti' && $totalMatches > 0) ? '' : ' hidden' ?>>Cerca in tutti i concerti (<span data-all-count><?= $totalMatches ?></span>) →</a>
        </div>

<?= archive_list($rows, $view) ?>

<?php foreach ($rows as $c): ?>
        <template id="dettaglio-<?= (int) $c['id'] ?>">
<?= concert_card($c, 'titolo-concerto-' . (int) $c['id']) ?>
        </template>
<?php endforeach; ?>
<?php endif; ?>
      </div>
    </section>
  </main>

<?php page_end($dbOk ? $dialog : ''); ?>
