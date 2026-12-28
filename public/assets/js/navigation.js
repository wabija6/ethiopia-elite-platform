/* =========================================================
   ETHIOPIA ÉLITE — PREMIUM INTERACTIVE NAVIGATION
   Sticky header, destination mega-menu and mobile menu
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

    const mobileToggle = document.querySelector('.mobile-menu-toggle');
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
            siteHeader.classList.toggle(
                'is-scrolled',
                window.scrollY > 20
            );
        };

        window.addEventListener('scroll', updateHeader, {
            passive: true
        });

        updateHeader();
    }


    /* =====================================================
       4. DESTINATION MENU OPEN / CLOSE
       ===================================================== */

    const openDiscoverMenu = () => {
        if (!discoverItem || !discoverTrigger || !megaMenu) {
            return;
        }

        clearCloseTimer();

        discoverItem.classList.add('is-open');

        discoverTrigger.setAttribute('aria-expanded', 'true');

        megaMenu.setAttribute('aria-hidden', 'false');
        megaMenu.removeAttribute('inert');
    };


    const closeDiscoverMenu = () => {
        if (!discoverItem || !discoverTrigger || !megaMenu) {
            return;
        }

        clearCloseTimer();

        discoverItem.classList.remove('is-open');

        discoverTrigger.setAttribute('aria-expanded', 'false');

        megaMenu.setAttribute('aria-hidden', 'true');
        megaMenu.setAttribute('inert', '');
    };


    const scheduleClose = () => {
        if (!discoverItem || !discoverTrigger || !megaMenu) {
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


    /* =====================================================
       5. DESTINATION PREVIEW
       ===================================================== */

    const selectDestination = (option) => {
        if (!option) {
            return;
        }

        /* Update selected destination */

        destinationOptions.forEach((item) => {
            const selected = item === option;

            item.classList.toggle('is-selected', selected);

            item.setAttribute(
                'aria-pressed',
                selected ? 'true' : 'false'
            );
        });


        /* Read destination information */

        const slug = option.dataset.destination || '';
        const name = option.dataset.name || 'Ethiopian destination';
        const category = option.dataset.category || '';
        const description = option.dataset.description || '';
        const image = option.dataset.image || '';
        const gallery = option.dataset.gallery || '[]';


        /* Main image */

        if (previewImage) {
            if (image) {
                previewImage.src = image;
                previewImage.alt = name;
                previewImage.hidden = false;
            } else {
                previewImage.removeAttribute('src');
                previewImage.alt = '';
            }
        }


        /* Category */

        if (previewCategory) {
            previewCategory.textContent = category;
        }


        /* Destination name */

        if (previewName) {
            previewName.textContent = name;
        }


        /* Description */

        if (previewDescription) {
            previewDescription.textContent = description;
        }


        /* Destination page link */

        if (previewLink) {
            if (slug) {
                previewLink.href = `/discover/${encodeURIComponent(slug)}`;
                previewLink.hidden = false;
            } else {
                previewLink.removeAttribute('href');
                previewLink.hidden = true;
            }
        }


        /* Gallery */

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
                .filter((galleryImage) => {
                    return (
                        typeof galleryImage === 'string' &&
                        galleryImage.trim() !== ''
                    );
                })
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
       6. INITIAL DESTINATION
       ===================================================== */

    if (destinationOptions.length > 0) {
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


        /* Discover button click */

        discoverTrigger.addEventListener('click', () => {
            const isOpen = discoverItem.classList.contains('is-open');

            if (isOpen) {
                closeDiscoverMenu();
            } else {
                openDiscoverMenu();
            }
        });
    }


    /* =====================================================
       8. DESTINATION SELECTION
       ===================================================== */

    destinationOptions.forEach((option) => {
        option.addEventListener('mouseenter', () => {
            if (!isMobile()) {
                selectDestination(option);
            }
        });

        option.addEventListener('focus', () => {
            selectDestination(option);
        });

        option.addEventListener('click', () => {
            selectDestination(option);
        });
    });


    /* =====================================================
       9. MOBILE NAVIGATION
       ===================================================== */

    const closeMobileNavigation = () => {
        if (!primaryNavigation || !mobileToggle) {
            return;
        }

        primaryNavigation.classList.remove('is-mobile-open');

        mobileToggle.setAttribute('aria-expanded', 'false');
        mobileToggle.setAttribute('aria-label', 'Open navigation menu');
    };


    if (mobileToggle && primaryNavigation) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = primaryNavigation.classList.toggle(
                'is-mobile-open'
            );

            mobileToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            mobileToggle.setAttribute(
                'aria-label',
                isOpen
                    ? 'Close navigation menu'
                    : 'Open navigation menu'
            );

            if (!isOpen) {
                closeDiscoverMenu();
            }
        });
    }


    /* =====================================================
       10. CLOSE AFTER OUTSIDE CLICK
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
            primaryNavigation &&
            primaryNavigation.classList.contains('is-mobile-open') &&
            !clickedInsideNavigation &&
            !clickedToggle
        ) {
            closeMobileNavigation();
            closeDiscoverMenu();
        }
    });


    /* =====================================================
       11. ESCAPE KEY
       ===================================================== */

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        const menuWasOpen =
            discoverItem && discoverItem.classList.contains('is-open');

        closeDiscoverMenu();
        closeMobileNavigation();

        if (menuWasOpen && discoverTrigger) {
            discoverTrigger.focus();
        }
    });


    /* =====================================================
       12. RESPONSIVE CHANGES
       ===================================================== */

    const handleResponsiveChange = () => {
        clearCloseTimer();

        closeDiscoverMenu();
        closeMobileNavigation();
    };

    if (typeof mobileBreakpoint.addEventListener === 'function') {
        mobileBreakpoint.addEventListener('change', handleResponsiveChange);
    } else {
        mobileBreakpoint.addListener(handleResponsiveChange);
    }


    /* =====================================================
       13. IMAGE ERROR HANDLING
       ===================================================== */

    document.querySelectorAll('.destination-thumbnail img').forEach((image) => {
        image.addEventListener('error', () => {
            image.style.visibility = 'hidden';
        }, { once: true });
    });

});
