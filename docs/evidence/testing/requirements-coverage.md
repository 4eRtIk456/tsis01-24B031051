# T6 requirements coverage and status

`docs/requirements.csv` remains canonical and unchanged. Static checks observed 18 functional requirements, 11 non-functional requirements, 18 user stories and exactly AC-01 through AC-25.

Final reconciled acceptance-criterion status: **19 PASS, 6 PARTIAL, 0 BLOCKED, 0 FAIL** across AC-01 through AC-25. AC-08, AC-10, AC-11, AC-16, AC-21 and AC-25 remain PARTIAL. The PASS total includes the 3 corrected isolated MySQL scenarios and does not include hosted, human or Lighthouse hosted verification.

Status definitions: **PASS** means the specified behavior was directly exercised by a check in this QA work; **PARTIAL** means a related subset passed but a relevant route, environment, engine interaction or failure mode remains unverified; **BLOCKED** means the required configured integration could not safely be run here; **REPORTED PASS** means the student supplied an actual result from a separate run, but it was not independently rerun in this session. A passing test is not a claim that every behavior within an AC is fully accepted.

## Functional requirements

| FR | Acceptance criteria | Status and limits |
|---|---|---|
| FR-01 | AC-01 | PASS — public identity/introduction/portrait checks passed. |
| FR-02 | AC-02 | PASS — approved education content checked. |
| FR-03 | AC-03 | PASS — selected subjects and skill categories checked. |
| FR-04 | AC-04 | PASS — approved activities and achievement checked. |
| FR-05 | AC-05, AC-15 | PASS — team project content, approved screenshots and gallery were checked. |
| FR-06 | AC-06 | PASS — plans section checked. |
| FR-07 | AC-07 | PASS — approved links and privacy notice checked; contact storage is covered separately by FR-18. |
| FR-08 | AC-08 | PARTIAL — public locale rendering and context preservation passed; authenticated routes were not covered in all languages. |
| FR-09 | AC-09, AC-10 | PARTIAL — mobile menu and section links passed; complete keyboard tab order across engines remains pending. |
| FR-10 | AC-11 | PARTIAL — JA/KO public pages and localized 404 were checked; private-page translations need the DB integration run. |
| FR-11 | AC-12 | PASS — language/theme persistence and representative readability checks passed. |
| FR-12 | AC-13, AC-14 | PASS — filters and accessible details dialog passed. |
| FR-13 | AC-15 | PASS — approved gallery and image alternatives passed. |
| FR-14 | AC-16, AC-17 | PARTIAL — reduced motion/content visibility passed; non-blocking behavior of every default animation was not measured. |
| FR-15 | AC-18, AC-19 | PASS — progress, back-to-top and localized 404 return link passed. |
| FR-16 | AC-20, AC-21, AC-22 | PASS for AC-20/22 from final isolated MySQL evidence; AC-21 remains PARTIAL because wrong-password/nonexistent/inactive account variants still need the isolated database. |
| FR-17 | AC-23 | PASS — unauthenticated private-page and private-media requests returned no restricted body. |
| FR-18 | AC-24, AC-25 | PASS for AC-24 from final isolated MySQL evidence; AC-25 remains PARTIAL because a genuine insert failure is not yet exercised. |

