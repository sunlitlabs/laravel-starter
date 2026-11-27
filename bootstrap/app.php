<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Sunlit\Foundation\Foundation;
use Sunlit\Foundation\Http\Middleware\RedirectToSetup;
use Sunlit\Foundation\Http\Middleware\SecurityHeaders;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // sunlitlabs/foundation: /setup until the first admin exists, baseline security headers,
        // and the reverse proxies listed in TRUSTED_PROXIES.
        $middleware->web(prepend: [RedirectToSetup::class], append: [SecurityHeaders::class]);

        Foundation::trustProxies($middleware);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
