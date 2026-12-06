---
id: 8
date: 2026-12-06
tool: GitHub Copilot
model: "Copilot Fusion/Standard"
stage: review
---

> Compiled from the supplied T7 prompt and actual repository observations. No missing test output or student decision has been invented.

## Prompt summary

Finalize T6 evidence, complete the T7 independent review, document the actual student decisions, update release metadata and prepare the T8 deployment handoff.

## Exact prompt

# TSIS #01 — T7: Final Agentic Review and Release Readiness

## 1. Role and objective
Act as an independent senior software engineer and release-readiness reviewer for the existing 4ertik Personal Portfolio project.

Complete T7 of the Software Engineering TSIS #01 assignment, finalize the T6 evidence, evaluate the existing AI review recommendations, and prepare the repository for deployment.

The student has approved the current website design and functionality.

A preliminary independent review has already been performed. Reuse its genuine findings instead of restarting a comprehensive repository analysis.

Avoid unnecessary repeated tool calls, test executions, and unrelated implementation changes.

## 2. Project information

- Student: Alina Kim
- Student ID: 24B031051
- University: Kazakh-British Technical University
- Group: Tue, 13 - 16
- Project: 4ertik Personal Portfolio
- Assignment: TSIS #01 — Vibe-Coded Personal Website
- Repository: D:\Download\tsis01-031051
- Environment: Windows 11, VS Code, PowerShell
- AI platform: GitHub Copilot
- Technology stack: PHP, HTML5, CSS3, JavaScript, MySQL
- Languages: Kazakh, Russian, English, Japanese, Korean
- Planned hosting: InfinityFree

## 3. Relevant repository context
Inspect the existing versions of:

- AGENTS.md
- README.md
- LICENSES.md
- submission.json
- package.json
- docs/requirements.csv
- docs/02_content_privacy.md
- docs/03_design.md
- docs/04_testing.md
- docs/tests.csv
- docs/05_ai_review.md
- docs/06_deployment.md
- docs/evidence/testing/
- Relevant implementation files under src/
- Existing AI exchange files
Inspect git status and preserve all existing student changes.

Do not repeat the entire T6 testing process or overwrite historical evidence.

## 4. Final verified T6 results
The student has completed the local automated browser tests, PHP regression tests, isolated MySQL integration tests, and a Lighthouse mobile audit.

### Public browser testing
Actual results from the final public regression run:

- 128 passed.
- 0 failed.
- 0 skipped.
- 0 flaky.
Browser configurations:

- Chromium Desktop.
- Chromium Mobile Emulation.
- Firefox.
- WebKit.

### Static and PHP checks

- Static checks: 8 passed.
- Private-media PHP regression tests: 6 passed.
- Session-expiry PHP regression test: 1 passed.
- PHP syntax validation: 21 files passed.
- JavaScript syntax validation: 13 files passed.
These are previously executed results. Do not represent them as newly executed in this review session.

### Final isolated MySQL integration testing
Date: December 6, 2026.

The student executed:

`npm.cmd run test:integration`

Actual result:

`3 passed (8.1s)`

Verified scenarios:

1. Successful authentication, session regeneration, protected text and image rendering, logout, and subsequent access denial.
2. Synthetic contact-message persistence and removal of its test-owned fixture.
3. Login rate limiting and removal of test-owned rate-limit state.
Rate-limit verification:

- Attempt 1: expected HTTP 200, received HTTP 200.
- Attempt 2: expected HTTP 200, received HTTP 200.
- Attempt 3: expected HTTP 200, received HTTP 200.
- Attempt 4: expected HTTP 200, received HTTP 200.
- Attempt 5: expected HTTP 200, received HTTP 200.
- Attempt 6: expected HTTP 429, received HTTP 429.
The test harness verified removal of synthetic fixtures and test-owned rate-limit state.

The tests used an isolated `portfolio_test` database.

The original failed rate-limit test remains genuine historical evidence and must not be erased.

