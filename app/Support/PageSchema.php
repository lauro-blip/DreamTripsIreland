<?php

namespace App\Support;

use App\Http\Controllers\Admin\ResourceController;
use App\Models\Page;
use Illuminate\Support\Str;

/**
 * Page builder data model (Admin > Pages), adapted from the GoAustriaTours admin's App\Support\Blocks.
 *
 * GoAustriaTours defines every block's fields by hand. This site's blocks were reproduced from the original site, so
 * their fields are INFERRED from the real content of all pages using the same template family: every key seen on any
 * block of a type becomes a field (text, long text, rich text, number, toggle, image, list of texts, group, or a
 * repeatable list of cards with its own fields). The same schema cleans what the editor sends back.
 *
 * Families: "home" (fixed sections, keyed), "style", "landing" (its own lp_* blocks + the style blocks) and "info".
 */
class PageSchema
{
    public const FAMILIES = ['home' => ['home'], 'style' => ['style'], 'landing' => ['landing', 'style'], 'info' => ['info']];

    /** Readable names for block types (others are derived from the type). */
    private const LABELS = [
        'hero' => 'Hero', 'trust' => 'Trust bar', 'why_book' => 'Why book with us', 'experience' => 'Choose your experience', 'featured' => 'Featured packages',
        'why_choose' => 'Why choose us', 'lifetime' => 'Lifetime experience counters', 'easy' => 'With us vs doing it yourself', 'faq' => 'FAQ',
        'testimonials' => 'Testimonials', 'steps' => '3 easy steps', 'discover' => 'Discover the best of Ireland', 'payments' => 'Easy group payments',
        'featured_in' => 'Featured-in logos', 'blog' => 'Blog posts',
    ];

    public static function family(Page $page): ?string
    {
        if ($page->slug === 'home' || $page->template === 'home') {
            return 'home';
        }

        return array_key_exists((string) $page->template, self::FAMILIES) && $page->template !== 'home' ? $page->template : null;
    }

    public static function label(string $type): string
    {
        return self::LABELS[$type] ?? Str::headline(preg_replace('/^(st|lp)_/', '', $type)).(str_starts_with($type, 'st_') ? '' : '');
    }

    // ---------------------------------------------------------------- page <-> editor blocks

    /** Editor blocks [{type, data, hidden}] for a page (home: its keyed sections in order). */
    public static function blocksOf(Page $page): array
    {
        $content = $page->content ?? [];
        if (self::family($page) === 'home') {
            return collect($content)->map(fn ($v, $k) => ['type' => (string) $k, 'data' => is_array($v) ? $v : ['value' => $v], 'hidden' => false])->values()->all();
        }

        return collect($content['blocks'] ?? [])->filter(fn ($b) => is_array($b) && isset($b['type']))->map(fn ($b) => [
            'type' => $b['type'],
            'data' => collect($b)->except(['type', 'hidden'])->all(),
            'hidden' => (bool) ($b['hidden'] ?? false),
        ])->values()->all();
    }

    /** Page content from (already cleaned) editor blocks. Keeps any top-level content keys besides "blocks". */
    public static function contentFrom(Page $page, array $blocks): array
    {
        if (self::family($page) === 'home') {
            $out = [];
            foreach ($blocks as $b) {
                $out[$b['type']] = array_keys($b['data']) === ['value'] ? $b['data']['value'] : $b['data'];
            }

            return $out;
        }
        $list = array_map(fn ($b) => ['type' => $b['type']] + $b['data'] + (! empty($b['hidden']) ? ['hidden' => true] : []), $blocks);

        return ['blocks' => $list] + collect($page->content ?? [])->except('blocks')->all();
    }

    // ---------------------------------------------------------------- schema inference

