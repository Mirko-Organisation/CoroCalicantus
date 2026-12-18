<?php
/* Coro Calicantus - common page parts: <head>, header, mobile menu, footer.
   Same markup as the static draft; only the links now point to the .php pages.

   Use in a page:
     page_start([
       'title'       => 'Concerti — Coro Calicantus',
       'description' => '...',
       'current'     => 'concerti',          // highlighted menu item ('' = none)
       'en'          => 'en/concerti.html',  // EN version of this page
       'strong'      => false,               // darker header border (home, galleria)
       'css'         => ['css/gallery.css'], // extra stylesheets
       'js'          => ['js/galleria.js'],  // extra scripts
     ]);
     ... <main> ...
     page_end();                             // footer + </body></html>  */

if (!defined('CORO')) { exit; }

const NAV_ITEMS = [
    'il-coro'   => ['il-coro.php',   'Il coro'],
    'concerti'  => ['concerti.php',  'Concerti'],
    'progetti'  => ['progetti.php',  'Progetti'],
    'direttore' => ['direttore.php', 'Direttore'],
    'galleria'  => ['galleria.php',  'Galleria'],
    'contatti'  => ['contatti.php',  'Contatti'],
];

function page_start(array $o): void
{
    $title   = $o['title'] ?? 'Coro Calicantus';
    $desc    = $o['description'] ?? '';
    $current = $o['current'] ?? '';
    $en      = $o['en'] ?? 'en/index.html';
    $itHref  = $current !== '' && isset(NAV_ITEMS[$current]) ? NAV_ITEMS[$current][0] : ($o['self'] ?? './');
    $header  = 'site-header' . (!empty($o['strong']) ? ' site-header--strong' : '');

    $nav = '';
    $mobileNav = '';
    foreach (NAV_ITEMS as $key => [$href, $label]) {
        $cur = $key === $current ? ' aria-current="page"' : '';
        $nav       .= '          <a class="nav__link" href="' . $href . '"' . $cur . '>' . $label . "</a>\n";
        $mobileNav .= '      <a class="mobile-menu__link" href="' . $href . '"' . $cur . '>' . $label . "</a>\n";
    }
    $lang = '<a href="' . e($itHref) . '" hreflang="it" lang="it" aria-current="true" aria-label="Italiano">IT</a>'
          . '<a href="' . e($en) . '" hreflang="en" lang="en" aria-current="false" aria-label="English">EN</a>';

    $extraCss = '';
    foreach ($o['css'] ?? [] as $href) { $extraCss .= '  <link rel="stylesheet" href="' . e($href) . '">' . "\n"; }
    $extraJs = '';
    foreach ($o['js'] ?? [] as $src) { $extraJs .= '  <script src="' . e($src) . '" defer></script>' . "\n"; }
    ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <meta name="robots" content="noindex, nofollow"><!-- draft: remove at launch -->
  <link rel="icon" href="assets/img/logo.png">
  <link rel="stylesheet" href="css/fonts.css">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages.css">
<?= $extraCss ?>
  <script src="js/main.js" defer></script>
<?= $extraJs ?>
</head>
<body>
  <a class="skip-link" href="#main">Vai al contenuto</a>
  <header class="<?= $header ?>">
    <div class="container site-header__inner">
      <a class="site-header__logo" href="./" aria-label="Coro Calicantus — Home"><img src="assets/img/logo.png" alt="Coro Calicantus" width="128" height="71"></a>
      <nav aria-label="Menu principale">
        <div class="nav">
<?= $nav ?>
        </div>
      </nav>
      <div class="site-header__actions">
        <nav class="lang-switch" aria-label="Lingua / Language"><?= $lang ?></nav>
        <a class="reserved-link" href="area-riservata.php"><img src="assets/icons/lock.svg" alt="" width="16" height="16">Area riservata</a>
        <button class="icon-btn menu-toggle" type="button" data-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Apri il menu"><img src="assets/icons/menu.svg" alt="" width="24" height="24"></button>
      </div>
    </div>
  </header>

  <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu" aria-hidden="true" inert>
    <div class="mobile-menu__bar">
      <span class="mobile-menu__brand">Coro Calicantus</span>
      <button class="icon-btn" type="button" data-menu-close aria-label="Chiudi il menu"><img src="assets/icons/close.svg" alt="" width="24" height="24"></button>
    </div>
    <nav class="mobile-menu__nav" aria-label="Menu">
<?= $mobileNav ?>
    </nav>
    <div class="mobile-menu__foot">
      <div class="mobile-menu__lang"><span>Lingua del sito</span><nav class="lang-switch lang-switch--dark" aria-label="Lingua / Language"><?= $lang ?></nav></div>
      <a class="btn btn--highlight btn--block" href="area-riservata.php">Area riservata <img src="assets/icons/arrow-navy.svg" alt="" width="18" height="18"></a>
      <p class="mobile-menu__contact">info@corocalicantus.it · +39 340 5033614</p>
    </div>
  </div>

<?php
}

