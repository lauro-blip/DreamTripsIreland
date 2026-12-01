<?php

namespace App\Support;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;

/**
 * Admin > Menus (ported from the GoAustriaTours admin, wired to this site's navigation).
 * Defaults = config/navigation.php (the original site). The admin saves a full copy as JSON in the setting "menu_nav";
 * get() returns it cleaned, falling back to the defaults for anything missing. Every public menu reads Menus::get():
 * desktop header + mega menus, mobile menu, footer quick links, header button and the sticky consult bar.
 */
class Menus
{
    /** Dropdown panels a header item can open (partials/mega-{key}.blade.php). */
    public const PANELS = ['coach' => 'Coach Tours', 'styles' => 'Travel Styles', 'about' => 'About Us'];

    public static function defaults(): array
    {
        $nav = config('navigation');
        $main = array_map(fn ($it) => [
            'label' => $it['label'],
            'url' => $it['url'] ?? '',
            'mega' => $it['mega'] ?? '',
            'hidden' => false,
            // The original mobile menu leaves out Home and Contact Us (Contact sits under About Us there).
            'mobile' => ! in_array($it['url'] ?? '', ['/', '/contact-us/'], true),
            'all_label' => ($it['mega'] ?? '') === 'coach' ? 'All Coach Tours' : '',
        ], $nav['main']);

        $mega = $nav['mega'];
        $mega['about']['mobile_extra'] = [['title' => 'Contact Us', 'url' => '/contact-us/']];

        return [
            'main' => $main,
            'mega' => $mega,
            'footer_quick_links' => $nav['footer_quick_links'],
            'header_button' => 'Enquire',
            'sticky_title' => 'Consult with Our Ireland Experts',
            'sticky_button' => 'Request A Quote',
            'mobile_quote_button' => 'Get Instant Quote',
            'mobile_question_button' => 'Ask Us A Question',
            'mobile_tagline' => $nav['mobile_tagline'],
            'mobile_consultant_title' => $nav['mobile_consultant_title'],
            'mobile_consultant_text' => $nav['mobile_consultant_text'],
        ];
    }

    private static ?array $cache = null;

    public static function get(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $saved = json_decode((string) Setting::get('menu_nav', ''), true);

        return self::$cache = self::clean(is_array($saved) ? $saved : []);
    }

    public static function forget(): void
    {
        self::$cache = null;
    }

    /** Only known keys and safe values survive; anything missing comes from the defaults. */
    public static function clean(array $in): array
    {
        $d = self::defaults();
        $out = $d;

        if (isset($in['main']) && is_array($in['main'])) {
            $out['main'] = [];
            foreach (array_slice($in['main'], 0, 12) as $it) {
                $label = self::text($it['label'] ?? '', 40);
                $mega = array_key_exists((string) ($it['mega'] ?? ''), self::PANELS) ? $it['mega'] : '';
                $url = self::url($it['url'] ?? '');
                if ($label === '' || ($url === '' && $mega === '')) {
                    continue;
                }
                $out['main'][] = ['label' => $label, 'url' => $url, 'mega' => $mega, 'hidden' => (bool) ($it['hidden'] ?? false),
                    'mobile' => (bool) ($it['mobile'] ?? true), 'all_label' => self::text($it['all_label'] ?? '', 40)];
            }
            if (! $out['main']) {
                $out['main'] = $d['main'];
            }
        }

        if (isset($in['mega']) && is_array($in['mega'])) {
            foreach (array_keys(self::PANELS) as $key) {
                $p = $in['mega'][$key] ?? null;
                if (! is_array($p)) {
                    continue;
                }
                if (isset($p['items']) && is_array($p['items'])) {
                    $out['mega'][$key]['items'] = self::cards($p['items'], 8);
                }
                if ($key === 'coach' && isset($p['feature']) && is_array($p['feature'])) {
                    $f = $p['feature'];
                    $out['mega']['coach']['feature'] = [
                        'title' => self::text($f['title'] ?? '', 60), 'url' => self::url($f['url'] ?? ''), 'text' => self::text($f['text'] ?? '', 400),
                        'image' => self::image($f['image'] ?? ''), 'button' => self::text($f['button'] ?? '', 40),
                    ];
                }
                if ($key === 'about' && isset($p['mobile_extra']) && is_array($p['mobile_extra'])) {
                    $out['mega']['about']['mobile_extra'] = array_values(array_filter(array_map(fn ($l) => ['title' => self::text($l['title'] ?? '', 40), 'url' => self::url($l['url'] ?? '')], array_slice($p['mobile_extra'], 0, 6)), fn ($l) => $l['title'] !== '' && $l['url'] !== ''));
                }
            }
        }

        if (isset($in['footer_quick_links']) && is_array($in['footer_quick_links'])) {
            $out['footer_quick_links'] = array_values(array_filter(array_map(fn ($l) => ['label' => self::text($l['label'] ?? '', 40), 'url' => self::url($l['url'] ?? '')], array_slice($in['footer_quick_links'], 0, 12)), fn ($l) => $l['label'] !== '' && $l['url'] !== ''));
        }

        foreach (['header_button' => 30, 'sticky_title' => 80, 'sticky_button' => 30, 'mobile_quote_button' => 30, 'mobile_question_button' => 30, 'mobile_tagline' => 160, 'mobile_consultant_title' => 60, 'mobile_consultant_text' => 600] as $k => $max) {
            if (array_key_exists($k, $in)) {
                $v = self::text($in[$k], $max, $k === 'mobile_tagline');
                $out[$k] = $v !== '' ? $v : $d[$k];
            }
        }

        return $out;
    }

