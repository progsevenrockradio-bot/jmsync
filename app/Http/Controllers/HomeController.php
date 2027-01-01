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
                'hero_title'          => $homePage?->hero_title ?: 'Soluciones informáticas para tu negocio',
                'hero_subtitle'       => $homePage?->hero_subtitle ?: 'Soporte informático, desarrollo web e integración de sistemas para pymes y profesionales en Elche y Alicante. Te ayudo a mantener tus equipos y aplicaciones en funcionamiento y simplificar procesos.',
                'cta_primary_label'   => $blocks['cta_primary_label'] ?? 'Solicitar presupuesto',
                'cta_secondary_label' => $blocks['cta_secondary_label'] ?? 'Ver servicios',
                'trust_block'         => $blocks['trust_block'] ?? 'Más de 25 años de trayectoria en tecnología, con experiencia en soporte, sistemas, redes, atención técnica a empresas y desarrollo de soluciones informáticas. Atención presencial en Elche y Alicante y remota según el proyecto.',
                'about_heading'       => $blocks['about_heading'] ?? 'Sobre mí',
                'about_body'          => $blocks['about_body'] ?? 'Soy José Manuel Font Acuña. Trabajo con pymes y profesionales para resolver necesidades informáticas y transformar tareas repetitivas en procesos más eficientes. Mi experiencia combina soporte al usuario, mantenimiento de equipos, redes, sistemas, gestión técnica y desarrollo web. Analizo cada necesidad, propongo una solución proporcionada y verifico su funcionamiento.',
                'show_accreditation'  => filter_var($blocks['show_accreditation'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'accreditation_text'  => $blocks['accreditation_text'] ?? 'Acreditación parcial de nueve estándares de competencia de Informática y Comunicaciones. No equivale a un título completo de FP.',
                'services_cards'      => [
                    [
                        'num'   => '01',
                        'title' => $blocks['service_1_title'] ?? 'Soporte informático y sistemas',
                        'desc'  => $blocks['service_1_desc'] ?? 'Mantenimiento de equipos, resolución de incidencias y configuración de redes.',
                    ],
                    [
                        'num'   => '02',
                        'title' => $blocks['service_2_title'] ?? 'Desarrollo web y comercio electrónico',
                        'desc'  => $blocks['service_2_desc'] ?? 'Creación y mantenimiento de sitios web y tiendas WooCommerce.',
                    ],
                    [
                        'num'   => '03',
                        'title' => $blocks['service_3_title'] ?? 'Integración y automatización',
                        'desc'  => $blocks['service_3_desc'] ?? 'Conexión de aplicaciones, automatización de tareas y mejora de procesos digitales.',
                    ],
                ],
                'process_steps'       => [
                    [
                        'num'   => '1',
                        'title' => $blocks['process_1_title'] ?? 'Diagnóstico',
                        'desc'  => $blocks['process_1_desc'] ?? 'Comprender la necesidad, el entorno y los objetivos.',
                    ],
                    [
                        'num'   => '2',
                        'title' => $blocks['process_2_title'] ?? 'Propuesta',
                        'desc'  => $blocks['process_2_desc'] ?? 'Definir alcance, prioridades y presupuesto.',
                    ],
                    [
                        'num'   => '3',
                        'title' => $blocks['process_3_title'] ?? 'Implementación',
                        'desc'  => $blocks['process_3_desc'] ?? 'Realizar la intervención acordada y comprobar el funcionamiento.',
                    ],
                    [
                        'num'   => '4',
                        'title' => $blocks['process_4_title'] ?? 'Seguimiento',
                        'desc'  => $blocks['process_4_desc'] ?? 'Documentar los cambios y acordar mantenimiento si corresponde.',
                    ],
                ],
                'cta_bottom_title'    => $blocks['cta_bottom_title'] ?? '¿Listo para mejorar tus procesos y sistemas?',
                'cta_bottom_desc'     => $blocks['cta_bottom_desc'] ?? 'Cuéntame qué necesitas y definiremos una solución proporcionada y verificable.',
                'cta_bottom_label'    => $blocks['cta_bottom_label'] ?? 'Solicitar presupuesto',
            ],
        ]);
    }
}
