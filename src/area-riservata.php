<?php
/* Area riservata: login. Username and password are checked against the
   table "utenti" (password stored with password_hash). On success the
   visitor goes to admin-dashboard.php. */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/auth.php';

session_begin();
no_cache_headers();

if (current_user()) {                       // already logged in
    header('Location: admin-dashboard.php', true, 303);
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_ok()) {
        $error = 'La pagina è scaduta. Riprova.';
    } elseif (db() === null) {
        $error = 'Al momento non è possibile accedere. Riprova tra qualche minuto.';
    } elseif ($username === '' || $password === '' || mb_strlen($username) > 60 || strlen($password) > 200) {
        $error = 'Credenziali non valide';
    } else {
        $user = check_login($username, $password);
        if ($user) {
            login_user($user);
            header('Location: admin-dashboard.php', true, 303);
            exit;
        }
        $error = 'Credenziali non valide';
    }
}

page_start([
    'title'       => 'Area riservata — Coro Calicantus',
    'description' => 'Accesso all’area riservata del Coro Calicantus.',
    'current'     => '',
    'self'        => 'area-riservata.php',
    'en'          => 'en/index.html',
]);
?>
  <main id="main">
    <section class="login" aria-labelledby="h1">
      <form class="login__card" method="post" action="area-riservata.php" novalidate>
        <div class="login__logo"><img src="assets/img/logo.png" alt="Coro Calicantus" width="128" height="71"></div>
        <h1 class="heading-m text-ink">Area riservata</h1>
        <p class="body-m text-muted login__intro">Accedi per gestire concerti, progetti e contenuti del sito.</p>
        <div class="login__spacer" aria-hidden="true"></div>
<?php if ($error !== ''): ?>
        <p class="login__error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
        <?= csrf_field() ?>

        <div class="field"><label class="field__label" for="l-user">Utente</label><input class="field__input" id="l-user" name="username" type="text" autocomplete="username" placeholder="Nome utente" value="<?= e($username) ?>" maxlength="60" required<?= $error !== '' ? ' aria-invalid="true"' : '' ?>></div>
        <div class="field"><label class="field__label" for="l-pass">Password</label><input class="field__input" id="l-pass" name="password" type="password" autocomplete="current-password" placeholder="••••••••" maxlength="200" required<?= $error !== '' ? ' aria-invalid="true"' : '' ?>></div>
        <button class="btn btn--primary btn--block" type="submit">Accedi</button>
        <p class="login__note">Password dimenticata? Contatta il presidente.</p>
      </form>
    </section>
  </main>

<?php page_end(); ?>
