# Requirements baseline

**Project:** 4ertik — Personal Portfolio  
**Status:** Draft baseline for student confirmation; teacher approval not yet evidenced.  
**Scope date:** 2026-12-06 (UTC+5).

## Target audience

- Recruiters and internship reviewers looking for evidence of software and game development skills.
- University instructors and peers evaluating learning, projects and engineering practice.
- Visitors interested in the owner's creative work and hobbies, including multilingual and mobile users.

## User goals

- Understand the owner's academic background, selected subjects, skills and aspirations.
- Explore the ongoing team game project and approved creative materials.
- Navigate efficiently, choose a language and theme, and use accessible contact options.
- Allow an authorized demonstration user to view safe restricted content without exposing private data.

Success is defined by the acceptance criteria in `requirements.csv` and executed tests, not by the visual design alone.

## Scope

A responsive single-page portfolio with Japanese-inspired minimalism, neutral and muted lavender colors, light/dark themes, and separate server-protected demo pages. The mandatory content markers are `intro`, `education`, `subjects`, `activities`, `projects`, `plans`, `contact`, and `privacy`. Skills and achievements may use additional sections or be grouped under these markers.

**Content baseline:** public name/nickname; KBTU and Gymnasium No. 111; selected subjects and skill categories; LWBF (ongoing team project); mathematics achievement, basketball, music, guitar and gaming interests; future game development and full-stack learning; approved professional links and privacy notice. Statements are supplied by the student and require final accuracy review. Project contribution details, approved portrait and gallery assets are pending. Do not publish grades or exact private contacts. The Telegram contact has conflicting public/private instructions and is omitted pending explicit resolution.

**Languages:** Kazakh (`kk`), Russian (`ru`) and English (`en`) are mandatory; Japanese (`ja`) and Korean (`ko`) are selected optional languages. English is the proposed default. Every supported language must include complete essential content, navigation, controls, error messages and metadata. Language and theme preferences are stored locally without personal identifiers.

**Planned enhancements:** light/dark modes, education timeline, project filtering and accessible details, creative gallery, skill cards, mobile menu, scroll effects, reduced-motion support, progress indicator, back-to-top control, original favicon/logo, localized 404, functional contact form, server-side authentication and restricted demo content. The demo account must not access contact submissions or administrative functions. Contact messages are proposed to be stored in a private database for owner review via the hosting control panel, without promising email delivery; the privacy notice must state purpose and a proposed 30-day retention period with an owner deletion procedure.

**Candidate architecture (not finalized):** semantic HTML/CSS and JavaScript, PHP for server-side operations, MySQL for demo authentication/contact data, translation resources separate from presentation, Playwright for suitable automated browser tests. No dependency on a paid hosting or coding subscription. VS Code with an AI coding assistant is a proposed workflow, not yet a recorded implementation tool.

### Functional requirements

- **FR-01** — Display a truthful introduction and an approved public portrait.
- **FR-02** — Present KBTU education, major and previous school without grades or documents.
- **FR-03** — Present selected subjects and categorized technical skills without invented proficiency scores.
- **FR-04** — Present hobbies, extracurricular activities and achievements.
- **FR-05** — Present the LWBF team project with safe links, verified contribution details and approved media when available.
- **FR-06** — Present future study and career plans.
- **FR-07** — Provide professional contact links and a short privacy statement.
- **FR-08** — Switch all essential content, controls, validation messages and metadata among Kazakh, Russian and English on every main page.
- **FR-09** — Navigate the single-page portfolio via section links and an accessible mobile menu.
- **FR-10** — Provide complete Japanese and Korean translations.
- **FR-11** — Switch between light and dark themes and persist language and theme preferences locally.
- **FR-12** — Filter project cards and open accessible project details.
- **FR-13** — Display an approved creative gallery and categorized skill cards.
- **FR-14** — Provide restrained scroll reveals, typing, optional decorative parallax/particles, hover effects and theme transitions.
- **FR-15** — Provide scroll progress, a back-to-top control, an original favicon/logo and a helpful localized not-found page.
- **FR-16** — Authenticate a pre-provisioned demo user on the server and support logout.
- **FR-17** — Restrict access to demo content and associated restricted assets through server-side checks.
- **FR-18** — Accept validated contact messages on the server, store them privately for owner review and report actual submission status.

### Non-functional requirements

- **NFR-01** — Responsive: no horizontal overflow at 375 CSS px; readable layouts at 375, 768 and 1440 px.
- **NFR-02** — Accessibility: semantic landmarks, meaningful image alt, visible focus, keyboard controls, labeled forms and contrast of at least 4.5:1 for normal text and 3:1 for large text.
- **NFR-03** — Usability: consistent navigation, understandable language labels and clear feedback without losing the current section.
- **NFR-04** — Privacy: no phone number, address, grades, private identifiers, documents or private photos on public pages or in the public repository; only approved public content.
- **NFR-05** — Security: HTTPS, no committed secrets, server-side validation, escaped output, parameterized database queries, CSRF protection and bounded login/contact attempts.
- **NFR-06** — Performance: optimize images and defer noncritical assets; target Lighthouse mobile performance >= 80 on a recorded local Chromium run, with any shortfall documented.
- **NFR-07** — Maintainability: separate content/translations, styles and behavior; use stable IDs, clear naming and documented setup.
- **NFR-08** — Compatibility: core flows work in Chromium and Firefox; hosted mobile and desktop checks cover all supported languages.
- **NFR-09** — Dependability: helpful error responses, no broken essential links or missing assets; recover source from Git and document database backup procedure.
- **NFR-10** — Motion: honor prefers-reduced-motion and keep all essential content usable without animation.
- **NFR-11** — Authentication: password hashing, secure HttpOnly SameSite session cookies over HTTPS, session ID rotation on login, server-side logout and no access by direct URL without authentication.

