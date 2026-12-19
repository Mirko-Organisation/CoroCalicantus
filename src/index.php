<?php
/* Home page. The first section shows the next concerts from the database
   (today or later, soonest first, at most 6). */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$dbOk = db() !== null;
$concerts = db_rows(
    'SELECT id, title, event_date, start_time, venue, city, organizer, cover_image_path, italiacori_id
       FROM concerts
      WHERE event_date >= ?
      ORDER BY event_date ASC, start_time IS NULL, start_time ASC, id ASC
      LIMIT 6',
    [today()]
);
$count = count($concerts);

page_start([
    'title'       => 'Coro Calicantus — Pergine Valsugana',
    'description' => 'Il Coro Calicantus di Pergine Valsugana (TN): prossimi concerti, storia del coro, direttore e contatti.',
    'current'     => '',
    'self'        => './',
    'en'          => 'en/index.html',
    'strong'      => true,
]);
?>
  <main id="main">

    <section class="home-concerts" aria-labelledby="h-concerti"<?= $count > 1 ? ' data-slider' : '' ?>>
      <div class="container home-concerts__inner">
        <div class="home-concerts__top">
          <div class="section-head">
            <p class="eyebrow eyebrow--on-dark">Prossimi concerti</p>
            <h1 class="display-l home-concerts__title" id="h-concerti">Vieni ad ascoltarci</h1>
            <p class="body-l text-on-dark-muted">Le date dei nostri prossimi appuntamenti, aggiornate automaticamente
              dalla pagina Concerti.</p>
          </div>
<?php if ($count > 1): ?>
          <div class="home-concerts__arrows" data-slider-controls>
            <button class="round-btn" type="button" data-slider-prev aria-label="Concerti precedenti">←</button>
            <button class="round-btn round-btn--filled" type="button" data-slider-next
              aria-label="Concerti successivi">→</button>
          </div>
<?php endif; ?>
        </div>
<?php if ($count === 0): ?>
        <p class="body-l text-on-dark-muted home-concerts__empty"><?= $dbOk ? 'Nessun concerto in programma.' : 'Al momento non riusciamo a caricare i concerti. Riprova tra qualche minuto.' ?></p>
<?php else: ?>
        <div class="slider">
          <div class="slider__track">
<?php foreach ($concerts as $c):
        $poster = concert_poster($c);
        $img   = $poster['thumb'] ?? null;
        $time  = time_short($c['start_time']);
        $place = place_text($c['venue'], $c['city']);
?>
            <a class="concert-card" href="concerti.php?concerto=<?= (int) $c['id'] ?>#dettaglio">
<?php if ($img): ?>
              <div class="ph ph--photo"><?= img_tag($img, 'Locandina: ' . $c['title']) ?></div>
<?php else: ?>
              <div class="ph" role="img" aria-label="Locandina: <?= e($c['title']) ?>">Locandina concerto</div>
<?php endif; ?>
              <div class="concert-card__body">
                <span class="date-pill"><?= e(date_pill($c['event_date'])) ?><?= $time ? ' · ' . e($time) : '' ?></span>
                <h3 class="heading-s concert-card__title"><?= e($c['title']) ?></h3>
<?php if ($place !== ''): ?>
                <p class="icon-row"><img src="assets/icons/pin.svg" alt="" width="16" height="16"><?= e($place) ?></p>
<?php endif; ?>
              </div>
            </a>
<?php endforeach; ?>
          </div>
        </div>
<?php endif; ?>
        <div class="home-concerts__bottom">
<?php if ($count > 1): ?>
          <div class="dots" role="group" aria-label="Scorri i concerti" data-slider-controls><?php for ($i = 1; $i <= $count; $i++): ?><button type="button" aria-label="Concerto <?= $i ?>" aria-current="<?= $i === 1 ? 'true' : 'false' ?>"></button><?php endfor; ?></div>
<?php else: ?>
          <span></span>
