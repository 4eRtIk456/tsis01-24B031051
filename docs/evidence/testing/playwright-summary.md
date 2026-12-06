# T6 Playwright summary

Executed `npm test` on 2026-12-06 against the local PHP development server with application database configuration disabled.

## Final run

- 140 test instances across four projects (32 public test cases in each project; 3 gated integration cases reported skipped in each project).
- 128 passed, 12 skipped, 0 failed, 0 flaky.
- Projects: Chromium desktop, Chromium mobile emulation, Firefox desktop, WebKit desktop.
- The 12 skips are the three explicitly gated MySQL integration tests in each project; the separate database runner also reported a safe skip because disposable test configuration and test-only credentials were not supplied.
- The test server used loopback port 8173. No external website or configured database was targeted.

The four new localized-404 checks were first run separately and passed 4/4. The full matrix then passed with these checks included.

## Coverage exercised

- Public content, exact section/language/menu markers, image loads and alt text, approved links, education, skills, achievements, plans, LWBF story and contribution areas.
- Five-locale public rendering, language preference, invalid-locale fallback, current route/reading-position preservation, and localized 404 route switching.
- Responsive overflow at 375, 768, 1440 and 1920 CSS pixels; mobile and desktop navigation; skill/contribution wrapping.
- Theme persistence and representative contrast pairs, eyebrow typography, local fonts and Kazakh glyph support, CJK fallback configuration, reduced motion, and content without JavaScript.
- Project filters/empty state, details dialog, gallery keyboard controls and focus restoration, reading progress and back-to-top.
- HTTP security headers, cookie attributes, unauthorized private routes/media, malformed or empty login input, CSRF rejection, contact validation, unavailable-backend behavior, unsupported methods and private repository paths.
- Localized not-found response status and a working return-home link.

The exact acceptance-criterion mapping and its partial/blocked statuses are in [requirements-coverage.md](./requirements-coverage.md). The machine-generated report remains in ignored local test output and is not included as evidence.

## Test harness correction

An earlier full run exposed five portability failures in assertions, not application failures: page navigation did not expose a `Set-Cookie` header in Chromium, WebKit normalized the browser cookie `SameSite` value differently, and engines serialized the reduced-motion duration differently. Assertions now inspect server-issued cookie headers through Playwright's API request fixture and compare computed durations numerically. A focused WebKit rerun passed 3/3 affected tests; the final full matrix passed. No source portfolio behavior was weakened.
