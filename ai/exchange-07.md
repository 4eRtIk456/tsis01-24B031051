---
id: 7
date: 2026-12-06
tool: GitHub Copilot
model: "Copilot Fusion/Standard"
stage: testing
---

> Compiled from the student's supplied transcript and actual observations. Verify the date and model in the original session. No missing tool output has been invented. Local session identifiers may be redacted. The exact prompt must match the sent message.

## Prompt summary

Create and run a traceable public browser, PHP regression, static, and safely gated integration test suite for T6.

## Exact prompt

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

## Complete response

The following is the complete available student-supplied response transcript; omitted tool outputs were not available in the export. It includes commands and unsuccessful attempts, not just the final summary.

````text
Read , lines 1 to 140
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    1,
    140
  ]
}

Read , lines 850 to 967
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    850,
    967
  ]
}

Read , lines 120 to 300
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    120,
    300
  ]
}

Read , lines 300 to 500
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    300,
    500
  ]
}

Read , lines 500 to 700
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    500,
    700
  ]
}

Read , lines 700 to 855
Completed with input: {
  "path": "C:\Users\[LOCAL_USER]\\AppData\\Roaming\\Code\\agentSessionData\\[REDACTED_SESSION]\\attachments\\[REDACTED_ATTACHMENT]\\Pasted text #1.txt",
  "view_range": [
    700,
    855
  ]
}

I’ll turn the pasted T6 brief into an executable, evidence-backed testing pass. I’ll first inventory the current repository and available PHP/Node/browser/database tools, while preserving all existing evidence and avoiding database credentials or mutations.

Plan QA execution
Completed with input: {
  "description": "Plan QA execution",
  "query": "INSERT INTO todos (id,title,description,status) VALUES ('inspect-testing-environment','Inspecting the QA environment','Inspect repository state, test tooling, browser engines, database-variable presence, requirements and existing evidence without exposing secrets or mutating database records.','in_progress'),('building-test-suite','Building the QA test suite','Add the smallest maintainable static, browser and safe integration tests for canonical acceptance criteria; preserve the existing media regression test.','pending'),('executing-test-suite','Executing available checks','Run PHP, locale, static, browser and safe HTTP checks; skip or block anything requiring unsafe database writes or unavailable engines.','pending'),('documenting-qa-evidence','Documenting QA evidence','Update docs/04_testing.md and tests.csv, add honest coverage/pending registers, manual checklist and sanitized evidence; do not fabricate prior evidence.','pending')"
}

Ran terminal command: git status --short; git --no-pager log -10 --oneline --decorate; git --no-pager diff --stat; Write-Output '--- root ---'; Get-ChildItem -Force | Select-Object Name,Mode; Write-Output '--- existing test/evidence names ---'; Get-ChildItem tests -Force -ErrorAction SilentlyContinue | Select-Object Name,Mode; Get-ChildItem docs\evidence -Recurse -File -ErrorAction SilentlyContinue | Select-Object FullName,Length

Ran terminal command: Write-Output ('Node: ' + (& node --version)); Write-Output ('npm: ' + (& npm --version)); Write-Output ('PHP: ' + (& php -v | Select-Object -First 1)); $mods = & php -m; Write-Output ('pdo_mysql available: ' + [bool]($mods -contains 'pdo_mysql')); Write-Output ('PORTFOLIO_CONFIG set: ' + (-not [string]::IsNullOrWhiteSpace($env:PORTFOLIO_CONFIG))); Write-Output ('PORTFOLIO_PROVISION_CONFIG set: ' + (-not [string]::IsNullOrWhiteSpace($env:PORTFOLIO_PROVISION_CONFIG))); Write-Output ('PORTFOLIO_TEST_CONFIG set: ' + (-not [string]::IsNullOrWhiteSpace($env:PORTFOLIO_TEST_CONFIG))); Get-Service -Name MySQL84 -ErrorAction SilentlyContinue | Select-Object Name,Status

Ran terminal command: Write-Output '--- Playwright package ---'; node -e "try { const p=require('@playwright/test/package.json'); console.log(p.version) } catch { console.log('not resolvable in current node environment') }"; Write-Output '--- package scripts/dependencies ---'; Get-Content package.json -Raw; Write-Output '--- browsers cache ---'; if (Test-Path "$env:LOCALAPPDATA\ms-playwright") { Get-ChildItem "$env:LOCALAPPDATA\ms-playwright" -Directory | Select-Object Name } else { Write-Output 'No local Playwright browser cache directory' }; Write-Output '--- npm root ---'; npm root

Find files matching `docs/evidence/testing/**`

Find files matching `ai/*`

Find files matching `config/*`

Find files matching `tools/*`

Find files matching `src/**/*.{php,js,json,css,svg,webp}`

