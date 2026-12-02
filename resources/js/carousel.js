/*
 * Lightweight carousel on native CSS scroll-snap (replaces Elementor's Swiper):
 * arrows, dash/bullet pagination, optional autoplay, keyboard + touch via native scrolling.
 */
export function carousel({ autoplay = 0, loop = true } = {}) {
    return {
        // Declared here on purpose: Alpine stores a property that a component never declared on the outermost
        // scope (the <main> root), so an undeclared `track` was shared by every carousel on the page and the
        // last one to initialise won. Arrows, dots and autoplay then moved the wrong slides.
        track: null,
        index: 0,
        pages: 1,
        perView: 1,
        timer: null,
        maxIndex: 0,
        target: 0,
        step: 0,
        list: [],
        visible: false,
        raf: 0,
        init() {
            this.track = this.$refs.track;
            // Measure only when the carousel is near the screen: a page has ~10 carousels and measuring each at start-up
            // forces a layout per carousel. go()/resize measure on demand too.
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    if (entries.some((e) => e.isIntersecting)) { io.disconnect(); this.measure(); }
                }, { rootMargin: '400px' });
                io.observe(this.$el);
            } else {
                requestAnimationFrame(() => this.measure());
            }
            // scroll -> at most one index sync per frame, using the cached slide width (no forced layout per event)
            this.track.addEventListener('scroll', () => {
                if (this.raf) return;
                this.raf = requestAnimationFrame(() => { this.raf = 0; this.sync(); });
            }, { passive: true });
            let rt;
            window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(() => { if (this.step) this.measure(); }, 150); }, { passive: true });
            if (autoplay && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                // autoplay only while the carousel is on screen
                if ('IntersectionObserver' in window) {
                    new IntersectionObserver((entries) => {
                        this.visible = entries.some((e) => e.isIntersecting);
                        this.visible ? this.play() : this.stop();
                    }).observe(this.$el);
                } else {
                    this.visible = true;
                    this.play();
                }
                this.$el.addEventListener('mouseenter', () => this.stop());
                this.$el.addEventListener('mouseleave', () => { if (this.visible) this.play(); });
                this.$el.addEventListener('focusin', () => this.stop());
            }
        },
        slides() { return this.list; },
        measure() {
            this.list = [...this.track.children].filter((el) => el.offsetWidth > 0);
            const s = this.list;
            if (!s.length) return;
            const w = s[0].getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(this.track).columnGap) || 0;
            this.step = w + gap;
            this.perView = Math.max(1, Math.round((this.track.clientWidth + gap) / (w + gap)));
            // one pagination mark per slide (Swiper loop mode on the reference); positions past the end clamp
            this.maxIndex = Math.max(0, s.length - this.perView);
            this.pages = loop ? s.length : this.maxIndex + 1;
            this.sync();
        },
        sync() {
            if (!this.list.length || !this.step) return;
            this.index = Math.min(this.pages - 1, Math.round(this.track.scrollLeft / this.step));
            if (this.index >= this.maxIndex && this.target > this.maxIndex) this.index = this.target;
        },
        go(i) {
            if (!this.step) this.measure();
            const s = this.slides();
            if (!s.length) return;
            if (loop) i = (i + this.pages) % this.pages;
            i = Math.max(0, Math.min(this.pages - 1, i));
            this.target = i;
            const pos = Math.min(i, this.maxIndex);
            this.track.scrollTo({ left: s[pos].offsetLeft - s[0].offsetLeft, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
            this.index = i;
        },
        next() { this.go(this.index + 1); },
        prev() { this.go(this.index - 1); },
        play() { this.stop(); this.timer = setInterval(() => this.next(), autoplay); },
        stop() { clearInterval(this.timer); },
    };
}

/* Infinite logo marquee ("We are featured in"). Pauses for reduced motion. */
export function marquee() {
    return {
        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.$el.classList.add('is-static');
        },
    };
}
