"""Extract the body copy of text pages (Terms, Privacy) from the crawled live HTML into seeder content.
Keeps headings, paragraphs, lists and links; strips Elementor wrappers, classes and inline styles.
Usage: python -I legal_pages.py <crawl_html_dir> <out_dir> <slug>=<Title> [...]
"""
import html as H
import json
import os
import re
import sys

html_dir, out_dir, *pairs = sys.argv[1:]

for pair in pairs:
    slug, title = pair.split('=', 1)
    s = open(os.path.join(html_dir, slug + '.html'), encoding='utf-8').read()
    start = s.find('data-elementor-type="wp-page"')
    end = s.find('data-elementor-type="footer"', start)
    body = s[start: end if end > 0 else len(s)]
    body = re.sub(r'<(script|style|svg|form|noscript)[^>]*>.*?</\1>', '', body, flags=re.S)
    parts = re.findall(r'<(h[1-6]|p|ul|ol)\b[^>]*>(.*?)</\1>', body, flags=re.S)
    out, seen = [], set()
    for tag, inner in parts:
        inner = re.sub(r'<(?!/?(a|strong|b|em|i|br|li)\b)[^>]+>', '', inner)
        inner = re.sub(r'\s(class|style|id|data-[\w-]+|target|rel)="[^"]*"', '', inner)
        inner = re.sub(r'\s+', ' ', inner).strip()
        inner = inner.replace('https://dreamtripsireland.com/', '/')
        text = re.sub('<[^>]+>', '', inner).strip()
        if not text or text in seen or len(text) < 3:
            continue
        seen.add(text)
        if tag in ('h1', 'h2'):
            tag = 'h2'
        out.append(f'<{tag}>{inner}</{tag}>')
    html = '\n'.join(out)
    t = H.unescape((re.search(r'<title>(.*?)</title>', s, re.S) or [None, ''])[1].strip())
    d = re.search(r'<meta name="description" content="([^"]*)"', s)
    json.dump({'page': {'title': title, 'template': 'text', 'seo_title': t, 'meta_description': H.unescape(d.group(1)) if d else None},
               'body': html}, open(os.path.join(out_dir, slug + '.json'), 'w', encoding='utf-8'), indent=1, ensure_ascii=False)
    print(slug, len(out), 'blocks', len(html), 'chars')