    private static function cards(array $items, int $max): array
    {
        $out = [];
        foreach (array_slice($items, 0, $max) as $it) {
            $c = ['title' => self::text($it['title'] ?? '', 60), 'url' => self::url($it['url'] ?? ''), 'image' => self::image($it['image'] ?? ''), 'text' => self::text($it['text'] ?? '', 400)];
            if (! empty($it['wide'])) {
                $c['wide'] = true;
            }
            if ($c['title'] !== '' && $c['url'] !== '') {
                $out[] = $c;
            }
        }

        return $out;
    }

    private static function text(mixed $v, int $max, bool $multiline = false): string
    {
        $v = strip_tags((string) $v);
        $v = $multiline ? preg_replace("/[^\\S\n]+/u", ' ', $v) : preg_replace('/\s+/u', ' ', $v);

        return mb_substr(trim((string) $v), 0, $max);
    }

    /** Site paths (/page/), https links, #anchors, mailto: and tel: only. */
    private static function url(mixed $v): string
    {
        $v = trim((string) $v);
        if ($v === '') {
            return '';
        }
        if (preg_match('#^(/|\#|https?://|mailto:|tel:)#i', $v) && ! preg_match('/[\s<>"\']/', $v)) {
            return mb_substr($v, 0, 300);
        }

        return '';
    }

    /** Image paths inside public/images only (from the media library or the original site images). */
    private static function image(mixed $v): string
    {
        $v = ltrim(trim((string) $v), '/');

        return preg_match('#^images/[A-Za-z0-9/_.\-]+\.(webp|jpe?g|png)$#', $v) ? $v : '';
    }

    /** Pages, packages and posts to pick from in the link pickers. */
    public static function linkChoices(): array
    {
        $pages = Page::where('is_published', true)->orderBy('title')->get(['slug', 'title'])
            ->map(fn ($p) => ['label' => 'Page: '.$p->title, 'url' => $p->slug === 'home' ? '/' : '/'.$p->slug.'/']);
        $packages = Package::published()->orderBy('title')->get(['slug', 'title'])
            ->map(fn ($p) => ['label' => 'Package: '.$p->title, 'url' => '/package/'.$p->slug.'/']);
        $posts = Post::published()->orderByDesc('published_at')->limit(40)->get(['slug', 'title'])
            ->map(fn ($p) => ['label' => 'Blog: '.$p->title, 'url' => '/'.$p->slug.'/']);

        return $pages->merge($packages)->merge($posts)->values()->all();
    }
}
