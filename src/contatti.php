<?php
/* Contatti: static content (no database). */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

page_start([
    'title'       => 'Contatti — Coro Calicantus',
    'description' => 'Contatti del Coro Calicantus: direttore, presidente e direttivo.',
    'current'     => 'contatti',
    'en'          => 'en/contatti.html',
]);
?>
  <main id="main">
    <section class="container page-hero" aria-labelledby="h1">
      <div class="section-head">
        <p class="eyebrow">Contatti</p>
        <h1 class="display-xl text-ink" id="h1">Conosciamoci!</h1>
      </div>
      <p class="body-l text-muted page-hero__lead">Siamo a disposizione per qualsiasi informazione, scambi di idee e nuovi progetti.</p>
    </section>

    <section class="container leads" aria-label="Referenti principali">
      <div class="leads__row">
        <article class="contact-card">
          <div class="ph ph--round ph--photo"><img src="assets/img/gallery/thumbs/2021-01-eduardo.webp" alt="Eduardo Bochicchio" width="480" height="279" loading="lazy" decoding="async" style="object-position:60% 30%"></div>
          <div class="contact-card__info">
            <p class="eyebrow">Direttore / Maestro</p>
            <h2 class="heading-m text-ink">Eduardo Bochicchio</h2>
            <div class="contact-card__rows">
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:maestro@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">maestro@corocalicantus.it</a>
            </div>
          </div>
        </article>
        <article class="contact-card">
          <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
          <div class="contact-card__info">
            <p class="eyebrow">Presidente</p>
            <h2 class="heading-m text-ink">Nome Cognome</h2>
            <div class="contact-card__rows">
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:presidente@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">presidente@corocalicantus.it</a>
            </div>
          </div>
        </article>
      </div>
    </section>

    <section class="bg-surface" aria-labelledby="h-dir">
      <div class="container board">
        <div class="section-head">
          <p class="eyebrow">Il direttivo</p>
          <h2 class="heading-m text-ink" id="h-dir">Componenti del direttivo</h2>
        </div>
        <div class="board__grid">
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Vicepresidente</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Segretario</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Tesoriere</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Consigliere</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Consigliere</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
          <article class="contact-card contact-card--small">
            <div class="ph ph--round" role="img" aria-label="Foto di Nome Cognome"></div>
            <div class="contact-card__info">
              <p class="eyebrow">Consigliere</p>
              <h3 class="heading-s text-ink">Nome Cognome</h3>
              <a class="contact-row" href="tel:+390000000000"><img src="assets/icons/phone.svg" alt="" width="16" height="16">+39 000 000 0000</a>
              <a class="contact-row" href="mailto:nome.cognome@corocalicantus.it"><img src="assets/icons/mail.svg" alt="" width="16" height="16">nome.cognome@corocalicantus.it</a>
            </div>
          </article>
        </div>
      </div>
    </section>
  </main>

<?php page_end(); ?>
