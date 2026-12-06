# Design

**Project:** 4ertik — Personal Portfolio  
**Stage:** T3 design proposal, 2026-12-06 (UTC+5)  
**Inputs:** `01_requirements.md`, `requirements.csv`, updated `02_content_privacy.md`, `LICENSES.md` and course submission guide.  
**Status:** Design baseline for student review; CP-02 teacher approval not evidenced. No implementation, browser test or hosting capability has been verified by this design document.

## Sitemap and wireframes

The portfolio is a single scrolling public page plus separate login, protected demo and error routes. All eight required content markers appear on the public home page. Skills are part of subjects; achievements and hobbies are part of activities. The project gallery and details use a dialog, not another public page. The supplied LWBF project is the featured work; no fabricated projects or skills are added. The student confirmed the current story, nine contribution areas, portrait and four screenshots, and GitHub/GitLab/Steam links in T2. This supersedes the pending content status in the T1 baseline without changing its IDs or acceptance criteria.

| Source | Purpose |
| --- | --- |
| [sitemap.mmd](diagrams/sitemap.mmd) | Sitemap, sections, dialogs, external and protected routes |
| [wireframe-desktop.svg](diagrams/wireframe-desktop.svg) | Editable low-fidelity desktop page at 1440 CSS px |
| [wireframe-mobile.svg](diagrams/wireframe-mobile.svg) | Editable low-fidelity mobile page at 375 CSS px |
| [wireframe-auth.svg](diagrams/wireframe-auth.svg) | Login, protected content and localized 404 states |
| [use-case.puml](diagrams/use-case.puml) | Editable UML use-case diagram |
| [component.puml](diagrams/component.puml) | Editable UML component diagram |
| [login-sequence.puml](diagrams/login-sequence.puml) | Supplemental login/logout sequence diagram |

### Page content and navigation

| Region / anchor | Required marker | Intended UI | Requirements |
| --- | --- | --- | --- |
| Home `#intro` | `intro` | Portrait, name, nickname 4ertik, concise career introduction, primary project CTA | FR-01 |
| `#education` | `education` | KBTU and Gymnasium No. 111 timeline, third year and major | FR-02 |
| `#subjects` | `subjects` | Seven learning areas and categorized skill cards, no proficiency percentages | FR-03, FR-13 |
| `#projects` | `projects` | LWBF featured card, tags, All / Games / Web filters, full story, individual contributions, approved screenshot gallery and GitHub link | FR-05, FR-12, FR-13 |
| `#activities` | `activities` | Basketball, mathematics olympiad, music/guitar and gaming; team achievements clearly labeled | FR-04 |
| `#plans` | `plans` | Game development, full-stack learning and travel aspirations | FR-06 |
| `#contact` | `contact` | GitHub, GitLab, Steam, and genuine message form with localized feedback | FR-07, FR-18 |
| `#privacy` | `privacy` | Short data-use statement, preferences and retention; no private contacts | FR-07 |
| `/login.php` | n/a | Localized login, error/status, back-to-home | FR-16 |
| `/private.php` | n/a | Restricted demo-only content, logout POST, back-to-home | FR-16, FR-17 |
| unknown path → `/404.php` | n/a | Actual 404 HTTP status, localized recovery link | FR-15 |

The proposed Web filter intentionally shows a localized empty state because no web project has been confirmed. Do not invent another project to fill it. The creative gallery is the approved LWBF screenshot set. Use the confirmed title “Little Witch in Big Forest” and keep the menu screenshot intact despite its title variant.

## UML diagrams

The use-case diagram separates an anonymous visitor, a provisioned demo user and the portfolio owner. The demo user may access restricted demonstration items but cannot view contact messages. The owner reviews contact submissions through the hosting database administration interface, not a public admin dashboard. The component diagram separates browser interactions, PHP controllers, shared views and localization, security guards and database access. The supplemental sequence illustrates a valid/invalid login, protected direct requests and logout. Diagram sources are editable; syntax/rendering must be verified in the chosen Mermaid/PlantUML viewer before final report export.

## Architecture and page structure

### Selected architecture

