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
            ['locale' => 'es', 'path' => '/', 'group' => 'home', 'slug' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['locale' => 'es', 'path' => '/servicios', 'group' => 'services', 'slug' => 'servicios', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['locale' => 'es', 'path' => '/portfolio', 'group' => 'portfolio', 'slug' => 'portfolio', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['locale' => 'es', 'path' => '/blog', 'group' => 'blog', 'slug' => 'blog', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['locale' => 'es', 'path' => '/contacto', 'group' => 'contact', 'slug' => 'contacto', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['locale' => 'en', 'path' => '/en', 'group' => 'home', 'slug' => 'home-en', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['locale' => 'en', 'path' => '/en/services', 'group' => 'services', 'slug' => 'services', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['locale' => 'en', 'path' => '/en/portfolio', 'group' => 'portfolio', 'slug' => 'portfolio-en', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['locale' => 'en', 'path' => '/en/blog', 'group' => 'blog', 'slug' => 'blog-en', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['locale' => 'en', 'path' => '/en/contact', 'group' => 'contact', 'slug' => 'contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        $allPages = Page::published()->get();
        $pagesByLocaleAndGroup = [];
        $pagesBySlug = [];
        foreach ($allPages as $p) {
            $pagesBySlug[$p->slug] = $p;
            if ($p->translation_group) {
                $pagesByLocaleAndGroup[$p->locale][$p->translation_group] = $p;
            }
        }

        foreach ($staticRoutes as $route) {
            $locale = $route['locale'];
            $page = $pagesByLocaleAndGroup[$locale][$route['group']] ?? ($pagesBySlug[$route['slug']] ?? null);

            if ($locale === 'en' && ! $page) {
                // Only include EN static route if its EN Page record exists and is published
                continue;
            }
            if ($page && ! $page->is_indexable) {
                continue;
            }

            $loc = $page?->canonical_url ?: SeoService::canonicalUrl($route['path']);

            $esPage = $pagesByLocaleAndGroup['es'][$route['group']] ?? ($pagesBySlug[match ($route['group']) {
                'home' => 'home', 'services' => 'servicios', 'portfolio' => 'portfolio', 'blog' => 'blog', 'contact' => 'contacto',
            }] ?? null);
            $enPage = $pagesByLocaleAndGroup['en'][$route['group']] ?? null;

            $alternates = [];
            if ($enPage && $enPage->is_indexable && (! $esPage || $esPage->is_indexable)) {
                $esLoc = $esPage?->canonical_url ?: SeoService::canonicalUrl(match ($route['group']) {
                    'home' => '/', 'services' => '/servicios', 'portfolio' => '/portfolio', 'blog' => '/blog', 'contact' => '/contacto',
                });
                $enLoc = $enPage->canonical_url ?: SeoService::canonicalUrl(match ($route['group']) {
                    'home' => '/en', 'services' => '/en/services', 'portfolio' => '/en/portfolio', 'blog' => '/en/blog', 'contact' => '/en/contact',
                });
                $alternates = [
                    'es'        => $esLoc,
                    'en'        => $enLoc,
                    'x-default' => $esLoc,
                ];
            }

            $urls->push([
                'loc'        => $loc,
                'lastmod'    => $page?->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => $route['changefreq'],
                'priority'   => $route['priority'],
                'alternates' => $alternates,
            ]);
        }

        // Additional published & indexable CMS pages (excluding core routes)
        $coreSlugs = collect($staticRoutes)->pluck('slug')->all();
        $coreGroups = ['home', 'services', 'portfolio', 'blog', 'contact'];
        Page::indexable()
            ->whereNotIn('slug', $coreSlugs)
            ->where(fn ($q) => $q->whereNull('translation_group')->orWhereNotIn('translation_group', $coreGroups))
            ->get()
            ->each(function (Page $page) use ($urls, $pagesByLocaleAndGroup) {
                $prefix = $page->locale === 'en' ? '/en/' : '/';
                $loc = $page->canonical_url ?: SeoService::canonicalUrl($prefix . $page->slug);

                $alternates = [];
                if ($page->translation_group) {
                    $esPage = $pagesByLocaleAndGroup['es'][$page->translation_group] ?? null;
                    $enPage = $pagesByLocaleAndGroup['en'][$page->translation_group] ?? null;
                    if ($esPage && $enPage && $esPage->is_indexable && $enPage->is_indexable) {
                        $esLoc = $esPage->canonical_url ?: SeoService::canonicalUrl('/' . $esPage->slug);
                        $enLoc = $enPage->canonical_url ?: SeoService::canonicalUrl('/en/' . $enPage->slug);
                        $alternates = ['es' => $esLoc, 'en' => $enLoc, 'x-default' => $esLoc];
                    }
                }

                $urls->push([
                    'loc'        => $loc,
                    'lastmod'    => $page->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority'   => '0.6',
                    'alternates' => $alternates,
                ]);
            });

        // Published & indexable Portfolio Projects (ES + EN)
        $projects = Project::published()->orderByDesc('updated_at')->get();
        $projectsByLocaleAndGroup = [];
        foreach ($projects as $pr) {
            if ($pr->translation_group) {
                $projectsByLocaleAndGroup[$pr->locale][$pr->translation_group] = $pr;
            }
        }

        $projects->each(function (Project $project) use ($urls, $projectsByLocaleAndGroup) {
            $meta = $project->meta ?? [];
            if (array_key_exists('is_indexable', $meta) && ! $meta['is_indexable']) {
                return;
            }

            $prefix = $project->locale === 'en' ? '/en/portfolio/' : '/portfolio/';
            $loc = $meta['canonical_url'] ?? SeoService::canonicalUrl($prefix . $project->slug);

            $alternates = [];
            if ($project->translation_group) {
                $esPr = $projectsByLocaleAndGroup['es'][$project->translation_group] ?? null;
                $enPr = $projectsByLocaleAndGroup['en'][$project->translation_group] ?? null;
                if ($esPr && $enPr) {
                    $esMeta = $esPr->meta ?? [];
                    $enMeta = $enPr->meta ?? [];
                    $esIdx = ! array_key_exists('is_indexable', $esMeta) || $esMeta['is_indexable'];
                    $enIdx = ! array_key_exists('is_indexable', $enMeta) || $enMeta['is_indexable'];
                    if ($esIdx && $enIdx) {
                        $esLoc = $esMeta['canonical_url'] ?? SeoService::canonicalUrl('/portfolio/' . $esPr->slug);
                        $enLoc = $enMeta['canonical_url'] ?? SeoService::canonicalUrl('/en/portfolio/' . $enPr->slug);
                        $alternates = ['es' => $esLoc, 'en' => $enLoc, 'x-default' => $esLoc];
                    }
                }
            }

            $urls->push([
                'loc'        => $loc,
                'lastmod'    => $project->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority'   => '0.7',
                'alternates' => $alternates,
            ]);
        });

        // Published & indexable Blog Posts (ES + EN)
        $posts = Post::published()->orderByDesc('published_at')->get();
        $postsByLocaleAndGroup = [];
        foreach ($posts as $po) {
            if ($po->translation_group) {
                $postsByLocaleAndGroup[$po->locale][$po->translation_group] = $po;
            }
        }

        $posts->each(function (Post $post) use ($urls, $postsByLocaleAndGroup) {
            $meta = $post->meta ?? [];
            if (array_key_exists('is_indexable', $meta) && ! $meta['is_indexable']) {
                return;
            }

            $prefix = $post->locale === 'en' ? '/en/blog/' : '/blog/';
            $loc = $meta['canonical_url'] ?? SeoService::canonicalUrl($prefix . $post->slug);

            $alternates = [];
            if ($post->translation_group) {
                $esPo = $postsByLocaleAndGroup['es'][$post->translation_group] ?? null;
                $enPo = $postsByLocaleAndGroup['en'][$post->translation_group] ?? null;
                if ($esPo && $enPo) {
                    $esMeta = $esPo->meta ?? [];
                    $enMeta = $enPo->meta ?? [];
                    $esIdx = ! array_key_exists('is_indexable', $esMeta) || $esMeta['is_indexable'];
                    $enIdx = ! array_key_exists('is_indexable', $enMeta) || $enMeta['is_indexable'];
                    if ($esIdx && $enIdx) {
                        $esLoc = $esMeta['canonical_url'] ?? SeoService::canonicalUrl('/blog/' . $esPo->slug);
                        $enLoc = $enMeta['canonical_url'] ?? SeoService::canonicalUrl('/en/blog/' . $enPo->slug);
                        $alternates = ['es' => $esLoc, 'en' => $enLoc, 'x-default' => $esLoc];
                    }
                }
            }

            $urls->push([
                'loc'        => $loc,
                'lastmod'    => ($post->updated_at ?? $post->published_at)?->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.7',
                'alternates' => $alternates,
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
