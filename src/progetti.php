<?php
/* Progetti: all projects from the database, newest first.
   Top: one cover per project (click = jump to its section).
   Below: one section per project with its own text. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$dbOk = db() !== null;
$projects = db_rows(
    'SELECT id, title, slug, year, description_html, cover_image_path
       FROM projects
      ORDER BY year IS NULL, year DESC, id DESC'
);
foreach ($projects as &$p) {
    $p['anchor'] = 'progetto-' . preg_replace('/[^a-z0-9-]/', '', strtolower($p['slug']));
    $p['img'] = image_for_path($p['cover_image_path']) ?? image_for_title($p['title']);
}
unset($p);

page_start([
    'title'       => 'Progetti — Coro Calicantus',
    'description' => 'I progetti del Coro Calicantus.',
    'current'     => 'progetti',
    'en'          => 'en/progetti.html',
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
      <p class="body-l text-muted nowrap">Clicca su una copertina per leggere la scheda completa del progetto.</p>
      <div class="covers__grid">
<?php foreach ($projects as $p): ?>
          <a class="project-cover<?= $p['img'] ? ' project-cover--photo' : '' ?>" href="#<?= e($p['anchor']) ?>">
<?php if ($p['img']): ?>
            <?= img_tag($p['img'], '', 'class="project-cover__img" loading="lazy" decoding="async"') ?>

<?php endif; ?>
<?php if ($p['year']): ?>
            <span class="eyebrow eyebrow--on-dark"><?= (int) $p['year'] ?></span>
<?php endif; ?>
            <span class="heading-s project-cover__title"><?= e($p['title']) ?></span>
            <span class="project-cover__cta">Scopri il progetto ↓</span>
          </a>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </section>

<?php foreach ($projects as $i => $p):
    $alt    = $i % 2 === 1;                     // every second section: other colour, photo on the right
    $class  = $alt ? 'project project--alt' : 'project bg-surface';
    $photo  = $p['img'] ? '          <div class="ph project__cover ph--photo">' . img_tag($p['img'], 'Copertina del progetto ' . $p['title']) . "</div>\n" : '';
?>
    <section class="<?= $class ?><?= $p['img'] ? '' : ' project--no-cover' ?>" id="<?= e($p['anchor']) ?>" aria-labelledby="h-<?= e($p['anchor']) ?>">
      <div class="container project__row">
<?= $alt ? '' : $photo ?>
          <div class="project__details">
            <div class="section-head">
<?php if ($p['year']): ?>
              <p class="eyebrow"><?= (int) $p['year'] ?></p>
<?php endif; ?>
              <h2 class="display-l text-ink" id="h-<?= e($p['anchor']) ?>"><?= e($p['title']) ?></h2>
            </div>
            <div class="project__text body-l text-muted">
<?= safe_html($p['description_html']) ?>

            </div>
            <a class="text-link" href="#copertine">↑ Torna alle copertine</a>
          </div>
<?= $alt ? $photo : '' ?>
      </div>
    </section>

<?php endforeach; ?>
  </main>

<?php page_end(); ?>
