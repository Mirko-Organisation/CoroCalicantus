# Coro Calicantus · website draft (static)

Visual draft of the new Coro Calicantus site, built from the Figma file
"🖥️ Sito – Desktop (prototipo) v2" (desktop) and "📱 Sito – Mobile v2" (mobile),
using the colour collection "Calicantus / Colori v2".

This is a **look-only draft**: there is no database, no backend, no login logic
and no forms. Buttons such as "Accedi", "Filtra" or "Modifica" only show how the
page will look (Accedi simply opens the dashboard mock).

## How to open it

- Double-click `index.html`, or
- from this folder run `python3 -m http.server 8000` and open http://localhost:8000

No build step and no dependencies: plain HTML, CSS and a small vanilla JS file.
Fonts are self-hosted, so it also works offline.

## Structure

```
src/
  index.html             Home
  il-coro.html           Il coro (storia + voci)
  concerti.html          Concerti (prossimo concerto + archivio)
  progetti.html          Progetti (copertine + schede)
  direttore.html         Direttore
  contatti.html          Contatti (only contact details, no form)
  galleria.html           Galleria (all 173 images from the old site)
  area-riservata.html    Login (visual mock)
  admin-dashboard.html   Admin dashboard (visual mock)
  en/                    English placeholders (one per public page)
  css/
    fonts.css            @font-face for Cormorant Garamond + DM Sans
    tokens.css           Figma variables -> CSS custom properties (colours, type, spacing, radii)
    base.css             reset, container, type styles (display, heading, eyebrow, body)
    components.css       header, nav, IT/EN switch, mobile menu, buttons, cards, rows, footer
    pages.css            page-specific layouts + tablet/mobile overrides
    gallery.css          Galleria grid, filter buttons, enlarged view
  js/main.js             mobile menu (open/close, Esc, focus) + Home concert slider
  js/galleria.js          Galleria filters + enlarged view (arrows, keys, swipe, Esc)
  assets/
    img/logo.png         logo exported from Figma
    img/gallery/thumbs/  small WebP previews (max 480px) shown in the grid
    img/gallery/large/   WebP images (max 1600px) shown when a photo is enlarged
    icons/*.svg          icons exported from Figma
    fonts/*.woff2        self-hosted web fonts
```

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

## Known differences from Figma / what is left

- The IT/EN switch is in the desktop header (the desktop Figma has none; the mobile
  design has it). English pages are placeholders.
- The Concerti filters, the login form and the dashboard buttons do nothing yet.
- "Progetto D" has no scheda in Figma, so its cover is not linked.
- All photos are placeholders (light blue boxes) as in Figma.
- Later: move these templates into a WordPress theme, real content, EN texts,
  database, roles and login, cookie banner and privacy policy.

## Galleria

`galleria.html` shows every image found on the old corocalicantus.it site (list in
`../archive/images.csv`, originals in `../archive/images/`), grouped as Concerti,
Progetti, Altre foto dal vecchio sito and Grafica e loghi. The groups were made
automatically: a few photos may be in the wrong group, and two images in
"Grafica e loghi" are free sample photos from the old theme, not choir photos.
The English pages do not have a Gallery link yet.
