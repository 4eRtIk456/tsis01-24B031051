(() => {
    const root = document.documentElement;
    const menuButton = document.querySelector('#menu-toggle');
    const navigation = document.querySelector('#primary-navigation');
    const languageForm = document.querySelector('.language-switch');
    const themeButton = document.querySelector('[data-theme-toggle]');
    const mobileLayout = window.matchMedia('(max-width: 1080px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const themeStorageKey = '4ertik-theme';

    root.classList.add('js');

    const privateMediaObjectUrls = new Set();
    const allowedPrivateMediaTypes = ['image/jpeg', 'image/png', 'image/webp'];

    const loadPrivateMedia = async (slot) => {
        try {
            const mediaUrl = new URL(slot.dataset.privateMediaUrl, window.location.href);
            if (mediaUrl.origin !== window.location.origin) {
                slot.textContent = slot.dataset.mediaUnavailable || '';
                return;
            }

            const response = await window.fetch(mediaUrl.href, {
                credentials: 'same-origin',
                cache: 'no-store'
            });
            const responseType = (response.headers.get('Content-Type') || '').split(';', 1)[0].trim().toLowerCase();

            if (!response.ok || !allowedPrivateMediaTypes.includes(responseType)) {
                slot.textContent = slot.dataset.mediaUnavailable || '';
                return;
            }

            const imageData = await response.blob();
            if (imageData.size === 0 || imageData.type.toLowerCase() !== responseType) {
                slot.textContent = slot.dataset.mediaUnavailable || '';
                return;
            }

            const objectUrl = URL.createObjectURL(imageData);
            privateMediaObjectUrls.add(objectUrl);
            const image = document.createElement('img');
            image.className = 'private-item-media';
            image.alt = slot.dataset.privateMediaAlt || '';
            image.loading = 'lazy';
            image.decoding = 'async';
            image.addEventListener('load', () => {
                URL.revokeObjectURL(objectUrl);
                privateMediaObjectUrls.delete(objectUrl);
            }, { once: true });
            image.addEventListener('error', () => {
                URL.revokeObjectURL(objectUrl);
                privateMediaObjectUrls.delete(objectUrl);
                slot.textContent = slot.dataset.mediaUnavailable || '';
            }, { once: true });
            image.src = objectUrl;
            slot.replaceChildren(image);
        } catch (error) {
            console.error('Unable to load protected demonstration media.', error);
            slot.textContent = slot.dataset.mediaUnavailable || '';
        }
    };

    const privateMediaSlots = Array.from(document.querySelectorAll('[data-private-media-url]'));
    if ('IntersectionObserver' in window) {
        const mediaObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    mediaObserver.unobserve(entry.target);
                    void loadPrivateMedia(entry.target);
                }
            });
        }, { rootMargin: '160px' });
        privateMediaSlots.forEach((slot) => mediaObserver.observe(slot));
    } else {
        void privateMediaSlots.reduce(
            (queue, slot) => queue.then(() => loadPrivateMedia(slot)),
            Promise.resolve()
        );
    }

    window.addEventListener('pagehide', () => {
        privateMediaObjectUrls.forEach((objectUrl) => URL.revokeObjectURL(objectUrl));
        privateMediaObjectUrls.clear();
    });

    const applyTheme = (theme) => {
        const selectedTheme = theme === 'light' ? 'light' : 'dark';
        root.dataset.theme = selectedTheme;

        const themeColor = document.querySelector('[data-theme-color]');
        if (themeColor) {
            themeColor.content = selectedTheme === 'light' ? '#FAF8FC' : '#121116';
        }

        if (themeButton) {
            const label = themeButton.querySelector('[data-theme-label]');
            const icon = themeButton.querySelector('.theme-icon');
            const switchLabel = selectedTheme === 'light'
                ? themeButton.dataset.darkLabel
                : themeButton.dataset.lightLabel;

            themeButton.setAttribute('aria-label', switchLabel);
            if (label) {
                label.textContent = selectedTheme === 'light'
                    ? themeButton.dataset.lightText
                    : themeButton.dataset.darkText;
            }
            if (icon) {
                icon.textContent = selectedTheme === 'light' ? '☾' : '☼';
            }
        }
    };

    if (themeButton) {
        let savedTheme = null;
        try {
            savedTheme = window.localStorage.getItem(themeStorageKey);
        } catch (error) {
            savedTheme = null;
        }

        applyTheme(savedTheme);
        themeButton.hidden = false;
        themeButton.addEventListener('click', () => {
            const nextTheme = root.dataset.theme === 'light' ? 'dark' : 'light';
            applyTheme(nextTheme);

            try {
                window.localStorage.setItem(themeStorageKey, nextTheme);
            } catch (error) {
                // The selected theme remains active until the page is reloaded.
            }
        });
    }

    if (languageForm) {
        languageForm.addEventListener('submit', (event) => {
            const locale = event.submitter && event.submitter.value;
            if (!['kk', 'ru', 'en', 'ja', 'ko'].includes(locale)) {
                return;
            }

            event.preventDefault();
            const destination = new URL(window.location.href);
            destination.searchParams.set('lang', locale);
            destination.searchParams.delete('scroll_restore');
            destination.searchParams.delete('scroll_offset');

            const currentScroll = Math.round(window.scrollY);
            destination.searchParams.set('scroll_restore', String(currentScroll));

            const sections = Array.from(document.querySelectorAll('[data-section][id]'));
            if (sections.length > 0) {
                const headerHeight = Number.parseFloat(
                    window.getComputedStyle(root).getPropertyValue('--header-height')
                ) || 0;
                const readingLine = headerHeight + 64;
                let currentSection = sections[0];

                sections.forEach((section) => {
                    if (section.getBoundingClientRect().top <= readingLine) {
                        currentSection = section;
                    }
                });

                const sectionTop = currentSection.getBoundingClientRect().top + window.scrollY;
                destination.hash = `#${currentSection.id}`;
                destination.searchParams.set(
                    'scroll_offset',
                    String(Math.round(window.scrollY - sectionTop))
                );
            }

            const returnField = languageForm.querySelector('input[name="return_to"]');
            if (returnField && ['index.php', 'login.php', 'private.php', '404.php'].includes(returnField.value)) {
                destination.searchParams.set('return_to', returnField.value);
            } else {
                destination.searchParams.delete('return_to');
            }

            window.location.assign(`${destination.pathname}${destination.search}${destination.hash}`);
        });
    }

    if (menuButton && navigation) {
        const openLabel = menuButton.getAttribute('aria-label') || '';

        const closeMenu = (restoreFocus) => {
            if (mobileLayout.matches) {
                navigation.hidden = true;
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', openLabel);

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

        menuButton.addEventListener('click', () => {
            const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isExpanded));
            menuButton.setAttribute(
                'aria-label',
                isExpanded ? openLabel : menuButton.dataset.closeLabel
            );
            navigation.hidden = isExpanded;

            if (isExpanded) {
                menuButton.focus();
            }
        });

        navigation.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const link = event.target.closest('a');
            if (!link) {
                return;
            }

            const destination = new URL(link.href, window.location.href);
            const isSamePageAnchor = mobileLayout.matches
                && destination.origin === window.location.origin
                && destination.pathname === window.location.pathname
                && destination.search === window.location.search
                && destination.hash.length > 1;
            const target = isSamePageAnchor
                ? document.getElementById(destination.hash.slice(1))
                : null;

            if (target) {
                event.preventDefault();
                closeMenu(false);
                window.history.pushState(window.history.state, '', destination.hash);
                window.requestAnimationFrame(() => {
                    target.scrollIntoView({
                        behavior: reducedMotion.matches ? 'auto' : 'smooth',
                        block: 'start'
                    });
                });
            } else {
                window.requestAnimationFrame(() => closeMenu(false));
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

        updateMenuForViewport();
    }

    const filterGroup = document.querySelector('[data-project-filters]');
    const projectCards = Array.from(document.querySelectorAll('[data-project-card]'));
    const emptyState = document.querySelector('[data-project-empty]');

    if (filterGroup && projectCards.length > 0) {
        filterGroup.hidden = false;
        filterGroup.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const button = event.target.closest('[data-project-filter]');
            if (!button) {
                return;
            }

            const selectedFilter = button.dataset.projectFilter;
            let visibleCount = 0;

            filterGroup.querySelectorAll('[data-project-filter]').forEach((filterButton) => {
                const active = filterButton === button;
                filterButton.classList.toggle('is-active', active);
                filterButton.setAttribute('aria-pressed', String(active));
            });

            projectCards.forEach((card) => {
                const visible = selectedFilter === 'all' || card.dataset.projectCategory === selectedFilter;
                card.hidden = !visible;
                visibleCount += visible ? 1 : 0;
            });

            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }
        });
    }

    const projectDialog = document.querySelector('[data-project-dialog]');
    const projectDialogOpen = document.querySelector('[data-project-dialog-open]');
    const projectDialogClose = document.querySelector('[data-project-dialog-close]');

    if (typeof HTMLDialogElement !== 'undefined'
        && projectDialog instanceof HTMLDialogElement
        && typeof projectDialog.showModal === 'function'
        && projectDialogOpen
        && projectDialogClose) {
        let projectDialogOpener = null;
        projectDialogOpen.hidden = false;
        projectDialogOpen.addEventListener('click', () => {
            projectDialogOpener = projectDialogOpen;
            projectDialog.showModal();
        });
        projectDialogClose.addEventListener('click', () => projectDialog.close());
        projectDialog.addEventListener('click', (event) => {
            if (event.target === projectDialog) {
                projectDialog.close();
            }
        });
        projectDialog.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                projectDialog.close();
            }
        });
        projectDialog.addEventListener('close', () => {
            if (projectDialogOpener) {
                projectDialogOpener.focus();
                projectDialogOpener = null;
            }
        });
    }

    const galleryDialog = document.querySelector('[data-gallery-dialog]');
    const galleryTriggers = Array.from(document.querySelectorAll('[data-gallery-trigger]'));
    const galleryImage = document.querySelector('[data-gallery-image]');
    const galleryCaption = document.querySelector('[data-gallery-caption]');
    const galleryCount = document.querySelector('[data-gallery-count]');
    const galleryPrevious = document.querySelector('[data-gallery-previous]');
    const galleryNext = document.querySelector('[data-gallery-next]');
    const galleryClose = document.querySelector('[data-gallery-close]');

    if (typeof HTMLDialogElement !== 'undefined'
        && galleryDialog instanceof HTMLDialogElement
        && typeof galleryDialog.showModal === 'function'
        && galleryTriggers.length > 0
        && galleryImage instanceof HTMLImageElement
        && galleryCaption
        && galleryCount
        && galleryPrevious
        && galleryNext
        && galleryClose) {
        let activeGalleryIndex = 0;
        let galleryOpener = null;

        const updateGallery = (index) => {
            activeGalleryIndex = (index + galleryTriggers.length) % galleryTriggers.length;
            const trigger = galleryTriggers[activeGalleryIndex];
            const image = trigger.querySelector('img');
            if (!image) {
                return;
            }

            galleryImage.src = trigger.getAttribute('href') || image.currentSrc || image.src;
            galleryImage.alt = image.alt;
            galleryCaption.textContent = trigger.parentElement.querySelector('figcaption')?.textContent || image.alt;
            galleryCount.textContent = `${activeGalleryIndex + 1} / ${galleryTriggers.length}`;
        };

        galleryTriggers.forEach((trigger, index) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                galleryOpener = trigger;
                updateGallery(index);
                galleryDialog.showModal();
            });
        });

        galleryPrevious.addEventListener('click', () => updateGallery(activeGalleryIndex - 1));
        galleryNext.addEventListener('click', () => updateGallery(activeGalleryIndex + 1));
        galleryClose.addEventListener('click', () => galleryDialog.close());
        galleryDialog.addEventListener('click', (event) => {
            if (event.target === galleryDialog) {
                galleryDialog.close();
            }
        });
        galleryDialog.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                galleryDialog.close();
            } else if (event.key === 'ArrowLeft') {
                updateGallery(activeGalleryIndex - 1);
            } else if (event.key === 'ArrowRight') {
                updateGallery(activeGalleryIndex + 1);
            }
        });
        galleryDialog.addEventListener('close', () => {
            if (galleryOpener) {
                galleryOpener.focus();
                galleryOpener = null;
            }
        });
    }

    const contactForm = document.querySelector('[data-contact-form]');
    if (contactForm instanceof HTMLFormElement) {
        contactForm.addEventListener('invalid', (event) => {
            const field = event.target;
            if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement)) {
                return;
            }

            const maxLength = Number(field.dataset.maxLength || 0);
            if (field.validity.valueMissing || (field instanceof HTMLTextAreaElement && field.value.trim() === '')) {
                field.setCustomValidity(contactForm.dataset.requiredMessage || '');
            } else if (field.validity.typeMismatch) {
                field.setCustomValidity(contactForm.dataset.emailMessage || '');
            } else if (maxLength > 0 && field.value.length > maxLength) {
                field.setCustomValidity(contactForm.dataset.lengthMessage || '');
            }
        }, true);

        contactForm.addEventListener('input', (event) => {
            if (event.target instanceof HTMLInputElement || event.target instanceof HTMLTextAreaElement) {
                const isBlankMessage = event.target.name === 'message'
                    && event.target instanceof HTMLTextAreaElement
                    && event.target.value.trim() === '';
                event.target.setCustomValidity(
                    isBlankMessage ? contactForm.dataset.requiredMessage || '' : ''
                );
            }
        });
    }

    const progress = document.querySelector('[data-scroll-progress]');
    let ticking = false;
    const updateScrollState = () => {
        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
        const percentage = scrollableHeight > 0
            ? Math.round((window.scrollY / scrollableHeight) * 100)
            : 0;

        if (progress) {
            progress.hidden = false;
            progress.style.setProperty('--scroll-progress', `${percentage}%`);
            progress.setAttribute('aria-valuenow', String(percentage));
        }

        document.querySelectorAll('[data-parallax]').forEach((element) => {
            if (reducedMotion.matches || window.matchMedia('(pointer: coarse)').matches) {
                element.style.removeProperty('--parallax-offset');
                return;
            }
            const rect = element.getBoundingClientRect();
            const offset = Math.max(-8, Math.min(8, (window.innerHeight / 2 - (rect.top + rect.height / 2)) * 0.025));
            element.style.setProperty('--parallax-offset', `${offset.toFixed(1)}px`);
        });

        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollState);
            ticking = true;
        }
    }, { passive: true });
    window.addEventListener('resize', updateScrollState, { passive: true });
    updateScrollState();

    const scrollRestore = new URLSearchParams(window.location.search).get('scroll_restore');
    if (scrollRestore && /^\d{1,9}$/.test(scrollRestore)) {
        const savedScroll = Number(scrollRestore);
        const sectionOffset = new URLSearchParams(window.location.search).get('scroll_offset');
        const currentSection = window.location.hash
            ? document.getElementById(window.location.hash.slice(1))
            : null;
        const offset = sectionOffset && /^-?\d{1,9}$/.test(sectionOffset)
            ? Number(sectionOffset)
            : null;

        if (Number.isSafeInteger(savedScroll)) {
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    const sectionTop = currentSection
                        ? currentSection.getBoundingClientRect().top + window.scrollY
                        : 0;
                    const requestedScroll = currentSection && offset !== null
                        ? sectionTop + offset
                        : savedScroll;
                    const maximumScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
                    const previousBehavior = root.style.scrollBehavior;
                    root.style.scrollBehavior = 'auto';
                    window.scrollTo(0, Math.min(requestedScroll, maximumScroll));
                    root.style.scrollBehavior = previousBehavior;

                    const cleanUrl = new URL(window.location.href);
                    cleanUrl.searchParams.delete('scroll_restore');
                    cleanUrl.searchParams.delete('scroll_offset');
                    window.history.replaceState(
                        window.history.state,
                        '',
                        `${cleanUrl.pathname}${cleanUrl.search}${cleanUrl.hash}`
                    );
                    updateScrollState();
                });
            });
        }
    }

    if (!reducedMotion.matches && 'IntersectionObserver' in window) {
        const revealItems = document.querySelectorAll(
            '.section-heading, .timeline-entry, .skill-groups, .project-feature, .activity-item, .plans-list, .contact-form-panel'
        );
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => observer.observe(item));
        root.classList.add('reveal-enabled');
    }

    const typedText = document.querySelector('[data-typed]');
    if (typedText && !reducedMotion.matches) {
        const completeText = typedText.textContent || '';
        typedText.textContent = '';
        let characterIndex = 0;
        const typeNextCharacter = () => {
            if (characterIndex >= completeText.length) {
                return;
            }
            typedText.textContent += Array.from(completeText)[characterIndex];
            characterIndex += 1;
            window.setTimeout(typeNextCharacter, 38);
        };
        window.setTimeout(typeNextCharacter, 300);
    }
})();