A small server-rendered PHP application with semantic HTML, plain CSS and progressive JavaScript, using PDO/MySQL for authentication, restricted demo items and contact storage. No React build, Node production server, CDN dependency or framework is required. Node/Playwright may be installed locally as development-only tooling. This is selected to fit the course requirement to deploy through InfinityFree `htdocs`; exact PHP version, PDO/MySQL availability, HTTPS, private configuration path and custom error routing must be verified on the actual hosting account before release. The initial core iteration should work without a configured database; unavailable backend features return localized honest failure states, never false success or unguarded access.

Proposed source structure (design, not yet created):

```text
src/                         # public website files; deploy contents to htdocs
  index.php                  # public single-page portfolio
  login.php                  # GET form / POST credential verification
  logout.php                 # POST only; CSRF and session destruction
  private.php                # authorization guard before output
  private-media.php          # authorization guard before reading optional demo asset
  contact.php                # POST only; validation + private storage + redirect
  404.php                    # localized not-found response (HTTP 404)
  .htaccess                  # error routing / deny internal paths if supported
  includes/
    bootstrap.php            # locale, session, security headers, configuration
    auth.php                 # login, session checks, logout, rate limit
    csrf.php                 # token generation/validation
    db.php                   # PDO connection, parameterized operations
    i18n.php                 # allowlisted locale, translation helper
    config.example.php       # placeholder values only
    header.php               # shared navigation, locale and theme controls
    footer.php               # shared privacy/back-home controls
  locales/                   # public translation JSON, not secret data
    en.json kk.json ru.json ja.json ko.json
  assets/images/             # five approved T2 WebP images
  assets/icons/favicon.svg   # original simple mark
  css/style.css              # tokens, components, responsive/motion rules
  js/main.js                 # menu, theme, active nav, filters, dialogs, motion
```

Dev-only tests, database schema/installation instructions, backups and evidence remain outside `src/`; the schema has no accounts, credentials or real messages. Runtime config is created outside Git, preferably outside `htdocs` if the host permits it. If that is unavailable, use a PHP config with direct access denied and verify the denial on the actual host before enabling backend features. Do not copy a secret config into a public archive or commit. Guard internal includes and never serve SQL dumps or private uploads from public directories. If secure hosting configuration cannot be verified, keep backend features disabled and document the limitation.

### Navigation and UI behavior

- Shared header includes brand/home link, section navigation, language selector and theme toggle. Home has an accessible skip link; secondary pages offer explicit return to home. Sticky header must not obscure anchors or focused elements; use scroll-margin and visible focus.
- Each main page contains `data-testid="lang-kk"`, `data-testid="lang-ru"`, `data-testid="lang-en"`; optional selectors `lang-ja`, `lang-ko`. Visible labels KK/RU/EN/JP/KR; accessible names in the relevant language. Mobile menu uses `data-testid="menu"`, `aria-expanded`, and `aria-controls`; Escape closes and restores focus.
- `<section id="..." data-section="...">` for all eight required markers. Use one meaningful `h1`, semantic landmarks, UTF-8, viewport, descriptive localized title/description and image alt. Layout at 375 px must not overflow horizontally; stack columns, wrap long labels, use fluid images and avoid fixed-width cards. Support 768 and 1440 px too.
- Project dialog uses native `dialog` or accessible equivalent; restore opener focus on close, provide Escape and visible close button, keyboard-accessible previous/next controls, localized image descriptions and no auto-advance. If JS fails, core content and links remain readable; optional enhancements may be unavailable.
- Contact form has name optional (max 80 chars), reply email required (max 254 chars), message required (1–2000 chars); client hints and server validation. Provide a clear privacy note. Store only after a valid CSRF check and database insert; use POST/redirect/GET to reduce repeat submissions. Do not promise email delivery.

## Language switching

Use five JSON dictionaries with the same keys for page text, project story/contributions, navigation, form labels/errors, metadata, dialog, image alt and protected demo UI. PHP renders the selected dictionary on the server, so core content is visible without JavaScript. Locale selection: valid `?lang=` from the strict allowlist (`kk`, `ru`, `en`, `ja`, `ko`) → valid first-party language preference cookie → English. Reject unknown locale codes safely and never use unchecked input to build file paths. Set `<html lang>` from the validated code and use UTF-8. Language buttons submit to the current safe route; JS enhancement preserves the current section anchor on home during navigation. No unvalidated return URL. Persist language with a first-party preference cookie (Secure on HTTPS, SameSite=Lax, path `/`); theme with localStorage (catch storage failure). No analytics or tracking identifiers are added. Full localized metadata is generated server-side; use localized error message keys and no raw database exceptions. Test translation key parity, nonempty values, all five scripts and switching on all main pages. English is the proposed default, not a claim about the user's preferred language.

