# Coro Calicantus · website (PHP + MySQL)

The Italian pages are PHP and read concerts and projects from the MySQL
database on Hostinger (`u639735741_coro`). The look is the one of the
Figma draft ("🖥️ Sito – Desktop (prototipo) v2", "📱 Sito – Mobile v2").
English pages (`en/`) are still static placeholders.

## Database connection

The password is **not** in this folder. Every page loads `inc/bootstrap.php`,
which reads `private/config.php` on the server (outside the web root):
`../private/config.php` (public_html_copy, live site) or
`../../private/config.php` (public_html/test). The file returns
`['host' => '127.0.0.1', 'port' => 3306, 'name' => ..., 'user' => ..., 'pass' => ...]`.
All queries are prepared statements (PDO). If the database is down, the pages
show a short message instead of an error.

## Pages

```
src/
  index.php              Home: next concerts (today or later, max 6) from table concerts
  concerti.php           next concert + archive; filters by text and dates,
                         Prossimi / Passati switch (live with js/concerti.js,
                         and also without JavaScript via the Filtra button)
  progetti.php           one cover per project, then one section per project (table projects)
  il-coro.php, direttore.php, contatti.php, galleria.php   static text
  area-riservata.php     login: checks table utenti (password_verify), CSRF token
  admin-dashboard.php    only for logged-in users: welcome + Esci (for now)
  logout.php             Esci (POST + CSRF)
  crea-hash.php          ONE-OFF tool to make a password hash: delete after use
  inc/                   shared PHP (not reachable from the browser)
    bootstrap.php        database, escaping, Italian dates, search, images
    layout.php           <head>, header, mobile menu, footer
    auth.php             session, login check, CSRF
  en/                    English placeholders (static .html)
  css/                   fonts, tokens, base, components, pages, gallery
  js/main.js             mobile menu + Home concert slider (arrows/dots hide when not needed)
  js/concerti.js         live filters on the Concerti page
  js/galleria.js         Galleria filters + enlarged view
  assets/                logo, icons, fonts, gallery images (WebP)
```

Old `.html` addresses are sent to the `.php` pages by `.htaccess` (301).

## Images

The database keeps the old WordPress path of each poster (e.g.
`2024/11/locandina.jpg`). `inc/bootstrap.php` finds the copy in
`assets/img/gallery/large/` (named `2024-11-locandina.webp`). Concerts whose
poster is only on Italia Cori show the grey placeholder.

## Users of the reserved area

Table `utenti` (see `archive/database/utenti.sql`): username, password_hash
(PHP `password_hash`, never the clear password), ruolo (admin / socio).

## Tokens

`css/tokens.css` mirrors "Calicantus / Colori v2" one to one (for example
`--bg-navy` = bg/navy #003152, `--accent-green` = accent/grenn #4A6F43,
`--accent-highlight` = accent/highlight #D2DFB3). Change a colour there and it
changes everywhere. No orange is used anywhere.

## Breakpoints

- 1200px and up: desktop layout (Figma frame 1440, 80px side margin)
- 1024–1199px: tablet, 40px margin
- under 1024px: mobile header with hamburger menu
- under 768px: mobile layout from "📱 Sito – Mobile v2", 20px margin

## Scrolling sideways (trackpad, mouse, touch, keyboard)

Everything that moves sideways (the Home concert carousel and, on small screens,
the project covers, the choir members and the project members) is a native
horizontal scroller with scroll-snap, so:

- **Laptop trackpad:** a two-finger swipe left/right scrolls it and stops on a card.
  A vertical swipe still scrolls the page, and `overscroll-behavior-x: contain`
  stops a swipe at the end from triggering the browser's back/forward gesture.
- **Mouse:** Shift + wheel scrolls sideways, you can click-and-drag (a drag never
  opens the card), and the carousel has arrow buttons and dots.
- **Keyboard:** the carousel can be focused with Tab; Left/Right move one card,
  Home/End jump to the first/last.
- **Phone/tablet:** normal touch swipe.

## What is left

- English pages are placeholders; the IT/EN switch is in the desktop header.
- Admin area: only the welcome page for now (managing concerts/projects comes later).
- Member photos/names, cookie banner and privacy policy are still to do.

## Galleria

`galleria.php` shows 120 images from the old corocalicantus.it site (full list in
`../archive/images.csv`, originals in `../archive/images/`), grouped as Concerti,
Progetti and Foto del coro. Logos, backgrounds, theme sample photos, the old
year tiles of the Progetti page and duplicate copies were left out (originals
are still in `../archive/images/`). The English pages do not have a Gallery link yet.
