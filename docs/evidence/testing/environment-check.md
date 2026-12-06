# T6 environment check

Observed on 2026-12-06. Only sanitized tool and runtime availability is recorded.

| Component | Observed |
|---|---|
| Operating system | Windows |
| PHP CLI | 8.4.28 |
| PHP MySQL driver | `pdo_mysql` listed by `php -m` |
| Node.js | 26.13.1 |
| npm | 11.20.0 |
| `@playwright/test` | 1.65.2 |
| Chromium | 159.0.8154.6; launched |
| Firefox | 159.0; launched |
| WebKit | 27.2; launched |
| MySQL service | `MySQL84` reported Running |
| Required integration database | Exactly `portfolio_test`; no verified external config or test-only credentials were available in the corrective session |
| Lighthouse | Not available; no performance audit or score recorded |

The Playwright web server ran on loopback at `127.0.0.1:8173` with backend configuration disabled. The guarded database integration command skipped before connecting. In the rate-limit correction session, presence checks for `PORTFOLIO_TEST_CONFIG`, `PORTFOLIO_TEST_USERNAME`, `PORTFOLIO_TEST_PASSWORD` and `PLAYWRIGHT_INTEGRATION` were all false; variable values were not read or printed. No private runtime configuration, password, token, database record, or personal contact data was read or recorded. The local MySQL service was not used and no database records were changed.

The browser matrix used desktop projects for Chromium, Firefox and WebKit, plus a 375 CSS-pixel Chromium mobile emulation. This is browser automation, not physical-device or hosted testing.
