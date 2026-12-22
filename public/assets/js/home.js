/* =========================================================
   ETHIOPIA ÉLITE
   Cinematic Homepage Welcome Experience (Right-Side Card)
   ========================================================= */

(() => {
    'use strict';

    const STORAGE_KEY = 'ethiopia_elite_welcome_dismissed';
    const TIME_ZONE = 'Africa/Addis_Ababa';
    const DISPLAY_DURATION = 4400;
    const FADE_OUT_DURATION = 340;
    const FADE_IN_DURATION = 650;

    const getAddisTimeMeta = () => {
        try {
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: TIME_ZONE,
                hour: 'numeric',
                hour12: false
            }).formatToParts(new Date());

            const hourPart = parts.find((part) => part.type === 'hour');
            const hour = hourPart ? Number(hourPart.value) : new Date().getHours();

            if (hour >= 5 && hour < 12) {
                return {
                    tag: 'SELAM · MORNING IN ADDIS',
                    greeting: 'Selam — where dawn breaks over ancient highlands and every horizon holds a story.'
                };
            }
            if (hour >= 12 && hour < 17) {
                return {
                    tag: 'SELAM · AFTERNOON IN ETHIOPIA',
                    greeting: 'Selam — step into sunlit valleys, living traditions, and journeys carved through time.'
                };
            }
            if (hour >= 17 && hour < 22) {
                return {
                    tag: 'SELAM · GOLDEN DUSK',
                    greeting: 'Selam — as warm twilight settles over Ethiopia, unforgettable discoveries begin.'
                };
            }
            return {
                tag: 'SELAM · LAND OF ORIGINS',
                greeting: 'Selam — from starlit highlands to timeless heritage, your Ethiopian journey awaits.'
            };
        } catch (_) {
            return {
                tag: 'SELAM · ETHIOPIA ÉLITE',
                greeting: 'Welcome to the Land of Origins.'
            };
        }
    };

    const readDismissed = () => {
        try {
            return window.sessionStorage.getItem(STORAGE_KEY) === '1';
        } catch (_) {
            return false;
        }
    };

    const writeDismissed = () => {
        try {
            window.sessionStorage.setItem(STORAGE_KEY, '1');
        } catch (_) {
            // Ignore storage restrictions
        }
    };

    const formatCounter = (index, total) => {
        const current = String(index + 1).padStart(2, '0');
        const count = String(total).padStart(2, '0');
        return `${current} / ${count}`;
    };

    const initializeWelcomeExperience = () => {
        const toast = document.getElementById('home-welcome-toast');
        const message = document.getElementById('home-welcome-toast-text');
        const tagEl = document.getElementById('home-welcome-toast-tag');
        const counterEl = document.getElementById('home-welcome-toast-counter');
        const dotsEl = document.getElementById('home-welcome-toast-dots');
        const closeButton = document.getElementById('home-welcome-toast-close');

        if (!toast || !message || !closeButton) return;
        if (toast.dataset.initialized === 'true') return;
        if (readDismissed()) {
            toast.hidden = true;
            return;
        }

        toast.dataset.initialized = 'true';

        const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
        let prefersReducedMotion = motionQuery.matches;

        const timeMeta = getAddisTimeMeta();
        if (tagEl) {
            tagEl.textContent = timeMeta.tag;
        }

        const greetings = [
            timeMeta.greeting,
            'Discover a world beyond imagination.',
            'Where ancient heritage meets timeless elegance.',
            'Explore extraordinary places and unforgettable stories.',
            'Your journey into Ethiopia begins here.',
            'Experience the extraordinary. Experience Ethiopia.'
        ];

        const dotItems = [];
        if (dotsEl) {
            dotsEl.textContent = '';
            greetings.forEach((_, idx) => {
                const bar = document.createElement('span');
                bar.className = 'home-welcome-toast-dot-item';
                if (idx === 0) bar.classList.add('is-active');
                dotsEl.appendChild(bar);
                dotItems.push(bar);
            });
        }

        let currentIndex = 0;
        let timer = null;
        let hideTimer = null;
        let isDismissed = false;
        let isHoveredOrFocused = false;

        const syncIndicators = (index) => {
            if (counterEl) {
                counterEl.textContent = formatCounter(index, greetings.length);
            }
            dotItems.forEach((bar, idx) => {
                bar.classList.toggle('is-active', idx === index);
            });
        };

        const clearCycleTimer = () => {
            if (timer !== null) {
                window.clearTimeout(timer);
                timer = null;
            }
        };

        const cancelMessageAnimations = () => {
            if (typeof message.getAnimations === 'function') {
                message.getAnimations().forEach((anim) => anim.cancel());
            }
        };

        const canAdvance = () =>
            !isDismissed && !document.hidden && !isHoveredOrFocused;

        const revealMessage = (text, index, animate = true) => {
            cancelMessageAnimations();
            message.textContent = text;
            syncIndicators(index);

            if (!animate || prefersReducedMotion || typeof message.animate !== 'function') {
                return;
            }

            message.animate(
                [
                    {
                        opacity: 0,
                        transform: 'translateY(10px)',
                        filter: 'blur(3px)'
                    },
                    {
                        opacity: 1,
                        transform: 'translateY(0)',
                        filter: 'blur(0)'
                    }
                ],
                {
                    duration: FADE_IN_DURATION,
                    easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                    fill: 'both'
                }
            );
        };

        const scheduleNext = () => {
            clearCycleTimer();
            if (prefersReducedMotion || !canAdvance() || greetings.length <= 1) {
                return;
            }

            timer = window.setTimeout(showNextGreeting, DISPLAY_DURATION);
        };

        const showNextGreeting = () => {
            if (!canAdvance()) return;

            const nextIndex = (currentIndex + 1) % greetings.length;

            if (prefersReducedMotion || typeof message.animate !== 'function') {
                currentIndex = nextIndex;
                revealMessage(greetings[currentIndex], currentIndex, false);
                scheduleNext();
                return;
            }

            cancelMessageAnimations();

            const fadeOut = message.animate(
                [
                    { opacity: 1, transform: 'translateY(0)' },
                    { opacity: 0, transform: 'translateY(-7px)' }
                ],
                {
                    duration: FADE_OUT_DURATION,
                    easing: 'ease-in',
                    fill: 'forwards'
                }
            );

            fadeOut.onfinish = () => {
                if (!canAdvance()) return;

                currentIndex = nextIndex;
                revealMessage(greetings[currentIndex], currentIndex, true);
                scheduleNext();
            };
        };

        const revealToast = () => {
            toast.hidden = false;
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    toast.classList.add('is-visible');
                });
            });
        };

        const dismissToast = () => {
            if (isDismissed) return;
            isDismissed = true;
            clearCycleTimer();
            cancelMessageAnimations();
            writeDismissed();

            toast.classList.remove('is-visible');
            if (hideTimer !== null) {
                window.clearTimeout(hideTimer);
            }
            hideTimer = window.setTimeout(() => {
                toast.hidden = true;
            }, 450);
        };

        const handleMotionChange = (event) => {
            prefersReducedMotion = event.matches;
            cancelMessageAnimations();

            if (prefersReducedMotion) {
                clearCycleTimer();
                revealMessage(greetings[currentIndex], currentIndex, false);
            } else {
                revealMessage(greetings[currentIndex], currentIndex, true);
                scheduleNext();
            }
        };

        if (typeof motionQuery.addEventListener === 'function') {
            motionQuery.addEventListener('change', handleMotionChange);
        } else if (typeof motionQuery.addListener === 'function') {
            motionQuery.addListener(handleMotionChange);
        }

        document.addEventListener('visibilitychange', () => {
            if (isDismissed) return;

            if (document.hidden) {
                clearCycleTimer();
            } else {
                revealMessage(greetings[currentIndex], currentIndex, !prefersReducedMotion);
                scheduleNext();
            }
        });

        toast.addEventListener('mouseenter', () => {
            isHoveredOrFocused = true;
            clearCycleTimer();
        });

        toast.addEventListener('mouseleave', () => {
            isHoveredOrFocused = false;
            scheduleNext();
        });

        toast.addEventListener('focusin', () => {
            isHoveredOrFocused = true;
            clearCycleTimer();
        });

        toast.addEventListener('focusout', (event) => {
            if (!toast.contains(event.relatedTarget)) {
                isHoveredOrFocused = false;
                scheduleNext();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !toast.hidden && !isDismissed) {
                dismissToast();
            }
        });

        closeButton.addEventListener('click', dismissToast);

        revealMessage(greetings[0], 0, !prefersReducedMotion);
        revealToast();
        scheduleNext();
    };

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeWelcomeExperience,
            { once: true }
        );
    } else {
        initializeWelcomeExperience();
    }
})();