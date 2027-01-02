<?php

namespace App\Http\Middleware;

use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     */
    public function share(Request $request): array
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';

        $primaryNav = $this->resolveMenu('primary', $locale);
        $footerNav  = $this->resolveMenu('footer', $locale);
        $settings   = $this->resolveSiteSettings($locale);

        return array_merge(parent::share($request), [
            'locale'        => $locale,
            'alternateUrls' => fn () => SeoService::resolveAlternateUrls($request, $request->route()?->getAction('controller') ? null : null),
            'site'          => $settings,
            'nav'           => [
                'primary' => $primaryNav,
                'footer'  => $footerNav,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
            ],
        ]);
    }

    private function resolveMenu(string $location, string $locale): array
    {
        $isEn = $locale === 'en';
        $labelTranslations = [
            'Inicio'    => 'Home',
            'Servicios' => 'Services',
            'Proyectos' => 'Projects',
            'Portfolio' => 'Portfolio',
            'Blog'      => 'Blog',
            'Contacto'  => 'Contact',
        ];

        try {
            $dbMenu = MenuItem::with('children')->location($location)->get();
            if ($dbMenu->isNotEmpty()) {
                return $dbMenu->map(function ($item) use ($isEn, $labelTranslations) {
                    $href = $this->resolveLocalizedHref($item->route_name, $item->href, $isEn);
                    $label = $isEn ? ($labelTranslations[$item->label] ?? $item->label) : $item->label;

                    return [
                        'id'           => $item->id,
                        'label'        => $label,
                        'href'         => $href,
                        'open_new_tab' => $item->open_new_tab,
                        'css_class'    => $item->css_class,
                        'children'     => $item->children->map(fn ($child) => [
                            'id'           => $child->id,
                            'label'        => $isEn ? ($labelTranslations[$child->label] ?? $child->label) : $child->label,
                            'href'         => $this->resolveLocalizedHref($child->route_name, $child->href, $isEn),
                            'open_new_tab' => $child->open_new_tab,
                            'css_class'    => $child->css_class,
                            'children'     => [],
                        ])->toArray(),
                    ];
                })->toArray();
            }
        } catch (\Exception $e) {
            // DB not ready yet
        }

        $configKey = $location === 'primary' ? 'nav_primary' : 'nav_footer';
        return collect(config("jmsync.{$configKey}", []))->map(function ($item) use ($isEn, $labelTranslations) {
            $routeName = $item['route'] ?? null;
            $href = $this->resolveLocalizedHref($routeName, $item['url'] ?? '#', $isEn);
            $label = $isEn ? ($labelTranslations[$item['label']] ?? $item['label']) : $item['label'];

            return [
                'label'        => $label,
                'href'         => $href,
                'open_new_tab' => false,
                'css_class'    => null,
                'children'     => $item['children'] ?? [],
            ];
        })->toArray();
    }

    private function resolveLocalizedHref(?string $routeName, string $fallbackUrl, bool $isEn): string
    {
        if ($routeName) {
            $targetRoute = $isEn && ! str_starts_with($routeName, 'en.') ? "en.{$routeName}" : $routeName;
            try {
                return route($targetRoute);
            } catch (\Exception $e) {
                // Fallback below
            }
        }

        return $fallbackUrl;
    }

    private function resolveSiteSettings(string $locale): array
    {
        $cfg = config('jmsync');
        $isEn = $locale === 'en';

        try {
            $db = SiteSetting::all()->pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            $db = [];
        }

        $normalizeString = static function (mixed $value): ?string {
            $trimmed = trim((string) ($value ?? ''));

            return $trimmed !== '' ? $trimmed : null;
        };

        $footerTagline = $isEn
            ? 'IT support, web development and systems integration for SMEs and professionals.'
            : ($db['footer_tagline'] ?? $cfg['footer']['tagline']);

        $footerCopyright = $isEn
            ? '&copy; ' . date('Y') . ' JMSync. All rights reserved.'
            : ($db['footer_copyright'] ?? $cfg['footer']['copyright']);

        $footerAddress = $normalizeString($db['footer_address'] ?? $cfg['footer']['address']);
        if ($isEn && $footerAddress === 'Elche/Alicante') {
            $footerAddress = 'Elche / Alicante, Spain';
        }

        return [
            'name'         => $db['site_name']    ?? $cfg['site_name'],
            'tagline'      => $db['site_tagline']  ?? $cfg['site_tagline'],
            'logo'         => $db['site_logo']     ?? $cfg['site_logo'],
            'logo_footer'  => $db['site_logo_footer'] ?? $cfg['site_logo_footer'],
            'header'       => [
                'style'        => $db['header_style']        ?? $cfg['header']['style'],
                'show_top_bar' => SiteSetting::toBoolean($db['header_show_top_bar'] ?? $cfg['header']['show_top_bar'], true),
                'top_info'     => $db['header_top_info']     ?? $cfg['header']['top_info'],
                'show_search'  => SiteSetting::toBoolean($db['header_show_search']  ?? $cfg['header']['show_search'], true),
            ],
            'footer'       => [
                'type'             => $db['footer_type']             ?? $cfg['footer']['type'],
                'tagline'          => $footerTagline,
                'copyright'        => $footerCopyright,
                'address'          => $footerAddress,
                'email'            => $normalizeString($db['footer_email']   ?? $cfg['footer']['email']),
                'phone'            => $normalizeString($db['footer_phone']   ?? $cfg['footer']['phone']),
                'show_newsletter'  => SiteSetting::toBoolean($db['footer_show_newsletter'] ?? $cfg['footer']['show_newsletter'], false),
            ],
            'social'       => [
                'facebook'  => $db['social_facebook']  ?? $cfg['social']['facebook'],
                'twitter'   => $db['social_twitter']   ?? $cfg['social']['twitter'],
                'linkedin'  => $db['social_linkedin']  ?? $cfg['social']['linkedin'],
                'instagram' => $db['social_instagram'] ?? $cfg['social']['instagram'],
                'youtube'   => $db['social_youtube']   ?? $cfg['social']['youtube'],
                'github'    => $db['social_github']    ?? $cfg['social']['github'],
            ],
            'analytics'    => [
                'google_id'    => $db['analytics_google_id']    ?? $cfg['analytics']['google_id'],
                'head_scripts' => $db['analytics_head_scripts'] ?? $cfg['analytics']['head_scripts'],
                'body_scripts' => $db['analytics_body_scripts'] ?? $cfg['analytics']['body_scripts'],
            ],
        ];
    }
}
