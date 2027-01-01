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

        $siteName = (string) ($props['site']['name'] ?? config('jmsync.site_name', 'JMSync'));
        $defaultDescription = (string) ($props['site']['footer']['tagline'] ?? config('jmsync.footer.tagline'));

        $pageModel = self::findPageForPath($path);

        $title = $siteName;
        $description = $defaultDescription;
        $ogTitle = null;
        $ogDescription = null;
        $ogImage = null;
        $ogType = 'website';
        $canonical = self::canonicalUrl($path);
        $isIndexable = true;
        $breadcrumbs = [
            ['name' => 'Inicio', 'url' => self::canonicalUrl('/')],
        ];
        $articleLd = null;

        if ($pageModel) {
            $title = $pageModel->meta_title ?: "{$pageModel->title} — {$siteName}";
            $description = $pageModel->meta_description ?: ($pageModel->hero_subtitle ?: $defaultDescription);
            $ogTitle = $pageModel->og_title ?: $title;
            $ogDescription = $pageModel->og_description ?: $description;
            $ogImage = $pageModel->og_image ? asset('storage/' . $pageModel->og_image) : null;
            $canonical = $pageModel->canonical_url ?: $canonical;
            $isIndexable = $pageModel->is_indexable;

            if ($path !== '/') {
                $breadcrumbs[] = ['name' => $pageModel->title, 'url' => $canonical];
            }
        }

        if ($component === 'Blog/Show' && isset($props['post'])) {
            $post = $props['post'];
            $postSlug = $post['slug'] ?? basename($path);
            $postModel = Post::published()->where('slug', $postSlug)->with('author', 'category')->first();
            $meta = $postModel?->meta ?? [];

            $title = $meta['meta_title'] ?? (($post['title'] ?? 'Blog') . " — {$siteName}");
            $description = $meta['meta_description'] ?? ($post['excerpt'] ?? $defaultDescription);
            $ogTitle = $meta['og_title'] ?? $title;
            $ogDescription = $meta['og_description'] ?? $description;
            $ogImage = ! empty($meta['og_image'])
                ? asset('storage/' . $meta['og_image'])
                : ($post['featured_image'] ?? null);
            $ogType = 'article';
            $canonical = ! empty($meta['canonical_url']) ? $meta['canonical_url'] : self::canonicalUrl('/blog/' . $postSlug);
            $isIndexable = array_key_exists('is_indexable', $meta) ? (bool) $meta['is_indexable'] : true;

            $breadcrumbs = [
                ['name' => 'Inicio', 'url' => self::canonicalUrl('/')],
                ['name' => 'Blog', 'url' => self::canonicalUrl('/blog')],
                ['name' => $post['title'] ?? 'Artículo', 'url' => $canonical],
            ];

            if ($postModel) {
                $articleLd = [
                    '@context'         => 'https://schema.org',
                    '@type'            => 'BlogPosting',
                    'headline'         => $postModel->title,
                    'description'      => $description,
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
            $projectModel = Project::published()->where('slug', $projectSlug)->first();
            $meta = $projectModel?->meta ?? [];

            $title = $meta['meta_title'] ?? (($project['title'] ?? 'Proyecto') . " — {$siteName}");
            $description = $meta['meta_description'] ?? ($project['excerpt'] ?? $defaultDescription);
            $ogTitle = $meta['og_title'] ?? $title;
            $ogDescription = $meta['og_description'] ?? $description;
            $ogImage = ! empty($meta['og_image'])
                ? asset('storage/' . $meta['og_image'])
                : ($project['featured_image'] ?? null);
            $canonical = ! empty($meta['canonical_url']) ? $meta['canonical_url'] : self::canonicalUrl('/portfolio/' . $projectSlug);
            $isIndexable = array_key_exists('is_indexable', $meta) ? (bool) $meta['is_indexable'] : true;

            $breadcrumbs = [
                ['name' => 'Inicio', 'url' => self::canonicalUrl('/')],
                ['name' => 'Portfolio', 'url' => self::canonicalUrl('/portfolio')],
                ['name' => $project['title'] ?? 'Proyecto', 'url' => $canonical],
            ];
        } elseif ($component === 'Error/404') {
            $title = "Página no encontrada — {$siteName}";
            $description = 'La página solicitada no existe o ha sido movida.';
            $isIndexable = false;
        }

        $organizationLd = [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => $siteName,
            'url'      => self::canonicalBaseUrl(),
            'email'    => (string) ($props['site']['footer']['email'] ?? 'contacto@jmsync.es'),
            'areaServed' => 'Elche/Alicante, España',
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
            'title'                    => $title,
            'description'              => $description,
            'canonical'                => $canonical,
            'robots'                   => $isIndexable ? 'index,follow' : 'noindex,nofollow',
            'is_indexable'             => $isIndexable,
            'og_title'                 => $ogTitle ?: $title,
            'og_description'           => $ogDescription ?: $description,
            'og_image'                 => $ogImage,
            'og_type'                  => $ogType,
            'site_name'                => $siteName,
            'json_ld'                  => $jsonLd,
            'google_site_verification' => $verification !== '' ? $verification : null,
        ];
    }

    private static function findPageForPath(string $path): ?Page
    {
        $slug = match ($path) {
            '/'          => 'home',
            '/servicios' => 'servicios',
            '/portfolio' => 'portfolio',
            '/blog'      => 'blog',
            '/contacto'  => 'contacto',
            default      => ltrim($path, '/'),
        };

        try {
            return Page::where('slug', $slug)->first();
        } catch (\Throwable) {
            return null;
        }
    }
}