Ran terminal command: Write-Output '--- package Playwright details ---'; npm ls @playwright/test --depth=0; Write-Output '--- browser executable versions ---'; node -e "const {chromium,firefox,webkit}=require('@playwright/test'); for(const [name,b] of Object.entries({chromium,firefox,webkit})) console.log(name, b.executablePath())"; Write-Output '--- test evidence existence ---'; $files=@('docs\evidence\testing\secret-area-before-fix.png','docs\evidence\testing\secret-area-after-fix.png','docs\evidence\testing\contact-database-test.md'); foreach($file in $files){Write-Output ($file + ': ' + (Test-Path $file))}; Write-Output '--- existing untracked evidence files ---'; Get-ChildItem docs\evidence -Recurse -File -ErrorAction SilentlyContinue | Select-Object Name,Length

Read , lines 1 to 200
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\README.md",
  "view_range": [
    1,
    200
  ]
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\tests.csv"
}

Read , lines 1 to 60
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\package-lock.json",
  "view_range": [
    1,
    60
  ]
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\config\\config.example.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\config\\config.provision.example.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\.gitignore"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\submission.json"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\contact.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\login.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\404.php"
}

Read , lines 1 to 150
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\header.php",
  "view_range": [
    1,
    150
  ]
}

Search for `data-project-filter|data-project-dialog|data-gallery|data-scroll-progress|dat...`

Ran terminal command: $ports = Get-NetTCPConnection -State Listen -ErrorAction SilentlyContinue | Where-Object { $_.LocalPort -in @(8000,8011,8173) } | Select-Object LocalAddress,LocalPort,OwningProcess; if ($ports) { $ports | Format-Table -AutoSize } else { Write-Output 'Ports 8000, 8011 and 8173 are free' }; Get-Content docs\05_ai_review.md -TotalCount 160; Write-Output '--- AI exchange names ---'; Get-ChildItem ai -File | Select-Object Name,Length; Write-Output '--- testing evidence names ---'; Get-ChildItem docs\evidence\testing -File | Select-Object Name,Length

Read , lines 1 to 145
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\index.php",
  "view_range": [
    1,
    145
  ]
}

Read , lines 135 to 220
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\index.php",
  "view_range": [
    135,
    220
  ]
}

Read , lines 220 to 375
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\index.php",
  "view_range": [
    220,
    375
  ]
}

Read , lines 1 to 110
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\locales\\en.json",
  "view_range": [
    1,
    110
  ]
}

Read , lines 150 to 460
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\js\\main.js",
  "view_range": [
    150,
    460
  ]
}

Ran terminal command: node -e "const net=require('net'); for(const port of [8011,8173]) { const server=net.createServer(); server.once('error',()=>console.log(port+' occupied')); server.listen(port,'127.0.0.1',()=>server.close(()=>console.log(port+' free'))); }"

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\logout.php"
}

I’ve confirmed this is the QA-suite phase, not another design pass. I’m now grounding the tests in the existing routes, selectors, and canonical requirement IDs; all state-changing checks will stay gated behind an isolated test database.

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\package.json"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\private_media_test.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md"
}

Search for `data-section|data-testid|data-gallery|data-project|dialog|back-to-top|progres...`

Search for `menu|theme|scroll|dialog|gallery|project-filter|progress|back-to-top|typing|r...`

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\requirements.csv"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\header.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\footer.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\login.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\contact.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\404.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\db.php"
}

Read , lines 1 to 280
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\index.php",
  "view_range": [
    1,
    280
  ]
}

Ran terminal command: git status --short; git --no-pager log -1 --oneline; php -v; node --version; npm --version; Get-ChildItem tests -Force; Get-ChildItem tools -Force

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\js\\main.js"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\bootstrap.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tools\\dev-router.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\.gitignore"
}

Search for `font-family|:focus-visible|prefers-reduced-motion|--color-|--.*text|contact-f...`

Ran terminal command: $nodeModules = Test-Path 'node_modules\@playwright\test'; Write-Output "Playwright package installed: $nodeModules"; if ($nodeModules) { npm exec -- playwright --version }; Get-ChildItem 'docs\evidence\testing' -Force | Select-Object Name, Length; Get-ChildItem 'src\assets\images' -Force | Select-Object Name, Length

Search for `^[^\n]*$`

Search for `^`

Search for `contact-form|notice-success|menu-toggle|primary-nav|data-gallery-trigger|data...`

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\auth.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\private.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\security.php"
}

Track QA suite work
Completed with input: {
  "description": "Track QA suite work",
  "query": "SELECT id, title, status FROM todos ORDER BY created_at"
}

Advance QA implementation
Completed with input: {
  "description": "Advance QA implementation",
  "query": "UPDATE todos SET status = CASE id WHEN 'inspect-testing-environment' THEN 'done' WHEN 'building-test-suite' THEN 'in_progress' ELSE status END, updated_at = CURRENT_TIMESTAMP WHERE id IN ('inspect-testing-environment', 'building-test-suite')"
}

Read , lines 1 to 220
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\js\\main.js",
  "view_range": [
    1,
    220
  ]
}

Read , lines 221 to 440
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\js\\main.js",
  "view_range": [
    221,
    440
  ]
}

Read , lines 441 to 558
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\js\\main.js",
  "view_range": [
    441,
    558
  ]
}

Read , lines 1 to 220
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    1,
    220
  ]
}

