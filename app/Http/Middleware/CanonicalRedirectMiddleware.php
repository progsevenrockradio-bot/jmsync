<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use App\Services\SeoService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalRedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Canonical HTTPS non-www redirect in production (or when explicitly enabled)
        if (app()->environment('production') || config('jmsync.seo.force_canonical_redirect', false)) {
            $host = $request->getHost();
            $canonicalHost = parse_url(SeoService::canonicalBaseUrl(), PHP_URL_HOST) ?: 'jmsync.es';

            if (strcasecmp($host, 'www.' . $canonicalHost) === 0 || (! $request->isSecure() && strcasecmp($host, $canonicalHost) === 0)) {
                $target = 'https://' . $canonicalHost . $request->getRequestUri();

                return redirect()->away($target, 301);
            }
        }

        // 2. Database-managed slug redirects (only on GET/HEAD)
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            $path = '/' . ltrim($request->path(), '/');
            if ($path === '//') {
                $path = '/';
            }

            try {
                $redirect = Redirect::where('from_path', $path)
                    ->where('is_active', true)
                    ->first();

                if ($redirect) {
                    $status = in_array($redirect->status_code, [301, 302], true) ? $redirect->status_code : 301;

                    return redirect()->to($redirect->to_path, $status);
                }
            } catch (\Throwable) {
                // Table may not exist yet during initial setup
            }
        }

        return $next($request);
    }
}

