// Small visual editor for admin HTML fields: a contenteditable box that keeps the real textarea in step.
// Markup stays simple (p, headings, lists, links, bold, italic); the server sanitises it on save.
export default () => ({
    html: '',
    source: false,
    init() {
        const ed = this.$refs.ed;
        if (this.html === '' && this.$root.dataset.init) this.html = this.$root.dataset.init;
        ed.innerHTML = this.html || '';
        this.$watch('html', (v) => { if (document.activeElement !== ed && v !== ed.innerHTML) ed.innerHTML = v || ''; });
    },
    sync() {
        let h = this.$refs.ed.innerHTML;
        if (h === '<br>' || h === '<div><br></div>') h = '';
        this.html = h;
    },
    cmd(name, value = null) { this.$refs.ed.focus(); document.execCommand(name, false, value); this.sync(); },
    block(tag) { if (tag) this.cmd('formatBlock', tag); },
    link() {
        const url = window.prompt('Link address (https://...)');
        if (url) this.cmd('createLink', url);
    },
    toggleSource() {
        if (this.source) this.$refs.ed.innerHTML = this.html || ''; else this.sync();
        this.source = ! this.source;
    },
});
