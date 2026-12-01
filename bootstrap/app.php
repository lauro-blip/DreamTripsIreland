<?php

use App\Http\Middleware\CaptureAttribution;
use App\Http\Middleware\TrailingSlash;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // 5 enquiries per minute and 30 per day per IP.
            RateLimiter::for('enquiries', fn (Request $request) => [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perDay(30)->by($request->ip()),
            ]);
            RateLimiter::for('admin-login', fn (Request $request) => [
                Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip()),
            ]);
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [TrailingSlash::class], append: [CaptureAttribution::class]);
        $middleware->alias(['admin.noindex' => \App\Http\Middleware\AdminNoIndex::class]);
        // the cookie-consent cookie is written and read by JavaScript
        $middleware->encryptCookies(except: ['dti_consent']);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
