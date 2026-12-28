/**
 * ETHIOPIA ÉLITE
 * About Page — Editorial Interactions
 *
 * Features:
 * - Scroll-based section reveals
 * - Gentle image movement
 * - Accessible reduced-motion support
 * - Safe initialization
 */

(() => {
    'use strict';

    const AboutPage = {
        selectors: {
            page: '.about-page',
            reveal: [
                '.about-intro',
                '.about-story',
                '.about-direction',
                '.about-culture',
                '.about-values',
                '.about-partners',
                '.about-closing'
            ].join(', '),
            images: '.about-hero__image, .about-story__image, .about-culture__image'
        },

        init() {
            const page = document.querySelector(this.selectors.page);

            if (!page) {
                return;
            }

            this.setupRevealAnimations(page);
            this.setupImageMotion(page);
        },

        setupRevealAnimations(page) {
            const sections = page.querySelectorAll(this.selectors.reveal);

            if (!sections.length) {
                return;
            }

            if (
                !('IntersectionObserver' in window) ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ) {
                sections.forEach((section) => {
                    section.classList.add('is-visible');
                });

                return;
            }

            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -45px 0px'
            });

            sections.forEach((section) => {
                section.classList.add('about-reveal');
                observer.observe(section);
            });
        },

        setupImageMotion(page) {
            const images = page.querySelectorAll(this.selectors.images);

            if (
                !images.length ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ) {
                return;
            }

            if (!('IntersectionObserver' in window)) {
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('about-image-ready');
                });
            }, {
                threshold: 0.15
            });

            images.forEach((image) => observer.observe(image));
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => AboutPage.init(), {
            once: true
        });
    } else {
        AboutPage.init();
    }
})();
