<?php

use App\Models\Setting;
use App\Support\Media;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('img_url')) {
    function img_url(?string $path): ?string
    {
        return Media::url($path);
    }
}

if (! function_exists('bg_url')) {
    /** URL for CSS background images: picks a responsive variant at least $min px wide. */
    function bg_url(?string $path, int $min = 1600): ?string
    {
        return Media::variant($path, $min);
    }
}

if (! function_exists('u')) {
    /**
     * Site URL with a trailing slash, matching the original WordPress permalinks
     * (/about-us/, /package/wild-atlantic-way/). Paths with a file extension or query keep their form.
     */
    function u(string $path = '/'): string
    {
        $url = url($path);
        if (str_contains($path, '?') || str_contains($path, '#') || preg_match('/\.[a-z0-9]{2,5}$/i', $path)) {
            return $url;
        }

        return rtrim($url, '/').'/';
    }
}

if (! function_exists('phone_href')) {
    function phone_href(?string $phone = null): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', $phone ?? setting('phone'));
    }
}

if (! function_exists('bg_vars')) {
    /**
     * Inline style for a large background image: the 1600px variant, plus --bg-sm (960px) which
     * phones use instead (see base.css). Avoids downloading desktop-size heroes on mobile.
     */
    function bg_vars(?string $path): string
    {
        $lg = bg_url($path, 1600);
        $sm = bg_url($path, 960);

        return "background-image:url('".e($lg)."')".($sm && $sm !== $lg ? ";--bg-sm:url('".e($sm)."')" : '');
    }
}

if (! function_exists('preload_bg')) {
    /** Responsive preload links for a hero background (matches bg_vars()). */
    function preload_bg(?string $path): string
    {
        $lg = bg_url($path, 1600);
        $sm = bg_url($path, 960);
        if (! $lg) {
            return '';
        }
        if (! $sm || $sm === $lg) {
            return '<link rel="preload" as="image" href="'.e($lg).'" fetchpriority="high">';
        }

        return '<link rel="preload" as="image" href="'.e($sm).'" media="(max-width: 767px)" fetchpriority="high">'
            .'<link rel="preload" as="image" href="'.e($lg).'" media="(min-width: 768px)" fetchpriority="high">';
    }
}

if (! function_exists('accent')) {
    /** Headline accent: the last two words (one word in headlines under four words) are coloured orange. */
    function accent(?string $title): \Illuminate\Support\HtmlString
    {
        $title = trim((string) $title);
        $parts = preg_split('/(\s+)/u', $title, -1, PREG_SPLIT_DELIM_CAPTURE);
        $words = intdiv(count($parts) + 1, 2);
        if ($words < 2) {
            return new \Illuminate\Support\HtmlString(e($title));
        }
        $cut = count($parts) - ($words < 4 ? 1 : 3);
        // never split the brand name: "Dream Trips Ireland" is coloured as a whole
        if ($cut >= 2 && str_starts_with($parts[$cut], 'Trips') && $parts[$cut - 2] === 'Dream') {
            $cut -= 2;
        }
        // a headline written on two or more lines accents its whole last line
        foreach (array_reverse(array_keys($parts)) as $i) {
            if (str_contains($parts[$i], "\n")) {
                $cut = $i + 1;
                break;
            }
        }
        $head = implode('', array_slice($parts, 0, $cut));
        $tail = implode('', array_slice($parts, $cut));

        return new \Illuminate\Support\HtmlString(nl2br(e($head)).'<span class="hl-accent">'.nl2br(e($tail)).'</span>');
    }
}
