# T6 pending and partially verified tests

This register is deliberately separate from executed PASS/FAIL rows in `docs/tests.csv`. These scenarios remain incomplete; do not infer acceptance from the existence of an integration test.

## Database-dependent

- **AC-21:** Add a disposable-database regression for valid-format wrong password, nonexistent account and inactive account; confirm a generic response and no authenticated session.
- **AC-25:** Exercise a genuine database insert failure and verify localized failure with no success message or exposed internals.
- Re-test the hosted Secret Area with a text-only item, a valid image, and missing/corrupt media while authenticated.
- Verify backup/recovery and contact deletion/retention procedures against the real host without exposing messages or credentials.

Completed in the final isolated run:

- **AC-20:** Authentication, protected media and session regeneration PASS.
- **AC-22:** Logout and private revisit denial PASS.
- **AC-24:** Contact persistence and fixture cleanup PASS.
- NFR-05 login throttling: attempts 1–5 HTTP 200 and attempt 6 HTTP 429; test-owned rate-limit state removed.

## Partial browser/security coverage

- Complete keyboard-only tab-order review in each supported browser, particularly WebKit skip-link behavior.
- Review all dialog and animation interactions with assistive technology; the test suite is not a complete WCAG conformance audit.
- Verify every authenticated/private route's translations in all five locales.
- Assess all required contrast pairs and production theme states, not only representative text/button pairs.
- Run a deliberate safe content/privacy review across all repository artifacts; static markers/assets are not a complete privacy audit.
- The local Lighthouse mobile-emulation audit passes NFR-06 (Performance 85); hosted performance and physical-device testing remain pending.

## Hosting and people

- Verify HTTP-to-HTTPS redirect, hosting security headers, hosted private-media authorization/delivery and complete locale/device matrix. Hosted cookie attributes passed and Sign out was confirmed; diagnostic cleanup was student-checked, but the remote listing was not independently inspected. Student already observed public page, login, contact persistence, throttling and harmless probe denial; configuration is a documented guarded in-web-root exception.
- Run backup/recovery procedure and confirm retention/deletion operationally.
- Obtain genuine independent human usability feedback using [manual-user-testing-checklist.md](./manual-user-testing-checklist.md). No user or teacher review is claimed.

Do not mark blocked cases PASS until a fresh execution produces sanitized evidence.
