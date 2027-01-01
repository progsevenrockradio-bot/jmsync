<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        $page = null;
        try {
            $page = Page::published()->where('slug', 'servicios')->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        $blocks = $page?->content_blocks ?? [];

        return Inertia::render('Services', [
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: 'Servicios tecnológicos para empresas y profesionales',
                'hero_subtitle' => $page?->hero_subtitle ?: 'Soporte técnico, mantenimiento de equipos, redes, copias de seguridad, desarrollo web y automatización para pymes y profesionales.',
                'cta_label'     => $blocks['cta_label'] ?? 'Cuéntame qué necesitas',
                'cta_note'      => $blocks['cta_note'] ?? 'Presupuesto personalizado según alcance.',
            ],
        ]);
    }
}
