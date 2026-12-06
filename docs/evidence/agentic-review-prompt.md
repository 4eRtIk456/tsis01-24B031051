# TSIS #01 — Finalize T6 and Perform T7 Agentic Review

Act as an independent senior software engineer reviewing the completed portfolio project against AGENTS.md and the canonical requirements.

## Final T6 update

The student has successfully executed the corrected isolated MySQL integration suite on December 6, 2026.

Actual results:
- 3 passed (8.1 seconds).
- Authentication, session regeneration, protected media and logout: PASS.
- Contact persistence and fixture removal: PASS.
- Login rate limiting: PASS.
- Attempts 1–5 returned HTTP 200.
- Attempt 6 returned HTTP 429.
- Synthetic fixtures and test-owned rate-limit state were removed.

Read the final integration evidence under docs/evidence/testing/.

Update the existing testing report, tests.csv, coverage register, pending tests, database integration results and README where necessary.

Preserve the original failed test evidence. Do not claim that hosted HTTPS, Lighthouse or independent human testing has been completed without evidence.

## T7 — Independent Agentic Review

Review the existing implementation for:

- Correctness and requirements compliance.
- Code quality and maintainability.
- Security and privacy.
- Authentication and session management.
- SQL injection, XSS and CSRF protection.
- Accessibility.
- Localization.
- Performance.
- Responsive behavior.
- Test reliability and coverage.
- Deployment readiness for InfinityFree.
- Repository hygiene and licensing.

For each genuine finding, provide:

- Unique review ID.
- Severity.
- Affected file and location.
- Concrete evidence.
- Proposed improvement.
- Reasoning.
- Verification procedure.

Update docs/05_ai_review.md using the course template.

Provide genuine recommendations for the student to evaluate. The assignment requires at least three accepted, one corrected and one rejected AI recommendation. Do not invent findings, artificial disagreements or student decisions merely to meet these counts.

Distinguish AI recommendations from final student decisions.

Do not apply proposed application changes until the student has reviewed them.

Do not redesign the portfolio, add unrelated features, access credentials, modify production records, commit, push or create the release tag.

Preserve the existing AI evidence.

Focus on meaningful findings and avoid unnecessary repeated test runs or token-intensive analysis.

Finish with a concise prioritized review table, updated T6 documentation summary, remaining release blockers and proposed student decisions.