(() => {
    'use strict';

    /* =========================================
       ETHIOPIA ÉLITE — ADMIN TOURS INTERACTIONS
    ========================================= */

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    };

    ready(() => {

        /* -----------------------------------------
           1. SCROLL REVEAL ANIMATIONS
        ----------------------------------------- */

        const revealElements = document.querySelectorAll(
            '.tour-stat-card, ' +
            '.tour-list-panel, ' +
            '.tour-detail-panel, ' +
            '.tour-price-card, ' +
            '.tour-review-box, ' +
            '.tour-itinerary-day, ' +
            '.tour-detail-section'
        );

        revealElements.forEach((element, index) => {
            element.classList.add('tour-reveal');
            element.style.transitionDelay =
                `${Math.min(index % 5, 4) * 65}ms`;
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -35px 0px'
            });

            revealElements.forEach((element) => observer.observe(element));
        } else {
            revealElements.forEach((element) => {
                element.classList.add('is-visible');
            });
        }

        /* -----------------------------------------
           2. BRANDED CONFIRMATION DIALOG
        ----------------------------------------- */

        let activeForm = null;
        let activeButton = null;
        let allowNextSubmit = false;

        const createConfirmationDialog = () => {
            const backdrop = document.createElement('div');

            backdrop.className = 'tour-confirm-backdrop';
            backdrop.innerHTML = `
                <section
                    class="tour-confirm-dialog"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="tour-confirm-title"
                    aria-describedby="tour-confirm-message"
                >
                    <div class="tour-confirm-mark" aria-hidden="true">✦</div>

                    <h2 id="tour-confirm-title">Confirm action</h2>

                    <p id="tour-confirm-message">
                        Are you sure you want to continue?
                    </p>

                    <div class="tour-confirm-actions">
                        <button
                            type="button"
                            class="tour-confirm-cancel"
                        >
                            Cancel
                        </button>

                        <button
                            type="button"
                            class="tour-confirm-accept"
                        >
                            Confirm
                        </button>
                    </div>
                </section>
            `;

            document.body.appendChild(backdrop);

            return backdrop;
        };

        const showConfirmation = (form, button) => {
            activeForm = form;
            activeButton = button;

            const action = (button?.textContent || 'continue')
                .trim()
                .replace(/\s+/g, ' ');

            const normalizedAction = action.toLowerCase();

            let title = 'Confirm moderation action';
            let message = 'Please confirm that you want to continue with this action.';

            if (normalizedAction.includes('approve')) {
                title = 'Approve submission?';
                message = 'This will approve the selected submission. Please confirm that you have reviewed the details.';
            } else if (normalizedAction.includes('reject')) {
                title = 'Reject submission?';
                message = 'This will reject the selected submission. Please make sure your decision and review notes are correct.';
            } else if (normalizedAction.includes('suspend')) {
                title = 'Suspend service?';
                message = 'This action will suspend the selected service. Do you want to continue?';
            } else if (normalizedAction.includes('information')) {
                title = 'Request more information?';
                message = 'The submission will require additional information before it can proceed.';
            } else if (normalizedAction.includes('review')) {
                title = 'Update review status?';
                message = 'Please confirm this moderation update.';
            }

            const backdrop = createConfirmationDialog();

            backdrop.querySelector('#tour-confirm-title').textContent = title;
            backdrop.querySelector('#tour-confirm-message').textContent = message;

            const cancelButton = backdrop.querySelector('.tour-confirm-cancel');
            const acceptButton = backdrop.querySelector('.tour-confirm-accept');

            const closeDialog = () => {
                backdrop.remove();
                activeForm = null;
                activeButton = null;
            };

            cancelButton.addEventListener('click', () => {
                closeDialog();
            });

            acceptButton.addEventListener('click', () => {
                if (!activeForm) {
                    closeDialog();
                    return;
                }

                const formToSubmit = activeForm;
                const buttonToSubmit = activeButton;

                closeDialog();

                allowNextSubmit = true;

                if (typeof formToSubmit.requestSubmit === 'function') {
                    if (buttonToSubmit) {
                        formToSubmit.requestSubmit(buttonToSubmit);
                    } else {
                        formToSubmit.requestSubmit();
                    }
                } else {
                    allowNextSubmit = false;
                    formToSubmit.submit();
                }
            });

            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop) {
                    closeDialog();
                }
            });

            const handleEscape = (event) => {
                if (event.key === 'Escape') {
                    closeDialog();
                    document.removeEventListener('keydown', handleEscape);
                }
            };

            document.addEventListener('keydown', handleEscape);

            cancelButton.focus();
        };

        /* -----------------------------------------
           3. INTERCEPT MODERATION FORM SUBMISSIONS
        ----------------------------------------- */

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            if (allowNextSubmit) {
                allowNextSubmit = false;
                return;
            }

            const isModerationForm =
                form.classList.contains('tour-price-review-form') ||
                form.classList.contains('tour-service-review-form');

            if (!isModerationForm) {
                return;
            }

            event.preventDefault();

            showConfirmation(form, event.submitter || null);

        }, true);

        /* -----------------------------------------
           4. BUTTON INTERACTION FEEDBACK
        ----------------------------------------- */

        document.querySelectorAll('.tour-button').forEach((button) => {
            button.addEventListener('pointerdown', () => {
                button.classList.add('is-pressed');
            });

            ['pointerup', 'pointerleave', 'blur'].forEach((eventName) => {
                button.addEventListener(eventName, () => {
                    button.classList.remove('is-pressed');
                });
            });
        });

        /* -----------------------------------------
           5. SMOOTH FILTER NAVIGATION
        ----------------------------------------- */

        document.querySelectorAll('.tour-filters a').forEach((link) => {
            link.addEventListener('click', () => {
                link.classList.add('is-loading');
            });
        });

        /* -----------------------------------------
           6. TEXTAREA CHARACTER FEEDBACK
        ----------------------------------------- */

        document.querySelectorAll(
            '.tour-price-review-form textarea, ' +
            '.tour-service-review-form textarea'
        ).forEach((textarea) => {
            textarea.addEventListener('focus', () => {
                textarea.closest('label')?.classList.add('is-focused');
            });

            textarea.addEventListener('blur', () => {
                textarea.closest('label')?.classList.remove('is-focused');
            });
        });

    });

})();
