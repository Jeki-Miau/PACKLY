/**
 * Packly Motion & Interactive Experience Engine
 * - Scroll-reveal choreography with staggered delays
 * - Smooth animated number counters
 * - Cursor-tracking spotlight & 3D perspective tilt
 * - Dynamic range slider track fill
 * - Scroll progress indicator
 * - Copy-to-clipboard buttons with instant visual confirmation
 */
(function () {
    if (typeof document === 'undefined') return;

    const prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer =
        window.matchMedia && window.matchMedia('(pointer: fine)').matches;

    if (!prefersReducedMotion) {
        document.documentElement.classList.add('js-motion');
    }

    /* 1. Scroll Reveal Choreography */
    function initScrollReveal() {
        const els = Array.from(document.querySelectorAll('[data-reveal]'));
        if (!els.length) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            els.forEach((el) => el.classList.add('is-revealed'));
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                    if (delay > 0) {
                        el.style.transitionDelay = `${delay}ms`;
                    }
                    el.classList.add('is-revealed');
                    observer.unobserve(el);
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
        );

        els.forEach((el) => observer.observe(el));

        // Safety fallback so nothing ever stays invisible
        setTimeout(() => {
            els.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight + 60) {
                    el.classList.add('is-revealed');
                }
            });
        }, 450);
    }

    /* 2. Animated Count-Up Metrics */
    function animateNumber(el, target, suffix = '', prefix = '', duration = 950) {
        if (prefersReducedMotion) {
            el.textContent = `${prefix}${target}${suffix}`;
            return;
        }
        const start = parseFloat(el.dataset.countFrom || '0') || 0;
        const startTime = performance.now();

        function tick(now) {
            const elapsed = now - startTime;
            const progress = Math.min(1, elapsed / duration);
            // Ease out expo
            const eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            const current = Math.round(start + (target - start) * eased);
            el.textContent = `${prefix}${current}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        }
        requestAnimationFrame(tick);
    }

    function initCountUp() {
        const els = Array.from(document.querySelectorAll('[data-countup]'));
        if (!els.length) return;

        const run = (el) => {
            const target = parseFloat(el.getAttribute('data-countup') || '0');
            const suffix = el.getAttribute('data-count-suffix') || '';
            const prefix = el.getAttribute('data-count-prefix') || '';
            animateNumber(el, target, suffix, prefix);
        };

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            els.forEach(run);
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    run(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.2 }
        );

        els.forEach((el) => observer.observe(el));
    }

    /* 3. Cursor-Tracking Spotlight & 3D Tilt */
    function initSpotlightAndTilt() {
        if (!hasFinePointer || prefersReducedMotion) return;

        document.querySelectorAll('[data-spotlight], .holo-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mx', `${x}px`);
                card.style.setProperty('--my', `${y}px`);
            });
        });

        document.querySelectorAll('[data-tilt]').forEach((card) => {
            const maxTilt = parseFloat(card.getAttribute('data-tilt') || '6');
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width - 0.5;
                const py = (e.clientY - rect.top) / rect.height - 0.5;
                const rx = (-py * maxTilt).toFixed(2);
                const ry = (px * maxTilt).toFixed(2);
                card.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-2px)`;
            });
            card.addEventListener('pointerleave', () => {
                card.style.transform = '';
            });
        });
    }

    /* 4. Dynamic Range Slider Fill */
    function initSliders() {
        const update = (slider) => {
            const min = parseFloat(slider.min || '0');
            const max = parseFloat(slider.max || '100');
            const val = parseFloat(slider.value || '0');
            const pct = max > min ? ((val - min) / (max - min)) * 100 : 0;
            slider.style.setProperty('--range-pct', `${pct}%`);
        };
        document.querySelectorAll('input[type="range"].skl-slider').forEach((slider) => {
            update(slider);
            slider.addEventListener('input', () => update(slider));
            slider.addEventListener('change', () => update(slider));
        });
    }

    /* 5. Scroll Progress Bar */
    function initScrollProgress() {
        const bar = document.getElementById('skl-scroll-progress');
        if (!bar) return;
        const update = () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (window.scrollY / docHeight) * 100) : 0;
            bar.style.width = `${pct}%`;
        };
        window.addEventListener('scroll', update, { passive: true });
        update();
    }

    /* 6. Copy-to-Clipboard Helpers */
    function initCopyButtons() {
        document.querySelectorAll('[data-copy]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const value = btn.getAttribute('data-copy') || '';
                if (!value) return;
                try {
                    await navigator.clipboard.writeText(value);
                    const original = btn.dataset.copyOriginal || btn.textContent;
                    btn.dataset.copyOriginal = original;
                    btn.textContent = btn.getAttribute('data-copy-done') || 'Tersalin!';
                    btn.classList.add('ring-2', 'ring-[#CCFF00]');
                    setTimeout(() => {
                        btn.textContent = original;
                        btn.classList.remove('ring-2', 'ring-[#CCFF00]');
                    }, 1800);
                } catch (_) {
                    // Ignore clipboard errors in restricted contexts
                }
            });
        });
    }

    /* 7. Before / After Interactive Comparison Sliders */
    function initBeforeAfter() {
        document.querySelectorAll('[data-ba-compare]').forEach((wrap) => {
            const range = wrap.querySelector('[data-ba-range]');
            const after = wrap.querySelector('.ba-compare-after');
            const handle = wrap.querySelector('.ba-compare-handle');
            if (!range || !after || !handle) return;

            const sync = () => {
                const v = range.value;
                after.style.clipPath = `inset(0 0 0 ${v}%)`;
                handle.style.left = `${v}%`;
            };
            range.addEventListener('input', sync);
            sync();
        });
    }

    /* 8. Expose helper for dynamic score animations */
    window.PacklyMotion = {
        animateNumber,
        setGauge(circleEl, score) {
            if (!circleEl) return;
            const r = parseFloat(circleEl.getAttribute('r') || '42');
            const circumference = 2 * Math.PI * r;
            const clamped = Math.max(0, Math.min(100, Number(score) || 0));
            circleEl.style.strokeDasharray = `${circumference}`;
            circleEl.style.strokeDashoffset = `${circumference * (1 - clamped / 100)}`;
        },
    };

    function boot() {
        initScrollReveal();
        initCountUp();
        initSpotlightAndTilt();
        initSliders();
        initScrollProgress();
        initCopyButtons();
        initBeforeAfter();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