## Storage and security

| Data | Location | Access / lifecycle |
| --- | --- | --- |
| Portfolio text / approved images | Versioned public locales and assets | Public, approved T2 content only |
| Language and theme | First-party cookie / browser localStorage | Non-identifying preference values; resettable |
| Demo user | MySQL `users` (id, username, password_hash, active) | Pre-provisioned account only; `password_hash` / `password_verify`, no registration |
| Login state / CSRF | PHP session | Server-side state; Secure, HttpOnly, SameSite=Strict session cookie on HTTPS (final implementation and hosted observation; replaces the initial Lax proposal); rotate ID after successful login; expire idle session after proposed 30 minutes |
| Restricted content | MySQL `demo_items` (id, title/body or locale keys, optional image BLOB, MIME type) | Owner provisions a benign demo item outside Git; `private.php` and `private-media.php` authorize every request; allow only safe image types if used; no real personal details |
| Contact messages | MySQL `contact_messages` (id, optional name, reply_email, message, created_at) | Owner only through hosting database admin; demo account cannot access; proposed 30-day retention, manual owner deletion, no promise of automatic purge |
| Abuse counters | MySQL `rate_limits` (action, key_hash, window_start, attempts) | Server-side bounded attempts using a keyed digest of request address / action and account where relevant; no raw addresses in application table; short retention, cleanup and review |
| Credentials/config | Non-public runtime config and hosting control panel | Outside Git and screenshots; least privileges; no test credentials in report or repository |

Threat model: anonymous direct URL access, brute force, session fixation/theft, CSRF, SQL injection, stored/reflected XSS, form abuse, secret leakage and accidental personal-data disclosure. Enforce login throttling (proposed 5 failed attempts per account/client per 15 minutes, plus client-level limit), contact throttling (proposed 3 accepted messages per client per 10 minutes), CSRF for all state-changing POSTs, PDO parameter binding, context-specific output escaping, generic credential errors, no raw stack traces, and no public message-read endpoint. Implement secure logout (clear session data/cookie, destroy session); protected responses use Cache-Control: no-store, guard before body/output and deny unauthorized direct requests. Define safe status codes or redirects; do not include secrets in URLs or logs. Use a conservative security-header policy compatible with actual assets; test on host. Owner should back up schema/source separately from sensitive data; private database backups stored outside Git and protected/deleted according to retention. Document actual settings and deviations at T6/T8.

## Visual design and accessibility

Japanese-inspired editorial minimalism, with a calm lavender accent rather than neon. The portrait is an anchor of the hero; oversized headings, understated linework and asymmetry give a distinct personal identity. Game screenshots retain their original palette; the surrounding frame is neutral. Use local system font stacks with Latin/Cyrillic/CJK fallback; no unlicensed third-party font or icon library. A restrained original CSS motif and small localized Japanese-inspired decoration may be used; essential labels must match active locale. Use 8px spacing increments, responsive 24–96px side gutters, restrained border radius (12–20px), one primary CTA, readable paragraph widths, and a minimum target of 44px for key touch controls.

| Token | Dark | Light |
| --- | --- | --- |
| Background | `#121116` | `#FAF8FC` |
| Surface | `#201D27` | `#F0EBF6` |
| Text | `#F5F2FA` | `#211B2B` |
| Muted text | `#A8A3B2` | `#6D6578` |
| Primary | `#B8A4E3` | `#72549E` |
| Decorative accent | `#8976B2` | `#B7A5D6` |
| Primary button text | `#121116` | `#FFFFFF` |

Use dark as initial design default, allow manual override. Decorative accent is not a default body-text color. Verify WCAG contrast targets defined in NFR-02 for actual combinations, including focus and error states. The palette is proposed, not an accessibility test result.

Motion: CSS-based entry/hover transitions and optional scroll reveal, subtle typing/parallax or decorative petals; progressively enhance only when supported. Never hide essential content until JS loads. Honor `prefers-reduced-motion`, avoid continuous distracting motion, allow decorative effects to be disabled, no autoplay video/audio. Use lazy loading below fold, explicit image dimensions and optimized WebP. Progress bar/back-to-top should not cover form or footer. Performance target and cross-browser checks follow NFR-06/NFR-08.

