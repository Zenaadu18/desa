import './bootstrap';

// Progressive Scroll-Reveal Slide Controller
function initScrollReveals() {
    window.__civicMotionReady = true;
    const targets = document.querySelectorAll('[data-reveal]');
    if (!targets.length) return;

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
        targets.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                obs.unobserve(entry.target);
            });
        },
        {
            threshold: 0.01,
            rootMargin: '0px 0px 60px 0px',
        }
    );

    const vh = window.innerHeight || document.documentElement.clientHeight || 800;
    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh + 40) {
            el.classList.add('is-revealed');
        } else {
            observer.observe(el);
        }
    });
}

// Info Ticker Rotator (Smooth vertical slide + reliable fallback regardless of Alpine/reduced-motion)
function initInfoTicker() {
    const section = document.getElementById('info-ticker-section');
    const textEl = document.getElementById('info-ticker-text');
    if (!section || !textEl) return;

    let items = [];
    try {
        items = JSON.parse(section.dataset.infoItems || '[]');
    } catch {
        items = [];
    }
    if (!Array.isArray(items) || items.length <= 1) return;

    const counterEl = document.getElementById('info-ticker-counter');
    const prevBtn = document.getElementById('info-ticker-prev');
    const nextBtn = document.getElementById('info-ticker-next');
    const toggleBtn = document.getElementById('info-ticker-toggle');
    const toggleIcon = document.getElementById('info-ticker-toggle-icon');

    let index = 0;
    let paused = false;
    let switching = false;

    const switchTo = (target, dir = 1) => {
        if (switching) return;
        switching = true;

        const outY = dir > 0 ? '-10px' : '10px';
        const inY = dir > 0 ? '10px' : '-10px';

        textEl.style.opacity = '0';
        textEl.style.transform = `translate3d(0, ${outY}, 0)`;

        setTimeout(() => {
            index = (target + items.length) % items.length;
            textEl.textContent = items[index];
            if (counterEl) {
                counterEl.textContent = `${index + 1}/${items.length}`;
            }

            textEl.style.transition = 'none';
            textEl.style.transform = `translate3d(0, ${inY}, 0)`;
            void textEl.offsetHeight;

            textEl.style.transition = '';
            textEl.style.opacity = '1';
            textEl.style.transform = 'translate3d(0, 0, 0)';
            switching = false;
        }, 220);
    };

    prevBtn?.addEventListener('click', () => switchTo(index - 1, -1));
    nextBtn?.addEventListener('click', () => switchTo(index + 1, 1));

    toggleBtn?.addEventListener('click', () => {
        paused = !paused;
        toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', paused ? 'Lanjutkan putar info' : 'Jeda putar info');
        if (toggleIcon) {
            toggleIcon.classList.toggle('fa-pause', !paused);
            toggleIcon.classList.toggle('fa-play', paused);
        }
    });

    section.addEventListener('mouseenter', () => { paused = true; });
    section.addEventListener('mouseleave', () => {
        if (toggleBtn?.getAttribute('aria-pressed') !== 'true') {
            paused = false;
        }
    });

    setInterval(() => {
        if (!paused) switchTo(index + 1, 1);
    }, 4000);
}