Read , lines 1590 to 1850
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    1590,
    1850
  ]
}

Read , lines 280 to 520
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\index.php",
  "view_range": [
    280,
    520
  ]
}

Search for `function safe_return_route|function route_url`

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\tests.csv"
}

Search for `uncommitted|test|Playwright|PHP|MySQL|run locally|testing`

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\includes\\i18n.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\private-media.php"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\README.md"
}

Read , lines 1 to 200
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md",
  "view_range": [
    1,
    200
  ]
}

Read , lines 1 to 200
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    1,
    200
  ]
}

Search for `T6|acceptance|Playwright|browser|security|NFR|tests.csv|coverage|README|test ...`

Read , lines 200 to 360
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    200,
    360
  ]
}

Read , lines 361 to 517
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    361,
    517
  ]
}

Read , lines 518 to 734
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    518,
    734
  ]
}

Read , lines 735 to 860
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    735,
    860
  ]
}

Read , lines 861 to 1020
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    861,
    1020
  ]
}

Search for `eyebrow|hero-copy`

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\database\\schema.sql"
}

The existing source supports a safe public-test mode: the local server will explicitly run with backend configuration disabled, so contact/error-path checks cannot write to the student’s database. Positive login, protected-media, and message-storage tests will use a separate opt-in runner that refuses a database not clearly isolated as a disposable `*_test` database.

Edit , , , , , , , , , , , , , , 

Search for `gitlab\.com|steamcommunity|github\.com`

Search for `projects\.story\.|intro\.name|activities\.math_title|projects\.name|meta\.title`

Search for `project|lang|scroll`

Edit , , , , , , 

Ran terminal command: node --check playwright.config.js; if (-not $?) { exit 1 }; Get-ChildItem tests -Recurse -Filter *.js | ForEach-Object { node --check $_.FullName; if (-not $?) { exit 1 } }; node --check src\js\main.js

Ran terminal command: Get-ChildItem src,tools,tests -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName; if (-not $?) { exit 1 } }

Ran terminal command: npm run test:static
Tool execution failed with exit code 1

Ran terminal command: npm run test:php
Tool execution failed with exit code 1

Ran terminal command: npm run test:browser-info

Ran terminal command: python -c "import fontTools; print(fontTools.__version__)"
Tool execution failed with exit code 1

Ran terminal command: @'
<?php
require 'src/includes/security.php';
require 'src/includes/auth.php';
$d = sys_get_temp_dir() . DIRECTORY_SEPARATOR . '4ertik-debug-' . bin2hex(random_bytes(6));
mkdir($d,0700); session_save_path($d); session_name('T6Session' . bin2hex(random_bytes(4))); start_portfolio_session(); $old=session_id(); $_SESSION['user_id']=7; $_SESSION['last_activity']=time()-SESSION_IDLE_LIMIT-1; $user=current_user_id(); var_export(['user'=>$user,'status'=>session_status(),'has_user'=>isset($_SESSION['user_id']),'old'=>$old,'new'=>session_id(),'changed'=>session_id()!==$old,'files'=>count(glob($d . DIRECTORY_SEPARATOR . 'sess_*'))]); destroy_portfolio_session(); foreach(glob($d . DIRECTORY_SEPARATOR . 'sess_*') as $f) unlink($f); rmdir($d);
'@ | php

Ran terminal command: $service = Get-Service -Name MySQL84 -ErrorAction SilentlyContinue; if ($service) { Write-Output "MySQL84 service: $($service.Status)" } else { Write-Output 'MySQL84 service: not found' }; $lh = Get-Command lighthouse -ErrorAction SilentlyContinue; if ($lh) { Write-Output 'Lighthouse CLI: available' } else { Write-Output 'Lighthouse CLI: unavailable' }; @('PORTFOLIO_CONFIG','PORTFOLIO_PROVISION_CONFIG','PORTFOLIO_TEST_CONFIG','PORTFOLIO_TEST_USERNAME','PORTFOLIO_TEST_PASSWORD') | ForEach-Object { "$_ set: $([bool](Get-Item "Env:$_" -ErrorAction SilentlyContinue))" }

Ran terminal command: node -e "const fs=require('fs');const d=JSON.parse(fs.readFileSync('src/locales/kk.json','utf8'));const s=Object.values(d).join('');for(const c of Array.from('ӘәҒғҚқҢңӨөҰұҮүҺһІі'))console.log(c,s.includes(c))"

Search for `unicode-range|cyrillic-ext`

Edit , , 

Ran terminal command: npm run test:static
Tool execution failed with exit code 1

Ran terminal command: npm run test:php

Ran terminal command: npm exec -- playwright test --list

Ran terminal command: Get-NetTCPConnection -State Listen -LocalPort 8173 -ErrorAction SilentlyContinue | Select-Object LocalAddress, LocalPort, OwningProcess
Tool execution failed with exit code 1

Edit 

Edit , 

Ran terminal command: npm test

Ran terminal command: npm run test:static

Ran terminal command: npm run test:php

Ran terminal command: Get-Date -Format yyyy-MM-dd; npm run test:integration

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tools\\provision_demo_user.php"
}

