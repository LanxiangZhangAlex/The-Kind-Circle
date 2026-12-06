# The Kind Circle MTÜ

The bilingual WordPress website for **The Kind Circle MTÜ**, a nonprofit community organisation in Tallinn, Estonia.

**Website:** [thekindcircle.ee](https://thekindcircle.ee/) · [English](https://thekindcircle.ee/en/) · [Eesti](https://thekindcircle.ee/et/)

The site helps people find community activities, register for events, share discoveries and photographs, and get involved. Content editors maintain ordinary pages in the WordPress block editor; activity lists read from the relevant activity records.

## Features

- **English and Estonian:** linked pages, navigation and language switching using Polylang.
- **In-person activities:** Events Manager records, registration forms, availability, upcoming and past activity lists, and native image galleries with a lightbox.
- **Online activities:** a shared listing for City Surprise rounds and online projects, displayed below in-person activities on the homepage and beside them on the Activities page.
- **City Surprise:** image clues, area hints, photo tasks, Tallinn-time deadlines, check-in submissions and a selected participant. Public check-ins keep participant email addresses private.
- **The Sky, The City:** photo sharing with organiser review before publication, city details and a photo viewer. Published photos appear at the bottom of the detail page in a single-column feed.
- **My Pet Family:** an ongoing bilingual pet photo and story project, with private email, organiser approval, and the same public feed and guest interactions as Sky.
- **Guest interactions:** red-heart counts and nickname/comment discussions on each public City Surprise, Sky or Pet Family submission, with native WordPress comment moderation. No account or email is required for a discussion reply.
- **Editable site content:** contact details, social links, form copy, metadata, navigation, partner content and native page blocks.
- **Team page:** portraits, names, roles, languages, personal messages and LinkedIn links, edited as native WordPress blocks.
- **Enquiries and newsletter:** Contact Form 7, Flamingo and Newsletter integration. Native Cloudflare Turnstile protects CF7 forms; it is configured in WordPress and Cloudflare, not in this repository.
- **Responsive theme:** mobile navigation and layouts based on the organisation’s visual identity, with locally hosted fonts.

## Repository layout

```text
site-source/
  tkc-community/        Custom block theme and brand assets
  tkc-setup/            The Kind Circle Site Tools plugin
  build_content.py     Generator for the original bilingual page seed
scripts/
  package.py           Build installable theme and plugin ZIPs
  check_public_files.py Check tracked files for private-data mistakes
  README.md            Scope and limits of the checks
tests/
  online-interactions.php Synthetic boundary tests (no live-site connection)
docs/
  MAINTENANCE.md       Daily editing and maintenance
  DEPLOYMENT.md        Installation, updates, validation and rollback
.github/workflows/
  validate.yml         PHP syntax and public-file checks
```

The theme version is **1.1.3** and Site Tools is **1.9.1** at this source snapshot. The live site uses WordPress **7.1.5** (observed 2026-11-24); Site Tools declares PHP **7.4+**. These are recorded versions, not a recommendation to keep an unsupported runtime. Validate compatibility before upgrading WordPress, PHP or dependencies.

## Running the website

This is a WordPress theme and plugin project. It is not a standalone static site, and there is no `npm start` step.

1. Prepare a WordPress installation with HTTPS, a database and email delivery.
2. Install the dependencies: **Polylang**, **Events Manager**, **Contact Form 7**, **Flamingo** and **Newsletter** from their official sources.
3. Configure English and Estonian in Polylang and set the site timezone to **Europe/Tallinn**.
4. Run `python3 scripts/package.py` to create ZIP packages in `dist/`.
5. Install `dist/tkc-community.zip` as the theme and `dist/tkc-setup.zip` as a plugin.
6. Read [deployment instructions](docs/DEPLOYMENT.md) before using the one-time setup screens.

**This repository does not contain the live database or media uploads.** A clone alone will not reproduce current pages, event registrations, submissions, menus or operational configuration. `content.json` and `build_content.py` describe the original seed content; subsequent changes are held in WordPress. Do not rerun a content generator or initial setup against the production site to update an ordinary page.

## Maintenance

Start with [the maintenance guide](docs/MAINTENANCE.md), the [complete Chinese manual](docs/MAINTENANCE-ZH.md) or its [PDF edition](docs/The-Kind-Circle-Maintenance-ZH.pdf), updated 2026-11-24. Common editing locations:

| Content | WordPress location |
| --- | --- |
| General pages, partners and team | Pages, separately for EN and ET |
| In-person activities and galleries | Events |
| Registrations | Events → Bookings |
| City Surprise rounds and check-ins | City Surprise |
| Other online projects and photo moderation | Online projects |
| Shared details, social links and form wording | Website content |
| Header and footer navigation | Appearance → Menus |
| Newsletter subscribers and campaigns | Newsletter |

A Git push stores source changes on GitHub. **It does not deploy the website.** There is no automatic production deployment configured here.

## Validation

```sh
python3 scripts/check_public_files.py
python3 scripts/package.py
php tests/online-interactions.php
php tests/city-description.php
find site-source -name '*.php' -print0 | xargs -0 -n1 php -l
```

GitHub Actions runs PHP syntax checks, isolated guest-interaction boundary tests and the public-file check. These checks do not replace testing the rendered site, bookings, uploads, email delivery and access controls in a staging environment. Before deployment, back up the database, media and the previous theme/plugin packages. Verify both languages, desktop and mobile after deployment.

## Privacy and publication boundaries

Commit source code and deliberately public documentation only. Keep WordPress configuration, tokens, credentials, database/WXR exports, backups, attendee contact details, newsletter subscriber lists, private submissions and operational logs outside Git. `.gitignore` helps avoid accidental additions; it is not a secret scanner or a substitute for reviewing the staged diff.

Do not store WordPress or hosting passwords in a README, issue, commit, workflow file or example configuration.

## Assets and licensing

Brand artwork, the logo, event photographs and other media belong to their respective rights holders. Public availability of this repository does not grant permission to reuse those assets. The bundled Montserrat and Open Sans font license files are retained beside the fonts.

No additional blanket license is applied to this project. WordPress and third-party plugins retain their own licenses and are not redistributed here, apart from the small Events Manager form template override shipped with the theme. Review applicable upstream terms before redistribution or reuse.

## Latest operational changes (2026-11-24)

The bilingual team pages now contain six people in two columns per row. The Partner pages include the University of Tartu Korean Culture Club (KCC). These are native WordPress content changes and are not exported by the original seed generator.

Cloudflare Turnstile is active through Contact Form 7 → Integration. All 12 enquiry forms were resaved and the 19-form list shows zero configuration errors. EN/ET Contact pages produced valid browser challenge responses. Actual notification/autoresponder delivery was not tested in this change. No keys or production exports are included here. Git push does not deploy WordPress.

## Mail incident mitigation (2026-12-06)

Site Tools 1.9.1 adds a durable, initially paused wp_mail queue with a global 60-second handoff interval, private attachment persistence and operator status page. Zone's provider-side sending restriction must be lifted separately before delivery resumes. See [maintenance](docs/MAINTENANCE.md#mail-queue-and-hosting-block-2026-12-06). Queue boundary tests run in GitHub Actions alongside the existing regressions. Real post-unblock mailbox delivery remains pending.
