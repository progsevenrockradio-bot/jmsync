<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Services\SeoService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect();

        $staticRoutes = [
            ['path' => '/', 'slug' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['path' => '/servicios', 'slug' => 'servicios', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['path' => '/portfolio', 'slug' => 'portfolio', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/blog', 'slug' => 'blog', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/contacto', 'slug' => 'contacto', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $pagesBySlug = Page::published()->get()->keyBy('slug');

        foreach ($staticRoutes as $route) {
            $page = $pagesBySlug->get($route['slug']);
            if ($page && ! $page->is_indexable) {
                continue;
            }

            $urls->push([
                'loc'        => $page?->canonical_url ?: SeoService::canonicalUrl($route['path']),
                'lastmod'    => $page?->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => $route['changefreq'],
                'priority'   => $route['priority'],
            ]);
        }

        // Additional published & indexable CMS pages (excluding static ones already handled)
        $coreSlugs = collect($staticRoutes)->pluck('slug')->all();
        Page::indexable()
            ->whereNotIn('slug', $coreSlugs)
            ->get()
            ->each(function (Page $page) use ($urls) {
                $urls->push([
                    'loc'        => $page->canonical_url ?: SeoService::canonicalUrl('/' . $page->slug),
                    'lastmod'    => $page->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority'   => '0.6',
                ]);
            });

        // Published & indexable Portfolio Projects
        Project::published()
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Project $project) use ($urls) {
                $meta = $project->meta ?? [];
                if (array_key_exists('is_indexable', $meta) && ! $meta['is_indexable']) {
                    return;
                }

                $urls->push([
                    'loc'        => $meta['canonical_url'] ?? SeoService::canonicalUrl('/portfolio/' . $project->slug),
                    'lastmod'    => $project->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority'   => '0.7',
                ]);
            });

        // Published & indexable Blog Posts
        Post::published()
            ->orderByDesc('published_at')
            ->get()
            ->each(function (Post $post) use ($urls) {
                $meta = $post->meta ?? [];
                if (array_key_exists('is_indexable', $meta) && ! $meta['is_indexable']) {
                    return;
                }

                $urls->push([
                    'loc'        => $meta['canonical_url'] ?? SeoService::canonicalUrl('/blog/' . $post->slug),
                    'lastmod'    => ($post->updated_at ?? $post->published_at)?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                ]);
            });

        $xml = view('sitemap', ['urls' => $urls->unique('loc')->values()])->render();

        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = SeoService::canonicalUrl('/sitemap.xml');

        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /api',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

