<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Maintenance mode, switched on in Admin > Settings. The public site answers 503 with a simple "back soon" page
 * (search engines are told to come back later); the admin area, the health check and signed-in admin users are not affected.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (setting('maintenance_mode') !== 'on' || $request->is('admin', 'admin/*', 'up') || $request->user('admin')) {
            return $next($request);
        }

        return response()->view('maintenance', [], 503)->withHeaders([
            'Retry-After' => '3600',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
