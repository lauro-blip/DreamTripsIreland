{{-- Injected ONLY into the admin live preview (Admin\PageAdminController::preview), never into public pages.
     Sections are wrapped in [data-blk] when $editing. Talks to the editor (resources/js/admin/page-builder.js) with
     postMessage: "select" both ways. Links and forms do nothing inside the preview. --}}
<style>
    [data-blk] > * { transition: outline-color .15s; }
    [data-blk]:hover > * { outline: 2px dashed #ff9e0d; outline-offset: -2px; cursor: pointer; }
    [data-blk].pv-sel > * { outline: 3px solid #ff9e0d !important; outline-offset: -3px; }
    #pv-tag { position: fixed; z-index: 99999; pointer-events: none; display: none; padding: 4px 9px; background: #ff9e0d; color: #11311c; font: 600 11px/1.2 system-ui, sans-serif; letter-spacing: .06em; text-transform: uppercase; border-radius: 0 0 4px 0; }
    .sticky-cta, .cookie, [x-data="cookieConsent"] { display: none !important; }
    .reveal { opacity: 1 !important; transform: none !important; }
</style>
<div id="pv-tag"></div>
<script>
(() => {
    const labels = @json($labels);
    const tag = document.getElementById('pv-tag');
    const send = (m) => parent.postMessage(Object.assign({ pv: 1 }, m), '*');
    let hover = null;
    const place = () => {
        const el = hover && hover.firstElementChild;
        if (!el) { tag.style.display = 'none'; return; }
        const r = el.getBoundingClientRect();
        tag.textContent = labels[hover.dataset.blkType] || hover.dataset.blkType;
        tag.style.display = 'block';
        tag.style.left = Math.max(0, r.left) + 'px';
        tag.style.top = Math.max(0, r.top) + 'px';
    };
    document.addEventListener('mouseover', (e) => { hover = e.target.closest('[data-blk]'); place(); });
    document.addEventListener('scroll', place, { passive: true });
    document.addEventListener('click', (e) => {
        if (e.target.closest('a, button, summary, label, input, select, textarea, form')) e.preventDefault();
        e.stopPropagation();
        const blk = e.target.closest('[data-blk]');
        if (blk) send({ type: 'select', i: +blk.dataset.blk });
    }, true);
    document.addEventListener('submit', (e) => e.preventDefault(), true);
    window.addEventListener('message', (e) => {
        const m = e.data || {};
        if (m.type !== 'select') return;
        document.querySelectorAll('.pv-sel').forEach((x) => x.classList.remove('pv-sel'));
        const blk = document.querySelector('[data-blk="' + m.i + '"]');
        if (!blk) return;
        blk.classList.add('pv-sel');
        if (m.scroll && blk.firstElementChild) blk.firstElementChild.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    document.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
})();
</script>
