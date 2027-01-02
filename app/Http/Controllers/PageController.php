<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function show(string $slug): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';

        $page = Page::published()
            ->locale($locale)
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('Page', [
            'cmsPage' => [
                'slug'          => $page->slug,
                'title'         => $page->title,
                'hero_title'    => $page->hero_title ?: $page->title,
                'hero_subtitle' => $page->hero_subtitle,
                'body'          => $page->body,
            ],
        ]);
    }
}
