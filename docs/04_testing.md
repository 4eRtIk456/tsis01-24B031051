# Testing, security and quality

## Automated checks

The T6 suite verifies public behavior with the PHP development server and explicitly disabled backend configuration. It includes Playwright browser checks, static repository checks, PHP regression tests and source linting. Database integration tests are opt-in and require a separately verified disposable test database; they were not run in this exchange.

**Environment:** Windows; PHP CLI 8.4.28 with `pdo_mysql`; Node.js 26.13.1; npm 11.20.0; `@playwright/test` 1.65.2. Installed browser engines launched successfully: Chromium 159.0.8154.6, Firefox 159.0 and WebKit 27.2. MySQL84 was running, but no verified disposable test-database configuration or test-only credentials were available. No database connection was opened and no database records were read or changed.

**Results on 2026-12-06:**

- Final public regression: 128 passed, 0 failed, 0 skipped, 0 flaky across Chromium desktop, Chromium mobile emulation, Firefox desktop and WebKit desktop.
- Historical earlier full run: 128 passed, 12 integration skips in the gated matrix, 0 failed, 0 flaky. The 12 skips are the three MySQL scenarios in each browser project and are not included in the final public 128-pass result.
- `npm run test:static`: 8 checks passed, covering UTF-8/JSON and locale-key parity, Kazakh glyph/font subsets, canonical requirement IDs, exact section/language/menu markers, approved image paths and unchanged bytes, local font assets, the ten-column test CSV, and the integration helper's exact `portfolio_test` guard/cleanup checks.
- `npm run test:php`: 6 private-media regression tests and 1 session-expiration test passed.
- PHP lint: 21 files under `src`, `tools` and `tests` passed `php -l`.
- JavaScript syntax: 13 files passed `node --check`.
- `npm run test:browser-info`: all three installed engines launched and reported the versions above.
- `npm run test:integration`: safely skipped because the external `portfolio_test` config and test-only credentials were absent.
- The student executed the corrected isolated MySQL suite in `portfolio_test`: 3 passed (8.1 seconds). Authentication/session rotation/protected media/logout, contact persistence/fixture cleanup, and login throttling all passed; attempts 1–5 returned HTTP 200 and attempt 6 returned HTTP 429. The suite verified that synthetic fixtures and test-owned rate-limit state were removed. This is recorded as student-executed final integration evidence; see [integration-final-results.md](./evidence/testing/integration-final-results.md).
- Local Lighthouse mobile audit: Performance 85, Accessibility 100, Best Practices 100, SEO 100. The required mobile performance score of at least 80 is satisfied. This result used mobile emulation on the loopback server and does not establish hosted performance or complete WCAG conformance. Evidence: [lighthouse-results.md](./evidence/testing/lighthouse-results.md) and [lighthouse-mobile.png](./evidence/testing/lighthouse-mobile.png).
- A focused WebKit rerun passed all 3 affected tests after test-harness assertion corrections. An earlier full run had 5 assertion failures caused by browser header exposure and CSS time serialization differences; the final full run passed. No portfolio application code was changed to suppress those failures.

The browser matrix covers the public UI and non-mutating security/error paths. It does not prove complete WCAG conformance, physical-device behavior, hosted behavior, or every database-backed failure path. Lighthouse is a local mobile-emulation audit only.

## Manual user testing

Independent human testing remains pending. The blank procedure and feedback fields are in [manual-user-testing-checklist.md](./evidence/testing/manual-user-testing-checklist.md). No participant, teacher approval or user-test result is claimed.

## Defects and corrections

### T6 — text-only Secret Area items showed broken images

**Observed defect:** On 2026-12-06, the student reported that three text-only `demo_items` records displayed a broken image and the alt text “Restricted demonstration media” after successful authentication during their local MySQL integration test. This report is the student's observation; that authenticated MySQL flow was not rerun in this exchange.

**Confirmed source cause:** `src/private.php` selected only `id`, `title` and `body`, then emitted an `<img>` for every numeric item ID. `database/schema.sql` makes `image_mime` and `image_data` nullable. `src/private-media.php` correctly returned 404 when either field was missing, so the browser displayed its broken-image fallback. Database item text is stored as supplied and is not translated by the application; the Secret Area now says so in each supported locale.

**Correction:** The Secret Area query now retrieves only media metadata (supported MIME field, byte length and a 12-byte signature), not image BLOBs. The shared renderer omits media slots for absent, unsupported or unrecognized media and does not emit an `<img>` until JavaScript fetches bytes from the authenticated endpoint. The protected media endpoint verifies the actual image bytes and MIME using PHP image metadata before sending any bytes; missing, corrupt and MIME-mismatched media receive 404 with private no-cache headers. The browser inserts an image only after a successful supported response; failures leave a localized unavailable message instead of a broken placeholder. Unauthenticated media requests remain behind the existing session guard and redirect to the localized login route without returning a response body. Demo item cards use the existing theme tokens and responsive lavender styling.

**Regression checks actually run:** `php tests\private_media_test.php` completed six checks successfully: text-only items produce no media slot or image; a valid PNG fixture produces a private media slot with localized alt text and passes full-byte MIME validation; missing/corrupt/MIME-mismatched data maps to 404; a real unauthenticated HTTP request to the private-media route returned 303 to login with an empty body; the shared Secret Area item renderer remains after the controller's authentication guard and renders a mixed text/image fixture correctly; and the database-content translation notice is present in all five dictionaries.