// Civic-Nature Motion Engine (Scroll Progress, Hero/Hill Parallax, Count-Up, Magnetic Discs)
function initMotionEngine() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        document.querySelectorAll('.desa-hero-mount, .desa-meter-fill').forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    // Hero mount blur-fade
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            document.querySelectorAll('.desa-hero-mount').forEach((el) => el.classList.add('is-revealed'));
        });
    });

    // Scroll progress + Parallax Hero & Footer Hills
    const progressEl = document.getElementById('desa-scroll-progress');
    const heroBg = document.querySelector('.desa-hero-bg');
    const heroContent = document.querySelector('.desa-hero-content');
    const heroSection = heroBg?.closest('section');
    const footerHills = document.getElementById('desa-footer-hills');
    const hillPaths = footerHills ? footerHills.querySelectorAll('[data-parallax-hill]') : [];

    if (progressEl || heroBg || hillPaths.length) {
        let ticking = false;
        const update = () => {
            const scrollY = window.scrollY || window.pageYOffset;
            const docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);

            if (progressEl) {
                progressEl.style.transform = `scaleX(${Math.min(1, Math.max(0, scrollY / docHeight))})`;
            }

            if (heroSection && heroBg && scrollY < heroSection.offsetHeight + 120) {
                const yBg = scrollY * 0.25;
                const scaleBg = 1.04 + (scrollY / Math.max(1, heroSection.offsetHeight)) * 0.05;
                heroBg.style.transform = `translate3d(0, ${yBg.toFixed(1)}px, 0) scale(${scaleBg.toFixed(3)})`;

                if (heroContent) {
                    const p = Math.min(1, scrollY / (heroSection.offsetHeight * 0.85));
                    heroContent.style.transform = `translate3d(0, ${(scrollY * -0.09).toFixed(1)}px, 0)`;
                    heroContent.style.opacity = String(Math.max(0.25, 1 - p * 0.8));
                }
            }

            if (footerHills && hillPaths.length) {
                const rect = footerHills.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const rel = (window.innerHeight - rect.top) / (window.innerHeight + rect.height);
                    hillPaths.forEach((path) => {
                        const speed = parseFloat(path.dataset.parallaxHill || '0');
                        const shift = (0.5 - rel) * 120 * speed;
                        path.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)`;
                    });
                }
            }
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        }, { passive: true });
        update();
    }

    // Number Count-Up Ticker
    const formatId = (val) => Math.round(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const counters = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && counters.length) {
        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = Number(el.dataset.count || '0');
                const duration = 850;
                const start = performance.now();
                const tick = (now) => {
                    const t = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - t, 3);
                    el.textContent = formatId(target * eased);
                    if (t < 1) requestAnimationFrame(tick);
                    else el.textContent = formatId(target);
                };
                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach((el) => obs.observe(el));
    }

    // Meter fill standalone observer (for meters outside [data-reveal])
    const meters = document.querySelectorAll('.desa-meter-fill');
    if ('IntersectionObserver' in window && meters.length) {
        const mObs = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.25 });
        meters.forEach((m) => mObs.observe(m));
    }

    // Subtle magnetic hover on circular service discs (desktop pointer only)
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        document.querySelectorAll('.desa-circle-disc').forEach((disc) => {
            const parent = disc.closest('button, a');
            if (!parent) return;
            parent.addEventListener('pointermove', (e) => {
                const r = disc.getBoundingClientRect();
                const dx = (e.clientX - (r.left + r.width / 2)) * 0.15;
                const dy = (e.clientY - (r.top + r.height / 2)) * 0.15;
                disc.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0)`;
            });
            parent.addEventListener('pointerleave', () => {
                disc.style.transform = '';
            });
        });
    }
}

// Native <dialog> preview handler & global civic interactions
document.addEventListener('DOMContentLoaded', () => {
    initScrollReveals();
    initInfoTicker();
    initMotionEngine();

    const previewDialog = document.getElementById('civic-preview-dialog');
    if (previewDialog) {
        const titleEl = previewDialog.querySelector('[data-preview-title]');
        const imgEl = previewDialog.querySelector('[data-preview-image]');
        const frameEl = previewDialog.querySelector('[data-preview-frame]');
        const downloadEl = previewDialog.querySelector('[data-preview-download]');

        window.addEventListener('open-preview-modal', (event) => {
            const { title = 'Pratinjau Dokumen', url = '' } = event.detail || {};
            if (!url) return;

            const ext = url.split('?')[0].split('.').pop().toLowerCase();
            const isImage = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'].includes(ext);

            if (titleEl) titleEl.textContent = title;
            if (downloadEl) downloadEl.setAttribute('href', url);

            if (isImage) {
                imgEl.src = url;
                imgEl.classList.remove('hidden');
                frameEl.src = 'about:blank';
                frameEl.classList.add('hidden');
            } else {
                frameEl.src = url;
                frameEl.classList.remove('hidden');
                imgEl.src = '';
                imgEl.classList.add('hidden');
            }

            if (typeof previewDialog.showModal === 'function') {
                previewDialog.showModal();
            }
        });

        previewDialog.querySelectorAll('[data-preview-close]').forEach((btn) => {
            btn.addEventListener('click', () => previewDialog.close());
        });

        previewDialog.addEventListener('click', (e) => {
            if (e.target === previewDialog) {
                previewDialog.close();
            }
        });

        previewDialog.addEventListener('close', () => {
            if (imgEl) imgEl.src = '';
            if (frameEl) frameEl.src = 'about:blank';
        });
    }
});
