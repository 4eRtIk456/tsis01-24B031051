# TSIS #01 | 4ertik — Personal Portfolio

## Student
- Alina Kim
- Kazakh-British Technical University (KBTU)
- Group: Tue, 13 - 16

## Links
- Repository: https://github.com/4eRtIk456/tsis01-24B031051
- Public website: https://4ertik-portfolio.42web.io/
- AI implementation workflow: VS Code + GitHub Copilot
- Featured team project: https://github.com/4eRtIk456/LWBF

## Scope and implementation status
This repository preserves the Iteration 1 baseline and contains the implemented Iteration 2 portfolio. The implementation is represented in Git history; T6 QA and T7 review evidence are retained; T8 publication is documented below. The public portfolio is server-rendered PHP with semantic HTML, plain CSS, progressive JavaScript and five JSON locales (`kk`, `ru`, `en`, `ja`, `ko`). It uses the approved portrait and four LWBF screenshots, the student-confirmed Phoebe/Ivy story and contribution areas, and only the approved GitHub, GitLab, Steam and LWBF links.

The implementation includes theme preferences, project filters/details/gallery, localized login/private/logout/error routes and a PDO/MySQL contact handler. Authentication and message storage are real server-side features only when a private runtime configuration and database are available; the repository contains no seeded account, credentials or message. `docs/requirements.csv` remains the canonical requirement source. The final public browser regression passed 128 tests with zero failures/skips/flakes across Chromium desktop/mobile emulation, Firefox and WebKit. The corrected isolated MySQL suite passed in `portfolio_test`: 3 passed (8.1 seconds), covering authentication/session rotation/protected media/logout, contact persistence/fixture cleanup and login throttling. A local Lighthouse mobile-emulation audit scored Performance 85 and Accessibility/Best Practices/SEO 100. The original failed rate-limit run remains preserved. The student deployed to InfinityFree on 2026-12-06 and observed hosted login, three demo cards, contact persistence and rate limiting. The student also confirmed Sign out and hosted Secure/HttpOnly cookie flags (session SameSite=Strict, language SameSite=Lax). Independent human testing, redirect/raw headers and full hosted verification remain pending. The current T6/T7 records are in `docs/04_testing.md`, `docs/05_ai_review.md` and `docs/evidence/testing/`; no teacher approval is claimed.

The security policy blocks inline scripts. It permits inline style attributes because progressive JavaScript updates CSS custom properties for the reading-progress and parallax effects; no third-party script or style assets are loaded.

## Run locally on Windows

The public portfolio runs without MySQL. The login and contact endpoints fail safely until configured; they do not simulate success.

1. Install PHP CLI and verify `php -v`. For database features, also enable/check `pdo_mysql` with `php -m | Select-String pdo_mysql`.
2. From the repository root, start the PHP development server with its local-only 404 router:

   ```powershell
   php -S 127.0.0.1:8000 -t src tools/dev-router.php
   ```

3. Open `http://127.0.0.1:8000/`. Stop the server with Ctrl+C. This loopback HTTP address is for local development only. When using the optional database config below, start/restart the server in the same PowerShell window after setting `PORTFOLIO_CONFIG`.

### Optional local MySQL setup

Do not install or enable a database service unless you choose to. Use a disposable local database for testing; never put runtime configuration, demo credentials, real messages or database exports in the repository.

1. Create an empty local MySQL database named `portfolio` (or use the database name in your external DSN) with `utf8mb4`, then import `database/schema.sql` into that selected database (for example, in MySQL Workbench or with `mysql -u root -p portfolio < database\schema.sql` from `cmd.exe`).
2. Create a private config outside the repository and outside `src/`. In PowerShell:

   ```powershell
   $privateDir = Join-Path $env:LOCALAPPDATA '4ertik'
   New-Item -ItemType Directory -Force $privateDir | Out-Null
   Copy-Item .\config\config.example.php (Join-Path $privateDir 'config.php')
   notepad (Join-Path $privateDir 'config.php')
   $env:PORTFOLIO_CONFIG = Join-Path $privateDir 'config.php'
   ```

   Edit only that external copy with the database credentials and a fresh `rate_limit_key` of at least 32 random bytes encoded as hex. Do not use the placeholders as credentials. The application rejects runtime config files inside the public `src/` tree.
