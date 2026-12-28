(() => {
    'use strict';

    const TIME_ZONE = 'Africa/Addis_Ababa';
    const CONTACT_EMAIL = 'wabijabesa127@gmail.com';
    const MIN_MESSAGE_LENGTH = 15;

    const root = document.querySelector('[data-contact-root]');
    if (!root) return;

    const liveRegion = document.getElementById('desk-live-region');
    const announce = (text) => {
        if (!liveRegion) return;
        liveRegion.textContent = '';
        window.requestAnimationFrame(() => {
            liveRegion.textContent = text;
        });
    };

    /* 1. Live Addis Ababa desk hours */
    const timeEl = document.getElementById('desk-addis-time');
    const statusEl = document.getElementById('desk-desk-status');

    const updateDeskClock = () => {
        if (!timeEl || !statusEl) return;
        try {
            const now = new Date();
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: TIME_ZONE,
                weekday: 'short',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).formatToParts(now);

            const map = Object.fromEntries(parts.map((p) => [p.type, p.value]));
            const hour = Number(map.hour);
            const isWeekdayOrSat = map.weekday !== 'Sun';
            const isOpen = isWeekdayOrSat && hour >= 8 && hour < 17;

            timeEl.textContent = `${map.hour}:${map.minute} EAT`;
            statusEl.textContent = isOpen ? 'Desk open' : 'After hours';
            statusEl.classList.toggle('is-open', isOpen);
        } catch (_) {
            // Keep server-rendered fallback
        }
    };

    updateDeskClock();
    window.setInterval(updateDeskClock, 30000);

    /* 2. Topic chip selection */
    const topicInputs = root.querySelectorAll('.desk-chip input[type="radio"]');
    const syncChips = () => {
        topicInputs.forEach((input) => {
            const label = input.closest('.desk-chip');
            if (label) label.classList.toggle('is-selected', input.checked);
        });
    };
    topicInputs.forEach((input) => input.addEventListener('change', syncChips));
    syncChips();

    /* 3. Character counter + client validation */
    const form = root.querySelector('[data-contact-form]');
    const nameInput = document.getElementById('desk-name');
    const emailInput = document.getElementById('desk-email');
    const messageInput = document.getElementById('desk-message');
    const counterEl = document.getElementById('desk-char-count');

    const syncCounter = () => {
        if (!messageInput || !counterEl) return;
        const len = messageInput.value.trim().length;
        counterEl.textContent = len >= MIN_MESSAGE_LENGTH
            ? `${len} chars`
            : `${len} / ${MIN_MESSAGE_LENGTH} min`;
        counterEl.classList.toggle('is-ready', len >= MIN_MESSAGE_LENGTH);
    };

    if (messageInput) {
        messageInput.addEventListener('input', syncCounter);
        syncCounter();
    }

    const getSelectedTopic = () => {
        const checked = root.querySelector('.desk-chip input[type="radio"]:checked');
        return checked ? checked.closest('.desk-chip')?.textContent?.trim() || 'Inquiry' : 'Inquiry';
    };

    if (form) {
        form.addEventListener('submit', (event) => {
            const fields = [
                { el: nameInput, valid: (nameInput?.value.trim().length || 0) >= 2 },
                { el: emailInput, valid: Boolean(emailInput && emailInput.checkValidity() && emailInput.value.trim()) },
                { el: messageInput, valid: (messageInput?.value.trim().length || 0) >= MIN_MESSAGE_LENGTH }
            ];

            let firstInvalid = null;
            fields.forEach(({ el, valid }) => {
                if (!el) return;
                el.classList.toggle('is-invalid', !valid);
                el.setAttribute('aria-invalid', String(!valid));
                if (!valid && !firstInvalid) firstInvalid = el;
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                announce('Please complete the highlighted fields before sending.');
            }
        });
    }

    /* 4. Compose pre-filled mailto draft */
    root.querySelectorAll('[data-open-mailto]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const topic = getSelectedTopic();
            const sender = nameInput?.value.trim() || '';
            const details = messageInput?.value.trim() || '';
            const subject = encodeURIComponent(`[Ethiopia Élite] ${topic}${sender ? ` — ${sender}` : ''}`);
            const body = encodeURIComponent(details);
            window.location.href = `mailto:${CONTACT_EMAIL}?subject=${subject}&body=${body}`;
        });
    });

    /* 5. Copy-to-clipboard with feedback */
    root.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const value = btn.getAttribute('data-copy') || '';
            if (!value) return;

            try {
                await navigator.clipboard.writeText(value);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = value;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }

            const original = btn.textContent;
            btn.textContent = 'Copied';
            btn.classList.add('is-copied');
            announce(`Copied ${value} to clipboard.`);

            window.setTimeout(() => {
                btn.textContent = original;
                btn.classList.remove('is-copied');
            }, 1800);
        });
    });
})();