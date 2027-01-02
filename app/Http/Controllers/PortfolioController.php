<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Project;
use App\Services\HtmlSanitizer;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';

        $categories = Category::portfolio()->get()->map(fn($c) => [
            'id'   => $c->id,
            'name' => $c->localizedName($locale),
            'slug' => $c->slug,
        ]);

        $projects = Project::published()->locale($locale)
            ->with('category')
            ->orderBy('order')
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'excerpt'        => $p->excerpt,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
                'category'       => $p->category?->localizedName($locale),
                'category_slug'  => $p->category?->slug,
                'featured'       => $p->featured,
            ]);

        $page = null;
        try {
            $page = Page::published()->locale($locale)
                ->where(fn ($q) => $q->where('translation_group', 'portfolio')
                    ->orWhere('slug', $isEn ? 'portfolio-en' : 'portfolio'))
                ->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        return Inertia::render('Portfolio/Index', [
            'projects'    => $projects,
            'categories'  => $categories,
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: ($isEn ? 'Projects and technology solutions' : 'Proyectos y soluciones tecnológicas'),
                'hero_subtitle' => $page?->hero_subtitle ?: ($isEn
                    ? 'A selection of projects showing how technology is applied to real needs. Each case explains the objective, the work carried out and the verified result.'
                    : 'Una selección de proyectos que muestran cómo se aplican las tecnologías a necesidades concretas. Cada caso explica el objetivo, el trabajo realizado y el resultado comprobado.'),
            ],
        ]);
    }

    public function show(Project $project): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';

        abort_unless($project->published && $project->locale === $locale, 404);

        $project->load('category');

        $relatedProjects = Project::published()->locale($locale)
            ->where('id', '!=', $project->id)
            ->where('category_id', $project->category_id)
            ->take(3)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
            ]);

        return Inertia::render('Portfolio/Show', [
            'project' => [
                'id'             => $project->id,
                'title'          => $project->title,
                'slug'           => $project->slug,
                'excerpt'        => $project->excerpt,
                'description'    => HtmlSanitizer::sanitize($project->description),
                'featured_image' => $project->featured_image ? asset('storage/' . $project->featured_image) : null,
                'gallery'        => collect($project->gallery ?? [])->map(fn($img) => asset('storage/' . $img))->toArray(),
                'category'       => $project->category?->localizedName($locale),
                'client'         => $project->client,
                'project_url'    => $project->project_url,
                'completed_at'   => $project->completed_at ? $project->completed_at->format('Y') : null,
            ],
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
