<?php

namespace App\Http\Controllers;

use App\Models\Page;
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

        $blocks = $page?->content_blocks ?? [];

        return Inertia::render('Services', [
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: ($isEn ? 'Technology services for businesses and professionals' : 'Servicios tecnológicos para empresas y profesionales'),
                'hero_subtitle' => $page?->hero_subtitle ?: ($isEn
                    ? 'Technical support, equipment maintenance, networks, backups, web development and automation for SMEs and professionals.'
                    : 'Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización para pymes y profesionales.'),
                'cta_label'     => $blocks['cta_label'] ?? ($isEn ? 'Tell me what you need' : 'Cuéntame qué necesitas'),
                'cta_note'      => $blocks['cta_note'] ?? ($isEn ? 'Tailored quote based on scope.' : 'Presupuesto personalizado según alcance.'),
            ],
        ]);
    }
}