### User stories and acceptance criteria

The CSV is the canonical machine-readable baseline. Stable IDs link each story to its functional requirement and every acceptance criterion to its story.


**US-01 (FR-01)** — As a visitor, I want to see who the portfolio owner is so that I understand its purpose.

- AC-01: Given the home page, When it opens, Then the name or nickname, introduction and approved public portrait with alternative text are shown.

**US-02 (FR-02)** — As a recruiter, I want to see education so that I can understand the student’s background.

- AC-02: Given the education section, When I read it, Then KBTU, the major and Gymnasium No. 111 are shown without grades or documents.

**US-03 (FR-03)** — As a recruiter, I want to explore learning and skills so that I can identify relevant knowledge.

- AC-03: Given the learning section, When I browse it, Then the selected subjects and skill categories are visible without fabricated percentages.

**US-04 (FR-04)** — As a visitor, I want to discover interests and achievements so that I understand the person beyond coding.

- AC-04: Given the activities section, When I read it, Then basketball, music, guitar, games and the stated math achievement are represented accurately.

**US-05 (FR-05)** — As a recruiter, I want to view the game project so that I can explore relevant work.

- AC-05: Given the projects section, When I view LWBF, Then it is identified as an ongoing team project and its approved repository link opens correctly.

**US-06 (FR-06)** — As a visitor, I want to learn about future goals so that I understand the owner’s direction.

- AC-06: Given the plans section, When I read it, Then game development, full-stack learning and travel goals are presented as aspirations.

**US-07 (FR-07)** — As a visitor, I want safe contact options so that I can reach the owner without unnecessary disclosure.

- AC-07: Given the contact and privacy sections, When I inspect them, Then approved professional links and the privacy notice appear without a phone number or private contact details.

**US-08 (FR-08)** — As a multilingual visitor, I want to select a required language so that I can read the portfolio.

- AC-08: Given each main page, When I select KK, RU or EN, Then essential text, labels, validation messages, metadata and html lang match the selected language without losing context.

**US-09 (FR-09)** — As a mobile visitor, I want usable navigation so that I can reach any section.

- AC-09: Given a 375 px viewport, When I use the mobile menu and section links, Then I reach the correct sections without horizontal overflow.
- AC-10: Given keyboard-only navigation, When I tab through controls, Then focus is visible and I can activate the menu and links.

**US-10 (FR-10)** — As a Japanese or Korean reader, I want an additional language so that I can read the same content.

- AC-11: Given each main page, When I select JP or KR, Then all essential content and controls are translated and html lang is ja or ko respectively.

**US-11 (FR-11)** — As a returning visitor, I want my language and theme preferences retained so that the site feels consistent.

- AC-12: Given any supported language and theme, When I change them and reload, Then the selected preferences persist and the theme remains readable.

**US-12 (FR-12)** — As a visitor, I want to filter projects and inspect details so that I can find relevant work.

- AC-13: Given approved project cards, When I choose a category, Then only matching cards appear or a localized empty state is shown.
- AC-14: Given a project card, When I open and close its details using keyboard or pointer, Then focus is managed and the current page context is retained.

**US-13 (FR-13)** — As a visitor, I want to view creative work and skills so that I can understand the owner’s interests.

- AC-15: Given approved creative items, When I open the gallery, Then the items have meaningful alternative text and no private media is exposed.

**US-14 (FR-14)** — As a motion-sensitive visitor, I want a comfortable experience so that I can read the site.

- AC-16: Given default motion settings, When I scroll, Then decorative animations never block content or navigation.
- AC-17: Given reduced motion is enabled, When I open the site, Then nonessential motion is disabled or minimized and all content remains accessible.

**US-15 (FR-15)** — As a visitor, I want orientation and error recovery so that I can navigate confidently.

- AC-18: Given a long page, When I scroll and activate back-to-top, Then progress updates and the page returns to the top.
- AC-19: Given an unknown public path, When I open it, Then a helpful localized not-found response offers a working return-home link; a valid page has its own favicon.

**US-16 (FR-16)** — As a demo user, I want secure login and logout so that I can access restricted content.

- AC-20: Given valid provisioned demo credentials, When I submit the login form over HTTPS, Then a fresh authenticated session is established and the demo area opens.
- AC-21: Given invalid or empty credentials, When I submit login, Then a localized safe error appears and no authenticated session is created.
- AC-22: Given an authenticated session, When I log out and revisit the protected URL, Then access is denied and protected content is not returned.

