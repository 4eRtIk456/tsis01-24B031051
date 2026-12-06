# Final MySQL Integration Test Results

**Date:** 2026-12-06  
**Environment:** Windows 11, PHP 8.4.28, MySQL, Playwright  
**Database:** Isolated portfolio_test  
**Browser:** Chromium Desktop  
**Workers:** 1

## Execution

`npm.cmd run test:integration`

## Results

| Test scenario | Result | Duration |
|---|---|---|
| Authentication, session regeneration, protected media and logout | PASS | 1.5 s |
| Contact persistence and fixture removal | PASS | 2.5 s |
| Login rate limiting and cleanup | PASS | 730 ms |

Final result: 3 passed (8.1 seconds).

## Rate-limiting regression

The previous run failed because authentication scenarios shared an IP-based rate-limit counter.

After isolating test-owned counters, the first five invalid login attempts returned HTTP 200 and the sixth returned HTTP 429, matching the expected policy.

The test harness also verified that synthetic fixtures and test-owned rate-limit records were removed.

No production security policy was weakened.

## Conclusion

All three isolated MySQL integration scenarios passed after the correction. The previously observed rate-limiting test failure is resolved.

Hosted HTTPS testing, independent human testing and performance verification remain separate activities.