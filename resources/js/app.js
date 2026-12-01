import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import intersect from '@alpinejs/intersect';

import { enquiryForm, heroQuizForm } from './forms';
import { carousel, marquee } from './carousel';

window.Alpine = Alpine;
Alpine.plugin([collapse, focus, intersect]);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- stores ---------- */
Alpine.store('modal', {
    current: null,
    context: {},
    open(key, context = {}) {
        this.context = context;
        this.current = key;
        window.dispatchEvent(new CustomEvent('modal-opened', { detail: { key, context } }));
    },
    close() {
        this.current = null;
    },
});
Alpine.store('mmenu', { open: false });

/* ---------- header: sticky after scroll + mega menus ---------- */
Alpine.data('siteHeader', () => ({
    stuck: false,
    mega: null,
    timer: null,
    init() {
        const onScroll = () => { this.stuck = window.scrollY > 160 && window.innerWidth > 1024; };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    },
    openMega(key) { clearTimeout(this.timer); this.mega = key; },
    toggleMega(key) { this.mega = this.mega === key ? null : key; },
    closeMega() { this.timer = setTimeout(() => { this.mega = null; }, 120); },
}));

/* ---------- fixed bottom CTA (shows after the hero) ---------- */
Alpine.data('stickyCta', () => ({
    visible: false,
    init() {
        const onScroll = () => {
            const nearFooter = window.innerHeight + window.scrollY > document.body.scrollHeight - 420;
            this.visible = window.scrollY > 700 && !nearFooter;
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    },
}));

/* ---------- animated counters (Elementor counter widget) ---------- */
Alpine.data('counter', (to, duration = 2000) => ({
    value: reduceMotion ? to : 0,
    start() {
        if (reduceMotion) return;
        const t0 = performance.now();
        const step = (t) => {
            const p = Math.min(1, (t - t0) / duration);
            this.value = Math.round(to * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    },
}));

/* ---------- cookie consent (Consent Mode v2) ---------- */
Alpine.data('cookieConsent', () => ({
    show: false,
    customise: false,
    analytics: true,
    marketing: true,
    init() {
        this.show = !document.cookie.match(/(?:^|; )dti_consent=/);
    },
    store(analytics, marketing) {
        const value = encodeURIComponent(JSON.stringify({ analytics, marketing, v: 1 }));
        document.cookie = `dti_consent=${value}; path=/; max-age=${60 * 60 * 24 * 180}; SameSite=Lax`;
        if (typeof window.gtag === 'function') {
            window.gtag('consent', 'update', {
                analytics_storage: analytics ? 'granted' : 'denied',
                ad_storage: marketing ? 'granted' : 'denied',
                ad_user_data: marketing ? 'granted' : 'denied',
                ad_personalization: marketing ? 'granted' : 'denied',
            });
        }
        window.dataLayer?.push({ event: 'cookie_consent_update', analytics, marketing });
        window.dtiTrackers?.consent(analytics, marketing); // Clarity / Meta Pixel (Admin > Trust & tracking)
        this.show = false;
        this.customise = false;
    },
    accept() { this.store(true, true); },
    reject() { this.store(false, false); },
    save() { this.store(this.analytics, this.marketing); },
}));

Alpine.data('enquiryForm', enquiryForm);
Alpine.data('heroQuizForm', heroQuizForm);
Alpine.data('carousel', carousel);
Alpine.data('marquee', marquee);

/* ---------- reveal-on-scroll (Elementor fadeInUp) ---------- */
document.addEventListener('DOMContentLoaded', () => {
    const els = document.querySelectorAll('.reveal');
    if (reduceMotion || !('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                const d = e.target.dataset.delay;
                setTimeout(() => e.target.classList.add('is-visible'), d ? Number(d) : 0);
                io.unobserve(e.target);
            }
        });
    }, { rootMargin: '0px 0px -60px 0px' });
    els.forEach((el) => io.observe(el));
});

Alpine.start();
