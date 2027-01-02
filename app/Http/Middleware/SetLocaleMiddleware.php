<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = ($request->is('en') || $request->is('en/*')) ? 'en' : 'es';
        app()->setLocale($locale);

        return $next($request);
    }
}

