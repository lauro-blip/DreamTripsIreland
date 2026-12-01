"""Convert structured dumps of the travel-style landing pages (Solo, Women, Seniors, Group trip)
into block content for the seeder (database/seeders/content/<slug>.json, template "style").

Usage: python -I style_blocks.py <json_dir> <crawl_html_dir> <out_dir> <slug> [slug...]
Sections are classified by content; anything unrecognised is emitted as type "unknown" for review.
"""
import html as H
import json
import os
import re
import sys

json_dir, html_dir, out_dir, *slugs = sys.argv[1:]

TITLES = {'solo-tours': 'Solo Tours', 'tours-for-women': 'Tours for Women', 'tours-for-seniors': 'Tours for Seniors',
          'the-ultimate-ireland-group-trip-limited-spots-available': 'Group Tours'}

# live card titles -> package slugs (titles carry extra text like "(11-Day Tour)")
PKG_MATCH = [
    ('historical ireland', 'historical-ireland-2'), ('haunted ireland', 'haunted-ireland'), ('short break away', 'short-break-away'),
    ('jewels of ireland', 'jewels-of-ireland'), ('irish adventure', 'irish-adventure'), ('irish gold', 'irish-gold'),
    ('live in luxury', 'live-in-luxury'), ('relaxed pace', 'relaxed-pace'), ('the full circle', 'the-full-circle'),
    ('wild atlantic way', 'wild-atlantic-way'), ('southern loop', 'southern-loop'), ('honeymoon', 'honeymoon'),
    ('irish odyssey', 'irish-odyssey'), ('irish legends', 'irish-legends-tour'), ('best of ireland south', 'best-of-ireland-south'),
    ('taste of ireland', 'taste-of-ireland'), ('spiritual tour', 'irelands-spiritual-tour'), ('irish heritage', 'irish-heritage-and-dromoland-castle'),
]


def img(rel):
    if not rel:
        return None
    rel = re.sub(r'-\d+x\d+(?=\.\w+$)', '', rel)
    base, ext = os.path.splitext(rel)
    return 'images/wp/' + (rel if ext.lower() in ('.svg', '.gif') else base + '.webp')


def T(s):
    return re.sub(r'\s+', ' ', H.unescape(s or '')).strip()


def icon(it):
    c = (it.get('icon') or '').strip()
    if c.startswith('icon-'):
        return c[5:].split()[0]
    m = re.search(r'e-(?:fas|fab|far)-([a-z0-9-]+)', c)
    return 'svg:' + m.group(1) if m else None


def heads(items, *tags):
    return [i for i in items if i['tag'] in (tags or ('h1', 'h2', 'h3', 'h4', 'h5', 'h6'))]


def uniq_cards(cards, key='title'):
    out, seen = [], set()
    for c in cards:
        if c[key] in seen:
            continue
        seen.add(c[key])
        out.append(c)
    return out


def modal_for(p):
    return {'#self-drive-popup': 'self_drive_question', '#popup-chauffeur': 'chauffeur_quote', '#popup-coach': 'coach_quote',
            '#coach-tours-popup': 'coach_question', '#chauffeur-driven-popup': 'chauffeur_question', '#save-1000-quote': 'enquire',
            '#group-tours-quote': 'group'}.get(p or '', 'quote')