3. To create a demo account, create a second external PHP config based on `config/config.provision.example.php`, set `$env:PORTFOLIO_PROVISION_CONFIG` to it, and choose a username/password locally:

   ```powershell
   Copy-Item .\config\config.provision.example.php (Join-Path $privateDir 'provision.php')
   notepad (Join-Path $privateDir 'provision.php')
   $env:PORTFOLIO_PROVISION_CONFIG = Join-Path $privateDir 'provision.php'
   ```

   Choose a username of 1–80 ASCII letters, digits, dots, underscores or hyphens. The provisioning DB user should have only the privileges it needs to insert a user. The script accepts the password on standard input, enforces at least 14 bytes and does not create a default user. This PowerShell example prompts without echoing the password and does not place it in shell history or an argument:

   ```powershell
   $demoUsername = Read-Host 'Choose a demo username'
   $secret = Read-Host 'Choose a demo password (14+ characters)' -AsSecureString
   $pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secret)
   try {
       $plain = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer)
       $plain | php .\tools\provision_demo_user.php $demoUsername
   } finally {
       [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer)
       $secret.Dispose()
       $plain = $null
   }
   ```

   Keep both configs and the password outside Git and evidence. Provision only benign demonstration content; the demo user cannot view contact submissions. The owner reviews messages through private database administration and should manually remove them after the stated 30-day target. Run `php .\tools\prune_rate_limits.php` periodically with `PORTFOLIO_PROVISION_CONFIG` set to remove expired throttling rows.

### InfinityFree deployment notes

1. Verify the hosting account's supported PHP version, PDO/MySQL driver, HTTPS behavior, database name/user, custom 404 behavior and a secure runtime-config location before enabling server features.
2. Upload the contents of `src/` to `htdocs/` over the hosting account's supported secure file-transfer method. Keep `database/`, `tools/`, `config/` and repository-only files out of `htdocs/`.
3. Create the database/user in the hosting control panel, select that database in its database administration tool, then import `database/schema.sql`. Adjust the DSN in an external runtime config to the host-provided database name and hostname.
4. Prefer external `PORTFOLIO_CONFIG`. For this InfinityFree deployment, the tested fallback is `htdocs/_private/private_config.php`, with `Require all denied` in `.htaccess` and a PHP loader guard. Never commit the real config. Verify denial with harmless files on HTTP/HTTPS before use; if protection fails, disable backend features. See `docs/06_deployment.md` for trade-offs and actual evidence.
5. If the host disallows external DB connections, do not expose credentials to a local provisioning script. Generate a password hash locally with PHP, enter it directly in the host's private database administration interface, and never save the chosen password, hash or demo credentials in Git, screenshots or evidence. For example, use the same `Read-Host -AsSecureString` pattern above and pipe the temporary plaintext value to `php -r '$password = rtrim(stream_get_contents(STDIN), "\r\n"); echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;'`; enter that one-time hash and a chosen username with the database administration tool's insert interface. Clear the output/clipboard afterward. Provision only harmless demo content.
6. Hosted cookie attributes, login/logout and contact persistence were student-verified. On redeployment, recheck them, actual 404 status, direct-URL authorization, contact error paths, HTTP-to-HTTPS redirect and private-media denial on the real host.

The backend has no registration or public message-read endpoint. No email is sent. Contact messages are stored only after a successful insert; manual 30-day deletion is an owner intention, not an automatic retention control. If configuration/database access fails, backend actions return localized errors and the public portfolio remains available.

## Automated testing

Install the locked development dependencies with `npm ci` when needed. From the repository root, run:

```powershell
npm test                    # Chromium, Firefox, WebKit and 375px Chromium emulation
npm run test:public         # public, non-mutating browser checks only
npm run test:chromium       # Chromium desktop and mobile emulation
npm run test:php            # private-media and session-expiry PHP regressions
npm run test:static         # locales, canonical IDs, markers, assets and CSV shape
npm run test:browser-info   # launch installed engines and report their versions
npm run test:integration:rate-limit # guarded rate-limit test only
npm run test:integration    # all three guarded MySQL tests, sequentially
npm run test:report         # open the last local Playwright report
```

