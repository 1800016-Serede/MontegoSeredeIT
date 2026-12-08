<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'            => \App\Http\Middleware\AdminMiddleware::class,
            'role'             => \App\Http\Middleware\RoleMiddleware::class,
            'gate.notrevoked'  => \App\Http\Middleware\GateLinkNotRevoked::class,
        ]);
        
        // Add SetLocaleAndCurrency to web middleware group
        $middleware->web(append: [
            \App\Http\Middleware\SetLocaleAndCurrency::class,
        ]);
        
        // Exclude M-Pesa callback from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'mpesa/callback',
            'payment/mpesa/callback',
            // Gateway webhooks: signed/verified by the provider, no browser session.
            'payments/events/*',
            'payments/awards/*',
            'preferences/*',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle validation exceptions for AJAX requests
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
        });
        
        // Handle authentication exceptions for AJAX requests
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                    'errors' => []
                ], 401);
            }
        });
    })->create();