def classify(idx, s):
    items, hs = s['items'], heads(s['items'])
    first = T(hs[0]['text']) if hs else ''
    low = first.lower()
    if s['acc'] and any(a.get('q') for a in s['acc']):
        return 'faq'
    if any(re.match(r'^\d\d\s*\n?\s*(Days|Hours)', i.get('text', '')) for i in items if i['tag'] == 'li'):
        return 'hero' if idx == 0 else 'countdown'
    if idx == 0:
        return 'hero'
    if low.startswith('download'):
        return 'download'
    if low.startswith('important information'):
        return 'info'
    if low == 'gallery' or 'through women' in low:
        return 'gallery'
    if any(k in low for k in ('say', 'saying', 'experienced')) and any(i['tag'] == 'h6' for i in items):
        return 'testimonials'
    if any(re.match(r'^From \$', T(i.get('text', ''))) for i in items if i['tag'] in ('h5', 'h6')):
        return 'packages'
    if len([b for b in s['bgs'] if b['heading']]) >= 3 and any((i.get('text') or '').lower().startswith('ask a travel') for i in items):
        return 'destinations'
    if any('layer_1' in (i.get('img') or '').lower() for i in items):
        return 'styles'
    if s['h'] <= 310 and any(i['tag'] == 'a' for i in items) and len(hs) <= 4:
        return 'promo' if any('group-136' in (i.get('img') or '').lower() or 'flash' in T(i.get('text', '')).lower() for i in items) else 'offer_band'
    if any(i['tag'] == 'h5' for i in items) and any(i['tag'] == 'h6' for i in items) and not any(i['tag'] == 'p' for i in items):
        return 'perks'
    links = [l for l in s.get('links', []) if re.match(r'^/(20\d\d/\d\d/\d\d/)?[a-z0-9\-]+/$', l['href']) and 'read more' in l['text'].lower()]
    if links and any(i['tag'] == 'h2' for i in items):
        return 'posts'
    if links:
        return 'blog_featured'
    icons_imgs = [i for i in items if i['tag'] == 'img']
    if len(heads(items, 'h3')) >= 4 and len(icons_imgs) >= 3 and not any(i['tag'] == 'a' for i in items):
        return 'easy'
    if len([i for i in items if i['tag'] in ('i', 'svg') and icon(i)]) >= 3 and len(heads(items, 'h3')) >= 4:
        return 'features_list' if any(i['tag'] == 'img' for i in items) or len(heads(items, 'h3')) >= 6 and s['h'] > 800 else 'features'
    if len([i for i in items if i['tag'] == 'a' and 'get in touch' in T(i.get('text')).lower()]) >= 3:
        return 'destinations'
    if any(i['tag'] == 'img' for i in items) and any(i['tag'] == 'a' for i in items):
        return 'split'
    return 'unknown'


