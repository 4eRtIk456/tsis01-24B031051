<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/security.php';

$contactStatus = flash_take('contact_status');
require __DIR__ . '/includes/header.php';
?>
    <main id="main-content" tabindex="-1">
        <section class="hero section-wrap" id="intro" data-section="intro" aria-labelledby="intro-title">
            <svg class="hero-motif" viewBox="0 0 640 430" aria-hidden="true" focusable="false">
                <circle class="motif-moon" cx="464" cy="104" r="52"></circle>
                <path class="motif-mountain-back" d="M12 356 155 206l83 86 110-147 270 211v62H12Z"></path>
                <path class="motif-mountain-front" d="m92 365 149-119 93 76 108-111 172 154Z"></path>
                <path class="motif-ground-line" d="M18 380h600"></path>
            </svg>
            <span class="sakura-petal petal-one" aria-hidden="true"></span>
            <span class="sakura-petal petal-two" aria-hidden="true"></span>
            <span class="sakura-petal petal-three" aria-hidden="true"></span>
            <div class="hero-copy">
                <p class="eyebrow"><?= e(t('intro.eyebrow')) ?></p>
                <h1 id="intro-title">
                    <span><?= e(t('intro.name')) ?></span>
                    <span class="hero-nickname"><?= e(t('intro.nickname')) ?></span>
                </h1>
                <p class="hero-tagline"><span class="visually-hidden"><?= e(t('intro.tagline')) ?></span><span data-typed aria-hidden="true"><?= e(t('intro.tagline')) ?></span></p>
                <p class="hero-summary"><?= e(t('intro.summary')) ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects"><?= e(t('intro.project_link')) ?><span aria-hidden="true"> ↗</span></a>
                    <a class="text-link" href="#contact"><?= e(t('intro.contact_link')) ?></a>
                </div>
                <p class="hero-index"><span aria-hidden="true">01</span> <?= e(t('intro.focus')) ?></p>
            </div>
            <figure class="portrait-frame" data-parallax>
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
                            <dd>
                                <ul class="skill-tags">
                                    <?php foreach (explode(' · ', t('skills.programming_items')) as $skill): ?>
                                        <li><?= e($skill) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.web')) ?></dt>
                            <dd>
                                <ul class="skill-tags">
                                    <?php foreach (explode(' · ', t('skills.web_items')) as $skill): ?>
                                        <li><?= e($skill) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.game')) ?></dt>
                            <dd>
                                <ul class="skill-tags">
                                    <?php foreach (explode(' · ', t('skills.game_items')) as $skill): ?>
                                        <li><?= e($skill) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </dd>
                        </div>
                        <div>
                            <dt><?= e(t('skills.creative')) ?></dt>
                            <dd>
                                <ul class="skill-tags">
                                    <?php foreach (explode(' · ', t('skills.creative_items')) as $skill): ?>
                                        <li><?= e($skill) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </dd>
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
            <div class="project-filters" data-project-filters role="group" aria-label="<?= e(t('projects.filters_label')) ?>" hidden>
                <button type="button" class="filter-button is-active" data-project-filter="all" aria-pressed="true"><?= e(t('projects.filter_all')) ?></button>
                <button type="button" class="filter-button" data-project-filter="games" aria-pressed="false"><?= e(t('projects.filter_games')) ?></button>
                <button type="button" class="filter-button" data-project-filter="web" aria-pressed="false"><?= e(t('projects.filter_web')) ?></button>
            </div>
            <p class="empty-state project-empty-state" data-project-empty hidden><?= e(t('projects.empty_web')) ?></p>
            <article class="project-feature" data-project-card data-project-category="games">
                <div class="project-copy">
                    <p class="project-index"><?= e(t('projects.index')) ?></p>
                    <h3><?= e(t('projects.name')) ?></h3>
                    <p class="project-meta"><?= e(t('projects.meta')) ?></p>
                    <p class="project-description"><?= e(t('projects.description')) ?></p>
                    <p class="project-team"><?= e(t('projects.team')) ?></p>
                    <p><?= e(t('projects.story.1')) ?></p>
                    <p><?= e(t('projects.story.2')) ?></p>
                    <p><?= e(t('projects.story.3')) ?></p>
                    <h4><?= e(t('projects.contributions_title')) ?></h4>
                    <ul class="contributions-list">
                        <?php for ($index = 1; $index <= 9; $index++): ?>
                            <li><?= e(t('contribution.' . $index)) ?></li>
                        <?php endfor; ?>
                    </ul>
                    <p class="dialog-team-credit"><?= e(t('projects.team_credit')) ?></p>
                    <ul class="project-tags" aria-label="<?= e(t('projects.technology_label')) ?>">
                        <li>Unity</li>
                        <li>C#</li>
                        <li><?= e(t('projects.in_development')) ?></li>
                    </ul>
                    <div class="project-actions">
                        <button class="button button-secondary" type="button" data-project-dialog-open hidden><?= e(t('projects.details')) ?></button>
                        <a class="button button-primary project-link" href="https://github.com/4eRtIk456/LWBF" target="_blank" rel="noopener noreferrer">
                            <?= e(t('projects.repository')) ?><span aria-hidden="true"> ↗</span>
                        </a>
                    </div>
                </div>
                <div class="project-images" role="group" aria-label="<?= e(t('projects.images_label')) ?>" data-gallery>
                    <figure class="project-image project-image-main">
                        <a class="gallery-trigger" href="assets/images/lwbf-menu.webp" data-gallery-trigger data-gallery-index="0" aria-label="<?= e(t('gallery.open')) ?>: <?= e(t('alt.menu')) ?>">
                            <img src="assets/images/lwbf-menu.webp" alt="<?= e(t('alt.menu')) ?>" width="1280" height="770" loading="lazy">
                        </a>
                        <figcaption><?= e(t('projects.image_menu')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <a class="gallery-trigger" href="assets/images/lwbf-gameplay.webp" data-gallery-trigger data-gallery-index="1" aria-label="<?= e(t('gallery.open')) ?>: <?= e(t('alt.gameplay')) ?>">
                            <img src="assets/images/lwbf-gameplay.webp" alt="<?= e(t('alt.gameplay')) ?>" width="1280" height="715" loading="lazy">
                        </a>
                        <figcaption><?= e(t('projects.image_gameplay')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <a class="gallery-trigger" href="assets/images/lwbf-dialogue.webp" data-gallery-trigger data-gallery-index="2" aria-label="<?= e(t('gallery.open')) ?>: <?= e(t('alt.dialogue')) ?>">
                            <img src="assets/images/lwbf-dialogue.webp" alt="<?= e(t('alt.dialogue')) ?>" width="1019" height="619" loading="lazy">
                        </a>
                        <figcaption><?= e(t('projects.image_dialogue')) ?></figcaption>
                    </figure>
                    <figure class="project-image">
                        <a class="gallery-trigger" href="assets/images/lwbf-forest.webp" data-gallery-trigger data-gallery-index="3" aria-label="<?= e(t('gallery.open')) ?>: <?= e(t('alt.forest')) ?>">
                            <img src="assets/images/lwbf-forest.webp" alt="<?= e(t('alt.forest')) ?>" width="1094" height="626" loading="lazy">
                        </a>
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
                    <div class="activity-art" aria-hidden="true">
                        <svg viewBox="0 0 280 140" focusable="false">
                            <path class="art-grid" d="M24 28h232M24 57h232M24 86h232M24 115h232M52 16v108M104 16v108M156 16v108M208 16v108" />
                            <path class="art-axis" d="M30 112h220M38 120V20" />
                            <path class="art-accent" d="m43 101 42-25 34 12 38-41 31 16 42-39" />
                            <circle class="art-point" cx="85" cy="76" r="4" />
                            <circle class="art-point" cx="157" cy="47" r="4" />
                            <circle class="art-point" cx="230" cy="24" r="4" />
                        </svg>
                        <span class="activity-number">01</span>
                    </div>
                    <div class="activity-copy">
                        <h3><?= e(t('activities.math_title')) ?></h3>
                        <p><?= e(t('activities.math_text')) ?></p>
                    </div>
                </article>
                <article class="activity-item">
                    <div class="activity-art" aria-hidden="true">
                        <svg viewBox="0 0 280 140" focusable="false">
                            <circle class="art-ball" cx="140" cy="70" r="48" />
                            <path class="art-ball-line" d="M92 70h96M140 22c19 22 19 74 0 96m0-96c-19 22-19 74 0 96M104 39c20 17 52 17 72 0m-72 62c20-17 52-17 72 0" />
                            <path class="art-accent" d="M35 116h210" />
                        </svg>
                        <span class="activity-number">02</span>
                    </div>
                    <div class="activity-copy">
                        <h3><?= e(t('activities.basketball_title')) ?></h3>
                        <p><?= e(t('activities.basketball_text')) ?></p>
                    </div>
                </article>
                <article class="activity-item">
                    <div class="activity-art" aria-hidden="true">
                        <svg viewBox="0 0 280 140" focusable="false">
                            <path class="art-accent" d="M25 74h34l15-34 25 65 21-48 19 31 18-51 22 68 18-39 16 22h42" />
                            <circle class="art-point" cx="74" cy="40" r="4" />
                            <circle class="art-point" cx="199" cy="88" r="4" />
                            <path class="art-note" d="M229 37V18l24-5v21m-24-9 24-5" />
                            <ellipse class="art-point" cx="224" cy="39" rx="6" ry="4" />
                            <ellipse class="art-point" cx="248" cy="34" rx="6" ry="4" />
                        </svg>
                        <span class="activity-number">03</span>
                    </div>
                    <div class="activity-copy">
                        <h3><?= e(t('activities.music_title')) ?></h3>
                        <p><?= e(t('activities.music_text')) ?></p>
                    </div>
                </article>
                <article class="activity-item">
                    <div class="activity-art" aria-hidden="true">
                        <svg viewBox="0 0 280 140" focusable="false">
                            <path class="art-controller" d="M77 43h126c11 0 20 8 23 19l11 39c3 12-10 21-20 13l-26-20H89l-26 20c-10 8-23-1-20-13l11-39c3-11 12-19 23-19Z" />
                            <path class="art-controller-line" d="M91 62v30m-15-15h30" />
                            <circle class="art-point" cx="184" cy="70" r="5" />
                            <circle class="art-point" cx="203" cy="84" r="5" />
                            <path class="art-accent" d="M34 118h212" />
                        </svg>
                        <span class="activity-number">04</span>
                    </div>
                    <div class="activity-copy">
                        <h3><?= e(t('activities.games_title')) ?></h3>
                        <p><?= e(t('activities.games_text')) ?></p>
                    </div>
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
                    <a href="https://steamcommunity.com/id/4ertik666/" target="_blank" rel="noopener noreferrer">
                        <span>Steam</span><span aria-hidden="true">↗</span>
                    </a>
                </li>
                <li>
                    <a href="https://github.com/4eRtIk456/LWBF" target="_blank" rel="noopener noreferrer">
                        <span><?= e(t('contact.project_link')) ?></span><span aria-hidden="true">↗</span>
                    </a>
                </li>
            </ul>
            <div class="contact-form-panel">
                <h3><?= e(t('contact.form_title')) ?></h3>
                <p class="form-note"><?= e(t('contact.form_note')) ?></p>
                <?php if (!$backendAvailable): ?>
                    <p class="notice notice-warning" role="status"><?= e(t('contact.backend_unavailable')) ?></p>
                <?php endif; ?>
                <?php if ($contactStatus !== null): ?>
                    <p class="notice <?= $contactStatus === 'success' ? 'notice-success' : 'notice-warning' ?>" role="<?= $contactStatus === 'success' ? 'status' : 'alert' ?>">
                        <?= e(t('contact.status.' . $contactStatus)) ?>
                    </p>
                <?php endif; ?>
                <form
                    class="stacked-form contact-form"
                    method="post"
                    action="<?= e(route_url('contact.php', $locale)) ?>"
                    data-contact-form
                    data-required-message="<?= e(t('form.error.required')) ?>"
                    data-email-message="<?= e(t('form.error.email')) ?>"
                    data-length-message="<?= e(t('form.error.length')) ?>"
                >
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <label for="contact-name"><?= e(t('contact.name')) ?> <span><?= e(t('contact.optional')) ?></span></label>
                    <input id="contact-name" name="name" type="text" maxlength="80" autocomplete="name" data-max-length="80">
                    <label for="contact-email"><?= e(t('contact.email')) ?></label>
                    <input id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" required data-max-length="254">
                    <label for="contact-message"><?= e(t('contact.message')) ?></label>
                    <textarea id="contact-message" name="message" minlength="1" maxlength="2000" rows="5" required data-max-length="2000"></textarea>
                    <div class="honeypot-field" aria-hidden="true">
                        <label for="contact-website"><?= e(t('contact.honeypot')) ?></label>
                        <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <p class="form-note"><?= e(t('contact.privacy_note')) ?></p>
                    <button class="button button-primary" type="submit"><?= e(t('contact.submit')) ?></button>
                </form>
            </div>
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
