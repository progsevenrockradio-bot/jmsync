<?php

namespace App\Support;

use App\Models\Page;

class ServiceCatalog
{
    public const LINKEDIN_URL = 'https://www.linkedin.com/services/page/b689023327869a3609/';

    /**
     * Default flat content_blocks for Filament PageResource (ES / EN).
     *
     * @return array<string, string>
     */
    public static function defaultBlocks(string $locale): array
    {
        if ($locale === 'en') {
            return [
                'hero_label'          => 'Technology solutions',
                'hero_title_accent'   => 'professionals and homes',
                'chip_1_label'        => 'IT support & systems',
                'chip_2_label'        => 'Web development',
                'chip_3_label'        => 'Automation & smart home',
                'group_1_heading'     => 'IT support, networks and systems',
                'group_1_sub'         => 'Keep your equipment, data and communications running smoothly.',
                'group_2_heading'     => 'Web development and e-commerce',
                'group_2_sub'         => 'Build your digital presence and the applications your business needs.',
                'group_3_heading'     => 'Integration, automation and smart home',
                'group_3_sub'         => 'Connect your systems and let technology simplify your day-to-day tasks.',
                'service_1_title'     => 'Technical support and equipment repair',
                'service_1_desc'      => 'Incident diagnosis, maintenance, hardware, Windows and applications. On-site or remote assistance as required.',
                'service_2_title'     => 'Networks and telecommunications',
                'service_2_desc'      => 'Installation, interconnection and review of local networks, routers, connectivity and communications devices.',
                'service_3_title'     => 'Backups and recovery',
                'service_3_desc'      => 'Backup planning, copy verification and recovery of files and configurations according to feasibility.',
                'service_4_title'     => 'IT consulting',
                'service_4_desc'      => 'Assessment of technology needs and tailored improvement proposals for SMEs and professionals.',
                'service_5_title'     => 'Web development and maintenance',
                'service_5_desc'      => 'WordPress and Laravel websites, ongoing maintenance, technical SEO and content you can manage.',
                'service_6_title'     => 'E-commerce',
                'service_6_desc'      => 'Setup and maintenance of WooCommerce stores, product catalogues and checkout workflow reviews.',
                'service_7_title'     => 'Custom software development',
                'service_7_desc'      => 'Applications and management tools tailored to each client\'s real processes.',
                'service_8_title'     => 'Integrations and automation',
                'service_8_desc'      => 'Connecting applications via APIs and n8n, forms, workflows and repetitive tasks while keeping review and control.',
                'service_9_title'     => 'Home networks and smart home',
                'service_9_desc'      => 'Home Assistant, Alexa and compatible devices: lighting, schedules and alerts, with privacy and manual control.',
                'card_cta_label'      => 'Request a quote →',
                'card_linkedin_label' => 'View services on LinkedIn ↗',
                'linkedin_url'        => self::LINKEDIN_URL,
                'cta_title'           => 'Have a project or a technical issue?',
                'cta_subtitle'        => 'Tell me what you need and we will review the best solution for your case.',
                'cta_label'           => 'Request a quote →',
                'smallnote'           => 'You can browse all services here without signing in. LinkedIn links are optional.',
            ];
        }

        return [
            'hero_label'          => 'Soluciones tecnológicas',
            'hero_title_accent'   => 'profesionales y hogares',
            'chip_1_label'        => 'Soporte y sistemas',
            'chip_2_label'        => 'Desarrollo web',
            'chip_3_label'        => 'Automatización y domótica',
            'group_1_heading'     => 'Soporte informático, redes y sistemas',
            'group_1_sub'         => 'Mantén tus equipos, datos y comunicaciones en funcionamiento.',
            'group_2_heading'     => 'Desarrollo web y comercio electrónico',
            'group_2_sub'         => 'Desarrolla tu presencia digital y las aplicaciones que necesita tu negocio.',
            'group_3_heading'     => 'Integración, automatización y domótica',
            'group_3_sub'         => 'Conecta tus sistemas y deja que la tecnología te facilite las tareas del día a día.',
            'service_1_title'     => 'Soporte técnico y reparación de equipos',
            'service_1_desc'      => 'Diagnóstico de incidencias, mantenimiento, hardware, Windows y aplicaciones. Asistencia presencial o remota según el caso.',
            'service_2_title'     => 'Redes y telecomunicaciones',
            'service_2_desc'      => 'Instalación, interconexión y revisión de redes locales, routers, conectividad y dispositivos de comunicaciones.',
            'service_3_title'     => 'Copias de seguridad y recuperación',
            'service_3_desc'      => 'Planificación de respaldos, verificación de copias y recuperación de archivos y configuraciones según viabilidad.',
            'service_4_title'     => 'Consultoría informática',
            'service_4_desc'      => 'Diagnóstico de necesidades tecnológicas y propuestas de mejora adaptadas a pymes y profesionales.',
            'service_5_title'     => 'Desarrollo y mantenimiento web',
            'service_5_desc'      => 'Sitios WordPress y Laravel, mantenimiento, SEO técnico y contenidos que puedes gestionar.',
            'service_6_title'     => 'Comercio electrónico',
            'service_6_desc'      => 'Configuración y mantenimiento de tiendas WooCommerce, catálogo y revisión de procesos de compra.',
            'service_7_title'     => 'Desarrollo de software personalizado',
            'service_7_desc'      => 'Aplicaciones y herramientas de gestión adaptadas a los procesos reales de cada cliente.',
            'service_8_title'     => 'Integraciones y automatización',
            'service_8_desc'      => 'Conexión de aplicaciones mediante APIs y n8n, formularios, flujos y tareas repetitivas; manteniendo revisión y control.',
            'service_9_title'     => 'Redes domésticas y domótica',
            'service_9_desc'      => 'Home Assistant, Alexa y dispositivos compatibles: iluminación, horarios y avisos, con privacidad y control manual.',
            'card_cta_label'      => 'Solicitar presupuesto →',
            'card_linkedin_label' => 'Ver servicios en LinkedIn ↗',
            'linkedin_url'        => self::LINKEDIN_URL,
            'cta_title'           => '¿Tienes un proyecto o una incidencia?',
            'cta_subtitle'        => 'Cuéntame qué necesitas y revisaremos la mejor solución para tu caso.',
            'cta_label'           => 'Solicitar presupuesto →',
            'smallnote'           => 'Puedes consultar todos los servicios aquí sin iniciar sesión. Los enlaces a LinkedIn son opcionales.',
        ];
    }

