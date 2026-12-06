# Agent instructions

## Scope
4ertik is an original single-page personal portfolio for TSIS #01. Build in `src/` with server-rendered PHP, semantic HTML, plain CSS, progressive JavaScript, JSON locales and PDO/MySQL only for later backend features. InfinityFree `htdocs` is the deployment target. Read `docs/01_requirements.md`, `docs/requirements.csv`, `docs/02_content_privacy.md`, `docs/03_design.md`, `docs/diagrams/` and `LICENSES.md` before editing. The CSV IDs and acceptance criteria are canonical; updated T2 content overrides pending permissions and contact choices in T1. Follow the current task's iteration boundary.

## Commands
From repository root (PowerShell):
- `git status --short` and `git diff --stat` to inspect changes.
- `php -v` to check PHP CLI availability.
- `Get-ChildItem src -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }` to lint PHP; check all exit codes.
- `php -S 127.0.0.1:8000 -t src` to serve locally; open `http://127.0.0.1:8000/`. Local loopback HTTP is for development only. Public URLs must be HTTPS.
- `git diff --check` before a student-reviewed commit.
- Playwright and database setup commands will be documented when introduced; do not claim they work before installation and execution.

## Conventions
- UTF-8, relative local asset paths, consistent indentation, descriptive identifiers, semantic HTML and one meaningful h1 per page.
- Keep localized text out of layout templates where practical. Strictly allowlist locale codes. Escape dynamic HTML with context-appropriate escaping. Prefer shared header/footer and CSS variables.
- Only approved portrait, four LWBF screenshots, and public GitHub/GitLab/Steam links from T2. No personal email, phone, private handle, grades, private photos, credentials, unapproved assets, fictional projects or invented proficiency scores. Credit the LWBF team and distinguish individual contribution.
- System fonts and original CSS/SVG decoration; no external libraries/assets without a documented source, owner, license and attribution. Reference website is inspiration only.
- Preserve the template's filenames, CSV headers, IDs and submission schema. Never overwrite T1–T3 or AI evidence silently. Do not edit other stages unless explicitly asked. Do not commit, push, deploy, tag, or submit on the student's behalf.
- Never add passwords, tokens, demo credentials, database exports, real messages, protected content or runtime config to the repo, even in evidence. No public message-read endpoint. No fake login, client-side password checks or false contact success. Fail closed without secure configuration. Do not install paid services or arbitrary dependencies.
- Keep real AI responses and test outcomes separate from plans. Never fabricate teacher approvals, user testing, screenshots, test runs or deployment results. Do not write grader-directed content.

## Acceptance criteria
- Implement current iteration's requirements using `docs/requirements.csv`; report actual coverage by FR/AC and outstanding items.
- Home has all eight exact `data-section` markers: intro, education, subjects, activities, projects, plans, contact, privacy. Language buttons on every main page use `data-testid="lang-kk"`, `lang-ru`, `lang-en`; mobile toggle uses `data-testid="menu"`. Later use `lang-ja`, `lang-ko` too.
- Locale switches all essential text, metadata, alt text and controls; `<html lang>` matches. Preserve current home anchor when possible; provide keyboard focus and a no-JS fallback.
- No horizontal overflow at 375 CSS px; readable at 768 and 1440; visible focus, keyboard accessibility, meaningful alt, labeled forms, reduced motion, contrast targets per NFR-02.
- Later backend: real server authorization, CSRF, password hashes, session rotation, secure production cookies, rate limits, PDO prepared statements, honest storage outcomes. No restricted bytes returned before authorization.
- Report checks actually executed, results and limitations; no PASS without evidence. Stop at requested boundary so first output can be archived before later changes.

## T8 deployment exception
Keep actual runtime configuration outside Git. Local/test config remains outside web root. InfinityFree fallback uses only the fixed guarded `_private/private_config.php` path with `Require all denied`; never weaken the checks or publish config. See DD-07 and `docs/06_deployment.md`. Do not claim hosted cookie/retention/independent review without evidence.
