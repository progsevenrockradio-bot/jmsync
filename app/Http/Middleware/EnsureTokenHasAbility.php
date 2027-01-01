<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenHasAbility
{
    public function handle(Request $request, Closure $next, string ...$abilities): Response
    {
        $user = $request->user('api-token');
        if ($user === null) return response()->json(['message' => 'Unauthenticated.'], 401);
        foreach ($abilities as $ability) if ($user->tokenCan($ability)) return $next($request);
        return response()->json(['message' => 'Insufficient token abilities.'], 403);
    }
}
