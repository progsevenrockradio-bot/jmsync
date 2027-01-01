<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use Illuminate\Console\Command;

class InitSiteSettingsCommand extends Command
{
    protected $signature = 'jmsync:init-settings';

    protected $description = 'Inicializa de forma idempotente los ajustes por defecto sin sobrescribir los existentes.';

    public function handle(): int
    {
        $created = SiteSetting::ensureDefaults();

        $this->info("Ajustes inicializados correctamente. Nuevos registros creados: {$created}");

        return self::SUCCESS;
    }
}