**Limitations:** No runtime database configuration was set for this exchange, and no credentials or private configuration were accessed. No database connection was opened and no records were read or changed. The real MySQL-authenticated Secret Area and image response were not exercised here. The renderer test uses controlled, in-memory demo fixtures; it does not claim an authenticated database integration pass. Retest the logged-in page, a real supported image, a text-only record and authenticated missing/invalid media requests against the disposable local MySQL setup before release. Dynamic database strings remain in the language they were entered; no automatic translation is claimed.

### T6 — browser test portability assertions

The first full T6 run after the suite adjustments reported five browser assertion failures: browser-filtered `Set-Cookie` headers were unavailable in page navigation responses, WebKit normalized the browser cookie `SameSite` value differently, and Firefox/WebKit serialized a tiny reduced-motion duration as `0.00001s` rather than `1e-05s`. The application behavior was checked using raw server response headers through Playwright's API request fixture, and motion duration is now compared numerically. The focused WebKit rerun passed 3/3 tests; the subsequent full browser run passed 128 tests with 12 intentional integration skips. These were test-harness portability corrections, not application defects.

### T6 — login rate-limit integration test shared state

**Preserved failure:** On 2026-12-06, the student reported an isolated integration run with authentication/protected media/session regeneration/logout and contact persistence passing, but the login rate-limit scenario failing (`Expected: 200`, `Received: 429` at the former `tests/integration.spec.js:113`). The supplied summary was 2 passed, 1 failed in 7.7 seconds; it did not identify which loop iteration first returned 429. The original sanitized report is preserved in [rate-limit-failure.md](./evidence/testing/rate-limit-failure.md).

**Confirmed root cause:** The guarded runner verifies that the isolated test database starts with an empty `rate_limits` table. The authentication scenario runs first. `src/login.php` calls `rate_limit_allows` for `login-ip` before checking the credentials, including on the successful login. The subsequent rate-limit scenario also uses `REMOTE_ADDR=127.0.0.1`, so its IP bucket starts with one attempt already counted. The login-user bucket is different because the rate test uses a unique synthetic username; the contact scenario uses the separate `contact-ip` action. With a maximum of five, the first four rate-test requests bring the shared IP total to two through five; the fifth rate-test request raises it to six and returns 429. The exact iteration was not in the supplied report, so that sequence is a code-based diagnosis, not an observed iteration number.

The application boundary is not off by one: `rate_limit_allows(..., 5, 900)` allows counts 1–5 and rejects count 6. The test expectation of five 200 responses followed by a 429 is correct when the scenario starts with clean state. No security limit or application behavior was weakened.

**Correction:** The rate-limit scenario now asks the guarded fixture helper to clear only the matching test-owned `login-ip` and `login-user` counters in the exact `portfolio_test` database before it begins. The runner's preflight continues to reject pre-existing rate-limit state, and the standalone runner can execute this scenario independently. Each integration scenario prepares its own relevant rate-limit state; contact cleanup now removes its own counter. Teardown verifies the UUID-tagged item/contact fixtures and that no rate-limit rows remain. Failure messages include only the attempt number and expected/received HTTP status.

**Final verification:** The corrected suite was subsequently run by the student against the isolated `portfolio_test` database. Final evidence reports 3 passed (8.1 seconds), with fixture and test-owned rate-limit cleanup verified. The earlier failed run remains documented separately and unchanged; it is not replaced or deleted.

After the harness correction, `npm run test:public` completed 128 tests across four projects with zero unexpected, skipped or flaky tests. `npm run test:static` passed all 8 checks; `npm run test:php` passed 6 private-media and 1 session-expiration test; lint passed for 21 PHP files and syntax checks passed for 13 JavaScript files. The correction-related tracked documentation passed scoped `git diff --check`, and a trailing-whitespace scan found no spaces or tabs in its 14 files. The full-worktree `git diff --check` still reports trailing whitespace in unrelated working-tree AI evidence at `ai/exchange-06.md`; that evidence was left untouched.

## HTTPS, input validation, secrets, authentication, failure handling, backup

Detailed execution logs, coverage, security observations and database limitations are summarized in [docs/evidence/testing/](./evidence/testing/). The earlier isolated run first found the shared-rate-limit-state failure and is preserved separately. The corrected final isolated suite then passed all three scenarios in `portfolio_test`, including authentication/protected media/logout, contact persistence/fixture cleanup and login throttling. The local server used for public checks uses HTTP, so the local test alone does not verify production HTTPS, Secure-cookie behavior or hosting controls. See the pending register before release.


## T8 hosted acceptance and regression

After adapting `db.php`, the student reran `php -l src/includes/db.php`, `npm.cmd run test:php` (7 PASS), and `npm.cmd run test:static` (8 PASS). Hosted public page, valid login and three demo items, contact persistence and throttling feedback were observed. Direct requests to harmless protected configuration probes returned 403 and PHP could read the text probe internally. Student checklist reports public language/theme/menu/gallery, logout/private revisit denial and 404 working. These are distinct student manual results, not a hosted Playwright rerun. See [hosted-verification.md](./evidence/deployment/hosted-verification.md). The student subsequently confirmed Sign out and supplied a Chrome DevTools screenshot showing hosted PHPSESSID Secure/HttpOnly/SameSite=Strict and portfolio_language Secure/HttpOnly/SameSite=Lax (both Path=/). The redacted screenshot is [hosted-secure-cookies.png](./evidence/deployment/hosted-secure-cookies.png). Hosted cookie attributes PASS; redirect/raw headers, full hosted matrix, independent human testing and other partial criteria remain pending.
