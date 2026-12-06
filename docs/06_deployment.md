# Deployment and launch

## T8 prioritized checklist

1. Create or verify the InfinityFree account and HTTPS support.
2. Confirm the host PHP/PDO/MySQL versions and private environment/config mechanism.
3. Upload only the contents of `src/` to `htdocs/`; keep repository, database, config and development files outside the public directory.
4. Create a separate hosted MySQL database and import `database/schema.sql`.
5. Generate a private runtime config outside `htdocs` if supported. Otherwise, keep backend features disabled and document the limitation for student review.
6. Provision a harmless demo account with synthetic demo items only; never add credentials or messages to evidence.
7. Verify hosted login, session rotation, logout, protected pages/media and direct unauthorized URLs.
8. Verify contact persistence, validation, CSRF, unavailable-storage behavior and one actual insert-failure-safe response.
9. Verify InfinityFree HTTPS redirects, cookie `Secure/HttpOnly/SameSite` attributes and HSTS only after stable HTTPS is confirmed.
10. Verify the actual `REMOTE_ADDR`/proxy behavior for rate limiting before changing code.
11. Run a manual 30-day contact deletion procedure against synthetic old rows and document the responsible owner action; do not claim automatic deletion.
12. Capture only sanitized hosted screenshots/logs and update release documentation.
13. Complete `submission.json` with the verified public URL and known limitations; do not invent release information.
14. Record independent human usability feedback if genuinely obtained.
15. Do not commit, push, deploy, create the release tag or submit automatically.

## Hosting platforms

InfinityFree is the planned platform. No hosted result is claimed in the current release candidate.

## Public URL

Pending T8 verification.

## Release tag

Pending publication; the repository has no authorized release tag in this task.

## Launch date

Pending T8.

## Screenshots

Add only sanitized, verified hosted screenshots after deployment.

## Checks on hosted site

- HTTPS and redirect behavior.
- Session-cookie attributes.
- Login/session/logout/protected media.
- Contact persistence and failure handling.
- Custom 404 and private direct URLs.
- Hosted rate-limit behavior and address identity.
- Responsive and localized public routes.
- Lighthouse/physical-device checks if the student chooses to record them.

## Hosting limitations

InfinityFree may not support the current external runtime-config mechanism. If it cannot provide a private, web-root-excluded config path, leave login/contact/backend features disabled and record that limitation rather than exposing credentials.