Ran terminal command: git --no-pager log --oneline -8

Ran terminal command: Get-Command lighthouse, axe, mysql -ErrorAction SilentlyContinue | Select-Object Name, Source; Get-NetTCPConnection -State Listen -LocalPort 8173 -ErrorAction SilentlyContinue | Select-Object LocalAddress, LocalPort

Edit , 

Read Terminal
Completed with input: {
  "shellId": "186",
  "delay": 10
}

Search for `×|failed|skipped|Error:|Timeout|expect\(`

Search for `Running 132|[✓×]|tests passed|failed|skipped`

Ran terminal command: $processes = Get-Process php,node -ErrorAction SilentlyContinue | Select-Object ProcessName, Id, StartTime; $processes; Get-ChildItem test-results -Recurse -File -ErrorAction SilentlyContinue | Select-Object FullName, Length

The PHP regressions and static checks now pass, and the available Chromium, Firefox, and WebKit binaries launch. The full isolated browser run is in progress; the integration runner correctly skipped because no test-only configuration or credentials are present.

Edit 

Search for `Accepted`

Read , lines 2120 to 2202
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    2120,
    2202
  ]
}

Search for `sakura-petal|@keyframes|animation:`

Search for `function safe_return_route|password_verify|session_regenerate_id|CSRF|prepare...`

Edit , 

`Run public and safely gated browser acceptance tests` completed

Read Terminal
Completed with input: {
  "shellId": "186",
  "delay": 0
}

Search for `× \[|failed|Error:|Timeout|Error:|AssertionError|expect\(`

Search for `[0-9]+ (passed|failed|skipped)|To open last HTML report|Test timeout`

Ran terminal command: Get-ChildItem test-results -Recurse -File -ErrorAction SilentlyContinue | Select-Object Name, Length; Get-NetTCPConnection -State Listen -LocalPort 8173 -ErrorAction SilentlyContinue | Select-Object LocalAddress, LocalPort
Tool execution failed with exit code 1

Ran terminal command: @'
const report = require('./test-results/playwright-results.json');
function visit(suite) {
  for (const spec of suite.specs || []) {
    for (const test of spec.tests || []) {
      for (const result of test.results || []) {
        if (result.status === 'failed') {
          const detail = (result.error && result.error.message || 'unknown failure').split('\n').slice(0, 3).join(' | ');
          console.log(`${test.projectName || suite.title} :: ${spec.title} :: ${detail}`);
        }
      }
    }
  }
  for (const child of suite.suites || []) visit(child);
}
for (const suite of report.suites || []) visit(suite);
console.log(`Summary: passed=${report.stats.expected} failed=${report.stats.unexpected} skipped=${report.stats.skipped}`);
'@ | node -

Ran terminal command: @'
const report = require('./test-results/playwright-results.json');
const wanted = /education, subjects|all five locales|language switching keeps|project details dialog|scroll progress|mobile menu supports|desktop navigation reaches|local fonts load|skip link and page landmarks/;
const seen = new Set();
function visit(suite) {
  for (const spec of suite.specs || []) for (const test of spec.tests || []) {
    if (!wanted.test(spec.title) || seen.has(spec.title)) continue;
    for (const result of test.results || []) if (result.status === 'failed') {
      seen.add(spec.title);
      console.log(`\n--- ${spec.title} (${test.projectName}) ---`);
      console.log((result.error.message || '').split('\n').slice(-16).join('\n'));
      break;
    }
  }
  for (const child of suite.suites || []) visit(child);
}
for (const suite of report.suites || []) visit(suite);
'@ | node -

Ran terminal command: @'
const report = require('./test-results/playwright-results.json');
function visit(suite) {
  for (const spec of suite.specs || []) for (const test of spec.tests || []) {
    if (!/language switching keeps|mobile menu supports|all five locales|invalid locale safely|scroll progress/.test(spec.title)) continue;
    if (test.projectName !== 'chromium-mobile') continue;
    for (const result of test.results || []) if (result.status === 'failed') {
      console.log(`\n--- ${spec.title} (${test.projectName}) ---`);
      console.log((result.error.message || '').split('\n').slice(-14).join('\n'));
    }
  }
  for (const child of suite.suites || []) visit(child);
}
for (const suite of report.suites || []) visit(suite);
'@ | node -

Search for `^`

Read , lines 220 to 315
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    220,
    315
  ]
}

Read , lines 1010 to 1085
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    1010,
    1085
  ]
}

Read , lines 1400 to 1440
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    1400,
    1440
  ]
}

Read , lines 1945 to 1970
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\css\\style.css",
  "view_range": [
    1945,
    1970
  ]
}

Search for `\.primary-nav \{`

Ran terminal command: node -e "const d=require('./src/locales/en.json');for(const k of ['skills.programming_items','skills.web_items','skills.game_items','skills.creative_items'])console.log(k+': '+d[k])"

Search for `^[^\n]*$`

Edit , , , , , , , 

Edit , 

