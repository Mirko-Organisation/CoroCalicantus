<?php
/* Logout: only by POST with the CSRF token (from the "Esci" button). */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/auth.php';

session_begin();
no_cache_headers();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    logout_user();
}
header('Location: area-riservata.php', true, 303);
exit;
