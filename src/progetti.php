<?php
/* Progetti: all projects from the database, divided into periods of years.
   Top: one picture tile per period. Below: one section per project with its
   own text. With JavaScript (js/progetti.js) only the projects of the chosen
   period are shown; without it all periods are shown one after the other. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$dbOk = db() !== null;
$projects = db_rows(
    'SELECT id, title, slug, year, description_html, cover_image_path
       FROM projects
      ORDER BY year IS NULL, year DESC, id DESC'
);

/* The periods shown as tiles at the top (left to right).
   To change a period, change "from" / "to" here; the picture is in assets/img/progetti/. */
$ranges = [
    ['key' => '2000-2010', 'from' => 2000, 'to' => 2010, 'label' => '2000 – 2010', 'img' => 'assets/img/progetti/progetti-2000-2010.webp'],
    ['key' => '2011-2020', 'from' => 2011, 'to' => 2020, 'label' => '2011 – 2020', 'img' => 'assets/img/progetti/progetti-2011-2020.webp'],
    ['key' => '2021-2025', 'from' => 2021, 'to' => 2025, 'label' => '2021 – 2025', 'img' => 'assets/img/progetti/progetti-2021-2025.webp'],
    ['key' => '2026',      'from' => 2026, 'to' => 2026, 'label' => '2026',        'img' => 'assets/img/progetti/progetti-2026.webp'],
];
foreach ($ranges as &$r) { $r['items'] = []; }
unset($r);
$others = [];   // projects with no year or a year outside every period

foreach ($projects as $p) {
    $p['anchor'] = 'progetto-' . preg_replace('/[^a-z0-9-]/', '', strtolower($p['slug']));
    $p['img'] = image_for_path($p['cover_image_path']) ?? image_for_title($p['title']);
    $y = $p['year'] ? (int) $p['year'] : null;
    $placed = false;
    foreach ($ranges as &$r) {
        if ($y !== null && $y >= $r['from'] && $y <= $r['to']) { $r['items'][] = $p; $placed = true; break; }
    }
    unset($r);
    if (!$placed) { $others[] = $p; }
}
if ($others) {
    $ranges[] = ['key' => 'altri-anni', 'label' => 'Altri anni', 'img' => null, 'items' => $others];
}

/* the period open at the start: the most recent one that has projects */
$startKey = null;
foreach ($ranges as $r) { if ($r['items'] && $r['key'] !== 'altri-anni') { $startKey = $r['key']; } }
if ($startKey === null && $ranges) { $startKey = $ranges[0]['key']; }

function count_label(int $n): string { return $n === 1 ? '1 progetto' : $n . ' progetti'; }

page_start([
    'title'       => 'Progetti — Coro Calicantus',
    'description' => 'I progetti del Coro Calicantus, divisi per periodo.',
    'current'     => 'progetti',
    'en'          => 'en/progetti.html',
    'js'          => ['js/progetti.js'],
]);
?>
  <main id="main">
    <section class="covers" id="copertine" aria-labelledby="h1">
      <div class="container section-head">
        <p class="eyebrow">Progetti</p>
        <h1 class="display-xl text-ink" id="h1">I nostri progetti</h1>
      </div>
<?php if (!$dbOk): ?>
      <div class="container"><?= db_error_box('i progetti') ?></div>

<?php elseif (!$projects): ?>
      <p class="container body-l text-muted">Nessun progetto da mostrare.</p>
<?php else: ?>
      <p class="container body-l text-muted">Scegli un periodo: sotto trovi tutti i progetti di quegli anni.</p>
      <div class="range-band">
        <nav class="container range-tiles" aria-label="Periodi dei progetti" data-range-nav>
<?php foreach ($ranges as $r): ?>
          <a class="range-tile" href="#anni-<?= e($r['key']) ?>" data-range="<?= e($r['key']) ?>"<?= $r['key'] === $startKey ? ' aria-current="true"' : '' ?>>
            <?= $r['img'] ? img_tag($r['img'], '', 'class="range-tile__img" decoding="async"') : '<span class="range-tile__img range-tile__img--none"></span>' ?>

            <span class="range-tile__text">
              <span class="range-tile__label"><?= e($r['label']) ?></span>
              <span class="range-tile__count"><?= $r['items'] ? count_label(count($r['items'])) : 'In arrivo' ?></span>
            </span>
          </a>
<?php endforeach; ?>
        </nav>
      </div>
<?php endif; ?>
    </section>

<?php $i = 0; foreach ($ranges as $r): ?>
    <div class="project-range" id="anni-<?= e($r['key']) ?>" data-range-group="<?= e($r['key']) ?>" aria-labelledby="h-anni-<?= e($r['key']) ?>">
      <div class="container project-range__head">
        <h2 class="year-divider" id="h-anni-<?= e($r['key']) ?>"><span class="heading-m text-ink"><?= e($r['label']) ?></span><span class="project-range__count"><?= $r['items'] ? count_label(count($r['items'])) : 'Nessun progetto' ?></span></h2>
<?php if (!$r['items']): ?>
        <p class="body-l text-muted project-range__empty">Non ci sono ancora progetti per questo periodo.</p>
<?php endif; ?>
      </div>
<?php foreach ($r['items'] as $p):
    $alt   = $i++ % 2 === 1;                    // every second section: other colour, photo on the right
    $class = $alt ? 'project project--alt' : 'project bg-surface';
    $photo = $p['img'] ? '          <div class="ph project__cover ph--photo">' . img_tag($p['img'], 'Copertina del progetto ' . $p['title']) . "</div>\n" : '';
    $yearText = $p['year'] ? (string) (int) $p['year'] : '';
?>
      <section class="<?= $class ?><?= $p['img'] ? '' : ' project--no-cover' ?>" id="<?= e($p['anchor']) ?>" aria-labelledby="h-<?= e($p['anchor']) ?>">
        <div class="container project__row">
<?= $alt ? '' : $photo ?>
          <div class="project__details">
            <div class="section-head">
<?php if ($yearText !== ''): ?>
              <p class="eyebrow"><?= e($yearText) ?></p>
<?php endif; ?>
              <h3 class="display-l text-ink" id="h-<?= e($p['anchor']) ?>"><?= e($p['title']) ?></h3>
            </div>
            <div class="project__text body-l text-muted">
<?= safe_html($p['description_html']) ?>

            </div>
            <a class="text-link" href="#copertine">↑ Torna ai periodi</a>
          </div>
<?= $alt ? $photo : '' ?>
        </div>
      </section>
<?php endforeach; ?>
    </div>

<?php endforeach; ?>
  </main>

<?php page_end(); ?>
