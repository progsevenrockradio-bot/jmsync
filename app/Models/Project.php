<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'locale', 'translation_group', 'excerpt', 'description', 'featured_image',
        'gallery', 'category_id', 'client', 'project_url',
        'completed_at', 'featured', 'published', 'order', 'meta',
    ];

    protected $casts = [
        'gallery'      => 'array',
        'meta'         => 'array',
        'featured'     => 'boolean',
        'published'    => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('published', true);
    }

    public function scopeFeatured(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('featured', true);
    }

    public function scopeLocale(\Illuminate\Database\Eloquent\Builder $query, string $locale = 'es')
    {
        return $query->where('locale', $locale);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    /**
     * Idempotently ensure translation groups and English translations for published projects.
     */
    public static function ensureEnglishDefaults(): int
    {
        $created = 0;

        $translations = [
            'jmsync-web-profesional-y-gestor-de-contenidos' => [
                'group'       => 'project-jmsync',
                'slug'        => 'jmsync-corporate-website-and-cms',
                'title'       => 'JMSync: corporate website and content manager',
                'excerpt'     => 'Corporate platform built with Laravel, Inertia, Vue and Filament admin panel.',
                'description' => '<p>In-house project focused on providing IT support and web development with a fully editable admin panel.</p>',
            ],
            'magic360-eventos' => [
                'group'       => 'project-magic360',
                'slug'        => 'magic360-events',
                'title'       => 'Magic360',
                'excerpt'     => 'Events website and interactive quote builder with real-time calculation.',
                'description' => '<p>Visual configurator for events and lead capture.</p>',
            ],
            'seven-rock-radio-plataforma-digital-e-infraestructura-cloud' => [
                'group'       => 'project-seven-rock-radio',
                'slug'        => 'seven-rock-radio-digital-platform-and-cloud-infrastructure',
                'title'       => 'Seven Rock Radio: digital platform, continuous broadcast and cloud infrastructure',
                'excerpt'     => 'High-availability web architecture, audio streaming and schedule automation.',
                'description' => '<p>Complete infrastructure with audio streaming, automated programming schedule and web portal.</p>',
            ],
            'horganic-gestion' => [
                'group'       => 'project-horganic',
                'slug'        => 'horganic-internal-management',
                'title'       => 'Horganic: internal management',
                'excerpt'     => 'Technical management and operational audit application for a distributed team.',
                'description' => '<p>Internal control panel with audit and tracking workflows.</p>',
            ],
            'integracion-n8n-facturacion-crm' => [
                'group'       => 'project-n8n-integration',
                'slug'        => 'n8n-ecommerce-erp-crm-automation',
                'title'       => 'End-to-end order, invoicing and alert automation between WooCommerce, ERP and CRM',
                'excerpt'     => 'Automated workflows with n8n and REST APIs to eliminate repetitive manual tasks.',
                'description' => '<p>Reliable synchronisation of orders, customers and operational alerts.</p>',
            ],
        ];

        foreach ($translations as $esSlug => $enData) {
            $esProject = static::where('slug', $esSlug)->first();
            if (! $esProject) {
                continue;
            }

            if (empty($esProject->translation_group)) {
                $esProject->translation_group = $enData['group'];
                $esProject->save();
            }

            $enProject = static::firstOrCreate(
                ['slug' => $enData['slug']],
                [
                    'title'             => $enData['title'],
                    'locale'            => 'en',
                    'translation_group' => $esProject->translation_group,
                    'excerpt'           => $enData['excerpt'],
                    'description'       => $enData['description'],
                    'featured_image'    => $esProject->featured_image,
                    'gallery'           => $esProject->gallery,
                    'category_id'       => $esProject->category_id,
                    'client'            => $esProject->client,
                    'project_url'       => $esProject->project_url,
                    'completed_at'      => $esProject->completed_at,
                    'featured'          => $esProject->featured,
                    'published'         => $esProject->published,
                    'order'             => $esProject->order,
                ]
            );

            if ($enProject->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }
}
