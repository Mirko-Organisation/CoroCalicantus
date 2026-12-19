<?php
/* Coro Calicantus - shared code for every page (2026-12-18).
   - connection to the MySQL database (PDO, prepared statements only)
   - small helpers: escaping, Italian dates, text search, images
   The password is NOT here: it lives in private/config.php on the server,
   outside the web root, and is never uploaded by the deploy. */

if (!defined('CORO')) { define('CORO', true); }

date_default_timezone_set('Europe/Rome');
mb_internal_encoding('UTF-8');
ini_set('display_errors', '0');   // never show PHP errors to visitors

/* ---------- Database ---------- */

/** Returns the PDO connection, or null if the database cannot be reached.
    Pages show a friendly message when this returns null. */
function db(): ?PDO
{
    static $pdo = null, $tried = false;
    if ($tried) { return $pdo; }
    $tried = true;

    $webRoot = dirname(__DIR__);
    $candidates = [
        $webRoot . '/../private/config.php',     // public_html_copy, and public_html after launch
        $webRoot . '/../../private/config.php',  // public_html/test (test.corocalicantus.it)
    ];
    $config = null;
    foreach ($candidates as $file) {
        if (is_file($file)) { $config = require $file; break; }
    }
    if (!is_array($config)) {
        error_log('Coro Calicantus: private/config.php not found');
        return null;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'] ?? '127.0.0.1',
        (int) ($config['port'] ?? 3306),
        $config['name'] ?? ''
    );
    try {
        $pdo = new PDO($dsn, $config['user'] ?? '', $config['pass'] ?? '', [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Coro Calicantus: database connection failed: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

/** Runs a SELECT with parameters and returns all rows ([] on any error). */
function db_rows(string $sql, array $params = []): array
{
    $pdo = db();
    if (!$pdo) { return []; }
    try {
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    } catch (PDOException $e) {
        error_log('Coro Calicantus: query failed: ' . $e->getMessage());
        return [];
    }
}

/** Friendly message shown when the database is not available. */
function db_error_box(string $what = 'i dati'): string
{
    return '<p class="body-l text-muted db-error">Al momento non riusciamo a caricare ' . e($what)
        . '. Riprova tra qualche minuto.</p>';
}

/* ---------- Request values ---------- */

/** A text value from $_GET / $_POST ('' if missing or not a simple string, e.g. ?q[]=x). */
function input_str(array $source, string $key): string
{
    return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : '';
}

/* ---------- Escaping ---------- */

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Keeps only simple formatting tags from texts stored in the database
    (they come from the old WordPress site). Links keep only an http(s) href. */
function safe_html(?string $html): string
{
    $html = strip_tags((string) $html, '<p><br><strong><b><em><i><ul><ol><li><a>');
    // remove every attribute from the allowed tags, except a safe href on <a>
    $html = preg_replace('/<(p|br|strong|b|em|i|ul|ol|li)\b[^>]*>/i', '<$1>', $html);
    $html = preg_replace_callback('/<a\b[^>]*>/i', function ($m) {
        if (preg_match('/href\s*=\s*("|\')(https?:\/\/[^"\']+)\1/i', $m[0], $h)) {
            return '<a href="' . e(html_entity_decode($h[2], ENT_QUOTES, 'UTF-8')) . '" target="_blank" rel="noopener">';
        }
        return '<a>';
    }, $html);
    return trim($html);
}

/** Plain text excerpt of a stored HTML text. */
function excerpt(?string $html, int $max = 180): string
{
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('</p>', '</p> ', (string) $html)), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($text) <= $max) { return $text; }
    $cut = mb_substr($text, 0, $max);
    $space = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $space ?: $max), " ,.;:") . '…';
}

/* ---------- Text search (same rules as js/concerti.js) ---------- */

/** Lower case, no accents, single spaces: "Città  Sacra" -> "citta sacra". */
function search_key(?string $s): string
{
    $s = mb_strtolower((string) $s);
    $s = strtr($s, [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n', 'ß' => 'ss', '’' => "'",
    ]);
    return trim(preg_replace('/\s+/u', ' ', $s));
}

/* ---------- Dates in Italian ---------- */

const IT_DAYS        = ['domenica', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato'];
const IT_DAYS_SHORT  = ['Dom', 'Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab'];
const IT_MONTHS      = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];
const IT_MONTHS_SHORT = ['', 'Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic'];

function today(): string { return date('Y-m-d'); }

/** "2027-03-20" -> "Sabato 20 marzo 2027" */
function date_long(string $ymd): string
{
    $t = strtotime($ymd);
    return ucfirst(IT_DAYS[(int) date('w', $t)]) . ' ' . (int) date('j', $t) . ' ' . IT_MONTHS[(int) date('n', $t)] . ' ' . date('Y', $t);
}

/** "2027-03-20" -> "Sab 20 marzo 2027" */
function date_pill(string $ymd): string
{
    $t = strtotime($ymd);
    return IT_DAYS_SHORT[(int) date('w', $t)] . ' ' . (int) date('j', $t) . ' ' . IT_MONTHS[(int) date('n', $t)] . ' ' . date('Y', $t);
}

