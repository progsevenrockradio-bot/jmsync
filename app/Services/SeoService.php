<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SeoService
{
    public static function canonicalBaseUrl(): string
    {
        $configured = rtrim((string) config('jmsync.seo.canonical_url', config('app.url', 'https://jmsync.es')), '/');

        if ($configured === '' || str_contains($configured, 'localhost')) {
            return 'https://jmsync.es';
        }

        $parsed = parse_url($configured);
        $host = preg_replace('/^www\./i', '', $parsed['host'] ?? 'jmsync.es');

        return 'https://' . $host;
    }

    public static function canonicalUrl(string $path = '/'): string
    {
        $normalized = '/' . ltrim($path, '/');

        return $normalized === '/'
            ? self::canonicalBaseUrl() . '/'
            : self::canonicalBaseUrl() . $normalized;
    }

    public static function localeFromPath(string $path): string
    {
        $normalized = '/' . ltrim($path, '/');
        return ($normalized === '/en' || str_starts_with($normalized, '/en/')) ? 'en' : 'es';
    }

    /**
     * Resolve relative alternate URLs (es / en) for the language switcher.
     *
     * @param  array<string, mixed>  $props
     * @return array{es: string, en: string}
     */
    public static function resolveAlternateUrls(Request $request, ?string $component = null, array $props = []): array
    {
        $path = '/' . ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $locale = self::localeFromPath($path);

        if ($component === 'Home' || $path === '/' || $path === '/en') {
            return ['es' => '/', 'en' => '/en'];
        }

        if ($component === 'Services' || $path === '/servicios' || $path === '/en/services') {
            return ['es' => '/servicios', 'en' => '/en/services'];
        }

        if ($component === 'Portfolio/Index' || $path === '/portfolio' || $path === '/en/portfolio') {
            return ['es' => '/portfolio', 'en' => '/en/portfolio'];
        }

        if ($component === 'Blog/Index' || $path === '/blog' || $path === '/en/blog') {
            return ['es' => '/blog', 'en' => '/en/blog'];
        }

        if ($component === 'Contact' || $path === '/contacto' || $path === '/en/contact') {
            return ['es' => '/contacto', 'en' => '/en/contact'];
        }

        if ($component === 'Portfolio/Show' || str_starts_with($path, '/portfolio/') || str_starts_with($path, '/en/portfolio/')) {
            $slug = $props['project']['slug'] ?? basename($path);
            $current = Project::published()->locale($locale)->where('slug', $slug)->first();
            $esUrl = '/portfolio';
            $enUrl = '/en/portfolio';

            if ($current) {
                if ($locale === 'es') {
                    $esUrl = '/portfolio/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Project::published()->locale('en')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $enUrl = '/en/portfolio/' . $translated->slug;
                        }
                    }
                } else {
                    $enUrl = '/en/portfolio/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Project::published()->locale('es')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $esUrl = '/portfolio/' . $translated->slug;
                        }
                    }
                }
            }

            return ['es' => $esUrl, 'en' => $enUrl];
        }

        if ($component === 'Blog/Show' || str_starts_with($path, '/blog/') || str_starts_with($path, '/en/blog/')) {
            $slug = $props['post']['slug'] ?? basename($path);
            $current = Post::published()->locale($locale)->where('slug', $slug)->first();
            $esUrl = '/blog';
            $enUrl = '/en/blog';

            if ($current) {
                if ($locale === 'es') {
                    $esUrl = '/blog/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Post::published()->locale('en')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $enUrl = '/en/blog/' . $translated->slug;
                        }
                    }
                } else {
                    $enUrl = '/en/blog/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Post::published()->locale('es')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $esUrl = '/blog/' . $translated->slug;
                        }
                    }
                }
            }

            return ['es' => $esUrl, 'en' => $enUrl];
        }

        $slug = $props['cmsPage']['slug'] ?? ltrim(preg_replace('#^/en/#', '/', $path), '/');
        if ($slug !== '') {
            $current = Page::published()->locale($locale)->where('slug', $slug)->first();
            $esUrl = '/';
            $enUrl = '/en';

            if ($current) {
                if ($locale === 'es') {
                    $esUrl = '/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Page::published()->locale('en')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $enUrl = '/en/' . $translated->slug;
                        }
                    }
                } else {
                    $enUrl = '/en/' . $current->slug;
                    if ($current->translation_group) {
                        $translated = Page::published()->locale('es')
                            ->where('translation_group', $current->translation_group)
                            ->first();
                        if ($translated) {
                            $esUrl = '/' . $translated->slug;
                        }
                    }
                }
            }

            return ['es' => $esUrl, 'en' => $enUrl];
        }

        return ['es' => '/', 'en' => '/en'];
    }

    /**
     * Build SEO metadata and JSON-LD for a given Inertia view and props.
     *
     * @param  array<string, mixed>  $props
     * @return array<string, mixed>
     */
    public static function resolveForRequest(Request $request, ?string $component = null, array $props = []): array
    {
        $path = '/' . ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $locale = self::localeFromPath($path);
        $isEn = $locale === 'en';
        $siteName = (string) ($props['site']['name'] ?? config('jmsync.site_name', 'JMSync'));
        $defaultDescription = $isEn
            ? 'IT support, web development and systems integration for SMEs and professionals in Elche and Alicante.'
            : (string) ($props['site']['footer']['tagline'] ?? config('jmsync.footer.tagline'));

        $pageModel = self::findPageForPath($path, $locale);

        $title = $siteName;
        $description = $defaultDescription;
        $ogTitle = null;
        $ogDescription = null;
        $ogImage = null;
        $ogType = 'website';
        $canonical = self::canonicalUrl($path);
        $isIndexable = true;
        $breadcrumbs = [
            ['name' => $isEn ? 'Home' : 'Inicio', 'url' => self::canonicalUrl($isEn ? '/en' : '/')],
        ];
        $articleLd = null;
        $hreflang = [];

        if ($pageModel) {
            $title = $pageModel->meta_title ?: "{$pageModel->title} — {$siteName}";
            $description = $pageModel->meta_description ?: ($pageModel->hero_subtitle ?: $defaultDescription);
            $ogTitle = $pageModel->og_title ?: $title;
            $ogDescription = $pageModel->og_description ?: $description;
            $ogImage = $pageModel->og_image ? asset('storage/' . $pageModel->og_image) : null;
            $canonical = $pageModel->canonical_url ?: $canonical;
            $isIndexable = $pageModel->is_indexable;

            if ($path !== '/' && $path !== '/en') {
                $breadcrumbs[] = ['name' => $pageModel->title, 'url' => $canonical];
            }

            if ($pageModel->isPublished()) {
                $hreflang = self::buildPageHreflang($pageModel, $path);
            }
        } elseif (in_array($path, ['/', '/servicios', '/portfolio', '/blog', '/contacto', '/en', '/en/services', '/en/portfolio', '/en/blog', '/en/contact'], true)) {
            $alt = self::resolveAlternateUrls($request, $component, $props);
            $hreflang = [
                'es'        => self::canonicalUrl($alt['es']),
                'en'        => self::canonicalUrl($alt['en']),
                'x-default' => self::canonicalUrl($alt['es']),
            ];
        }

        if ($component === 'Blog/Show' && isset($props['post'])) {
            $post = $props['post'];
            $postSlug = $post['slug'] ?? basename($path);
            $postModel = Post::published()->locale($locale)->where('slug', $postSlug)->with('author', 'category')->first();
            $meta = $postModel?->meta ?? [];

            $title = $meta['meta_title'] ?? (($post['title'] ?? 'Blog') . " — {$siteName}");
            $description = $meta['meta_description'] ?? ($post['excerpt'] ?? $defaultDescription);
            $ogTitle = $meta['og_title'] ?? $title;
            $ogDescription = $meta['og_description'] ?? $description;
            $ogImage = ! empty($meta['og_image'])
                ? asset('storage/' . $meta['og_image'])
                : ($post['featured_image'] ?? null);
            $ogType = 'article';
            $prefix = $isEn ? '/en' : '';
            $canonical = ! empty($meta['canonical_url']) ? $meta['canonical_url'] : self::canonicalUrl("{$prefix}/blog/" . $postSlug);
            $isIndexable = array_key_exists('is_indexable', $meta) ? (bool) $meta['is_indexable'] : true;

            $breadcrumbs = [
                ['name' => $isEn ? 'Home' : 'Inicio', 'url' => self::canonicalUrl($isEn ? '/en' : '/')],
                ['name' => 'Blog', 'url' => self::canonicalUrl("{$prefix}/blog")],
                ['name' => $post['title'] ?? ($isEn ? 'Article' : 'Artículo'), 'url' => $canonical],
            ];

            $hreflang = [];
            if ($postModel) {
                $hreflang = self::buildPostHreflang($postModel, $canonical);
                $articleLd = [
                    '@context'         => 'https://schema.org',
                    '@type'            => 'BlogPosting',
                    'headline'         => $postModel->title,
                    'description'      => $description,
                    'inLanguage'       => $locale,
                    'url'              => $canonical,
                    'mainEntityOfPage' => $canonical,
                    'datePublished'    => $postModel->published_at?->toIso8601String(),
                    'dateModified'     => $postModel->updated_at?->toIso8601String(),
                    'author'           => [
                        '@type' => 'Person',
                        'name'  => $postModel->author?->name ?? $siteName,
                    ],
                    'publisher'        => [
                        '@type' => 'Organization',
                        'name'  => $siteName,
                        'url'   => self::canonicalBaseUrl(),
                    ],
                ];
                if ($ogImage) {
                    $articleLd['image'] = [$ogImage];
                }
            }
        } elseif ($component === 'Portfolio/Show' && isset($props['project'])) {
            $project = $props['project'];
            $projectSlug = $project['slug'] ?? basename($path);
            $projectModel = Project::published()->locale($locale)->where('slug', $projectSlug)->first();
            $meta = $projectModel?->meta ?? [];

            $title = $meta['meta_title'] ?? (($project['title'] ?? ($isEn ? 'Project' : 'Proyecto')) . " — {$siteName}");
            $description = $meta['meta_description'] ?? ($project['excerpt'] ?? $defaultDescription);
            $ogTitle = $meta['og_title'] ?? $title;
            $ogDescription = $meta['og_description'] ?? $description;
            $ogImage = ! empty($meta['og_image'])
                ? asset('storage/' . $meta['og_image'])
                : ($project['featured_image'] ?? null);
            $prefix = $isEn ? '/en' : '';
            $canonical = ! empty($meta['canonical_url']) ? $meta['canonical_url'] : self::canonicalUrl("{$prefix}/portfolio/" . $projectSlug);
            $isIndexable = array_key_exists('is_indexable', $meta) ? (bool) $meta['is_indexable'] : true;

            $breadcrumbs = [
                ['name' => $isEn ? 'Home' : 'Inicio', 'url' => self::canonicalUrl($isEn ? '/en' : '/')],
                ['name' => 'Portfolio', 'url' => self::canonicalUrl("{$prefix}/portfolio")],
                ['name' => $project['title'] ?? ($isEn ? 'Project' : 'Proyecto'), 'url' => $canonical],
            ];

            $hreflang = $projectModel ? self::buildProjectHreflang($projectModel, $canonical) : [];
        } elseif ($component === 'Error/404') {
            $title = $isEn ? "Page not found — {$siteName}" : "Página no encontrada — {$siteName}";
            $description = $isEn
                ? 'The requested page does not exist or has been moved.'
                : 'La página solicitada no existe o ha sido movida.';
            $isIndexable = false;
            $hreflang = [];
        }

        $organizationLd = [
            '@context'   => 'https://schema.org',
            '@type'      => 'Organization',
            'name'       => $siteName,
            'url'        => self::canonicalBaseUrl(),
            'email'      => (string) ($props['site']['footer']['email'] ?? 'contacto@jmsync.es'),
            'areaServed' => $isEn ? 'Elche/Alicante, Spain' : 'Elche/Alicante, España',
        ];

        $breadcrumbLd = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => collect($breadcrumbs)->values()->map(fn ($item, $idx) => [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $item['name'],
                'item'     => $item['url'],
            ])->all(),
        ];

        $jsonLd = array_values(array_filter([$organizationLd, $breadcrumbLd, $articleLd]));

        $verification = trim((string) SiteSetting::get('seo_google_site_verification', ''));

        return [
            'locale'                   => $locale,
            'title'                    => $title,
            'description'              => $description,
            'canonical'                => $canonical,
            'robots'                   => $isIndexable ? 'index,follow' : 'noindex,nofollow',
            'is_indexable'             => $isIndexable,
            'og_title'                 => $ogTitle ?: $title,
            'og_description'           => $ogDescription ?: $description,
            'og_image'                 => $ogImage,
            'og_type'                  => $ogType,
            'og_locale'                => $isEn ? 'en_US' : 'es_ES',
            'hreflang'                 => $hreflang,
            'site_name'                => $siteName,
            'json_ld'                  => $jsonLd,
            'google_site_verification' => $verification !== '' ? $verification : null,
        ];
    }

    private static function findPageForPath(string $path, string $locale): ?Page
    {
        $groupOrSlug = match ($path) {
            '/', '/en'                     => ['group' => 'home', 'slug' => $locale === 'en' ? 'home-en' : 'home'],
            '/servicios', '/en/services'   => ['group' => 'services', 'slug' => $locale === 'en' ? 'services' : 'servicios'],
            '/portfolio', '/en/portfolio'  => ['group' => 'portfolio', 'slug' => $locale === 'en' ? 'portfolio-en' : 'portfolio'],
            '/blog', '/en/blog'            => ['group' => 'blog', 'slug' => $locale === 'en' ? 'blog-en' : 'blog'],
            '/contacto', '/en/contact'     => ['group' => 'contact', 'slug' => $locale === 'en' ? 'contact' : 'contacto'],
            default                        => ['group' => null, 'slug' => ltrim(preg_replace('#^/en/#', '/', $path), '/')],
        };

        try {
            $query = Page::published()->locale($locale);
            if ($groupOrSlug['group']) {
                return $query->where(fn ($q) => $q->where('translation_group', $groupOrSlug['group'])
                    ->orWhere('slug', $groupOrSlug['slug']))->first();
            }

            return $query->where('slug', $groupOrSlug['slug'])->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, string>
     */
    private static function buildPageHreflang(Page $page, string $currentPath): array
    {
        if (! $page->translation_group) {
            return [];
        }

        $otherLocale = $page->locale === 'en' ? 'es' : 'en';
        $other = Page::published()->locale($otherLocale)
            ->where('translation_group', $page->translation_group)
            ->first();

        if (! $other) {
            return [];
        }

        $esPage = $page->locale === 'es' ? $page : $other;
        $enPage = $page->locale === 'en' ? $page : $other;

        $esUrl = $esPage->canonical_url ?: self::canonicalUrl(self::pagePathFor($esPage));
        $enUrl = $enPage->canonical_url ?: self::canonicalUrl(self::pagePathFor($enPage));

        return [
            'es'        => $esUrl,
            'en'        => $enUrl,
            'x-default' => $esUrl,
        ];
    }

    private static function pagePathFor(Page $page): string
    {
        if ($page->locale === 'en') {
            return match ($page->translation_group) {
                'home'      => '/en',
                'services'  => '/en/services',
                'portfolio' => '/en/portfolio',
                'blog'      => '/en/blog',
                'contact'   => '/en/contact',
                default     => '/en/' . $page->slug,
            };
        }

        return match ($page->translation_group) {
            'home'      => '/',
            'services'  => '/servicios',
            'portfolio' => '/portfolio',
            'blog'      => '/blog',
            'contact'   => '/contacto',
            default     => '/' . $page->slug,
        };
    }

    /**
     * @return array<string, string>
     */
    private static function buildProjectHreflang(Project $project, string $currentCanonical): array
    {
        if (! $project->translation_group) {
            return [];
        }

        $otherLocale = $project->locale === 'en' ? 'es' : 'en';
        $other = Project::published()->locale($otherLocale)
            ->where('translation_group', $project->translation_group)
            ->first();

        if (! $other) {
            return [];
        }

        $esProject = $project->locale === 'es' ? $project : $other;
        $enProject = $project->locale === 'en' ? $project : $other;

        $esUrl = ($esProject->meta['canonical_url'] ?? null) ?: self::canonicalUrl('/portfolio/' . $esProject->slug);
        $enUrl = ($enProject->meta['canonical_url'] ?? null) ?: self::canonicalUrl('/en/portfolio/' . $enProject->slug);

        return [
            'es'        => $esUrl,
            'en'        => $enUrl,
            'x-default' => $esUrl,
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function buildPostHreflang(Post $post, string $currentCanonical): array
    {
        if (! $post->translation_group) {
            return [];
        }

        $otherLocale = $post->locale === 'en' ? 'es' : 'en';
        $other = Post::published()->locale($otherLocale)
            ->where('translation_group', $post->translation_group)
            ->first();

        if (! $other) {
            return [];
        }

        $esPost = $post->locale === 'es' ? $post : $other;
        $enPost = $post->locale === 'en' ? $post : $other;

        $esUrl = ($esPost->meta['canonical_url'] ?? null) ?: self::canonicalUrl('/blog/' . $esPost->slug);
        $enUrl = ($enPost->meta['canonical_url'] ?? null) ?: self::canonicalUrl('/en/blog/' . $enPost->slug);

        return [
            'es'        => $esUrl,
            'en'        => $enUrl,
            'x-default' => $esUrl,
        ];
    }
}
