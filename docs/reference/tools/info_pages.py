"""Build seeder content (database/seeders/content/<slug>.json) for the older-template pages
(About, Team, Testimonials, Contact, FAQs, Group payment, Thank you) from the rendered-text dumps.
Usage: python -I info_pages.py <text_dir> <crawl_html_dir> <out_dir>
"""
import html as H
import json
import os
import re
import sys

text_dir, html_dir, out_dir = sys.argv[1:4]


def sections(slug):
    t = open(os.path.join(text_dir, slug + '.txt'), encoding='utf-8').read()
    out = {}
    for part in t.split('##### ')[1:]:
        head, *lines = part.splitlines()
        idx = int(head.split()[0])
        out[idx] = [l.strip() for l in lines if l.strip() and not l.startswith(('IMG:', 'BG:', 'ICONS:', 'LINKS:'))]
    return out


def seo(slug):
    s = open(os.path.join(html_dir, slug + '.html'), encoding='utf-8').read()
    title = H.unescape((re.search(r'<title>(.*?)</title>', s, re.S) or [None, ''])[1].strip())
    d = re.search(r'<meta name="description" content="([^"]*)"', s)
    return title, (H.unescape(d.group(1)) if d else None)


def page(slug, title, blocks, **extra):
    st, md = seo(slug)
    data = {'page': {'title': title, 'template': 'info', 'seo_title': st, 'meta_description': md, **extra}, 'content': {'blocks': blocks}}
    json.dump(data, open(os.path.join(out_dir, slug + '.json'), 'w', encoding='utf-8'), indent=1, ensure_ascii=False)
    print(slug, [b['type'] for b in blocks])


ICONS = ['images/wp/2024/09/9449590-1.webp', 'images/wp/2024/09/9449590-1-1.webp', 'images/wp/2024/09/9449590-1-2.webp']
photo_hero = {'type': 'hero', 'variant': 'photo', 'title': 'Discover the Best Value', 'title_highlight': 'Vacation to Ireland', 'quiz': True, 'image': 'images/wp/2026/06/moher.webp'}

# --- About us --------------------------------------------------------------
a = sections('about-us')
icons = [{'image': ICONS[k], 'title': a[1][k * 2], 'text': a[1][k * 2 + 1]} for k in range(3)]
why = a[4]
page('about-us', 'About Us', [
    {'type': 'hero', 'variant': 'dark', 'title': 'About Us', 'quiz': True, 'icons': icons},
    {'type': 'reviews'},
    {'type': 'story', 'paragraphs': a[3][:4], 'image': 'images/wp/2024/09/Rectangle-3089.webp',
     'welcome_title': 'Welcome to the Best Travel Deals in Ireland', 'welcome_image': 'images/wp/2024/09/Frame-1000008328.webp'},
    {'type': 'why_box', 'title': why[0], 'items': [{'title': why[k], 'text': why[k + 1]} for k in range(1, len(why) - 1, 2)],
     'image': 'images/wp/2024/10/Rectangle-3069-5.webp'},
    {'type': 'testimonials', 'title': 'Our Testimonials', 'placement': 'home'},
    {'type': 'guide'}, {'type': 'band'}, {'type': 'reviews'},
])

# --- Meet the team ---------------------------------------------------------
team = [
    ('Jessica Murphy', 'Sales Manager', 'images/wp/2026/04/jessica.webp'), ('Saoirse', 'Senior Travel Advisor', 'images/wp/2026/04/Saoirse.webp'),
    ('Colin', 'Senior Travel Advisor', 'images/wp/2026/04/Colin.webp'), ('Kyron', 'Senior Travel Advisor', 'images/wp/2026/04/Kyron.webp'),
    ('Yasmina', 'Senior Travel Advisor', 'images/wp/2026/04/Yasmina.webp'), ('Brian', 'Senior Travel Advisor', 'images/wp/2026/04/Brian.webp'),
    ('Thaila', 'Senior Travel Advisor', 'images/wp/2026/11/Thaila.webp'), ('Luke', 'Senior Travel Advisor', 'images/wp/2026/11/Luke.webp'),
    ('Lisa', 'Senior Travel Advisor', 'images/wp/2026/11/Lisa.webp'),
]
t = sections('travel-agents')[1]
members = []
for name, role, img in team:
    bio = ''
    if name in t:
        k = t.index(name)
        nxt = t[k + 2] if k + 2 < len(t) else ''
        bio = nxt if len(nxt) > 40 else ''
    members.append({'name': name, 'role': role, 'image': img, 'bio': bio})
