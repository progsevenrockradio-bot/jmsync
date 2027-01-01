<?php

namespace App\Providers;

use App\Models\ApiToken;
use Illuminate\Auth\RequestGuard;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Auth::extend('api-token', function ($app, $name, array $config) {
            $provider = $app['auth']->createUserProvider($config['provider'] ?? null);
            return new RequestGuard(function ($request) use ($provider) {
                $plain = $request->bearerToken();
                if (! $plain) return null;
                $token = ApiToken::where('token', hash('sha256', $plain))->first();
                if ($token === null || $token->isExpired()) return null;
                $user = $provider?->retrieveById($token->user_id);
                if ($user === null) return null;
                $user->withCurrentApiToken($token);
                if ($token->last_used_at === null || $token->last_used_at->lt(now()->subMinute())) {
                    $token->forceFill(['last_used_at' => now()])->save();
                }
                return $user;
            }, $app['request'], $provider);
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
