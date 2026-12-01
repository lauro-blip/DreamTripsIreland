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