<?php endif; ?>
          <a class="btn btn--highlight" href="concerti.php">Tutti i concerti →</a>
        </div>
      </div>
    </section>

    <section class="home-intro bg-cream" aria-labelledby="h-coro">
      <div class="container home-intro__inner">
        <div class="home-intro__text">
          <div class="section-head">
            <p class="eyebrow">Il coro</p>
            <h2 class="display-l text-ink" id="h-coro">Coro Calicantus</h2>
          </div>
          <p class="body-l text-muted">Il Coro Calicantus è nato a Pergine Valsugana nel 1992 come formazione a voci
            miste. Dal 2003 è APS e dal 2022 risulta iscritto al RUNTS.</p>
          <p class="body-l text-muted">Ogni anno realizza progetti che coinvolgono realtà diverse del territorio
            costituendo una rete di soggetti di sviluppo culturale.</p>
          <p class="body-l text-muted">Il repertorio risulta molto vario: propone brani che spaziano dalla musica sacra
            - rinascimentale, romantica fino alla contemporanea - a quella profana proveniente da tutto il mondo, con
            esecuzioni sia a cappella che con accompagnamento strumentale.</p>
          <p class="body-l text-muted">Dal dicembre 2018 è diretto da Eduardo Bochicchio.</p>
          <ul class="home-intro__chips" aria-label="Sezioni del coro">
            <li class="chip">Soprani</li>
            <li class="chip">Contralti</li>
            <li class="chip">Tenori</li>
            <li class="chip">Bassi</li>
          </ul>
          <div class="home-intro__photos m-only-photos-slot"></div>
          <a class="btn btn--primary m-order-last" href="il-coro.php">Scopri la storia del coro →</a>
        </div>
        <div class="home-intro__photos d-photos">
          <div class="ph ph--photo"><img src="assets/img/gallery/large/2024-08-Buonconsiglio-25-8-2024-12-scaled.webp"
              alt="Il Coro Calicantus in concerto al Castello del Buonconsiglio, agosto 2024" width="1600" height="1043"
              loading="lazy" decoding="async"></div>
          <div class="home-intro__col">
            <div class="ph ph--photo"><img src="assets/img/gallery/large/2023-06-collage-prove-coro.webp"
                alt="Il coro durante le prove" width="465" height="732" loading="lazy" decoding="async"></div>
            <div class="ph ph--photo"><img src="assets/img/gallery/large/2022-11-Calicantus-1-scaled.webp"
                alt="Foto di gruppo del Coro Calicantus" width="1600" height="1067" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="home-director bg-surface" aria-labelledby="h-dir">
      <div class="container home-director__inner">
        <div class="ph home-director__photo ph--photo"><img src="assets/img/gallery/large/2021-01-eduardo.webp"
            alt="Il direttore Eduardo Bochicchio" width="1000" height="581" loading="lazy" decoding="async"
            style="object-position:58% center"></div>
        <div class="home-director__text">
          <div class="section-head">
            <p class="eyebrow">Il direttore</p>
            <h2 class="display-l text-ink" id="h-dir">Eduardo Bochicchio</h2>
          </div>
          <blockquote class="quote text-ink">«Cantare insieme significa ascoltarsi: è lì che nasce la musica.»
          </blockquote>
          <p class="body-l text-muted">Eduardo Bochicchio, direttore, cantante lirico e pianista. Ha studiato e lavorato
            con importanti musicisti italiani e internazionali come Maria Guinand, Lorenzo Donati, Riccardo Muti, Peter
            Maag, Lorin Maazel, Daniel Oren e Tom Koopman.</p>
          <p class="body-l text-muted">Ha partecipato a diverse produzioni musicali come cantante nei cori dei
            principali teatri lirici italiani: Teatro alla Scala di Milano, La Fenice di Venezia, Arena di Verona,
            Bellini di Catania, Lirico di Cagliari, oltre a produzioni operistiche italiane all’estero (Francia e
            Svizzera).</p>
          <p class="body-l text-muted">Dal 1999 ha diretto diverse formazioni corali in Italia tra cui: Campet Singers e
            Coro della Chiesa Luterana a Napoli, Coro di Voce Bianche del Teatro Lirico di Cosenza; Coro Volvo
            (dell’industria automobilistica svedese) e Coro Vox (della Confindustria dello stato del Paraná), in
            Brasile.</p>
          <p class="body-l text-muted">Attualmente dirige i cori italiani Calicantus (Pergine) e Viadana (Rovereto).</p>
          <a class="btn btn--secondary" href="direttore.php">Conosci il maestro →</a>
        </div>
      </div>
    </section>

    <section class="home-join bg-green" aria-labelledby="h-join">
      <div class="container home-join__inner">
        <div class="home-join__text">
          <h2 class="display-l" id="h-join">Vieni a cantare con noi!</h2>
          <p class="body-l">Siamo sempre in cerca di nuove voci, soprattutto voci maschili. Cantare in coro è
            un'occasione per stare insieme in modo intenso e costruttivo. Saremo lieti di contattarti per prenotare un
            incontro con il nostro maestro. A presto!</p>
        </div>
        <a class="btn btn--primary" href="contatti.php">Contattaci →</a>
      </div>
    </section>
  </main>

<?php page_end(); ?>
