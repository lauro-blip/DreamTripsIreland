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
/* Which button opened the popup? Read from the click that triggered open(), so every existing button is tracked
   without editing it. A button can override with data-cta="...", a section with data-cta-location="...". */
const ctaClean = (s, n = 60) => (s || '').replace(/[\u2190-\u21FF\u203A\u00BB]+/g, ' ').replace(/[^\w\s&%$'?.,!-]/g, ' ').replace(/\s+/g, ' ').trim().slice(0, n);
function detectCta() {
    const t = window.event && window.event.target;
    const el = t && t.closest ? t.closest('[data-cta], button, a, [role=button]') : null;
    if (!el) return {};
    const button = ctaClean(el.dataset.cta || el.getAttribute('aria-label') || el.textContent);
    let location = el.closest('[data-cta-location]')?.dataset.ctaLocation;
    if (!location) {
        if (el.closest('.mmenu')) location = 'Mobile menu';
        else if (el.closest('.sticky-cta')) location = 'Sticky bar';
        else if (el.closest('.site-header')) location = 'Header';
        else if (el.closest('.pcard, .spcard')) location = 'Package card';
        else if (el.closest('footer')) location = 'Footer';
        else {
            const sec = el.closest('section');
            location = ctaClean(sec?.querySelector('h1, h2, h3')?.textContent, 40) || (sec?.className || '').split(' ')[0] || '';
        }
    }
    return { button, location: ctaClean(location, 50) };
}

Alpine.store('modal', {
    current: null,
    context: {},
    open(key, context = {}) {
        this.context = { ...context, cta: context.cta || detectCta() };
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
    analytics: false, // optional cookies are opt-in: boxes start unticked until the visitor chooses
    marketing: false,
    init() {
        this.show = !document.cookie.match(/(?:^|; )dti_consent=/);
        try { // re-opening the settings shows what was chosen before
            const saved = JSON.parse(decodeURIComponent((document.cookie.match(/(?:^|; )dti_consent=([^;]*)/) || [])[1] || 'null'));
            if (saved) { this.analytics = !!saved.analytics; this.marketing = !!saved.marketing; }
        } catch (e) { /* unreadable cookie: keep the defaults */ }
    },
    close() { if (document.cookie.match(/(?:^|; )dti_consent=/)) { this.show = false; this.customise = false; } },
    store(analytics, marketing) {
        // close first: a failing tracker script must never leave the dialog stuck on screen
        this.show = false;
        this.customise = false;
        const value = encodeURIComponent(JSON.stringify({ analytics, marketing, v: 1 }));
        document.cookie = `dti_consent=${value}; path=/; max-age=${60 * 60 * 24 * 180}; SameSite=Lax`;
        try {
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
        } catch (e) { /* tracking is best effort */ }
    },
    accept() { this.store(true, true); },
    reject() { this.store(false, false); },
    save() { this.store(this.analytics, this.marketing); },
}));

/* Phone popups: if the whole form (fields, consent, captcha and the submit button) is taller than the screen, shrink it with CSS zoom
   so everything fits without scrolling. Down to 70%, below that it scrolls rather than become unreadable. Re-fits when the content
   changes (error messages, the captcha loading) and when the screen resizes or rotates. */
Alpine.data('popupFit', () => ({
    busy: false,
    init() {
        const box = this.$el;
        const fit = () => {
            if (this.busy) return;
            this.busy = true;
            box.style.zoom = '';
            if (window.innerWidth <= 767) {
                const vh = window.visualViewport?.height || window.innerHeight;
                const need = box.offsetHeight + 16; // + the page padding around the card
                if (need > vh) box.style.zoom = Math.max(0.7, vh / need).toFixed(3);
            }
            requestAnimationFrame(() => { this.busy = false; });
        };
        let t;
        const later = () => { clearTimeout(t); t = setTimeout(fit, 60); };
        this.$nextTick(() => { fit(); setTimeout(fit, 400); setTimeout(fit, 1500); });
        window.addEventListener('resize', later, { passive: true });
        window.visualViewport?.addEventListener('resize', later, { passive: true });
        new MutationObserver(later).observe(box, { childList: true, subtree: true, attributes: true, attributeFilter: ['class', 'hidden'] });
    },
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

/* Date fields: the calendar opens when the click lands anywhere on the field, not only on the small icon (where the browser supports showPicker). */
document.addEventListener('click', (e) => {
    const el = e.target;
    if (el instanceof HTMLInputElement && el.type === 'date' && !el.readOnly && !el.disabled && 'showPicker' in el) {
        try { el.showPicker(); } catch (_) { /* already open, or no user gesture: the native control still works */ }
    }
});