The browser suite starts PHP's development server on `127.0.0.1:8173` with backend configuration explicitly disabled. It does not use or connect to a configured student database. If that port is occupied, stop only a process you started yourself or set `PLAYWRIGHT_BASE_URL` to another free loopback port.

Database-backed tests are opt-in. They refuse to proceed unless `PORTFOLIO_TEST_CONFIG` points outside both `src/` and the repository, the connected database name is exactly `portfolio_test`, the database user is not MySQL `root`, the required schema exists, and the test database has no pre-existing rate-limit rows. Provide only a disposable test account via `PORTFOLIO_TEST_USERNAME` and `PORTFOLIO_TEST_PASSWORD`; never use production or the student's existing database/account. The integration suite inserts uniquely tagged synthetic items and messages, cleans only the test-owned rate-limit identities it uses, and verifies its fixtures and rate-limit rows are removed. Use a separate least-privilege app account and provisioning account, and do not run other clients against `portfolio_test` concurrently.

On Windows, keep configuration files outside the repository and web root (for example under `%LOCALAPPDATA%\4ertik-tests`). Copy the example config files there and point their DSNs only to the disposable test database. Use `tools/provision_demo_user.php` with a separate test-only provisioning config. To supply the login at runtime without putting the password in shell history or arguments:

```powershell
$env:PORTFOLIO_TEST_CONFIG = Join-Path $env:LOCALAPPDATA '4ertik-tests\app-test.php'
$env:PORTFOLIO_TEST_USERNAME = Read-Host 'Disposable test username'
$secure = Read-Host 'Disposable test password' -AsSecureString
$pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
try {
    $env:PORTFOLIO_TEST_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer)
    npm run test:integration:rate-limit
    if ($LASTEXITCODE -ne 0) { throw 'The isolated rate-limit test failed or was blocked.' }
    npm run test:integration
} finally {
    Remove-Item Env:PORTFOLIO_TEST_PASSWORD -ErrorAction SilentlyContinue
    Remove-Item Env:PORTFOLIO_TEST_USERNAME -ErrorAction SilentlyContinue
    Remove-Item Env:PORTFOLIO_TEST_CONFIG -ErrorAction SilentlyContinue
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer)
    $secure.Dispose()
}
```

If the test-only variables are absent, either integration command reports a skip and does not connect to MySQL. The rate-limit command runs that scenario by itself after the guarded preflight verifies `portfolio_test`; the full integration command then runs all three scenarios sequentially. Do not copy any existing local runtime config or use the known student database. Test output, browser reports and potential authentication state are ignored by Git; do not add them to public evidence.

## Repository map
- `src/`: deployable website files and approved public assets
- `docs/01_requirements.md`, `docs/requirements.csv`: T1 baseline and stable IDs
- `docs/02_content_privacy.md`, `LICENSES.md`: T2 content and permissions
- `docs/03_design.md`, `docs/diagrams/`: T3 design, UML and wireframes
- `docs/04_testing.md`, `docs/tests.csv`, `docs/05_ai_review.md`: quality evidence
- `docs/06_deployment.md`, `docs/07_reflection.md`, `docs/08_checkpoints.md`: release and supervision records
- `docs/evidence/`: genuine prompts, first usable output and screenshots
- `ai/`: actual AI exchanges
- `submission/`: five final submission deliverables
- `submission.json`: required release metadata; fill from actual release before tagging `v1.0`

## Status and acceptance
The deployed release candidate is implemented but is not a claim that all 25 acceptance criteria have been fully verified. Source, locale, accessibility interaction, and local HTTP checks have been run during implementation; Positive MySQL and cross-browser flows passed locally, and hosted login/contact persistence were student-verified. Hosted cookie flags passed; redirect behavior, raw production headers, full hosted route/device matrix, remaining failure paths and independent feedback are not fully verified. No teacher approval or independent user testing is claimed. Use the canonical criteria in `docs/requirements.csv` and record only actually executed checks in project evidence. See `AGENTS.md` for technical conventions.

> This repository is public. Never commit passwords, tokens, test logins, private data, runtime configuration or protected content. All public URLs and hosting platforms must use HTTPS. The allowed group values in submission.json are `Tue, 13 - 16`, `Tue, 16 - 19`, `Thu, 14 - 17`.
