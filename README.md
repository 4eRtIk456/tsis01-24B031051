# TSIS #01 | 4ertik — Personal Portfolio

## Student
- Alina Kim
- Kazakh-British Technical University (KBTU)
- Group: Tue, 13 - 16 (verify against course roster)

## Links
- Repository: https://github.com/4eRtIk456/tsis01-24B031051 (intended repository; verify)
- Public website: not yet recorded
- AI implementation workflow: VS Code + GitHub Copilot (planned; confirm actual tool in AI record)
- Featured team project: https://github.com/4eRtIk456/LWBF

## Scope and implementation status
This repository contains the Iteration 1 baseline plus an uncommitted Iteration 2 implementation candidate. The public portfolio is server-rendered PHP with semantic HTML, plain CSS, progressive JavaScript and five JSON locales (`kk`, `ru`, `en`, `ja`, `ko`). It uses the approved portrait and four LWBF screenshots, the student-confirmed Phoebe/Ivy story and contribution areas, and only the approved GitHub, GitLab, Steam and LWBF links.

The candidate includes theme preferences, project filters/details/gallery, localized login/private/logout/error routes and a PDO/MySQL contact handler. Authentication and message storage are real server-side features only when a private runtime configuration and database are available; the repository contains no seeded account, credentials or message. No MySQL-backed positive test, formal acceptance suite, teacher approval, hosted deployment or HTTPS behavior is claimed here. `docs/requirements.csv` remains the canonical requirement source; record tests only after actually running them. See the iteration prompt in `docs/evidence/iteration-02-prompt.md`.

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

1. Create an empty local MySQL database named `4ertik_portfolio` with `utf8mb4`, then import `database/schema.sql` into that selected database (for example, in MySQL Workbench or with `mysql -u root -p 4ertik_portfolio < database\schema.sql` from `cmd.exe`).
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
4. Configure `PORTFOLIO_CONFIG` only through a hosting-supported mechanism that points outside the web root. The config must contain the least-privileged app DB credentials and a unique rate-limit key. If the host cannot provide a private config path/environment mechanism, **do not put secrets under `htdocs/` or enable login/contact storage**; leave backend routes safely unavailable until hosting is verified.
5. If the host disallows external DB connections, do not expose credentials to a local provisioning script. Generate a password hash locally with PHP, enter it directly in the host's private database administration interface, and never save the chosen password, hash or demo credentials in Git, screenshots or evidence. For example, use the same `Read-Host -AsSecureString` pattern above and pipe the temporary plaintext value to `php -r '$password = rtrim(stream_get_contents(STDIN), "\r\n"); echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;'`; enter that one-time hash and a chosen username with the database administration tool's insert interface. Clear the output/clipboard afterward. Provision only harmless demo content.
6. Confirm the deployed site's HTTPS cookie behavior, actual 404 status, direct-URL authorization, contact storage/error paths and private-media denial on the real host before describing deployment as complete. No hosted check is claimed by this README.

The backend has no registration or public message-read endpoint. No email is sent. Contact messages are stored only after a successful insert; manual 30-day deletion is an owner intention, not an automatic retention control. If configuration/database access fails, backend actions return localized errors and the public portfolio remains available.

## Initial local checks

Run PHP syntax checks with `Get-ChildItem src -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`, JavaScript syntax with `node --check src\js\main.js` if Node is installed, and `git diff --check`. Validate every locale JSON file and key parity before treating the candidate as ready. Record only commands actually run and observed results in project evidence; no results should be fabricated or entered in `docs/tests.csv`.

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
The Iteration 2 candidate is implemented but is not a claim that all 25 acceptance criteria have been fully verified. Source, locale, accessibility interaction, and local HTTP checks have been run during implementation; MySQL-backed positive authentication/contact flows, cross-browser testing, hosted HTTPS behavior, and deployment remain unverified. No teacher approval or independent user testing is claimed. Use the canonical criteria in `docs/requirements.csv` and record only actually executed checks in project evidence. See `AGENTS.md` for technical conventions.

> This repository is public. Never commit passwords, tokens, test logins, private data, runtime configuration or protected content. All public URLs and hosting platforms must use HTTPS. The allowed group values in submission.json are `Tue, 13 - 16`, `Tue, 16 - 19`, `Thu, 14 - 17`.
