# T6 database integration boundary

`MySQL84` was observed running, and PHP reported `pdo_mysql`. However, no verified disposable test database configuration and no test-only credentials were available to this session. The student's configured database was not treated as a test database.

Executed command:

```powershell
npm run test:integration
```

Observed output:

```text
SKIP: integration tests require an external disposable *_test database config and test-only credentials.
```

The full Playwright run also reported 12 skips: three gated integration cases across four browser projects. The integration harness checks for explicit opt-in, an external config path, a non-root database account, required schema and safe fixture state before seeding unique synthetic records. Since the variables were absent, the preflight did not connect to MySQL. No account, contact row, rate-limit row or project item was read, inserted or deleted.

The output above records the earlier T6 environment check. The current rate-limit correction tightens the helper to require the exact database name `portfolio_test`, not any database with a `_test` suffix.

## Student-reported isolated run and preserved rate-limit failure

The student later reported an isolated `portfolio_test` run: authentication/protected media/session regeneration/logout passed; contact persistence passed; the login rate-limit test failed with expected HTTP 200 and received HTTP 429; aggregate result 2 passed and 1 failed in 7.7 seconds. This report is retained at [rate-limit-failure.md](./rate-limit-failure.md). The run's credentials and database contents were not accessed in this session.

The source trace confirms shared state: the successful authentication scenario increments `login-ip` for `127.0.0.1`, and the following rate-limit scenario uses the same address bucket. The rate-limit policy itself correctly allows the first five requests from a clean bucket and rejects the sixth. The test now uses the guarded helper to establish clean test-owned login counters before the rate scenario, records sanitized attempt/status diagnostics, and verifies fixture/throttle cleanup.

The corrective terminal session had none of the required test-only environment variables. The historical pass/fail report and failure evidence remain student-reported; the suite was corrected and subsequently rerun successfully by the student as described below.

## Final corrected isolated run — 2026-12-06

The final supplied integration evidence reports:

- 3 passed (8.1 seconds).
- Authentication, session regeneration, protected media and logout: PASS.
- Contact persistence and fixture removal: PASS.
- Login rate limiting: PASS.
- Attempts 1–5 returned HTTP 200.
- Attempt 6 returned HTTP 429.
- Synthetic fixtures and test-owned rate-limit state were removed.

The sanitized result is recorded in [integration-final-results.md](./integration-final-results.md). The earlier 2-passed/1-failed result is retained unchanged in [rate-limit-failure.md](./rate-limit-failure.md).

## To complete later

Follow the disposable-database instructions in the repository [README](../../../README.md#automated-testing). Use only a separate `portfolio_test` schema and least-privilege app/provisioning accounts. Keep both configs outside the repository and web root, create a unique test-only demo user, and set only the documented `PORTFOLIO_TEST_*` values for the test process. Run `npm run test:integration:rate-limit` first, then `npm run test:integration` only after verifying the DSN points to `portfolio_test`. Do not use the student's existing database or credentials. The harness cleans only UUID-tagged fixtures and relevant test-owned rate-limit identities, then verifies cleanup.

The final isolated database result does not establish hosted HTTPS, InfinityFree configuration, Lighthouse performance or independent human testing.
