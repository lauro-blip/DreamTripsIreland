<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Admin > Design (ported from the GoAustriaTours admin): the public site's colour tokens, heading/body fonts,
 * button shape and heading case. Saved as settings "design_*". css() returns overrides ONLY for what differs from
 * the brand defaults (resources/css/app.css @theme), so an untouched design adds nothing to the page.
 * Note: the tokens drive the shared colours; a few one-off section colours measured from the original site are fixed.
 */
class Design
{
    public const DEFAULTS = [
        'orange' => '#ff9e0d', 'orange_deep' => '#e65c00', 'green_950' => '#13331e', 'green_900' => '#11311c',
        'green_700' => '#046141', 'navy' => '#001c25', 'ink' => '#181818', 'beige' => '#ece8df', 'cream' => '#f8f7f3', 'mint' => '#eaf8f1',
        'font_heading' => 'lora', 'font_body' => 'manrope', 'buttons' => 'square', 'heading_case' => 'upper',
    ];

    /** key => [label, help, CSS custom properties it sets] */
    public const COLORS = [
        'orange' => ['Accent (buttons, stars, highlights)', 'Main call-to-action colour.', ['--color-orange']],
        'orange_deep' => ['Deep accent', 'Form frames and strong highlights.', ['--color-orange-deep']],
        'green_950' => ['Header and trust bar', 'Navigation bar, sticky header.', ['--color-green-950']],
        'green_900' => ['Dark sections and footer', 'Package cards, footer, dark bands.', ['--color-green-900']],
        'green_700' => ['Icon circles', 'Small green details.', ['--color-green-700']],
        'navy' => ['Navy (top bar, dark text bands)', '', ['--color-navy-950']],
        'ink' => ['Headings on light backgrounds', '', ['--color-ink']],
        'beige' => ['Beige sections', 'Featured packages, FAQ items.', ['--color-beige']],
        'cream' => ['Cream sections', '', ['--color-cream', '--color-cream-2']],
        'mint' => ['Mint sections', 'Group payments, menus.', ['--color-mint']],
    ];

    public const FONTS_HEADING = [
        'lora' => ['Lora (brand)', "'Lora', Georgia, serif"],
        'georgia' => ['Georgia (classic serif)', "Georgia, 'Times New Roman', serif"],
        'inter' => ['Inter (modern sans)', "'Inter', system-ui, sans-serif"],
    ];

    public const FONTS_BODY = [
        'manrope' => ['Manrope (brand)', "'Manrope', ui-sans-serif, system-ui, sans-serif"],
        'inter' => ['Inter', "'Inter', ui-sans-serif, system-ui, sans-serif"],
        'system' => ['System font (fastest)', "system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif"],
    ];

    public const BUTTONS = ['square' => 'Square (brand)', 'soft' => 'Softly rounded', 'pill' => 'Pill'];

    public const HEADING_CASE = ['upper' => 'CAPITALS (brand)', 'normal' => 'Normal case'];

    /** Ready-made palettes (each keeps readable contrast for text and buttons). */
    public const PRESETS = [
        'brand' => ['label' => 'Dream Trips Ireland brand', 'orange' => '#ff9e0d', 'orange_deep' => '#e65c00', 'green_950' => '#13331e', 'green_900' => '#11311c', 'green_700' => '#046141', 'navy' => '#001c25', 'ink' => '#181818', 'beige' => '#ece8df', 'cream' => '#f8f7f3', 'mint' => '#eaf8f1'],
        'emerald' => ['label' => 'Emerald & gold', 'orange' => '#e0b04a', 'orange_deep' => '#b5832a', 'green_950' => '#0f3a2a', 'green_900' => '#0c3023', 'green_700' => '#1f6b4f', 'navy' => '#0b2530', 'ink' => '#1c1c1c', 'beige' => '#efe9dc', 'cream' => '#f9f7f1', 'mint' => '#e8f4ee'],
        'atlantic' => ['label' => 'Atlantic blue', 'orange' => '#f2a33a', 'orange_deep' => '#d9731a', 'green_950' => '#12344a', 'green_900' => '#0f2c3f', 'green_700' => '#1e5a7a', 'navy' => '#0a1f2c', 'ink' => '#1a1f24', 'beige' => '#e8ecee', 'cream' => '#f6f8f9', 'mint' => '#e7f1f6'],
        'heather' => ['label' => 'Heather & copper', 'orange' => '#d88a4b', 'orange_deep' => '#b05e26', 'green_950' => '#3a2a3f', 'green_900' => '#2f2234', 'green_700' => '#5b4466', 'navy' => '#221a26', 'ink' => '#221d24', 'beige' => '#ede6e9', 'cream' => '#faf7f8', 'mint' => '#f1ebf2'],
    ];

    public static function current(): array
    {
        if (self::isPreview()) {
            return self::clean(session('design_preview'));
        }
        $saved = [];
        foreach (array_keys(self::DEFAULTS) as $k) {
            $v = Setting::get('design_'.$k);
            if ($v !== null && $v !== '') {
                $saved[$k] = $v;
            }
        }

        return self::clean($saved);
    }

    public static function isPreview(): bool
    {
        return auth('admin')->check() && is_array(session('design_preview'));
    }

    /** Only valid values survive; anything else falls back to the default. */
    public static function clean(array $in): array
    {
        $out = self::DEFAULTS;
        foreach (array_keys(self::COLORS) as $k) {
            $v = strtolower(trim((string) ($in[$k] ?? '')));
            if (preg_match('/^#[0-9a-f]{6}$/', $v)) {
                $out[$k] = $v;
            }
        }
        foreach (['font_heading' => self::FONTS_HEADING, 'font_body' => self::FONTS_BODY, 'buttons' => self::BUTTONS, 'heading_case' => self::HEADING_CASE] as $k => $opts) {
            if (isset($in[$k]) && array_key_exists((string) $in[$k], $opts)) {
                $out[$k] = (string) $in[$k];
            }
        }

        return $out;
    }

    public static function isDefault(array $d): bool
    {
        return $d === self::DEFAULTS;
    }

    /** CSS overriding the public tokens and a few rules. Empty when the design is the brand default. */
    public static function css(?array $d = null): string
    {
        $d ??= self::current();
        $def = self::DEFAULTS;
        $vars = [];
        foreach (self::COLORS as $k => [, , $props]) {
            if ($d[$k] !== $def[$k]) {
                foreach ($props as $p) {
                    $vars[] = "{$p}: {$d[$k]}";
                }
            }
        }
        if ($d['font_heading'] !== $def['font_heading']) {
            $vars[] = '--font-serif: '.self::FONTS_HEADING[$d['font_heading']][1];
        }
        if ($d['font_body'] !== $def['font_body']) {
            $vars[] = '--font-sans: '.self::FONTS_BODY[$d['font_body']][1];
        }
        // Unlayered :root rule: wins over the layered @theme tokens.
        $css = $vars ? ':root { '.implode('; ', $vars).'; }' : '';
        if ($d['heading_case'] === 'normal') {
            $css .= ' .h-caps, .hero__title, .reviews__title { text-transform: none; letter-spacing: 0; }';
        }
        if ($d['buttons'] !== 'square') {
            $r = $d['buttons'] === 'pill' ? '999px' : '6px';
            $css .= " .btn, .btn-enquire, .st-btn-green, .st-btn-orange, .st-btn-outline, .pk-btn, .sticky-cta__btn, .eform__submit, .quiz__next, [class*='__btn'] { border-radius: {$r}; }";
        }

        return trim($css);
    }
}
