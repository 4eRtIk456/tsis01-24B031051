(() => {
    const menuButton = document.querySelector('#menu-toggle');
    const navigation = document.querySelector('#primary-navigation');
    const languageForm = document.querySelector('.language-switch');
    const mobileLayout = window.matchMedia('(max-width: 1080px)');

    if (!menuButton || !navigation) {
        return;
    }

    document.documentElement.classList.add('js');

    const closeMenu = (restoreFocus) => {
        if (mobileLayout.matches) {
            navigation.hidden = true;
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', menuButton.dataset.openLabel);

            if (restoreFocus) {
                menuButton.focus();
            }
        }
    };

    const updateMenuForViewport = () => {
        if (mobileLayout.matches) {
            menuButton.hidden = false;
            navigation.hidden = menuButton.getAttribute('aria-expanded') !== 'true';
        } else {
            menuButton.hidden = true;
            navigation.hidden = false;
            menuButton.setAttribute('aria-expanded', 'false');
        }
    };

    menuButton.dataset.openLabel = menuButton.getAttribute('aria-label') || '';

    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        menuButton.setAttribute('aria-label', isExpanded ? menuButton.dataset.openLabel : menuButton.dataset.closeLabel);
        navigation.hidden = isExpanded;

        if (isExpanded) {
            menuButton.focus();
        }
    });

    navigation.addEventListener('click', (event) => {
        if (event.target instanceof Element && event.target.closest('a')) {
            closeMenu(true);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileLayout.matches && menuButton.getAttribute('aria-expanded') === 'true') {
            closeMenu(true);
        }
    });

    if (typeof mobileLayout.addEventListener === 'function') {
        mobileLayout.addEventListener('change', updateMenuForViewport);
    } else {
        window.addEventListener('resize', updateMenuForViewport);
    }

    if (languageForm) {
        languageForm.addEventListener('submit', (event) => {
            const submitter = event.submitter;
            const locale = submitter && submitter.value;

            if (!['kk', 'ru', 'en'].includes(locale)) {
                return;
            }

            event.preventDefault();
            window.location.href = `index.php?lang=${encodeURIComponent(locale)}${window.location.hash}`;
        });
    }

    updateMenuForViewport();
})();
