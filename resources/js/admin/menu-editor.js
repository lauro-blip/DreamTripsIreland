// Admin > Menus (Alpine component "menuEditor", from the GoAustriaTours admin): header items, dropdown panels,
// mobile menu, footer links and button texts. Posted as nav_json and cleaned server-side by App\Support\Menus.
export default (cfg) => ({
    n: cfg.nav,
    choices: cfg.choices,
    panels: cfg.panels,
    base: cfg.base, // asset() root, so previews work in a sub-folder install too
    tab: 'coach',
    dirty: false,

    init() {
        this.$nextTick(() => this.$watch('n', () => { this.dirty = true; }, { deep: true }));
        window.addEventListener('beforeunload', (e) => {
            if (!this.dirty) return;
            e.preventDefault();
            e.returnValue = '';
        });
    },
    move(list, i, dir) {
        const j = i + dir;
        if (j < 0 || j >= list.length) return;
        const [x] = list.splice(i, 1);
        list.splice(j, 0, x);
    },
    remove(list, i) { list.splice(i, 1); },
    addItem() { this.n.main.push({ label: '', url: '', mega: '', hidden: false, mobile: true, all_label: '' }); },
    addCard(key) { this.n.mega[key].items.push({ title: '', url: '', image: '', text: '' }); },
    addLink(list, labelKey = 'label') { list.push({ [labelKey]: '', url: '' }); },
    // Picking a page from the list fills the link (and the label when it is still empty).
    pick(target, url, labelKey = 'label') {
        if (!url) return;
        target.url = url;
        if (!target[labelKey]) target[labelKey] = (this.choices.find((c) => c.url === url)?.label || '').replace(/^(Page|Package|Blog): /, '');
    },
    img(path) { return path ? this.base + String(path).replace(/^\/+/, '') : ''; },
    json(x) { return JSON.stringify(x); },
});