The earlier failure was caused by shared test-owned IP-based counters, not by a confirmed application rate-limit policy defect.

### Lighthouse mobile audit
Date: December 6, 2026.

Environment:

- Windows 11.
- Google Chrome DevTools.
- Local PHP development server.
- Mobile emulation.
- URL: [http://127.0.0.1:8000/](http://127.0.0.1:8000/)
Actual audit results:

Category | Score

Performance | 85

Accessibility | 100

Best Practices | 100

SEO | 100
The local mobile performance requirement of at least 80 is satisfied.

Evidence files:

- docs/evidence/testing/lighthouse-mobile.png
- docs/evidence/testing/lighthouse-results.md
- docs/evidence/testing/integration-final-results.md
Verify the existence and content of these files before referencing them.

Do not invent Lighthouse metric values, report exports, screenshots, or additional audit runs.

Do not claim full WCAG compliance from a Lighthouse Accessibility score of 100.

Do not claim hosted performance or physical-device testing from local mobile emulation.

## 5. Finalize T6 documentation
Reconcile the verified results with:

- docs/04_testing.md
- docs/tests.csv
- docs/evidence/testing/requirements-coverage.md
- docs/evidence/testing/pending-tests.md
- docs/evidence/testing/database-integration-results.md
- README.md
Update only outdated statements and relevant verification records.

Preserve:

- Original failed tests.
- Before-and-after defect evidence.
- Historical test results.
- Original acceptance criteria.
- Canonical requirements identifiers.
- Existing evidence and documentation structure.
Use PASS and FAIL only for executed test cases.

Keep incomplete and blocked checks in the separate coverage and pending registers.

Recalculate coverage counts from the actual canonical requirements. Do not assume that all 25 acceptance criteria have passed.

Do not combine different test executions into a misleading single Playwright result.

Report public browser testing and isolated database integration testing separately.

Independent human usability testing remains pending unless a genuine completed feedback record exists.

Hosted HTTPS, production cookies, deployment-specific behavior and hosted database integration remain unverified until deployment.

## 6. Existing T7 review findings
The preliminary agentic review identified the following recommendations.

### R-01 — Release metadata
Severity: High.

Affected file: submission.json.

The submission metadata must be completed using actual student information, verified repository and site URLs, supported languages, release information and known limitations.

Do not invent the deployed website URL.

### R-02 — HTTPS and secure session cookies
Severity: High.

Affected areas:

- src/includes/security.php
- Deployment documentation.
- Authentication and session handling.
Production HTTPS, secure cookie attributes and hosted request behavior must be verified on InfinityFree.

Local HTTP testing does not establish production HTTPS security.

Do not introduce HSTS until hosted HTTPS is confirmed to be stable and the host configuration supports the intended policy.

### R-03 — Contact-message retention
Severity: Medium.

Affected areas:

- docs/02_content_privacy.md
- docs/03_design.md
- Contact-message storage and maintenance procedures.
The website documents a 30-day contact-message retention approach.

An actual operational deletion procedure must be documented.

Do not claim automatic deletion if no scheduled mechanism exists.

### R-04 — Client IP identity and hosting behavior
Severity: Medium.

Affected area: client_address_identity() in the database/security implementation.

The existing rate-limiting implementation uses REMOTE_ADDR.

InfinityFree's actual proxy and request-address behavior has not yet been verified.

Do not blindly trust client-provided X-Forwarded-For or similar headers.

### R-05 — License metadata
Severity: Low.

Affected files:

- package.json
- LICENSES.md
- Repository license metadata.
The npm package license metadata must not imply that all repository content, personal photographs, team project screenshots, and third-party assets are available under one unrestricted open-source license.

Asset-specific permissions and licenses must remain documented.

### R-06 — Evidence integrity
Severity: Medium.

Affected areas:

- Testing documentation.
- AI interaction evidence.
- README.
- Release documentation.
Clearly distinguish:

- Student-executed tests.
- AI-agent-executed tests.
- Fixture-based regression tests.
- Local database integration.
- Independent human testing.
- Hosted testing.
Do not overstate verification.

## 7. Student decisions
The student has reviewed the existing recommendations and authorizes the following dispositions.

### R-01 — ACCEPTED
Complete the known student and implementation metadata using verified information.

Defer deployment-dependent values until actual publication.

Do not fabricate URLs or release verification.

### R-02 — ACCEPTED
HTTPS and secure-cookie verification are necessary release checks.

Prepare the hosted verification procedure for T8.

Do not modify the security implementation without evidence of an actual hosted defect.

### R-03 — CORRECTED
The original recommendation must be adapted to the project's scope and available free-hosting capabilities.

The student chooses a documented manual owner-operated deletion procedure for contact messages older than 30 days.

Do not introduce a scheduler, cron dependency, public administration page, or additional contact-management functionality.

Document:

- The retention period.
- Who is responsible for deletion.
- The safe manual deletion procedure.
- A synthetic-data verification procedure.
- The distinction between documented policy and verified execution.
Do not claim that the deletion procedure has already been tested unless actual evidence exists.

### R-04 — ACCEPTED, DEFERRED TO T8
Verify actual InfinityFree request-address and proxy behavior after deployment.

Retain the current safe REMOTE_ADDR behavior until concrete evidence requires a change.

Do not introduce speculative proxy handling.

### R-05 — REJECTED AS ORIGINALLY PROPOSED
The student does not authorize granting one unrestricted open-source license to all repository materials.

The repository includes personal content, team project screenshots, and third-party components whose rights must be considered separately.

Preserve LICENSES.md and asset-specific notices.

If the default npm ISC declaration inaccurately implies a project-wide license, remove or correct that metadata and mark the testing package as private where appropriate.

Do not introduce a new project-wide license grant without explicit authorization.

This decision rejects the blanket licensing recommendation while addressing misleading package metadata.

### R-06 — ACCEPTED
Maintain accurate evidence classification.

The student-executed integration suite and Lighthouse audit are valid local evidence, but they must not be described as independently rerun by the reviewing agent or as hosted verification.

These are genuine student decisions for the recommendations identified in the preliminary T7 review.

Do not invent additional historical AI recommendations or decisions.

## 8. Final independent review
Complete a focused review of the existing release candidate.

Review:

- Functional correctness.
- Canonical requirements traceability.
- Maintainability.
- PHP database handling.
- Prepared statements.
- HTML output escaping.
- CSRF protection.
- Authentication and session management.
- Protected media authorization.
- Graceful database-unavailable behavior.
- Rate limiting.
- Privacy and contact retention.
- Responsive navigation.
- Five-locale interface consistency.
- Accessibility.
- Performance.
- Repository hygiene.
- Asset licenses.
- InfinityFree deployment readiness.
Reuse previously established evidence where appropriate.

Do not manufacture additional findings to increase the recommendation count.

If a new genuine issue is identified, record its severity, evidence, proposed correction and verification procedure.

Do not silently apply unauthorized application changes.

## 9. Finalize docs/05_ai_review.md
Preserve the course template and required review table structure:

| ID | Suggestion | Decision | Reason | Evidence (commit, file, test) |

Include:

1. Review context.
2. AI tools and workflow.
3. Scope and reviewed components.
4. Genuine independent review findings.
5. Student decisions.
6. Accepted recommendations.
7. Corrected recommendation.
8. Rejected recommendation.
9. Verification evidence.
10. Remaining release risks.
11. Deployment-dependent actions.
The assignment requires at least:

- Three Accepted recommendations.
- One Corrected recommendation.
- One Rejected recommendation.
Use the actual student decisions specified in this prompt.

Distinguish decision status from implementation status.

For example, accepting a deployment recommendation does not mean that deployment has already been performed.

Historical implemented recommendations may also be retained when supported by actual AI exchanges and repository evidence.

Do not retain invented historical suggestions merely to meet the required decision counts.

Do not invent commit SHAs.

## 10. AI interaction evidence
Preserve all existing AI exchange records.

This review interaction will be included in the next available AI exchange file with stage `review`.

Inspect existing exchange numbering before selecting a new ID.

Preserve the actual prompts and complete available responses.

Do not fabricate:

- AI model names.
- Historical tool output.
- Student feedback.
- Dates.
- Commit identifiers.
- Test executions.
- Previous AI disagreements.
Prepare a concise final response suitable for inclusion in the AI evidence archive.

## 11. Prepare T8 handoff
Prepare a prioritized deployment-readiness checklist covering:

- InfinityFree account and website setup.
- Uploading the public src/ directory contents.
- Hosted MySQL creation and schema import.
- Safe external runtime configuration.
- Demo-account provisioning.
- Synthetic demonstration records.
- HTTPS verification.
- Hosted session-cookie verification.
- Protected page and media verification.
- Hosted contact persistence.
- Error handling.
- Privacy and retention limitations.
- submission.json completion.
- README deployment instructions.
Do not perform deployment in this task.

Do not place credentials, private configuration, database exports, test fixtures, AI transcripts, or development dependencies in the public website directory.

If InfinityFree cannot support the existing external configuration mechanism safely, document the limitation for student review.

Never recommend exposing database credentials publicly to make the backend work.

## 12. Verification and Git hygiene
Run only the inexpensive relevant checks needed to validate the documentation and authorized metadata changes.

Appropriate checks include:

- JSON validity.
- CSV structure.
- Canonical requirement and test ID consistency.
- Evidence file existence.
- `npm run test:static`
- Scoped Git whitespace checks.
For Windows CRLF handling, use:

`git -c core.whitespace=cr-at-eol diff --check`

If unrelated whitespace problems exist in preserved AI transcripts, report them separately instead of rewriting genuine historical responses.

Do not rerun the entire Playwright suite, MySQL integration suite or Lighthouse audit unless a relevant application change genuinely requires regression testing.

Do not automatically commit, push, deploy or create the final release tag.

## 13. Required final response
Report:

### T6 reconciliation

- Final public browser test results.
- Final PHP regression results.
- Final isolated MySQL integration results.
- Lighthouse results.
- Updated requirements coverage counts.
- Remaining pending checks.

### T7 recommendation summary
Provide a table containing:

- ID.
- Severity.
- Recommendation.
- Student decision.
- Implementation status.
- Verification evidence.

### Repository modifications
List exact files created or modified.

### Release blockers
Separate:

- Issues that must be resolved before publication.
- Checks that require the deployed host.
- Optional future improvements.
- Remaining documentation and submission tasks.

### Student next steps
Provide a short prioritized checklist for T8 deployment.

Do not propose additional design improvements.

## 14. Strict completion rules

- Do not fabricate evidence.
- Do not mark unexecuted tests PASS.
- Do not invent AI recommendations or student decisions.
- Do not claim full WCAG compliance.
- Do not claim production security from local HTTP testing.
- Do not expose credentials.
- Do not modify the approved visual design.
- Do not add unrelated features.
- Do not overwrite original evidence.
- Do not grant unauthorized licenses.
- Do not commit or push automatically.
- Do not deploy automatically.
- Do not create the final v1.0 release tag.
Complete the focused T7 review, reconcile the verified T6 evidence, document the student decisions, and prepare the T8 handoff.

## 1. Role and objective
Act as an independent senior software engineer and release-readiness reviewer for the existing 4ertik Personal Portfolio project.

Complete T7 of the Software Engineering TSIS #01 assignment, finalize the T6 evidence, evaluate the existing AI review recommendations, and prepare the repository for deployment.

The student has approved the current website design and functionality.

A preliminary independent review has already been performed. Reuse its genuine findings instead of restarting a comprehensive repository analysis.

Avoid unnecessary repeated tool calls, test executions, and unrelated implementation changes.

## 2. Project information

- Student: Alina Kim
- Student ID: 24B031051
- University: Kazakh-British Technical University
- Group: Tue, 13 - 16
- Project: 4ertik Personal Portfolio
- Assignment: TSIS #01 — Vibe-Coded Personal Website
- Repository: D:\Download\tsis01-031051
- Environment: Windows 11, VS Code, PowerShell
- AI platform: GitHub Copilot
- Technology stack: PHP, HTML5, CSS3, JavaScript, MySQL
- Languages: Kazakh, Russian, English, Japanese, Korean
- Planned hosting: InfinityFree

## 3. Relevant repository context
Inspect the existing versions of:

- AGENTS.md
- README.md
- LICENSES.md
- submission.json
- package.json
- docs/requirements.csv
- docs/02_content_privacy.md
- docs/03_design.md
- docs/04_testing.md
- docs/tests.csv
- docs/05_ai_review.md
- docs/06_deployment.md
- docs/evidence/testing/
- Relevant implementation files under src/
- Existing AI exchange files
Inspect git status and preserve all existing student changes.

Do not repeat the entire T6 testing process or overwrite historical evidence.

## 4. Final verified T6 results
The student has completed the local automated browser tests, PHP regression tests, isolated MySQL integration tests, and a Lighthouse mobile audit.

### Public browser testing
Actual results from the final public regression run:

- 128 passed.
- 0 failed.
- 0 skipped.
- 0 flaky.
Browser configurations:

- Chromium Desktop.
- Chromium Mobile Emulation.
- Firefox.
- WebKit.

### Static and PHP checks

- Static checks: 8 passed.
- Private-media PHP regression tests: 6 passed.
- Session-expiry PHP regression test: 1 passed.
- PHP syntax validation: 21 files passed.
- JavaScript syntax validation: 13 files passed.
These are previously executed results. Do not represent them as newly executed in this review session.

### Final isolated MySQL integration testing
Date: December 6, 2026.

The student executed:

`npm.cmd run test:integration`

Actual result:

`3 passed (8.1s)`

Verified scenarios:

1. Successful authentication, session regeneration, protected text and image rendering, logout, and subsequent access denial.
2. Synthetic contact-message persistence and removal of its test-owned fixture.
3. Login rate limiting and removal of test-owned rate-limit state.
Rate-limit verification:

- Attempt 1: expected HTTP 200, received HTTP 200.
- Attempt 2: expected HTTP 200, received HTTP 200.
- Attempt 3: expected HTTP 200, received HTTP 200.
- Attempt 4: expected HTTP 200, received HTTP 200.
- Attempt 5: expected HTTP 200, received HTTP 200.
- Attempt 6: expected HTTP 429, received HTTP 429.
The test harness verified removal of synthetic fixtures and test-owned rate-limit state.

The tests used an isolated `portfolio_test` database.

The original failed rate-limit test remains genuine historical evidence and must not be erased.

The earlier failure was caused by shared test-owned IP-based counters, not by a confirmed application rate-limit policy defect.

### Lighthouse mobile audit
Date: December 6, 2026.

Environment:

- Windows 11.
- Google Chrome DevTools.
- Local PHP development server.
- Mobile emulation.
- URL: [http://127.0.0.1:8000/](http://127.0.0.1:8000/)
Actual audit results:

Category | Score

Performance | 85

Accessibility | 100

Best Practices | 100

SEO | 100
The local mobile performance requirement of at least 80 is satisfied.

Evidence files:

- docs/evidence/testing/lighthouse-mobile.png
- docs/evidence/testing/lighthouse-results.md
- docs/evidence/testing/integration-final-results.md
Verify the existence and content of these files before referencing them.

Do not invent Lighthouse metric values, report exports, screenshots, or additional audit runs.

Do not claim full WCAG compliance from a Lighthouse Accessibility score of 100.

Do not claim hosted performance or physical-device testing from local mobile emulation.

## 5. Finalize T6 documentation
Reconcile the verified results with:

- docs/04_testing.md
- docs/tests.csv
- docs/evidence/testing/requirements-coverage.md
- docs/evidence/testing/pending-tests.md
- docs/evidence/testing/database-integration-results.md
- README.md
Update only outdated statements and relevant verification records.

Preserve:

- Original failed tests.
- Before-and-after defect evidence.
- Historical test results.
- Original acceptance criteria.
- Canonical requirements identifiers.
- Existing evidence and documentation structure.
Use PASS and FAIL only for executed test cases.

Keep incomplete and blocked checks in the separate coverage and pending registers.

Recalculate coverage counts from the actual canonical requirements. Do not assume that all 25 acceptance criteria have passed.

Do not combine different test executions into a misleading single Playwright result.

Report public browser testing and isolated database integration testing separately.

Independent human usability testing remains pending unless a genuine completed feedback record exists.

Hosted HTTPS, production cookies, deployment-specific behavior and hosted database integration remain unverified until deployment.

## 6. Existing T7 review findings
The preliminary agentic review identified the following recommendations.

### R-01 — Release metadata
Severity: High.

Affected file: submission.json.

The submission metadata must be completed using actual student information, verified repository and site URLs, supported languages, release information and known limitations.

Do not invent the deployed website URL.

### R-02 — HTTPS and secure session cookies
Severity: High.

Affected areas:

- src/includes/security.php
- Deployment documentation.
- Authentication and session handling.
Production HTTPS, secure cookie attributes and hosted request behavior must be verified on InfinityFree.

Local HTTP testing does not establish production HTTPS security.

Do not introduce HSTS until hosted HTTPS is confirmed to be stable and the host configuration supports the intended policy.

### R-03 — Contact-message retention
Severity: Medium.

Affected areas:

- docs/02_content_privacy.md
- docs/03_design.md
- Contact-message storage and maintenance procedures.
The website documents a 30-day contact-message retention approach.

An actual operational deletion procedure must be documented.

Do not claim automatic deletion if no scheduled mechanism exists.

### R-04 — Client IP identity and hosting behavior
Severity: Medium.

Affected area: client_address_identity() in the database/security implementation.

The existing rate-limiting implementation uses REMOTE_ADDR.

InfinityFree's actual proxy and request-address behavior has not yet been verified.

Do not blindly trust client-provided X-Forwarded-For or similar headers.

### R-05 — License metadata
Severity: Low.

Affected files:

- package.json
- LICENSES.md
- Repository license metadata.
The npm package license metadata must not imply that all repository content, personal photographs, team project screenshots, and third-party assets are available under one unrestricted open-source license.

Asset-specific permissions and licenses must remain documented.

### R-06 — Evidence integrity
Severity: Medium.

Affected areas:

- Testing documentation.
- AI interaction evidence.
- README.
- Release documentation.
Clearly distinguish:

- Student-executed tests.
- AI-agent-executed tests.
- Fixture-based regression tests.
- Local database integration.
- Independent human testing.
- Hosted testing.
Do not overstate verification.

## 7. Student decisions
The student has reviewed the existing recommendations and authorizes the following dispositions.

### R-01 — ACCEPTED
Complete the known student and implementation metadata using verified information.

Defer deployment-dependent values until actual publication.

Do not fabricate URLs or release verification.

### R-02 — ACCEPTED
HTTPS and secure-cookie verification are necessary release checks.

Prepare the hosted verification procedure for T8.

Do not modify the security implementation without evidence of an actual hosted defect.

### R-03 — CORRECTED
The original recommendation must be adapted to the project's scope and available free-hosting capabilities.

The student chooses a documented manual owner-operated deletion procedure for contact messages older than 30 days.

Do not introduce a scheduler, cron dependency, public administration page, or additional contact-management functionality.

Document:

- The retention period.
- Who is responsible for deletion.
- The safe manual deletion procedure.
- A synthetic-data verification procedure.
- The distinction between documented policy and verified execution.
Do not claim that the deletion procedure has already been tested unless actual evidence exists.

### R-04 — ACCEPTED, DEFERRED TO T8
Verify actual InfinityFree request-address and proxy behavior after deployment.

Retain the current safe REMOTE_ADDR behavior until concrete evidence requires a change.

Do not introduce speculative proxy handling.

### R-05 — REJECTED AS ORIGINALLY PROPOSED
The student does not authorize granting one unrestricted open-source license to all repository materials.

The repository includes personal content, team project screenshots, and third-party components whose rights must be considered separately.

Preserve LICENSES.md and asset-specific notices.

If the default npm ISC declaration inaccurately implies a project-wide license, remove or correct that metadata and mark the testing package as private where appropriate.

Do not introduce a new project-wide license grant without explicit authorization.

This decision rejects the blanket licensing recommendation while addressing misleading package metadata.

### R-06 — ACCEPTED
Maintain accurate evidence classification.

The student-executed integration suite and Lighthouse audit are valid local evidence, but they must not be described as independently rerun by the reviewing agent or as hosted verification.

These are genuine student decisions for the recommendations identified in the preliminary T7 review.

Do not invent additional historical AI recommendations or decisions.

## 8. Final independent review
Complete a focused review of the existing release candidate.

Review:

- Functional correctness.
- Canonical requirements traceability.
- Maintainability.
- PHP database handling.
- Prepared statements.
- HTML output escaping.
- CSRF protection.
- Authentication and session management.
- Protected media authorization.
- Graceful database-unavailable behavior.
- Rate limiting.
- Privacy and contact retention.
- Responsive navigation.
- Five-locale interface consistency.
- Accessibility.
- Performance.
- Repository hygiene.
- Asset licenses.
- InfinityFree deployment readiness.
Reuse previously established evidence where appropriate.

Do not manufacture additional findings to increase the recommendation count.

If a new genuine issue is identified, record its severity, evidence, proposed correction and verification procedure.

Do not silently apply unauthorized application changes.

## 9. Finalize docs/05_ai_review.md
Preserve the course template and required review table structure:

| ID | Suggestion | Decision | Reason | Evidence (commit, file, test) |

Include:

1. Review context.
2. AI tools and workflow.
3. Scope and reviewed components.
4. Genuine independent review findings.
5. Student decisions.
6. Accepted recommendations.
7. Corrected recommendation.
8. Rejected recommendation.
9. Verification evidence.
10. Remaining release risks.
11. Deployment-dependent actions.
The assignment requires at least:

- Three Accepted recommendations.
- One Corrected recommendation.
- One Rejected recommendation.
Use the actual student decisions specified in this prompt.

Distinguish decision status from implementation status.

For example, accepting a deployment recommendation does not mean that deployment has already been performed.

Historical implemented recommendations may also be retained when supported by actual AI exchanges and repository evidence.

Do not retain invented historical suggestions merely to meet the required decision counts.

Do not invent commit SHAs.

## 10. AI interaction evidence
Preserve all existing AI exchange records.

This review interaction will be included in the next available AI exchange file with stage `review`.

Inspect existing exchange numbering before selecting a new ID.

Preserve the actual prompts and complete available responses.

Do not fabricate:

- AI model names.
- Historical tool output.
- Student feedback.
- Dates.
- Commit identifiers.
- Test executions.
- Previous AI disagreements.
Prepare a concise final response suitable for inclusion in the AI evidence archive.

## 11. Prepare T8 handoff
Prepare a prioritized deployment-readiness checklist covering:

- InfinityFree account and website setup.
- Uploading the public src/ directory contents.
- Hosted MySQL creation and schema import.
- Safe external runtime configuration.
- Demo-account provisioning.
- Synthetic demonstration records.
- HTTPS verification.
- Hosted session-cookie verification.
- Protected page and media verification.
- Hosted contact persistence.
- Error handling.
- Privacy and retention limitations.
- submission.json completion.
- README deployment instructions.
Do not perform deployment in this task.

Do not place credentials, private configuration, database exports, test fixtures, AI transcripts, or development dependencies in the public website directory.

If InfinityFree cannot support the existing external configuration mechanism safely, document the limitation for student review.

Never recommend exposing database credentials publicly to make the backend work.

## 12. Verification and Git hygiene
Run only the inexpensive relevant checks needed to validate the documentation and authorized metadata changes.

Appropriate checks include:

- JSON validity.
- CSV structure.
- Canonical requirement and test ID consistency.
- Evidence file existence.
- `npm run test:static`
- Scoped Git whitespace checks.
For Windows CRLF handling, use:

`git -c core.whitespace=cr-at-eol diff --check`

If unrelated whitespace problems exist in preserved AI transcripts, report them separately instead of rewriting genuine historical responses.

Do not rerun the entire Playwright suite, MySQL integration suite or Lighthouse audit unless a relevant application change genuinely requires regression testing.

Do not automatically commit, push, deploy or create the final release tag.

## 13. Required final response
Report:

### T6 reconciliation

- Final public browser test results.
- Final PHP regression results.
- Final isolated MySQL integration results.
- Lighthouse results.
- Updated requirements coverage counts.
- Remaining pending checks.

### T7 recommendation summary
Provide a table containing:

- ID.
- Severity.
- Recommendation.
- Student decision.
- Implementation status.
- Verification evidence.

### Repository modifications
List exact files created or modified.

### Release blockers
Separate:

- Issues that must be resolved before publication.
- Checks that require the deployed host.
- Optional future improvements.
- Remaining documentation and submission tasks.

### Student next steps
Provide a short prioritized checklist for T8 deployment.

Do not propose additional design improvements.

## 14. Strict completion rules

- Do not fabricate evidence.
- Do not mark unexecuted tests PASS.
- Do not invent AI recommendations or student decisions.
- Do not claim full WCAG compliance.
- Do not claim production security from local HTTP testing.
- Do not expose credentials.
- Do not modify the approved visual design.
- Do not add unrelated features.
- Do not overwrite original evidence.
- Do not grant unauthorized licenses.
- Do not commit or push automatically.
- Do not deploy automatically.
- Do not create the final v1.0 release tag.
Complete the focused T7 review, reconcile the verified T6 evidence, document the student decisions, and prepare the T8 handoff.
## Complete response

**Verbatim final response supplied by the student (tool trace not reproduced here):**

**Task completed:**

Reconciled T6 browser, PHP, MySQL and Lighthouse evidence; finalized T7 findings and student decisions; completed known submission/package metadata; added the T8 handoff and AI exchange 08; validated static checks and JSON evidence.

**Previously compiled summary (not the verbatim response):**

The T7 reconciliation updated final testing registers and the AI review without applying application changes, committing, pushing, deploying or creating a release tag.

- Public browser: 128 passed, 0 failed, 0 skipped, 0 flaky.
- Static checks: 8 passed.
- PHP private-media/session-expiry: 7 passed total.
- PHP and JavaScript syntax checks passed for 21 PHP files and 13 JavaScript files.
- Student-executed isolated MySQL: 3 passed (8.1 seconds).
- Local Lighthouse mobile emulation: Performance 85, Accessibility 100, Best Practices 100, SEO 100.
- R-01 accepted, R-02 accepted, R-03 corrected, R-04 accepted/deferred, R-05 rejected as proposed, R-06 accepted.

Known metadata was completed in submission.json and package metadata was made private. Deployment URLs, hosted verification and operational retention evidence remain pending.

## Output used
T6 reconciliation, T7 decision register, submission/package metadata, deployment handoff.
## Problems found
The archived exchange contains a repeated prompt block and a compiled response summary; the verbatim final response is identified separately. Full tool trace needs verification against the original Copilot session.
## Changes made
Added missing evaluation headings and labeled the distinction between the original final message and the compiled summary. T8 reconciliation is separate from this historical exchange.
## Verification sources
docs/05_ai_review.md; docs/04_testing.md; docs/evidence/testing/lighthouse-results.md; original student-supplied T7 response.
