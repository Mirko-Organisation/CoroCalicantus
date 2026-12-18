<?php
/* Concerti: next concert + archive of all concerts from the database.
   Filters: text (title, venue, city) and dates (Dal / Al).
   Two views: "Prossimi" (today or later, soonest first, default) and
   "Passati" (newest first).
   Works without JavaScript (the Filtra button reloads the page); with
   JavaScript js/concerti.js filters live while typing. Both use the same rules. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$today = today();
$dbOk  = db() !== null;
$all   = db_rows(
    'SELECT id, title, italiacori_title, event_date, start_time, venue, city, organizer,
            description_html, cover_image_path, italiacori_url
       FROM concerts
      ORDER BY event_date ASC, start_time IS NULL, start_time ASC, id ASC'
);

/* ---- filters from the address bar (?q=...&dal=...&al=...&vista=passati) ---- */
$q     = trim((string) ($_GET['q'] ?? ''));
$q     = mb_substr($q, 0, 100);
$from  = parse_date_input($_GET['dal'] ?? '');
$to    = parse_date_input($_GET['al'] ?? '');
if ($from !== '' && $to !== '' && $from > $to) { [$from, $to] = [$to, $from]; }
$view  = ($_GET['vista'] ?? '') === 'passati' ? 'passati' : 'prossimi';
$words = array_values(array_filter(explode(' ', search_key($q)), 'strlen'));

/* ---- split into upcoming / past and mark which rows match ---- */
$lists = ['prossimi' => [], 'passati' => []];
foreach ($all as $c) {
    $c['search']  = search_key($c['title'] . ' ' . $c['italiacori_title'] . ' ' . $c['venue'] . ' ' . $c['city']);
    $match = true;
    foreach ($words as $w) { if (strpos($c['search'], $w) === false) { $match = false; break; } }
    if ($from !== '' && $c['event_date'] < $from) { $match = false; }
    if ($to !== '' && $c['event_date'] > $to) { $match = false; }
    $c['match'] = $match;
    $lists[$c['event_date'] >= $today ? 'prossimi' : 'passati'][] = $c;
}
$lists['passati'] = array_reverse($lists['passati']);          // newest first
$matches = [
    'prossimi' => count(array_filter($lists['prossimi'], fn($c) => $c['match'])),
    'passati'  => count(array_filter($lists['passati'], fn($c) => $c['match'])),
];
$next = $lists['prossimi'][0] ?? null;
$hasFilters = $q !== '' || $from !== '' || $to !== '';
$other = $view === 'prossimi' ? 'passati' : 'prossimi';

/** Link to this page with the current filters and another view. */
function view_url(string $view, string $q, string $from, string $to): string
{
    $p = array_filter(['q' => $q, 'dal' => $from, 'al' => $to]);
    if ($view === 'passati') { $p['vista'] = 'passati'; }
    return 'concerti.php' . ($p ? '?' . http_build_query($p) : '') . '#archivio';
}

function result_text(int $n): string
{
    return 'Risultati: ' . $n . ($n === 1 ? ' concerto' : ' concerti');
}

/** One concert row of the archive. */
function archive_row(array $c): string
{
    $t      = strtotime($c['event_date']);
    $time   = time_short($c['start_time']);
    $place  = place_text($c['venue'], $c['city']);
    $meta   = date_long($c['event_date']) . ($time ? ' · ore ' . $time : '') . ($place !== '' ? ' · ' . $place : '');
    $desc   = excerpt($c['description_html']);
    $html   = '          <article class="archive-row" id="concerto-' . (int) $c['id'] . '" data-date="' . e($c['event_date'])
            . '" data-search="' . e($c['search']) . '"' . ($c['match'] ? '' : ' hidden') . ">\n"
            . '            <div class="archive-row__date"><span class="archive-row__day">' . date('d', $t) . '</span><span class="eyebrow eyebrow--muted">'
            . IT_MONTHS_SHORT[(int) date('n', $t)] . ' ' . date('Y', $t) . "</span></div>\n"
            . "            <div class=\"archive-row__body\">\n"
            . "              <div class=\"archive-row__head\">\n"
            . '                <h3 class="heading-s text-ink archive-row__title">' . e($c['title']) . "</h3>\n"
            . '                <p class="archive-row__meta">' . e($meta) . "</p>\n"
            . "              </div>\n";
    if ($desc !== '') {
        $html .= '              <p class="archive-row__desc">' . e($desc) . "</p>\n";
    }
    if (trim((string) $c['organizer']) !== '') {
        $html .= '              <p class="archive-row__choirs"><span class="eyebrow">Organizzato da</span><span>' . e($c['organizer']) . "</span></p>\n";
    }
    $html .= "            </div>\n";
    if (!empty($c['italiacori_url']) && preg_match('#^https://(www\.)?italiacori\.it/#', $c['italiacori_url'])) {
        $html .= '            <a class="archive-row__more" href="' . e($c['italiacori_url']) . '" target="_blank" rel="noopener" aria-label="Dettagli su Italia Cori: '
               . e($c['title']) . "\">Dettagli ↗</a>\n";
    }
    return $html . "          </article>\n";
}

