<?php

namespace App\Models;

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
                'hero_title'        => 'Servicios tecnológicos para empresas y profesionales',
                'hero_subtitle'     => 'Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización.',
                'meta_title'        => 'Servicios informáticos, redes y automatización | JMSync',
                'meta_description'  => 'Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización para pymes y profesionales.',
                'is_indexable'      => true,
                'status'            => 'published',
                'content_blocks'    => [
                    'cta_label' => 'Cuéntame qué necesitas',
                    'cta_note'  => 'Presupuesto personalizado según alcance.',
                ],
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
                'slug'             => 'aviso-legal',
                'title'            => 'Aviso Legal',
                'hero_title'       => 'Aviso Legal',
                'hero_subtitle'    => 'Información legal y condiciones de uso de JMSync.',
                'body'             => 'Este sitio web pertenece a JMSync (Elche/Alicante, España). Correo de contacto: contacto@jmsync.es. El contenido completo será revisado y ampliado por la administración.',
                'meta_title'       => 'Aviso Legal — JMSync',
                'meta_description' => 'Aviso legal y condiciones generales de uso del sitio web JMSync.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
            [
                'slug'             => 'politica-privacidad',
                'title'            => 'Política de Privacidad',
                'hero_title'       => 'Política de Privacidad',
                'hero_subtitle'    => 'Tratamiento de datos personales y derechos de los usuarios.',
                'body'             => 'Los datos enviados a través del formulario de contacto de JMSync (nombre, correo electrónico, teléfono opcional, asunto y mensaje) se utilizan exclusivamente para atender tu solicitud de información. Responsable: JMSync (Elche/Alicante, contacto@jmsync.es). Puedes ejercer tus derechos de acceso, rectificación o supresión escribiendo a contacto@jmsync.es.',
                'meta_title'       => 'Política de Privacidad — JMSync',
                'meta_description' => 'Información sobre el tratamiento de datos personales en JMSync y el formulario de contacto.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
            [
                'slug'             => 'politica-cookies',
                'title'            => 'Política de Cookies',
                'hero_title'       => 'Política de Cookies',
                'hero_subtitle'    => 'Información sobre las cookies técnicas necesarias en JMSync.',
                'body'             => 'JMSync utiliza únicamente cookies técnicas estrictamente necesarias para el funcionamiento de la sesión y la seguridad CSRF de los formularios. No hay seguimiento publicitario activo sin consentimiento.',
                'meta_title'       => 'Política de Cookies — JMSync',
                'meta_description' => 'Información sobre el uso de cookies técnicas en JMSync.',
                'is_indexable'     => false,
                'status'           => 'published',
            ],
        ];

        $legacyPlaceholders = [
            'home' => [
                'hero_title'       => ['Trusted Design Partner'],
                'meta_title'       => ['JMSync — Diseño Web, Desarrollo y Estrategia Digital'],
                'meta_description' => ['Agencia creativa y desarrollo web a medida en Elche/Alicante. Diseño UX/UI, desarrollo Laravel y Vue, y estrategia digital para empresas.'],
            ],
            'servicios' => [
                'hero_title'       => ['Nuestros Servicios'],
                'meta_title'       => ['Servicios de Diseño y Desarrollo Web — JMSync'],
                'meta_description' => ['Descubre nuestros servicios de estrategia digital, diseño UX/UI y desarrollo web a medida con Laravel, Inertia y Vue.'],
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
            foreach (['title', 'hero_title', 'hero_subtitle', 'meta_title', 'meta_description'] as $field) {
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

