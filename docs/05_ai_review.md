# AI workflow and agentic review

## Context given to the agent

The focused T7 review reused the existing preliminary findings and canonical evidence instead of repeating the comprehensive test process. Scope included `AGENTS.md`, `docs/requirements.csv`, implementation source, database guards, tests, Lighthouse evidence, repository metadata and existing AI exchanges. No application code was changed.

## AI tools and workflow

- Tool: GitHub Copilot in VS Code.
- Stage: `review`.
- Review method: source and evidence reconciliation, with no application implementation or autonomous release action.
- No commit SHA or previous AI disagreement is asserted.

## Scope and reviewed components

Reviewed the PHP routes, PDO handling, prepared statements, escaping, CSRF/session protection, private media, locale dictionaries, responsive behavior, tests, Lighthouse evidence, privacy text, repository metadata and deployment documentation.

## Genuine independent review findings

| ID | Severity | Affected file/location | Concrete evidence | Proposed improvement | Reasoning | Verification procedure |
| --- | --- | --- | --- | --- | --- | --- |
| R-01 | High | `submission.json` | Student, known repository and implementation fields are now completed; `site_url`, `release_tag`/publication URL and release verification remain deployment-dependent. | Leave real public URL and release verification empty until publication, and fill only verified values. | Submission metadata must not invent a deployed site or tag. | Validate JSON and compare URLs, language, auth and limitations only with actual release evidence. |
| R-02 | High | `src/includes/security.php:4-35`; `docs/06_deployment.md` | Local HTTP and local cookies do not prove hosted HTTPS or `Secure` cookie behavior. | Verify InfinityFree HTTPS and session/locale cookie attributes during T8; do not add HSTS until hosted HTTPS is stable. | `Secure` and production headers are deployment-gated security requirements. | Inspect redirects and raw response headers on the deployed host; test direct private URLs and cookies. |
| R-03 | Medium | `docs/02_content_privacy.md`; `docs/03_design.md`; `src/contact.php` | A 30-day retention approach is documented, but no scheduled mechanism exists and no operational deletion run is evidenced. | Document and run a manual owner deletion procedure for synthetic old rows; do not claim automatic purge. | The documented policy may otherwise remain untested or be confused with automatic deletion. | After synthetic setup, execute the documented database-admin deletion, verify row removal, and preserve sanitized evidence only. |
| R-04 | Medium | `src/includes/db.php:151-157` | Rate limiting uses `REMOTE_ADDR`; InfinityFree proxy behavior is unverified. | Retain safe `REMOTE_ADDR` behavior for now and verify host behavior during T8; do not trust arbitrary forwarded headers. | Speculative proxy handling could weaken or bypass limits. | Perform hosted bounded tests and distinguish host infrastructure IP behavior from client IP behavior. |
| R-05 | Low | `package.json`; `package-lock.json`; `LICENSES.md` | Package metadata formerly declared a repository-wide ISC license; the project includes personal/team/third-party assets. | Keep package metadata private and preserve asset-specific notices; do not grant a project-wide unrestricted license. | Package/private metadata must not imply rights over all repository content. | Inspect package metadata and `LICENSES.md`; confirm no broad license grant was added. |
| R-06 | Medium | Testing evidence and README | Student-executed MySQL and Lighthouse tests are valid local evidence, but are distinct from AI reruns, hosted checks and human testing. | Preserve explicit evidence categories and avoid overstatement. | Evidence integrity is required for release readiness. | Audit each PASS against its command, environment and evidence file. |

## Student decisions

