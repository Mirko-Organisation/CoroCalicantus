# Coro Calicantus · New official website

> A modern, responsive WordPress website for the **Calicantus Choir** of Pergine Valsugana (TN, Italy), replacing the choir's outdated legacy site. Launch target: **January 2027**.

**In breve (IT):** Questo è il progetto del nuovo sito ufficiale del Coro Calicantus di Pergine Valsugana. Il sito sarà fatto con WordPress, sarà in italiano (lingua predefinita) e inglese, funzionerà bene su telefono, tablet e computer, e avrà un'area riservata per coristi e amministratori. Non ci sono moduli di contatto: la pagina Contatti mostra solo i recapiti. Il progetto è svolto da quattro studenti dell'ITT M. Buonarroti di Trento, con lancio previsto per gennaio 2027. Questo file spiega cosa contiene la cartella del progetto e dove trovare ogni documento.

---

## Table of contents

1. [Project at a glance](#1-project-at-a-glance)
2. [Status and roadmap](#2-status-and-roadmap)
3. [Goals and success metrics](#3-goals-and-success-metrics)
4. [Scope](#4-scope)
5. [Team and roles](#5-team-and-roles)
6. [Folder map: where everything is](#6-folder-map-where-everything-is)
7. [Documentation index](#7-documentation-index)
8. [Design (Figma)](#8-design-figma)
9. [Front-end draft (static HTML/CSS)](#9-front-end-draft-static-htmlcss)
10. [System architecture](#10-system-architecture)
11. [Tech stack](#11-tech-stack)
12. [Getting started](#12-getting-started)
13. [Conventions](#13-conventions)
14. [Known open issues](#14-known-open-issues)
15. [Contributing](#15-contributing)
16. [Licence, credits and contact](#16-licence-credits-and-contact)
17. [Glossary](#17-glossary)

---

## 1. Project at a glance

| | |
|---|---|
| **Client / sponsor** | Coro Calicantus board (final approval) |
| **School** | ITT M. Buonarroti, Trento (GPOI course project) |
| **What** | New official website: public pages + members area with roles |
| **CMS** | WordPress, with a custom theme |
| **Languages** | Italian (default) and English, public pages |
| **Launch target** | January 2027, including testing, review and sign-off |
| **Design** | Figma: <https://www.figma.com/design/KEbuzti4lNRGZTkcOOQ6iF> |
| **Code repository** | GitHub: <https://github.com/Rkomi08/CoroCalicantus> |
| **Domain** | Already owned by the choir (not part of the project budget) |

## 2. Status and roadmap

The work is split into six phases (from the WBS, see [Documentation index](#7-documentation-index)):

| Phase | What happens | Status (11 Dec 2026) |
|---|---|---|
| 1.1 Planning | Charter, requirements, WBS, Gantt, SWOT, cost estimation | Done |
| 1.2 Design | Figma mockups (desktop + mobile), sitemap, architecture, client review | Done (v2 design approved) |
| 1.3 Development | WordPress site, theme, pages, login and roles | In progress: static HTML/CSS draft done; WordPress theme, backend and front-end development not started |
| 1.4 Testing | Speed, security, mobile and browser checks; bug fixing | Not started |
| 1.5 Publication | Demo to the board and sign-off | Not started |
| 1.6 Final deployment | Go live, announcement, documentation and training | Not started |

Task-level progress from the Gantt slide (`Presentation/Gantt slide.pptx`, 11 Dec 2026): all planning and design tasks at 100%, Project Presentation at 70%, Backend Developing, Frontend Developing and Testing at 0%.

**Next steps:** turn the static draft into a WordPress theme, load real content, write the English texts, set up roles and login, add the cookie banner and privacy policy.

## 3. Goals and success metrics

**Primary goal:** a user-friendly, responsive website that is easy to navigate for visitors and easy to update for the choir.

| Metric | Target | How it is checked |
|---|---|---|
| 1. Usability & access | 100% mobile responsive; main pages load in under 2 s | Google PageSpeed Insights / Lighthouse (mobile) plus real devices: iPhone, Android, iPad, desktop; Chrome, Safari, Firefox, Edge |
| 2. Basic monitoring | No growth target; at most, monthly users are checked | Hosting statistics, or analytics enabled only after cookie consent |
| 3. Maintainability | Publishing an event or media update takes under 15 minutes (today it takes days) | Timed by authorized users in the CMS |

## 4. Scope

| In scope | Out of scope |
|---|---|
| New website on WordPress, published on the existing domain | Patching or updating the legacy site |
| Responsive layout designed in Figma (phone, tablet, desktop) | Online ticket sales / e-commerce (Phase 2) |
| Public pages (see note below) | Contact forms of any kind |
| Password-protected members area with roles | Custom audio/video hosting (YouTube is embedded) |
| English version of the public pages (Italian default) | Writing new choir history or producing new media |
| WordPress CMS set up for easy maintenance | Social media management |
| Reuse of content provided by the choir or taken from the legacy site | Migration of unverified legacy archives |
| Basic SEO, cookie consent banner, GDPR privacy policy | Post-launch maintenance and hosting administration (to be assigned by the choir) |
| Website user guide and admin documentation | Buying or renewing the domain |
| Upcoming events in a moving horizontal strip on Home | Automatic sync with Italia Cori, live social news box, archive by topic |

**Pages.** The current design (Figma v2 and the static draft) uses: **Home, Il coro, Concerti, Progetti, Direttore, Contatti**, plus a login page and an admin dashboard. The Charter and Requirements uploaded on 26 Nov still list "About Us, Repertoire, Calendar, Media Gallery, Contact". The exact edits to align them are in `Presentation/changes-to-apply.md` (see [Known open issues](#14-known-open-issues)).

**Roles.** Accounts live in the site's own WordPress database (hashed passwords, no Google/OAuth sign-in):

| Role | Can do |
|---|---|
| Administrator | Everything: create, edit, delete any content; manage users |
| Contributor | Limited editing (for example events or posts) |
| Member | Read the private members area |

**Phase 2 ideas** (not in this project): online tickets with a payment gateway (Stripe, PayPal), member directory, attendance tracking, newsletter, recruitment and audition tools.

## 5. Team and roles

| Person | Role | Main technical work |
|---|---|---|
| Mirko Castorina (MC) | Team leader / project coordinator | Figma, front-end, documentation |
| Robert Concal (RC) | Developer / designer | Figma, back-end, GitHub, documentation |
| Federico Pedretti (FP) | Content & layout specialist | Back-end, SWOT, architecture, documentation |
| Martino Sandri (MS) | Quality assurance & testing | Front-end, testing, Gantt, presentation, documentation |

**Sponsor:** Coro Calicantus board. **Stakeholders:** ITT M. Buonarroti (Trento); choir members and audience.

## 6. Folder map: where everything is

```
project-files/
├── README.md                          ← this file
├── Coro Calicantus PDF's/             Early project PDFs + SWOT screenshot
├── Figma Mobile/                      Screenshot of the mobile frames (v1)
├── Figma v2/                          Screenshots of the current v2 design
├── Presentation/                      Final presentation deck and single slides
├── Review 2026-11-26/                 Consistency review of all documents
├── System Architecture/               Architecture diagram (PPTX, SVG, PNG)
├── Website/                           Static HTML/CSS draft of the site
│   ├── src/                           Source files (open index.html)
│   ├── src.zip                        Same source, zipped for download
│   └── comparison/                    Figma vs browser screenshots, page by page
└── uploads/                           Raw files uploaded during the project (see note)
```

| Path | What it is |
|---|---|
| `Coro Calicantus PDF's/Progetto Coro Calicantus.pdf` | **Client notes** (in Italian, "Appunti dai committenti"): wishes collected from the choir |
| `Coro Calicantus PDF's/Progetto Coro Calicantus (1).pdf` | **Project Charter**, early version (Nov 2026) |
| `Coro Calicantus PDF's/Progetto Coro Calicantus (2).pdf` | **Requirements** (Scope, Feasibility, Definition, Specification), early version |
| `Coro Calicantus PDF's/Screenshot 2026-11-13 11.47.16.png` | **SWOT** analysis |
| `Figma v2/*.png` | Current design: desktop Home, Concerti, Progetti; mobile Home |
| `Figma Mobile/mobile-frames-overview.png` | Overview of the first mobile frames |
| `Presentation/Coro Calicantus - Final Presentation v3.pptx` | **Latest final presentation** (15 slides) |
| `Presentation/… Final Presentation v2.pptx`, `… Final Presentation.pptx` | Older versions of the deck |
| `Presentation/WBS slide v2.pptx` (+ preview .jpg) | Latest standalone **WBS** slide |
| `Presentation/WBS slide.pptx` (+ preview .jpg) | Older WBS slide |
| `Presentation/Gantt slide.pptx` (+ preview .jpg) | Standalone **Gantt** slide (11 Dec 2026) |
| `Presentation/changes-to-apply.md` | Exact text edits still to apply to Charter, Requirements, WBS, cost PDF and Figma |
| `Review 2026-11-26/review.md` | Review of the 26 Nov documents: mismatches, palette, Figma vs docs |
| `System Architecture/System Architecture.pptx` | Architecture slide with editable shapes |
| `System Architecture/system-architecture-diagram.svg` / `.png` | Diagram only, vector and image |
| `System Architecture/system-architecture-slide-preview.png` | Preview of the slide |
| `Website/src/README.md` | Technical notes on the static draft |

**Note on `uploads/`.** This folder holds the raw files uploaded by the team, named by an ID without extension. The **latest** Charter, Requirements, cost estimation, palette PDF and GanttProject (`.gan`) files are only there, so the copies in `Coro Calicantus PDF's/` are older. TODO: copy the latest versions into a `Documents/` folder with clear names.

## 7. Documentation index

| Document | Content | Where |
|---|---|---|
| Project Charter | Objective, metrics, scope, deliverables, team, constraints | Latest: `uploads/` (see note above); early: `Coro Calicantus PDF's/Progetto Coro Calicantus (1).pdf`; summary: deck slides 1–2 |
| Requirements (RE) | Scope, feasibility, FR-01…FR-07, NFR-01…NFR-06, Phase 2 | Latest: `uploads/`; early: `Coro Calicantus PDF's/Progetto Coro Calicantus (2).pdf`; summary: deck slide 5 |
| WBS | Six phases 1.1–1.6 with tasks | `Presentation/WBS slide v2.pptx`, deck slide 3 |
| Gantt | Tasks, leads, % complete, dependencies (Oct 2026–Jan 2027) | `Presentation/Gantt slide.pptx`, deck slide 4 |
| SWOT | Strengths, weaknesses, opportunities, threats | `Coro Calicantus PDF's/Screenshot 2026-11-13 11.47.16.png`, deck slide 7 |
| Cost estimation | Fixed and variable costs, unit contribution margin, break-even point | Latest PDF in `uploads/`; corrected figures on deck slides 8–9 and in `changes-to-apply.md` §4 |
| System architecture | Users, WordPress, hosting, external services | `System Architecture/`, deck slide 10 |
| Client notes | Original wishes from the choir (Italian) | `Coro Calicantus PDF's/Progetto Coro Calicantus.pdf` |
| Review & change list | Consistency checks and exact edits | `Review 2026-11-26/review.md`, `Presentation/changes-to-apply.md` |
| User guide & admin docs | Handover manual for the choir (NFR-03) | TODO: not written yet |

**Key requirements, in short** (from deck slide 5):

| ID | Requirement |
|---|---|
| FR-01 | Navigation: Home, Il coro, Concerti, Progetti, Direttore, Contatti |
| FR-02 | CMS: administrators have full CRUD powers, other roles are limited |
| FR-03 | YouTube videos embedded, no media hosted on the site |
| FR-04 | Login portal restricting the members area by role |
| FR-05 | Full English version (Italian is the default) |
| FR-06 | Contact page shows contact details only, no forms |
| FR-07 | Upcoming events in a moving horizontal strip |
| NFR-01 | HTTPS and hashed passwords |
| NFR-02 | Cookie consent (tracking blocked until consent), GDPR privacy policy |
| NFR-03 | User guide and admin documentation |
| NFR-04 | Main pages load in under 2 s |
| NFR-05 | Responsive on phone, tablet, desktop |
| NFR-06 | Updates and regular backups |

## 8. Design (Figma)

File: <https://www.figma.com/design/KEbuzti4lNRGZTkcOOQ6iF>

| Figma page | What it holds |
|---|---|
| 🖥️ Sito – Desktop (prototipo) v2 | **Current** desktop design, clickable prototype |
| 📱 Sito – Mobile v2 | **Current** mobile design (390 px wide frames) |
| 🎨 Design System v2 / 🎨 Design System – Mobile v2 | Components used by the v2 pages |
| v1 pages (desktop, "📱 Sito – Mobile", "🎨 Design System – Mobile") | Earlier version, kept for reference |

Pages designed: Home, Il coro, Concerti, Progetti, Direttore, Contatti, Login (Area riservata) and Admin dashboard; mobile adds an open-menu frame.

**Colours** come from the Figma collection **"Calicantus / Colori v2"**, based on the choir's palette (greens V1–V6, transition green VT, blues B1–B6). There is **no orange** anywhere (decided by the team). All v2 text passes WCAG AA contrast.

| Token | Hex | Use |
|---|---|---|
| bg/cream | #FBFFF3 | Page background |
| bg/navy | #003152 | Dark sections, primary buttons |
| bg/anvy-deep | #052036 | Deepest navy (name kept as in Figma) |
| text/ink | #1B3015 | Main text |
| text/muted | #556B52 | Secondary text |
| text/on-dark | #D2DFB3 | Text on navy |
| accent/grenn | #4A6F43 | Green accent (name kept as in Figma) |
| accent/highlight | #D2DFB3 | Key button (V6) |
| accent/sage | #9EC2B5 | Date pills (VT) |
| accent/sky | #92B2D4 | Active dot / menu marker (B5) |
| accent/lightblue-soft | #E6F1F4 | Light blue surfaces (B6) |

Full list: `Website/src/css/tokens.css`. **Fonts:** Cormorant Garamond (headings) and DM Sans (body).

## 9. Front-end draft (static HTML/CSS)

`Website/src/` is a **look-only** version of the v2 design: plain HTML, CSS and a small vanilla JavaScript file. There is no database, no backend, no real login and no forms; buttons such as "Accedi" or "Filtra" only show the look.

| File | Page |
|---|---|
| `index.html` | Home (concert carousel) |
| `il-coro.html` | Il coro: history and voices |
| `concerti.html` | Concerti: next concert and archive |
| `progetti.html` | Progetti: covers and project sheets |
| `direttore.html` | Direttore: the conductor |
| `contatti.html` | Contatti: contact details only |
| `area-riservata.html` | Login (visual mock) |
| `admin-dashboard.html` | Admin dashboard (visual mock) |
| `en/*.html` | English placeholders, one per public page |
| `css/` | `fonts.css`, `tokens.css`, `base.css`, `components.css`, `pages.css` |
| `js/main.js` | Mobile menu and Home carousel |
| `assets/` | Logo, icons (SVG), self-hosted fonts (WOFF2) |

Breakpoints: desktop from 1200 px, tablet 1024–1199 px, mobile menu under 1024 px, mobile layout under 768 px. Everything that scrolls sideways works with trackpad swipe, Shift + mouse wheel, mouse drag and arrow keys. Side-by-side Figma vs browser screenshots are in `Website/comparison/`. More details: `Website/src/README.md`.

## 10. System architecture

| Layer | What |
|---|---|
| Users | Visitors, choir members, administrators |
| WordPress CMS | Custom theme, own-database login with roles, plugins |
| Hosting | Staging + production, HTTPS, backups (provider: TODO) |
| External | YouTube embeds, links to the choir's social channels |

Offline tools: Figma (design), GitHub (theme code), documentation. Diagram: `System Architecture/system-architecture-diagram.svg`.

## 11. Tech stack

| Area | Choice | Why |
|---|---|---|
| CMS | WordPress (PHP + MySQL) | Free, open source; the choir edits pages and events without code |
| Design | Figma | Shared mockups for desktop and mobile |
| Code | GitHub | Theme code with version history |
| Video | YouTube embeds | No costly media hosting |
| Security | HTTPS, hashed passwords | Safe logins for members and admins |
| Plugins | Cookie consent, IT/EN translation, SEO, backups | Specific plugins: TODO |
| Planning | GanttProject, PowerPoint | Gantt chart and presentation |
| Draft | HTML, CSS, vanilla JS | Static preview of the design, no build step |

## 12. Getting started

**To look at the design:** open the Figma link above, or the images in `Figma v2/` and `Website/comparison/`.

**To run the static draft:**

1. Unzip `Website/src.zip` (or use the `Website/src/` folder).
2. Double-click `index.html`, **or** in that folder run `python3 -m http.server 8000` and open <http://localhost:8000>.
3. No install or build is needed; fonts are local, so it works offline.

**To set up the real WordPress site** (planned steps, from deck slide 12):

1. Hosting with PHP + MySQL on the choir's domain, HTTPS on.
2. Install WordPress (staging first, then production).
3. Clone the repository and upload the custom theme to `wp-content/themes`.
4. Install plugins: cookie consent, IT/EN, SEO, backup.
5. Create the roles: administrator, contributor, member.
6. Load content from the choir and the legacy site.

TODO: the WordPress theme does not exist yet, so these steps are untested.

## 13. Conventions

- **Language:** project documents are in English; page names and site content are in Italian (default language), with English pages under `/en/`.
- **File names:** a new version gets a suffix (`v2`, `v3`); the highest number is the latest. Older versions are kept.
- **Single source of truth:** the Charter and Requirements are the project base; design and code follow them.
- **Colours:** use the tokens from "Calicantus / Colori v2" (`css/tokens.css`), never raw hex values in page styles. Figma variable names are kept even where they contain typos (`bg/anvy-deep`, `accent/grenn`).
- **No forms**, no Google/OAuth login, no orange.
- **Accessibility:** text meets WCAG AA contrast; touch targets on mobile are at least 44–48 px.

## 14. Known open issues

| # | Issue | Where to look |
|---|---|---|
| 1 | Charter and Requirements still list the old page set (About Us, Repertoire, Calendar, Media Gallery); the design uses Il coro, Concerti, Progetti, Direttore | `Presentation/changes-to-apply.md` §1–2 |
| 2 | WBS tile 1.3.6 still mentions "Italia Cori sync", which is out of scope | `changes-to-apply.md` §3 |
| 3 | Cost estimation PDF has maths errors (UCM 1.783 € should be 2.783 €, profit 646,09 €) | `changes-to-apply.md` §4 |
| 4 | SWOT says "Directly linked with Cori Italia", which conflicts with the Charter | `Review 2026-11-26/review.md` §1 |
| 5 | English pages are placeholders; no English texts yet | `Website/src/en/` |
| 6 | Login, filters and dashboard buttons in the draft do nothing | `Website/src/README.md` |
| 7 | "Progetto D" has no project sheet in Figma, so its cover is not linked | `Website/src/README.md` |
| 8 | All photos are placeholders | Figma, `Website/src/` |
| 9 | Some client wishes are not covered yet: guide for new singers, updated footer content | Client notes PDF, Charter |
| 10 | Hosting provider, specific plugins and post-launch maintainer not chosen | TODO |
| 11 | Latest Charter, RE and cost PDFs are only in `uploads/` under ID names | Section 6 note |

## 15. Contributing

1. Read the Charter and Requirements first: any change must fit them.
2. For a design change, edit the **v2** pages in Figma and keep the colour variables.
3. For code, work in the GitHub repository on a branch and open a pull request for review.
4. Save a new version of a document with the next suffix (`v4`, …) rather than overwriting.
5. Record any scope change in the Charter/RE and add it to the change list.
6. Testing (MS) checks speed, mobile and browsers against Metric 1 before sign-off.

## 16. Licence, credits and contact

- **Licence:** TODO, not decided. WordPress itself is GPL; fonts Cormorant Garamond and DM Sans are under the SIL Open Font License.
- **Credits:** project by Mirko Castorina, Robert Concal, Federico Pedretti and Martino Sandri, ITT M. Buonarroti, Trento. Thanks to the Coro Calicantus board and members for content and feedback. Tools: WordPress, Figma, GitHub, GanttProject, Claude (AI assistant).
- **Choir contact:** corocalicantus.tn@gmail.com (the choir's public address, not the team's).
- **Project questions:** open an issue in the GitHub repository.

## 17. Glossary

| Term | Meaning |
|---|---|
| BEP | Break-even point: fixed costs ÷ unit contribution margin |
| CMS | Content Management System: software to edit the site without code (here WordPress) |
| CRUD | Create, Read, Update, Delete |
| Embedding | Showing external content (e.g. a YouTube video) inside a page |
| FR / NFR | Functional / non-functional requirement |
| GDPR | EU rules on personal data and cookies |
| GPOI | "Gestione progetto e organizzazione d'impresa", the school course this project belongs to |
| Italia Cori | Italian choir network where the choir publishes events (no automatic sync in this project) |
| Legacy site | The choir's current, outdated website |
| Lighthouse / PageSpeed | Google tools that measure page speed and quality |
| Production / staging | The live site / a private copy used for testing |
| RE | Requirements Engineering document (definition + specification) |
| Responsive | Layout that adapts to phone, tablet and desktop |
| SWOT | Strengths, Weaknesses, Opportunities, Threats |
| Token | A named design value (colour, size) shared by Figma and CSS |
| UCM | Unit contribution margin: selling price − variable costs |
| WBS | Work Breakdown Structure: the project split into phases and tasks |