/** A whole list (one view), with a year line before each new year. */
function archive_list(array $rows, string $name, bool $visible): string
{
    $html = '        <div class="archive__list" data-list="' . $name . '"' . ($visible ? '' : ' hidden') . ">\n";
    $byYear = [];
    foreach ($rows as $c) { $byYear[substr($c['event_date'], 0, 4)][] = $c; }
    foreach ($byYear as $year => $items) {
        $any = count(array_filter($items, fn($c) => $c['match'])) > 0;
        $html .= '          <h3 class="year-divider" data-year="' . $year . '"' . ($any ? '' : ' hidden') . '><span class="heading-m text-ink">' . $year . "</span></h3>\n";
        foreach ($items as $c) { $html .= archive_row($c); }
    }
    return $html . "        </div>\n";
}

page_start([
    'title'       => 'Concerti — Coro Calicantus',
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

<?php if ($next):
    $img   = image_for_path($next['cover_image_path']);
    $time  = time_short($next['start_time']);
    $place = place_text($next['venue'], $next['city']);
    $desc  = excerpt($next['description_html'], 320);
?>
    <section class="container featured" aria-labelledby="h-next">
      <article class="featured__card">
<?php if ($img): ?>
        <div class="ph featured__poster ph--photo"><?= img_tag($img, 'Locandina: ' . $next['title']) ?></div>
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
<?php if ($place !== ''): ?>
          <div class="featured__actions">
            <a class="btn btn--ondark" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($place)) ?>" target="_blank" rel="noopener">Come arrivare →</a>
          </div>
<?php endif; ?>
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
        <form class="filters" role="search" aria-label="Filtra i concerti" method="get" action="concerti.php#archivio" data-filters>
          <div class="field field--grow"><label class="field__label" for="f-q">Cerca per nome o luogo</label><input class="field__input" id="f-q" name="q" type="search" value="<?= e($q) ?>" placeholder="🔍  Es. Concerto di Natale, Pergine" maxlength="100" autocomplete="off"></div>
          <div class="field field--date"><label class="field__label" for="f-dal">Dal</label><input class="field__input" id="f-dal" name="dal" type="date" value="<?= e($from) ?>"></div>
          <div class="field field--date"><label class="field__label" for="f-al">Al</label><input class="field__input" id="f-al" name="al" type="date" value="<?= e($to) ?>"></div>
<?php if ($view === 'passati'): ?>
          <input type="hidden" name="vista" value="passati">
<?php endif; ?>
          <button class="btn btn--primary" type="submit">Filtra</button>
          <a class="text-link filters__reset" href="<?= e(view_url($view, '', '', '')) ?>" data-reset>Azzera</a>
        </form>

        <div class="archive__bar">
          <nav class="view-switch" aria-label="Quali concerti mostrare">
            <a href="<?= e(view_url('prossimi', $q, $from, $to)) ?>" data-view="prossimi" aria-current="<?= $view === 'prossimi' ? 'page' : 'false' ?>">Prossimi</a>
            <a href="<?= e(view_url('passati', $q, $from, $to)) ?>" data-view="passati" aria-current="<?= $view === 'passati' ? 'page' : 'false' ?>">Passati</a>
          </nav>
          <p class="body-s text-muted" data-count aria-live="polite"><?= e(result_text($matches[$view])) ?></p>
        </div>

        <div class="archive__empty" data-empty<?= $matches[$view] === 0 ? '' : ' hidden' ?>>
          <p class="body-l text-muted" data-empty-text><?php
            if (!$hasFilters) {
                echo $view === 'prossimi' ? 'Nessun concerto in programma.' : 'Nessun concerto in archivio.';
            } else {
                echo 'Nessun concerto trovato con questi filtri.';
            } ?></p>
          <a class="text-link" href="<?= e(view_url($other, $q, $from, $to)) ?>" data-empty-other<?= $matches[$other] > 0 ? '' : ' hidden' ?>><?php
            echo $other === 'passati' ? 'Vedi i concerti passati' : 'Vedi i prossimi concerti'; ?> (<span data-other-count><?= $matches[$other] ?></span>) →</a>
        </div>

<?= archive_list($lists['prossimi'], 'prossimi', $view === 'prossimi') ?>
<?= archive_list($lists['passati'], 'passati', $view === 'passati') ?>
<?php endif; ?>
      </div>
    </section>
  </main>

<?php page_end(); ?>
