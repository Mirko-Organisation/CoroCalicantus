# Archive data: what to check and what was dropped

Generated 2026-12-16 from the old WordPress database dump (15 Dec 2026) and the saved Italia Cori page of the choir (99 events). Nothing has been imported anywhere yet. Target: MySQL database on Hostinger (decided 16 Dec 2026, replaces Supabase).

## Files

| File | What it is |
|---|---|
| `concerts.csv` | 122 concerts, one row per event date, sorted by date. Opens in Excel or Google Sheets. |
| `projects.csv` | 23 projects (old "Progetti" posts). |
| `media.csv` | 77 images of the old posts (cover + attached), with their URL on the old site. |
| `member_documents.csv` | 63 internal files of the old Area Riservata (52 PDFs, 1 .doc, 10 song recordings), added 17 Dec 2026. Members only. |
| `archive_import_mysql.sql` | **The database.** Creates the 4 tables (`projects`, `concerts`, `media`, `member_documents`) and inserts all rows. For Hostinger phpMyAdmin (MySQL/MariaDB, utf8mb4). Tested on MariaDB 10.11: imports without errors, also a second time. |
| `supabase version (not used)/` | The earlier PostgreSQL version, kept only for reference. |

## How the 122 concerts were built

| Group | Rows | Meaning |
|---|---|---|
| sure | 38 | Old post and Italia Cori event match (29 directly, 9 resolved with Italia Cori data, see below). |
| only_old_site | 25 | Concerts from 2019 to 2023 that are not on Italia Cori. |
| only_italiacori | 59 | Events 2009 to 2018 and a few later ones that never had a post on the old site, plus the upcoming Rosenheim concert (20 Mar 2027). |

Every row keeps `italiacori_id` (when it exists) and `legacy_wp_id` (the old post), so it can always be traced back.
Date and time come from the old post's event field ("concerto-data"), not from the publication date.

## Doubtful matches: resolved with Italia Cori data (decided 16 Dec 2026)

For these 9 rows the Italia Cori date, title and city were kept. They are now `match_status = sure`. Each row's `review_note` still records what the old site said.

| Date | Title now (Italia Cori) | Old site had | City |
|---|---|---|---|
| 10 Oct 2021 | Omaggio a Maria | place "Cles" (venue left empty) | Arco |
| 9 Dec 2023 | XVIII rassegna di musica sacra | "18.a rassegna di musica sacra", one post for both days | Pergine Valsugana |
| 6 Oct 2024 | IXX rassegna di musica sacra | "19^ rassegna Musica Sacra", one post for both days | Pergine Valsugana |
| 19 Oct 2024 | Concerto | "Concerto Amicizia", chiesa di Madrano | Pergine Valsugana |
| 6 Apr 2025 | Concerto di solidarietà sociale | "Concerto Privato", Levico Curae | Levico Terme |
| 12 Oct 2025 | XX rassegna di musica sacra | "XX ed. Rassegna di Musica Sacra", one post for both days | Pergine Valsugana |
| 8 Nov 2025 | Concerto corale internazionale | "Soiva Marraskuu" (Italia Cori has no city, Helsinki kept) | Helsinki |
| 11 Jul 2026 | AMERICA LATINA | wrong date 26 Aug 2025 in the old post | Palù del Fersina |
| 8 Aug 2026 | AMERICA LATINA | place "Caoria" (kept as venue) | Canal San Bovo |

Notes: "IXX" is how Italia Cori writes it (XIX is the correct Roman numeral). For the 3 two-day festivals, the other day keeps the old site's title, so the two days have slightly different titles.

## Other small things to fill in or confirm

- City missing for 3 old posts: *Inaugurazione* (15 Oct 2022, "nuova biblioteca viale Garibaldi"), *Garda Expo* (22 Oct 2022), *FOREST CAN'T* (5 Aug 2023, Bedelpian).
- *Concerto Atmosfere*: date set to **12 May 2019**, 21:00, Chiesa di Canale (your decision, 17 Dec 2026). The old data said 12 Mar 2019; the old post's date and poster say 12 May.
- *Mondi Corali* (20 Mar 2019) has time 11:00, which looks like a default value.
- Italia Cori lists two events twice (InCanto a Castello 25 Aug 2024, Festival Cori Polifonici Lavis 25 May 2025). Each is one row; the second id is kept in `italiacori_alt_ids`.
- *IN CORO ANCH'IO - corso* (Italia Cori, 1 Feb 2023) and the old post *workshop In Coro Anch'io* (1 Apr 2023) are kept as two separate events.
- *rassegna Che bel Cantar* (11 Sep 2021) had no "Concerti" category on the old site; it is treated as a concert.
- *Concerto Privato* and *Fiorinda 2025* were filed under year 2024 on the old site but happened in 2025. Years now come from the date, so this is fixed.
- `project_id` links concerts to projects by title (for example all "Rassegna di Musica Sacra" editions, "Oltre la Luna", "Luci e Ombre", "Musica a Corte"). 59 links. These are suggestions; check them in `concerts.csv` (column `project_wp_id`).
- For Italia Cori-only rows there is no venue or time: those are only on each event's detail page. A slow one-time read of the 99 detail pages would fill venue, time, notes and programme PDFs. **Not done yet, waiting for your OK.**
- Images are still in the old site's `wp-content/uploads` folder on Hostinger. `media.file_path` holds each path inside that folder (e.g. `2026/10/photo.jpg`). Copy the folder before WordPress is removed.

## What was dropped from the old database

| Dropped | Rows | Why |
|---|---|---|
| Revisions and auto-drafts | 767 | Old copies of the same posts. |
| Users and user meta | 25 + 642 | Old WordPress passwords cannot be reused; new accounts will be made. |
| Comments | 47 | Not needed. |
| WPForms entries | 12 + 58 fields | No forms on the new site; they also hold personal data. |
| Wordfence (security plugin) | ~49,000 | Logs and file lists, useless outside WordPress. |
| Yoast (SEO), LiteSpeed (cache), Action Scheduler | ~4,000 | Plugin data. |
| Divi layouts, theme templates, menus, ACF field setup, plugin settings (wp_options) | 85 + 855 | Belong to the old theme and plugins. |
| Post metadata | 11,813 | Only the cover image link was kept; the rest is Divi/Yoast settings. |
| Year categories as a table | 40 terms | The year is now taken from the date. The old project groups ("2010-2000", "2015-2011", ...) are kept in `projects.period_label`. |

### Kept aside, not imported (your decision)

- **13 old pages** (Home, il Coro, Direttore, Contatti, Privacy Policy, Area Riservata and login pages). The texts of *il Coro* and *Direttore* may be useful for the new About Us page.
- **Area Riservata files: now in the table `member_documents`** (your decision, 17 Dec 2026): 63 rows = 52 PDFs (statutes, regulations, meeting minutes, board roles, registrations, privacy form, 2 CVs), the 2012 regulations (.doc) and 10 mp4 recordings of the choir's songs. Members only, never public. The files themselves are still in the old `wp-content/uploads` folder (`file_path`); copy it before WordPress is removed. **Left out on purpose:** the scan of a person's identity card (personal data).
- **Deleted from the archive (your decision, 17 Dec 2026):** the 8 tutorial videos about the old site's admin (02-Home … 09-Usuarios, in Portuguese) and the loose video *Un bacio a mezzanotte*. They are not in the database and were never downloaded.
- **Home page news link kept:** the Google Drive video "Il dietro le quinte" is now a link in the footer of every page.
- **103 images not used by any post** (old page and layout images).