    /** type => ['label' => ..., 'fields' => [...], 'example' => data] for a family. Fixed for home. */
    public static function types(string $family): array
    {
        $templates = self::FAMILIES[$family] ?? [];
        $pages = $family === 'home'
            ? Page::where('slug', 'home')->get()
            : Page::whereIn('template', $templates)->get();
        $samples = [];
        foreach ($pages as $p) {
            foreach (self::blocksOf($p) as $b) {
                // landing pages also use the style blocks (st_*); info/style pages only their own
                if ($family === 'style' && ! str_starts_with($b['type'], 'st_') && $b['type'] !== 'lp_hero') {
                    continue;
                }
                $samples[$b['type']][] = $b['data'];
            }
        }
        // the split hero is shared by landing, style and info pages: offer every field any of them uses
        if (isset($samples['lp_hero'])) {
            foreach (Page::whereNotIn('template', ['home'])->whereNotIn('template', $templates)->get() as $p) {
                foreach (self::blocksOf($p) as $b) {
                    if ($b['type'] === 'lp_hero') {
                        $samples['lp_hero'][] = $b['data'];
                    }
                }
            }
        }
        $types = [];
        foreach ($samples as $type => $list) {
            $types[$type] = ['label' => self::label($type), 'fields' => self::inferObject($list), 'example' => $list[0]];
        }
        if ($family !== 'home') {
            uasort($types, fn ($a, $b) => strcmp($a['label'], $b['label']));
        }

        return $types;
    }

    /** Field list for a set of sample objects (union of their keys). */
    private static function inferObject(array $objects): array
    {
        $keys = [];
        foreach ($objects as $o) {
            foreach ((array) $o as $k => $v) {
                $keys[$k][] = $v;
            }
        }
        $fields = [];
        foreach ($keys as $k => $values) {
            $fields[] = ['key' => (string) $k, 'label' => Str::headline((string) $k)] + self::infer((string) $k, $values);
        }

        return $fields;
    }

    private static function infer(string $key, array $values): array
    {
        $present = array_values(array_filter($values, fn ($v) => $v !== null && $v !== ''));
        $first = $present[0] ?? null;

        if (is_bool($first) || $key === 'hide_mobile' || str_starts_with($key, 'is_') || str_starts_with($key, 'show_')) {
            return ['kind' => 'bool'];
        }
        // a field holding both numbers and words (a stat reading "Bespoke") is edited as text, or saving would zero the word
        if ((is_int($first) || is_float($first)) && collect($present)->every(fn ($v) => is_numeric($v))) {
            return ['kind' => 'number'];
        }
        if (is_array($first)) {
            $lists = array_filter($present, 'is_array');
            if (array_is_list($first)) {
                $items = array_merge(...array_map('array_values', $lists));
                if ($items && collect($items)->every(fn ($x) => is_array($x) && ! array_is_list($x))) {
                    return ['kind' => 'items', 'fields' => self::inferObject($items)];
                }
                if (collect($items)->every(fn ($x) => is_string($x) || is_numeric($x))) {
                    return collect($items)->contains(fn ($x) => self::isImage($key, (string) $x)) ? ['kind' => 'images'] : ['kind' => 'strings'];
                }

                return ['kind' => 'json'];
            }

            return ['kind' => 'group', 'fields' => self::inferObject($lists)];
        }
        $strings = array_map('strval', $present);
        if (collect($strings)->contains(fn ($s) => self::isImage($key, $s))) {
            return ['kind' => 'image'];
        }
        if (in_array($key, ['html', 'body'], true) || collect($strings)->contains(fn ($s) => (bool) preg_match('/<(p|br|ul|li|strong|em|a|h[2-6])\b/i', $s))) {
            return ['kind' => 'html'];
        }
        if (collect($strings)->contains(fn ($s) => mb_strlen($s) > 90 || str_contains($s, "\n")) || in_array($key, ['text', 'description', 'answer', 'quote', 'intro', 'subtitle', 'lead', 'note'], true)) {
            return ['kind' => 'textarea'];
        }
        if (in_array($key, ['url', 'link', 'href'], true) || str_ends_with($key, '_url')) {
            return ['kind' => 'url'];
        }

        return ['kind' => 'text'];
    }