function page_end(string $afterMain = ''): void
{
    echo $afterMain;
    ?>
  <footer class="site-footer">
    <div class="container site-footer__main">
      <div class="site-footer__cols">
        <div class="site-footer__col site-footer__col--brand">
          <div class="site-footer__logo"><img src="assets/img/logo.png" alt="Coro Calicantus" width="128" height="71" loading="lazy"></div>
          <p>Associazione Musicale Calicantus APS</p>
          <p class="small">C.F. 96053830228</p>
          <p class="small">Iscrizione RUNTS del 21/09/2022 sez. B n. repertorio 50233</p>
        </div>
        <div class="site-footer__col">
          <p class="eyebrow">Contatti</p>
          <a class="site-footer__line" href="tel:+393405033614"><img src="assets/icons/phone-ondark.svg" alt="" width="20" height="20"><span>+39 340 5033614</span></a>
          <a class="site-footer__line" href="mailto:info@corocalicantus.it"><img src="assets/icons/mail-ondark.svg" alt="" width="20" height="20"><span>info@corocalicantus.it</span></a>
          <a class="site-footer__line" href="https://drive.google.com/file/d/1WYAfKL371l0MWWVMrLJSYm-AKIf4XXTN/view" target="_blank" rel="noopener"><span>Il dietro le quinte (video)</span></a>
        </div>
        <div class="site-footer__col">
          <p class="eyebrow">Dove siamo</p>
          <div class="site-footer__line site-footer__line--stack"><img src="assets/icons/pin-ondark.svg" alt="" width="20" height="20"><div class="site-footer__addr site-footer__line--stack"><p>Via Fabio Filzi n. 2</p><p>38057 Pergine Valsugana (TN) – Italia</p></div></div>
          <p class="small">Prove: lunedì, 20:30 – 22:30</p>
        </div>
        <div class="donate-box">
          <p class="eyebrow">5 × 1000</p>
          <p>Dona il tuo 5×1000 al coro: ci aiuti a cantare ancora.</p>
          <p class="donate-box__cf">C.F. 96053830228</p>
        </div>
      </div>
      <div class="site-footer__divider" role="presentation"></div>
      <div class="sponsors">
        <p class="eyebrow">Con il sostegno di</p>
        <div class="sponsor">Logo · Provincia autonoma di Trento</div>
        <div class="sponsor">Logo · Comune di Pergine Valsugana</div>
        <div class="sponsor">Logo · Federazione Cori del Trentino</div>
      </div>
    </div>
    <div class="site-footer__legal">
      <div class="container site-footer__legal-inner">
        <p class="legal-links"><span>© <?= date('Y') ?> Associazione Musicale Calicantus APS</span><span class="sep">  ·  </span><span class="legal-links__policies"><a href="#">Privacy policy</a><span class="sep">  ·  </span><a href="#">Cookie policy</a></span></p>
        <p>Sito realizzato dagli studenti dell'ITT Buonarroti — Trento</p>
      </div>
    </div>
  </footer>
</body>
</html>
<?php
}
