<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps WordPress-style permalinks: public GET pages live at "/slug/".
 * "/slug" is 301-redirected to "/slug/" (query string preserved).
 */
class TrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();
        if ($request->isMethod('GET')
            && $path !== '/'
            && ! str_ends_with($path, '/')
            && ! preg_match('#\.[a-z0-9]{2,5}$#i', $path)
            && ! preg_match('#^/(admin|build|images|storage|livewire|up)(/|$)#', $path)) {
            $qs = $request->getQueryString();

            return redirect()->to($request->getSchemeAndHttpHost().$request->getBaseUrl().$path.'/'.($qs ? '?'.$qs : ''), 301);
        }

        return $next($request);
    }
}
