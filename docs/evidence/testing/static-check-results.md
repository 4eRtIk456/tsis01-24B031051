# T6 static and runtime checks

Executed on 2026-12-06 from the repository root.

| Command | Observed result |
|---|---|
| `npm run test:static` | Exit 0; 8 checks passed: five UTF-8 JSON locales and key parity; Kazakh glyph/font subsets; canonical FR/NFR/US/AC counts and IDs; exact required markers; five approved images tracked at the lowercase path and unchanged from `HEAD`; local font files and no remote font requests; original ten-column test CSV shape; strict `portfolio_test` helper guard and cleanup modes |
| `npm run test:php` | Exit 0; 6 private-media regression tests and 1 session-expiration test passed |
| PHP lint loop over `src`, `tools`, `tests` | 21 PHP files passed `php -l` |
| JavaScript syntax loop over `src`, `tools`, `tests`, plus `playwright.config.js` | 13 files passed `node --check` |
| `npm run test:browser-info` | Exit 0; Chromium 159.0.8154.6, Firefox 159.0 and WebKit 27.2 launched |
| `git -c core.whitespace=cr-at-eol diff --check` | No tracked diff whitespace errors |

The PHP media regressions use controlled fixtures; they are not a MySQL authentication test. They covered text-only rendering, a valid generated PNG media candidate, missing/corrupt/MIME-mismatched media, an unauthorized HTTP media request returning a redirect with an empty body, authorization guard ordering, and the five-locale notice that database content is not automatically translated. The session test covered idle expiration and unauthenticated restart with a new session identifier.

The static checks do not constitute a repository-wide secret scan, a complete accessibility audit, or database integration. New untracked text files were also checked for trailing whitespace before finalization; binary assets and existing private contact evidence were not opened or copied.
