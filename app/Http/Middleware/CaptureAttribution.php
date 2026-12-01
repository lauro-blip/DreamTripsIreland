<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Stores marketing attribution in two cookies:
 *  - dti_ft (first touch): written once, never overwritten while it lives (30 days)
 *  - dti_lt (latest touch): rewritten whenever a visit carries campaign parameters / click IDs
 * Each holds utm_*, gclid, gbraid, wbraid, fbclid, referrer, landing page and a timestamp.
 */
class CaptureAttribution
{
    public const PARAMS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->is('admin*') || $request->ajax() || $request->expectsJson()) {
            return $response;
        }

        $params = array_filter($request->only(self::PARAMS), fn ($v) => is_string($v) && $v !== '');
        $params = array_map(fn ($v) => mb_substr($v, 0, 255), $params);
        $referrer = (string) $request->headers->get('referer', '');
        $external = $referrer !== '' && parse_url($referrer, PHP_URL_HOST) !== $request->getHost();

        $touch = [
            ...$params,
            'referrer' => $external ? mb_substr($referrer, 0, 500) : null,
            'landing_page' => mb_substr($request->fullUrl(), 0, 1000),
            'captured_at' => now()->toIso8601String(),
        ];

        $minutes = config('site.attribution_cookie_days') * 24 * 60;

        if (! $request->cookie('dti_ft')) {
            $response->headers->setCookie(Cookie::make('dti_ft', json_encode($touch), $minutes, '/', null, null, true, false, 'Lax'));
        }
        if ($params || $external || ! $request->cookie('dti_lt')) {
            $response->headers->setCookie(Cookie::make('dti_lt', json_encode($touch), $minutes, '/', null, null, true, false, 'Lax'));
        }

        return $response;
    }

    public static function read(Request $request, string $cookie): ?array
    {
        $raw = $request->cookie($cookie);
        if (! $raw) {
            return null;
        }
        $data = json_decode($raw, true);

        return is_array($data) ? array_intersect_key($data, array_flip([...self::PARAMS, 'referrer', 'landing_page', 'captured_at'])) : null;
    }
}