Ran terminal command: npm exec -- playwright test --project=chromium-desktop --grep "education, subjects|all five locales|language switching keeps|project details dialog|scroll progress|mobile menu supports|desktop navigation|local fonts load|skip link and page landmarks"
Tool execution failed with exit code 1

Ran terminal command: npm run test:static; if (-not $?) { exit 1 }; npm run test:php

Ran terminal command: node -e "console.log(require.resolve('@playwright/test/cli'))"; Get-NetTCPConnection -State Listen -LocalPort 8173 -ErrorAction SilentlyContinue | Select-Object LocalAddress, LocalPort
Tool execution failed with exit code 1

Ran terminal command: @'
const report = require('./test-results/playwright-results.json');
for (const suite of report.suites || []) {
  const visit = (node) => {
    for (const spec of node.specs || []) for (const test of spec.tests || []) for (const result of test.results || []) {
      if (result.status === 'failed') console.log(`${spec.title}: ${(result.error.message || '').split('\n').slice(0, 5).join(' | ')}`);
    }
    for (const child of node.suites || []) visit(child);
  };
  visit(suite);
}
console.log(`passed=${report.stats.expected} failed=${report.stats.unexpected} skipped=${report.stats.skipped}`);
'@ | node -

Edit 

Ran terminal command: npm exec -- playwright test --project=chromium-mobile --grep "language switching keeps|mobile menu supports|desktop navigation|local fonts load|scroll progress|skip link and page landmarks"

Ran terminal command: npm exec -- playwright test --project=webkit-desktop --grep "invalid locale safely|language switching keeps|mobile menu supports|desktop navigation|local fonts load|scroll progress|skip link and page landmarks"

The first complete browser run found one genuine environment-serving defect: the PHP dev router blocked the portfolio’s local WOFF2 fonts. I added only that missing static extension and confirmed the focused Chromium, mobile-emulation, and WebKit checks now pass after correcting several overly eager/strict test assertions. I’m rerunning the full matrix before recording final results.

Ran terminal command: npm test
Tool execution failed with exit code 1

Ran terminal command: @'
const report = require('./test-results/playwright-results.json');
const failures = [];
function visit(suite) {
  for (const spec of suite.specs || []) for (const test of spec.tests || []) for (const result of test.results || []) {
    if (result.status === 'failed') failures.push({ project: test.projectName, title: spec.title, message: result.error && result.error.message || 'unknown failure' });
  }
  for (const child of suite.suites || []) visit(child);
}
for (const suite of report.suites || []) visit(suite);
for (const failure of failures) console.log(`${failure.project} :: ${failure.title} :: ${failure.message.split('\n').slice(0, 5).join(' | ')}`);
console.log(`Summary: passed=${report.stats.expected} failed=${report.stats.unexpected} skipped=${report.stats.skipped} flaky=${report.stats.flaky}`);
'@ | node -

Edit , , 

Ran terminal command: npm exec -- playwright test --project=webkit-desktop --grep "invalid locale safely|security headers|reduced motion"

The remaining failures are test portability issues rather than application defects; I’ve corrected the assertions to inspect server-issued cookie headers and normalize CSS timing values. I’m rerunning the full browser matrix while checking the required testing records before finalizing results.

Ran terminal command: npm test

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\tests.csv"
}

Ran terminal command: git status --short; git diff --stat; git diff --check; Get-Content package.json

Read , lines 1 to 180
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\README.md",
  "view_range": [
    1,
    180
  ]
}

Read , lines 1 to 240
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md",
  "view_range": [
    1,
    240
  ]
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence"
}

`Run the complete Playwright browser matrix` completed

Read Terminal
Completed with input: {
  "shellId": "207",
  "delay": 0
}

Ran terminal command: npm run test:static

Ran terminal command: npm run test:php

Ran terminal command: npm run test:integration

Ran terminal command: npm run test:browser-info

Ran terminal command: $files = @(Get-ChildItem -Path src,tools,tests -Recurse -File -Filter *.php); $failed = @(); foreach ($file in $files) { $output = & php -l $file.FullName 2>&1; if ($LASTEXITCODE -ne 0) { $failed += $file.FullName; Write-Output $output } }; Write-Output ("PHP files checked: " + $files.Count); if ($failed.Count -gt 0) { Write-Output ("Syntax failures: " + ($failed -join ', ')); exit 1 } else { Write-Output 'All PHP files passed php -l' }

Ran terminal command: $files = @((Get-ChildItem -Path src,tools,tests -Recurse -File -Filter *.js).FullName); $files += (Resolve-Path .\playwright.config.js).Path; $failed = @(); foreach ($file in $files) { & node --check $file; if ($LASTEXITCODE -ne 0) { $failed += $file } }; Write-Output ("JavaScript files checked: " + $files.Count); if ($failed.Count -gt 0) { Write-Output ("Syntax failures: " + ($failed -join ', ')); exit 1 } else { Write-Output 'All JavaScript files passed node --check' }

Ran terminal command: @'
const r = require('./test-results/playwright-results.json');
console.log(JSON.stringify({stats:r.stats, projects:r.config.projects.map(p=>p.name)}, null, 2));
'@ | node -

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\requirements.csv"
}

