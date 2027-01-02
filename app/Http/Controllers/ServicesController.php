<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\ServiceCatalog;
use Inertia\Inertia;
use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';

        $page = null;
        try {
            $page = Page::published()->locale($locale)
                ->where(fn ($q) => $q->where('translation_group', 'services')
                    ->orWhere('slug', $isEn ? 'services' : 'servicios'))
                ->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        $catalog = ServiceCatalog::buildForPage($page, $locale);

        return Inertia::render('Services', [
            'pageContent'   => $catalog['pageContent'],
            'serviceGroups' => $catalog['serviceGroups'],
        ]);
    }
}
