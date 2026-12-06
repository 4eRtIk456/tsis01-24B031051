# TSIS #01 — T6: Comprehensive Testing, Security and Quality Assurance

## 1. Role and objective

Act as a senior QA engineer, software testing specialist, and application security engineer for the existing 4ertik Personal Portfolio project.

Your task is to complete T6 of the Software Engineering TSIS #01 assignment by creating, executing, and documenting a comprehensive acceptance and security testing suite.

The website is already implemented, and the student has approved its visual design. Do not redesign it, restart implementation, remove working features, or introduce unrelated functionality.

Work directly with the existing repository.

## 2. Project information

- Project: TSIS #01 — 4ertik Personal Portfolio
- Student: Alina Kim
- Student ID: 24B031051
- University: Kazakh-British Technical University
- Group: Tue, 13 - 16
- Development environment: Windows 11, VS Code, PowerShell
- Repository directory: D:\Download\tsis01-031051
- Technology stack: PHP, HTML5, CSS3, vanilla JavaScript, MySQL
- Localization: Kazakh, Russian, English, Japanese, Korean
- AI implementation platform: GitHub Copilot
- Planned hosting: InfinityFree
- Current testing framework: @playwright/test@1.65.2

Verify the actual installed versions and available tools before execution.

## 3. Mandatory repository inspection

Before making changes, inspect:

- AGENTS.md
- README.md
- LICENSES.md
- .gitignore
- submission.json
- docs/01_requirements.md
- docs/requirements.csv
- docs/02_content_privacy.md
- docs/03_design.md
- docs/04_testing.md
- docs/tests.csv
- docs/05_ai_review.md
- docs/diagrams/
- docs/evidence/
- ai/
- database/schema.sql
- config/config.example.php
- config/config.provision.example.php
- tools/dev-router.php
- tools/provision_demo_user.php
- tools/prune_rate_limits.php
- package.json
- package-lock.json
- tests/private_media_test.php
- All relevant files under src/

Inspect git status, existing modifications, and commit history.

Preserve existing student changes, evidence, requirements, and previously completed work.

Never overwrite the first usable AI-generated implementation archive.

## 4. Confirmed implementation state

The portfolio currently includes:

- Personal introduction and approved portrait.
- Education history.
- Academic subjects and technical skills.
- Individual technology chips.
- Activities and achievements.
- Four interest cards with original SVG illustrations.
- Little Witch in Big Forest team project.
- Four approved project screenshots.
- Project filtering and empty states.
- Project details dialog.
- Screenshot gallery.
- Nine student contribution areas.
- Future career plans.
- Approved public GitHub, GitLab, Steam, and project links.
- Privacy information.
- Five interface languages.
- Light and dark themes.
- Persistent language and theme preferences.
- Responsive desktop and mobile navigation.
- Context-preserving language switching.
- Reading progress indicator.
- Back-to-top navigation.
- Decorative sakura and atmospheric visual effects.
- Reduced-motion support.
- Locally hosted Manrope and Golos Text fonts.
- Consistent section eyebrow typography.
- Localized custom 404 page.
- Real PHP/MySQL authentication.
- Session-protected Secret Area.
- Protected demonstration media.
- Server-side contact form and MySQL message storage.
- CSRF protection.
- Request rate limiting.

Verify these features against the actual implementation.

Do not assume every feature works merely because its implementation exists.

## 5. Confirmed local database environment

The student has manually configured the local database.

Confirmed results:

- MySQL84 Windows service is running.
- PHP PDO and pdo_mysql are available.
- Database connection: OK.
- Actual database name: portfolio.
- Demo account count: 1.
- Demo item count: 3.
- Rate-limit key validation: OK.

Existing database tables:

- users
- demo_items
- contact_messages
- rate_limits

Private configuration is stored outside the repository, using the existing PORTFOLIO_CONFIG and PORTFOLIO_PROVISION_CONFIG environment variables.

Do not assume these environment variables are inherited by the current Copilot terminal process. Check whether they are available without printing their values or reading secret configuration contents into the AI transcript.

