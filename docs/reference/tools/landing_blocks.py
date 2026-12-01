"""Convert structured page dumps (docs/reference/audit/json/<slug>.json, from pagejson.js) of the
category landing pages into page block content for the seeder (database/seeders/content/<slug>.json).

Usage: python -I landing_blocks.py <json_dir> <crawl_html_dir> <out_dir> <slug> [slug...]
"""
import html as H
import json
import os
import re
import sys

json_dir, html_dir, out_dir, *slugs = sys.argv[1:]

TITLES = {
    'self-drive': 'Self Drive Tours', 'private-escorted': 'Chauffeur Driven Tours', 'coach-tours': 'Coach Tours',
    'coach-tours-small-group': 'Small Group Coach Tours', 'coach-tours-large-group': 'Large Group Coach Tours',
    'new-coach-tours': 'New Coach Tours',
}
CATEGORY = {'self-drive': 'self-drive', 'private-escorted': 'chauffeur-driven', 'coach-tours': 'coach-tours',
            'coach-tours-small-group': 'small-coach-tours', 'coach-tours-large-group': 'large-coach-tours', 'new-coach-tours': 'new-coach-tours'}
MODAL = {'self-drive': 'self_drive_quote', 'private-escorted': 'chauffeur_quote'}


def img(rel):
    """WordPress upload path -> local converted WebP path (thumbnail suffix stripped)."""
    if not rel:
        return None
    rel = re.sub(r'-\d+x\d+(?=\.\w+$)', '', rel)
    base, ext = os.path.splitext(rel)
    if ext.lower() in ('.svg', '.gif'):
        return 'images/wp/' + rel
    return 'images/wp/' + base + '.webp'


def icon(it):
    c = (it.get('icon') or '').strip()
    if c.startswith('icon-'):
        return c[5:].split()[0]
    m = re.search(r'e-(?:fas|fab|far)-([a-z0-9-]+)', c)
    return 'svg:' + m.group(1) if m else None


def split_title(h):
    """'Discover the Best <span>Self-Drive Tours</span>' -> (title, highlight)."""
    h = h or ''
    m = re.search(r'<span[^>]*>(.*?)</span>', h, re.S)
    if not m:
        t = H.unescape(re.sub('<[^>]+>', ' ', h))
        return re.sub(r'\s+', ' ', t).strip(), ''
    before = H.unescape(re.sub('<[^>]+>', ' ', h[:m.start()]))
    return re.sub(r'\s+', ' ', before).strip(), re.sub(r'\s+', ' ', H.unescape(re.sub('<[^>]+>', '', m.group(1)))).strip()


def clean_html(h):
    h = re.sub(r'<(?!/?(strong|b|em|i|br|a)\b)[^>]+>', '', h or '')
    h = re.sub(r'\s(?!href)[a-z\-]+="[^"]*"', '', h)
    return h.replace('https://dreamtripsireland.com/', '/').strip()


def texts(items, tag):
    return [i for i in items if i['tag'] == tag]


def popup_modal(p, default='quote'):
    return {'#instant-quote-popup': 'quote', '#instant-quote': 'quote', '#get-quote': 'quote', '#self-drive-popup': 'self_drive_quote',
            '#popup-chauffeur': 'chauffeur_quote', '#popup-coach': 'coach_quote', '#coach-tours-popup': 'coach_question',
            '#chauffeur-driven-popup': 'chauffeur_question', '#save-1000-quote': 'enquire'}.get(p or '', default)