page('travel-agents', 'Meet The Team', [
    {'type': 'hero', 'variant': 'photo', 'title': 'Meet The Team', 'image': 'images/wp/2025/10/day-1-69035c4de8472.webp'},
    {'type': 'team', 'members': members},
    {'type': 'testimonials', 'title': 'Our Testimonials', 'placement': 'home'},
    {'type': 'guide'}, {'type': 'band'}, {'type': 'reviews'},
])

# --- Testimonials ------------------------------------------------------------
tt = sections('testimonial')
small_icons = [{'image': ICONS[k], 'title': tt[1][k * 4] if False else ['Safety First', 'Certified Guides', 'Best Deals'][k],
                'text': ['Your safety is our top priority. We ensure that all our tours adhere to the highest safety standards.',
                         'Our guides are fully trained and certified in first aid and safety protocols',
                         'Our packages are pocket friendly and fun filled. We ensure that you enjoy every moment'][k]} for k in range(3)]
ready = next(l for l in tt[4] if len(l) > 120)
page('testimonial', 'Testimonials', [
    photo_hero, {'type': 'icon_row', 'items': small_icons}, {'type': 'reviews'},
    {'type': 'testimonials', 'title': 'Our Testimonials', 'placement': 'testimonials', 'layout': 'masonry'},
    {'type': 'rich', 'title': 'Ready to Start?', 'html': '<p>' + H.escape(ready) + '</p>', 'button': 'Get Free Quote', 'image': 'images/wp/2024/10/Frame-12.webp'},
    {'type': 'band'}, {'type': 'reviews'},
])

# --- FAQs (live page shows lorem-ipsum filler; the real FAQs are shown instead) -----------------
page('faqs', 'FAQs', [
    photo_hero, {'type': 'icon_row', 'items': small_icons}, {'type': 'reviews'},
    {'type': 'faqs', 'title': 'Frequently Asked Questions'},
    {'type': 'rich', 'title': 'Ready to Start?', 'html': '<p>' + H.escape(ready) + '</p>', 'button': 'Get Free Quote', 'image': 'images/wp/2024/10/Frame-12.webp'},
    {'type': 'band'}, {'type': 'reviews'},
])

# --- Contact ------------------------------------------------------------------------------
page('contact-us', 'Contact Us', [photo_hero, {'type': 'contact', 'text': ''}, {'type': 'band'}, {'type': 'reviews'}])

# --- Group payment ----------------------------------------------------------------------------
g = sections('group-payment')


def paras(lines, skip=()):
    out = []
    for l in lines:
        if l in skip:
            continue
        if re.match(r'^\d\.\s', l):
            out.append('<p><strong>' + H.escape(l) + '</strong></p>')
        elif len(l) < 70 and not l.endswith('.'):
            out.append('<h3>' + H.escape(l) + '</h3>')
        else:
            out.append('<p>' + H.escape(l) + '</p>')
    return '\n'.join(out)


tail = [l for l in g[4] if 'Toll Free' not in l]
page('group-payment', 'Group Payment', [
    photo_hero,
    {'type': 'rich', 'title': 'Group Payment', 'html': paras(g[1][1:]), 'image': 'images/wp/2023/11/group-tour-photo-683996700c667.webp'},
    {'type': 'rich', 'html': paras(g[2]), 'image': 'images/wp/2023/11/o-ONLINE-BOOKING-facebook.webp'},
    {'type': 'rich', 'html': paras(g[3]), 'image': 'images/wp/2023/11/customer-support-20121.webp'},
    {'type': 'rich', 'html': paras(tail) + '\n<p>Call us on <a href="tel:+18662176803">+1 866-217-6803</a>.</p>'},
])

# --- Thank you ----------------------------------------------------------------------------------
th = sections('thank-you')
page('thank-you', 'Thank You', [{'type': 'thanks', 'kicker': th[0][0], 'title': th[1][0], 'paragraphs': [l for l in th[1][1:] if len(l) > 60]}], noindex=True)
