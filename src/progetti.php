<?php
/* Progetti: all projects from the database, grouped by year (newest first).
   Top: a timeline with one point per year (oldest left, newest right). Each year group has its covers, then one section
   per project with its own text. With JavaScript (js/progetti.js) only the
   chosen year is shown; without it all years are shown one after the other. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$dbOk = db() !== null;
$projects = db_rows(
    'SELECT id, title, slug, year, description_html, cover_image_path
       FROM projects
      ORDER BY year IS NULL, year DESC, id DESC'
);

/* group by year: [ '2023' => [project, ...], ... , 'senza-anno' => [...] ] */
$years = [];
foreach ($projects as $p) {
    $p['anchor'] = 'progetto-' . preg_replace('/[^a-z0-9-]/', '', strtolower($p['slug']));
    $p['img'] = image_for_path($p['cover_image_path']) ?? image_for_title($p['title']);
    $key = $p['year'] ? (string) (int) $p['year'] : 'senza-anno';
    $years[$key][] = $p;
}
function year_label(string $key): string { return $key === 'senza-anno' ? 'Senza anno' : $key; }

page_start([
    'title'       => 'Progetti — Coro Calicantus',
    'description' => 'I progetti del Coro Calicantus, anno per anno.',
    'current'     => 'progetti',
    'en'          => 'en/progetti.html',
    'js'          => ['js/progetti.js'],
]);
?>
  <main id="main">
    <section class="container covers" id="copertine" aria-labelledby="h1">
      <div class="section-head">
        <p class="eyebrow">Progetti</p>
        <h1 class="display-xl text-ink" id="h1">I nostri progetti</h1>
      </div>
<?php if (!$dbOk): ?>
      <?= db_error_box('i progetti') ?>

<?php elseif (!$projects): ?>
      <p class="body-l text-muted">Nessun progetto da mostrare.</p>
<?php else: ?>
      <p class="body-l text-muted">Scegli un anno sulla linea del tempo, poi clicca su una copertina per leggere la scheda del progetto.</p>
<?php endif; ?>
    </section>

<?php if ($years):
    $newest = array_key_first($years);
    $timeline = array_reverse($years, true);   // oldest on the left, newest on the right
?>
    <div class="year-picker" data-year-picker>
      <div class="container year-picker__inner">
        <button class="year-picker__arrow" type="button" data-year-step="-1" aria-label="Anno precedente" hidden>‹</button>
        <nav class="year-picker__track" aria-label="Anni dei progetti" data-year-nav>
          <ol class="year-picker__list">
<?php foreach ($timeline as $key => $items): ?>
            <li><a class="year-picker__year" href="#anno-<?= e($key) ?>" data-year="<?= e($key) ?>"<?= $key === $newest ? ' aria-current="true"' : '' ?>><span class="year-picker__dot" aria-hidden="true"></span><span class="year-picker__label"><?= e(year_label((string) $key)) ?></span></a></li>
<?php endforeach; ?>
          </ol>
        </nav>
        <button class="year-picker__arrow" type="button" data-year-step="1" aria-label="Anno successivo" hidden>›</button>
      </div>
    </div>
<?php endif; ?>

<?php $i = 0; foreach ($years as $key => $items): ?>
    <div class="project-year" id="anno-<?= e($key) ?>" data-year-group="<?= e($key) ?>" aria-labelledby="h-anno-<?= e($key) ?>">
      <div class="container project-year__covers" id="copertine-<?= e($key) ?>">
        <h2 class="year-divider" id="h-anno-<?= e($key) ?>"><span class="heading-m text-ink"><?= e(year_label($key)) ?></span><span class="project-year__count"><?= count($items) ?> <?= count($items) === 1 ? 'progetto' : 'progetti' ?></span></h2>
        <div class="covers__grid">
<?php foreach ($items as $p): ?>
          <a class="project-cover<?= $p['img'] ? ' project-cover--photo' : '' ?>" href="#<?= e($p['anchor']) ?>">
<?php if ($p['img']): ?>
            <?= img_tag($p['img'], '', 'class="project-cover__img" loading="lazy" decoding="async"') ?>

<?php endif; ?>
            <span class="eyebrow eyebrow--on-dark"><?= e(year_label($key)) ?></span>
            <span class="heading-s project-cover__title"><?= e($p['title']) ?></span>
            <span class="project-cover__cta">Scopri il progetto ↓</span>
          </a>
<?php endforeach; ?>
        </div>
      </div>
<?php foreach ($items as $p):
    $alt   = $i++ % 2 === 1;                    // every second section: other colour, photo on the right
    $class = $alt ? 'project project--alt' : 'project bg-surface';
    $photo = $p['img'] ? '          <div class="ph project__cover ph--photo">' . img_tag($p['img'], 'Copertina del progetto ' . $p['title']) . "</div>\n" : '';
?>
      <section class="<?= $class ?><?= $p['img'] ? '' : ' project--no-cover' ?>" id="<?= e($p['anchor']) ?>" aria-labelledby="h-<?= e($p['anchor']) ?>">
        <div class="container project__row">
<?= $alt ? '' : $photo ?>
          <div class="project__details">
            <div class="section-head">
              <p class="eyebrow"><?= e(year_label($key)) ?></p>
              <h3 class="display-l text-ink" id="h-<?= e($p['anchor']) ?>"><?= e($p['title']) ?></h3>
            </div>
            <div class="project__text body-l text-muted">
<?= safe_html($p['description_html']) ?>

            </div>
            <a class="text-link" href="#copertine-<?= e($key) ?>">↑ Torna alle copertine</a>
          </div>
<?= $alt ? $photo : '' ?>
        </div>
      </section>
<?php endforeach; ?>
    </div>

<?php endforeach; ?>
  </main>

<?php page_end(); ?>
