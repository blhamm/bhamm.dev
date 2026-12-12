<?php

use App\Http\Middleware\CaptureVisitorIp;
use App\Http\Middleware\PreviewModeMiddleware;
use App\Http\Middleware\SetHomeCachePolicy;
use App\Http\Middleware\SetSecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->preventRequestForgery(except: [
            'auth/*/callback',
        ]);
        $middleware->web(append: [
            PreviewModeMiddleware::class,
            SetHomeCachePolicy::class,
            SetSecurityHeaders::class,
        ]);
        $middleware->append(CaptureVisitorIp::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
