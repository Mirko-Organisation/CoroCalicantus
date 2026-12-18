<?php
/* Il coro: static content (no database). */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

page_start([
    'title'       => 'Il coro — Coro Calicantus',
    'description' => 'La storia del Coro Calicantus di Pergine Valsugana e le sue sezioni corali.',
    'current'     => 'il-coro',
    'en'          => 'en/il-coro.html',
]);
?>
  <main id="main">
    <section class="container page-hero coro-hero" aria-labelledby="h1">
      <div class="section-head">
        <p class="eyebrow">Il coro</p>
        <h1 class="display-xl text-ink" id="h1">La nostra storia</h1>
      </div>
      <p class="body-l text-muted page-hero__lead">Il Coro Calicantus è nato a Pergine Valsugana nel 1992 come formazione a voci miste. Dal 2003 è APS e dal 2022 risulta iscritto al RUNTS.</p>
      <div class="ph ph--photo"><img src="assets/img/gallery/large/2022-11-2022-10-22-Costermano-scaled.webp" alt="Il Coro Calicantus a Costermano, ottobre 2022" width="1600" height="629" fetchpriority="high" decoding="async"></div>
    </section>

    <section class="timeline-wrap" aria-label="Storia del coro">
      <ol class="container timeline">
          <li class="timeline__item">
            <p class="timeline__year">1992</p>
            <div class="timeline__rail" aria-hidden="true"><span class="timeline__dot"><img src="assets/icons/timeline-dot.svg" alt="" width="18" height="18"></span><span class="timeline__line"></span></div>
            <div class="timeline__content">
              <h3 class="heading-m text-ink">Gli inizi</h3>
              <p class="body-l text-muted">Nasce nel novembre 1992 il coro a voci miste “Ars Polifonica” su iniziativa dell’Assessorato alla Promozione Culturale e della Cooperativa “Camillo Moser” – Scuola Musicale di Pergine Valsugana.</p>
            </div>
          </li>
          <li class="timeline__item">
            <p class="timeline__year">1999</p>
            <div class="timeline__rail" aria-hidden="true"><span class="timeline__dot"><img src="assets/icons/timeline-dot.svg" alt="" width="18" height="18"></span><span class="timeline__line"></span></div>
            <div class="timeline__content">
              <h3 class="heading-m text-ink">Nasce il Coro Calicantus</h3>
              <p class="body-l text-muted">Nel 1999 si stacca dalla scuola e si costituisce come Associazione Musicale con il nome di Coro Calicantus.</p>
            </div>
          </li>
          <li class="timeline__item">
            <p class="timeline__year">2004</p>
            <div class="timeline__rail" aria-hidden="true"><span class="timeline__dot"><img src="assets/icons/timeline-dot.svg" alt="" width="18" height="18"></span><span class="timeline__line"></span></div>
            <div class="timeline__content">
              <h3 class="heading-m text-ink">Rassegna di Musica Sacra e concorsi</h3>
              <p class="body-l text-muted">Con lo scopo di promuovere e diffondere la cultura musicale ogni anno realizza progetti che coinvolgono diverse realtà del territorio costituendo una rete di soggetti di sviluppo culturale, in particolare la Rassegna di Musica Sacra che dal 2004 ospita diverse formazioni corali ed è diventata una vetrina per giovani musicisti e giovani compositori.</p>
              <p class="body-l text-muted">Nel 2004 ha conseguito il primo posto nel Concorso Nazionale Cori Polifonici S. Zimarino a Vasto Marina (CH) ed una fascia d’argento nel Concorso Nazionale Corale F. Gaffurio a Quartiano (LO) – sezione Spiritual e Gospel.</p>
              <a class="tag" href="progetti.php">Progetto · Rassegna di Musica Sacra →</a>
              <div class="timeline__photos"><div class="ph ph--photo"><img src="assets/img/gallery/thumbs/2022-11-2004-CONCORSO-Vasto-Marina-041.webp" alt="Il coro al Concorso Nazionale di Vasto Marina, 2004" width="480" height="360" loading="lazy" decoding="async"></div><div class="ph ph--photo"><img src="assets/img/gallery/thumbs/2021-01-Calicantus_.webp" alt="Il coro in concerto in chiesa" width="480" height="279" loading="lazy" decoding="async"></div></div>
            </div>
          </li>
          <li class="timeline__item">
            <p class="timeline__year">2018</p>
            <div class="timeline__rail" aria-hidden="true"><span class="timeline__dot"><img src="assets/icons/timeline-dot.svg" alt="" width="18" height="18"></span><span class="timeline__line"></span></div>
            <div class="timeline__content">
              <h3 class="heading-m text-ink">I direttori</h3>
              <p class="body-l text-muted">La direzione del coro passa nel corso degli anni da Cecilia Vettorazzi a Roberto Di Marino, Giancarlo Comar e infine a Miriam Comito. Dal 2018 è affidata al maestro Eduardo Bochicchio.</p>
              <a class="tag" href="direttore.php">Il direttore · Eduardo Bochicchio →</a>
              <div class="timeline__photos"><div class="ph ph--photo"><img src="assets/img/gallery/thumbs/2020-09-1--2019_Eduardo-Bochicchio-Coro-Calicantus.webp" alt="Eduardo Bochicchio dirige il Coro Calicantus, 2019" width="480" height="270" loading="lazy" decoding="async"></div><div class="ph ph--photo"><img src="assets/img/gallery/thumbs/2020-09-2019_Coro-Calicantus-a-Canale.webp" alt="Il coro a Canale, 2019" width="480" height="320" loading="lazy" decoding="async"></div></div>
            </div>
          </li>
          <li class="timeline__item">
            <p class="timeline__year">Oggi</p>
            <div class="timeline__rail" aria-hidden="true"><span class="timeline__dot"><img src="assets/icons/timeline-dot.svg" alt="" width="18" height="18"></span><span class="timeline__line"></span></div>
            <div class="timeline__content">
              <h3 class="heading-m text-ink">Il coro oggi</h3>
              <p class="body-l text-muted">Il coro Calicantus si esibisce in numerosi concerti partecipando a diverse iniziative con altre associazioni, cori e musicisti, sia in Trentino che fuori regione.</p>
              <p class="body-l text-muted">Il repertorio è molto vario e spazia dalla musica sacra a quella profana - soprattutto estera -, dall’antica alla contemporanea, a cappella o con accompagnamento strumentale. Recentemente abbiamo introdotto una interessante parte ritmica dedicata all'America Latina.</p>
            </div>
          </li>
      </ol>
    </section>

    <section class="bg-surface" aria-labelledby="h-voci">
      <div class="container voices">
        <div class="section-head">
          <p class="eyebrow">I componenti</p>
          <h2 class="display-l text-ink" id="h-voci">Le nostre voci</h2>
        </div>
        <div class="voices__grid">
          <article class="voice-card">
            <div class="voice-card__head"><h3 class="heading-m text-ink">Soprani</h3><p class="eyebrow eyebrow--muted">6 coristi</p></div>
            <ul class="voice-card__members">
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
            </ul>
          </article>
          <article class="voice-card">
            <div class="voice-card__head"><h3 class="heading-m text-ink">Contralti</h3><p class="eyebrow eyebrow--muted">6 coristi</p></div>
            <ul class="voice-card__members">
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
            </ul>
          </article>
          <article class="voice-card">
            <div class="voice-card__head"><h3 class="heading-m text-ink">Tenori</h3><p class="eyebrow eyebrow--muted">5 coristi</p></div>
            <ul class="voice-card__members">
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
            </ul>
          </article>
          <article class="voice-card">
            <div class="voice-card__head"><h3 class="heading-m text-ink">Bassi</h3><p class="eyebrow eyebrow--muted">5 coristi</p></div>
            <ul class="voice-card__members">
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
              <li class="member"><div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div><span>Nome Cognome</span></li>
            </ul>
          </article>
        </div>
      </div>
    </section>
  </main>

<?php page_end(); ?>