def parse(slug, sections):
    blocks = []
    # standalone ad landing pages embed their own header/footer as page sections: skip them
    sections = [x for k, x in enumerate(sections) if not (x['h'] <= 80 and (k < 3 or k == len(sections) - 1))]
    for idx, s in enumerate(sections):
        items = s['items']
        heads = [i for i in items if i['tag'] in ('h1', 'h2', 'h3', 'h4')]
        first = heads[0]['text'] if heads else ''
        ps = texts(items, 'p')
        lis = texts(items, 'li')
        links = [i for i in items if i['tag'] == 'a' and i.get('text')]

        if idx == 0 and len(heads) >= 3 and heads[1]['text'].startswith('Vacation to'):
            blocks.append({'type': 'home_hero', 'badge': lis[0]['text'] if lis else '', 'title': heads[0]['text'], 'title_highlight': heads[1]['text'],
                           'subtitle': 'Explore 100s of Deals Today', 'image': img(s['bg'])})
            continue
        if idx == 0:
            main = next((h for h in heads if h['tag'] in ('h1', 'h2') and 'Reviews' not in h['text']), heads[0])
            t, hl = split_title(main.get('html'))
            badge = lis[0]['text'] if lis else ''
            if not lis or 'Reviews' in heads[0]['text']:
                badge = ''
            bullets = [l['text'] for l in (lis[1:] if badge else lis) if l['text'] not in ('Zero Obligation', '100% Free', '24hr Response')]
            note = next((h['text'] for h in heads if 'No credit card' in h['text']), '')
            blocks.append({'type': 'lp_hero', 'badge': badge, 'review_badge': not badge, 'title': t, 'title_highlight': hl, 'text': ps[0]['text'] if ps else '',
                           'bullets': bullets, 'card_title': 'Explore 100s of Deals Today', 'card_note': note, 'image': img(s['bg'])})
            continue
        if first in ('Prioritizing Your Safety',):
            blocks.append({'type': 'trustbar'})
            continue
        if s['h'] < 140 and texts(items, 'h3'):
            stats, cur_icon = [], None
            for it in items:
                if it['tag'] in ('i', 'svg') and icon(it) and 'chevron' not in icon(it):
                    cur_icon = icon(it)
                if it['tag'] == 'h3':
                    stats.append({'icon': cur_icon or 'star-1', 'value': it['text'], 'label': ''})
                if it['tag'] == 'p' and stats and not stats[-1]['label']:
                    stats[-1]['label'] = it['text']
            blocks.append({'type': 'lp_stats', 'items': stats})
            continue
        if first.startswith("Can't Find") or first.startswith('Can’t Find'):
            btns = [a['text'] for a in links]
            blocks.append({'type': 'lp_cta', 'title': first, 'text': ps[0]['text'] if ps else '', 'chips': [l['text'] for l in lis],
                           'primary': btns[0] if btns else 'Build my custom tour', 'secondary': btns[1] if len(btns) > 1 else 'Talk to a travel expert'})
            continue
        if 'DREAM TRIPS' in first.upper() and 'DIFFERENCE' in first.upper():
            cards, cur_icon = [], None
            for it in items:
                if it['tag'] in ('i', 'svg') and icon(it):
                    cur_icon = icon(it)
                if it['tag'] in ('h3', 'h4', 'h2') and it is not heads[0] and it is not heads[1]:
                    cards.append({'icon': cur_icon, 'title': it['text'], 'text': ''})
                if it['tag'] == 'p' and cards and not cards[-1]['text']:
                    cards[-1]['text'] = it['text']
            blocks.append({'type': 'lp_why', 'eyebrow': first.title(), 'title': heads[1]['text'],
                           'text': ps[0]['text'] if ps else '', 'cards': cards, 'button': links[-1]['text'] if links else 'Get Instant Quote'})
            continue
        if first == 'What Our Travelers Say':
            blocks.append({'type': 'lp_testimonials', 'title': first, 'summary': 'Excellent • 213+ Reviews on Google', 'image': img(s['bg'])})
            continue
        if first.startswith('Seamless Booking') or first.startswith('Easy Group Payments'):
            cards, cur_icon = [], None
            for it in items:
                if it['tag'] in ('i', 'svg') and icon(it):
                    cur_icon = icon(it)
                if it['tag'] in ('h3', 'h4') and it is not heads[0]:
                    cards.append({'icon': cur_icon, 'title': it['text'], 'text': ''})
                if it['tag'] == 'p' and cards and not cards[-1]['text']:
                    cards[-1]['text'] = it['text']
            blocks.append({'type': 'lp_payments', 'title': first, 'text': ps[0]['text'] if ps else '', 'cards': cards,
                           'button': (links[-1]['text'] if links else 'Get Quote Now!').strip()})
            continue
        if s.get('acc') and any(a.get('q') for a in s['acc']):
            blocks.append({'type': 'st_faq', 'title': first, 'faqs': [{'q': a['q'].strip(), 'a': re.sub(r'\s+', ' ', a['a'] or '').strip()} for a in s['acc'] if a.get('q')]})
            continue
        tiles = [b for b in s.get('bgs', []) if b.get('heading')]
        if len(tiles) >= 5:
            uniq = []
            for b in tiles:
                if b['heading'] not in [u['title'] for u in uniq]:
                    uniq.append({'title': b['heading'], 'image': img(b['bg']), 'region': ''})
            blocks.append({'type': 'lp_discover', 'title': first, 'text': ps[0]['text'] if ps else '', 'tiles': uniq[:6]})
            continue
        if any(i['tag'] == 'h5' for i in items) and any(i['tag'] == 'h6' for i in items):
            cards = []
            for it in items:
                if it['tag'] == 'h5':
                    cards.append({'title': it['text'], 'text': ''})
                elif it['tag'] == 'h6' and cards and not cards[-1]['text']:
                    cards[-1]['text'] = it['text']
            blocks.append({'type': 'st_perks', 'title': first, 'text': ps[0]['text'] if ps else '', 'cards': cards, 'button': (links[-1]['text'] if links else 'Get a Custom Quote Today').strip()})
            continue
        if first.startswith('Start Planning'):
            t = heads[0]['text'].split('\n')
            blocks.append({'type': 'lp_plan', 'title': t[0], 'title_highlight': t[1] if len(t) > 1 else '', 'text': ps[0]['text'] if ps else '',
                           'button': links[0]['text'] if links else 'Get Free Quote', 'micro': [l['text'] for l in lis], 'image': img(s['bg'])})
            continue
        pkg = []
        for a in items:
            m = re.match(r'^/package/([a-z0-9\-]+)/', a.get('href') or '')
            if m and m.group(1) not in pkg:
                pkg.append(m.group(1))
        if pkg:
            blocks.append({'type': 'lp_packages', 'title': first, 'text': ps[0]['text'] if ps else '', 'packages': pkg,
                           'modal': MODAL.get(slug, 'coach_quote')})
            continue
        if any((a.get('href') or '').startswith('/coach-tours-') or (a.get('href') or '') == '/new-coach-tours/' for a in items):
            cards, cur_icon = [], None
            for it in items:
                if it['tag'] in ('i', 'svg') and icon(it) and 'arrow' not in icon(it):
                    cur_icon = icon(it)
                if it['tag'] == 'h3' and it is not heads[0]:
                    cards.append({'icon': cur_icon, 'title': it['text'], 'tagline': '', 'text': '', 'bullets': [], 'url': None})
                elif it['tag'] == 'p' and cards:
                    if not cards[-1]['tagline']:
                        cards[-1]['tagline'] = it['text']
                    elif not cards[-1]['text']:
                        cards[-1]['text'] = it['text']
                elif it['tag'] == 'li' and cards:
                    cards[-1]['bullets'].append(it['text'])
                elif it['tag'] == 'a' and cards and it.get('href', '').startswith('/') and not cards[-1]['url']:
                    cards[-1]['url'] = it['href']
            bgs = [i['bg'] for i in items if i.get('bg')]
            for c, b in zip(cards, bgs):
                c['image'] = img(b)
            blocks.append({'type': 'lp_categories', 'title': first, 'text': ps[0]['text'] if ps else '', 'cards': cards})
            continue
        im = next((i['img'] for i in items if i.get('img')), None)
        if heads and ps:
            img_first = items and items[0].get('img') is not None
            blocks.append({'type': 'lp_intro', 'title': first, 'paragraphs': [clean_html(p.get('html', p['text'])) for p in ps],
                           'image': img(im), 'image_side': 'left' if img_first else 'right'})
            continue
        blocks.append({'type': 'unknown', 'first': first, 'id': s['id']})
    return blocks


for slug in slugs:
    data = json.load(open(os.path.join(json_dir, slug + '.json'), encoding='utf-8'))
    page_html = open(os.path.join(html_dir, slug + '.html'), encoding='utf-8').read()
    seo_title = H.unescape((re.search(r'<title>(.*?)</title>', page_html, re.S) or [None, ''])[1].strip())
    desc = re.search(r'<meta name="description" content="([^"]*)"', page_html)
    out = {
        'page': {'title': TITLES.get(slug, slug.replace('-', ' ').title()), 'template': 'landing',
                 'seo_title': seo_title, 'meta_description': H.unescape(desc.group(1)) if desc else None},
        'content': {'category': CATEGORY.get(slug), 'blocks': parse(slug, data)},
    }
    json.dump(out, open(os.path.join(out_dir, slug + '.json'), 'w', encoding='utf-8'), indent=1, ensure_ascii=False)
    print(slug, [b['type'] for b in out['content']['blocks']])