    /**
     * Build structured pageContent + 3 serviceGroups (9 cards) for Inertia & SSR fallback.
     *
     * @return array{pageContent: array<string, mixed>, serviceGroups: array<int, array<string, mixed>>}
     */
    public static function buildForPage(?Page $page, string $locale): array
    {
        $isEn = $locale === 'en';
        $defaults = self::defaultBlocks($locale);
        $blocks = array_merge($defaults, array_filter(
            is_array($page?->content_blocks) ? $page->content_blocks : [],
            fn ($v) => is_string($v) && trim($v) !== ''
        ));

        $heroTitle = $page?->hero_title ?: ($isEn
            ? 'Services for businesses, professionals and homes'
            : 'Servicios para empresas, profesionales y hogares');

        $heroSubtitle = $page?->hero_subtitle ?: ($isEn
            ? 'IT support, web development and systems integration. Practical solutions tailored to your needs in Elche, Alicante and remotely depending on the project.'
            : 'Soporte informático, desarrollo web e integración de sistemas. Soluciones prácticas adaptadas a tus necesidades, en Elche, Alicante y en remoto según el proyecto.');

        $groupIds = $isEn
            ? ['support', 'web', 'integration']
            : ['soporte', 'web', 'integracion'];

        $cardMeta = [
            ['id' => $isEn ? 'technical-support' : 'soporte-tecnico', 'icon' => 'support', 'group' => 1, 'idx' => 1],
            ['id' => $isEn ? 'networks-telecommunications' : 'redes-telecomunicaciones', 'icon' => 'network', 'group' => 1, 'idx' => 2],
            ['id' => $isEn ? 'backups-recovery' : 'copias-recuperacion', 'icon' => 'backup', 'group' => 1, 'idx' => 3],
            ['id' => $isEn ? 'it-consulting' : 'consultoria', 'icon' => 'consulting', 'group' => 1, 'idx' => 4],
            ['id' => $isEn ? 'web-development' : 'desarrollo-web', 'icon' => 'web', 'group' => 2, 'idx' => 5],
            ['id' => $isEn ? 'ecommerce' : 'comercio-electronico', 'icon' => 'ecommerce', 'group' => 2, 'idx' => 6],
            ['id' => $isEn ? 'custom-software' : 'software', 'icon' => 'software', 'group' => 2, 'idx' => 7],
            ['id' => $isEn ? 'automation' : 'automatizacion', 'icon' => 'automation', 'group' => 3, 'idx' => 8],
            ['id' => $isEn ? 'smart-home' : 'domotica', 'icon' => 'smarthome', 'group' => 3, 'idx' => 9],
        ];

        $contactUrl = $isEn ? '/en/contact' : '/contacto';
        $linkedinUrl = $blocks['linkedin_url'] ?: self::LINKEDIN_URL;

        $families = [
            1 => ['id' => $groupIds[0], 'tone' => 'gold', 'num' => '01', 'chip' => $blocks['chip_1_label']],
            2 => ['id' => $groupIds[1], 'tone' => 'cyan', 'num' => '02', 'chip' => $blocks['chip_2_label']],
            3 => ['id' => $groupIds[2], 'tone' => 'blue', 'num' => '03', 'chip' => $blocks['chip_3_label']],
        ];

        $serviceGroups = [];
        foreach ($families as $gNum => $fam) {
            $cards = [];
            foreach ($cardMeta as $c) {
                if ($c['group'] !== $gNum) {
                    continue;
                }
                $i = $c['idx'];
                $cards[] = [
                    'id'             => $c['id'],
                    'icon'           => $c['icon'],
                    'title'          => $blocks["service_{$i}_title"],
                    'desc'           => $blocks["service_{$i}_desc"],
                    'cta_label'      => $blocks['card_cta_label'],
                    'cta_href'       => $contactUrl,
                    'linkedin_label' => $blocks['card_linkedin_label'],
                    'linkedin_href'  => $linkedinUrl,
                ];
            }

            $serviceGroups[] = [
                'id'         => $fam['id'],
                'tone'       => $fam['tone'],
                'num'        => $fam['num'],
                'chip_label' => $fam['chip'],
                'heading'    => $blocks["group_{$gNum}_heading"],
                'sub'        => $blocks["group_{$gNum}_sub"],
                'cards'      => $cards,
            ];
        }

        return [
            'pageContent' => [
                'hero_label'        => $blocks['hero_label'],
                'hero_title'        => $heroTitle,
                'hero_title_accent' => $blocks['hero_title_accent'],
                'hero_subtitle'     => $heroSubtitle,
                'cta_title'         => $blocks['cta_title'],
                'cta_subtitle'      => $blocks['cta_subtitle'],
                'cta_label'         => $blocks['cta_label'],
                'smallnote'         => $blocks['smallnote'],
            ],
            'serviceGroups' => $serviceGroups,
        ];
    }
}

