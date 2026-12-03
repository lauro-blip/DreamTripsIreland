<?php

use App\Http\Middleware\CaptureAttribution;
use App\Http\Middleware\TrailingSlash;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [TrailingSlash::class], append: [CaptureAttribution::class, \App\Http\Middleware\MaintenanceMode::class]);
        $middleware->alias(['admin.noindex' => \App\Http\Middleware\AdminNoIndex::class]);
        // the cookie-consent cookie is written and read by JavaScript
        $middleware->encryptCookies(except: ['dti_consent']);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
