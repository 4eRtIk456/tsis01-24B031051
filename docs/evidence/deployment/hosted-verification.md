# Hosted verification — 2026-12-06

**Evidence origin:** student-provided browser screenshots, phpMyAdmin screenshots, Chrome DevTools cookie attributes and the student's selections in the hosted acceptance checklist. Not an independently executed hosted browser suite.

| Check | Observed outcome | Evidence |
| --- | --- | --- |
| Public homepage | Rendered on the InfinityFree domain; later recovered from a 502 response. | Student screenshot and checklist in conversation |
| Hosted DB/schema | Four CREATE TABLE statements imported successfully. | Student phpMyAdmin screenshot in conversation |
| Authentication | Authorized demo session displayed three synthetic text cards. | Student screenshot in conversation (restricted card content not copied into public report) |
| Contact | Success feedback; one matching synthetic record with ID 1, test@example.com, name Test Visitor, database time 2026-12-06 02:57:42 (DB timezone not verified). | hosted-contact-success.png; hosted-contact-database.png (cropped to remove hosting identifiers) |
| Throttling | Login UI displayed a 15-minute restriction message. Exact hosted attempt number/HTTP status not captured. | hosted-rate-limit.png |
| Config protection | TXT and dummy PHP direct requests reported 403; diagnostic PHP read marker PRIVATE_CONFIG_OK. | Student screenshots and reported 403 in conversation |
| Public controls | Student marked five-language switching, light/dark themes, mobile menu and gallery as working. | Student checklist selections; no separate per-locale/viewport log |
| Logout/revisit | Student explicitly confirmed Sign out works on 2026-12-06 and previously marked private-page denial after logout in the hosted checklist. | Student checklist selections; no separate HTTP log |
| Hosted cookie attributes | PHPSESSID: Secure, HttpOnly, SameSite=Strict, Path=/; portfolio_language: Secure, HttpOnly, SameSite=Lax, Path=/. | hosted-secure-cookies.png (cookie values and protected page cropped/redacted) |
| Diagnostic cleanup | Student marked removal of probe.php and config-probe.txt in the deployment checklist. | Student checklist; no independent remote file listing |
| 404 | Student marked not-found response as returning 404; localized page visible earlier. | Student checklist and screenshot; raw response headers not supplied |

Pending: HTTP-to-HTTPS redirect, production response headers, hosted unauthorized media response and authorized binary delivery, complete hosted language/device/path matrix and genuine independent reviewer feedback. Hosted login throttling alone does not establish exact threshold or REMOTE_ADDR/proxy identity. No production secrets or test credentials are included.
