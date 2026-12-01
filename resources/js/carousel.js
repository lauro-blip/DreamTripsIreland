/*
 * Lightweight carousel on native CSS scroll-snap (replaces Elementor's Swiper):
 * arrows, dash/bullet pagination, optional autoplay, keyboard + touch via native scrolling.
 */
export function carousel({ autoplay = 0, loop = true } = {}) {
    return {
        index: 0,
        pages: 1,
        perView: 1,
        timer: null,
        maxIndex: 0,
        target: 0,
        init() {
            this.track = this.$refs.track;
            this.measure();
            this.track.addEventListener('scroll', () => this.sync(), { passive: true });
            window.addEventListener('resize', () => this.measure(), { passive: true });
            if (autoplay && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.play();
                this.$el.addEventListener('mouseenter', () => this.stop());
                this.$el.addEventListener('mouseleave', () => this.play());
                this.$el.addEventListener('focusin', () => this.stop());
            }
        },
        slides() { return [...this.track.children].filter((el) => el.offsetWidth > 0); },
        measure() {
            const s = this.slides();
            if (!s.length) return;
            const w = s[0].getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(this.track).columnGap) || 0;
            this.perView = Math.max(1, Math.round((this.track.clientWidth + gap) / (w + gap)));
            // one pagination mark per slide (Swiper loop mode on the reference); positions past the end clamp
            this.maxIndex = Math.max(0, s.length - this.perView);
            this.pages = loop ? s.length : this.maxIndex + 1;
            this.sync();
        },
        sync() {
            const s = this.slides();
            if (!s.length) return;
            const w = s[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(this.track).columnGap) || 0);
            this.index = Math.min(this.pages - 1, Math.round(this.track.scrollLeft / w));
            if (this.index >= this.maxIndex && this.target > this.maxIndex) this.index = this.target;
        },
        go(i) {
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