Search for `(?i)coverage|traceability|evidence|security|database|pending|manual|full suit...`

Read , lines 1 to 160
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md",
  "view_range": [
    1,
    160
  ]
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\tests.csv"
}

Read , lines 245 to 420
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    245,
    420
  ]
}

Read , lines 422 to 555
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    422,
    555
  ]
}

Read , lines 594 to 730
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    594,
    730
  ]
}

Read , lines 738 to 905
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing-prompt.md",
  "view_range": [
    738,
    905
  ]
}

Search for `test\(|describe\(|AC-[0-9]+|@public|@integration`

Search for `^## |^### `

Ran terminal command: Write-Output ("Date: " + (Get-Date -Format yyyy-MM-dd)); php -v | Select-Object -First 1; php -m | Select-String -Pattern '^pdo_mysql$'; node --version; npm --version; npm ls @playwright/test --depth=0; $service = Get-Service -Name MySQL84 -ErrorAction SilentlyContinue; if ($service) { Write-Output ("MySQL84 service: " + $service.Status) } else { Write-Output 'MySQL84 service: not found' }

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing\\manual-user-testing-checklist.md"
}

Read , lines 1 to 240
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\security-contact.spec.js",
  "view_range": [
    1,
    240
  ]
}

Read , lines 1 to 150
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\integration.spec.js",
  "view_range": [
    1,
    150
  ]
}

Read , lines 1 to 240
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\static-checks.js",
  "view_range": [
    1,
    240
  ]
}

Edit , , 

Read , lines 1 to 150
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\localization.spec.js",
  "view_range": [
    1,
    150
  ]
}

Read , lines 1 to 180
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\404.php",
  "view_range": [
    1,
    180
  ]
}

Read , lines 1 to 80
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\src\\locales\\ko.json",
  "view_range": [
    1,
    80
  ]
}

Read , lines 1 to 210
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\themes-accessibility.spec.js",
  "view_range": [
    1,
    210
  ]
}

Read , lines 1 to 110
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\tests\\responsive.spec.js",
  "view_range": [
    1,
    110
  ]
}

Edit 

Ran terminal command: npm exec -- playwright test --grep "localized not-found response"

Ran terminal command: npm test

Edit , , , , , , , 

`Run final full browser matrix with 404 regression` completed

Read Terminal
Completed with input: {
  "shellId": "218",
  "delay": 0
}

Edit 

Ran terminal command: npm run test:static

Ran terminal command: $files = @(Get-ChildItem -Path src,tools,tests -Recurse -File -Filter *.php); $failed = @(); foreach ($file in $files) { $output = & php -l $file.FullName 2>&1; if ($LASTEXITCODE -ne 0) { $failed += $file.FullName; Write-Output $output } }; Write-Output ("PHP files checked: " + $files.Count); if ($failed.Count -gt 0) { Write-Output ("Syntax failures: " + ($failed -join ', ')); exit 1 } else { Write-Output 'All PHP files passed php -l' }

Ran terminal command: $files = @((Get-ChildItem -Path src,tools,tests -Recurse -File -Filter *.js).FullName); $files += (Resolve-Path .\playwright.config.js).Path; $failed = @(); foreach ($file in $files) { & node --check $file; if ($LASTEXITCODE -ne 0) { $failed += $file } }; Write-Output ("JavaScript files checked: " + $files.Count); if ($failed.Count -gt 0) { Write-Output ("Syntax failures: " + ($failed -join ', ')); exit 1 } else { Write-Output 'All JavaScript files passed node --check' }

Ran terminal command: git -c core.whitespace=cr-at-eol diff --check; if ($LASTEXITCODE -ne 0) { exit 1 }; @'
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const skipped = new Set([
  'docs/evidence/testing-prompt.md',
  'docs/evidence/initial-prompt.md',
  'docs/evidence/iteration-02-prompt.md',
  'docs/evidence/testing/contact-database-test.md',
]);
const textExt = new Set(['.md', '.csv', '.js', '.php', '.json', '.css', '.txt', '.yml', '.yaml']);
const files = execFileSync('git', ['ls-files', '--others', '--exclude-standard'], { encoding: 'utf8' }).trim().split(/\r?\n/).filter(Boolean);
let checked = 0;
const issues = [];
for (const file of files) {
  const ext = file.slice(file.lastIndexOf('.')).toLowerCase();
  if (skipped.has(file) || !textExt.has(ext)) continue;
  const bytes = fs.readFileSync(file);
  let content;
  try { content = new TextDecoder('utf-8', { fatal: true }).decode(bytes); }
  catch { issues.push(`${file}: invalid UTF-8`); continue; }
  checked += 1;
  content.split('\n').forEach((line, index) => {
    if (/[ \t]+\r?$/.test(line)) issues.push(`${file}:${index + 1}: trailing whitespace`);
  });
}
console.log(`Untracked UTF-8 text files checked (excluding pre-existing prompt/contact evidence): ${checked}`);
if (issues.length) { console.error(issues.join('\n')); process.exit(1); }
console.log('No trailing whitespace or UTF-8 decode errors found.');
'@ | node -; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }; Write-Output 'CRLF-aware tracked diff check passed.'