| ID | Decision | Implementation status | Verification evidence |
| --- | --- | --- | --- |
| R-01 | Accepted. Complete known metadata and defer deployed values. | Completed known metadata in `submission.json`; site URL/release verification remain deferred. | JSON validation and review of `submission.json`. |
| R-02 | Accepted. HTTPS and secure-cookie verification are T8 release checks; do not modify implementation without hosted evidence. | Documentation/checklist preparation only; not deployed. | `docs/06_deployment.md` T8 procedure; no hosted test claimed. |
| R-03 | Corrected. Use a manual owner-operated deletion procedure for contact rows older than 30 days. | Policy documentation pending final operational procedure; no scheduler or management page added. | No purge execution is claimed. Synthetic verification is documented for T8. |
| R-04 | Accepted and deferred to T8. Retain `REMOTE_ADDR` until concrete host evidence exists. | No application change. | `src/includes/db.php` and T8 verification checklist. |
| R-05 | Rejected as originally proposed. Preserve asset-specific notices and make npm package metadata private. | `package.json`/lock marked private; no project-wide license added. | JSON/lock review and unchanged `LICENSES.md`. |
| R-06 | Accepted. Maintain accurate evidence classification. | Documentation reconciled for public browser, MySQL, Lighthouse and pending human/host checks. | `docs/04_testing.md`, test/coverage registers and Lighthouse evidence. |

## Accepted recommendations

1. R-01: complete verified metadata and defer deployment-dependent values.
2. R-02: prepare and execute hosted HTTPS/cookie verification rather than changing code speculatively.
3. R-04: retain `REMOTE_ADDR` and defer proxy handling until actual InfinityFree evidence.
4. R-06: keep distinct evidence classifications.

R-01 is not a claim that publication has occurred. R-02/R-04 are release-preparation decisions, not completed hosted fixes.

## Corrected recommendation

- R-03 was corrected from a generic scheduling recommendation to a manual owner-operated 30-day deletion procedure. No cron, public administration route or contact-management feature was added.

## Rejected recommendation

- R-05 is rejected as a blanket repository license recommendation. Package metadata was corrected to private/test-package metadata only; `LICENSES.md` and asset-specific permissions remain unchanged.

## Historical implemented recommendations

The T6 exchanges support retaining these historical accepted recommendations:

| ID | Suggestion | Decision | Evidence |
| --- | --- | --- | --- |
| A-01 | Omit broken `<img>` markup for text-only records and validate protected media. | Accepted and implemented | T6 Secret Area fix and `npm run test:php`. |
| A-02 | Isolate test-owned rate-limit state and verify cleanup. | Accepted and implemented | Corrected integration suite, 3 passed; original failed evidence preserved. |
| A-03 | Correct engine-portability assertions without weakening application behavior. | Accepted and implemented | Final public 128-pass result and browser test-harness corrections. |

## Verification evidence

- Public browser testing: 128 passed, 0 failed, 0 skipped, 0 flaky.
- Static checks: 8 passed.
- PHP private-media and session expiry: 7 passed total.
- PHP syntax: 21 files passed.
- JavaScript syntax: 13 files passed.
- Isolated MySQL: 3 passed (8.1 seconds), student-executed.
- Lighthouse local mobile emulation: Performance 85, Accessibility 100, Best Practices 100, SEO 100.
- Independent human testing: pending.
- Hosted HTTPS, cookies, database behavior and deployment: pending.

## Remaining release risks

1. AC-21 negative credential cases and AC-25 genuine insert-failure behavior need additional database evidence.
2. AC-08/10/11/16 remain PARTIAL because complete authenticated localization, native cross-browser keyboard sequence and every motion edge were not exhaustively verified.
3. Contact retention needs an operational manual procedure, but no automatic purge is claimed.
4. Hosted proxy/IP behavior and production cookie/HSTS behavior remain unverified.
5. `submission.json` public URL and release tag require real publication.
6. Repository license metadata remains asset-specific rather than a project-wide grant.

## Deployment-dependent actions

- Create/verify InfinityFree account and HTTPS.
- Upload only the contents of `src/`.
- Create a separate MySQL database and import `database/schema.sql`.
- Provide private runtime configuration outside `htdocs` when safely supported.
- Provision a harmless demo account outside repository evidence.
- Verify private routes/media, contact persistence, cookies and error handling on host.
- Complete retention procedure and submission metadata.