Never request real database passwords, demonstration passwords, rate-limit keys, password hashes, or session identifiers in the AI conversation.

Do not copy private configuration files into the repository.

Do not use the MySQL root account as the application's runtime database account.

## 6. Previously confirmed manual test results

The student successfully authenticated using a real provisioned demonstration account.

The Secret Area displayed three database-backed demonstration items:

- Future Experiments
- Developer Notes
- Behind the Scenes

The student also verified the contact form using synthetic data.

Observed database verification:

- Table: contact_messages
- Matching record count: 1
- Record ID: 1
- Name: awdw
- Reply email: test@example.com
- Message: This is a test message for TSIS #01. Contact form and MySQL integration testing.
- Database timestamp: 2026-12-06 00:22:33

Student-confirmed outcomes:

- Valid contact submission succeeded.
- The submitted message was actually stored in MySQL.
- Invalid email submission was prevented.
- Empty message submission was prevented.

Browser-side validation must not be treated as proof of server-side validation.

Logout, direct-access denial, session expiration, throttling, and successful protected-image delivery must be verified through actual evidence before being marked PASS.

Possible existing evidence:

- docs/evidence/testing/secret-area-before-fix.png
- docs/evidence/testing/secret-area-after-fix.png
- docs/evidence/testing/contact-database-test.md

Verify that these files exist before referencing them.

Preserve the distinction between student-confirmed manual observations, previous AI-reported results, and newly executed automated tests.

## 7. Previously discovered and fixed defects

### Defect A — Language switching lost the reading position

Previously, language switching reused a stale navigation anchor and returned the visitor to an earlier section.

The implementation was updated to preserve the actual visible section and within-section reading offset.

Regression testing must cover:

- Desktop language switching.
- Mobile language switching.
- Switching after navigating through an anchor.
- Switching after manually scrolling away from the original anchor.
- Opening the mobile navigation overlay without changing reading position.

### Defect B — Inconsistent typography

The hero eyebrow used different styling and included an unwanted decorative line.

The implementation now uses:

- Manrope for headings.
- Golos Text for body text.
- Locally hosted WOFF2 subsets.
- Shared eyebrow styling.
- No decorative line after the hero eyebrow.

Preserve this design.

### Defect C — Broken images in Secret Area

The original private page rendered an image element for every database item even when image_mime and image_data were empty.

This produced broken images because the protected media endpoint returned HTTP 404.

The defect was fixed by:

- Checking available media metadata.
- Validating supported image types and actual image bytes.
- Avoiding broken image elements for text-only records.
- Preserving authorization before media lookup.
- Returning appropriate responses for missing or corrupt media.
- Adding responsive demonstration cards.
- Adding localized notices explaining that database-provided text is not automatically translated.

An existing regression suite is available:

`php tests/private_media_test.php`

Previous execution reported six passing tests, including:

- Text-only rendering.
- Valid generated PNG handling.
- Missing and invalid media decisions.
- Unauthorized HTTP access returning 303.
- Authorization ordering.
- Five-locale content-language notice.

Rerun these tests and preserve their documentation.

The previous regression run did not verify successful authenticated media delivery through the actual MySQL database. Do not present fixture-based testing as a completed database integration test.

## 8. Requirements traceability

Use docs/requirements.csv as the canonical source of requirements.

The previous baseline contains:

- 18 functional requirements.
- 11 non-functional requirements.
- 18 user stories.
- 25 acceptance criteria.
- Three planned iterations.

Verify the actual counts and identifiers.

Create a complete requirements-to-tests traceability mapping.

Every canonical acceptance criterion must be linked to at least one appropriate test or documented verification procedure.

Do not invent requirements, change identifiers, remove difficult acceptance criteria, or weaken requirements to make tests pass.

Preserve the original requirements.csv unless a genuine change has been separately authorized by the student.

Distinguish:

- Planned test coverage.
- Executed test coverage.
- Passing acceptance criteria.
- Failed acceptance criteria.
- Partially verified acceptance criteria.
- Blocked or pending acceptance criteria.

Do not claim full acceptance merely because every AC has a test associated with it.