def build(kind, s):
    items, hs = s['items'], heads(s['items'])
    first = T(hs[0]['text']) if hs else ''
    ps = [T(i['text']) for i in items if i['tag'] == 'p' and T(i['text'])]
    links = [i for i in items if i['tag'] == 'a' and T(i.get('text'))]
    imgs = [img(i['img']) for i in items if i.get('img')]
    b = {'type': 'st_' + kind}

    if kind == 'hero':
        b.update({'title': first, 'subtitle': T(hs[1]['text']) if len(hs) > 1 else '',
                  'image': img(s['bgs'][0]['bg']) if s['bgs'] else img(s['bg'])})
        q = [i for i in items if i['tag'] == 'p' and len(T(i['text'])) > 60]
        b['quote'] = {'text': T(q[0]['text']) if q else '', 'name': T(next((h['text'] for h in hs if h['tag'] == 'h6' and h['text'].strip().startswith('-')), '')).lstrip('- '),
                      'avatar': imgs[0] if imgs else None}
        b['countdown'] = any(re.match(r'^\d\d\s*Days', T(i.get('text', ''))) for i in items if i['tag'] == 'li')
        b['survey_subtitle'] = next((T(h['text']) for h in hs if 'access our' in h['text'].lower()), '')
        b['survey_title'] = next((T(h['text']) for h in hs if 'survey' in h['text'].lower()), 'Complete the Survey Below')
    elif kind == 'features':
        cards, cur = [], None
        for it in items:
            if it['tag'] in ('i', 'svg') and icon(it):
                cur = icon(it)
            elif it['tag'] == 'h3' and T(it['text']) != first:
                cards.append({'icon': cur, 'title': T(it['text']), 'text': ''})
            elif it['tag'] == 'p' and cards and not cards[-1]['text']:
                cards[-1]['text'] = T(it['text'])
        b.update({'title': first, 'text': T(hs[1]['text']) if len(hs) > 1 and hs[1]['tag'] == 'h4' else '', 'cards': uniq_cards(cards)})
    elif kind in ('offer_band', 'promo'):
        b.update({'title': first, 'right_title': T(hs[1]['text']) if len(hs) > 1 else '', 'text': T(hs[2]['text']) if len(hs) > 2 else (ps[0] if ps else ''),
                  'button': T(links[0]['text']) if links else 'Get Offers Now', 'modal': modal_for(links[0].get('popup') if links else None), 'images': imgs})
    elif kind == 'split':
        b.update({'title': first, 'text': ps, 'button': T(links[0]['text']) if links else '', 'modal': modal_for(links[0].get('popup') if links else None),
                  'image': imgs[0] if imgs else None, 'image_side': 'left' if items and items[0].get('img') else 'right'})
    elif kind == 'styles':
        cards = []
        for it in items:
            if it.get('img') and 'layer_1' in it['img'].lower():
                cards.append({'icon_image': img(it['img']), 'title': '', 'text': ''})
            elif it['tag'] == 'h4' and cards and not cards[-1]['title']:
                cards[-1]['title'] = T(it['text'])
            elif it['tag'] == 'p' and cards and not cards[-1]['text'] and 'reviews' not in it['text']:
                cards[-1]['text'] = T(it['text'])
            elif it['tag'] == 'a' and cards and it.get('popup') and 'modal' not in cards[-1]:
                cards[-1]['modal'] = modal_for(it['popup'])
        photos = [img(x['bg']) for x in s['bgs'] if x['w'] > 200]
        for c, ph in zip(cards, photos):
            c['image'] = ph
        b.update({'title': first, 'text': T(hs[1]['text']) if len(hs) > 1 else '', 'cards': cards})
    elif kind == 'features_list':
        rows, cur = [], None
        sub = None
        for it in items:
            if it['tag'] in ('i', 'svg') and icon(it):
                cur = icon(it)
            elif it['tag'] == 'h3' and T(it['text']) != first:
                if cur is None and sub is None:
                    sub = T(it['text'])
                else:
                    rows.append({'icon': cur, 'title': T(it['text']), 'text': ''})
                    cur = None
            elif it['tag'] == 'p' and rows and not rows[-1]['text']:
                rows[-1]['text'] = T(it['text'])
        intro = next((T(i['text']) for i in items if i['tag'] == 'p'), '')
        b.update({'title': first, 'text': intro, 'subtitle': sub or '', 'items': rows, 'images': imgs[:3] or [img(x['bg']) for x in s['bgs']][:3]})
    elif kind == 'packages':
        cards = []
        for it in items:
            t = T(it.get('text'))
            if it['tag'] == 'h4':
                cards.append({'title': t, 'features': []})
            elif it['tag'] == 'li' and cards and it.get('text') and not re.search(r'booked today|deal ends|hours left|go up in', t, re.I):
                cards[-1]['features'].append(t)
            elif it['tag'] == 'p' and cards and len(t) > 60 and 'description' not in cards[-1]:
                cards[-1]['description'] = t
        for c in cards:
            c['package'] = next((slug for k, slug in PKG_MATCH if k in c['title'].lower()), None)
        b.update({'title': first, 'text': T(hs[1]['text']) if len(hs) > 1 and hs[1]['tag'] == 'h4' else '', 'cards': uniq_cards(cards),
                  'note': next((p for p in ps if p.lower().startswith('please note')), '')})
    elif kind == 'destinations':
        tiles = []
        for x in s['bgs']:
            if x['heading'] and x['heading'] not in [t['title'] for t in tiles]:
                tiles.append({'title': T(x['heading']), 'image': img(x['bg']), 'text': ''})
        for t in tiles:
            idx = next((k for k, it in enumerate(items) if T(it.get('text')) == t['title']), None)
            if idx is not None and idx + 1 < len(items):
                t['text'] = T(items[idx + 1].get('text'))
        if not tiles:  # backgrounds without headings: pair them with the h4 titles in order
            titles = [i for i in items if i['tag'] == 'h4']
            for x, t in zip(s['bgs'], titles):
                tiles.append({'title': T(t['text']), 'image': img(x['bg']), 'text': ''})
            for t in tiles:
                k = next((k for k, it in enumerate(items) if T(it.get('text')) == t['title']), None)
                if k is not None and k + 1 < len(items) and items[k + 1]['tag'] == 'p':
                    t['text'] = T(items[k + 1]['text'])
        is_group = any('get in touch' in T(i.get('text')).lower() for i in items)
        b.update({'title': first if is_group else '', 'text': T(hs[1]['text']) if is_group and len(hs) > 1 else '', 'tiles': tiles,
                  'button': 'Get in Touch' if is_group else 'Ask A Travel Expert'})
    elif kind == 'countdown':
        h5 = next((T(i['text']) for i in items if i['tag'] == 'h5'), '')
        h3 = next((T(i['text']) for i in items if i['tag'] == 'h3'), '')
        b.update({'title': h3, 'subtitle': h5, 'text': ps[0] if ps else '', 'button': T(links[-1]['text']) if links else 'Get Offer',
                  'badge': 'GET $1,000 OFF', 'image': img(s['bgs'][0]['bg']) if s['bgs'] else None, 'deadline': None})
    elif kind == 'blog_featured':
        cards = []
        for it in items:
            if it.get('img'):
                cards.append({'image': img(it['img']), 'title': '', 'text': '', 'url': None})
            elif it['tag'] == 'h4' and T(it['text']) != first and cards and not cards[-1]['title']:
                cards[-1]['title'] = T(it['text'])
            elif it['tag'] == 'p' and cards and not cards[-1]['text']:
                cards[-1]['text'] = T(it['text'])
            elif it['tag'] == 'a' and cards and not cards[-1]['url']:
                cards[-1]['url'] = re.sub(r'^/20\d\d/\d\d/\d\d/', '/', it['href'])
        b.update({'title': first, 'text': T(hs[1]['text']) if len(hs) > 1 else '', 'cards': uniq_cards([c for c in cards if c['title']])})
    elif kind == 'posts':
        slugs_ = []
        for l in s['links']:
            m = re.match(r'^/(?:20\d\d/\d\d/\d\d/)?([a-z0-9\-]+)/$', l['href'])
            if m and m.group(1) not in slugs_:
                slugs_.append(m.group(1))
        b.update({'posts': slugs_[:3]})
    elif kind == 'perks':
        cards = []
        for it in items:
            if it['tag'] == 'h5':
                cards.append({'title': T(it['text']), 'text': ''})
            elif it['tag'] == 'h6' and cards and not cards[-1]['text']:
                cards[-1]['text'] = T(it['text'])
        b.update({'title': first, 'text': T(hs[1]['text']) if len(hs) > 1 and hs[1]['tag'] == 'h4' else '', 'cards': uniq_cards(cards),
                  'button': T(links[-1]['text']) if links else 'Get a Custom Quote Today'})
    elif kind == 'gallery':
        tiles = []
        for x in s['bgs']:
            if x['heading'] and x['w'] > 0 and x['heading'] not in [t['title'] for t in tiles]:
                tiles.append({'title': T(x['heading']).title() if x['heading'].islower() else T(x['heading']), 'image': img(x['bg'])})
        b.update({'title': first, 'text': ps[0] if ps else (T(hs[1]['text']) if len(hs) > 1 else ''), 'tiles': tiles})
    elif kind == 'easy':
        cards, cur = [], None
        for it in items:
            if it.get('img'):
                cur = img(it['img'])
            elif it['tag'] == 'h3' and T(it['text']) != first:
                cards.append({'icon_image': cur, 'title': T(it['text']), 'text': ''})
            elif it['tag'] == 'p' and cards and not cards[-1]['text']:
                cards[-1]['text'] = T(it['text'])
        b.update({'title': first, 'cards': uniq_cards(cards)})
    elif kind == 'testimonials':
        b.update({'title': first})
    elif kind == 'info':
        rows = []
        for it in items:
            if it.get('img'):
                rows.append({'icon_image': img(it['img']), 'text': ''})
            elif it['tag'] == 'p' and rows and not rows[-1]['text']:
                rows[-1]['text'] = T(it['text'])
        right = [h for h in hs[1:]]
        b.update({'title': first, 'items': rows, 'right_title': T(right[0]['text']) if right else '', 'right_text': ps[-1] if ps and len(ps) > len(rows) else ''})
    elif kind == 'faq':
        b.update({'title': first, 'faqs': [{'q': T(a['q']), 'a': T(a['a'])} for a in s['acc'] if a.get('q')]})
    elif kind == 'download':
        b.update({'title': first, 'text': ps[0] if ps else '', 'images': imgs, 'button': T(links[0]['text']) if links else 'Download Now'})
    else:
        b.update({'first': first, 'id': s['id'], 'h': s['h']})
    return b


for slug in slugs:
    data = json.load(open(os.path.join(json_dir, slug + '.json'), encoding='utf-8'))
    page_html = open(os.path.join(html_dir, slug + '.html'), encoding='utf-8').read()
    seo_title = H.unescape((re.search(r'<title>(.*?)</title>', page_html, re.S) or [None, ''])[1].strip())
    desc = re.search(r'<meta name="description" content="([^"]*)"', page_html)
    blocks = []
    for i, s in enumerate(data):
        if s['h'] < 40 and not s['items']:
            continue
        kind = classify(i, s)
        if kind == 'unknown' and s['h'] < 60:
            continue
        blocks.append(build(kind, s))
    out = {'page': {'title': TITLES.get(slug, slug), 'template': 'style', 'seo_title': seo_title, 'meta_description': H.unescape(desc.group(1)) if desc else None},
           'content': {'blocks': blocks}}
    json.dump(out, open(os.path.join(out_dir, slug + '.json'), 'w', encoding='utf-8'), indent=1, ensure_ascii=False)
    print(slug, [b['type'][3:] for b in blocks])
