<?php

namespace App\Models;

use App\Support\ServiceCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'locale',
        'translation_group',
        'title',
        'hero_title',
        'hero_subtitle',
        'body',
        'content_blocks',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'is_indexable',
        'status',
        'published_at',
    ];

    protected $casts = [
        'content_blocks' => 'array',
        'is_indexable'   => 'boolean',
        'published_at'   => 'datetime',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeIndexable(Builder $query): Builder
    {
        return $query->published()->where('is_indexable', true);
    }

    public function scopeLocale(Builder $query, string $locale = 'es'): Builder
    {
        return $query->where('locale', $locale);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Page $page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
            if ($page->status === 'published' && empty($page->published_at)) {
                $page->published_at = now();
            }
        });
    }

    /**
     * Ensure core public & legal pages exist without overwriting existing edits.
     */
    public static function ensureDefaults(): int
    {
        $created = 0;

        $defaults = [
            [
                'slug'              => 'home',
                'locale'            => 'es',
                'translation_group' => 'home',
                'title'             => 'Inicio',
                'hero_title'        => 'Soluciones informáticas para tu negocio',
                'hero_subtitle'     => 'Soporte informático, desarrollo web e integración de sistemas para pymes y profesionales en Elche y Alicante. Te ayudo a mantener tus equipos y aplicaciones en funcionamiento y simplificar procesos.',
                'meta_title'        => 'Soporte informático y desarrollo web en Elche y Alicante | JMSync',
                'meta_description'  => 'Soporte informático, redes, desarrollo web e integración de sistemas para pymes y profesionales en Elche, Alicante y en remoto. Solicita presupuesto.',
                'is_indexable'      => true,
                'status'            => 'published',
                'content_blocks'    => [
                    'cta_primary_label'   => 'Solicitar presupuesto',
                    'cta_secondary_label' => 'Ver servicios',
                    'trust_block'         => 'Más de 25 años de trayectoria en tecnología, con experiencia en soporte, sistemas, redes, atención técnica a empresas y desarrollo de soluciones informáticas. Atención presencial en Elche y Alicante y remota según el proyecto.',
                    'about_heading'       => 'Sobre mí',
                    'about_body'          => 'Soy José Manuel Font Acuña. Trabajo con pymes y profesionales para resolver necesidades informáticas y transformar tareas repetitivas en procesos más eficientes. Mi experiencia combina soporte al usuario, mantenimiento de equipos, redes, sistemas, gestión técnica y desarrollo web. Analizo cada necesidad, propongo una solución proporcionada y verifico su funcionamiento.',
                    'show_accreditation'  => '0',
                    'accreditation_text'  => 'Acreditación parcial de nueve estándares de competencia de Informática y Comunicaciones. No equivale a un título completo de FP.',
                    'service_1_title'     => 'Soporte informático y sistemas',
                    'service_1_desc'      => 'Mantenimiento de equipos, resolución de incidencias y configuración de redes.',
                    'service_2_title'     => 'Desarrollo web y comercio electrónico',
                    'service_2_desc'      => 'Creación y mantenimiento de sitios web y tiendas WooCommerce.',
                    'service_3_title'     => 'Integración y automatización',
                    'service_3_desc'      => 'Conexión de aplicaciones, automatización de tareas y mejora de procesos digitales.',
                    'process_1_title'     => 'Diagnóstico',
                    'process_1_desc'      => 'Comprender la necesidad, el entorno y los objetivos.',
                    'process_2_title'     => 'Propuesta',
                    'process_2_desc'      => 'Definir alcance, prioridades y presupuesto.',
                    'process_3_title'     => 'Implementación',
                    'process_3_desc'      => 'Realizar la intervención acordada y comprobar el funcionamiento.',
                    'process_4_title'     => 'Seguimiento',
                    'process_4_desc'      => 'Documentar los cambios y acordar mantenimiento si corresponde.',
                    'cta_bottom_title'    => '¿Listo para mejorar tus procesos y sistemas?',
                    'cta_bottom_desc'     => 'Cuéntame qué necesitas y definiremos una solución proporcionada y verificable.',
                    'cta_bottom_label'    => 'Solicitar presupuesto',
                ],
            ],
            [
                'slug'              => 'servicios',
                'locale'            => 'es',
                'translation_group' => 'services',
                'title'             => 'Servicios',
                'hero_title'        => 'Servicios para empresas, profesionales y hogares',
                'hero_subtitle'     => 'Soporte informático, desarrollo web e integración de sistemas. Soluciones prácticas adaptadas a tus necesidades, en Elche, Alicante y en remoto según el proyecto.',
                'meta_title'        => 'Servicios informáticos, desarrollo web y automatización | JMSync',
                'meta_description'  => 'Soporte técnico, redes, copias de seguridad, desarrollo web, comercio electrónico, automatización y domótica para empresas, profesionales y hogares.',
                'is_indexable'      => true,
                'status'            => 'published',
                'content_blocks'    => ServiceCatalog::defaultBlocks('es'),
            ],
            [
                'slug'              => 'portfolio',
                'locale'            => 'es',
                'translation_group' => 'portfolio',
                'title'             => 'Proyectos',
                'hero_title'        => 'Proyectos y soluciones tecnológicas',
                'hero_subtitle'     => 'Una selección de proyectos que muestran cómo se aplican las tecnologías a necesidades concretas. Cada caso explica el objetivo, el trabajo realizado y el resultado comprobado.',
                'meta_title'        => 'Proyectos tecnológicos y desarrollo web | JMSync',
                'meta_description'  => 'Consulta ejemplos reales de desarrollo web, gestión de contenidos, integración de sistemas y soluciones informáticas de JMSync.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'blog',
                'locale'            => 'es',
                'translation_group' => 'blog',
                'title'             => 'Blog',
                'hero_title'        => 'Consejos y soluciones tecnológicas',
                'hero_subtitle'     => 'Ideas prácticas para mantener tus equipos, cuidar tus datos y aprovechar mejor la tecnología, con explicaciones concretas y comprobables.',
                'meta_title'        => 'Consejos de informática, web y automatización | JMSync',
                'meta_description'  => 'Guías prácticas sobre soporte informático, mantenimiento, desarrollo web, integración de sistemas y automatización para pequeñas empresas.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'contacto',
                'locale'            => 'es',
                'translation_group' => 'contact',
                'title'             => 'Contacto',
                'hero_title'        => 'Hablemos de tu proyecto',
                'hero_subtitle'     => 'Cuéntame qué necesitas resolver y cómo trabajas actualmente. Revisaré tu consulta para definir el alcance y proponerte una solución adecuada.',
                'meta_title'        => 'Contacto y presupuesto de servicios IT en Elche | JMSync',
                'meta_description'  => 'Contacta con JMSync para solicitar información o presupuesto sobre soporte informático, redes, desarrollo web y automatización.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'aviso-legal',
                'locale'            => 'es',
                'translation_group' => 'legal-notice',
                'title'             => 'Aviso Legal',
                'hero_title'       => 'Aviso Legal',
                'hero_subtitle'    => 'Información legal y condiciones de uso de JMSync.',
                'body'             => 'Este sitio web pertenece a JMSync (Elche/Alicante, España). Correo de contacto: contacto@jmsync.es. El contenido completo será revisado y ampliado por la administración.',
                'meta_title'       => 'Aviso Legal — JMSync',
                'meta_description' => 'Aviso legal y condiciones generales de uso del sitio web JMSync.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
            [
                'slug'              => 'politica-privacidad',
                'locale'            => 'es',
                'translation_group' => 'privacy-policy',
                'title'             => 'Política de Privacidad',
                'hero_title'       => 'Política de Privacidad',
                'hero_subtitle'    => 'Tratamiento de datos personales y derechos de los usuarios.',
                'body'             => 'Los datos enviados a través del formulario de contacto de JMSync (nombre, correo electrónico, teléfono opcional, asunto y mensaje) se utilizan exclusivamente para atender tu solicitud de información. Responsable: JMSync (Elche/Alicante, contacto@jmsync.es). Puedes ejercer tus derechos de acceso, rectificación o supresión escribiendo a contacto@jmsync.es.',
                'meta_title'       => 'Política de Privacidad — JMSync',
                'meta_description' => 'Información sobre el tratamiento de datos personales en JMSync y el formulario de contacto.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
            [
                'slug'              => 'politica-cookies',
                'locale'            => 'es',
                'translation_group' => 'cookies-policy',
                'title'             => 'Política de Cookies',
                'hero_title'       => 'Política de Cookies',
                'hero_subtitle'    => 'Información sobre las cookies técnicas necesarias en JMSync.',
                'body'             => 'JMSync utiliza únicamente cookies técnicas estrictamente necesarias para el funcionamiento de la sesión y la seguridad CSRF de los formularios. No hay seguimiento publicitario activo sin consentimiento.',
                'meta_title'       => 'Política de Cookies — JMSync',
                'meta_description' => 'Información sobre el uso de cookies técnicas en JMSync.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
            // English pages
            [
                'slug'              => 'home-en',
                'locale'            => 'en',
                'translation_group' => 'home',
                'title'             => 'Home',
                'hero_title'        => 'IT solutions for your business',
                'hero_subtitle'     => 'IT support, web development and systems integration for SMEs and professionals in Elche and Alicante. I help keep your systems and applications running smoothly and simplify processes.',
                'meta_title'        => 'IT Support and Web Development in Elche & Alicante | JMSync',
                'meta_description'  => 'IT support, networks, web development and systems integration for SMEs and professionals in Elche, Alicante and remotely. Request a quote.',
                'is_indexable'      => true,
                'status'            => 'published',
                'content_blocks'    => [
                    'cta_primary_label'   => 'Request a quote',
                    'cta_secondary_label' => 'View services',
                    'trust_block'         => 'Over 25 years of experience in technology, covering IT support, systems, networks, business technical assistance and software/web development. On-site support in Elche and Alicante and remote assistance depending on the project.',
                    'about_heading'       => 'About me',
                    'about_body'          => 'I am José Manuel Font Acuña. I work with SMEs and professionals to solve IT needs and turn repetitive tasks into more efficient workflows. My background combines user support, hardware maintenance, networks, systems, technical management and web development. I assess each requirement, propose a proportionate solution and verify its operation.',
                    'show_accreditation'  => '0',
                    'accreditation_text'  => 'Partial accreditation of nine competency standards in Computing and Communications. Not equivalent to a full vocational diploma.',
                    'service_1_title'     => 'IT support & systems',
                    'service_1_desc'      => 'Equipment maintenance, incident resolution and network configuration.',
                    'service_2_title'     => 'Web development & e-commerce',
                    'service_2_desc'      => 'Design, development and maintenance of websites and WooCommerce stores.',
                    'service_3_title'     => 'Integration & automation',
                    'service_3_desc'      => 'Connecting applications, automating tasks and improving digital workflows.',
                    'process_1_title'     => 'Diagnosis',
                    'process_1_desc'      => 'Understand the need, environment and objectives.',
                    'process_2_title'     => 'Proposal',
                    'process_2_desc'      => 'Define scope, priorities and budget.',
                    'process_3_title'     => 'Implementation',
                    'process_3_desc'      => 'Carry out the agreed work and verify operation.',
                    'process_4_title'     => 'Follow-up',
                    'process_4_desc'      => 'Document changes and agree on maintenance if needed.',
                    'cta_bottom_title'    => 'Ready to improve your processes and systems?',
                    'cta_bottom_desc'     => 'Tell me what you need and we will define a proportionate, verifiable solution.',
                    'cta_bottom_label'    => 'Request a quote',
                ],
            ],
            [
                'slug'              => 'services',
                'locale'            => 'en',
                'translation_group' => 'services',
                'title'             => 'Services',
                'hero_title'        => 'Services for businesses, professionals and homes',
                'hero_subtitle'     => 'IT support, web development and systems integration. Practical solutions tailored to your needs in Elche, Alicante and remotely depending on the project.',
                'meta_title'        => 'IT Support, Web Development and Automation Services | JMSync',
                'meta_description'  => 'Technical support, networks, backups, web development, e-commerce, automation and smart home services for businesses, professionals and homes.',
                'is_indexable'      => true,
                'status'            => 'published',
                'content_blocks'    => ServiceCatalog::defaultBlocks('en'),
            ],
            [
                'slug'              => 'portfolio-en',
                'locale'            => 'en',
                'translation_group' => 'portfolio',
                'title'             => 'Projects',
                'hero_title'        => 'Projects and technology solutions',
                'hero_subtitle'     => 'A selection of projects showing how technology is applied to real needs. Each case explains the objective, the work carried out and the verified result.',
                'meta_title'        => 'Technology Projects and Web Development | JMSync',
                'meta_description'  => 'Explore real examples of web development, content management, systems integration and IT solutions by JMSync.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'blog-en',
                'locale'            => 'en',
                'translation_group' => 'blog',
                'title'             => 'Blog',
                'hero_title'        => 'Technology tips and solutions',
                'hero_subtitle'     => 'Practical ideas for maintaining your systems, protecting your data and getting more from technology, with clear, verifiable explanations.',
                'meta_title'        => 'IT, Web and Automation Tips | JMSync',
                'meta_description'  => 'Practical guides on IT support, maintenance, web development, systems integration and automation for small businesses.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'contact',
                'locale'            => 'en',
                'translation_group' => 'contact',
                'title'             => 'Contact',
                'hero_title'        => "Let's talk about your project",
                'hero_subtitle'     => 'Tell me what you need to solve and how you currently work. I will review your enquiry to define the scope and propose a suitable solution.',
                'meta_title'        => 'Contact & IT Services Quote in Elche | JMSync',
                'meta_description'  => 'Contact JMSync to request information or a quote for IT support, networks, web development and automation.',
                'is_indexable'      => true,
                'status'            => 'published',
            ],
            [
                'slug'              => 'legal-notice',
                'locale'            => 'en',
                'translation_group' => 'legal-notice',
                'title'             => 'Legal Notice',
                'hero_title'        => 'Legal Notice',
                'hero_subtitle'     => 'Legal information and terms of use for JMSync.',
                'body'              => 'This website belongs to JMSync (Elche/Alicante, Spain). Contact email: contacto@jmsync.es. Full legal details are maintained by the site administration.',
                'meta_title'        => 'Legal Notice — JMSync',
                'meta_description'  => 'Legal notice and general terms of use for the JMSync website.',
                'is_indexable'      => false,
                'status'            => 'published',
            ],
            [
                'slug'              => 'privacy-policy',
                'locale'            => 'en',
                'translation_group' => 'privacy-policy',
                'title'             => 'Privacy Policy',
                'hero_title'        => 'Privacy Policy',
                'hero_subtitle'     => 'Personal data processing and user rights.',
                'body'              => 'Data submitted through the JMSync contact form (name, email address, optional phone number, subject and message) is used exclusively to respond to your enquiry. Data controller: JMSync (Elche/Alicante, Spain, contacto@jmsync.es). You may exercise your rights of access, rectification or erasure by writing to contacto@jmsync.es.',
                'meta_title'        => 'Privacy Policy — JMSync',
                'meta_description'  => 'Information on personal data processing at JMSync and the contact form.',
                'is_indexable'      => false,
                'status'            => 'published',
            ],
            [
                'slug'              => 'cookies-policy',
                'locale'            => 'en',
                'translation_group' => 'cookies-policy',
                'title'             => 'Cookies Policy',
                'hero_title'        => 'Cookies Policy',
                'hero_subtitle'     => 'Information on strictly necessary technical cookies at JMSync.',
                'body'              => 'JMSync only uses strictly necessary technical cookies required for session handling and CSRF form security. No advertising tracking is active without consent.',
                'meta_title'        => 'Cookies Policy — JMSync',
                'meta_description'  => 'Information on the use of technical cookies on JMSync.',
                'is_indexable'      => false,
                'status'            => 'published',
            ],
        ];

        $legacyPlaceholders = [
            'home' => [
                'hero_title'       => ['Trusted Design Partner'],
                'meta_title'       => ['JMSync — Diseño Web, Desarrollo y Estrategia Digital'],
                'meta_description' => ['Agencia creativa y desarrollo web a medida en Elche/Alicante. Diseño UX/UI, desarrollo Laravel y Vue, y estrategia digital para empresas.'],
            ],
            'servicios' => [
                'hero_title'       => ['Nuestros Servicios', 'Servicios tecnológicos para empresas y profesionales'],
                'hero_subtitle'    => ['Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización.'],
                'meta_title'       => ['Servicios de Diseño y Desarrollo Web — JMSync', 'Servicios informáticos, redes y automatización | JMSync'],
                'meta_description' => ['Descubre nuestros servicios de estrategia digital, diseño UX/UI y desarrollo web a medida con Laravel, Inertia y Vue.', 'Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización para pymes y profesionales.'],
            ],
            'services' => [
                'hero_title'       => ['Technology services for businesses and professionals'],
                'hero_subtitle'    => ['Technical support, equipment maintenance, networks, backups, web development and automation for SMEs and professionals.'],
                'meta_title'       => ['IT Support, Networks and Automation Services | JMSync'],
                'meta_description' => ['Technical support, equipment maintenance, networks, backups, web development and automation for SMEs and professionals.'],
            ],
            'portfolio' => [
                'title'            => ['Portfolio'],
                'hero_title'       => ['Nuestro Portfolio'],
                'meta_title'       => ['Portfolio de Proyectos Digitales — JMSync'],
                'meta_description' => ['Explora los proyectos de diseño web, UX/UI y desarrollo a medida realizados por JMSync.'],
            ],
            'blog' => [
                'hero_title'       => ['Noticias y Actualidad'],
                'meta_title'       => ['Blog de Diseño y Desarrollo Web — JMSync'],
                'meta_description' => ['Noticias, guías y actualidad sobre desarrollo web, Laravel, Vue, UX/UI y estrategia digital en JMSync.'],
            ],
            'contacto' => [
                'hero_title'       => ['Contacto'],
                'meta_title'       => ['Contacto — JMSync (Elche/Alicante)'],
                'meta_description' => ['Contacta con JMSync en Elche/Alicante o escribe a contacto@jmsync.es para solicitar información sobre tu proyecto digital.'],
            ],
        ];

        foreach ($defaults as $data) {
            $page = static::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    ...$data,
                    'published_at' => now(),
                ]
            );

            if ($page->wasRecentlyCreated) {
                $created++;
                continue;
            }

            // Safely upgrade untouched template placeholders without overwriting custom edits
            $dirty = false;
            $slug = $data['slug'];
            foreach (['locale', 'translation_group', 'title', 'hero_title', 'hero_subtitle', 'meta_title', 'meta_description'] as $field) {
                if (! array_key_exists($field, $data)) {
                    continue;
                }
                $current = $page->{$field};
                $isEmpty = $current === null || trim((string) $current) === '';
                $isLegacy = in_array($current, $legacyPlaceholders[$slug][$field] ?? [], true);

                if ($isEmpty || $isLegacy) {
                    $page->{$field} = $data[$field];
                    $dirty = true;
                }
            }

            if (! empty($data['content_blocks'])) {
                $existingBlocks = is_array($page->content_blocks) ? $page->content_blocks : [];
                $isLegacyHome = $slug === 'home'
                    && ($existingBlocks['cta_primary_label'] ?? null) === 'RESERVA UNA CONSULTA GRATUITA';

                if ($existingBlocks === [] || $isLegacyHome) {
                    $page->content_blocks = $data['content_blocks'];
                    $dirty = true;
                } else {
                    $merged = $existingBlocks;
                    foreach ($data['content_blocks'] as $key => $val) {
                        if (! array_key_exists($key, $merged)) {
                            $merged[$key] = $val;
                            $dirty = true;
                        }
                    }
                    $page->content_blocks = $merged;
                }
            }

            if ($dirty) {
                $page->save();
            }
        }

        return $created;
    }
}

