<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Image path helpers.
 *
 * Convention: every raster image lives in public/ as `name.webp`, with optional responsive
 * siblings `name-480w.webp`, `name-960w.webp`, `name-1600w.webp` (created by the importer
 * and by the admin media library). `srcset()` discovers whichever siblings exist.
 */
class Media
{
    public const WIDTHS = [480, 960, 1600];

    /**
     * Map a WordPress upload URL / relative path ("2026/06/moher.webp", ".../wp-content/uploads/...-300x200.jpg")
     * to the local converted file ("images/wp/2026/06/moher.webp").
     */
    public static function fromWp(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (str_starts_with($url, 'images/')) {
            return $url;
        }
        $rel = preg_replace('#^.*?/wp-content/uploads/#', '', $url);
        $rel = urldecode(strtok($rel, '?'));
        $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
        if (in_array($ext, ['svg', 'gif'], true)) {
            return 'images/wp/'.$rel;
        }
        $base = substr($rel, 0, -strlen($ext) - 1);
        $candidate = 'images/wp/'.$base.'.webp';
        if (! is_file(public_path($candidate))) {
            // WP thumbnail variant (name-300x200.jpg) → original
            $stripped = preg_replace('/-\d+x\d+$/', '', $base);
            if (is_file(public_path('images/wp/'.$stripped.'.webp'))) {
                return 'images/wp/'.$stripped.'.webp';
            }
        }

        return $candidate;
    }

    /** @return array{0:int|null,1:int|null} */
    public static function size(?string $path): array
    {
        if (! $path) {
            return [null, null];
        }

        return Cache::rememberForever('imgsize:'.$path, function () use ($path) {
            $file = public_path($path);
            if (! is_file($file) || str_ends_with($path, '.svg')) {
                return [null, null];
            }
            $info = @getimagesize($file);

            return $info ? [$info[0], $info[1]] : [null, null];
        });
    }

    public static function srcset(?string $path): ?string
    {
        if (! $path || ! str_ends_with($path, '.webp')) {
            return null;
        }

        // cache relative paths only; absolute URLs are built per request (host/scheme can differ)
        $set = Cache::rememberForever('imgset2:'.$path, function () use ($path) {
            $base = substr($path, 0, -5);
            $parts = [];
            foreach (self::WIDTHS as $w) {
                if (is_file(public_path("{$base}-{$w}w.webp"))) {
                    $parts[] = ["{$base}-{$w}w.webp", $w];
                }
            }
            if (! $parts) {
                return [];
            }
            [$full] = self::size($path);
            if ($full) {
                $parts[] = [$path, $full];
            }

            return $parts;
        });

        return $set ? implode(', ', array_map(fn ($p) => asset($p[0]).' '.$p[1].'w', $set)) : null;
    }

    /** Smallest variant at least $min px wide (for CSS background images). */
    public static function variant(?string $path, int $min = 1600): ?string
    {
        if (! $path || ! str_ends_with($path, '.webp')) {
            return $path ? asset($path) : null;
        }
        $base = substr($path, 0, -5);
        foreach (self::WIDTHS as $w) {
            if ($w >= $min && is_file(public_path("{$base}-{$w}w.webp"))) {
                return asset("{$base}-{$w}w.webp");
            }
        }

        return asset($path);
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^https?://#', $path)) {
            return $path;
        }

        return asset($path);
    }
}
