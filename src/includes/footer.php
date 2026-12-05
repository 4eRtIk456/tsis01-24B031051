    <footer class="site-footer">
        <div class="footer-inner">
            <a class="footer-brand" href="<?= e(route_url('index.php', $locale, 'intro')) ?>">4ertik<span aria-hidden="true">.</span></a>
            <p><?= e(t('footer.note')) ?></p>
            <a class="back-to-top" href="<?= e(route_url('index.php', $locale, 'intro')) ?>" data-back-to-top>
                <?= e(t('footer.top')) ?> <span aria-hidden="true">↑</span>
            </a>
        </div>
    </footer>
    <dialog class="project-dialog" data-project-dialog aria-labelledby="project-dialog-title">
        <div class="dialog-inner">
            <button class="dialog-close" type="button" data-project-dialog-close aria-label="<?= e(t('dialog.close')) ?>">×</button>
            <p class="eyebrow"><?= e(t('projects.index')) ?></p>
            <h2 id="project-dialog-title"><?= e(t('projects.name')) ?></h2>
            <p><?= e(t('projects.story.1')) ?></p>
            <p><?= e(t('projects.story.2')) ?></p>
            <p><?= e(t('projects.story.3')) ?></p>
            <h3><?= e(t('projects.contributions_title')) ?></h3>
            <ul class="contributions-list">
                <?php for ($index = 1; $index <= 9; $index++): ?>
                    <li><?= e(t('contribution.' . $index)) ?></li>
                <?php endfor; ?>
            </ul>
            <p class="dialog-team-credit"><?= e(t('projects.team_credit')) ?></p>
            <a class="button button-primary" href="https://github.com/4eRtIk456/LWBF" target="_blank" rel="noopener noreferrer">
                <?= e(t('projects.repository')) ?><span aria-hidden="true"> ↗</span>
            </a>
        </div>
    </dialog>
    <dialog class="gallery-dialog" data-gallery-dialog aria-labelledby="gallery-dialog-title">
        <div class="gallery-dialog-inner">
            <h2 class="visually-hidden" id="gallery-dialog-title"><?= e(t('gallery.title')) ?></h2>
            <button class="dialog-close" type="button" data-gallery-close aria-label="<?= e(t('dialog.close')) ?>">×</button>
            <figure class="gallery-view">
                <img data-gallery-image src="/assets/images/lwbf-menu.webp" alt="">
                <figcaption data-gallery-caption></figcaption>
            </figure>
            <div class="gallery-controls">
                <button class="button button-secondary" type="button" data-gallery-previous><?= e(t('gallery.previous')) ?></button>
                <p data-gallery-count aria-live="polite"></p>
                <button class="button button-secondary" type="button" data-gallery-next><?= e(t('gallery.next')) ?></button>
            </div>
        </div>
    </dialog>
</body>
</html>
