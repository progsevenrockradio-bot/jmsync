<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn () => ! in_array($this->record->slug, ['home', 'servicios', 'portfolio', 'blog', 'contacto', 'aviso-legal', 'politica-privacidad', 'politica-cookies'], true)),
        ];
    }
}

