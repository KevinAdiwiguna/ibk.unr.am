import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

function initHeader() {
    const header = document.querySelector('[data-site-header]');

    if (!header) {
        return;
    }

    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 28);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

function initHero() {
    const hero = document.querySelector('.hero');

    if (!hero || prefersReducedMotion) {
        return;
    }

    const timeline = gsap.timeline({ defaults: { ease: 'power3.out' } });

    timeline
        .to('[data-hero-kicker]', { opacity: 1, y: 0, duration: .7 })
        .to('[data-hero-line] > span', { y: 0, opacity: 1, duration: 1.05, stagger: .11 }, '-=.45')
        .to('[data-hero-lede]', { opacity: 1, y: 0, duration: .8 }, '-=.65')
        .to('[data-hero-action]', { opacity: 1, y: 0, duration: .6, stagger: .08 }, '-=.5')
        .to('[data-hero-meta]', { opacity: 1, y: 0, duration: .6 }, '-=.35')
        .to('[data-hero-visual]', { clipPath: 'inset(0% 0 0 0)', duration: 1.15 }, '-=1.25')
        .to('[data-hero-note]', { opacity: 1, y: 0, duration: .6 }, '-=.6')

        .from('[data-hero-floating]', { scale: 1.08, duration: 1.3, ease: 'power2.out' }, '-=1.1');
}

function initReveals() {
    if (prefersReducedMotion) {
        return;
    }

    gsap.utils.toArray('[data-reveal]').forEach((element) => {
        gsap.to(element, {
            opacity: 1,
            y: 0,
            duration: .9,
            ease: 'power3.out',
            scrollTrigger: { trigger: element, start: 'top 88%', once: true },
        });
    });

    gsap.utils.toArray('[data-reveal-group]').forEach((group) => {
        gsap.to(group.children, {
            opacity: 1,
            y: 0,
            duration: .86,
            ease: 'power3.out',
            stagger: .08,
            scrollTrigger: { trigger: group, start: 'top 86%', once: true },
        });
    });
}

function initParallax() {
    if (prefersReducedMotion || window.innerWidth < 900) {
        return;
    }

    gsap.utils.toArray('[data-parallax]').forEach((image) => {
        const speed = parseFloat(image.dataset.parallax || '6');
        const trigger = image.closest('.project-media, .portrait-frame, .area-card, .page-aside, .hero-visual, .activity-panel') || image;

        gsap.fromTo(
            image,
            { yPercent: -speed },
            {
                yPercent: speed,
                ease: 'none',
                scrollTrigger: { trigger, start: 'top bottom', end: 'bottom top', scrub: 1.1 },
            },
        );
    });
}

function initCounters() {
    if (prefersReducedMotion) {
        document.querySelectorAll('[data-count]').forEach((element) => {
            element.textContent = element.dataset.count;
        });

        return;
    }

    document.querySelectorAll('[data-count]').forEach((element) => {
        element.textContent = '0';
        const end = Number(element.dataset.count || 0);

        if (!Number.isFinite(end)) {
            return;
        }

        const state = { value: 0 };

        gsap.to(state, {
            value: end,
            duration: 1.6,
            ease: 'power2.out',
            scrollTrigger: { trigger: element, start: 'top 88%', once: true },
            onUpdate: () => {
                element.textContent = Math.round(state.value).toString();
            },
        });
    });
}

function initMagnetic() {
    if (prefersReducedMotion || !finePointer) {
        return;
    }

    document.querySelectorAll('[data-magnetic]').forEach((element) => {
        const strength = 0.18;

        element.addEventListener('pointermove', (event) => {
            const rect = element.getBoundingClientRect();
            gsap.to(element, {
                x: (event.clientX - rect.left - rect.width / 2) * strength,
                y: (event.clientY - rect.top - rect.height / 2) * strength,
                duration: .45,
                ease: 'power3.out',
            });
        });

        element.addEventListener('pointerleave', () => {
            gsap.to(element, { x: 0, y: 0, duration: .6, ease: 'elastic.out(1, .5)' });
        });
    });
}

function initResearchPreview() {
    const root = document.querySelector('[data-preview-root]');
    const preview = document.querySelector('[data-preview-box]');

    if (!root || !preview || !finePointer || prefersReducedMotion) {
        return;
    }

    const image = preview.querySelector('[data-preview-image]');

    root.querySelectorAll('[data-preview]').forEach((item) => {
        item.addEventListener('mouseenter', () => {
            if (image && item.dataset.image) {
                image.src = item.dataset.image;
            }

            preview.classList.add('is-visible');
        });

        item.addEventListener('mousemove', (event) => {
            gsap.set(preview, { left: event.clientX, top: event.clientY });
        });

        item.addEventListener('mouseleave', () => preview.classList.remove('is-visible'));
    });
}

function initLightbox() {
    const dialog = document.querySelector('[data-lightbox-dialog]');

    if (!dialog) {
        return;
    }

    const image = dialog.querySelector('[data-lightbox-image]');
    const caption = dialog.querySelector('[data-lightbox-caption]');

    document.querySelectorAll('[data-lightbox]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (image) {
                image.src = trigger.dataset.src || '';
                image.alt = trigger.dataset.caption || '';
            }

            if (caption) {
                caption.textContent = trigger.dataset.caption || '';
            }

            dialog.showModal();
        });
    });

    dialog.querySelector('[data-lightbox-close]')?.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}


function currentTheme() {
    const root = document.documentElement;

    if (root.classList.contains('theme-dark')) {
        return 'dark';
    }

    if (root.classList.contains('theme-light')) {
        return 'light';
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function initThemeToggle() {
    const buttons = document.querySelectorAll('[data-theme-toggle]');

    if (!buttons.length) {
        return;
    }

    const sync = () => {
        const theme = currentTheme();

        document.documentElement.dataset.theme = theme;

        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
            button.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
            button.setAttribute('title', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const next = currentTheme() === 'dark' ? 'light' : 'dark';
            const root = document.documentElement;

            root.classList.remove('theme-dark', 'theme-light');
            root.classList.add(next === 'dark' ? 'theme-dark' : 'theme-light');

            try {
                localStorage.setItem('theme', next);
            } catch (error) {
                /* Storage unavailable — the choice only lasts this page view. */
            }

            sync();
        });
    });

    sync();
}

function init() {
    if (!document.body.classList.contains('site')) {
        return;
    }

    initHeader();
    initThemeToggle();

    if (!prefersReducedMotion) {
        document.documentElement.classList.add('motion');
    }

    initHero();
    initReveals();
    initParallax();
    initCounters();
    initMagnetic();
    initResearchPreview();
    initLightbox();

    window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
}

init();
