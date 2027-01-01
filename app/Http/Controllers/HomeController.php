<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $featuredProjects = Project::published()->featured()
            ->with('category')
            ->orderBy('order')
            ->take(6)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'excerpt'        => $p->excerpt,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
                'category'       => $p->category?->name,
                'category_slug'  => $p->category?->slug,
            ]);

        $latestPosts = Post::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->take(3)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'excerpt'        => $p->excerpt,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
                'category'       => $p->category?->name,
                'published_at'   => $p->published_at?->format('d M Y'),
                'reading_time'   => $p->reading_time,
            ]);

        $homePage = null;
        try {
            $homePage = Page::published()->where('slug', 'home')->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        $blocks = $homePage?->content_blocks ?? [];

        return Inertia::render('Home', [
            'featuredProjects' => $featuredProjects,
            'latestPosts'      => $latestPosts,
            'homeContent'      => [
                'hero_title'        => $homePage?->hero_title ?: 'Trusted Design Partner',
                'hero_subtitle'     => $homePage?->hero_subtitle ?: 'Somos una agencia creativa que ofrece una amplia gama de servicios para ayudar a empresas y organizaciones con sus necesidades creativas y de marketing.',
                'cta_primary_label' => $blocks['cta_primary_label'] ?? 'RESERVA UNA CONSULTA GRATUITA',
                'about_heading'     => $blocks['about_heading'] ?? 'Experimenta el poder del marketing digital con JMSYNC',
                'about_body'        => $blocks['about_body'] ?? 'Somos una agencia creativa que proporciona una amplia gama de servicios para ayudar a empresas y organizaciones con sus necesidades creativas y de marketing. Las agencias creativas a menudo emplean un equipo de expertos en varios campos creativos, como diseño, publicidad, redacción, desarrollo web, marketing en redes sociales y branding.',
                'cta_bottom_title'  => $blocks['cta_bottom_title'] ?? '¿Listo para comenzar tu PROYECTO?',
                'cta_bottom_desc'   => $blocks['cta_bottom_desc'] ?? 'Cuéntanos tu idea y la convertimos en realidad.',
                'cta_bottom_label'  => $blocks['cta_bottom_label'] ?? 'CONTÁCTANOS',
            ],
        ]);
    }
}