Ran terminal command: @'
const r = require('./test-results/playwright-results.json');
console.log(JSON.stringify({stats:r.stats, projects:r.config.projects.map(p=>p.name)}, null, 2));
'@ | node -; git status --short --untracked-files=all; git diff --stat

Edit , 

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\04_testing.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing\\requirements-coverage.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing\\database-integration-results.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing\\security-test-results.md"
}

Read 
Completed with input: {
  "path": "D:\\Download\\tsis01-031051\\docs\\evidence\\testing\\playwright-summary.md"
}

Ran terminal command: git diff --no-ext-diff -- README.md docs/04_testing.md docs/tests.csv .gitignore tools/dev-router.php

Edit 

The final browser matrix passed (128 passed, 12 database-gated skips), and the requirement-by-requirement coverage and blockers are documented. I’m checking the final whitespace, CSV, and evidence consistency now.

Ran terminal command: npm run test:static

Ran terminal command: git -c core.whitespace=cr-at-eol diff --check; if ($LASTEXITCODE -ne 0) { exit 1 }; @'
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const skipped = new Set(['docs/evidence/testing-prompt.md','docs/evidence/initial-prompt.md','docs/evidence/iteration-02-prompt.md','docs/evidence/testing/contact-database-test.md']);
const exts = new Set(['.md','.csv','.js','.php','.json','.css','.txt','.yml','.yaml']);
const files = execFileSync('git',['ls-files','--others','--exclude-standard'],{encoding:'utf8'}).trim().split(/\r?\n/).filter(Boolean);
let checked=0; const issues=[];
for (const file of files) {
 if (skipped.has(file) || !exts.has(file.slice(file.lastIndexOf('.')).toLowerCase())) continue;
 let content; try { content=new TextDecoder('utf-8',{fatal:true}).decode(fs.readFileSync(file)); } catch { issues.push(`${file}: invalid UTF-8`); continue; }
 checked++; content.split('\n').forEach((line,i)=>{ if (/[ \t]+\r?$/.test(line)) issues.push(`${file}:${i+1}: trailing whitespace`); });
}
console.log(`Untracked UTF-8 text files checked: ${checked}`);
if (issues.length) { console.error(issues.join('\n')); process.exit(1); }
console.log('No trailing whitespace or UTF-8 errors found; CRLF-aware tracked diff check passed.');
'@ | node -; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Search for `124 passed|136 test instances|128 passed|140 test instances|12 integration`

Ran terminal command: git status --short --untracked-files=all; git diff --stat; @'
const r=require('./test-results/playwright-results.json');
console.log(`Latest Playwright report: ${r.stats.expected} passed, ${r.stats.skipped} skipped, ${r.stats.unexpected} failed, ${r.stats.flaky} flaky`);
'@ | node -

Edit 

Ran terminal command: git -c core.whitespace=cr-at-eol diff --check; if ($LASTEXITCODE -ne 0) { exit 1 }; @'
const {execFileSync}=require('node:child_process'); const fs=require('node:fs');
const skip=new Set(['docs/evidence/testing-prompt.md','docs/evidence/initial-prompt.md','docs/evidence/iteration-02-prompt.md','docs/evidence/testing/contact-database-test.md']);
const exts=new Set(['.md','.csv','.js','.php','.json','.css','.txt','.yml','.yaml']);
const files=execFileSync('git',['ls-files','--others','--exclude-standard'],{encoding:'utf8'}).trim().split(/\r?\n/).filter(Boolean); let n=0; const errors=[];
for(const f of files){if(skip.has(f)||!exts.has(f.slice(f.lastIndexOf('.')).toLowerCase()))continue; let s;try{s=new TextDecoder('utf-8',{fatal:true}).decode(fs.readFileSync(f));}catch{errors.push(`${f}: invalid UTF-8`);continue;}n++;s.split('\n').forEach((line,i)=>{if(/[ \t]+\r?$/.test(line))errors.push(`${f}:${i+1}: trailing whitespace`);});}
console.log(`Checked ${n} untracked UTF-8 text files (preserved prompt/contact evidence excluded).`);if(errors.length){console.error(errors.join('\n'));process.exit(1);}console.log('No trailing whitespace or UTF-8 errors; tracked CRLF-aware diff check passed.');
'@ | node -; if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Ran terminal command: @'
const fs=require('node:fs');
const s=fs.readFileSync('docs/evidence/testing/requirements-coverage.md','utf8');
console.log(`FR coverage rows: ${(s.match(/^\| FR-\d{2} \|/gm)||[]).length}`);
console.log(`AC coverage rows: ${(s.match(/^\| AC-\d{2} \|/gm)||[]).length}`);
const r=require('./test-results/playwright-results.json'); console.log(`Playwright final: ${r.stats.expected} passed, ${r.stats.skipped} skipped, ${r.stats.unexpected} failed, ${r.stats.flaky} flaky`);
'@ | node -; git status --short --untracked-files=all; git diff --stat



