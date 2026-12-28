
/* =========================================================
   ETHIOPIA ÉLITE — HOMEPAGE HERO SLIDESHOW
   15 different image animations | 4-second rotation
   ========================================================= */

(() => {
    'use strict';

    const slides = Array.from(
        document.querySelectorAll('[data-home-slide]')
    );

    const selectors = Array.from(
        document.querySelectorAll('[data-home-slide-select]')
    );

    if (!slides.length) return;

const DISPLAY_DURATION = 2500;
    const animations = [
        'cinema-zoom',
        'pan-left',
        'pan-right',
        'pan-up',
        'pan-down',
        'zoom-out',
        'zoom-in',
        'diagonal-reveal',
        'vertical-reveal',
        'horizontal-reveal',
        'soft-blur',
        'slow-drift',
        'focus-reveal',
        'cinema-push',
        'light-reveal'
    ];

    const animationClasses = animations.map(name => `animate-${name}`);

    let currentIndex = 0;
    let timer = null;
    let paused = false;

    function getImage(slide) {
        return slide.querySelector('img');
    }

    function animateSlide(slide, index) {
        const image = getImage(slide);

        if (!image) return;

        // Remove the previous animation so the new one restarts.
        image.classList.remove(...animationClasses);

        // Force the browser to register the removal.
        void image.offsetWidth;

        const animation = animations[index % animations.length];

        image.classList.add(`animate-${animation}`);
    }

    function showSlide(index) {
        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === currentIndex;

            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');

            if (active) {
                animateSlide(slide, currentIndex);
            }
        });

        selectors.forEach((button, i) => {
            const active = i === currentIndex;

            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    function stopTimer() {
        if (timer) {
            window.clearTimeout(timer);
            timer = null;
        }
    }

    function scheduleNext() {
        stopTimer();

        if (paused || slides.length < 2) return;

        timer = window.setTimeout(() => {
            showSlide(currentIndex + 1);
            scheduleNext();
        }, DISPLAY_DURATION);
    }

    function goToSlide(index) {
        showSlide(index);
        scheduleNext();
    }

    selectors.forEach((button, index) => {
        button.addEventListener('click', () => {
            goToSlide(index);
        });
    });

    const hero = document.querySelector('.elite-home-hero');

    if (hero) {
        hero.addEventListener('mouseenter', () => {
            paused = true;
            stopTimer();
        });

        hero.addEventListener('mouseleave', () => {
            paused = false;
            scheduleNext();
        });

        hero.addEventListener('focusin', () => {
            paused = true;
            stopTimer();
        });

        hero.addEventListener('focusout', event => {
            if (!hero.contains(event.relatedTarget)) {
                paused = false;
                scheduleNext();
            }
        });
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopTimer();
        } else {
            scheduleNext();
        }
    });

    // Start the slideshow.
    showSlide(0);
    scheduleNext();
})();
