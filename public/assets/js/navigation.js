
/* =========================================================
   ETHIOPIA ÉLITE — INTERACTIVE NAVIGATION
   Destination Mega-Menu
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {
    const discoverItem = document.querySelector('#discover-navigation');
    const discoverTrigger = document.querySelector('.discover-trigger');
    const megaMenu = document.querySelector('#discover-mega-menu');

    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const primaryNavigation = document.querySelector('.primary-navigation');

    const destinationOptions = document.querySelectorAll('.destination-option');

    const previewImage = document.querySelector('#destination-preview-image');
    const previewCategory = document.querySelector('#destination-preview-category');
    const previewName = document.querySelector('#destination-preview-name');
    const previewDescription = document.querySelector('#destination-preview-description');
    const previewLink = document.querySelector('#destination-preview-link');
    const previewGallery = document.querySelector('#destination-preview-gallery');

    if (
        !discoverItem ||
        !discoverTrigger ||
        !megaMenu
    ) {
        return;
    }

    const isMobile = () => window.matchMedia('(max-width: 760px)').matches;

    let closeTimer = null;

    /* -----------------------------------------------------
       OPEN AND CLOSE DISCOVER MENU
       ----------------------------------------------------- */

    const openDiscoverMenu = () => {
        window.clearTimeout(closeTimer);

        discoverItem.classList.add('is-open');
        discoverTrigger.setAttribute('aria-expanded', 'true');

        megaMenu.setAttribute('aria-hidden', 'false');
        megaMenu.removeAttribute('inert');
    };

    const closeDiscoverMenu = () => {
        discoverItem.classList.remove('is-open');
        discoverTrigger.setAttribute('aria-expanded', 'false');

        megaMenu.setAttribute('aria-hidden', 'true');
        megaMenu.setAttribute('inert', '');
    };

    const scheduleClose = () => {
        window.clearTimeout(closeTimer);

        closeTimer = window.setTimeout(() => {
            if (!discoverItem.matches(':hover') &&
                !discoverTrigger.matches(':focus') &&
                !megaMenu.contains(document.activeElement)) {
                closeDiscoverMenu();
            }
        }, 250);
    };

    /* -----------------------------------------------------
       DESKTOP HOVER
       ----------------------------------------------------- */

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

    /* -----------------------------------------------------
       DISCOVER BUTTON
       ----------------------------------------------------- */

    discoverTrigger.addEventListener('click', () => {
        if (discoverItem.classList.contains('is-open')) {
            closeDiscoverMenu();
        } else {
            openDiscoverMenu();
        }
    });

    /* -----------------------------------------------------
       DESTINATION PREVIEW
       ----------------------------------------------------- */

    const selectDestination = (option) => {
        if (!option) {
            return;
        }

        destinationOptions.forEach((item) => {
            const selected = item === option;

            item.classList.toggle('is-selected', selected);
            item.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });

        const slug = option.dataset.destination;
        const name = option.dataset.name;
        const category = option.dataset.category;
        const description = option.dataset.description;
        const image = option.dataset.image;
        const gallery = option.dataset.gallery;

        if (previewImage && image) {
            previewImage.src = image;
            previewImage.alt = name || 'Ethiopian destination';
        }

        if (previewCategory) {
            previewCategory.textContent = category || '';
        }

        if (previewName) {
            previewName.textContent = name || '';
        }

        if (previewDescription) {
            previewDescription.textContent = description || '';
        }

        if (previewLink && slug) {
            previewLink.href = `/discover/${encodeURIComponent(slug)}`;
        }

        if (previewGallery) {
            previewGallery.replaceChildren();

            let galleryImages = [];

            try {
                galleryImages = JSON.parse(gallery || '[]');
            } catch (error) {
                console.error('Could not read destination gallery:', error);
            }

            galleryImages.slice(0, 3).forEach((galleryImage) => {
                const imageElement = document.createElement('img');

                imageElement.src = galleryImage;
                imageElement.alt = `${name || 'Destination'} gallery`;
                imageElement.loading = 'lazy';

                previewGallery.appendChild(imageElement);
            });
        }
    };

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

    /* -----------------------------------------------------
       MOBILE NAVIGATION
       ----------------------------------------------------- */

    if (mobileToggle && primaryNavigation) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = primaryNavigation.classList.toggle('is-mobile-open');

            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            mobileToggle.setAttribute(
                'aria-label',
                isOpen ? 'Close navigation menu' : 'Open navigation menu'
            );

            if (!isOpen) {
                closeDiscoverMenu();
            }
        });
    }

    /* -----------------------------------------------------
       CLOSE MENU WHEN CLICKING OUTSIDE
       ----------------------------------------------------- */

    document.addEventListener('click', (event) => {
        if (!discoverItem.contains(event.target)) {
            closeDiscoverMenu();
        }

        if (
            mobileToggle &&
            primaryNavigation &&
            !primaryNavigation.contains(event.target) &&
            !mobileToggle.contains(event.target)
        ) {
            primaryNavigation.classList.remove('is-mobile-open');
            mobileToggle.setAttribute('aria-expanded', 'false');
            mobileToggle.setAttribute('aria-label', 'Open navigation menu');
        }
    });

    /* -----------------------------------------------------
       KEYBOARD ACCESSIBILITY
       ----------------------------------------------------- */

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDiscoverMenu();

            if (primaryNavigation && mobileToggle) {
                primaryNavigation.classList.remove('is-mobile-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileToggle.setAttribute('aria-label', 'Open navigation menu');
            }

            discoverTrigger.focus();
        }
    });

    /* -----------------------------------------------------
       RESPONSIVE STATE
       ----------------------------------------------------- */

    window.addEventListener('resize', () => {
        window.clearTimeout(closeTimer);

        if (!isMobile()) {
            if (primaryNavigation) {
                primaryNavigation.classList.remove('is-mobile-open');
            }

            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        } else {
            closeDiscoverMenu();
        }
    });
});
