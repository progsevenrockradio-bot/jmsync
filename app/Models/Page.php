<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'slug',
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
                'slug'             => 'home',
                'title'            => 'Inicio',
                'hero_title'       => 'Trusted Design Partner',
                'hero_subtitle'    => 'Somos una agencia creativa que ofrece soluciones digitales a medida en diseño, desarrollo web y estrategia digital bajo la marca JMSync.',
                'meta_title'       => 'JMSync — Diseño Web, Desarrollo y Estrategia Digital',
                'meta_description' => 'Agencia creativa y desarrollo web a medida en Elche/Alicante. Diseño UX/UI, desarrollo Laravel y Vue, y estrategia digital para empresas.',
                'is_indexable'     => true,
                'status'           => 'published',
                'content_blocks'   => [
                    'cta_primary_label' => 'RESERVA UNA CONSULTA GRATUITA',
                    'about_heading'     => 'Experimenta el poder del marketing digital con JMSYNC',
                    'about_body'        => 'Somos una agencia creativa que proporciona una amplia gama de servicios para ayudar a empresas y organizaciones con sus necesidades creativas y de marketing.',
                    'cta_bottom_title'  => '¿Listo para comenzar tu PROYECTO?',
                    'cta_bottom_desc'   => 'Cuéntanos tu idea y la convertimos en realidad.',
                    'cta_bottom_label'  => 'CONTÁCTANOS',
                ],
            ],
            [
                'slug'             => 'servicios',
                'title'            => 'Servicios',
                'hero_title'       => 'Nuestros Servicios',
                'hero_subtitle'    => 'Estrategia digital, diseño visual UX/UI y desarrollo web a medida con Laravel y Vue.',
                'meta_title'       => 'Servicios de Diseño y Desarrollo Web — JMSync',
                'meta_description' => 'Descubre nuestros servicios de estrategia digital, diseño UX/UI y desarrollo web a medida con Laravel, Inertia y Vue.',
                'is_indexable'     => true,
                'status'           => 'published',
            ],
            [
                'slug'             => 'portfolio',
                'title'            => 'Portfolio',
                'hero_title'       => 'Nuestro Portfolio',
                'hero_subtitle'    => 'Proyectos de diseño web, aplicaciones y soluciones digitales desarrolladas por JMSync.',
                'meta_title'       => 'Portfolio de Proyectos Digitales — JMSync',
                'meta_description' => 'Explora los proyectos de diseño web, UX/UI y desarrollo a medida realizados por JMSync.',
                'is_indexable'     => true,
                'status'           => 'published',
            ],
            [
                'slug'             => 'blog',
                'title'            => 'Blog',
                'hero_title'       => 'Noticias y Actualidad',
                'hero_subtitle'    => 'Artículos sobre desarrollo web, diseño digital y tecnología.',
                'meta_title'       => 'Blog de Diseño y Desarrollo Web — JMSync',
                'meta_description' => 'Noticias, guías y actualidad sobre desarrollo web, Laravel, Vue, UX/UI y estrategia digital en JMSync.',
                'is_indexable'     => true,
                'status'           => 'published',
            ],
            [
                'slug'             => 'contacto',
                'title'            => 'Contacto',
                'hero_title'       => 'Contacto',
                'hero_subtitle'    => '¿Tienes un proyecto en mente? Escríbenos desde Elche/Alicante o a contacto@jmsync.es.',
                'meta_title'       => 'Contacto — JMSync (Elche/Alicante)',
                'meta_description' => 'Contacta con JMSync en Elche/Alicante o escribe a contacto@jmsync.es para solicitar información sobre tu proyecto digital.',
                'is_indexable'     => true,
                'status'           => 'published',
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
            }
        }

        return $created;
    }
}

