# T6 login rate-limit failure record

## Preserved student report

On 2026-12-06, the student reported running the isolated MySQL integration suite and observing:

- Authentication, protected media, session regeneration and logout: PASS.
- Contact form and MySQL persistence: PASS.
- Login rate limiting: FAIL.
- Suite result: 2 passed, 1 failed, 7.7 seconds.
- Failure at the then-current `tests/integration.spec.js:113`: expected HTTP 200, received HTTP 429.

The supplied report did not include the first failing loop-attempt number. No credentials, connection details, hashes, session identifiers or CSRF tokens are recorded here. These are student-reported outcomes, not a rerun by the assistant.

## Root-cause analysis

The guarded integration runner checks that `rate_limits` is empty before the suite. The first integration scenario then submits a successful login, and `src/login.php` calls the `login-ip` limiter before validating the account. The later rate-limit scenario submits from the same local `REMOTE_ADDR` (`127.0.0.1`) but uses a distinct synthetic username. Thus the login-IP counter is shared; the account counter is not.

The app's five-attempt policy is correctly bounded: requests one through five are allowed from a clean bucket and request six returns 429. With one prior successful login already counted, code predicts the fifth loop request will be the sixth IP attempt and return 429. This predicted iteration was not supplied by the student and was not directly observed in this session. The contact limiter uses a separate action key.

## Test correction

- The fixture helper now accepts only the external, non-root `portfolio_test` database.
- Before the rate scenario, the helper deletes only the HMAC-keyed `login-ip` identity for `127.0.0.1` and the relevant test-owned login identities in that verified database. It does not touch production or a student's other database.
- The test assertion reports only attempt number, expected status and received status.
- The contact scenario prepares/cleans its own counter; final cleanup removes UUID-tagged fixture items/messages and test-owned throttling identities, then verifies no test fixtures or rate-limit rows remain.
- Added `npm run test:integration:rate-limit` to run the guarded scenario by itself. `npm run test:integration` runs all three sequentially.

## Verification status

The corrective terminal session did not have `PORTFOLIO_TEST_CONFIG`, `PORTFOLIO_TEST_USERNAME` or `PORTFOLIO_TEST_PASSWORD`; presence was checked without reading values. No MySQL connection was opened. Therefore neither the independent corrected scenario nor the full post-fix integration suite has been rerun. Run the exact secure PowerShell procedure in the [README testing instructions](../../../README.md#automated-testing) against `portfolio_test`; it runs the isolated rate test first, then all three scenarios if the first exits successfully.
