<?php
/* Il direttore: static content (no database). */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

page_start([
    'title'       => 'Il direttore — Coro Calicantus',
    'description' => 'Il maestro del Coro Calicantus: storia personale, percorso musicale e galleria.',
    'current'     => 'direttore',
    'en'          => 'en/direttore.html',
]);
?>
  <main id="main">
    <section class="dir-hero" aria-labelledby="h1">
      <div class="container dir-hero__inner">
        <div class="ph dir-hero__photo ph--photo"><img src="assets/img/gallery/large/2021-01-eduardo.webp" alt="Ritratto del direttore Eduardo Bochicchio" width="1000" height="581" fetchpriority="high" decoding="async" style="object-position:58% center"></div>
        <div class="dir-hero__text">
          <div class="section-head">
            <p class="eyebrow">Il direttore</p>
            <h1 class="display-xl text-ink" id="h1">Eduardo Bochicchio</h1>
          </div>
          <p class="body-l text-muted">Direttore del Coro Calicantus dal dicembre 2018</p>
          <blockquote class="quote text-ink">«Una frase che riassume il suo modo di intendere la musica e il canto corale.»</blockquote>
        </div>
      </div>
    </section>

    <section class="bg-surface" aria-label="Storia del maestro">
      <div class="container dir-story__inner">
        <div class="dir-story__col">
          <div class="section-head"><p class="eyebrow">La persona</p><h2 class="heading-m text-ink">Storia</h2></div>
          <p class="body-l text-muted">Direttore, cantante lirico e pianista. Ha studiato e lavorato con importanti musicisti italiani e internazionali come Maria Guinand, Lorenzo Donati, Riccardo Muti, Peter Maag, Lorin Maazel, Daniel Oren e Tom Koopman.</p>
          <p class="body-l text-muted">Naturale di São Paulo - Brasile, è laureato in Musica (Pianoforte) nel 1987 presso la Faculdade Santa Marcelina - São Paulo, diplomato in canto lirico nel 1994 presso il Conservatorio San Pietro a Majella di Napoli e laureato nel Biennio di Direzione di Coro nel 2019 presso il Conservatorio Bonporti di Trento.</p>
          <p class="body-l text-muted">Ha partecipato a diverse produzioni musicali come cantante nei cori dei principali teatri lirici italiani: Teatro alla Scala di Milano, La Fenice di Venezia, Arena di Verona, Bellini di Catania, Lirico di Cagliari, oltre a produzioni operistiche italiane all’estero (Francia e Svizzera). In quel periodo ha lavorato con rinomati registi come Franco Zeffirelli, Hugo De Anna, Giuliano Montaldo, Gilbert Deflot, Henning Brockhaus.</p>
          <p class="body-l text-muted">Ha studiato Direzione d’Orchestra con il M° Mariano Patti presso il Conservatorio San Pietro a Majella di Napoli.</p>
          <p class="body-l text-muted">Nel 2002, 2004 e 2005 ha diretto l’Orchestra Philharmonia Mediterranea di Cosenza in diversi progetti in Calabria.</p>
          <p class="body-l text-muted">Dal 1999 ha diretto diverse formazioni corali in Italia tra cui: Campet Singers e Coro della Chiesa Luterana a Napoli, Coro di Voce Bianche del Teatro Lirico di Cosenza; Coro Volvo (dell’industria automobilistica svedese) e Coro Vox (della Confindustria dello stato del Paraná), in Brasile.</p>
          <p class="body-l text-muted">Attualmente dirige i cori italiani: Calicantus (Pergine) e Viadana (Rovereto) ed è docente di Formazione ed Educazione Corale presso la Civica Scuola Musicale “R. Zandonai” di Rovereto e Scuole Musicale "Il Diapason" di Trento.</p>
        </div>
        <div class="dir-story__col">
          <div class="section-head"><p class="eyebrow">La musica</p><h2 class="heading-m text-ink">Percorso musicale e corale</h2></div>
          <ol class="steps">
              <li><span class="steps__year">1987</span><span class="steps__text">Laurea in Musica (Pianoforte) — Faculdade Santa Marcelina, São Paulo</span></li>
              <li><span class="steps__year">1994</span><span class="steps__text">Diploma in canto lirico — Conservatorio San Pietro a Majella, Napoli</span></li>
              <li><span class="steps__year">1999</span><span class="steps__text">Inizia a dirigere formazioni corali in Italia e in Brasile</span></li>
              <li><span class="steps__year">2002–2005</span><span class="steps__text">Dirige l’Orchestra Philharmonia Mediterranea di Cosenza</span></li>
              <li><span class="steps__year">2018</span><span class="steps__text">Inizio della direzione del Coro Calicantus</span></li>
              <li><span class="steps__year">2019</span><span class="steps__text">Biennio di Direzione di Coro — Conservatorio Bonporti, Trento</span></li>
          </ol>
        </div>
      </div>
    </section>

    <section class="container gallery" aria-labelledby="h-gal">
      <div class="section-head">
        <p class="eyebrow">Galleria</p>
        <h2 class="display-l text-ink" id="h-gal">Momenti di una vita in musica</h2>
      </div>
      <div class="gallery__grid">
          <div class="gallery__col"><figure><div class="ph ph--photo" style="height:400px"><img src="assets/img/gallery/large/2020-09-10--2008_Eduardo-Bochicchio-Campet-Singers-2-Sorrento.webp" alt="Eduardo Bochicchio con i Campet Singers a Sorrento, 2008" width="1600" height="1082" loading="lazy" decoding="async"></div><figcaption>2008 · Campet Singers, Sorrento</figcaption></figure><figure><div class="ph ph--photo" style="height:260px"><img src="assets/img/gallery/large/2020-09-9--2010_Eduardo-Bochicchio-e-Mari-a-Guinand.webp" alt="Eduardo Bochicchio con María Guinand, 2010" width="1600" height="1200" loading="lazy" decoding="async"></div><figcaption>2010 · con María Guinand</figcaption></figure></div>
          <div class="gallery__col"><figure><div class="ph ph--photo" style="height:260px"><img src="assets/img/gallery/large/2020-09-3--2013_Eduardo-Bochicchio-Orchestra-Opus.webp" alt="Eduardo Bochicchio con l’Orchestra Opus, 2013" width="960" height="640" loading="lazy" decoding="async"></div><figcaption>2013 · Orchestra Opus</figcaption></figure><figure><div class="ph ph--photo" style="height:400px"><img src="assets/img/gallery/large/2020-09-5--2013_Eduardo-Bochicchio-Capela-Santa-Maria-1.webp" alt="Eduardo Bochicchio alla Capela Santa Maria, 2013" width="1600" height="1186" loading="lazy" decoding="async"></div><figcaption>2013 · Capela Santa Maria</figcaption></figure></div>
          <div class="gallery__col"><figure><div class="ph ph--photo" style="height:330px"><img src="assets/img/gallery/large/2020-09-2--2018_Coro-Civica-R--Zandonai.webp" alt="Eduardo Bochicchio con il Coro della Civica Scuola Musicale R. Zandonai, 2018" width="1600" height="1130" loading="lazy" decoding="async"></div><figcaption>2018 · Coro Civica R. Zandonai</figcaption></figure><figure><div class="ph ph--photo" style="height:330px"><img src="assets/img/gallery/large/2020-09-1--2019_Eduardo-Bochicchio-Coro-Calicantus.webp" alt="Eduardo Bochicchio dirige il Coro Calicantus, 2019" width="960" height="540" loading="lazy" decoding="async"></div><figcaption>2019 · con il Coro Calicantus</figcaption></figure></div>
      </div>
    </section>
  </main>

<?php page_end(); ?>