## 9. Playwright architecture

The Playwright package is already installed.

Inspect package.json and package-lock.json before adding dependencies.

Create a maintainable automated testing structure, preferably:

- playwright.config.js
- tests/content.spec.js
- tests/localization.spec.js
- tests/responsive.spec.js
- tests/navigation.spec.js
- tests/themes.spec.js
- tests/projects.spec.js
- tests/accessibility.spec.js
- tests/authentication.spec.js
- tests/contact.spec.js
- tests/security.spec.js
- tests/error-handling.spec.js
- tests/helpers/
- tests/private_media_test.php (preserve existing file)

Adapt this structure to the actual repository where appropriate.

Use semantic locators, accessible roles, stable data-testid values, and meaningful assertions.

Avoid brittle selectors, arbitrary fixed delays, unnecessary dependencies, duplicated test logic, and tests that only confirm implementation details without verifying expected behavior.

Configure Playwright for:

- Chromium.
- Firefox.
- WebKit, if installed and supported.
- Desktop and mobile viewport testing.
- Isolated browser contexts.
- Reproducible execution.
- Controlled worker counts for database and rate-limiting tests.
- Safe local PHP server lifecycle management.

Use the existing development router:

`php -S 127.0.0.1:8000 -t src tools/dev-router.php`

Check port availability. If necessary, use another loopback port.

Do not terminate unrelated running processes.

Ensure that the PHP server inherits the required environment configuration for database-backed tests.

Keep raw Playwright reports, traces, authentication states, and sensitive screenshots outside public Git evidence.

Add practical npm scripts for running:

- All browser tests.
- Public browser tests.
- Integration tests.
- Chromium-only tests.
- Existing PHP regression tests.
- Headed browser tests.
- The local Playwright report.

Choose consistent script names and document them.

## 10. Public content testing

Verify:

1. Homepage returns HTTP 200.
2. Meaningful localized document title.
3. UTF-8 and viewport metadata.
4. All eight required data-section markers exist exactly once:
   - intro
   - education
   - subjects
   - activities
   - projects
   - plans
   - contact
   - privacy
5. Required language test markers exist:
   - lang-kk
   - lang-ru
   - lang-en
6. Additional language markers exist:
   - lang-ja
   - lang-ko
7. Mobile navigation marker exists:
   - menu
8. Approved portrait loads.
9. Four approved LWBF screenshots load.
10. Images have meaningful alt attributes or appropriate decorative treatment.
11. Education and subjects match approved content.
12. Skills and technologies match approved content.
13. Activities and achievements match approved content.
14. The LWBF project story is accurate.
15. All nine approved contribution areas are displayed.
16. Team ownership and student contribution boundaries are respected.
17. Future plans are present.
18. Privacy information is present.
19. Approved public profile links are correct and use HTTPS.
20. Prohibited personal information is not exposed.
21. No broken local assets or unexpected browser console errors.

Do not invent personal achievements, skill levels, project features, or additional profile links.

## 11. Localization testing

Test all five locales:

- kk
- ru
- en
- ja
- ko

Verify:

- Correct document.documentElement.lang.
- Valid locale JSON.
- Identical translation-key sets.
- Non-empty required translations.
- Correct locale-specific document titles.
- Correct language button selected state.
- Preference persistence after reload.
- Language switching from each main route where supported.
- Actual reading-position preservation.
- Invalid locale fallback.
- Localized navigation.
- Localized login and logout messages.
- Localized contact validation feedback.
- Localized error pages.
- Localized Secret Area interface.

The current expected dictionary baseline is approximately 200 keys per locale after the Secret Area fix. Verify the actual count.

Verify Kazakh-specific characters.

Check that Japanese and Korean text displays through appropriate available font fallbacks.

Do not claim native-script fonts are installed if their availability was not verified.

Database-provided demonstration titles and descriptions are not automatically translated. Treat this as a documented limitation, not as evidence of missing interface localization.

## 12. Responsive design and navigation testing

Test viewport widths:

- 375px
- 768px
- 1440px
- 1920px

Verify:

