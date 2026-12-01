// Print top/height of each top-level section of a local page next to the live reference values.
// Usage: node section-heights.js <url> <width> [liveJson]
const { chromium } = require('playwright');
const [url, width] = [process.argv[2], +process.argv[3]];
// Live homepage at 1440 (docs/reference/audit/sections/home-1440 headers)
const LIVE_1440 = [['hero', 0, 867], ['whybook', 867, 1030], ['experience', 1897, 970], ['featured-intro', 2866, 223], ['pkgrow', 3090, 1161], ['pkgrow', 4251, 1161], ['pkgrow', 5412, 1192], ['whychoose', 6604, 801], ['lifetime', 7406, 632], ['easy-intro', 8038, 329], ['compare', 8367, 603], ['faq', 8970, 889], ['reviews', 9859, 769], ['steps', 10627, 830], ['discover', 11458, 1573], ['payments', 13031, 775], ['logos', 13806, 347], ['guide', 14153, 786], ['site-footer', 14939, 362], ['subfooter', 15301, 78]];
(async () => {
    const b = await chromium.launch({ channel: 'chrome' });
    const p = await b.newPage({ viewport: { width, height: 900 } });
    await p.goto(url, { waitUntil: 'load' });
    await p.addStyleTag({ content: '.reveal{opacity:1!important;transform:none!important}' });
    await p.waitForTimeout(800);
    const rows = await p.evaluate(() => [...document.querySelectorAll('main > section, footer.site-footer, .subfooter')]
        .map((s) => [s.className.split(' ')[0], Math.round(s.getBoundingClientRect().top + scrollY), Math.round(s.getBoundingClientRect().height)]));
    // live section heights (homepage) measured 2026-12-01
    const LIVE_H = {
        1440: LIVE_1440.map((l) => l[2]),
        768: [894, 1421, 1168, 250, 1279, 1360, 1358, 828, 1170, 386, 1203, 1055, 1055, 857, 1600, 757, 354, 827, 514, 96],
        390: [843, 1242, 2021, 220, 1393, 1396, 1450, 752, 744, 467, 1520, 1043, 756, 805, 671, 752, 275, 711, 861, 69],
    }[width];
    rows.forEach((r, i) => {
        const lh = LIVE_H ? LIVE_H[i] : null;
        console.log(r[0].padEnd(16), 'top', String(r[1]).padStart(6), 'h', String(r[2]).padStart(5), lh != null ? ` | live h ${String(lh).padStart(5)}  dh=${r[2] - lh}` : '');
    });
    await b.close();
})();
