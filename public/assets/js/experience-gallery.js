(() => {
    'use strict';

    const galleries = document.querySelectorAll(
        '[data-experience-gallery]'
    );

    galleries.forEach((gallery) => {
        const viewport = gallery.querySelector('[data-gallery-viewport]');
        const track = gallery.querySelector('[data-gallery-track]');
        const firstSet = track?.querySelector('.experience-gallery-set');

        if (!viewport || !track || !firstSet) {
            return;
        }

        if (gallery.dataset.galleryInitialized === 'true') {
            return;
        }

        gallery.dataset.galleryInitialized = 'true';

        const SPEED = 42; // Pixels per second
        const DRAG_THRESHOLD = 7;

        let position = 0;
        let setWidth = 0;
        let previousTime = 0;
        let animationFrame = null;

        let isDragging = false;
        let pointerId = null;
        let dragStartX = 0;
        let dragStartPosition = 0;
        let dragDistance = 0;
        let suppressClick = false;

        const getWidth = () => {
            const styles = window.getComputedStyle(track);
            const gap = parseFloat(styles.columnGap || styles.gap) || 0;

            return firstSet.getBoundingClientRect().width + gap;
        };

        const normalizePosition = () => {
            if (setWidth <= 0) return;

            position = ((position % setWidth) + setWidth) % setWidth;
        };

        const render = () => {
            track.style.transform = `translate3d(${-position}px, 0, 0)`;
        };

        const measure = () => {
            const oldWidth = setWidth;
            setWidth = getWidth();

            if (setWidth <= 0) return;

            if (oldWidth > 0) {
                position = (position / oldWidth) * setWidth;
            }

            normalizePosition();
            render();
        };

        const animate = (time) => {
            if (!previousTime) {
                previousTime = time;
            }

            const delta = Math.min((time - previousTime) / 1000, 0.05);
            previousTime = time;

            if (!isDragging && setWidth > 0) {
                position += SPEED * delta;
                normalizePosition();
                render();
            }

            animationFrame = requestAnimationFrame(animate);
        };

        const startAnimation = () => {
            if (animationFrame !== null) return;

            previousTime = 0;
            animationFrame = requestAnimationFrame(animate);
        };

        const stopAnimation = () => {
            if (animationFrame !== null) {
                cancelAnimationFrame(animationFrame);
                animationFrame = null;
            }

            previousTime = 0;
        };

        const onPointerDown = (event) => {
            if (event.pointerType === 'mouse' && event.button !== 0) {
                return;
            }

            if (setWidth <= 0) return;

            isDragging = true;
            pointerId = event.pointerId;
            dragStartX = event.clientX;
            dragStartPosition = position;
            dragDistance = 0;
            suppressClick = false;

            viewport.classList.add('is-dragging');

            try {
                viewport.setPointerCapture(pointerId);
            } catch (_) {
                // Pointer capture may not be available in every browser.
            }
        };

        const onPointerMove = (event) => {
            if (!isDragging || event.pointerId !== pointerId) {
                return;
            }

            const movement = event.clientX - dragStartX;

            dragDistance = Math.max(
                dragDistance,
                Math.abs(movement)
            );

            if (dragDistance > DRAG_THRESHOLD) {
                suppressClick = true;
            }

            position = dragStartPosition - movement;
            normalizePosition();
            render();
        };

        const finishDragging = (event) => {
            if (!isDragging || event.pointerId !== pointerId) {
                return;
            }

            isDragging = false;
            viewport.classList.remove('is-dragging');

            try {
                if (viewport.hasPointerCapture(pointerId)) {
                    viewport.releasePointerCapture(pointerId);
                }
            } catch (_) {
                // Safe fallback.
            }

            pointerId = null;

            if (suppressClick) {
                window.setTimeout(() => {
                    suppressClick = false;
                }, 100);
            }
        };

        viewport.addEventListener('pointerdown', onPointerDown);
        viewport.addEventListener('pointermove', onPointerMove);
        viewport.addEventListener('pointerup', finishDragging);
        viewport.addEventListener('pointercancel', finishDragging);
        viewport.addEventListener('lostpointercapture', finishDragging);

        viewport.addEventListener('click', (event) => {
            if (suppressClick) {
                event.preventDefault();
                event.stopPropagation();
                suppressClick = false;
            }
        }, true);

        viewport.addEventListener('dragstart', (event) => {
            event.preventDefault();
        });

        if ('ResizeObserver' in window) {
            const resizeObserver = new ResizeObserver(measure);
            resizeObserver.observe(firstSet);
            resizeObserver.observe(viewport);
        } else {
            window.addEventListener('resize', measure);
        }

        document.addEventListener('visibilitychange', () => {
            previousTime = 0;
        });

        measure();
        startAnimation();
    });
})();