- No horizontal page overflow.
- Readable text.
- Appropriate wrapping of navigation.
- Mobile menu opens and closes.
- Correct aria-expanded state.
- Menu interaction using keyboard where applicable.
- Navigation reaches the intended sections.
- Sticky navigation does not obscure section headings.
- Opening the mobile menu does not reflow the reading position.
- Language switching preserves the visible section.
- Skill chips wrap correctly.
- Contribution cards remain readable.
- Project gallery fits the viewport.
- Interest cards respond to smaller screens.
- Secret Area cards remain readable.
- Contact form remains usable.
- Back-to-top control works.
- Reading progress indicator updates.

Do not alter the approved visual design unless a reproducible functional or accessibility defect requires a minimal correction.

## 13. Theme and typography testing

Verify:

- Light theme.
- Dark theme.
- Theme switch operation.
- Theme preference persistence after reload.
- Correct theme-aware text and backgrounds.
- Locally hosted Manrope and Golos Text assets load.
- Font files return successful HTTP responses.
- No unexpected external font requests.
- Consistent section eyebrow computed styles.
- Hero eyebrow decorative line remains absent.
- Text remains readable at tested viewport widths.

Check representative foreground/background contrast ratios against applicable WCAG criteria.

Do not claim complete accessibility compliance based only on selected contrast calculations.

## 14. Project and gallery testing

Verify:

- All project filter.
- Games filter.
- Web filter.
- Appropriate empty-state message.
- Returning to All restores available projects.
- Project details dialog opens.
- Correct project details are displayed.
- Screenshot gallery opens.
- Gallery next and previous controls.
- Gallery image loading.
- Accessible dialog names.
- Escape closes dialogs.
- Keyboard interaction.
- Focus restoration after dismissal.
- Background interaction is appropriately managed while dialogs are open.
- Approved screenshot and team attribution information remains intact.

## 15. Accessibility testing

Verify appropriate accessibility requirements through automated and manual procedures:

- Semantic landmarks.
- Heading hierarchy.
- Accessible button and link names.
- Keyboard-only navigation.
- Visible focus indicators.
- Skip-to-content functionality.
- Form labels.
- Accessible validation feedback.
- Image alternative text.
- Accessible dialogs.
- Reduced-motion preferences.
- Representative WCAG contrast requirements.
- Language declaration.
- Controls do not rely solely on color.

If an automated accessibility audit tool is introduced, document the dependency and its limitations.

Do not claim an automated accessibility scanner proves complete WCAG compliance.

## 16. Authentication integration testing

Use only the authorized local development environment.

Do not perform security tests against external websites.

Test:

- Correct demonstration credentials allow authentication.
- Incorrect credentials are rejected.
- Empty credentials are rejected.
- Nonexistent users are rejected.
- Inactive users are rejected, if a disposable test user can be safely provisioned.
- Direct access to private.php without authentication is denied.
- Direct access to private-media.php without authentication is denied.
- Authorized users can view demonstration items.
- Text-only items do not render broken images.
- Valid protected images load after authentication.
- Missing protected images return an appropriate response.
- Invalid or mismatched media is rejected.
- Logout terminates authenticated access.
- Private content cannot be recovered through a new request after logout.
- Session identifiers are regenerated after successful login.
- Authentication state is stored server-side.
- Session expiration follows the actual implemented policy.
- Cookie security settings are appropriate.
- Login throttling follows the configured policy.
- Database unavailability causes graceful authentication failure.

Inspect the actual authentication implementation to determine expected responses and limits.

Do not assume unauthorized requests must return a particular status if the documented implementation uses a secure redirect.

Do not reduce authentication safeguards or shorten production session settings merely to make tests easier.

If full session expiration cannot be practically executed, use controlled tests of the expiration logic where possible and document the remaining integration limitation.

## 17. Secure test credentials and database isolation

Never include real passwords in source code, test code, command arguments, committed environment files, screenshots, traces, logs, or AI responses.

Positive authentication tests may obtain disposable credentials from environment variables supplied locally by the student.

For example:

- PORTFOLIO_TEST_USERNAME
- PORTFOLIO_TEST_PASSWORD

Use these only if they fit the actual implementation.

Provide a secure PowerShell procedure using Read-Host -AsSecureString or another appropriate non-echoing input mechanism.

Do not print environment variable contents.

Do not access external runtime configuration values directly in the AI transcript.

Prefer a separate disposable MySQL test database with its own restricted database account and external configuration.

If a dedicated database cannot be provisioned without additional student action:

- Run all independent public tests.
- Run non-destructive security tests.
- Run existing fixture-based regression tests.
- Provide an exact secure procedure for completing blocked integration tests.
- Do not invent successful results.

State-changing tests must use isolated disposable data.

Do not delete, modify, deactivate, or overwrite the student's existing demonstration account or three demonstration items.

Use identifiable synthetic fixtures for contact and media integration tests.

Clean up only the fixtures created by the tests, and only in an explicitly verified disposable environment.

Avoid parallel execution of tests that share authentication state, throttling records, or database fixtures.

## 18. Contact form testing

Verify:

- Valid synthetic message is accepted.
- A corresponding database record actually exists.
- Email format validation.
- Empty required fields.
- Empty or whitespace-only message.
- Excessive input length.
- Server-side validation when browser validation is bypassed.
- Missing CSRF token.
- Invalid CSRF token.
- Rate limiting.
- Any implemented spam-prevention mechanism.
- Appropriate handling of unsupported HTTP methods.
- Safe failure when the database is unavailable.
- Correct localized success and error feedback.
- No public access to stored contact submissions.
- No unintended email transmission.

Use only synthetic addresses such as test@example.com or unique reserved-domain test addresses.

Verify database persistence through controlled test fixtures and a restricted test database connection.

A visible success message is not sufficient evidence of database persistence.

Rejected submissions must not create unexpected database records.

Do not use real visitor messages for testing.

## 19. Security testing

Perform a bounded security assessment against the local application.

Verify:

### SQL injection prevention

- PDO prepared statements.
- Bound parameters.
- Invalid login inputs cannot bypass authentication.
- Synthetic contact inputs containing SQL-like characters are handled as data.
- No unintended database modifications occur.

### Cross-site scripting prevention

- Appropriate HTML escaping.
- Untrusted text is not interpreted as executable markup.
- Locale and query parameter handling is safe.
- Database-provided demonstration text is safely rendered.

### CSRF protection

- Protected POST actions require valid tokens.
- Missing or invalid tokens are rejected.
- Logout and authentication actions follow the implemented CSRF policy.

### Access control

- Restricted content is not included in public HTML.
- Private media requires authentication.
- Direct route access cannot bypass session checks.
- Unauthorized requests do not expose restricted data.
- Protected media bytes are not publicly accessible as static assets.

### Session security

- Session regeneration.
- Session termination.
- Appropriate cookie flags.
- Idle expiration policy.
- Appropriate cache-control behavior for restricted pages.

### Configuration security

- No runtime credentials are committed.
- Private configuration remains outside the repository and public web root.
- Example configuration files contain placeholders only.
- Provisioning scripts are not publicly accessible.
- Database schema contains no real accounts, passwords, or messages.
- Application database permissions are appropriate.

### Security headers

Inspect actual HTTP response headers, including relevant implemented policies for:

- Content-Security-Policy.
- X-Content-Type-Options.
- Referrer-Policy.
- Frame protection.
- Cache-Control.

Do not remove Content Security Policy to bypass browser test failures.

Do not claim production HTTPS, HSTS, or Secure-cookie behavior has been verified using a loopback HTTP development server.

Document hosting-dependent security checks for T8.

## 20. Error handling and recovery

Verify:

- Unknown URL returns actual HTTP 404.
- Localized custom 404 page is displayed.
- Return-to-home link works.
- Invalid locale parameters are handled safely.
- Unsupported request methods are handled appropriately.
- Missing protected media returns an appropriate response.
- Invalid media identifiers are handled safely.
- Database failures do not expose stack traces or credentials.
- Public portfolio remains usable when optional backend functionality is unavailable.