## Design decisions and trade-offs

| ID | Decision | Alternatives / trade-off | Verification planned |
| --- | --- | --- | --- |
| DD-01 | Single-page public portfolio with separate protected routes | Multiple pages improve independent URLs but duplicate navigation/translation work; one page is simpler but longer and needs anchor/focus management. | AC-05, AC-09, AC-14, AC-18 |
| DD-02 | PHP server-rendered JSON dictionaries with shared views | JS-only translation is fast but can flash wrong content or leave metadata/errors untranslated; server rendering adds request latency and locale propagation work. | AC-08, AC-11, AC-12; key parity |
| DD-03 | Plain CSS and progressive JS | Frameworks speed scaffolding but increase dependencies/build complexity; vanilla requires writing accessible components manually. | AC-10, AC-14, AC-16, AC-17; NFR-06/07 |
| DD-04 | PHP sessions + PDO/MySQL, pre-provisioned demo | Client-side password checks are not access control; server solution needs DB/setup and abuse defenses, but supports real authorization. | AC-20–23; NFR-05/11 |
| DD-05 | Private message storage instead of a mail-delivery claim | mailto exposes an address and may require a mail client; SMTP adds secrets/provider constraints. Storage needs retention and owner review. | AC-24/25; privacy and abuse tests |
| DD-06 | Approved media only, optional decorative motion | More visual content might impress, but unapproved media or excessive animation creates copyright/privacy/performance risks. | AC-01/15/16/17; LICENSES.md; NFR-02/06 |

### Requirements coverage and planned checks

| Design area | FR / NFR | AC |
| --- | --- | --- |
| Content, privacy, education, projects | FR-01–07; NFR-04 | AC-01–07 |
| Shared localization and navigation | FR-08–11; NFR-01–03, NFR-08 | AC-08–12 |
| Gallery, filters and project details | FR-12–13; NFR-02/07 | AC-13–15 |
| Motion, progress, error recovery | FR-14–15; NFR-06/09/10 | AC-16–19 |
| Login, restricted resources | FR-16–17; NFR-05/11 | AC-20–23 |
| Contact processing | FR-18; NFR-04/05/09 | AC-24–25 |

Use Playwright locally and hosted browser/manual checks to execute acceptance tests; record actual outcomes in `tests.csv`. Extra security, compatibility and performance checks cover NFRs. A second person's manual test and real teacher checkpoints are still required. No results are recorded here.

## Reused components

The design uses the course template, student-approved portrait and LWBF screenshots documented in `LICENSES.md`. The reference site is inspiration only; no source or assets copied. Prefer original CSS/SVG motifs and system fonts. PHP, browser APIs and locally installed dev tooling are technical dependencies; if an external component, font or icon is actually bundled, record exact source, owner, version, license and attribution before release. Do not assume that screenshot permission licenses individual game assets for separate redistribution.

## Open decisions / implementation gates

- Student review of this design; record actual teacher feedback in `08_checkpoints.md`, not invented approvals.
- Confirm official English degree/school wording and review the five translations; verify approved profile and project links and any required asset attribution.
- Verify InfinityFree PHP/MySQL, HTTPS, secure configuration location, custom 404 routing and session behavior. If any server feature cannot be made secure, do not expose it; document limitations.
- Choose actual AI implementation tool (VS Code + GitHub Copilot recommended). Save the exact initial prompt and first usable output only when generated; do not present this design as implementation evidence.

## T8 architecture addendum — DD-07

The actual InfinityFree deployment retains local external configuration but uses a guarded `htdocs/_private/private_config.php` fallback because the tested outside-root upload attempts failed. The public repository carries only the denial rule; no real config. The PHP loader checks the expected `.htaccess`, canonical path and readability, and defines a loader guard. Direct harmless text/PHP probes returned 403 and PHP read the text probe internally; the student then verified login/contact on the host. The trade-off is that a web-server misconfiguration could expose secrets; this is not equivalent to external storage. Prefer outside-root storage when possible, disable backend if the deny rule cannot be verified, and record remaining production checks in T8.
