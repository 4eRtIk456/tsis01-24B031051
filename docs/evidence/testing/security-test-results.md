# T6 local security-check results

These are bounded checks against the local development application only. No external target or configured student database was used.

## Executed observations

- The public response included `Cache-Control: no-store`, a restrictive Content Security Policy (`default-src 'self'`, `frame-ancestors 'none'`), `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY` and `Referrer-Policy: strict-origin-when-cross-origin`.
- Server-issued session and locale cookie headers were checked: HttpOnly; `SameSite=Strict` for the session and `SameSite=Lax` for locale preference. Browser storage showed the session cookie as HttpOnly. The local server used loopback HTTP; `Secure` behavior was not evaluated.
- Unauthenticated direct requests to the private page and private-media endpoint returned HTTP 303 to the localized login route with an empty body.
- Missing-CSRF login was rejected before database access; malformed and empty login submissions produced safe localized alerts without echoing submitted password text.
- Contact invalid-field and missing/invalid-CSRF submissions redirected to a localized error state. With backend configuration disabled, an otherwise valid synthetic submission reported unavailable storage and did not display success.
- Non-POST contact/logout methods returned 405 with `Allow: POST`; private implementation paths and an unknown route returned 404.
- PHP regression tests confirmed unauthorized media response behavior and missing/corrupt/MIME-mismatched media decision paths using controlled fixtures.

## Not established

No successful or failed real database authentication was attempted. Login throttling, PDO injection behavior using a disposable DB, actual contact-row persistence/rejection, authenticated logout, private-media delivery from MySQL, DB exception handling after a connection, database permission scoping, HTTPS, HSTS and production Secure cookies remain pending. This test suite is not a penetration test or a complete vulnerability audit.

The repository static checks are not a secret scanner. Private configuration values and credentials were not opened, copied or recorded. See the [database test boundary](./database-integration-results.md) and [pending register](./pending-tests.md).

## T8 hosted cookie supplement

On 2026-12-06, the student provided Chrome DevTools evidence of Secure, HttpOnly and SameSite=Strict on PHPSESSID, and Secure, HttpOnly and SameSite=Lax on portfolio_language. Both have Path=/. Sign out was confirmed separately. The screenshot is cropped and redacted at `docs/evidence/deployment/hosted-secure-cookies.png`. These are hosted manual observations, not part of the historical local run above. HTTP redirect, raw production headers and proxy behavior remain pending.
