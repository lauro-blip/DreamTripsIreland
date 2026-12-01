// Visual QA: screenshot the live reference and the local rebuild at the same viewport and
// write side-by-side slices to docs/reference/qa/<name>-<width>-NN.png.
//
// Usage (from a folder where `playwright` is installed):
//   node visual-compare.js <name> <livePath> <localPath> <width> [localBase] [outDir]
//   node visual-compare.js home / / 1440
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const [name, livePath, localPath, width] = [process.argv[2], process.argv[3], process.argv[4], +process.argv[5]];
const localBase = process.argv[6] || 'http://localhost:8000';
const outDir = process.argv[7] || path.resolve(__dirname, '..', 'qa');
const SLICE = width > 800 ? 1400 : 1800;
fs.mkdirSync(outDir, { recursive: true });

const HIDE = `.elementor-invisible{visibility:visible!important;opacity:1!important;animation:none!important}
.cky-consent-container,.cky-btn-revisit-wrapper,.cookie,.cookie-revisit,.sticky-cta,.sticky-footer-cta{display:none!important}
.reveal{opacity:1!important;transform:none!important}
*{scroll-behavior:auto!important}`;

async function shoot(browser, url) {
    const page = await browser.newPage({ viewport: { width, height: 900 }, isMobile: width < 800, hasTouch: width < 800 });
    // freeze carousel autoplay (both sites) so captures are deterministic
    await page.addInitScript(() => { const si = window.setInterval; window.setInterval = (fn, ms, ...a) => (ms >= 2500 ? 0 : si(fn, ms, ...a)); });
    await page.goto(url, { waitUntil: 'load', timeout: 90000 });
    await page.addStyleTag({ content: HIDE });
    await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise((r) => setTimeout(r, 150)); }
        window.scrollTo(0, 0);
    });
    await page.waitForTimeout(2000);
    const buf = await page.screenshot({ fullPage: true });
    const h = await page.evaluate(() => document.documentElement.scrollHeight);
    await page.close();
    return { buf, h };
}

(async () => {
    const browser = await chromium.launch({ channel: 'chrome' });
    const live = await shoot(browser, 'https://dreamtripsireland.com' + livePath);
    const local = await shoot(browser, localBase + localPath);
    fs.writeFileSync(path.join(outDir, `${name}-${width}-live.png`), live.buf);
    fs.writeFileSync(path.join(outDir, `${name}-${width}-local.png`), local.buf);

    const canvas = await browser.newPage({ viewport: { width: width * 2 + 20, height: SLICE } });
    const htmlFile = path.join(outDir, `_${name}-${width}.html`);
    fs.writeFileSync(htmlFile, `<body style="margin:0;background:#c00;display:flex;gap:20px;align-items:flex-start">
        <img src="${name}-${width}-live.png" style="display:block;width:${width}px"><img src="${name}-${width}-local.png" style="display:block;width:${width}px"></body>`);
    await canvas.goto('file:///' + htmlFile.replace(/\\/g, '/'));
    await canvas.waitForFunction(() => [...document.images].every((i) => i.complete && i.naturalHeight > 0));
    const H = await canvas.evaluate(() => Math.max(...[...document.images].map((i) => i.getBoundingClientRect().height)));
    let n = 0;
    for (let y = 0; y < H; y += SLICE) {
        await canvas.screenshot({ path: path.join(outDir, `${name}-${width}-${String(n++).padStart(2, '0')}.png`), clip: { x: 0, y, width: width * 2 + 20, height: Math.min(SLICE, H - y) }, fullPage: true });
    }
    console.log(`${name} @${width}: live ${live.h}px, local ${local.h}px (diff ${local.h - live.h}px), ${n} slices`);
    await browser.close();
})();
