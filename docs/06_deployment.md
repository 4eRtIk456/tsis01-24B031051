# Deployment and launch

## Release record

- Platform: InfinityFree free hosting, Apache/PHP and hosted MySQL.
- Public URL: https://4ertik-portfolio.42web.io/
- Repository: https://github.com/4eRtIk456/tsis01-24B031051
- Launch date: 2026-12-06 (student-observed, UTC+5).
- Deployment method: File Manager and FTP over explicit TLS (FileZilla).
- Release tag: `v1.0` is planned; final 40-character SHA is to be obtained from `git rev-parse v1.0` after the final commit. The supplied archive's main ref was `d9a2c1ad6b6137524a824cf5ed5210eddd3a4297`, **not** the final release SHA.

## Actual deployment procedure

1. Created the free InfinityFree site; uploaded the contents of `src/` to the main `htdocs/` directory. Public portfolio rendered successfully.
2. Created a separate hosted database and imported `database/schema.sql` (users, demo_items, contact_messages, rate_limits). Provisioned a harmless demo account using a locally generated PHP password hash and three synthetic text items. No registration or real private documents were added.
3. File Manager refused uploads outside `htdocs`. An additional domain was attempted; FTP reported transfer success but the test file did not persist next to its `htdocs`. Retained the original domain. Transient openresty 502 responses occurred during checks and later recovered; the exact host cause was not diagnosed.
4. Created `htdocs/_private/.htaccess` containing `Require all denied`. A harmless text probe returned 403 on direct access; PHP read it internally. Direct access to a dummy PHP config was subsequently reported as 403. A guard in the config rejects execution unless `PORTFOLIO_CONFIG_LOADER` is defined by the loader.
5. Adapted `src/includes/db.php` to retain the original external `PORTFOLIO_CONFIG` mechanism and add a restricted non-CLI fallback for `htdocs/_private/private_config.php`. It checks the exact denial directive, real path and readability before loading. The real config was created outside local Git and uploaded securely to the guarded directory. No config values appear in this repository. The non-secret deny file is tracked to make the deployment structure reproducible.
6. Rechecked PHP lint for `db.php`, six media regressions, one session-expiry regression and eight static checks; all passed after the adaptation. The student successfully signed in on the hosted site, saw three demo cards, and confirmed contact persistence and rate-limiting feedback.

## Hosted test evidence

See `docs/evidence/deployment/hosted-verification.md` for exact provenance and status. The contact success, sanitized database query and throttling screenshots are retained in that directory. Student checklist additionally reports locale switching, theme, mobile navigation, gallery, private revisit denial and 404 working. Sign out was explicitly confirmed in a subsequent student message. The student also marked diagnostic cleanup complete. These are student manual observations, not a newly executed automated hosted test suite.

### Hosted session-cookie verification — 2026-12-06

Chrome DevTools Application > Cookies on the authenticated hosted site showed the following:

| Cookie | Secure | HttpOnly | SameSite | Path | Result |
| --- | --- | --- | --- | --- | --- |
| PHPSESSID | Yes | Yes | Strict | `/` | PASS |
| portfolio_language | Yes | Yes | Lax | `/` | PASS |

Evidence: [hosted-secure-cookies.png](./evidence/deployment/hosted-secure-cookies.png). Only the attributes are retained; all values and restricted page content are excluded. Sign out was confirmed by the student; private revisit denial was reported in the earlier checklist. This establishes browser-observed cookie flags, not an exhaustive production security audit. The HTTP-to-HTTPS redirect and raw production headers still need independent verification.

## Design deviation and trade-off

The preferred external config could not be deployed using the tested free-host paths. The guarded PHP config under `htdocs/_private/` is an explicit exception, not equivalent to outside-web-root storage. The `.htaccess` rule and PHP guard reduce accidental HTTP exposure; presence of the directive does not prove Apache applies it in every environment. Check both HTTP and HTTPS with harmless probes before enabling or redeploying credentials; confirm 403, remove diagnostic files, and never upload a secret if the denial fails. Retain the original external-config strategy for local/test environments. If host protection changes, disable backend features and rotate potentially exposed credentials. The hosting DB account has provider-assigned permissions; least privilege was not independently verified. The protected configuration is not in the release archive.

## Retention and operations

Only the owner reviews contact rows via private phpMyAdmin. Manual target: delete messages older than 30 days. Review counts before deletion; use a selected database, review the date basis and execute a targeted deletion only when appropriate. Example procedure (not executed as part of this evidence):

```sql
SELECT COUNT(*) FROM contact_messages
WHERE created_at < UTC_TIMESTAMP() - INTERVAL 30 DAY;
-- After confirming server/database time convention and intended scope:
DELETE FROM contact_messages
WHERE created_at < UTC_TIMESTAMP() - INTERVAL 30 DAY;
```

Verify against disposable synthetic fixtures first. Do not expose real messages or public backups. No automatic deletion, scheduled cleanup, or backup restore is claimed. Rate-limit rows have a separate maintenance procedure. No email is sent.

## Remaining verification and release actions

- Hosted cookie attributes passed; separately confirm HTTP-to-HTTPS redirect. Verify production headers, private-media direct denial and authorized media delivery; verify proxy identity rather than trusting forwarded headers.
- Student marked `probe.php` and `config-probe.txt` removal complete; independently confirm the remote listing and that the deny file remains. Do not publish the private configuration or protected data.
- Complete independent usability feedback and remaining negative-account/insert-failure cases if feasible; do not fabricate evidence. Complete hosted per-language and viewport matrix. The local Lighthouse audit is not hosted performance evidence.
- Confirm repository is public, review staged changes/history for secrets, commit, then tag `v1.0` and push it. The actual release SHA belongs in the submission form; no tag has been created here.

## Known limitations

- Independent human usability feedback and teacher checkpoint approvals are not evidenced.
- HTTP-to-HTTPS redirect, raw production headers, proxy identity, authenticated media delivery and full hosted locale/device matrix remain unverified. Hosted cookie attributes were observed and passed.
- Local acceptance coverage is 19 PASS / 6 PARTIAL; database negative-account variants and genuine insert failure are pending.
- InfinityFree runtime config is inside htdocs/_private, guarded by Require all denied and a PHP loader guard; it is excluded from Git. This is a hosting compromise, not outside-web-root storage.
- Contact retention is manual; no automatic deletion or verified backup/recovery run.
- Local Lighthouse mobile emulation only; hosted performance and complete WCAG conformance are not established.
- Database-supplied demo text is not automatically translated; no email delivery.
