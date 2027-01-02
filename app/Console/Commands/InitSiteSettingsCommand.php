<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Console\Command;

class InitSiteSettingsCommand extends Command
{
    protected $signature = 'jmsync:init-settings';

    protected $description = 'Inicializa de forma idempotente los ajustes y páginas por defecto sin sobrescribir los existentes.';

    public function handle(): int
    {
        $createdSettings = SiteSetting::ensureDefaults();
        $createdPages = Page::ensureDefaults();
        $createdProjects = Project::ensureEnglishDefaults();

        $this->info("Inicialización completada. Ajustes creados: {$createdSettings}. Páginas creadas: {$createdPages}. Proyectos EN creados: {$createdProjects}.");

        return self::SUCCESS;
    }
}