**Task completed:**

## T6 QA suite complete

The final local Playwright matrix completed **140 test instances: 128 passed, 12 database-gated skips, 0 failures, 0 flaky** across Chromium desktop, Chromium mobile emulation, Firefox and WebKit. Added and documented a localized actual-404/return-home test; corrected cross-browser cookie-header and reduced-motion assertions without changing portfolio behavior. The final coverage register maps all 18 FRs, 25 ACs and 11 NFRs: FRs—12 pass, 6 partial; ACs—16 pass, 7 partial, 2 blocked. This is not a claim of full acceptance.

### Changed files
- `.gitignore`
- `README.md`
- `docs/04_testing.md`
- `docs/tests.csv`
- `tools/dev-router.php`

### Created test harness files
- `package.json`, `package-lock.json`, `playwright.config.js`
- `tests/browser-versions.js`, `tests/content.spec.js`, `tests/helpers/site.js`, `tests/integration.spec.js`, `tests/localization.spec.js`, `tests/projects.spec.js`, `tests/responsive.spec.js`, `tests/run-integration.js`, `tests/security-contact.spec.js`, `tests/session_expiry_test.php`, `tests/static-checks.js`, `tests/test-database.php`, `tests/themes-accessibility.spec.js`

### Created testing evidence
- `docs/evidence/testing/environment-check.md`, `docs/evidence/testing/static-check-results.md`, `docs/evidence/testing/playwright-summary.md`, `docs/evidence/testing/requirements-coverage.md`, `docs/evidence/testing/defect-register.md`, `docs/evidence/testing/security-test-results.md`, `docs/evidence/testing/database-integration-results.md`, `docs/evidence/testing/pending-tests.md`, `docs/evidence/testing/manual-user-testing-checklist.md`

### Checks and remaining limits
- `npm run test:static`: 7 checks passed; `npm run test:php`: 6 media regressions and 1 session-expiry check passed.
- PHP lint: 21 files passed; JavaScript syntax: 13 files passed. All three browser engines launched. The 4-test localized-404 focused run passed.
- `npm run test:integration` safely skipped: no verified disposable `*_test` configuration or test-only credentials. No database connection or records were accessed. Real login/logout, successful contact persistence, and authenticated database-backed media remain unverified.
- CRLF-aware `git diff --check` and UTF-8/trailing-whitespace checks passed. The independent-human checklist remains blank; Lighthouse, hosted HTTPS/security, physical-device and deployment checks remain pending.
- Existing first-output/prompt/screenshots/contact evidence were preserved. No commit or push was made.
````

## Output used

- Playwright configuration and browser suites for desktop Chromium, mobile Chromium emulation, Firefox and WebKit.
- Static checks, session-expiry PHP test, existing media regression tests and opt-in integration harness.
- Canonical testing report, CSV and separate coverage, pending-test, defect, environment, security and independent-user-testing records.
- Dev-router WOFF2 fix and localized actual-404 regression.

## Problems found

- Local development router blocked WOFF2 font delivery. The agent reported adding the missing extension.
- Early browser runs failed. The agent attributed several failures to test timing, strict locators or cross-browser cookie/CSS assertions, and reported correcting them. The underlying full raw result outputs are not present in the provided transcript.
- Twelve final browser instances were skipped behind the disposable database gate. No verified test-only configuration or credentials were available to the agent.
- Independent-human testing, Lighthouse, physical-device checks, hosted HTTPS and deployment remain pending.

## Changes made

The agent reported updating `.gitignore`, `README.md`, `docs/04_testing.md`, `docs/tests.csv`, `tools/dev-router.php`, package files, Playwright configuration, test helpers and suites, and nine testing evidence files. No commit or push was performed by the agent. The student had previously manually verified a successful login, three database-backed text cards, and a synthetic contact record saved in MySQL, plus browser rejection of invalid email and empty message. These are separate manual observations, not passes from the gated automated integration suite.

## Verification sources

- `docs/evidence/testing/playwright-summary.md`, `requirements-coverage.md`, `static-check-results.md`, `defect-register.md`, `database-integration-results.md`, `security-test-results.md`, `pending-tests.md`, `environment-check.md` and `manual-user-testing-checklist.md` (agent-reported paths; verify locally).
- Final agent-reported Playwright matrix: 140 instances, 128 passed, 12 skipped, 0 failures, 0 flaky. Distinguish repeated browser runs from unique cases.
- Agent-reported coverage: 18 FRs (12 pass, 6 partial), 25 ACs (16 pass, 7 partial, 2 blocked), 11 NFRs mapped; not full acceptance.
- `npm.cmd run test:static`: 7 passed; `npm.cmd run test:php`: 6 media + 1 session-expiry check passed. PHP lint 21 files and JS syntax 13 files passed.
- `npm.cmd run test:integration`: skipped; no verified disposable database/credentials, no existing DB records read or altered by the agent.
- `docs/evidence/testing/contact-database-test.md` and student-provided SQL result: one matching synthetic message; manual result, not automated database integration.
- QA suite commit SHA: [verify from local git log].
