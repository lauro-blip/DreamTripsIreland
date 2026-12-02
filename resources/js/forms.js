import Alpine from 'alpinejs';
/*
 * Enquiry form behaviour (shared by every form) + the homepage hero quiz.
 * Server-side validation is authoritative; this only improves the experience.
 */

/* ---- reCAPTCHA v2: load once, render widgets lazily (supports many per page + modals) ---- */
let recaptchaPromise = null;
function loadRecaptcha() {
    if (recaptchaPromise) return recaptchaPromise;
    recaptchaPromise = new Promise((resolve) => {
        window.__dtiRecaptchaReady = () => resolve(window.grecaptcha);
        const s = document.createElement('script');
        s.src = 'https://www.google.com/recaptcha/api.js?onload=__dtiRecaptchaReady&render=explicit';
        s.async = true;
        s.defer = true;
        document.head.appendChild(s);
    });
    return recaptchaPromise;
}

/* Phone: the chosen country's dial code goes straight into the phone field, then the number is checked
   (server-side libphonenumber stays authoritative). Longest prefix first so "+1 340" wins over "+1". */
const DIAL = { AU: '+61 ', CA: '+1 ', VI: '+1 340 ', US: '+1 ' };
const stripDial = (v, code) => {
    const t = v.trim().replace(/[\s-]/g, '');
    const p = (DIAL[code] || '').trim().replace(/\s/g, '');
    return p && t.startsWith(p) ? t.slice(p.length) : v.trim();
};
function phoneProblem(country, value) {
    const compact = value.replace(/[\s().-]/g, '');
    if (!compact || compact === DIAL[country]?.trim()) return 'Please enter your phone number.';
    if (!/^\+?\d+$/.test(compact)) return 'Phone numbers can only contain digits, spaces and +.';
    const digits = compact.replace(/^\+/, '');
    if (country === 'AU') {
        const n = digits.replace(/^610?/, '');
        return /^[2-578]\d{8}$/.test(n) ? '' : 'Please enter a valid Australian number, e.g. +61 412 345 678.';
    }
    const n = digits.replace(/^1/, '');
    if (!/^[2-9]\d{2}[2-9]\d{6}$/.test(n)) return 'Please enter a valid number with area code, e.g. +1 456 456 4564.';
    if (country === 'VI' && !n.startsWith('340')) return 'US Virgin Islands numbers start with +1 340.';
    return '';
}

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

