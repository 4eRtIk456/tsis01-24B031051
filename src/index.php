<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/header.php';
?>
    <main id="main-content">
        <section class="hero section-wrap" id="intro" data-section="intro" aria-labelledby="intro-title">
            <div class="hero-copy">
                <p class="eyebrow"><?= e(t('intro.eyebrow')) ?></p>
                <h1 id="intro-title">
                    <span><?= e(t('intro.name')) ?></span>
                    <span class="hero-nickname"><?= e(t('intro.nickname')) ?></span>
                </h1>
                <p class="hero-summary"><?= e(t('intro.summary')) ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects"><?= e(t('intro.project_link')) ?><span aria-hidden="true"> ↗</span></a>
                    <a class="text-link" href="#contact"><?= e(t('intro.contact_link')) ?></a>
                </div>
                <p class="hero-index"><span aria-hidden="true">01</span> <?= e(t('intro.focus')) ?></p>
            </div>
            <figure class="portrait-frame">
                <span class="portrait-index" aria-hidden="true">4 / 8</span>
                <img
                    src="assets/images/portrait.webp"
                    alt="<?= e(t('alt.portrait')) ?>"
                    width="1200"
                    height="1600"
                    fetchpriority="high"
                >
                <figcaption><?= e(t('intro.portrait_caption')) ?></figcaption>
            </figure>
            <a class="scroll-cue" href="#education"><span aria-hidden="true">↓</span> <?= e(t('intro.scroll')) ?></a>
        </section>

        <section class="content-section section-wrap" id="education" data-section="education" aria-labelledby="education-title">
            <div class="section-heading">
                <p class="eyebrow"><?= e(t('education.eyebrow')) ?></p>
                <h2 id="education-title"><?= e(t('education.title')) ?></h2>
                <p class="section-intro"><?= e(t('education.intro')) ?></p>
            </div>
            <ol class="education-timeline">
                <li class="timeline-entry">
                    <span class="timeline-marker" aria-hidden="true"></span>
                    <p class="timeline-label"><?= e(t('education.current')) ?></p>
                    <h3><?= e(t('education.university')) ?></h3>
                    <p><?= e(t('education.major')) ?></p>
                    <p class="muted-copy"><?= e(t('education.school')) ?></p>
                </li>
                <li class="timeline-entry">
                    <span class="timeline-marker" aria-hidden="true"></span>
                    <p class="timeline-label"><?= e(t('education.previous')) ?></p>
                    <h3><?= e(t('education.gymnasium')) ?></h3>
                    <p><?= e(t('education.gymnasium_detail')) ?></p>
                </li>
            </ol>
        </section>

        <section class="content-section section-wrap" id="subjects" data-section="subjects" aria-labelledby="subjects-title">
            <div class="section-heading">
                <p class="eyebrow"><?= e(t('subjects.eyebrow')) ?></p>
                <h2 id="subjects-title"><?= e(t('subjects.title')) ?></h2>
                <p class="section-intro"><?= e(t('subjects.intro')) ?></p>
            </div>
            <div class="learning-layout">
                <div class="learning-areas">
                    <h3><?= e(t('subjects.areas_title')) ?></h3>
                    <ul class="subject-list">
                        <?php for ($index = 1; $index <= 7; $index++): ?>
                            <li><span aria-hidden="true">0<?= $index ?></span><?= e(t('subject.' . $index)) ?></li>
                        <?php endfor; ?>
                    </ul>
                </div>
                <div class="skill-groups">
                    <h3><?= e(t('skills.title')) ?></h3>
                    <dl class="skill-list">
                        <div>
                            <dt><?= e(t('skills.programming')) ?></dt>
                            <dd><?= e(t('skills.programming_items')) ?></dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.web')) ?></dt>
                            <dd><?= e(t('skills.web_items')) ?></dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.game')) ?></dt>
                            <dd><?= e(t('skills.game_items')) ?></dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.creative')) ?></dt>
                            <dd><?= e(t('skills.creative_items')) ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="content-section project-section section-wrap" id="projects" data-section="projects" aria-labelledby="projects-title">
            <div class="section-heading">
                <p class="eyebrow"><?= e(t('projects.eyebrow')) ?></p>
                <h2 id="projects-title"><?= e(t('projects.title')) ?></h2>
            </div>
            <article class="project-feature">
                <div class="project-copy">
                    <p class="project-index"><?= e(t('projects.index')) ?></p>
                    <h3><?= e(t('projects.name')) ?></h3>
                    <p class="project-meta"><?= e(t('projects.meta')) ?></p>
                    <p class="project-description"><?= e(t('projects.description')) ?></p>
                    <p class="project-team"><?= e(t('projects.team')) ?></p>
                    <ul class="project-tags" aria-label="<?= e(t('projects.technology_label')) ?>">
                        <li>Unity</li>
                        <li>C#</li>
                        <li><?= e(t('projects.in_development')) ?></li>
                    </ul>
                    <a class="button button-primary project-link" href="https://github.com/4eRtIk456/LWBF" target="_blank" rel="noopener noreferrer">
                        <?= e(t('projects.repository')) ?><span aria-hidden="true"> ↗</span>
                    </a>
                </div>
                <div class="project-images" role="group" aria-label="<?= e(t('projects.images_label')) ?>">
                    <figure class="project-image project-image-main">
                        <img
                            src="assets/images/lwbf-menu.webp"
                            alt="<?= e(t('alt.menu')) ?>"
                            width="1280"
                            height="770"
                            loading="lazy"
                        >
                        <figcaption><?= e(t('projects.image_menu')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <img
                            src="assets/images/lwbf-gameplay.webp"
                            alt="<?= e(t('alt.gameplay')) ?>"
                            width="1280"
                            height="715"
                            loading="lazy"
                        >
                        <figcaption><?= e(t('projects.image_gameplay')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <img
                            src="assets/images/lwbf-dialogue.webp"
                            alt="<?= e(t('alt.dialogue')) ?>"
                            width="1019"
                            height="619"
                            loading="lazy"
                        >
                        <figcaption><?= e(t('projects.image_dialogue')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <img
                            src="assets/images/lwbf-forest.webp"
                            alt="<?= e(t('alt.forest')) ?>"
                            width="1094"
                            height="626"
                            loading="lazy"
                        >
                        <figcaption><?= e(t('projects.image_forest')) ?></figcaption>
                    </figure>
                </div>
            </article>
        </section>

        <section class="content-section section-wrap" id="activities" data-section="activities" aria-labelledby="activities-title">
            <div class="section-heading">
                <p class="eyebrow"><?= e(t('activities.eyebrow')) ?></p>
                <h2 id="activities-title"><?= e(t('activities.title')) ?></h2>
                <p class="section-intro"><?= e(t('activities.intro')) ?></p>
            </div>
            <div class="activities-grid">
                <article class="activity-item">
                    <span class="activity-number" aria-hidden="true">01</span>
                    <h3><?= e(t('activities.math_title')) ?></h3>
                    <p><?= e(t('activities.math_text')) ?></p>
                </article>
                <article class="activity-item">
                    <span class="activity-number" aria-hidden="true">02</span>
                    <h3><?= e(t('activities.basketball_title')) ?></h3>
                    <p><?= e(t('activities.basketball_text')) ?></p>
                </article>
                <article class="activity-item">
                    <span class="activity-number" aria-hidden="true">03</span>
                    <h3><?= e(t('activities.music_title')) ?></h3>
                    <p><?= e(t('activities.music_text')) ?></p>
                </article>
                <article class="activity-item">
                    <span class="activity-number" aria-hidden="true">04</span>
                    <h3><?= e(t('activities.games_title')) ?></h3>
                    <p><?= e(t('activities.games_text')) ?></p>
                </article>
            </div>
        </section>

        <section class="content-section plans-section section-wrap" id="plans" data-section="plans" aria-labelledby="plans-title">
            <div class="section-heading">
                <p class="eyebrow"><?= e(t('plans.eyebrow')) ?></p>
                <h2 id="plans-title"><?= e(t('plans.title')) ?></h2>
                <p class="section-intro"><?= e(t('plans.intro')) ?></p>
            </div>
            <ul class="plans-list">
                <li><span aria-hidden="true">↗</span><?= e(t('plans.game')) ?></li>
                <li><span aria-hidden="true">↗</span><?= e(t('plans.fullstack')) ?></li>
                <li><span aria-hidden="true">↗</span><?= e(t('plans.travel')) ?></li>
            </ul>
        </section>

        <section class="content-section contact-section section-wrap" id="contact" data-section="contact" aria-labelledby="contact-title">
            <div class="contact-copy">
                <p class="eyebrow"><?= e(t('contact.eyebrow')) ?></p>
                <h2 id="contact-title"><?= e(t('contact.title')) ?></h2>
                <p><?= e(t('contact.intro')) ?></p>
            </div>
            <ul class="contact-links">
                <li>
                    <a href="https://github.com/4eRtIk456" target="_blank" rel="noopener noreferrer">
                        <span>GitHub</span><span aria-hidden="true">↗</span>
                    </a>
                </li>
                <li>
                    <a href="https://gitlab.com/4eRtIk456" target="_blank" rel="noopener noreferrer">
                        <span>GitLab</span><span aria-hidden="true">↗</span>
                    </a>
                </li>
                <li>
                    <a href="https://github.com/4eRtIk456/LWBF" target="_blank" rel="noopener noreferrer">
                        <span><?= e(t('contact.project_link')) ?></span><span aria-hidden="true">↗</span>
                    </a>
                </li>
            </ul>
        </section>

        <section class="privacy-section section-wrap" id="privacy" data-section="privacy" aria-labelledby="privacy-title">
            <div>
                <p class="eyebrow"><?= e(t('privacy.eyebrow')) ?></p>
                <h2 id="privacy-title"><?= e(t('privacy.title')) ?></h2>
            </div>
            <p class="privacy-copy"><?= e(t('privacy.body')) ?></p>
        </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