| AC | Verification mapping | Status and limits |
|---|---|---|
| AC-01 | `T6-BR-AC01`; `content.spec.js` | PASS — approved introduction, identity and portrait alternative were asserted. |
| AC-02 | `T6-BR-AC02`; `content.spec.js` | PASS — education content and absence of grades/documents were asserted. |
| AC-03 | `T6-BR-AC03`; `content.spec.js` | PASS — subject and technology content without proficiency scores was asserted. |
| AC-04 | `T6-BR-AC04`; `content.spec.js` | PASS — interests and stated achievement were asserted. |
| AC-05 | `T6-BR-AC05`; `content.spec.js`, `projects.spec.js` | PASS — team framing, approved story and all nine contributions were asserted. |
| AC-06 | `T6-BR-AC06`; `content.spec.js` | PASS — plans were asserted as content. |
| AC-07 | `T6-BR-AC07`; `content.spec.js` | PASS — approved public links and privacy content were asserted. |
| AC-08 | `T6-BR-AC08`; `localization.spec.js`, `static-checks.js` | PARTIAL — public locale copy/metadata and reading-context preservation passed; all authenticated/private route messages across every locale were not exercised. |
| AC-09 | `T6-BR-AC09`; `responsive.spec.js` | PASS — 375px overflow, menu and section navigation passed; layout overflow was also checked at 768, 1440 and 1920px. |
| AC-10 | `T6-BR-AC10`; `responsive.spec.js`, `themes-accessibility.spec.js` | PARTIAL — menu Enter/Escape and visible focus passed; WebKit's skip-link check uses programmatic focus before keyboard activation, so its native tab sequence was not established. |
| AC-11 | `T6-BR-AC11`; `localization.spec.js`, `static-checks.js` | PARTIAL — JA/KO public rendering, `lang` values and localized 404 route switching passed; authenticated private-page localization was blocked by the unavailable test database. |
| AC-12 | `T6-BR-AC12`; `themes-accessibility.spec.js`, `localization.spec.js` | PASS — theme and language persistence plus representative contrast pairs in both themes were checked; this is not an exhaustive contrast audit. |
| AC-13 | `T6-BR-AC13`; `projects.spec.js` | PASS — All/Games/Web filtering and the localized empty state were asserted. |
| AC-14 | `T6-BR-AC14`; `projects.spec.js` | PASS — accessible details dialog, Escape close and focus restoration were asserted. |
| AC-15 | `T6-BR-AC15`; `content.spec.js`, `projects.spec.js` | PASS — four approved screenshots, meaningful alternatives and gallery navigation were exercised. |
| AC-16 | `T6-BR-AC16`; `themes-accessibility.spec.js`, `responsive.spec.js` | PARTIAL — default-motion public interactions passed, but there is no dedicated automated measurement proving that every decorative animation never blocks all navigation. |
| AC-17 | `T6-BR-AC17`; `themes-accessibility.spec.js` | PASS — reduced-motion mode minimized computed motion while content remained visible. |
| AC-18 | `T6-BR-AC18`; `projects.spec.js` | PASS — progress updates and back-to-top were exercised. |
| AC-19 | `T6-BR-AC19`; `security-contact.spec.js`, `localization.spec.js` | PASS — actual 404 response, Korean document language, accessible return-home link and successful home navigation were asserted; favicon response was also checked. |
| AC-20 | `integration.spec.js` valid-login case; [final integration results](./integration-final-results.md) | PASS — final isolated `portfolio_test` evidence reports authentication, protected media and session regeneration passing. |
| AC-21 | `T6-PH-AC21`; `security-contact.spec.js` | PARTIAL — malformed/empty inputs produced a safe localized error; valid-format wrong-password, nonexistent and inactive-account database lookups were not run. |
| AC-22 | `T6-PH-AC22`; `session_expiry_test.php`; [final integration results](./integration-final-results.md) | PASS — controlled idle expiry passed and final isolated evidence reports logout/revisit denial passing. |
| AC-23 | `T6-PH-AC23`; `security-contact.spec.js`, `private_media_test.php` | PASS — unauthenticated private-page/media requests returned localized redirects and empty bodies; fixture checks covered missing/invalid private media and guard ordering. |
| AC-24 | `integration.spec.js` synthetic contact case; [final integration results](./integration-final-results.md) | PASS — final isolated evidence reports persistence and fixture removal passing. |
| AC-25 | `T6-BR-AC25`; `security-contact.spec.js` | PARTIAL — invalid fields, missing/invalid CSRF and unavailable-config errors did not claim success; an actual configured database insert failure was not exercised. |

## Non-functional requirements

| NFR | Status | Evidence and remaining limit |
|---|---|---|
| NFR-01 | PASS | `responsive.spec.js`: no horizontal overflow at 375, 768, 1440 and 1920 CSS pixels. |
| NFR-02 | PARTIAL | Semantic landmarks, skip link, focus, forms, alternatives and representative contrast were exercised. No complete WCAG audit or independent keyboard review was performed. |
| NFR-03 | PASS | Navigation and language-switch context are exercised on desktop/mobile emulation. |
| NFR-04 | PARTIAL | Approved-link/content and asset checks passed; no exhaustive sensitive-data scan of every repository artifact was performed. |
| NFR-05 | PARTIAL | Local headers, CSRF rejection, input validation and access denial passed. Final isolated evidence reports bounded login throttling and fixture cleanup passing. Hosted login/throttling and config denial were observed; Hosted Secure/HttpOnly/SameSite flags passed; redirect, raw headers and genuine insert failure remain pending. |
| NFR-06 | PASS | Local Lighthouse mobile-emulation audit scored Performance 85, exceeding the required 80; this is not hosted or physical-device performance evidence. |
| NFR-07 | PARTIAL | Locale/marker and source-file separation checks passed; no full maintainability review was performed. |
| NFR-08 | PARTIAL | Public tests passed in Chromium, Firefox and WebKit, with Chromium mobile emulation; physical devices, hosted public locale/menu/gallery checks are student-reported; full matrix and physical devices pending. |
| NFR-09 | PARTIAL | Local 404, unavailable-backend and private-media fixture paths were checked; hosted public page and 404 were observed; backup/recovery and exhaustive failure checks pending. |
| NFR-10 | PASS | Reduced-motion behavior and content visibility were tested in all browser projects. |
| NFR-11 | PARTIAL | Cookie flags, unauthorized access and idle expiry were checked; final isolated evidence reports session rotation and logout passing. Hosted Secure/HttpOnly/SameSite flags passed and Sign out was confirmed; HTTP redirect, raw headers and complete hosted session lifecycle remain unverified. |

No whole-project acceptance claim is made. Full pending cases and safe setup conditions are in [pending-tests.md](./pending-tests.md) and [database-integration-results.md](./database-integration-results.md).

## T8 supplement

The T6 baseline remains 19 PASS / 6 PARTIAL. Hosted manual results add evidence for AC-01, AC-20, AC-22, AC-24 and public interaction checks; hosted cookie evidence is recorded under NFR-05 and NFR-11, which remain PARTIAL for the unverified security aspects. No partial AC is promoted merely from a broad checklist. See `../deployment/hosted-verification.md`.