export function enquiryForm(formKey) {
    return {
        formKey,
        errors: {},
        summary: '',
        busy: false,
        widgetId: null,
        packageName: '',
        prevCountry: '',

        init() {
            // link inputs to their error messages for screen readers
            this.$el.querySelectorAll('.eform__field').forEach((f) => {
                const input = f.querySelector('input,select,textarea');
                const err = f.querySelector('.eform__error');
                if (input && err) input.setAttribute('aria-describedby', err.id);
                if (input && f.classList.contains('has-error')) input.setAttribute('aria-invalid', 'true');
            });

            // Modal forms are only rendered while their modal is open (x-if), so the context
            // (package id/name, tour type) is read from the store when the form initialises.
            const store = Alpine.store('modal');
            if (store.current && store.current === this.formKey) {
                const ctx = store.context || {};
                if (this.$refs.packageId) this.$refs.packageId.value = ctx.id || '';
                if (ctx.cta) { // which button opened this popup (saved with the enquiry and sent to the CRM as a tag)
                    if (this.$refs.ctaButton) this.$refs.ctaButton.value = ctx.cta.button || '';
                    if (this.$refs.ctaLocation) this.$refs.ctaLocation.value = ctx.cta.location || '';
                }
                this.packageName = ctx.name || '';
                if (ctx.tourType) {
                    const sel = this.$el.querySelector('select[name="tour_type"]');
                    if (sel) sel.value = ctx.tourType;
                }
                this.$nextTick(() => this.renderCaptcha());
            }

            // render the captcha when the form scrolls into view (inline forms)
            if (this.$refs.captcha && 'IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    if (entries.some((en) => en.isIntersecting)) { this.renderCaptcha(); io.disconnect(); }
                });
                io.observe(this.$refs.captcha);
            }
        },

        /* country chosen: put its dial code in the phone field (replacing any earlier one), keep what was typed */
        onCountry(e) {
            const input = this.$root.querySelector('input[name="phone"]');
            const code = e.target.value;
            if (!input || !DIAL[code]) return;
            input.value = DIAL[code] + stripDial(input.value, this.prevCountry);
            this.prevCountry = code;
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
            this.errors = { ...this.errors, phone: '' };
        },

        checkPhone() {
            const input = this.$root.querySelector('input[name="phone"]');
            const code = this.$root.querySelector('select[name="phone_country"]')?.value;
            if (!input || !DIAL[code] || !input.value.trim()) return;
            if (input.value.trim().startsWith('+61 0')) input.value = input.value.replace('+61 0', '+61 ');
            this.errors = { ...this.errors, phone: phoneProblem(code, input.value) };
        },

        async renderCaptcha() {
            const slot = this.$refs.captcha;
            if (!slot || this.widgetId !== null || !slot.offsetParent) return;
            const grecaptcha = await loadRecaptcha();
            grecaptcha.ready(() => {
                if (this.widgetId !== null) return;
                this.widgetId = grecaptcha.render(slot, { sitekey: slot.dataset.sitekey });
            });
        },

        async submit(event) {
            if (this.busy) return;
            const form = event.target;
            this.errors = {};
            this.summary = '';

            const code = form.querySelector('select[name="phone_country"]')?.value;
            const phone = form.querySelector('input[name="phone"]');
            if (DIAL[code] && phone && phoneProblem(code, phone.value)) {
                this.errors = { phone: phoneProblem(code, phone.value) };
                this.summary = 'Please correct the highlighted fields below.';
                if (this.step !== undefined && this.total) this.step = this.total;
                this.$nextTick(() => phone.focus());
                return;
            }

            const data = new FormData(form);
            if (this.$refs.captcha) {
                const token = this.widgetId !== null && window.grecaptcha ? window.grecaptcha.getResponse(this.widgetId) : '';
                if (!token) {
                    this.errors = { recaptcha: 'Please confirm you are not a robot.' };
                    this.summary = 'Please correct the highlighted fields below.';
                    this.renderCaptcha();
                    return;
                }
                data.set('g-recaptcha-response', token);
            }

            this.busy = true;
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: data,
                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (res.ok) {
                    const json = await res.json();
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({ event: 'enquiry_submit', form_key: this.formKey, package_name: this.packageName || undefined });
                    window.location.assign(json.redirect);
                    return;
                }
                if (res.status === 422) {
                    const json = await res.json();
                    this.errors = Object.fromEntries(Object.entries(json.errors || {}).map(([k, v]) => [k, v[0]]));
                    this.summary = 'Please correct the highlighted fields below.';
                    const first = form.querySelector('.has-error input, .has-error select, .has-error textarea');
                    this.$nextTick(() => {
                        const el = form.querySelector(`[name="${Object.keys(this.errors)[0]}"]`) || first;
                        el?.focus();
                    });
                } else if (res.status === 419) {
                    this.summary = 'Your session expired. Please refresh the page and try again.';
                } else if (res.status === 429) {
                    this.summary = 'Too many submissions. Please wait a minute and try again.';
                } else {
                    this.summary = 'Sorry, something went wrong. Please try again or call us.';
                }
                if (this.widgetId !== null && window.grecaptcha) window.grecaptcha.reset(this.widgetId);
            } catch (e) {
                this.summary = 'Network error. Please check your connection and try again.';
            } finally {
                this.busy = false;
            }
        },
    };
}

/*
 * Homepage hero quiz (mirrors the live Ninja Forms multi-step quiz):
 * destination → season → travel style → date → group size → flights → budget → likelihood → contact details.
 */
export function heroQuiz(totalSteps, startAtEnd = false) {
    return {
        step: startAtEnd ? totalSteps : 1,
        total: totalSteps,
        next() {
            if (this.step < this.total) this.step++;
            window.dataLayer?.push({ event: 'quiz_step', step: this.step });
            this.$nextTick(() => {
                const scope = this.$el.querySelector(`[data-step="${this.step}"]`);
                scope?.querySelector('input:not([type=hidden]), select, button')?.focus({ preventScroll: true });
                if (this.step === this.total) this.renderCaptcha?.();
            });
        },
        back() {
            if (this.step > 1) this.step--;
        },
        /* Dropdown and date steps advance on their own once a value is picked (like the picture tiles).
           Picks made by typing or arrow keys don't advance, because the browser fires `change` on every
           keystroke there; those users press Enter or Next. */
        markInput(e) {
            const el = e.currentTarget;
            if (e.type === 'pointerdown') delete el.dataset.kb;
            else if (!['Tab', 'Shift', 'Enter', 'Escape'].includes(e.key)) el.dataset.kb = '1';
        },
        autoNext(e) {
            const el = e.currentTarget;
            if (!el.value || el.dataset.kb) return;
            if (el.type === 'date' && (!/^\d{4}-\d{2}-\d{2}$/.test(el.value) || (el.min && el.value < el.min))) return;
            const from = this.step;
            setTimeout(() => { if (this.step === from) this.next(); }, 180);
        },
    };
}

/* Quiz = multi-step navigation + the shared enquiry submit behaviour */
export function heroQuizForm(totalSteps, startAtEnd = false) {
    const form = enquiryForm('hero_quiz');
    const quiz = heroQuiz(totalSteps, startAtEnd);
    return {
        ...form,
        ...quiz,
        init() {
            form.init.call(this);
        },
    };
}