**US-17 (FR-17)** — As the site owner, I want protected resources inaccessible to unauthorized users so that access control is real.

- AC-23: Given a visitor without a valid session, When they request protected pages or restricted asset URLs directly, Then the server rejects access without returning restricted content.

**US-18 (FR-18)** — As a visitor, I want to submit a contact message so that I can contact the owner directly.

- AC-24: Given a valid contact message and CSRF token, When I submit the form, Then the server stores one message privately and confirms success only after successful storage.
- AC-25: Given invalid fields, a missing CSRF token or storage failure, When I submit the form, Then the server rejects or safely reports failure without a false success message or exposing internals.

## Constraints

- Course deadline: 6 December 2026, 23:59 (UTC+5), according to the Submission Guide.
- Public GitHub repository from the course template; regular meaningful commits; exact required file names and UTF-8.
- Deploy to InfinityFree using a free subdomain and HTTPS; no purchase of hosting, domain or vibe-coding subscription.
- Required selectors: `data-testid="lang-kk"`, `data-testid="lang-ru"`, `data-testid="lang-en"` on every main page; `data-testid="menu"` if selectors are in the mobile menu. Use the eight required `data-section` values, UTF-8, viewport metadata and meaningful titles.
- At least 12 executed tests, every AC mapped to a test; include manual testing with another person, automated checks where suitable, hosted desktop/mobile language checks and security review.
- At least six genuine AI exchanges; preserve exact initial implementation prompt and first usable output. Record real teacher supervision status only. Review decisions must include at least three accepted, one corrected and one rejected recommendation supported by evidence.
- Final submission must include the five specified files, completed `submission.json`, tag `v1.0` and the full 40-character SHA in Microsoft Forms. Test credentials only through the form, never the repository.

## Risks

| ID | Risk | Impact | Mitigation |
|---|---|---|---|
| RK-01 | Short deadline and optional scope | High | Deliver mandatory core first; timebox extras and document any unfinished features truthfully. |
| RK-02 | Incomplete or inaccurate translations | High | Shared keys, missing-key checks, review required languages first and check CJK rendering. |
| RK-03 | Oversharing, unlicensed media or inaccurate claims | High | Approve public inventory, omit grades/private contacts, track licenses and verify team contribution. |
| RK-04 | Authentication bypass or secret exposure | High | Server guard on every protected resource, hashed passwords, secure sessions, CSRF, rate limits, private configuration and history review. |
| RK-05 | Contact spam or data leakage | High | Minimize fields, validate on server, bound submissions, keep messages out of demo account, limit retention and test failure paths. |
| RK-06 | Hosting constraints or HTTPS delay | High | Create free hosting early; test PHP/MySQL, HTTPS and actual browser behavior; document deployment failures. |
| RK-07 | Animation overhead or inaccessible controls | Medium | Reduced motion, keyboard tests, optimize images, check layout and performance. |
| RK-08 | Missing teacher/user testing evidence | High | Request real feedback early; record pending/not held if unavailable; never invent evidence. |
| RK-09 | Limited project/media availability | Medium | Use only approved assets and verified claims; defer unapproved gallery items rather than fabricate. |

## Exclusions

- Paid custom domain, paid hosting or paid AI subscription purchases.
- Public account registration, payments, social network features and admin dashboard for visitors.
- Real private photos, phone numbers, addresses, grades, documents, credentials and other sensitive data in the public repository.
- Public access to contact submissions; personal Telegram/phone as demo content; fabricated project claims or test evidence.
- Email delivery is not promised by the contact form; actual private storage and truthful status are the baseline proposal.

## Backlog and iterations

| Iteration | Goal | Priority / backlog | Exit criteria |
|---|---|---|---|
| 1 | Baseline and core prototype | High: FR-01–09; NFR-01–04, NFR-07; requirements/content/design, first AI output | Required content and three languages in usable responsive prototype; core AC ready for execution. |
| 2 | Enhancements and server features | Medium/high: FR-10–18; NFR-05, NFR-10–11 | Extra languages, themes, UI effects, secure demo login, restricted content and contact form implemented or explicit limitation recorded. |
| 3 | Quality and launch | High/medium: NFR-06, NFR-08–09; regression, review, hosting and submission | All AC traced to executed tests, hosted checks recorded, real review/reflection and release artifacts prepared. |

Priorities: high = mandatory/core or security/privacy gate; medium = selected enhancement or quality target. Security and privacy criteria remain mandatory if the associated optional feature is enabled. Do not release a vulnerable or cosmetic authentication flow.

### Traceability and supervision

`requirements.csv` lists stable FR/NFR/US/AC IDs. `tests.csv` will be populated after actual execution, with every AC linked at least once; additional NFR/security tests may use blank `ac_id` with the NFR ID in the steps or category. Record actual results, date, evidence and fixes. The planned baseline has not been implemented or tested.

CP-01 (requirements approval) is pending/unverified. Record genuine teacher feedback and resulting baseline/backlog changes in `08_checkpoints.md` after each checkpoint. No approval or feedback is claimed here. The baseline is subject to the student's review before implementation.