Do not introduce fake successful responses when a database operation has failed.

## 21. Performance and compatibility

Test actual compatibility with available Chromium, Firefox, and WebKit browser engines.

Record actual browser versions and viewport sizes when available.

Inspect:

- Image optimization.
- Local font asset sizes.
- Missing assets.
- Unnecessary requests.
- Lazy loading.
- Layout stability.
- Excessive animation overhead.
- Reduced-motion behavior.

The earlier requirement baseline includes a local mobile Lighthouse performance target of at least 80. Verify the actual requirement.

If Lighthouse is available, run a reproducible mobile audit and report the actual score.

If the score is below the requirement, record the failure or limitation.

If Lighthouse is unavailable, document the check as pending rather than inventing a score.

Do not describe browser emulation as physical-device testing.

## 22. Static and regression checks

Run the existing PHP regression suite:

`php tests/private_media_test.php`

Run PHP lint for all relevant PHP files under src/, tools/, and tests/.

Run JavaScript syntax validation for the application and newly created JavaScript files.

Run JSON parsing and locale-key consistency checks.

Verify:

- Five locale dictionaries remain valid.
- Required test markers remain present.
- Existing approved image assets remain unchanged unless explicitly authorized.
- Existing requirements and evidence remain intact.
- CSV files have the correct structure.
- New files contain no trailing whitespace or accidental encoding corruption.

Run:

`git -c core.whitespace=cr-at-eol diff --check`

Use the CRLF-aware check where appropriate for the existing Windows repository.

Do not globally disable Git safety settings to hide errors.

## 23. Defect management procedure

If a real defect is discovered:

1. Reproduce the defect.
2. Record its actual symptoms.
3. Identify the corresponding requirement and acceptance criterion.
4. Preserve the failing test or evidence.
5. Determine the root cause.
6. Apply the smallest appropriate fix.
7. Rerun the affected test.
8. Run relevant regression tests.
9. Document actual before-and-after results.
10. Report the changed files.

Do not rewrite assertions to make broken functionality appear correct.

Do not silently remove failed tests.

Do not redesign unrelated sections of the website.

For significant architectural changes or requirements conflicts, document the issue instead of making an unapproved major redesign.

## 24. Canonical testing documentation

Update docs/04_testing.md using the existing assignment template.

Include:

- Testing objectives.
- Testing environment.
- Actual PHP, MySQL, Node.js, and Playwright versions.
- Test strategy.
- Requirements traceability.
- Automated tests.
- Manual tests.
- Database integration tests.
- Security tests.
- Accessibility checks.
- Compatibility checks.
- Regression testing.
- Actual test execution results.
- Defect register.
- Before-and-after evidence.
- Remaining limitations.
- Independent human-testing procedure.
- Hosted testing still required.

Preserve genuine earlier results.

Update docs/tests.csv using its original ten-column structure:

test_id,ac_id,category,steps,expected,actual,result,date,evidence,fix

Requirements:

- Preserve original column names and order.
- Use stable unique test IDs.
- Use actual canonical AC identifiers.
- Associate every acceptance criterion with appropriate verification.
- Include at least the assignment-required minimum number of tests.
- Prefer complete meaningful coverage over an arbitrary test count.
- Record actual execution dates.
- Record specific expected and actual results.
- Reference genuine evidence files.
- Record actual defect fixes.

Use PASS or FAIL only for genuinely executed tests in the canonical CSV.

Maintain a separate pending-test and coverage register for blocked, unexecuted, or partially verified scenarios.

Do not fabricate PASS results for unavailable tests.

## 25. Evidence collection

Store sanitized testing evidence under:

docs/evidence/testing/

Recommended evidence:

- environment-check.md
- static-check-results.md
- playwright-summary.md
- requirements-coverage.md
- defect-register.md
- security-test-results.md
- database-integration-results.md
- manual-user-testing-checklist.md
- pending-tests.md

Adapt filenames to existing files and preserve previous evidence.

Evidence should contain meaningful observed results, not merely statements that tests passed.

Include relevant commands, actual result counts, sanitized failure descriptions, and evidence references.

