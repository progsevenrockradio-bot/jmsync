<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [
            \App\Http\Middleware\CanonicalRedirectMiddleware::class,
            \App\Http\Middleware\SetLocaleMiddleware::class,
        ]);
        $middleware->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);
        $middleware->alias([
            'ability' => \App\Http\Middleware\EnsureTokenHasAbility::class,
            'auth.agent' => \App\Http\Middleware\AuthenticateApiToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*'));
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) return response()->json(['message' => 'Unauthenticated.'], 401);
        });
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->is('admin*')) {
                return null;
            }

            return \Inertia\Inertia::render('Error/404')
                ->toResponse($request)
                ->setStatusCode(404);
        });
    })->create();