    private static function isImage(string $key, string $value): bool
    {
        return (bool) preg_match('#^images/[^\s]+\.(webp|png|jpe?g|svg|gif)$#i', $value)
            || (preg_match('/(^|_)(image|images|img|photo|avatar|logo|bg|background|thumb|icon_image|cover|covers)$/', $key) && preg_match('/\.(webp|png|jpe?g|svg)$/i', $value));
    }

    // ---------------------------------------------------------------- cleaning

    /** Cleans editor blocks against the family's types: unknown types/fields are dropped, values are typed and made safe. */
    public static function clean(array $raw, string $family, bool $fixed = false): array
    {
        $types = self::types($family);
        $out = [];
        foreach ($raw as $b) {
            $type = (string) ($b['type'] ?? '');
            if (! isset($types[$type]) || ! is_array($b['data'] ?? null)) {
                continue;
            }
            $out[] = ['type' => $type, 'data' => self::cleanObject($b['data'], $types[$type]['fields']), 'hidden' => ! $fixed && ! empty($b['hidden'])];
        }

        return $out;
    }

    private static function cleanObject(array $in, array $fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            if (array_key_exists($f['key'], $in)) {
                $out[$f['key']] = self::cleanValue($in[$f['key']], $f);
            }
        }

        return $out;
    }

    private static function cleanValue(mixed $v, array $f): mixed
    {
        return match ($f['kind']) {
            'bool' => (bool) $v,
            'number' => is_numeric($v) ? $v + 0 : 0,
            'image' => self::cleanImage($v),
            'images' => array_values(array_filter(array_map([self::class, 'cleanImage'], (array) $v))),
            'url' => self::cleanUrl($v),
            'html' => (string) app(ResourceController::class)->sanitizeHtmlPublic((string) $v),
            'textarea' => mb_substr(trim(strip_tags((string) $v)), 0, 10000),
            'strings' => array_values(array_map(fn ($s) => mb_substr(trim(strip_tags((string) $s)), 0, 10000), array_filter((array) $v, fn ($s) => is_scalar($s) && trim((string) $s) !== ''))),
            'items' => array_values(array_map(fn ($it) => self::cleanObject((array) $it, $f['fields']), array_filter((array) $v, 'is_array'))),
            'group' => self::cleanObject((array) $v, $f['fields']),
            'json' => is_array($v) ? $v : (json_decode((string) $v, true) ?? []),
            default => mb_substr(trim(strip_tags((string) $v)), 0, 500),
        };
    }

    public static function cleanImage(mixed $v): string
    {
        $v = ltrim(trim((string) $v), '/');

        return preg_match('#^images/[A-Za-z0-9/_.\-]+\.(webp|png|jpe?g|svg|gif)$#', $v) ? $v : '';
    }

    private static function cleanUrl(mixed $v): string
    {
        $v = trim((string) $v);

        return $v === '' || (preg_match('#^(/|\#|https?://|mailto:|tel:)#i', $v) && ! preg_match('/[\s<>"\']/', $v)) ? mb_substr($v, 0, 500) : '';
    }

    // ---------------------------------------------------------------- photo picker

    /** Original-site photos (public/images/wp, full-size WebP only) for the photo picker's "Site photos" tab. */
    public static function siteImages(): array
    {
        return cache()->remember('pb.site-images', 3600, function () {
            $out = [];
            $root = public_path('images/wp');
            if (! is_dir($root)) {
                return [];
            }
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                $name = $file->getFilename();
                if (! str_ends_with($name, '.webp') || preg_match('/-(480|960|1600)w\.webp$/', $name)) {
                    continue;
                }
                $rel = 'images/wp/'.str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                $thumb = preg_replace('/\.webp$/', '-480w.webp', $rel);
                $out[] = ['ref' => $rel, 'label' => Str::headline(pathinfo($name, PATHINFO_FILENAME)), 'thumb' => asset(is_file(public_path($thumb)) ? $thumb : $rel)];
            }
            usort($out, fn ($a, $b) => strcmp($b['ref'], $a['ref']));

            return $out;
        });
    }
}