Never include:

- Real passwords.
- Password hashes.
- Session cookies.
- Authentication tokens.
- Private configuration files.
- Rate-limit secrets.
- Actual contact submissions.
- Sensitive Playwright traces.
- Authentication storage-state files.
- Database exports.
- Unnecessary local personal paths.

Preserve the real Secret Area before-and-after evidence and the confirmed synthetic contact-form database record.

## 26. Independent manual user testing

The assignment requires genuine manual testing by another person.

Prepare a concise checklist that an independent student or friend can execute.

Include:

- Initial navigation and readability.
- Finding educational information.
- Language switching.
- Theme switching.
- Mobile navigation.
- Project details and gallery.
- Secret Area, if safe demonstration credentials are supplied privately.
- Contact form usability.
- Observed problems.
- Suggestions for improvement.
- Overall usability feedback.

Create a structured feedback form with blank fields for actual observations.

Do not impersonate an independent human tester.

Do not fabricate feedback, teacher approval, participant identity, dates, or signatures.

Leave this test pending until a real person completes it.

## 27. AI interaction evidence

Preserve all existing AI exchange files.

This testing interaction will later be documented as:

ai/exchange-07.md

Stage: testing

The previous Secret Area debugging interaction will be documented as exchange-06.

Do not overwrite earlier exchanges.

Do not fabricate the AI model name, historical prompts, previous commits, or missing response transcripts.

Provide a clear final response suitable for preserving as the genuine response for this interaction.

Do not conduct the final T7 agentic code review in this task.

## 28. Git and repository hygiene

Inspect the current working tree.

Update .gitignore where needed to exclude:

- node_modules/
- playwright-report/
- test-results/
- playwright/.auth/
- .env
- Private runtime configuration.
- Sensitive generated authentication states.
- Sensitive reports and database exports.

Preserve required public evidence and source files.

Update README.md to include:

- Actual local development instructions.
- Current implementation status.
- How to run the automated browser suite.
- How to run the PHP regression suite.
- Secure integration-test configuration.
- How to reproduce testing results.
- Known limitations.

The existing README previously described Iteration 2 as uncommitted. Check actual Git history and correct outdated statements only when supported by repository evidence.

Do not commit or push automatically.

Do not create the final v1.0 tag.

Do not modify submission.json with invented deployment URLs.

## 29. Final execution and reporting

Implement the test suite and execute all available safe tests.

Do not stop after writing a plan.

Report:

### Environment

- Actual installed tool versions.
- Available browser engines.
- Database integration availability.

### Execution summary

- Number of discovered tests.
- Number of executed tests.
- Passed tests.
- Failed tests.
- Blocked or skipped tests.
- Pending manual and hosted tests.
- Results by browser engine.
- PHP regression results.

Keep individual test counts separate from repeated browser executions.

### Requirements coverage

- Total canonical acceptance criteria.
- Criteria with mapped tests.
- Fully verified criteria.
- Partially verified criteria.
- Failed criteria.
- Pending criteria.
- Evidence supporting each status.

### Defects

- Newly discovered defects.
- Root causes.
- Fixes.
- Regression results.
- Unresolved issues.

### Deliverables

- Exact created files.
- Exact modified files.
- Updated testing documentation.
- Evidence directory.
- Reproduction commands.

### Remaining student actions

- Secure steps for any blocked database-backed tests.
- Independent human testing.
- Any required manual verification.
- Deployment-dependent checks.

## 30. Strict completion rules

- Never fabricate test results.
- Never mark an unavailable test PASS.
- Never treat a planned test as an executed test.
- Never silently weaken assertions.
- Never expose credentials.
- Never delete student data.
- Never redesign the approved portfolio.
- Never overwrite previous evidence.
- Never claim teacher approval.
- Never claim production deployment.
- Never automatically commit, push, or tag a release.
- Do not proceed to T7 or T8 yet.

Begin by inspecting the existing repository and environment, then implement and execute the comprehensive testing suite. Continue with all available independent checks even if database credentials or other optional prerequisites are unavailable.