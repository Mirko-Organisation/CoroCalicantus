<?php
/* Administration page. For now only a welcome message and the logout.
   Visitors who are not logged in are sent to the login page. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/auth.php';

session_begin();
no_cache_headers();
$user = require_login();
$roles = ['admin' => 'Amministratore', 'socio' => 'Socio'];
$roleLabel = $roles[$user['ruolo']] ?? $user['ruolo'];
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — Area riservata — Coro Calicantus</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" href="assets/img/logo.png">
  <link rel="stylesheet" href="css/fonts.css">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages.css">
  <script src="js/main.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#main">Vai al contenuto</a>
  <div class="admin">
    <aside class="admin-sidebar" aria-label="Menu amministrazione">
      <a class="admin-sidebar__logo" href="./"><img src="assets/img/logo.png" alt="Coro Calicantus — vai al sito" width="139" height="77"></a>
      <nav class="admin-menu">
          <a href="admin-dashboard.php" aria-current="page">Dashboard</a>
      </nav>
      <div class="admin-sidebar__spacer"></div>
      <div class="admin-user">
        <img src="assets/icons/avatar.svg" alt="" width="36" height="36">
        <div>
          <p class="admin-user__name"><?= e($user['username']) ?></p>
          <form method="post" action="logout.php"><?= csrf_field() ?><button class="admin-user__out" type="submit">Esci</button></form>
        </div>
      </div>
    </aside>

    <header class="admin-mobilebar">
      <span class="admin-mobilebar__title">Area riservata</span>
      <div class="admin-mobilebar__actions">
        <form method="post" action="logout.php"><?= csrf_field() ?><button class="icon-btn" type="submit" aria-label="Esci"><img src="assets/icons/user-ondark.svg" alt="" width="24" height="24"></button></form>
        <a class="icon-btn" href="./" aria-label="Vai al sito"><img src="assets/icons/menu-ondark.svg" alt="" width="24" height="24"></a>
      </div>
    </header>

    <main class="admin-main" id="main">
      <div class="admin-top">
        <div class="admin-top__title">
          <h1 class="display-l text-ink">Benvenuto, <?= e($user['username']) ?>!</h1>
          <p class="body-m text-muted">Hai effettuato l’accesso come <?= e($roleLabel) ?>.</p>
        </div>
        <div class="admin-top__actions">
          <a class="btn btn--secondary" href="./">Vai al sito ↗</a>
          <form method="post" action="logout.php"><?= csrf_field() ?><button class="btn btn--primary" type="submit">Esci</button></form>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
