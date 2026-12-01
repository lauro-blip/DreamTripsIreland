// Admin > Pages editor (Alpine component "pageBuilder"), adapted from the GoAustriaTours admin.
// Block fields come from App\Support\PageSchema (inferred from the site's real content). Keeps blocks in order, edits
// their fields, picks photos (media library, original site photos or a fresh upload), shows a live preview of the
// unsaved page and posts everything as blocks_json (cleaned again on the server).
let seq = 0;
const uid = () => `b${Date.now().toString(36)}${(seq++).toString(36)}`;
const clone = (o) => JSON.parse(JSON.stringify(o));

// Empty value for a schema field (new items / new sections).
const blankOf = (f) => {
    switch (f.kind) {
        case 'bool': return false;
        case 'number': return 0;
        case 'strings': case 'images': case 'items': case 'json': return [];
        case 'group': return Object.fromEntries((f.fields || []).map((x) => [x.key, blankOf(x)]));
        default: return '';
    }
};

export default (cfg) => ({
    types: cfg.types,
    fixed: !!cfg.fixed, // home page: fixed sections (no add / move / hide / delete)
    library: cfg.library || [],
    site: cfg.site || [],
    base: cfg.base || '/',
    blocks: [],
    open: {},
    dirty: false,
    insertAt: null,
    adding: false,
    addQ: '',
    picker: { open: false, tab: 'library', obj: null, key: null, file: null, alt: '', busy: false, error: '', q: '', limit: 60 },

    previewUrl: cfg.previewUrl || null,
    preview: false,
    device: 'desktop',
    devices: { desktop: 1280, tablet: 820, mobile: 390 },
    scale: 1,
    frameH: 800,
    loading: false,
    selected: null,
    past: [],
    future: [],
    restoring: false,

    init() {
        this.blocks = (cfg.blocks || []).filter((b) => this.types[b.type]).map((b) => this.normalize(b));
        try { this.preview = this.previewUrl && localStorage.getItem('pb-preview') !== '0' && window.innerWidth >= 1280; } catch (e) { this.preview = false; }
        this.past = [this.snap()];
        this.$nextTick(() => {
            this.$watch('blocks', () => this.changed(), { deep: true });
            this.$watch('preview', (v) => { try { localStorage.setItem('pb-preview', v ? '1' : '0'); } catch (e) { /* private mode */ } if (v) this.$nextTick(() => { this.fit(); this.refresh(true); }); });
            this.$watch('device', () => this.$nextTick(() => this.fit()));
            if (this.preview) { this.fit(); this.refresh(true); }
        });
        window.addEventListener('resize', () => this.fit());
        window.addEventListener('message', (e) => this.onFrameMessage(e));
        window.addEventListener('keydown', (e) => this.onKey(e));
        window.addEventListener('beforeunload', (e) => {
            if (!this.dirty) return;
            e.preventDefault();
            e.returnValue = '';
        });
    },

    // Fill missing fields from the schema so every input has something to bind to.
    normalize(b) {
        const data = clone(b.data || {});
        (this.types[b.type].fields || []).forEach((f) => { if (!(f.key in data)) data[f.key] = blankOf(f); });
        return { uid: uid(), type: b.type, data, hidden: !!b.hidden };
    },

    // ---- change tracking: dirty flag, undo history, preview refresh ----
    changed() {
        this.dirty = true;
        if (this.restoring) return;
        clearTimeout(this._rec);
        this._rec = setTimeout(() => this.record(), 400);
        this.refresh();
    },
    snap() { return JSON.stringify(this.blocks.map(({ type, data, hidden }) => ({ type, data, hidden }))); },
    record() {
        const s = this.snap();
        if (this.past[this.past.length - 1] === s) return;
        this.past.push(s);
        if (this.past.length > 100) this.past.shift();
        this.future = [];
    },
    apply(s) {
        const openIdx = this.blocks.map((b, i) => (this.open[b.uid] ? i : -1)).filter((i) => i >= 0);
        this.restoring = true;
        this.blocks = JSON.parse(s).map((b) => this.normalize(b));
        this.open = {};
        openIdx.forEach((i) => { if (this.blocks[i]) this.open[this.blocks[i].uid] = true; });
        this.$nextTick(() => { this.restoring = false; this.refresh(true); });
    },
    undo() {
        clearTimeout(this._rec);
        this.record();
        if (this.past.length < 2) return;
        this.future.push(this.past.pop());
        this.apply(this.past[this.past.length - 1]);
    },
    redo() {
        if (!this.future.length) return;
        const s = this.future.pop();
        this.past.push(s);
        this.apply(s);
    },
    onKey(e) {
        if (!(e.ctrlKey || e.metaKey)) return;
        if (e.target.closest && e.target.closest('input, textarea, select, trix-editor, [contenteditable]')) return; // fields keep native undo
        const k = e.key.toLowerCase();
        if (k === 'z' && !e.shiftKey) { e.preventDefault(); this.undo(); } else if ((k === 'z' && e.shiftKey) || k === 'y') { e.preventDefault(); this.redo(); }
    },

    // ---- live preview ----
    frame() { return this.$refs.frame; },
    fit() {
        const box = this.$refs.stage;
        if (!box) return;
        const w = this.devices[this.device];
        this.scale = Math.min(1, box.clientWidth / w);
        this.frameH = Math.round(box.clientHeight / this.scale);
    },
    formData() {
        const form = this.$root.closest('form') || this.$root;
        const fd = new FormData();
        ['title', 'template', 'body'].forEach((n) => {
            const el = form.querySelector(`[name="${n}"]`);
            if (el) fd.append(n, el.value);
        });
        fd.append('blocks_json', this.json());
        return fd;
    },
    refresh(now = false) {
        if (!this.preview || !this.previewUrl) return;
        clearTimeout(this._pv);
        this._pv = setTimeout(() => this.load(), now ? 0 : 600);
    },
    async load() {
        const f = this.frame();
        if (!f) return;
        this.loading = true;
        const n = (this._seq = (this._seq || 0) + 1);
        try {
            const r = await fetch(this.previewUrl, { method: 'POST', body: this.formData(), headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '', Accept: 'text/html' } });
            const html = await r.text();
            if (n !== this._seq) return; // a newer request is on its way
            const y = f.contentWindow?.scrollY || 0;
            f.onload = () => {
                try { f.contentWindow.scrollTo(0, y); } catch (e) { /* not ready */ }
                if (this.selected !== null) this.post({ type: 'select', i: this.selected });
                this.loading = false;
            };
            f.srcdoc = html;
        } catch (e) {
            this.loading = false;
        }
    },
    post(m) { try { this.frame()?.contentWindow?.postMessage(m, '*'); } catch (e) { /* frame gone */ } },
    focusBlock(i, scroll = true) {
        this.selected = i;
        this.post({ type: 'select', i, scroll });
    },
    onFrameMessage(e) {
        if (!this.frame() || e.source !== this.frame().contentWindow || !e.data?.pv) return;
        const m = e.data;
        const b = this.blocks[m.i];
        if (m.type === 'select' && b) {
            this.selected = m.i;
            this.open[b.uid] = true;
            this.$nextTick(() => document.getElementById(`blk-${b.uid}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
        }
    },

    // ---- sections ----
    get addable() {
        const q = this.addQ.trim().toLowerCase();
        return Object.entries(this.types).filter(([k, t]) => !q || t.label.toLowerCase().includes(q) || k.includes(q));
    },
    addBelow(i) {
        this.insertAt = i + 1;
        this.adding = true;
        this.$nextTick(() => document.getElementById('add-panel')?.scrollIntoView({ behavior: 'smooth', block: 'center' }));
    },
    // New sections start from a real example of that section (edit its text and photos afterwards).
    add(type) {
        const b = this.normalize({ type, data: clone(this.types[type].example || {}), hidden: false });
        const at = this.insertAt === null ? this.blocks.length : this.insertAt;
        this.blocks.splice(at, 0, b);
        this.insertAt = null;
        this.adding = false;
        this.open[b.uid] = true;
        this.$nextTick(() => document.getElementById(`blk-${b.uid}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    },
    move(i, dir) {
        const j = i + dir;
        if (this.fixed || j < 0 || j >= this.blocks.length) return;
        const [b] = this.blocks.splice(i, 1);
        this.blocks.splice(j, 0, b);
    },
    duplicate(i) {
        if (this.fixed) return;
        const copy = { ...clone(this.blocks[i]), uid: uid() };
        this.blocks.splice(i + 1, 0, copy);
        this.open[copy.uid] = true;
    },
    remove(i) {
        if (this.fixed) return;
        if (confirm(`Remove this "${this.types[this.blocks[i].type].label}" section?`)) this.blocks.splice(i, 1);
    },
    toggle(b) {
        this.open[b.uid] = !this.open[b.uid];
        if (this.open[b.uid]) this.focusBlock(this.blocks.indexOf(b));
    },
    summary(b) {
        const d = b.data || {};
        const pick = [d.title, d.heading, d.kicker, d.title_highlight, d.eyebrow, d.question, d.name, d.text, d.subtitle]
            .find((v) => typeof v === 'string' && v.trim());
        const first = pick || (Array.isArray(d.cards) && d.cards[0]?.title) || (Array.isArray(d.items) && (d.items[0]?.title || d.items[0]?.question)) || '';
        return String(first).replace(/<[^>]+>/g, ' ').replace(/\[\[|\]\]|\|/g, ' ').trim().slice(0, 70) || 'No heading yet';
    },

    // ---- lists inside sections ----
    addItem(list, fields, max = 30) {
        if (list.length >= max) return;
        list.push(Object.fromEntries((fields || []).map((f) => [f.key, blankOf(f)])));
    },
    addString(list) { list.push(''); },
    moveItem(list, j, dir) {
        const k = j + dir;
        if (k < 0 || k >= list.length) return;
        const [it] = list.splice(j, 1);
        list.splice(k, 0, it);
    },
    removeItem(list, j) { list.splice(j, 1); },
    itemSummary(it) {
        if (typeof it !== 'object' || !it) return String(it || '').slice(0, 60);
        const v = [it.title, it.name, it.question, it.label, it.heading, it.text, it.value].find((x) => (typeof x === 'string' && x.trim()) || typeof x === 'number');
        return String(v ?? '').replace(/<[^>]+>/g, ' ').trim().slice(0, 60) || 'Item';
    },
    jsonOf(v) { try { return JSON.stringify(v, null, 1); } catch (e) { return '[]'; } },
    setJson(obj, key, text) { try { obj[key] = JSON.parse(text); } catch (e) { alert('That is not valid JSON; the previous value was kept.'); } },

    // ---- photos (image fields hold a path like images/wp/2025/05/photo.webp) ----
    src(path) { return path ? this.base + String(path).replace(/^\/+/, '') : ''; },
    openPicker(obj, key) {
        Object.assign(this.picker, { open: true, obj, key, file: null, alt: '', error: '', q: '', limit: 60, tab: this.library.length ? 'library' : 'site' });
    },
    addImage(list) {
        list.push('');
        this.openPicker(list, list.length - 1);
    },
    filtered(list) {
        const q = this.picker.q.trim().toLowerCase();
        const out = q ? list.filter((m) => (m.label || '').toLowerCase().includes(q) || (m.ref || '').toLowerCase().includes(q)) : list;
        return out.slice(0, this.picker.limit);
    },
    choose(item) {
        this.picker.obj[this.picker.key] = item.ref;
        this.picker.open = false;
    },
    clearImage(obj, key) { obj[key] = ''; },
    async upload() {
        const p = this.picker;
        if (!p.file) { p.error = 'Choose a photo to upload.'; return; }
        if (p.alt.trim().length < 3) { p.error = 'Describe the photo first (alt text). It helps Google and screen readers.'; return; }
        p.busy = true;
        p.error = '';
        const fd = new FormData();
        fd.append('file', p.file);
        fd.append('alt', p.alt.trim());
        try {
            const r = await fetch(cfg.uploadUrl, { method: 'POST', body: fd, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' } });
            const j = await r.json().catch(() => ({}));
            if (!r.ok) throw new Error(j.message || Object.values(j.errors || {})[0]?.[0] || 'Upload failed.');
            this.library.unshift(j);
            this.choose(j);
        } catch (e) {
            p.error = e.message;
        } finally {
            p.busy = false;
        }
    },

    json() { return JSON.stringify(this.blocks.map(({ type, data, hidden }) => ({ type, data, hidden }))); },
});
