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
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';

        $featuredProjects = Project::published()->locale($locale)->featured()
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
                'category'       => $p->category?->localizedName($locale),
                'category_slug'  => $p->category?->slug,
            ]);

        $latestPosts = Post::published()->locale($locale)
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
                'category'       => $p->category?->localizedName($locale),
                'published_at'   => $locale === 'en'
                    ? $p->published_at?->format('M d, Y')
                    : $p->published_at?->format('d M Y'),
                'reading_time'   => $p->reading_time,
            ]);

        $homePage = null;
        try {
            $homePage = Page::published()->locale($locale)
                ->where(fn ($q) => $q->where('translation_group', 'home')
                    ->orWhere('slug', $locale === 'en' ? 'home-en' : 'home'))
                ->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        $blocks = $homePage?->content_blocks ?? [];
        $isEn = $locale === 'en';

        return Inertia::render('Home', [
            'featuredProjects' => $featuredProjects,
            'latestPosts'      => $latestPosts,
            'homeContent'      => [
                'hero_title'          => $homePage?->hero_title ?: ($isEn ? 'IT solutions for your business' : 'Soluciones informáticas para tu negocio'),
                'hero_subtitle'       => $homePage?->hero_subtitle ?: ($isEn
                    ? 'IT support, web development and systems integration for SMEs and professionals in Elche and Alicante. I help keep your systems and applications running smoothly and simplify processes.'
                    : 'Soporte informático, desarrollo web e integración de sistemas para pymes y profesionales en Elche y Alicante. Te ayudo a mantener tus equipos y aplicaciones en funcionamiento y simplificar procesos.'),
                'cta_primary_label'   => $blocks['cta_primary_label'] ?? ($isEn ? 'Request a quote' : 'Solicitar presupuesto'),
                'cta_secondary_label' => $blocks['cta_secondary_label'] ?? ($isEn ? 'View services' : 'Ver servicios'),
                'trust_block'         => $blocks['trust_block'] ?? ($isEn
                    ? 'Over 25 years of experience in technology, covering IT support, systems, networks, business technical assistance and software/web development. On-site support in Elche and Alicante and remote assistance depending on the project.'
                    : 'Más de 25 años de trayectoria en tecnología, con experiencia en soporte, sistemas, redes, atención técnica a empresas y desarrollo de soluciones informáticas. Atención presencial en Elche y Alicante y remota según el proyecto.'),
                'about_heading'       => $blocks['about_heading'] ?? ($isEn ? 'About me' : 'Sobre mí'),
                'about_body'          => $blocks['about_body'] ?? ($isEn
                    ? 'I am José Manuel Font Acuña. I work with SMEs and professionals to solve IT needs and turn repetitive tasks into more efficient workflows. My background combines user support, hardware maintenance, networks, systems, technical management and web development. I assess each requirement, propose a proportionate solution and verify its operation.'
                    : 'Soy José Manuel Font Acuña. Trabajo con pymes y profesionales para resolver necesidades informáticas y transformar tareas repetitivas en procesos más eficientes. Mi experiencia combina soporte al usuario, mantenimiento de equipos, redes, sistemas, gestión técnica y desarrollo web. Analizo cada necesidad, propongo una solución proporcionada y verifico su funcionamiento.'),
                'show_accreditation'  => filter_var($blocks['show_accreditation'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'accreditation_text'  => $blocks['accreditation_text'] ?? ($isEn
                    ? 'Partial accreditation of nine competency standards in Computing and Communications. Not equivalent to a full vocational diploma.'
                    : 'Acreditación parcial de nueve estándares de competencia de Informática y Comunicaciones. No equivale a un título completo de FP.'),
                'services_cards'      => [
                    [
                        'num'   => '01',
                        'title' => $blocks['service_1_title'] ?? ($isEn ? 'IT support & systems' : 'Soporte informático y sistemas'),
                        'desc'  => $blocks['service_1_desc'] ?? ($isEn ? 'Equipment maintenance, incident resolution and network configuration.' : 'Mantenimiento de equipos, resolución de incidencias y configuración de redes.'),
                    ],
                    [
                        'num'   => '02',
                        'title' => $blocks['service_2_title'] ?? ($isEn ? 'Web development & e-commerce' : 'Desarrollo web y comercio electrónico'),
                        'desc'  => $blocks['service_2_desc'] ?? ($isEn ? 'Design, development and maintenance of websites and WooCommerce stores.' : 'Creación y mantenimiento de sitios web y tiendas WooCommerce.'),
                    ],
                    [
                        'num'   => '03',
                        'title' => $blocks['service_3_title'] ?? ($isEn ? 'Integration & automation' : 'Integración y automatización'),
                        'desc'  => $blocks['service_3_desc'] ?? ($isEn ? 'Connecting applications, automating tasks and improving digital workflows.' : 'Conexión de aplicaciones, automatización de tareas y mejora de procesos digitales.'),
                    ],
                ],
                'process_steps'       => [
                    [
                        'num'   => '1',
                        'title' => $blocks['process_1_title'] ?? ($isEn ? 'Diagnosis' : 'Diagnóstico'),
                        'desc'  => $blocks['process_1_desc'] ?? ($isEn ? 'Understand the need, environment and objectives.' : 'Comprender la necesidad, el entorno y los objetivos.'),
                    ],
                    [
                        'num'   => '2',
                        'title' => $blocks['process_2_title'] ?? ($isEn ? 'Proposal' : 'Propuesta'),
                        'desc'  => $blocks['process_2_desc'] ?? ($isEn ? 'Define scope, priorities and budget.' : 'Definir alcance, prioridades y presupuesto.'),
                    ],
                    [
                        'num'   => '3',
                        'title' => $blocks['process_3_title'] ?? ($isEn ? 'Implementation' : 'Implementación'),
                        'desc'  => $blocks['process_3_desc'] ?? ($isEn ? 'Carry out the agreed work and verify operation.' : 'Realizar la intervención acordada y comprobar el funcionamiento.'),
                    ],
                    [
                        'num'   => '4',
                        'title' => $blocks['process_4_title'] ?? ($isEn ? 'Follow-up' : 'Seguimiento'),
                        'desc'  => $blocks['process_4_desc'] ?? ($isEn ? 'Document changes and agree on maintenance if needed.' : 'Documentar los cambios y acordar mantenimiento si corresponde.'),
                    ],
                ],
                'cta_bottom_title'    => $blocks['cta_bottom_title'] ?? ($isEn ? 'Ready to improve your processes and systems?' : '¿Listo para mejorar tus procesos y sistemas?'),
                'cta_bottom_desc'     => $blocks['cta_bottom_desc'] ?? ($isEn ? 'Tell me what you need and we will define a proportionate, verifiable solution.' : 'Cuéntame qué necesitas y definiremos una solución proporcionada y verificable.'),
                'cta_bottom_label'    => $blocks['cta_bottom_label'] ?? ($isEn ? 'Request a quote' : 'Solicitar presupuesto'),
            ],
        ]);
    }
}
