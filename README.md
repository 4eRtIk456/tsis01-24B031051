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

## Scope
Original Japanese-inspired single-page portfolio with approved portrait, academic background, skills, activities, achievements, LWBF project, plans, professional links and privacy statement. Required languages: kk, ru, en; planned enhancements: ja, ko, light/dark theme, accessible project gallery and filters, motion effects, error recovery, secure demo authentication and contact message storage. See requirements and design for exact acceptance criteria. Use PHP, HTML, CSS, JavaScript and JSON; later use PDO/MySQL for server features. Public deployment target: InfinityFree, HTTPS.

## How to run
Development setup (once first PHP implementation is generated):
1. Install or locate PHP CLI and verify with `php -v`.
2. From the repository root run `php -S 127.0.0.1:8000 -t src`.
3. Open `http://127.0.0.1:8000/`. This is loopback-only development, not public hosting.
4. Stop with Ctrl+C. No database is required for the first public iteration. Later database instructions and tests will be documented when implemented. Do not enable backend features without secure configuration.

PowerShell PHP syntax check: `Get-ChildItem src -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }` (inspect all results). Run `git diff --check` before committing. Browser and deployment results will be recorded in `docs/04_testing.md`, `docs/tests.csv` and `docs/06_deployment.md` after execution.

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
Planning/design files are prepared; implementation, test results, teacher approvals and deployment are not asserted in this preparation README. Use the 25 acceptance criteria in `docs/requirements.csv` and the actual tests to determine completion. See `AGENTS.md` for technical conventions and checks. Update this README after implementation and deployment.

> This repository is public. Never commit passwords, tokens, test logins, private data or protected content. All public URLs and hosting platforms must use HTTPS. The allowed group values in submission.json are `Tue, 13 - 16`, `Tue, 16 - 19`, `Thu, 14 - 17`.