/** "20:30:00" -> "20:30", null -> "" */
function time_short(?string $time): string
{
    return $time ? substr($time, 0, 5) : '';
}

/** Accepts "2027-03-20" or "20/03/2027" (also with spaces or dots); returns "Y-m-d" or "". */
function parse_date_input(?string $s): string
{
    $s = trim((string) $s);
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $s, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
        return $s;
    }
    if (preg_match('/^(\d{1,2})\s*[\/.\-]\s*(\d{1,2})\s*[\/.\-]\s*(\d{4})$/', $s, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
        return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
    }
    return '';
}

/** "Chiesa di Canale, Pergine" from venue and city (skips empty parts and repeats). */
function place_text(?string $venue, ?string $city): string
{
    $parts = [];
    foreach ([$venue, $city] as $p) {
        $p = trim((string) $p);
        if ($p !== '' && !in_array(mb_strtolower($p), array_map('mb_strtolower', $parts), true)) { $parts[] = $p; }
    }
    return implode(', ', $parts);
}

/* ---------- Images ----------
   The database keeps the old WordPress path (e.g. "2020/10/Locandina-x.jpg").
   The site uses its own copies in assets/img/gallery/large, named
   "2020-10-Locandina-x.webp". This finds the matching file, if there is one. */

/** Compact key of a file name: "Locandina-S.Briccio-x-sito-scaled" -> "locandinasbriccioxsito". */
function image_key(string $name): string
{
    $name = preg_replace('/\.(jpe?g|png|gif|webp)$/i', '', $name);
    $name = preg_replace('/-scaled$|-e\d{9,}$/i', '', $name);
    $name = preg_replace('/-scaled$|-e\d{9,}$/i', '', $name);
    return preg_replace('/[^a-z0-9]/', '', search_key($name));
}

/** All site images: [ 'files' => [file => key], 'byKey' => [key => [files]] ] */
function gallery_index(): array
{
    static $index = null;
    if ($index !== null) { return $index; }
    $index = ['byKey' => [], 'all' => []];
    $dir = dirname(__DIR__) . '/assets/img/gallery/large';
    foreach (is_dir($dir) ? scandir($dir) : [] as $f) {
        if (!preg_match('/^(\d{4})-(\d{2})-(.+)\.webp$/', $f, $m)) { continue; }
        $key = image_key($m[3]);
        $index['byKey'][$key][] = $f;
        $index['all'][$f] = $key;
    }
    return $index;
}

/** Old upload path -> site image URL ("assets/img/gallery/large/...webp") or null. */
function image_for_path(?string $path): ?string
{
    if (!$path || !preg_match('#^(\d{4})/(\d{2})/([^/]+)$#', $path, $m)) { return null; }
    $files = gallery_index()['byKey'][image_key($m[3])] ?? [];
    if (!$files) { return null; }
    $prefix = $m[1] . '-' . $m[2] . '-';
    foreach ($files as $f) {                  // prefer the same year/month folder
        if (strpos($f, $prefix) === 0) { return 'assets/img/gallery/large/' . $f; }
    }
    return 'assets/img/gallery/large/' . $files[0];
}

/** Fallback for projects without a cover in the database: a site image whose
    name contains the project title (e.g. "Natale con i tuoi"). */
function image_for_title(?string $title): ?string
{
    $key = image_key((string) $title);
    if (strlen($key) < 8) { return null; }
    foreach (gallery_index()['all'] as $f => $fileKey) {
        if (strpos($fileKey, $key) !== false) { return 'assets/img/gallery/large/' . $f; }
    }
    return null;
}

/** Poster ("locandina") of a concert: ['thumb' => small file, 'large' => big file] or null.
    1. old-site poster: copy in assets/img/gallery/{thumbs,large}/
    2. Italia Cori poster: copy in assets/img/locandine/{thumbs,large}/ic-<italiacori_id>.webp */
function concert_poster(array $c): ?array
{
    $large = image_for_path($c['cover_image_path'] ?? null);
    if ($large) {
        $thumb = str_replace('/gallery/large/', '/gallery/thumbs/', $large);
        if (!is_file(dirname(__DIR__) . '/' . $thumb)) { $thumb = $large; }
        return ['thumb' => $thumb, 'large' => $large];
    }
    $ic = (int) ($c['italiacori_id'] ?? 0);
    if ($ic > 0) {
        $large = 'assets/img/locandine/large/ic-' . $ic . '.webp';
        $thumb = 'assets/img/locandine/thumbs/ic-' . $ic . '.webp';
        if (is_file(dirname(__DIR__) . '/' . $large)) {
            return ['thumb' => is_file(dirname(__DIR__) . '/' . $thumb) ? $thumb : $large, 'large' => $large];
        }
    }
    return null;
}

/** <img> tag with real width/height (avoids layout jumps). */
function img_tag(string $src, string $alt, string $extra = 'loading="lazy" decoding="async"'): string
{
    $size = @getimagesize(dirname(__DIR__) . '/' . $src);
    $wh = $size ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '';
    return '<img src="' . e($src) . '" alt="' . e($alt) . '"' . $wh . ' ' . $extra . '>';
}
