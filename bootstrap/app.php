<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // PERBAIKAN: Mempercayai Reverse Proxy Railway agar asset dimuat via HTTPS
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin_or_api' => \App\Http\Middleware\EnsureAdminOrSanctum::class,
        ]);

        $middleware->redirectTo(
            guests: '/CatalogOfUmkmMajalengka',
            users: '/CatalogOfUmkmMajalengka/dashboard'
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->booted(function () {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('ai', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())->response(function () {
                return response()->json([
                    'success' => false,
                    'message' => 'Terlalu banyak permintaan AI. Tunggu sejenak.',
                ], 429);
            });
        });
    })
    ->create();