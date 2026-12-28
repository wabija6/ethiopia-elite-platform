document.addEventListener('DOMContentLoaded', () => {

    /* =========================================
       1. DESTINATION GALLERY
    ========================================= */

    const galleryTrack = document.querySelector(
        '.destination-gallery-track'
    );

    if (galleryTrack) {

        const previousButton = document.querySelector(
            '[data-gallery-direction="previous"]'
        );

        const nextButton = document.querySelector(
            '[data-gallery-direction="next"]'
        );

        const slides = Array.from(
            galleryTrack.querySelectorAll(
                '.destination-gallery-slide'
            )
        );

        if (slides.length > 0) {

            const getScrollAmount = () => {
                const slideWidth =
                    slides[0].getBoundingClientRect().width;

                const styles = window.getComputedStyle(galleryTrack);

                const gap = parseFloat(
                    styles.columnGap || styles.gap
                ) || 0;

                return slideWidth + gap;
            };

            const scrollGallery = (direction) => {
                galleryTrack.scrollBy({
                    left: getScrollAmount() * direction,
                    behavior: 'smooth'
                });
            };

            previousButton?.addEventListener('click', () => {
                scrollGallery(-1);
            });

            nextButton?.addEventListener('click', () => {
                scrollGallery(1);
            });

            const updateGalleryControls = () => {
                const maximumScroll =
                    galleryTrack.scrollWidth -
                    galleryTrack.clientWidth;

                const currentScroll = galleryTrack.scrollLeft;
                const tolerance = 3;

                if (previousButton) {
                    previousButton.disabled =
                        currentScroll <= tolerance;

                    previousButton.setAttribute(
                        'aria-disabled',
                        String(previousButton.disabled)
                    );
                }

                if (nextButton) {
                    nextButton.disabled =
                        currentScroll >= maximumScroll - tolerance;

                    nextButton.setAttribute(
                        'aria-disabled',
                        String(nextButton.disabled)
                    );
                }
            };

            galleryTrack.addEventListener(
                'scroll',
                updateGalleryControls,
                { passive: true }
            );

            window.addEventListener(
                'resize',
                updateGalleryControls
            );

            updateGalleryControls();
        }
    }


    /* =========================================
       2. SHARE YOUR EXPERIENCE LINKS
    ========================================= */

    document.querySelectorAll(
        'a[href="#write-review"]'
    ).forEach((link) => {

        link.addEventListener('click', (event) => {

            const reviewSection = document.getElementById(
                'write-review'
            );

            if (!reviewSection) {
                return;
            }

            event.preventDefault();

            reviewSection.setAttribute('tabindex', '-1');

            reviewSection.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            reviewSection.focus({
                preventScroll: true
            });

            if (window.location.hash !== '#write-review') {
                history.replaceState(
                    null,
                    '',
                    '#write-review'
                );
            }

        });

    });

});
