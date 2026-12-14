/**
 * Animated Glassy Hover Guide for Packly
 * Shows plain-Indonesian contextual explanations whenever hovering or focusing
 * any interactive element annotated with `data-tip`.
 */
(function () {
    if (typeof document === 'undefined') return;
    if (window.matchMedia && window.matchMedia('(hover: none)').matches) return;

    const tipEl = document.createElement('div');
    tipEl.id = 'skl-hover-guide';
    tipEl.setAttribute('role', 'tooltip');
    tipEl.setAttribute('aria-hidden', 'true');
    tipEl.innerHTML = `
        <div class="skl-tip-badge">
            <span class="skl-tip-dot"></span>
            <span>Penjelasan Fitur</span>
        </div>
        <div class="skl-tip-title"></div>
        <div class="skl-tip-body"></div>
    `;

    let activeTarget = null;
    let showTimer = null;

    function ensureMounted() {
        if (!document.body.contains(tipEl)) {
            document.body.appendChild(tipEl);
        }
    }

    function positionTooltip(target) {
        const rect = target.getBoundingClientRect();
        const pad = 12;
        const gap = 10;

        tipEl.style.left = '0px';
        tipEl.style.top = '0px';

        const tipRect = tipEl.getBoundingClientRect();
        const vw = window.innerWidth;
        const vh = window.innerHeight;

        // Prefer above; flip below if not enough space on top
        const spaceAbove = rect.top;
        const spaceBelow = vh - rect.bottom;
        let top;
        let placement = 'top';

        if (spaceAbove >= tipRect.height + gap + pad || spaceAbove >= spaceBelow) {
            top = Math.max(pad, rect.top - tipRect.height - gap);
            placement = 'top';
        } else {
            top = Math.min(vh - tipRect.height - pad, rect.bottom + gap);
            placement = 'bottom';
        }

        let left = rect.left + rect.width / 2 - tipRect.width / 2;
        left = Math.max(pad, Math.min(vw - tipRect.width - pad, left));

        tipEl.dataset.placement = placement;
        tipEl.style.left = `${Math.round(left)}px`;
        tipEl.style.top = `${Math.round(top)}px`;
    }

    function showTooltip(target) {
        const body = target.getAttribute('data-tip');
        if (!body) return;

        ensureMounted();
        const title = target.getAttribute('data-tip-title') || 'Info Elemen';

        tipEl.querySelector('.skl-tip-title').textContent = title;
        tipEl.querySelector('.skl-tip-body').textContent = body;

        positionTooltip(target);
        tipEl.classList.add('is-visible');
        tipEl.setAttribute('aria-hidden', 'false');
    }

    function hideTooltip() {
        clearTimeout(showTimer);
        activeTarget = null;
        tipEl.classList.remove('is-visible');
        tipEl.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('mouseover', (e) => {
        const target = e.target.closest('[data-tip]');
        if (!target) {
            if (activeTarget) hideTooltip();
            return;
        }
        if (target === activeTarget) return;

        clearTimeout(showTimer);
        activeTarget = target;
        showTimer = setTimeout(() => {
            if (activeTarget === target) showTooltip(target);
        }, 80);
    });

    document.addEventListener('mouseout', (e) => {
        if (!activeTarget) return;
        const related = e.relatedTarget ? e.relatedTarget.closest('[data-tip]') : null;
        if (!related || related !== activeTarget) {
            hideTooltip();
        }
    });

    document.addEventListener('focusin', (e) => {
        const target = e.target.closest('[data-tip]');
        if (!target) return;
        activeTarget = target;
        showTooltip(target);
    });

    document.addEventListener('focusout', () => hideTooltip());
    window.addEventListener('scroll', () => {
        if (activeTarget) hideTooltip();
    }, { passive: true });
})();
