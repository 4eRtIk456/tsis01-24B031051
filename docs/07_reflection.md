# Reflection (400-600 words)

## From first prompt to launch

I started this project with the goal of presenting my education, skills, interests and game development experience in a personal portfolio. At first, I was focused mainly on the appearance of the website. The assignment made me treat it as a software engineering project instead of a single design task. I defined functional and non-functional requirements, user stories, acceptance criteria and several iterations before asking GitHub Copilot to generate the first usable implementation. I kept that version as evidence so I could compare it with later changes.

The portfolio developed into a multilingual PHP website with five interface languages, light and dark themes, responsive navigation, a project gallery and a real MySQL backend. The featured project, Little Witch in Big Forest, is a team game, so I described my individual contribution rather than taking credit for the entire project. I used the approved portrait and screenshots, avoided publishing private contact information and documented the sources and permissions of reused components. The privacy notice explains that the contact form stores messages rather than sending email.

## What I verified

Working with Copilot helped me generate code quickly, but I learned that a plausible AI response is not proof that the implementation works. For example, the first Secret Area displayed broken images for database records without image data. I confirmed the problem manually, preserved the evidence and used a focused debugging prompt to correct the rendering logic. Another problem was a failed rate-limiting integration test. The cause was shared test state rather than a confirmed weakness in the application's security policy. Isolating the test-owned counters allowed the three MySQL scenarios to pass without weakening the protection.

The final local public browser run passed 128 executions across four browser configurations. The separate database integration suite passed three scenarios in 8.1 seconds, and the local Lighthouse mobile audit scored 85 for Performance and 100 in the other three categories. I also ran PHP regression and static checks. These results are useful but do not demonstrate complete accessibility compliance or exhaustive coverage of every failure mode.

## Remaining limitations

Deployment was the most difficult part because the free hosting environment did not behave like my local Windows setup. Attempts to store the configuration outside the public directory were unsuccessful. I therefore tested a protected directory, checked that direct requests were denied and adapted the configuration loader while keeping the local mechanism. This is a compromise with residual risk, not the same as storage outside the web root. On InfinityFree, I verified successful login, the demonstration cards, contact-message persistence and sign-out. Chrome DevTools showed Secure and HttpOnly cookies, with Strict for the session and Lax for the language preference. I learned to preserve only cookie attributes, never values, in evidence. Independent user feedback, redirect and other hosted security checks, and operational retention verification still need evidence.

## Next improvement

My next priority is to complete the remaining hosted and independent usability checks, especially keyboard navigation, HTTPS redirects and the contact failure cases. I would also prefer an environment that supports a truly external secret store and a more reliable retention procedure. This project taught me that AI-assisted development requires clear requirements, small changes, reproducible tests and honest documentation. I am responsible for the final decisions, including rejecting a blanket license for materials whose rights differ and choosing a manual retention process instead of adding unsupported automation.
