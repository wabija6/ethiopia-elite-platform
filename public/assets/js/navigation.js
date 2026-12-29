/* =========================================================
   ETHIOPIA ÉLITE — PREMIUM INTERACTIVE NAVIGATION
   Desktop: destination mega-menu with live preview
   Mobile: simple navigation; Discover opens /discover
========================================================= */

document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    /* =====================================================
       1. ELEMENTS
    ===================================================== */

    const siteHeader = document.querySelector('#site-header');
    const discoverItem = document.querySelector('#discover-navigation');
    const discoverTrigger = document.querySelector('.discover-trigger');
    const megaMenu = document.querySelector('#discover-mega-menu');

    const mobileToggle = document.querySelector('#mobile-menu-toggle');
    const primaryNavigation = document.querySelector('#primary-navigation');

    const destinationOptions = document.querySelectorAll('.destination-option');

    const previewImage = document.querySelector('#destination-preview-image');
    const previewCategory = document.querySelector('#destination-preview-category');
    const previewName = document.querySelector('#destination-preview-name');
    const previewDescription = document.querySelector('#destination-preview-description');
    const previewLink = document.querySelector('#destination-preview-link');
    const previewGallery = document.querySelector('#destination-preview-gallery');

    const mobileBreakpoint = window.matchMedia('(max-width: 760px)');

    let closeTimer = null;

    /* =====================================================
       2. HELPERS
    ===================================================== */

    const isMobile = () => mobileBreakpoint.matches;

    const clearCloseTimer = () => {
        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }
    };

    /* =====================================================
       3. STICKY HEADER
    ===================================================== */

    if (siteHeader) {
        const updateHeader = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 20);
        };

        window.addEventListener('scroll', updateHeader, {
            passive: true
        });

        updateHeader();
    }

    /* =====================================================
       4. DESKTOP DISCOVER MENU
    ===================================================== */

    const openDiscoverMenu = () => {
        if (isMobile() || !discoverItem || !discoverTrigger || !megaMenu) {
            return;
        }

        clearCloseTimer();

        discoverItem.classList.add('is-open');
        discoverTrigger.setAttribute('aria-expanded', 'true');

        megaMenu.setAttribute('aria-hidden', 'false');
        megaMenu.removeAttribute('inert');
    };

    const closeDiscoverMenu = () => {
        clearCloseTimer();

        if (!discoverItem || !discoverTrigger || !megaMenu) {
            return;
        }

        discoverItem.classList.remove('is-open');
        discoverTrigger.setAttribute('aria-expanded', 'false');

        megaMenu.setAttribute('aria-hidden', 'true');
        megaMenu.setAttribute('inert', '');
    };

    const scheduleClose = () => {
        if (isMobile() || !discoverItem) {
            return;
        }

        clearCloseTimer();

        closeTimer = window.setTimeout(() => {
            const pointerInside = discoverItem.matches(':hover');
            const focusInside = discoverItem.contains(document.activeElement);

            if (!pointerInside && !focusInside) {
                closeDiscoverMenu();
            }
        }, 250);
    };

    /* Start with the desktop menu closed. */
    closeDiscoverMenu();

    /* =====================================================
       5. DESTINATION PREVIEW — DESKTOP
    ===================================================== */

    const selectDestination = (option) => {
        if (!option || isMobile()) {
            return;
        }

        destinationOptions.forEach((item) => {
            const selected = item === option;

            item.classList.toggle('is-selected', selected);
            item.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });

        const slug = option.dataset.destination || '';
        const name = option.dataset.name || 'Ethiopian destination';
        const category = option.dataset.category || '';
        const description = option.dataset.description || '';
        const image = option.dataset.image || '';
        const gallery = option.dataset.gallery || '[]';

        if (previewImage) {
            if (image) {
                previewImage.src = image;
                previewImage.alt = name;
                previewImage.hidden = false;
            } else {
                previewImage.removeAttribute('src');
                previewImage.alt = '';
                previewImage.hidden = true;
            }
        }

        if (previewCategory) {
            previewCategory.textContent = category;
        }

        if (previewName) {
            previewName.textContent = name;
        }

        if (previewDescription) {
            previewDescription.textContent = description;
        }

        if (previewLink) {
            if (slug) {
                previewLink.href = `/discover/${encodeURIComponent(slug)}`;
                previewLink.hidden = false;
            } else {
                previewLink.removeAttribute('href');
                previewLink.hidden = true;
            }
        }

        if (previewGallery) {
            previewGallery.replaceChildren();

            let galleryImages = [];

            try {
                const parsedGallery = JSON.parse(gallery);

                if (Array.isArray(parsedGallery)) {
                    galleryImages = parsedGallery;
                }
            } catch (error) {
                console.error('Could not read destination gallery:', error);
            }

            galleryImages
                .filter((galleryImage) => (
                    typeof galleryImage === 'string' &&
                    galleryImage.trim() !== ''
                ))
                .slice(0, 3)
                .forEach((galleryImage) => {
                    const imageElement = document.createElement('img');

                    imageElement.src = galleryImage;
                    imageElement.alt = `${name} gallery`;
                    imageElement.loading = 'lazy';

                    imageElement.addEventListener('error', () => {
                        imageElement.remove();
                    }, { once: true });

                    previewGallery.appendChild(imageElement);
                });
        }
    };

    /* =====================================================
       6. INITIAL DESTINATION PREVIEW
    ===================================================== */

    if (destinationOptions.length > 0 && !isMobile()) {
        const initialDestination =
            document.querySelector('.destination-option.is-selected') ||
            destinationOptions[0];

        selectDestination(initialDestination);
    }

    /* =====================================================
       7. DESKTOP HOVER AND FOCUS
    ===================================================== */

    if (discoverItem && discoverTrigger && megaMenu) {
        discoverItem.addEventListener('mouseenter', () => {
            if (!isMobile()) {
                openDiscoverMenu();
            }
        });

        discoverItem.addEventListener('mouseleave', () => {
            if (!isMobile()) {
                scheduleClose();
            }
        });

        discoverItem.addEventListener('focusin', () => {
            if (!isMobile()) {
                openDiscoverMenu();
            }
        });

        discoverItem.addEventListener('focusout', () => {
            if (!isMobile()) {
                scheduleClose();
            }
        });

        discoverTrigger.addEventListener('click', (event) => {
            if (isMobile()) {
                event.preventDefault();
                closeMobileNavigation();
                closeDiscoverMenu();

                window.location.assign('/discover');
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            if (discoverItem.classList.contains('is-open')) {
                closeDiscoverMenu();
            } else {
                openDiscoverMenu();
            }
        });
    }

    /* =====================================================
       8. DESKTOP DESTINATION SELECTION
    ===================================================== */

    destinationOptions.forEach((option) => {
        option.addEventListener('mouseenter', () => {
            if (!isMobile()) {
                selectDestination(option);
            }
        });

        option.addEventListener('focus', () => {
            if (!isMobile()) {
                selectDestination(option);
            }
        });

        option.addEventListener('click', () => {
            if (!isMobile()) {
                selectDestination(option);
            }
        });
    });

    /* =====================================================
       9. MOBILE NAVIGATION OPEN / CLOSE
    ===================================================== */

    const closeMobileNavigation = () => {
        if (!primaryNavigation || !mobileToggle) {
            return;
        }

        primaryNavigation.classList.remove('is-mobile-open');

        mobileToggle.setAttribute('aria-expanded', 'false');
        mobileToggle.setAttribute('aria-label', 'Open navigation menu');
    };

    const openMobileNavigation = () => {
        if (!primaryNavigation || !mobileToggle) {
            return;
        }

        primaryNavigation.classList.add('is-mobile-open');

        mobileToggle.setAttribute('aria-expanded', 'true');
        mobileToggle.setAttribute('aria-label', 'Close navigation menu');
    };

    if (mobileToggle && primaryNavigation) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = primaryNavigation.classList.contains('is-mobile-open');

            if (isOpen) {
                closeMobileNavigation();
                closeDiscoverMenu();
            } else {
                openMobileNavigation();
            }
        });
    }

    /* =====================================================
       10. CLOSE MOBILE MENU AFTER LINK NAVIGATION
    ===================================================== */

    if (primaryNavigation) {
        primaryNavigation.querySelectorAll('a[href]').forEach((link) => {
            link.addEventListener('click', () => {
                if (isMobile()) {
                    closeMobileNavigation();
                }
            });
        });
    }

    /* =====================================================
       11. OUTSIDE CLICK
    ===================================================== */

    document.addEventListener('click', (event) => {
        const clickedInsideDiscover =
            discoverItem && discoverItem.contains(event.target);

        if (!clickedInsideDiscover) {
            closeDiscoverMenu();
        }

        const clickedInsideNavigation =
            primaryNavigation && primaryNavigation.contains(event.target);

        const clickedToggle =
            mobileToggle && mobileToggle.contains(event.target);

        if (
            isMobile() &&
            primaryNavigation &&
            primaryNavigation.classList.contains('is-mobile-open') &&
            !clickedInsideNavigation &&
            !clickedToggle
        ) {
            closeMobileNavigation();
        }
    });

    /* =====================================================
       12. ESCAPE KEY
    ===================================================== */

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        const menuWasOpen =
            discoverItem && discoverItem.classList.contains('is-open');

        const mobileMenuWasOpen =
            primaryNavigation &&
            primaryNavigation.classList.contains('is-mobile-open');

        closeDiscoverMenu();
        closeMobileNavigation();

        if (menuWasOpen && discoverTrigger && !isMobile()) {
            discoverTrigger.focus();
        } else if (mobileMenuWasOpen && mobileToggle) {
            mobileToggle.focus();
        }
    });

    /* =====================================================
       13. RESPONSIVE CHANGES
    ===================================================== */

    const handleResponsiveChange = () => {
        clearCloseTimer();
        closeDiscoverMenu();
        closeMobileNavigation();

        if (!isMobile() && destinationOptions.length > 0) {
            const selectedDestination =
                document.querySelector('.destination-option.is-selected') ||
                destinationOptions[0];

            selectDestination(selectedDestination);
        }
    };

    if (typeof mobileBreakpoint.addEventListener === 'function') {
        mobileBreakpoint.addEventListener('change', handleResponsiveChange);
    } else {
        mobileBreakpoint.addListener(handleResponsiveChange);
    }

    /* =====================================================
       14. IMAGE ERROR HANDLING
    ===================================================== */

    document.querySelectorAll('.destination-thumbnail img').forEach((image) => {
        image.addEventListener('error', () => {
            image.style.visibility = 'hidden';
        }, { once: true });
    });

});
