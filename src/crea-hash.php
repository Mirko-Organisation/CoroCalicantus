<?php
/* ONE-OFF TOOL - DELETE AFTER USE (from the repo AND from the server).
   Turns a password into a hash for the "utenti" table, so the real password
   never travels by chat or e-mail and is never stored anywhere.
   It saves nothing and does not touch the database. */
require __DIR__ . '/inc/bootstrap.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

$hash = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = (string) ($_POST['password'] ?? '');
    if (strlen($pw) < 10) {
        $error = 'Usa una password di almeno 10 caratteri.';
    } elseif (strlen($pw) > 72) {
        $error = 'Massimo 72 caratteri.';
    } else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Crea hash password</title>
  <link rel="stylesheet" href="css/fonts.css">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages.css">
</head>
<body>
  <main class="login">
    <form class="login__card" method="post" action="crea-hash.php" autocomplete="off">
      <h1 class="heading-m text-ink">Crea hash password</h1>
      <p class="body-m text-muted">Strumento da usare una volta sola e poi <strong>cancellare</strong>. Non salva nulla.</p>
<?php if ($error): ?>
      <p class="login__error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
      <div class="field"><label class="field__label" for="pw">Nuova password</label><input class="field__input" id="pw" name="password" type="password" autocomplete="new-password" minlength="10" maxlength="72" required></div>
      <button class="btn btn--primary btn--block" type="submit">Crea hash</button>
<?php if ($hash): ?>
      <div class="field"><label class="field__label" for="out">Hash (copialo nella query al posto di INCOLLA_QUI_L_HASH)</label><input class="field__input" id="out" type="text" value="<?= e($hash) ?>" readonly></div>
<?php endif; ?>
    </form>
  </main>
</body>
</html>
